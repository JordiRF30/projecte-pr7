<?php
function obtenirTotsElsDevs($pdo) {
    $sql  = "SELECT * FROM desenvolupador ORDER BY nom ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function insertarDev($pdo, $nom, $pais) {
    $sql  = "INSERT INTO desenvolupador (nom, pais) VALUES (:nom, :pais)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom'  => $nom,
        ':pais' => $pais,
    ]);
}

function esborrarDev($pdo, $id) {
    $sql  = "DELETE FROM desenvolupador WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
}
?>
