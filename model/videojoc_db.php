<?php
function obtenirTotsElsJocs($pdo) {
    $sql = "SELECT v.*, d.nom AS nom_dev
            FROM videojoc v
            LEFT JOIN desenvolupador d ON v.desenvolupador_id = d.id
            ORDER BY v.id ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function obtenirJocPerId($pdo, $id) {
    $sql  = "SELECT * FROM videojoc WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function insertarJoc($pdo, $titol, $genere, $preu, $data, $dev_id) {
    $sql = "INSERT INTO videojoc (titol, genere, preu, data_llancament, desenvolupador_id)
            VALUES (:titol, :genere, :preu, :data, :dev_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titol'  => $titol,
        ':genere' => $genere,
        ':preu'   => $preu,
        ':data'   => $data,
        ':dev_id' => $dev_id ?: null,
    ]);
}

function actualitzarJoc($pdo, $id, $titol, $genere, $preu, $data, $dev_id) {
    $sql = "UPDATE videojoc
            SET titol = :titol, genere = :genere, preu = :preu,
                data_llancament = :data, desenvolupador_id = :dev_id
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id'     => $id,
        ':titol'  => $titol,
        ':genere' => $genere,
        ':preu'   => $preu,
        ':data'   => $data,
        ':dev_id' => $dev_id ?: null,
    ]);
}

function esborrarJocDB($pdo, $id) {
    $sql  = "DELETE FROM videojoc WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
}
?>
