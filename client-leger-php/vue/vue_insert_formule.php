<div class="form-card" style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:28px;margin-bottom:28px;">
    <h3 style="color:#ddd;margin-bottom:18px;">
        <?= $laFormule ? '✏️ Modifier la formule' : '➕ Ajouter une formule' ?>
    </h3>

    <form method="POST" action="admin.php?page=9">
        <div class="row">
            <div class="col-md-6 form-group">
                <label style="color:rgba(255,255,255,.6);font-size:13px;">Nom *</label>
                <input type="text" name="nom" class="form-control" required
                       placeholder="Nom de la formule"
                       style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:#fff;border-radius:9px;"
                       value="<?= htmlspecialchars($laFormule['nom'] ?? '') ?>">
            </div>
            <div class="col-md-6 form-group">
                <label style="color:rgba(255,255,255,.6);font-size:13px;">Label</label>
                <input type="text" name="label" class="form-control"
                       placeholder="Ex : Essentiel, Recommandé"
                       style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:#fff;border-radius:9px;"
                       value="<?= htmlspecialchars($laFormule['label'] ?? '') ?>">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 form-group">
                <label style="color:rgba(255,255,255,.6);font-size:13px;">Prix (€) *</label>
                <input type="number" step="0.01" name="prix" class="form-control" required
                       placeholder="0.00"
                       style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:#fff;border-radius:9px;"
                       value="<?= htmlspecialchars($laFormule['prix'] ?? '') ?>">
            </div>
            <div class="col-md-6 form-group">
                <label style="color:rgba(255,255,255,.6);font-size:13px;">Recommandée</label>
                <div><input type="checkbox" name="recommande" value="1" <?= ($laFormule && $laFormule['recommande']) ? 'checked' : '' ?>></div>
            </div>
        </div>
        <div class="form-group">
            <label style="color:rgba(255,255,255,.6);font-size:13px;">Description *</label>
            <textarea name="description"
                      class="form-control"
                      rows="4"
                      required
                      placeholder="Décrivez cette formule..."
                      style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:#fff;border-radius:9px;"><?= htmlspecialchars($laFormule['description'] ?? '') ?></textarea>
        </div>

        <?php if ($laFormule) : ?>
            <!-- Champ caché pour l'ID en modification -->
            <input type="hidden" name="num_formule"
                   value="<?= $laFormule['num_formule'] ?? '' ?>">
            <button type="submit" name="Modifier" class="btn btn-warning">
                💾 Enregistrer les modifications
            </button>
        <?php else : ?>
            <button type="submit" name="Valider" class="btn btn-success">
                ➕ Ajouter la formule
            </button>
        <?php endif; ?>

        <a href="admin.php?page=9" class="btn btn-secondary ml-2">Annuler</a>
    </form>
</div>
