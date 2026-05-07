<?php
require_once '../config/db.php';
require_once '../model/desenvolupador_db.php';

$devs = obtenirTotsElsDevs($pdo);

include 'header.php';
?>

<h2>Llistat de Desenvolupadors</h2>

<a href="formulari_dev.php" class="btn-editar" style="display:inline-block; margin-bottom:1rem;">
    + Nou Desenvolupador
</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>País</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($devs as $dev): ?>
        <tr>
            <td><?= $dev['id'] ?></td>
            <td><?= htmlspecialchars($dev['nom']) ?></td>
            <td><?= htmlspecialchars($dev['pais'] ?? '—') ?></td>
            <td>
                <a href="../actions/esborrar_dev.php?id=<?= $dev['id'] ?>"
                   class="btn-perill"
                   onclick="return confirm('Segur que vols eliminar aquest desenvolupador?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
