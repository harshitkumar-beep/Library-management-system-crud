<?php
session_start();

$timeout_duration = 1800;

if (isset($_SESSION['LAST_ACTIVITY'])) {

    if ((time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {

        session_unset();
        session_destroy();

        header("Location: ../pages/login.php?timeout=true");
        exit();
    }
}

$_SESSION['LAST_ACTIVITY'] = time();
?>