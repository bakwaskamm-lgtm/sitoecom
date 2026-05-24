<?php
// Session isolation per istanza applicazione
session_name('SESS_ECOMMERCE_MAIN');
session_start();

    if (isset($_SESSION["email"])) {
        $_SESSION = [];
    }

    // Distrugge anche la sessione lato server
    session_destroy();

    header("Location: ../index.php");
    exit;
?>