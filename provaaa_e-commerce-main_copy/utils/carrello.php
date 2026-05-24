<?php
session_name('SESS_ECOMMERCE_MAIN');
if(!isset($_SESSION)) { session_start(); };
    require_once __DIR__ . '/prodotto.php';

    function carrelloInit($conn) {
        if(!isset($_SESSION["email"])) {
            echo "<p class=\"drawer-empty\">Devi essere registrato per accedere a queste funzionalità 😶</p>";

        } else if (isset($_SESSION["carrello"]) && !empty($_SESSION["carrello"])) {

            foreach ($_SESSION["carrello"] as $id => $info) {
                echo "<div class=\"drawer-item\" \">
                    <img src=\"" . productImageSrc($info["nome"]) . "\" alt=\"" . htmlspecialchars($info["nome"], ENT_QUOTES, 'UTF-8') . "\">
                    <div>
                        <div class=\"di-name\">". $info["nome"] ."</div>
                        <div class=\"di-price\">€ ". prezzo($conn, $id) ."</div>
                        <div class=\"di-quantity\">
                            Quantità: 
                            <button class=\"qty-btn qty-minus\" onclick=\"changeQuantity('" . $id . "', -1)\">−</button>
                            <span id=\"qty-" . $id . "\" style=\"display:inline-block;min-width:24px;text-align:center;\">". $info["quantita"] ."</span>
                            <button class=\"qty-btn qty-plus\" onclick=\"changeQuantity('" . $id . "', 1)\">+</button>
                        </div>
                        <form method=\"post\">
                            <input type=\"hidden\" name=\"remove\" value=\"" . $id . "\" >
                            <input type=\"submit\" class=\"di-rm\" value=\"✕ rimuovi\">
                        </form>
                    </div>
                </div>";
            }

        } else {
            echo "<p class=\"drawer-empty\">Niente ancora qui 😶</p>";
        }
    }

    function TotalPriceInit($conn) {
        if (empty($_SESSION["carrello"])) {
            echo "0.00";
            return;
        }

        $totale = 0;
        foreach ($_SESSION["carrello"] as $id => $info) {
            $prezzoUnitario = prezzo($conn, $id);
            if ($prezzoUnitario === null) {
                continue;
            }
            $totale += $prezzoUnitario * (int)$info["quantita"];
        }
        return number_format($totale, 2, ',', '');
    }

    function prezzo($conn, $id_prod) {
        if (!isset($_SESSION['carrello'])) return;

        $res = $conn->query("SELECT prodotto.sconto FROM prodotto WHERE id = '$id_prod'");

        if($res->num_rows != 1) {
            return $_SESSION["carrello"][$id_prod]["prezzo"];
        }

        $sconto = $res->fetch_assoc();

        return round($_SESSION["carrello"][$id_prod]["prezzo"] * (1 - $sconto["sconto"] / 100), 2);
    }   

    function addCart($conn, $id_prod) {

        if(!isset($id_prod, $_SESSION["email"])) {
            return 0;
        }

        if(!isset($_SESSION["carrello"])) {
            $_SESSION["carrello"] = [];
        }

        $prodotto = $conn->query("SELECT * FROM prodotto WHERE prodotto.id = '" . $id_prod . "'");
        if ($prodotto->num_rows != 1) return 0;
        $prodotto = $prodotto->fetch_assoc();

        if($prodotto["quantita"] > 0) {
            $conn->query("UPDATE prodotto SET prodotto.quantita = prodotto.quantita - 1 WHERE id = '" . $id_prod . "'");
            $exist = $conn->query("SELECT * FROM carrello WHERE carrello.id_prod = '" . $id_prod . "' AND  carrello.email_utente = '" . $_SESSION["email"] . "'");

            if($exist->num_rows == 0) {
                $add = $conn->query("INSERT INTO carrello (email_utente, id_prod, quantita) VALUES ('". $_SESSION["email"] ."', '" . $id_prod . "', 1)");
                if(!$add) return 0;
            } else {
                $conn->query("UPDATE carrello SET carrello.quantita = carrello.quantita + 1 WHERE carrello.id_prod = '" . $id_prod . "' AND  carrello.email_utente = '" . $_SESSION["email"] . "'");
            }

            if(!isset($_SESSION["carrello"][$id_prod])) {
                $_SESSION["carrello"][$id_prod] = [
                    'quantita' => 1,
                    'nome' => $prodotto["nome"],
                    'prezzo' => $prodotto["prezzo"]
                ];
            } else {
                $_SESSION["carrello"][$id_prod]['quantita']++;
            }
        }

        return 1;
    }

    function clear($conn) {
        if (!isset($_SESSION['email']) || empty($_SESSION['carrello'])) {
            return;
        }

        $email = $_SESSION['email'];

        foreach ($_SESSION['carrello'] as $id_prod => $prodotto) {
            if ($prodotto['quantita'] > 0) {
                $conn->query("UPDATE prodotto SET prodotto.quantita = prodotto.quantita + " . $prodotto['quantita'] . " WHERE prodotto.id = '" . $id_prod . "'");
            }
        }

        $conn->query("DELETE FROM carrello WHERE email_utente = '" . $email . "'");
        $_SESSION['carrello'] = [];
    }

    function removeProduct($conn, $id_prod) {
        if (!isset($_SESSION['email']) || empty($_SESSION['carrello'])) {
            return;
        }

        $conn->query("UPDATE prodotto SET prodotto.quantita = prodotto.quantita + " . $_SESSION['carrello'][$id_prod]["quantita"] . " WHERE prodotto.id = '" . $id_prod . "'");
        unset($_SESSION['carrello'][$id_prod]);
    }

?>