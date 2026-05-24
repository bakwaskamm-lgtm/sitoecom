<?php
    // POST togglePref = id
    header('Content-Type: application/json');
session_name('SESS_ECOMMERCE_MAIN');
session_start();

    if(!isset($_SESSION["email"])) {
        echo json_encode(["msg"=>"Prima devi loggarti"]);
        exit;
    }

    if(!isset($_POST['togglePref'])) {
        echo json_encode(["msg"=>"Nessun prodotto fornito"]);
        exit;
    }

    if(!isset($_SESSION["preferito"]) || !is_array($_SESSION["preferito"])) {
        $_SESSION["preferito"] = [];
    }
    
    $config = require("../config.php");
    $conn = new mysqli($config["db"]["host"], $config["db"]["user"], $config["db"]["pw"], $config["db"]["name"]);
    if ($conn->connect_error != null) {
        die('Errore di connessione (' . $conn->connect_errno . ') '. $conn->connect_error);
    }

    $msg = "";
    $query;
    $action;

    if(($key = array_search($_POST['togglePref'], $_SESSION["preferito"])) !== false) {
        unset($_SESSION["preferito"][$key]);
        $_SESSION["preferito"] = array_values($_SESSION["preferito"]);
        $query = "DELETE FROM preferito WHERE preferito.email_utente = '" . $_SESSION["email"] . "' AND preferito.id_prod = '" . $_POST['togglePref'] . "'";
        $action = 0;
        $msg = "Prodotto rimosso dai preferiti";
    } else {
        $_SESSION["preferito"][] = $_POST['togglePref'];
        $action = 1;
        $query = "INSERT INTO preferito (email_utente, id_prod) VALUES ('". $_SESSION["email"] ."', '" . $_POST['togglePref'] . "')";
        $msg = "Prodotto aggiunto ai preferiti";
    }

    $toggle = $conn->query($query);
    if(!$toggle)
        $msg = "errore, rivolgiti all'assistenza! " . $_POST['togglePref'];

    echo json_encode(["msg" => $msg, "action" => $action]);
    exit;
?>