<?php
session_name('SESS_ECOMMERCE_MAIN');
session_start();

    if(!isset($_SESSION["email"])) {
        header("Location: ../index.php");
        exit;
    }

    $total = 0;
    $config = require_once dirname(__DIR__) . "/config.php";
    require_once dirname(__DIR__) . "/db.php";
    require_once dirname(__DIR__) . "/utils/carrello.php";

    foreach ($_SESSION["carrello"] as $id_prod => $item) {
        $total += prezzo($conn, $id_prod) * $item["quantita"];
    }

    if(isset($_POST["cardNumber"])) {
        require_once dirname(__DIR__) . "/db.php";
        $_SESSION["carrello"] = [];
        $conn->query("DELETE FROM carrello WHERE email_utente = '" . $_SESSION["email"] . "'");

        header("Location: ../index.php");
        exit;
    }

    $totale = TotalPriceInit($conn);
?>
<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Checkout</title>
        <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Instrument+Sans:wght@400;500&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../styles/main.css" type="text/css">
        <style>
            .checkout-large-container { width: min(900px, 100%); max-width: 860px; background: #ffffff; border-radius: 22px; padding: 2rem 1.8rem 1.8rem; box-shadow: 0 26px 60px rgba(15, 23, 42, 0.12); position: relative; }
            .back-fixed { position: absolute; top: 22px; left: 22px; display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.65rem 0.9rem; background: #eef2ff; border-radius: 999px; color: #1d4ed8; font-weight: 700; text-decoration: none; box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08); }
            .back-fixed:hover { background: #e0e7ff; }
            .checkout-header { text-align: center; margin-bottom: 1.25rem; padding-top: 0.5rem; }
            .checkout-header h1 { margin-bottom: 0.35rem; font-size: 2.2rem; }
            .checkout-header p { color: #334155; max-width: 760px; margin: 0 auto; line-height: 1.6; }
            .checkout-inner { display: grid; grid-template-columns: 1.4fr 0.95fr; gap: 1.2rem; align-items: start; }
            .checkout-form-panel,
            .checkout-summary-panel { background: #ffffff; border-radius: 20px; padding: 1.35rem; }
            .checkout-summary-panel { box-shadow: inset 0 0 0 1px rgba(226, 232, 240, 0.95); }
            .checkout-form-panel h2 { margin-bottom: 1rem; }
            .form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
            .checkout-summary-panel .summary-row { display: flex; justify-content: space-between; margin: 0.8rem 0; font-size: 0.97rem; }
            .checkout-summary-panel .summary-total { font-weight: 800; font-size: 1.03rem; }
            .checkout-summary-panel .summary-note { margin-top: 1rem; color: #475569; line-height: 1.6; }
            textarea { min-height: 110px; resize: vertical; }
            .back-link { display: inline-block; margin-top: 0.35rem; color: #2563EB; text-decoration: none; font-weight: 700; }
            .checkout-body { display: block; min-height: 100vh; background: #f8fafc; padding: 2rem 0 3rem; }
            .checkout-container { width: 100%; max-width: 980px; padding: 0 1rem; margin: 0 auto; }
            .checkout-large-container { margin: 0 auto; }
            .checkout-form .input-group { margin-bottom: 0.95rem; }
            .checkout-form input,
            .checkout-form select,
            .checkout-form textarea { padding: 12px 14px; border-radius: 14px; }
            textarea { min-height: 70px; resize: vertical; }
            .checkbox-field { padding: 0.9rem 1rem; border-radius: 14px; gap: 0.75rem; }
            @media (max-width: 820px) { .checkout-inner { grid-template-columns: 1fr; } .form-row { grid-template-columns: 1fr; } }
        </style>
    </head>
    <body class="checkout-body">
        <div class="checkout-large-container">
            <a class="back-fixed" href="../index.php">← Torna allo shop</a>
            <div class="checkout-header">
                <h1>Checkout</h1>
                <p>Completa l'ordine con consegna all'indirizzo scelto.</p>
            </div>

            <div class="checkout-inner">
                <section class="checkout-form-panel">
                    <div class="panel-top">
                        <h2>Dettagli di spedizione</h2>
                    </div>
                    <form class="checkout-form" method="post">
                        <div class="input-group">
                            <label for="destinazione">Destinazione</label>
                            <textarea id="destinazione" name="destinazione" rows="3" placeholder="Via, CAP, città, provincia" required></textarea>
                        </div>

                        <div class="input-group">
                            <label for="tipoCarta">Tipo di carta</label>
                            <select id="tipoCarta" name="tipoCarta" required>
                                <option value="">Seleziona tipo carta</option>
                                <option value="visa">Visa</option>
                                <option value="mastercard">Mastercard</option>
                                <option value="maestro">Maestro</option>
                                <option value="amex">American Express</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="input-group">
                                <label for="cardNumber">Numero carta</label>
                                <input id="cardNumber" name="cardNumber" type="number" inputmode="numeric" placeholder="0000 0000 0000 0000" max="9999 9999 9999 9999" min="000" required>
                            </div>
                            <div class="input-group">
                                <label for="cardName">Intestatario</label>
                                <input id="cardName" name="cardName" type="text" placeholder="Nome Cognome" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="input-group">
                                <label for="expiry">Scadenza</label>
                                <input id="expiry" name="expiry" type="month" placeholder="MM/AA" maxlength="5" required>
                            </div>
                            <div class="input-group">
                                <label for="cvv">CVV</label>
                                <input id="cvv" name="cvv" type="number" max="999" min="000" placeholder="123" maxlength="4" required>
                            </div>
                        </div>

                        <label class="checkbox-field">
                            <input type="checkbox" name="accetto" required>
                            <span>Ho preso visione dei termini e accetto le condizioni di vendita.</span>
                        </label>

                        <button class="login-btn order-button" type="submit">Valida ordine</button>
                    </form>
                </section>

                <aside class="checkout-summary-panel">
                    <h2>Riepilogo ordine</h2>
                    <div class="summary-row"><span>Prodotti</span><span><?php echo count($_SESSION["carrello"]); ?></span></div>
                    <div class="summary-row"><span>Totale stimato</span><span>€ <?php echo number_format($total, 2, ',', '.'); ?></span></div>
                    <div class="summary-row"><span>Spedizione</span><span>€<?php 
                        if($total < $config["spedizione_gratuita_min"]) {
                            $total+=10; 
                            echo "10";
                        } else echo '0'; 
                    ?></span></div>
                    <div class="summary-row summary-total"><span>Totale</span><span>€ <?php echo number_format($total, 2, ',', '.'); ?></span></div>
                    <p class="summary-note">Compila i campi con i dati della carta e conferma di aver preso visione prima di validare l'ordine.</p>
                </aside>
            </div>
        </div>
        <br/>
        <div class="toast" id="toast"></div>
    </body>
</html>
