<?php
session_name('SESS_ECOMMERCE_MAIN');
session_start();

    $config = require dirname(__DIR__) . "/config.php";
    require_once dirname(__DIR__) . "/db.php";
    require_once dirname(__DIR__) . "/utils/prodotto.php";
    require_once dirname(__DIR__) . "/utils/carrello.php";

    $logged = isset($_SESSION["email"]);

    if (isset($_GET["aggiungi"])) {
        $addId = (int)$_GET["aggiungi"];
        if ($logged && $addId > 0) {
            addCart($conn, (string)$addId);
        }
        header("Location: prodotto.php?id=" . $addId . ($logged ? "&added=1" : ""));
        exit;
    }

    $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
    $prodotto = getProdotto($conn, $id);

    if (!$prodotto) {
        header("Location: ../index.php");
        exit;
    }

    $prezzi = productPrezzi($prodotto);
    $img = productImageSrc($prodotto["nome"]);
    $desc = productDescrizione($prodotto);
    $esaurito = (int)$prodotto["quantita"] <= 0;
    $added = isset($_GET["added"]);

    $cuore = "🤍";
    $wishClass = "";
    if (isset($_SESSION["preferito"]) && in_array((string)$prodotto["id"], $_SESSION["preferito"], true)) {
        $cuore = "❤️";
        $wishClass = "on";
    }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($prodotto["nome"]); ?> — E-SHOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Instrument+Sans:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles/shop.css">
    <link rel="stylesheet" href="../styles/prodotto.css">
    <script src="../scripts/index.js"></script>
</head>
<body class="detail-body">
    <nav>
        <a href="../index.php" class="logo">E<span>-</span>SHOP</a>
        <ul class="nav-links">
            <li><a href="../index.php">Catalogo</a></li>
            <?php if ($logged) { ?>
                <li><a href="logout.php">Logout</a></li>
            <?php } else { ?>
                <li><a href="login.php">Login</a></li>
            <?php } ?>
        </ul>
    </nav>

    <main class="detail-page">
        <a class="detail-back" href="../index.php">← Torna al catalogo</a>

        <?php if ($added) { ?>
            <p class="detail-notice">Aggiunto al carrello.</p>
        <?php } ?>

        <article class="detail-grid">
            <div class="detail-media">
                <img src="../<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($prodotto["nome"]); ?>">
            </div>
            <div class="detail-info">
                <div class="detail-meta">
                    <span class="detail-cat"><?php echo htmlspecialchars($prodotto["categoria_nome"]); ?></span>
                    <?php if ($prezzi["sconto"] > 0) { ?>
                        <span class="detail-badge">-<?php echo (int)$prezzi["sconto"]; ?>%</span>
                    <?php } ?>
                </div>
                <p class="detail-brand"><?php echo htmlspecialchars($prodotto["brand"]); ?></p>
                <h1><?php echo htmlspecialchars($prodotto["nome"]); ?></h1>

                <div class="detail-price">
                    <?php if ($prezzi["sconto"] > 0) { ?>
                        <span class="price-main">€<?php echo $prezzi["prezzoScontato"]; ?></span>
                        <span class="price-old">€<?php echo $prezzi["prezzo"]; ?></span>
                    <?php } else { ?>
                        <span class="price-main">€<?php echo $prezzi["prezzo"]; ?></span>
                    <?php } ?>
                </div>

                <p class="detail-stock<?php echo $esaurito ? ' out' : ''; ?>" id="magazzino-<?php echo $id; ?>">
                    <?php echo $esaurito ? 'Esaurito' : '✓ Disponibili: ' . (int)$prodotto["quantita"] . ' pezzi'; ?>
                </p>

                <div class="detail-actions">
                    <button type="button" class="wish-btn detail-wish <?php echo $wishClass; ?>" onclick="wish(this, '<?php echo $id; ?>')"><?php echo $cuore; ?></button>
                    <?php if (!$esaurito && $logged) { ?>
                        <a class="add-btn detail-add" href="?aggiungi=<?php echo $id; ?>">Aggiungi al carrello</a>
                    <?php } elseif (!$logged) { ?>
                        <a class="add-btn detail-add" href="login.php">Accedi per acquistare</a>
                    <?php } else { ?>
                        <span class="add-btn detail-add disabled">Esaurito</span>
                    <?php } ?>
                </div>

                <section class="detail-desc">
                    <h2>Descrizione</h2>
                    <p><?php echo nl2br(htmlspecialchars($desc)); ?></p>
                </section>
            </div>
        </article>
    </main>
    <div class="toast" id="toast"></div>
</body>
</html>
