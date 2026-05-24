<?php
    if(!isset($_SESSION["preferito"]) && isset($_SESSION["email"])) {
        $prod = $conn->query("SELECT prodotto.id FROM prodotto JOIN preferito ON prodotto.id = preferito.id_prod WHERE preferito.email_utente = '" .  $_SESSION["email"] . "'");
        $prod_preferiti = $prod->fetch_all(MYSQLI_ASSOC);
        for($i = 0; $i < count($prod_preferiti); $i++) {
            $_SESSION["preferito"][] = $prod_preferiti[$i]["id"];
        }
    }

    if(!isset($_SESSION["carrello"]) && isset($_SESSION["email"])) {
        $_SESSION["carrello"] = [];
        $prodotti = $conn->query("SELECT carrello.id_prod, carrello.quantita, prodotto.nome, prodotto.prezzo FROM carrello JOIN prodotto ON carrello.id_prod = prodotto.id WHERE email_utente = '" . $_SESSION["email"] . "'");
        $prodotti = $prodotti->fetch_all(MYSQLI_ASSOC);

        foreach($prodotti as $prodotto) {
            $id = $prodotto['id_prod'];

            if(!isset($_SESSION["carrello"][$id])) {
                $_SESSION["carrello"][$id] = [
                    'quantita' => $prodotto["quantita"],
                    'nome' => $prodotto["nome"],
                    'prezzo' => $prodotto["prezzo"]
                ];
            }
        }
    }

    if(isset($_GET["aggiungi"])) {
        addCart($conn, $_GET["aggiungi"]);
    }

    if(isset($_POST["svuota"])) {
        clear($conn);
    }

    if(isset($_POST["remove"])) {
        removeProduct($conn, $_POST["remove"]);
    }
?>