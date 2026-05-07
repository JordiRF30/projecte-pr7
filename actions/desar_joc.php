<?php
require_once '../config/db.php';
require_once '../model/videojoc_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titol  = trim($_POST['titol']  ?? '');
    $genere = trim($_POST['genere'] ?? '');
    $preu   = $_POST['preu']   ?? '';
    $data   = $_POST['data']   ?? '';
    $dev_id = $_POST['dev_id'] ?? null;
    $id     = $_POST['id']     ?? null;

    if ($titol === '' || $genere === '' || $preu === '' || $data === '') {
        die("Error: tots els camps obligatoris han d'estar omplerts.");
    }

    if ($id) {
        actualitzarJoc($pdo, $id, $titol, $genere, $preu, $data, $dev_id);
    } else {
        insertarJoc($pdo, $titol, $genere, $preu, $data, $dev_id);
    }

    header("Location: ../views/llista.php");
    exit;
}

header("Location: ../views/llista.php");
exit;
?>
