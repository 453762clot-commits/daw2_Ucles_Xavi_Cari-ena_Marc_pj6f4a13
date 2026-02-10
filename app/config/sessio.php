<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function comprovar_sessio() {
    if (!isset($_SESSION['usuari_id'])) {
        header("Location: /login.php");
        exit();
    }
}

function esta_loguejat() {
    return isset($_SESSION['usuari_id']);
}

function es_admin() {
    return isset($_SESSION['usuari_tipus']) && $_SESSION['usuari_tipus'] === 'administrador';
}

function es_treballador() {
    return isset($_SESSION['usuari_tipus']) && $_SESSION['usuari_tipus'] === 'treballador';
}

function requerir_admin() {
    comprovar_sessio();
    if (!es_admin()) {
        header("Location: /error.php?tipus=autoritzacio");
        exit();
    }
}

function requerir_treballador() {
    comprovar_sessio();
    if (!es_treballador()) {
        header("Location: /error.php?tipus=autoritzacio");
        exit();
    }
}
?>
