<?php
// Session isolation per istanza applicazione
session_name('SESS_ECOMMERCE_MAIN');
session_start();

// Mitiga problemi su login (rigenera l'id sessione)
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

	if (isset($_POST['email'], $_POST['password'])) {
		$email =$_POST['email'];
		$password_inserita = $_POST['password'];
		$risultato = $conn->query("SELECT * FROM utente WHERE utente.email = '". $email."'");

		if($risultato && $risultato->num_rows==1){
			$utente = $risultato -> fetch_all(MYSQLI_ASSOC);
			
if (password_verify($password_inserita, $utente[0]['password'])){
                session_regenerate_id(true);
                $_SESSION["email"] = $utente[0]["email"];
				$_SESSION["nome"] = $utente[0]["nome"];
				$_SESSION["cognome"] = $utente[0]["cognome"];
                header("Location: ../index.php");
                exit;
			}else{
				$msg = "Password errata!";
			}
		}else{
			$msg="Email non esistente!";
		}
	}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="../styles/main.css" type="text/css">
    <title>Login</title>

</head>

<body>

    <div class="login-container">
        <form method="post">

            <h1>Login</h1>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Inserisci la tua email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Inserisci la password" required>
            </div>

            <button type="submit" class="login-btn">
                Entra
            </button>

            <div class="message">
                <?php echo $msg ?>
            </div>

            <div class="extra">
                Non hai un account?
                <a href="registra.php">Registrati</a>
            </div>

        </form>
    </div>

</body>
</html>