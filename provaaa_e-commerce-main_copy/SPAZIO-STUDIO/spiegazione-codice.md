# SPIEGAZIONE COMPLETA DEL SITO E-COMMERCE

## INDICE
1. [Configurazione Base](#1-configphp)
2. [Database](#2-dbphp)
3. [Index.php - Homepage](#3-indexphp)
4. [Utils - Carrello](#4-utilscarrellophp)
5. [Utils - Filtro e Show](#5-utilsfiltrophp)
6. [Utils - Load](#6-utilsloadphp)
7. [Utils - Prodotto](#7-utilsprodotttophp)
8. [Pagine Accessorie](#8-altre-pagine)
9. [API JavaScript](#9-api)
10. [Domande Tipiche d'Esame](#10-domande-esame)

---

## 1. config.php

```php
<?php
```
 apertura tag PHP. Tutto il codice PHP inizia con `<?php`

```php
    $config = array(
```
 creo un array chiamato `$config` che contiene tutte le configurazioni del sito

```php
        "db" => array(
```
 dentro config ho un sott_array chiamato "db" per le impostazioni del database

```php
            "host" => "localhost",
```
 host del database = "localhost" (XAMPP usa sempre localhost)

```php
            "name" => "carrello",
```
 nome del database MySQL a cui ci colleghiamo si chiama "carrello"

```php
            "user" => "root",
```
 username MySQL - su XAMPP default è "root"

```php
            "pw" => ""
```
 password MySQL - su XAMPP default è vuota ("")

```php
        "spedizione_gratuita_min" => 40,
```
 soglia per spedizione gratuita: se spendi ≥ €40, spedizione gratis

```php
    );

    return $config;
```
 restituisco l'array config a chiunque lo richieda con `require("config.php")`

---

## 2. db.php

```php
<?php
    $config = require("config.php");
```
 prendo le configurazioni da config.php

```php
    $conn = new mysqli($config["db"]["host"], $config["db"]["user"], $config["db"]["pw"], $config["db"]["name"]);
```
 creo OGGETTO connessione MySQLi passando host, user, password, nome db

```php
    if ($conn->connect_error != null) {
```
 se c'è un errore di connessione...

```php
        die('Errore di connessione (' . $conn->connect_errno . ') '. $conn->connect_error);
```
 ...fermo tutto e stampo errore. `die()` = ferma l'esecuzione

---

## 3. index.php

### Inizio e Sessione

```php
<?php
    session_start();
```
 **IMPORTANTE**: `session_start()` avvia il sistema di sessioni PHP. Senza di questo, $_SESSION non funziona. Deve essere PRIMA di qualsiasi output HTML.

```php
    $logged = true;
    if(!isset($_SESSION["email"])) {
        $logged = false;
    }
```
 controllo se l'utente è loggato. `isset()` verifica se una variabile esiste. Se non c'è $_SESSION["email"], l'utente non è loggato.

### Include dei file

```php
    $config = require("config.php");
```
 carico configurazioni

```php
    require_once "db.php";
```
 include il file db.php (connessione database). require_once = include ma se è già stato incluso non lo include di nuovo

```php
    require_once "utils/carrello.php";
```
 includo le funzioni del carrello

```php
    require_once 'utils/filtro.php';
```
 includo le funzioni di filtro

```php
    require_once 'utils/load.php';
```
 includo le funzioni di caricamento iniziale (init carrello da DB)

### HTML - Navigation

```php
    if($logged) {
        ?> <li><a href="pages/logout.php">Logout</a></li> <?php
```
 se l'utente è loggato, mostro il link logout

```php
        $isAdmin = $conn->query("SELECT admin FROM utente WHERE utente.email = '". $_SESSION["email"] ."'");
```
 Query SQL: seleziona il campo "admin" dalla tabella "utente" dove l'email corrisponde all'email dell'utente loggato

```php
        $isAdmin = $isAdmin -> fetch_all(MYSQLI_ASSOC);
```
 fetch_all(MYSQLI_ASSOC) = recupera tutti i risultati come array associativo

```php
        if($isAdmin[0]["admin"] == "1") {
            ?> <li><a href="pages/amministrazione.php">Amministrazione</a></li> <?php
        }
```
 se l'utente è admin (admin = 1), mostro il link alla dashboard admin

### Filtri Categorie

```php
    $filtroAttivo = $_GET["filtro"] ?? "Tutti";
```
 Prendo il parametro "filtro" dall'URL. `?? "Tutti"` = se non esiste, usa "Tutti" come default

```php
    <form method="get" class="cats">
```
 form con metodo GET (i parametri finiscono nell'URL, es: index.php?filtro=Elettronica)

```php
        <input type='submit' class="cat-pill<?php echo $filtroAttivo === 'Tutti' ? ' active' : ''; ?>" name="filtro" value="Tutti">
```
 Stampo il pulsante "Tutti". Se `$filtroAttivo` è "Tutti", aggiungo la classe CSS "active"

```php
        $cat = $conn->query("SELECT * FROM categoria");
```
 Query: seleziona TUTTO dalla tabella categoria

```php
        $categorie = $cat -> fetch_all(MYSQLI_ASSOC);
```
 Recupero tutte le categorie come array

```php
        for($i = 0; $i < $cat->num_rows; $i++) {
```
 ciclo for per ogni categoria trovata

```php
            $tipo = $categorie[$i]["tipo"];
```
 prendo il nome della categoria (campo "tipo")

```php
            $active = ($filtroAttivo === $tipo) ? ' active' : '';
```
 se il filtro attivo corrisponde a questa categoria, aggiungo classe "active"

```php
            echo "<input type='submit' class=\"cat-pill{$active}\" name=\"filtro\" value=\"" . htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8') . "\">";
```
 Stampo pulsante categoria. **htmlspecialchars()** è una sicurezza fondamentale: converte caratteri speciali in entità HTML per prevenire XSS (cross-site scripting)

### Griglia Prodotti

```php
    $prodotti = filtro($conn, $_GET["filtro"] ?? "Tutti", $_SESSION["email"] ?? null);
```
 Chiamo la funzione `filtro()` che filtra i prodotti per categoria o preferiti

```php
    show($prodotti);
```
 Chiamo la funzione `show()` che stampa HTML di tutte le card prodotti

### Banner Spedizione

```php
    <strong>🚚 Spedizione gratuita sopra i €<?php echo $config["spedizione_gratuita_min"]; ?></strong>
```
 Stampo la soglia spedizione gratuita (€40) presa da config.php

### Carrello (Drawer)

```php
    <div class="overlay" id="overlay" onclick="closeCart()"></div>
```
 Div trasparente che si sovrappone alla pagina quando il carrello è aperto. Click chiude il carrello.

```php
    <div class="drawer" id="drawer">
```
 Il carrello è un "drawer" (pannello laterale che scorre da destra)

```php
    <?php carrelloInit($conn); ?>
```
 Chiamo la funzione `carrelloInit()` che stampa tutti i prodotti nel carrello

```php
    <?php echo TotalPriceInit($conn); ?>
```
 Stampo il prezzo totale del carrello

```php
    <form style="text-align: center;" method="POST">
        <input type="submit" class="btn-clear-cart" name="svuota" value="Svuota Carrello">
    </form>
```
 Form POST per svuotare il carrello. Il name="svuota" viene controllato in load.php

```php
    <button class="btn-checkout" onclick="window.location.href='pages/CheckOut.php'">
```
 Bottone che porta alla pagina di checkout

---

## 4. utils/carrello.php

### Funzioni helper prodotto

```php
    function productSlug($nome) {
        $slug = strtolower(trim($nome));
```
 Converte il nome in minuscolo e rimuove spazi all'inizio/fine

```php
        $slug = str_replace([' ', "'", '’', '(', ')'], ['-', '', '', '', ''], $slug);
```
 Sostituisce spazi, apostrofi e parentesi con trattini o niente

```php
        $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
```
 Rimuove tutti i caratteri non alfanumerici (solo a-z, 0-9 e - restano)

```php
        $slug = preg_replace('/-+/', '-', $slug);
```
 Sostituisce sequenze multiple di trattini con un singolo trattino

```php
        return trim($slug, '-');
```
 Rimuove trattini all'inizio e fine
 Esempio: "Air Force 1 Low" → "air-force-1-low"

```php
    function productImageSrc($nome) {
        $dir = dirname(__DIR__) . '/assets/';
```
 dirname(__DIR__) = directory padre (risale di un livello da utils/ a root/)

```php
        $exts = ['png', 'jpg', 'jpeg', 'webp'];
```
 Estensioni immagini supportate

```php
        $targetSlug = productSlug($nome);
```
 Creo lo slug del prodotto per trovare l'immagine

```php
        foreach ($exts as $ext) {
            if (file_exists($dir . $targetSlug . '.' . $ext)) {
                return "assets/{$targetSlug}.{$ext}";
            }
        }
```
 Provo a cercare l'immagine con ogni estensione

```php
        foreach (scandir($dir) as $file) {
```
 scandir() = legge tutti i file in una directory

```php
            if (productSlug(pathinfo($file, PATHINFO_FILENAME)) === $targetSlug) {
```
 Confronto lo slug del nome file con lo slug cercato

```php
        return "assets/{$targetSlug}.png";
```
 Se non trovo nulla, ritorno un default (potrebbe non esistere)

### CarrelloInit - Stampa carrello HTML

```php
    function carrelloInit($conn) {
        if(!isset($_SESSION["email"])) {
            echo "<p class=\"drawer-empty\">Devi essere registrato per accedere a queste funzionalità 😶</p>";
```
 Se non c'è email in sessione (non loggato), mostro messaggio

```php
        } else if (isset($_SESSION["carrello"]) && !empty($_SESSION["carrello"])) {
```
 Se esiste il carrello E non è vuoto...

```php
            foreach ($_SESSION["carrello"] as $id => $info) {
```
 Ciclo su ogni elemento del carrello. `$id` = id prodotto, `$info` = array con nome, prezzo, quantità

```php
                echo "<div class=\"drawer-item\">...
                    <img src=\"" . productImageSrc($info["nome"]) . "\">
```
 Stampo immagine del prodotto usando la funzione helper

```php
                    <button class=\"qty-btn qty-minus\" onclick=\"changeQuantity('" . $id . "', -1)\">−</button>
```
 Bottone per diminuire quantità. Chiamata JavaScript con id prodotto e azione -1

```php
                    <form method=\"post\">
                        <input type=\"hidden\" name=\"remove\" value=\"" . $id . "\" >
                        <input type=\"submit\" class=\"di-rm\" value=\"✕ rimuovi\">
                    </form>
```
 Form nascosto POST per rimuovere prodotto. Il name="remove" viene controllato in load.php

### TotalPriceInit - Calcola totale

```php
    function TotalPriceInit($conn) {
        if (empty($_SESSION["carrello"])) {
            echo "0.00";
            return;
        }
```
 Se carrello vuoto, stampa 0.00 e esci (return senza valore)

```php
        $totale = 0;
        foreach ($_SESSION["carrello"] as $id => $info) {
            $prezzoUnitario = prezzo($conn, $id);
```
 Per ogni prodotto, prendo il prezzo (con sconto se applicabile)

```php
            $totale += $prezzoUnitario * (int)$info["quantita"];
```
 Moltiplico prezzo × quantità e sommo al totale

```php
        return number_format($totale, 2, ',', '');
```
 number_format(num, 2, ',', '') = formatta con 2 decimali, virgola come separatore decimale, niente separatore migliaia
 Esempio: 1234.56 → "1.234,56"

### prezzo - Prezzo con sconto

```php
    function prezzo($conn, $id_prod) {
        if (!isset($_SESSION['carrello'])) return;
```
 Se non esiste carrello, esci

```php
        $res = $conn->query("SELECT prodotto.sconto FROM prodotto WHERE id = '$id_prod'");
```
 Query per prendere lo sconto del prodotto

```php
        if($res->num_rows != 1) {
            return $_SESSION["carrello"][$id_prod]["prezzo"];
        }
```
 Se non trovo il prodotto, ritorno il prezzo originale dalla sessione

```php
        $sconto = $res->fetch_assoc();
        return round($_SESSION["carrello"][$id_prod]["prezzo"] * (1 - $sconto["sconto"] / 100), 2);
```
 Altrimenti calcolo prezzo scontato: prezzo × (1 - sconto/100)
 Esempio: €100 con 20% sconto = 100 × 0.8 = €80

### addCart - Aggiungi al carrello

```php
    function addCart($conn, $id_prod) {
        if(!isset($id_prod, $_SESSION["email"])) {
            return 0;
        }
```
 Se non c'è id prodotto o utente non loggato, ritorna 0 (errore)

```php
        $prodotto = $conn->query("SELECT * FROM prodotto WHERE prodotto.id = '" . $id_prod . "'");
```
 Query per prendere i dati del prodotto

```php
        if($prodotto["quantita"] > 0) {
```
 Se c'è disponibilità...

```php
            $conn->query("UPDATE prodotto SET prodotto.quantita = prodotto.quantita - 1 WHERE id = '" . $id_prod . "'");
```
 Decremente la quantità in magazzino di 1

```php
            $exist = $conn->query("SELECT * FROM carrello WHERE carrello.id_prod = '" . $id_prod . "' AND  carrello.email_utente = '" . $_SESSION["email"] . "'");
```
 Controllo se il prodotto è già nel carrello dell'utente

```php
            if($exist->num_rows == 0) {
                $conn->query("INSERT INTO carrello (email_utente, id_prod, quantita) VALUES (...)");
```
 Se non esiste, INSERT nuovo record

```php
            } else {
                $conn->query("UPDATE carrello SET carrello.quantita = carrello.quantita + 1 WHERE ...");
```
 Se esiste, aumento la quantità di 1

```php
            if(!isset($_SESSION["carrello"][$id_prod])) {
                $_SESSION["carrello"][$id_prod] = [
                    'quantita' => 1,
                    'nome' => $prodotto["nome"],
                    'prezzo' => $prodotto["prezzo"]
                ];
```
 Aggiungo al carrello sessione se non esiste

```php
            } else {
                $_SESSION["carrello"][$id_prod]['quantita']++;
```
 Altrimenti incremento solo la quantità

### clear - Svuota carrello

```php
    function clear($conn) {
        foreach ($_SESSION['carrello'] as $id_prod => $prodotto) {
            if ($prodotto['quantita'] > 0) {
                $conn->query("UPDATE prodotto SET prodotto.quantita = prodotto.quantita + " . $prodotto['quantita'] . " WHERE prodotto.id = '" . $id_prod . "'");
            }
        }
```
 Quando si svuota il carrello, ripristino le quantità in magazzino (reverse dell'acquisto)

```php
        $conn->query("DELETE FROM carrello WHERE email_utente = '" . $email . "'");
```
 Cancello tutti i record dalla tabella carrello

```php
        $_SESSION['carrello'] = [];
```
 Svuoto l'array carrello in sessione

---

## 5. utils/filtro.php

### filtro - Filtra prodotti per categoria

```php
    function filtro($conn, $filtro = "Tutti", $email = null) {
```
 Funzione con 3 parametri: connessione, tipo filtro (default "Tutti"), email (default null)

```php
        if ($filtro === "Preferiti" && $email) {
            $sql = "SELECT prodotto.*, categoria.tipo
                    FROM prodotto
                    JOIN categoria ON prodotto.categoria = categoria.id
                    JOIN preferito ON prodotto.id = preferito.id_prod
                    WHERE preferito.email_utente = '" . $_SESSION["email"] . "'";
```
 Se filtro è "Preferiti" e utente loggato: JOIN tra prodotto, categoria e preferito

```php
        } else if ($filtro === "Tutti") {
            $sql = "SELECT prodotto.*, categoria.tipo
                    FROM prodotto
                    JOIN categoria ON prodotto.categoria = categoria.id";
```
 Se filtro è "Tutti": seleziona tutti i prodotti

```php
        } else {
            $sql = "SELECT prodotto.*, categoria.tipo
                    FROM prodotto
                    JOIN categoria ON prodotto.categoria = categoria.id
                    WHERE categoria.tipo = '" . $filtro . "'";
```
 Altrimenti: filtra per categoria specifica (es. "Elettronica")

```php
        $prod = $conn->query($sql);
        return $prod->fetch_all(MYSQLI_ASSOC);
```
 Esegue query e ritorna array associativo di prodotti

### show - Stampa card prodotto

```php
    function show($prodotti) {
        for ($i = 0; $i < count($prodotti); $i++) {
            $p = $prodotti[$i];
```
 Ciclo su ogni prodotto nell'array

```php
            if (isset($_SESSION["preferito"])) {
                $cuore = in_array($p["id"], $_SESSION["preferito"]) ? "❤️" : "🤍";
```
 Se esistono preferiti in sessione e l'id del prodotto è nell'array, cuore pieno (❤️)

```php
            } else {
                $cuore = "🤍";
```
 Altrimenti cuore vuoto

```php
            $prezzo = $p["prezzo"];
            $sconto = (int)($p["sconto"] ?? 0);
            $prezzoScontato = $prezzo;
```
 Prendo prezzo e sconto (default 0 se non c'è sconto)

```php
            if ($sconto > 0) {
                $prezzoScontato = $prezzo * (1 - $sconto / 100);
```
 Se c'è sconto, calcolo il nuovo prezzo

```php
            $url = "pages/prodotto.php?id=" . $id;
```
 URL per la scheda prodotto con parametro id

```php
            $btnDisabled = (isset($_SESSION["email"]) && $qty > 0) ? "" : "disabled";
```
 Se utente loggato E c'è disponibilità,abilita pulsante; altrimenti disabilita

```php
            $btnLabel = $qty > 0 ? "Aggiungi" : "Esaurito";
```
 SeDisponibilità > 0 mostra "Aggiungi", altrimenti "Esaurito"

```php
            echo "<div id=\"prodotto-{$id}\" class=\"card\"...>
                <a href=\"{$url}\" ...>
                    <img src=\"{$img}\" ...>
                    <div class=\"card-body\">
                        <div class=\"card-brand\">{$brand}</div>
                        <div class=\"card-name\">{$nome}</div>
                        <p class=\"card-desc\">Disponibilità: {$qty}</p>
                        <div class=\"card-price\">{$priceHtml}</div>
                    </div>
                </a>
                <button type=\"button\" class=\"wish-btn {$classe}\" onclick=\"wish(this, '{$id}')\">{$cuore}</button>
```
 wish-btn è il bottone cuore per i preferiti. onclick chiama funzione JS wish()

```php
                <form method=\"get\" action=\"index.php\" onclick=\"event.stopPropagation()\">
                    <input type=\"hidden\" name=\"aggiungi\" value=\"{$id}\">
                    <input type=\"submit\" class=\"add-btn\" {$btnDisabled}>
                </form>
```
 Form nascosto per aggiungere al carrello. name="aggiungi" viene controllato in load.php
 event.stopPropagation() = ferma la propagazione del click (non attiva il link della card)

---

## 6. utils/load.php

```php
    if(!isset($_SESSION["preferito"]) && isset($_SESSION["email"])) {
```
 Se non ho ancora caricato i preferiti E l'utente è loggato...

```php
        $prod = $conn->query("SELECT prodotto.id FROM prodotto JOIN preferito ON prodotto.id = preferito.id_prod WHERE preferito.email_utente = '" .  $_SESSION["email"] . "'");
```
 Query per prendere tutti gli id dei prodotti preferiti dall'utente

```php
        for($i = 0; $i < count($prod_preferiti); $i++) {
            $_SESSION["preferito"][] = $prod_preferiti[$i]["id"];
        }
```
 Li salvo nell'array di sessione

```php
    if(!isset($_SESSION["carrello"]) && isset($_SESSION["email"])) {
        $_SESSION["carrello"] = [];
        $prodotti = $conn->query("SELECT carrello.id_prod, carrello.quantita, prodotto.nome, prodotto.prezzo FROM carrello JOIN prodotto ON carrello.id_prod = prodotto.id WHERE email_utente = '" . $_SESSION["email"] . "'");
```
 Stesso principio per il carrello: se non è in sessione, lo carico dal database

```php
    if(isset($_GET["aggiungi"])) {
        addCart($conn, $_GET["aggiungi"]);
    }
```
 Se nell'URL c'è "?aggiungi=X", aggiungo il prodotto X al carrello

```php
    if(isset($_POST["svuota"])) {
        clear($conn);
    }
```
 Se il form ha inviato "svuota" (name="svuota"), svuoto il carrello

```php
    if(isset($_POST["remove"])) {
        removeProduct($conn, $_POST["remove"]);
    }
```
 Se il form ha inviato "remove" con un id, rimuovo quel prodotto

---

## 7. utils/prodotto.php

```php
    function getProdotto($conn, $id) {
        $id = (int)$id;
        if ($id <= 0) {
            return null;
        }
```
 Cast a intero per sicurezza (evita SQL injection). Se id non valido, return null.

```php
        $res = $conn->query("SELECT prodotto.*, categoria.tipo AS categoria_nome FROM prodotto JOIN categoria ON prodotto.categoria = categoria.id WHERE prodotto.id = $id");
```
 JOIN per prendere prodotto E nome categoria (non solo id categoria)

```php
        return ($res && $res->num_rows === 1) ? $res->fetch_assoc() : null;
```
 Se risultato esiste ed è uno solo, ritorna array; altrimenti null

```php
    function productDescrizione($row) {
        if (!empty(trim($row['descrizione'] ?? ''))) {
            return $row['descrizione'];
        }
        return $row['nome'] . ' di ' . $row['brand'] . '. Scopri tutti i dettagli...';
    }
```
 Se c'è descrizione nel DB, usala; altrimenti genera una descrizione automatica

```php
    function productPrezzi($row) {
        $prezzo = (float)$row['prezzo'];
        $sconto = (int)($row['sconto'] ?? 0);
        $prezzoScontato = $sconto > 0 ? $prezzo * (1 - $sconto / 100) : $prezzo;
        return [
            'prezzo' => number_format($prezzo, 2, ',', '.'),
            'prezzoScontato' => number_format($prezzoScontato, 2, ',', '.'),
            'sconto' => $sconto,
        ];
    }
```
 Calcola prezzi (normale e scontato) e li ritorna come array

---

## 8. Altre Pagine

### pages/prodotto.php

```php
    if (isset($_GET["aggiungi"])) {
        $addId = (int)$_GET["aggiungi"];
        if ($logged && $addId > 0) {
            addCart($conn, (string)$addId);
        }
        header("Location: prodotto.php?id=" . $addId . ($logged ? "&added=1" : ""));
        exit;
    }
```
 Se "?aggiungi=X" nell'URL: aggiungo al carrello, poi ridireziono a "?id=X&added=1" (se loggato) per mostrare messaggio di conferma

### pages/login.php

```php
    if (password_verify($password_inserita, $utente[0]['password'])){
        $_SESSION["email"] = $utente[0]["email"];
```
 password_verify() verifica che la password inserita corrisponda all'hash nel DB

### pages/registra.php

```php
    $password = password_hash($password, PASSWORD_DEFAULT);
    $conn->query("INSERT INTO utente (...) VALUES ('$email', '$password', ...)");
```
 password_hash() CRITTOGRAFA la password prima di salvarla nel DB. Mai salvare password in chiaro!

### pages/CheckOut.php

```php
    if(isset($_POST["cardNumber"])) {
        $_SESSION["carrello"] = [];
        $conn->query("DELETE FROM carrello WHERE email_utente = '" . $_SESSION["email"] . "'");
        header("Location: ../index.php");
        exit;
    }
```
 Quando si completa l'ordine (POST con cardNumber): svuoto carrello e DB, torno alla home

```php
    if($total < $config["spedizione_gratuita_min"]) {
        $total+=10;
    }
```
 Se totale < €40, aggiungo €10 di spedizione altrimenti spedizione gratis

### pages/amministrazione.php

```php
    $conn->query("UPDATE utente set admin = ". ($utente[0]["admin"] == 1 ? 0 : 1) ." WHERE ...");
```
 Toggle admin: se era admin (1) diventa utente (0), se era utente (0) diventa admin (1)

```php
    if (!isset($_FILES["img"]) || $_FILES["img"]["error"] !== UPLOAD_ERR_OK) {
        $productMsg = "Seleziona un'immagine valida.";
    }
```
 $_FILES = array PHP che contiene i file caricati via form. UPLOAD_ERR_OK = nessun errore

```php
    move_uploaded_file($file_tmp, $dest)
```
 move_uploaded_file() sposta il file temporaneo nella cartella assets/

---

## 9. API (JavaScript)

### api/togglePref.php

```php
    header('Content-Type: application/json');
```
 Dico al browser che la risposta sarà in formato JSON

```php
    if(($key = array_search($_POST['togglePref'], $_SESSION["preferito"])) !== false) {
        unset($_SESSION["preferito"][$key]);
```
 array_search() cerca un valore in un array e ritorna la chiave. Se trovato, lo rimuovo con unset()

```php
        $query = "DELETE FROM preferito WHERE ... ";
        $action = 0; // 0 = rimosso, 1 = aggiunto
```
 DELETE dal DB se già era nei preferiti

### scripts/index.js

```javascript
    function wish(btn, productId) {
        fetch("api/togglePref.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `togglePref=${encodeURIComponent(productId)}`
        })
```
 fetch() = funzione JS per fare richieste HTTP. Invia POST a togglePref.php

```javascript
        .then(response => response.json())
        .then(data => {
            if(data.action === 0) {
                btn.classList.remove('on');
                btn.textContent = '🤍';
            } else {
                btn.classList.add('on');
                btn.textContent = '❤️';
            }
            toast(data.msg);
        })
```
 Parse risposta JSON e aggiorno UI: cambio emoji cuore e mostro toast

```javascript
    function changeQuantity(id, action) {
        fetch("api/carrello/changeQuantity.php", {
            method: "POST",
            body: `prodotto=${id}&action=${action}`
        })
        .then(data => {
            document.getElementById('qty-' + id).textContent = data.quantity;
            document.getElementById('cartCount').textContent = data.count;
            document.getElementById('drawerTotal').textContent = '€ ' + data.total;
```
 update tutte le parti della UI: quantità, count carrello, totale

---

## 10. DOMANDE TIPICHE D'ESAME

### Q: Cos'è una sessione PHP?
**A:** Una sessione è un modo per conservare dati utente tra le pagine. `$_SESSION` è un array speciale che persiste finché il browser non viene chiuso. Ogni utente ha una sessione diversa.

### Q: Differenza tra require e include?
**A:** `require` ferma l'esecuzione se il file non viene trovato, `include` continua (con warning). `require_once` include solo se non è già stato incluso (evita duplicati).

### Q: Cos'è MySQLi?
**A:** MySQLi ("MySQL Improved") è un'estensione PHP per comunicare con MySQL in modo Orientato agli Oggetti.

### Q: Cos'è SQL Injection e come prevenirla?
**A:** SQL Injection = inserire codice SQL malizioso negli input. Prevenzione: usare `htmlspecialchars()` per l'output HTML, o meglio Prepared Statements. In questo codice si usa anche `real_escape_string()`.

### Q: Cos'è XSS?
**A:** Cross-Site Scripting = inserire codice JavaScript malizioso in un sito. Prevenzione: `htmlspecialchars()` converte caratteri speciali come `<` `>` in `&lt;` `&gt;`.

### Q: Perché password_hash() e password_verify()?
**A:** `password_hash()` crittografa la password (mai salvarle in chiaro!). `password_verify()` verifica se una password corrisponde a un hash.

### Q: JOIN SQL - come funziona?
**A:** JOIN unisce tabelle basandosi su una condizione. In questo sito:
- `JOIN categoria ON prodotto.categoria = categoria.id` = per ogni prodotto, prendo il nome categoria invece dell'id numerico

### Q: Cos'è una API REST?
**A:** Un'API REST è un'interfaccia che riceve richieste e restituisce risposte (spesso in JSON). In questo sito:
- `api/togglePref.php` riceve POST, restituisce JSON
- `api/aggiungi.php` idem
- `api/carrello/changeQuantity.php` idem

### Q: Spiega il flusso completo di "aggiungere al carrello"
**A:**
1. Utente clicca "Aggiungi" su un prodotto
2. Form invia GET "?aggiungi=ID" a index.php
3. load.php controlla GET["aggiungi"] e chiama addCart()
4. addCart() decrementa qty in magazzino, aggiorna DB carrello, aggiorna $_SESSION
5. La pagina si ricarica con il prodotto nel carrello

### Q: Spiega il flusso completo di "checkout"
**A:**
1. Utente clicca "Vai al checkout" → CheckOut.php
2. Se non loggato → ridireziona a index.php
3. Utente compila form carta (POST)
4. CheckOut.php: svuota $_SESSION["carrello"], DELETE da DB carrello
5. Ridireziona a index.php

### Q: Cos'è il carrello rapido vs carrello lento?
**A:** In questo progetto il "carrello rapido" è probabilmente un concetto di velocità. Il carrello usa sia sessione PHP (veloce, per UI) che DB MySQL (persistente, sopravvive tra sessioni).

### Q: Come funziona il sistema preferiti?
**A:**
1. Al login, load.php carica i preferiti dal DB in $_SESSION["preferito"]
2. Toggle tramite api/togglePref.php (AJAX)
3. togglePref.php fa INSERT o DELETE nella tabella preferito
4. UI aggiornata via JavaScript (cambia emoji cuore)

---

## SCHEMA RIASSUNTIVO DEL FLUSSO

```
UTENTE VISITA index.php
        ↓
load.php → carica carrello E preferiti da DB a sessione
        ↓
utente vede prodotti (filtrati per categoria)
        ↓
utente clicca "Aggiungi" → form GET ?aggiungi=X
        ↓
load.php → addCart() → decrementa magazzino, aggiunge a sessione E DB
        ↓
utente clicca carrello (drawer)
        ↓
carrelloInit() → stampa prodotti da $_SESSION
        ↓
utente va al checkout
        ↓
CheckOut.php → POST con dati carta
        ↓
savuota carrello in sessione E DB
        ↓
torna alla home
```

---

**BUONA FORTUNA PER L'INTERROGAZIONE! 🍀**
