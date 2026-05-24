<?php
// Session isolation per istanza applicazione
session_name('SESS_ECOMMERCE_MAIN');
session_start();

	if (!isset($_SESSION["email"])) {
		header("Location: ../index.php");
		exit; 
	}

	$config = require("../config.php");
	$conn = new mysqli($config["db"]["host"], $config["db"]["user"], $config["db"]["pw"], $config["db"]["name"]);
	if ($conn->connect_error != null) {
		die('Errore di connessione (' . $conn->connect_errno . ') '. $conn->connect_error);
	}

	$isAdmin = $conn->query("SELECT admin FROM utente WHERE utente.email = '". $_SESSION["email"] ."'");
	$isAdmin = $isAdmin -> fetch_all(MYSQLI_ASSOC);
	if($isAdmin[0]["admin"] == "0") {
		header("Location: ../index.php");
		exit; 
	}


	if(isset($_POST["changePerm_Email"])) {
		$email = $conn->query("SELECT * FROM utente WHERE utente.email = '". $_POST["changePerm_Email"] ."'");
		if($email && $email->num_rows==1){
			$utente = $email -> fetch_all(MYSQLI_ASSOC);
			$conn->query("UPDATE utente set admin = ". ($utente[0]["admin"] == 1 ? 0 : 1) ." WHERE utente.email = '". $_POST["changePerm_Email"] ."'");
		}
	}

	$productMsg = "";

	if(isset($_POST["new_categ"])) {
		$conn->query("INSERT INTO categoria(tipo) VALUES ('" . $_POST["new_categ"] . "')");
	}

	// Elimina prodotto
	if (isset($_POST["deleteProdId"])) {
		$idToDelete = (int)$_POST["deleteProdId"];
		$okDel = $conn->query("DELETE FROM prodotto WHERE id = '" . $idToDelete . "'");

		if (!$okDel) {
			$productMsg = "Errore eliminazione: " . $conn->error;
		}

		header("Location: ../pages/amministrazione.php");
		exit;
	}



	require_once dirname(__DIR__) . "/utils/prodotto.php";

	if(isset($_POST["nome"], $_POST["price"], $_POST["categoria"], $_POST["quantita"], $_POST["brand"])) {
		if (!isset($_FILES["img"]) || $_FILES["img"]["error"] !== UPLOAD_ERR_OK) {
			$productMsg = "Seleziona un'immagine valida.";
		} else {
			$file_tmp = $_FILES["img"]["tmp_name"];
			$file_type = $_FILES["img"]["type"];
			$allowed = ['image/jpeg', 'image/png', 'image/webp'];

			if (!in_array($file_type, $allowed, true)) {
				$productMsg = "Usa PNG, JPEG o WebP.";
			} else {
				$assetsDir = dirname(__DIR__) . '/assets';
				$dest = productImagePath($_POST["nome"]);
				if (file_exists($dest)) {
					@unlink($dest);
				}

				if (!is_writable($assetsDir)) {
					$productMsg = "Cartella assets non scrivibile. Esegui: chmod 777 \"$assetsDir\"";
				} elseif (!move_uploaded_file($file_tmp, $dest)) {
					$productMsg = "Upload immagine fallito.";
				} else {
					$nome = $conn->real_escape_string($_POST["nome"]);
					$brand = $conn->real_escape_string($_POST["brand"]);
					$prezzo = $conn->real_escape_string($_POST["price"]);
					$categoria = (int)$_POST["categoria"];
					$quantita = (int)$_POST["quantita"];
					$sconto = (int)($_POST["sconto"] ?? 0);
					$descrizione = $conn->real_escape_string($_POST["descrizione"] ?? '');

					$ok = $conn->query("INSERT INTO prodotto (nome, prezzo, categoria, brand, quantita, sconto, descrizione) VALUES ('$nome', '$prezzo', $categoria, '$brand', $quantita, $sconto, '$descrizione')");

					$productMsg = $ok ? "Prodotto salvato." : "Errore DB: " . $conn->error;
				}
			}
		}
	}
?>

<!DOCTYPE html>
<html lang="it">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dashboard Admin</title>
	<link rel="stylesheet" href="../styles/admin.css" type="text/css">
	<style>
		form { margin: 10px 0; }
		input, select { margin: 5px; padding: 5px; }
	</style>
</head>
<body>

