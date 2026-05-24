<?php
    require_once __DIR__ . '/prodotto.php';

    function filtro($conn, $filtro = "Tutti", $email = null) {
        if ($filtro === "Preferiti" && $email) {
            $sql = "
                SELECT prodotto.*, categoria.tipo
                FROM prodotto
                JOIN categoria ON prodotto.categoria = categoria.id
                JOIN preferito ON prodotto.id = preferito.id_prod
                WHERE preferito.email_utente = '" . $_SESSION["email"] . "'
            ";
        } else if ($filtro === "Tutti") {
            $sql = "
                SELECT prodotto.*, categoria.tipo
                FROM prodotto
                JOIN categoria ON prodotto.categoria = categoria.id
            ";
        } else {
            $sql = "
                SELECT prodotto.*, categoria.tipo
                FROM prodotto
                JOIN categoria ON prodotto.categoria = categoria.id
                WHERE categoria.tipo = '" . $filtro . "'
            ";
        }
        $prod = $conn->query($sql);
        return $prod->fetch_all(MYSQLI_ASSOC);
    }

    function show($prodotti) {
        for ($i = 0; $i < count($prodotti); $i++) {
            $p = $prodotti[$i];
            $id = (int)$p["id"];

            if (isset($_SESSION["preferito"])) {
                $cuore = in_array($p["id"], $_SESSION["preferito"]) ? "❤️" : "🤍";
                $classe = in_array($p["id"], $_SESSION["preferito"]) ? "on" : "";
            } else {
                $cuore = "🤍";
                $classe = "";
            }

            $prezzo = $p["prezzo"];
            $sconto = (int)($p["sconto"] ?? 0);
            $prezzoScontato = $prezzo;

            if ($sconto > 0) {
                $prezzoScontato = $prezzo * (1 - $sconto / 100);
                $prezzoScontato = number_format($prezzoScontato, 2);
                $prezzo = number_format($prezzo, 2);
            } else {
                $prezzo = number_format($prezzo, 2);
            }

            $url = "pages/prodotto.php?id=" . $id;
            $nome = htmlspecialchars($p["nome"], ENT_QUOTES, 'UTF-8');
            $brand = htmlspecialchars($p["brand"], ENT_QUOTES, 'UTF-8');
            $img = productImageSrc($p["nome"]);
            $qty = (int)($p["quantita"] ?? 0);

            if ($sconto > 0) {
                $priceHtml = "<span class=\"price-main\">€{$prezzoScontato}</span><span class=\"price-old\">€{$prezzo}</span>";
            } else {
                $priceHtml = "<span class=\"price-main\">€{$prezzo}</span>";
            }

            $btnDisabled = (isset($_SESSION["email"]) && $qty > 0) ? "" : "disabled";
            $btnLabel = $qty > 0 ? "Aggiungi" : "Esaurito";

            echo "<div id=\"prodotto-{$id}\" class=\"card\" style=\"animation:fadeUp 0.4s " . ($i * 0.05) . "s both\">
                <a href=\"{$url}\" class=\"card-main-link\" aria-label=\"Vedi dettagli di {$nome}\">
                    <div class=\"card-img\">
                        <img src=\"{$img}\" alt=\"{$nome}\" loading=\"lazy\">
                    </div>
                    <div class=\"card-body\">
                        <div class=\"card-brand\">{$brand}</div>
                        <div class=\"card-name\">{$nome}</div>
                        <p class=\"card-desc\" id=\"magazzino-{$id}\">Disponibilità: {$qty}</p>
                        <div class=\"card-price\">{$priceHtml}</div>
                    </div>
                </a>
                <button type=\"button\" class=\"wish-btn {$classe}\" onclick=\"wish(this, '{$id}')\">{$cuore}</button>
                <div class=\"card-bottom\">
                    <form method=\"get\" action=\"index.php\" onclick=\"event.stopPropagation()\">
                        <input type=\"hidden\" name=\"aggiungi\" value=\"{$id}\">
                        <input type=\"submit\" id=\"btn-prod-{$id}\" value=\"{$btnLabel}\" class=\"add-btn\" {$btnDisabled}>
                    </form>
                </div>
            </div>";
        }
    }
