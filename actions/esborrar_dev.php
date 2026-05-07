<?php
require_once '../config/db.php';
require_once '../model/desenvolupador_db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    esborrarDev($pdo, $id);
}

header("Location: ../views/llista_devs.php");
exit;
?>