<div class="main">
    <div class="header">Dashboard Amministratore</div>

	<script>
		function showTab(tab) {
			const sections = {
				'users': document.getElementById('users-section'),
				'products': document.getElementById('products-section')
			};

			const tabs = {
				'users': document.getElementById('tab-users'),
				'products': document.getElementById('tab-products')
			};

			for (let key in sections) {
				sections[key].style.display = 'none';
				tabs[key].classList.remove('active');
			}

			if (sections[tab] && tabs[tab]) {
				sections[tab].style.display = 'block';
				tabs[tab].classList.add('active');
			}
		}
	</script>

    <div class="tabs">
        <div class="tab active" id="tab-users" onclick="showTab('users')">Utenti utente</div>
        <div class="tab" id="tab-products" onclick="showTab('products')">Prodotti utente</div>
        <a class="tab" href="../index.php" >Torna alla home</a>
    </div>

    <!-- Users Section -->
    <div class="table-container" id="users-section">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Ruolo</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>		
			<?php
				$risultato = $conn->query("SELECT * FROM utente");
				if($risultato){
					$utenti = $risultato -> fetch_all(MYSQLI_BOTH);

					for($i = 0; $i < count($utenti); $i++) {
						echo "<tr>
								<td>". ( $i + 1 ) ."</td>
								<td>" . $utenti[$i]["nome"] . " " . $utenti[$i]["cognome"] ."</td>
								<td>". $utenti[$i]["email"] ."</td>
								<td>". (($utenti[$i]["admin"] == 1) ? "Admin" : "Utente") ."</td>
								<td>
									<form method='post' style='display:inline'>
                        			<input type='hidden' name='changePerm_Email' value='". $utenti[$i]["email"] ."'>
                       			 	<input type='submit' value='" . (($utenti[$i]["admin"] == 1) ? "Togli admin" : "Dai admin") . "'>
                    				</form>
								</td>
							</tr>";
					}
				}

			?>
            </tbody>
        </table>
    </div>

    <!-- Products Section -->
    <div class="table-container" id="products-section" style="display:none;">

	
   		<!-- Categorie -->
        <h2>Gestisci Categoria</h2>
        <form method="post">
            <input type="text" name="new_categ" placeholder="Nome Categoria" required>
            <input type="submit" value="Salva Categoria">
        </form>


		<h3>Categorie</h3><br>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome Categoria</th>
                </tr>
            </thead>
            <tbody>
				<?php
					$risultato = $conn->query("SELECT * FROM categoria");

					if($risultato){
						$categorie = $risultato -> fetch_all(MYSQLI_BOTH);

						for($i = 0; $i < count($categorie); $i++) {
							echo "<tr>
									<td>". $categorie[$i]["id"] ."</td>
									<td>" .  $categorie[$i]["tipo"]  ."</td>
								</tr>";
						}
					}

				?>
            </tbody>
        </table>

		<!-- Prodotti -->
		<br><br><br><br><br><br>
        <h1>Gestisci Prodotto</h1>
        <?php if (!empty($productMsg)) { echo '<p style="color:#b91c1c;font-weight:600;">' . htmlspecialchars($productMsg) . '</p>'; } ?>
        <form method="POST" enctype="multipart/form-data" >
            <input type="text" name="nome" placeholder="Nome Prodotto" required>
            <input type="text" name="brand" placeholder="Brand" required>
            <select name="categoria" required>
                <?php
                if(isset($categorie)){
                    foreach($categorie as $categoria){
                        echo "<option value='".$categoria['id']."'>".$categoria['tipo']."</option>";
                    }
                }
                ?>
            </select>
            <input type="number" name="price" placeholder="Prezzo" step="0.01" required>
            <input type="number" name="sconto" placeholder="Sconto %" min="0" max="100" value="0">
            <textarea name="descrizione" placeholder="Descrizione" rows="3" style="width:100%;max-width:400px;"></textarea>
            <input type="file" name="img" accept="image/png,image/jpeg,image/webp" required>
			<input type="number" min="0" placeholder="Quantità" name="quantita" required>
            <input type="submit" value="Salva Prodotto">
        </form>

        <h2>Prodotti</h2><br>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome Prodotto</th>
                    <th>Categoria</th>
                    <th>Prezzo</th>
                    <th>Quantità</th>
                    <th>Elimina</th>
                </tr>
            </thead>
            <tbody>

				<?php
					$risultato = $conn->query("SELECT *
						FROM prodotto
						JOIN categoria ON prodotto.categoria = categoria.id
					");

					if($risultato){
						$prodotto = $risultato->fetch_all(MYSQLI_BOTH); 
						for($i = 0; $i < count($prodotto); $i++) {
							echo "<tr>
									<td>". ($i + 1) ."</td>
									<td>". $prodotto[$i]["nome"] ."</td>
									<td>". $prodotto[$i]["tipo"] ."</td>
									<td>". $prodotto[$i]["prezzo"] ."</td>
									<td>". $prodotto[$i]["quantita"] ."</td>
									<td>
										<form method='post' style='display:inline' onsubmit='return confirm(\'Sei sicuro di voler eliminare questo prodotto?\');'>
											<input type='hidden' name='deleteProdId' value='".$prodotto[$i]["id"]."'>
											<input type='submit' value='Elimina'>
										</form>
									</td>
								</tr>";
						}

					}
				?>
            </tbody>
    </div>
</div>