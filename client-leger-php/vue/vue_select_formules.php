<h3>Liste des Formules
    <span class="badge badge-secondary" style="font-size:14px;margin-left:8px;">
        <?= isset($lesFormules) ? count($lesFormules) : 0 ?>
    </span>
</h3>
<br>

<!-- Filtre -->
<form method="POST" action="admin.php?page=9" class="form-inline mb-3">
    <input type="text" name="filtre" class="form-control mr-2"
           placeholder="Rechercher une formule..."
           value="<?= htmlspecialchars($filtre ?? '') ?>">
    <button type="submit" name="Filtrer" class="btn btn-outline-light btn-sm">🔍 Filtrer</button>
    <a href="admin.php?page=9" class="btn btn-outline-secondary btn-sm ml-2">Réinitialiser</a>
</form>

<?php if (empty($lesFormules)) : ?>
    <div class="alert alert-secondary">Aucune formule disponible pour le moment.</div>
<?php else : ?>

<table class="table table-dark table-bordered table-hover">
    <thead class="thead-dark">
        <tr>
            <th>N° Formule</th>
            <th>Nom</th>
            <th>Label</th>
            <th>Prix</th>
            <th>⭐</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lesFormules as $f) :
            $id   = $f['num_formule'] ?? $f['Num_Formule'] ?? $f['NUM_FORMULE'] ?? '';
            $desc = $f['description'] ?? $f['Description'] ?? $f['DESCRIPTION'] ?? '';
        ?>
        <tr>
            <td><?= htmlspecialchars($id) ?></td>
            <td><?= htmlspecialchars($f['nom'] ?? '') ?></td>
            <td><?= htmlspecialchars($f['label'] ?? '') ?></td>
            <td><?= htmlspecialchars($f['prix'] ?? '') ?> €</td>
            <td><?= !empty($f['recommande']) ? '⭐' : '' ?></td>
            <td><?= htmlspecialchars($desc) ?></td>
            <td>
                <a href="admin.php?page=9&action=edit&idformule=<?= $id ?>"
                   class="btn btn-warning btn-sm">✏️ Modifier</a>
                <a href="admin.php?page=9&action=sup&idformule=<?= $id ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Supprimer cette formule ?')">🗑️ Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php endif; ?>
