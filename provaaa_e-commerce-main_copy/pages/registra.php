<?php
// Session isolation per istanza applicazione
session_name('SESS_ECOMMERCE_MAIN');
session_start();

	if(isset($_SESSION["email"])) {
		header("Location: ../index.php");
		exit;
	}

	$msg = "";

	$config = require("../config.php");
	$conn = new mysqli($config["db"]["host"], $config["db"]["user"], $config["db"]["pw"], $config["db"]["name"]);
	if ($conn->connect_error != null) {
		die('Errore di connessione (' . $conn->connect_errno . ') '. $conn->connect_error);
	}

	if(isset($_POST['email'], $_POST['password'], $_POST['nome'], $_POST['cognome'])) {
		if (!empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['nome']) && !empty($_POST['cognome'])) {

			$email = $_POST['email'];
			$password = $_POST['password'];
			$nome = $_POST['nome'];
			$cognome = $_POST['cognome'];

			$risultato = $conn->query("SELECT email FROM utente WHERE utente.email = '" . $_POST['email'] . "'");
			
			if($risultato->num_rows == 1){
				$msg = "Utente già esistente";
			} else {
				$password = password_hash($password, PASSWORD_DEFAULT);

				$test = $conn->query("INSERT INTO utente (email, password, nome, cognome) VALUES ('$email', '$password', '$nome', '$cognome')");
				if (!$test )
					echo "Errore: " . $conn->error;
				else {
					$_SESSION["email"] = $email;
					$_SESSION["nome"] = $nome;
					$_SESSION["cognome"] = $cognome;
				}

				header("Location: ../index.php");
				exit;
			}
		} else {
			$msg= "Dato mancante";	
		}
	}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="../styles/main.css" type="text/css">
    <title>Registrazione</title>
</head>

<body>

    <div class="login-container">
        <form method="post">

            <h1>Registrati</h1>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Inserisci la tua email" required>
            </div>
			
			<div class="input-group">
                <label>Nome</label>
                <input type="text" name="nome" placeholder="Inserisci il tuo nome" required>
            </div>

			<div class="input-group">
                <label>Cognome
				</label>
                <input type="text" name="cognome" placeholder="Inserisci il tuo cognome" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Inserisci la password" required>
            </div>

            <button type="submit" class="login-btn">
                Registrati
            </button>

            <div class="message">
                <?php echo $msg ?>
            </div>

            <div class="extra">
                Hai già un account?
                <a href="../index.php">Login</a>
            </div>

        </form>
    </div>

</body>
</html>