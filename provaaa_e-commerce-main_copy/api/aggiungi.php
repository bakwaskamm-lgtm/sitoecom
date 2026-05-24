<?php
    // POST aggiungi = id
    header('Content-Type: application/json');
session_name('SESS_ECOMMERCE_MAIN');
session_start();

    if(!isset($_SESSION["email"])) {
        echo json_encode(["msg"=>"Prima devi loggarti"]);
        exit;
    }

    if(!isset($_GET['prodotto'])) {
        echo json_encode(["msg"=>"Nessun prodotto fornito"]);
        exit;
    }

    if(!isset($_SESSION["carrello"])) {
        $_SESSION["carrello"] = [];
    }

    require_once "db.php";

    if(!isset($_SESSION["carrello"][$_GET['prodotto']])){
        $prodotto = $conn->query("SELECT * FROM prodotto WHERE prodotto.id = '" . $_GET['prodotto'] . "'");
        $prodotto = $prodotto->fetch_assoc();

        if(!$prodotto) { 
            echo json_encode(["Errore, rivolgiti all'assistenza! [informazioni prodotto non recuperabili]"]); 
            exit;
        }

        $_SESSION["carrello"][$_GET['prodotto']] = [
            'quantita' => 1,
            'nome' => $prodotto["nome"],
            'prezzo' => $prodotto["prezzo"],
        ];

    } else $_SESSION["carrello"][$_GET['prodotto']]['quantita']++;

    $response = [];

    $toggle = $conn->query("INSERT INTO carrello (email_utente, id_prod) VALUES ('". $_SESSION["email"] ."', '" . $_GET['prodotto'] . "')");
    if(!$toggle) $response["msg"] = "errore, rivolgiti all'assistenza! " . $_GET['prodotto'];
    else {
        $response['msg'] = "Prodotto aggiunto al carrello";
        $response['action'] = true;
        $response['quantita'] = $_SESSION["carrello"][$_GET['prodotto']]['quantita'];
        $response['prezzo'] = $_SESSION["carrello"][$_GET['prodotto']]['prezzo'];
        $response['nome'] = $_SESSION["carrello"][$_GET['prodotto']]['nome'];
    }

    echo json_encode($response);

    exit;
?>