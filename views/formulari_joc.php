<?php
require_once '../config/db.php';
require_once '../model/videojoc_db.php';
require_once '../model/desenvolupador_db.php';

$id  = isset($_GET['id']) ? (int)$_GET['id'] : null;
$joc = null;

if ($id) {
    $joc = obtenirJocPerId($pdo, $id);
}

$devs = obtenirTotsElsDevs($pdo);

include 'header.php';
?>

<h2><?= $id ? "Editar: " . htmlspecialchars($joc['titol']) : "Afegir un nou videojoc" ?></h2>

<form action="../actions/desar_joc.php" method="POST">

    <?php if ($id): ?>
        <input type="hidden" name="id" value="<?= $id ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="titol">Títol del Videojoc:</label>
        <input type="text" id="titol" name="titol"
               placeholder="Ex: Elden Ring"
               value="<?= htmlspecialchars($joc['titol'] ?? '') ?>"
               required>
    </div>

    <div class="form-group">
        <label for="genere">Gènere:</label>
        <input type="text" id="genere" name="genere"
               placeholder="Ex: RPG, Acció..."
               value="<?= htmlspecialchars($joc['genere'] ?? '') ?>"
               required>
    </div>

    <div class="form-group">
        <label for="preu">Preu (€):</label>
        <input type="number" id="preu" name="preu"
               step="0.01" min="0"
               value="<?= $joc['preu'] ?? '' ?>"
               required>
    </div>

    <div class="form-group">
        <label for="data">Data de Llançament:</label>
        <input type="date" id="data" name="data"
               value="<?= $joc['data_llancament'] ?? '' ?>"
               required>
    </div>

    <div class="form-group">
        <label for="dev_id">Desenvolupador:</label>
        <select id="dev_id" name="dev_id">
            <option value="">-- Selecciona un desenvolupador --</option>
            <?php foreach ($devs as $dev): ?>
                <option value="<?= $dev['id'] ?>"
                    <?= (isset($joc['desenvolupador_id']) && $joc['desenvolupador_id'] == $dev['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($dev['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit">
        <?= $id ? "Guardar Canvis" : "Crear Videojoc" ?>
    </button>

</form>

<br>
<a href="llista.php">Cancel·lar</a>

<?php include 'footer.php'; ?>

