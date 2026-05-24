<?php
// Session isolation per istanza applicazione
session_name('SESS_ECOMMERCE_MAIN');
session_start();

    $logged = true;
    if(!isset($_SESSION["email"])) {
        $logged = false;
    }

    $config = require("config.php");
    require_once "db.php";
    require_once "utils/carrello.php";
    require_once 'utils/filtro.php'; 

    require_once 'utils/load.php'; 

?>

<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>E-SHOP</title>
        <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Instrument+Sans:wght@400;500&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles/shop.css" type="text/css">
        <link rel="stylesheet" href="styles/chatbox.css" type="text/css">
        <script src="scripts/index.js"></script>   
    </head>
    <body>
        <nav>
            <ul class="nav-links">
                <?php
                    if($logged) {
                        ?> <li><a href="pages/logout.php">Logout</a></li> <?php

                        $isAdmin = $conn->query("SELECT admin FROM utente WHERE utente.email = '". $_SESSION["email"] ."'");
                        $isAdmin = $isAdmin -> fetch_all(MYSQLI_ASSOC);
                        if($isAdmin[0]["admin"] == "1") {
                            ?> <li><a href="pages/amministrazione.php">Amministrazione</a></li> <?php
                        }
                    } else {
                        ?> <li><a href="pages/login.php">Fai login</a></li> <?php
                    }
                ?>
            </ul>
            <div class="nav-right">
                <button class="cart-btn" onclick="openCart()">
                🛒 Carrello (<span id="cartCount"><?php echo $logged ? count($_SESSION["carrello"]) : "0"; ?></span>)
                </button>
            </div>
        </nav>

        <!-- CATS -->
        <?php $filtroAttivo = $_GET["filtro"] ?? "Tutti"; ?>
        <form method="get" class="cats">
            <input type='submit' class="cat-pill<?php echo $filtroAttivo === 'Tutti' ? ' active' : ''; ?>" name="filtro" value="Tutti">
            <input type='submit' class="cat-pill<?php echo $filtroAttivo === 'Preferiti' ? ' active' : ''; ?>" name="filtro" value="Preferiti">
            <?php
                $cat = $conn->query("SELECT * FROM categoria");
                $categorie = $cat -> fetch_all(MYSQLI_ASSOC);
                for($i = 0; $i < $cat->num_rows; $i++) {
                    $tipo = $categorie[$i]["tipo"];
                    $active = ($filtroAttivo === $tipo) ? ' active' : '';
                    echo "<input type='submit' class=\"cat-pill{$active}\" name=\"filtro\" value=\"" . htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8') . "\">";
                }
            ?>
        </form>

        <!-- PRODUCTS -->
        <div class="main" id="products">
            <div class="section-head">
                <h2 class="section-title">Prodotti <span id="filterLabel" style="color:var(--muted);font-weight:400;font-size:1rem"></span></h2>
                <a href="#" class="see-all">Vedi tutti →</a>
            </div>

            <div class="grid" id="grid">
                <?php
                    $prodotti = filtro($conn, $_GET["filtro"] ?? "Tutti", $_SESSION["email"] ?? null);
                    show($prodotti);
                ?>
            </div>
        </div>

        <!-- BANNER -->
        <div class="divider-banner">
            <div>
                <strong>🚚 Spedizione gratuita sopra i €<?php echo $config["spedizione_gratuita_min"]; ?></strong>
                <span style="display:block;margin-top:0.2rem">Reso facile entro 14 giorni</span>
            </div>
        </div>

        <!-- CART -->
        <div class="overlay" id="overlay" onclick="closeCart()"></div>
        <div class="drawer" id="drawer">
            <div class="drawer-head">
                <h3>Carrello 🛒</h3>
                <button class="close-btn" onclick="closeCart()">✕</button>
            </div>
            <div class="drawer-items" id="drawerItems">
                <?php
                    carrelloInit($conn);
                ?>
            </div>
            <div class="drawer-foot">
                <div class="drawer-total">
                    <span>Totale</span>
                    <span id="drawerTotal">€ <?php echo TotalPriceInit($conn); ?></span>
                </div>
                <form style="text-align: center;" method="POST">
                    <input type="submit" class="btn-clear-cart" name="svuota" value="Svuota Carrello" <?php echo $_SESSION["carrello"] ? "" : "disabled"; ?>>
                </form>
                <button class="btn-checkout" onclick="window.location.href='pages/CheckOut.php'" <?php echo $_SESSION["carrello"] ? "" : "disabled"; ?> >Vai al checkout</button>
            </div>
        </div>

        <!-- TOAST -->
        <div class="toast" id="toast"></div>

    </body>
</html>
