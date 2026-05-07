<?php
require_once '../config/db.php';
require_once '../model/desenvolupador_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom  = trim($_POST['nom']  ?? '');
    $pais = trim($_POST['pais'] ?? '');

    if ($nom === '') {
        die("Error: el nom del desenvolupador és obligatori.");
    }

    insertarDev($pdo, $nom, $pais);

    header("Location: ../views/llista_devs.php");
    exit;
}

header("Location: ../views/llista_devs.php");
exit;
?>
