<?php
    $config = require("config.php");
	$conn = new mysqli($config["db"]["host"], $config["db"]["user"], $config["db"]["pw"], $config["db"]["name"]);
	if ($conn->connect_error != null) {
		die('Errore di connessione (' . $conn->connect_errno . ') '. $conn->connect_error);
	}

    //Altre configurazioni al db
?>