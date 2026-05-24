<?php
/*
    +1 = aggiungi al carrello
    -1 = togli dal carrello
*/

session_name('SESS_ECOMMERCE_MAIN');
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION["email"])) {
    echo json_encode(["success" => false, "msg" => "Non autenticato"]);
    exit;
}

require_once dirname(__DIR__, 2) . '/db.php';
require_once dirname(__DIR__, 2) . '/utils/carrello.php';

if (!isset($_POST['prodotto'], $_POST['action'])) {
    echo json_encode(["success" => false, "msg" => "Azione non valida"]);
    exit;
}

$id_prod = $_POST['prodotto'];
$msg;

$numProd = $conn->query("SELECT prodotto.quantita FROM prodotto WHERE prodotto.id = '" . $id_prod . "'");
$numProd = $numProd->fetch_assoc();

if(!$numProd) {
    echo json_encode(["msg" => "Prodotto non valido"]);
    exit;
}

$numProd = $numProd["quantita"];

if ($_POST['action'] == 1) {
    if($numProd == 0) {
        echo json_encode(["msg" => "Prodotto esaurito"]);
        exit; 
    }
    
    $_SESSION["carrello"][$id_prod]['quantita']++;
    $conn->query("UPDATE carrello SET carrello.quantita = carrello.quantita+1 WHERE id_prod = '" . $id_prod . "' AND email_utente = '" . $_SESSION["email"] . "'");
    $conn->query("UPDATE prodotto SET prodotto.quantita = prodotto.quantita-1 WHERE prodotto.id = '" . $id_prod . "'");
    $numProd--;
}else if($_POST['action'] == -1) {
    if ($_SESSION["carrello"][$id_prod]['quantita'] == 1) {
        echo json_encode(["msg" => "Elimina il prodotto"]);
        exit;
    }

    $_SESSION["carrello"][$id_prod]['quantita']--;
    $conn->query("UPDATE carrello SET carrello.quantita = carrello.quantita-1 WHERE id_prod = '" . $id_prod . "' AND email_utente = '" . $_SESSION["email"] . "'");
    $conn->query("UPDATE prodotto SET prodotto.quantita = prodotto.quantita+1 WHERE prodotto.id = '" . $id_prod . "'");
    $numProd++;
}

$total = 0;
foreach ($_SESSION["carrello"] as $item) {
    $total += prezzo($conn, $id_prod) * intval($item['quantita']);
}

echo json_encode([
    "msg" => "Quantità aggiornata",
    "quantity" => $_SESSION["carrello"][$id_prod]['quantita'],
    "total" => TotalPriceInit($conn),
    "count" => count($_SESSION["carrello"]),
    "magazzino" => $numProd,
]);
exit;
?>
