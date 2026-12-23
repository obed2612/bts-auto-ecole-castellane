<h3><?= ($lePlanning == null) ? 'Ajouter un Planning' : 'Modifier le Planning #' . $lePlanning['IDPLANNING'] ?></h3>

<form method="post">

    <table class="table table-bordered" style="max-width:600px;">

        <!-- LEÇON -->
        <tr>
            <td><label>Leçon</label></td>
            <td>
                <select name="idlecon" class="form-control">
                    <?php
                    $lesLecons = $unControleur->selectAllLecons("");
                    foreach ($lesLecons as $uneLecon) {
                        $selected = ($lePlanning != null && $lePlanning['IDLECON'] == $uneLecon['IDlecon']) ? 'selected' : '';
                        echo "<option value='" . $uneLecon['IDlecon'] . "' " . $selected . ">"
                           . htmlspecialchars($uneLecon['TITRE'])
                           . " (" . htmlspecialchars($uneLecon['TYPE_DE_LECON']) . ")"
                           . "</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>

        <!-- CANDIDAT — optionnel : laisser vide = créneau libre réservable depuis le front-office -->
        <tr>
            <td><label>Candidat</label></td>
            <td>
                <select name="idcandidat" class="form-control">
                    <option value="">-- Aucun (créneau libre) --</option>
                    <?php
                    $lesCandidats = $unControleur->selectAllCandidats("");
                    foreach ($lesCandidats as $unCandidat) {
                        $selected = ($lePlanning != null && $lePlanning['IDCANDIDAT'] == $unCandidat['IDcandidat']) ? 'selected' : '';
                        echo "<option value='" . $unCandidat['IDcandidat'] . "' " . $selected . ">"
                           . htmlspecialchars($unCandidat['NOM'] . " " . $unCandidat['PRENOM'])
                           . "</option>";
                    }
                    ?>
                </select>
                <small style="color:#888;">Laisser « Aucun » pour qu'un élève puisse réserver ce créneau en ligne.</small>
            </td>
        </tr>

        <!-- MONITEUR -->
        <tr>
            <td><label>Moniteur</label></td>
            <td>
                <select name="idmoniteur" class="form-control">
                    <?php
                    $lesMoniteurs = $unControleur->selectAllMoniteurs("");
                    foreach ($lesMoniteurs as $unMoniteur) {
                        $selected = ($lePlanning != null && $lePlanning['IDMONITEUR'] == $unMoniteur['IDmoniteur']) ? 'selected' : '';
                        echo "<option value='" . $unMoniteur['IDmoniteur'] . "' " . $selected . ">"
                           . htmlspecialchars($unMoniteur['NOM'] . " " . $unMoniteur['PRENOM'])
                           . "</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>

        <!-- DATE ET HEURE DE DÉBUT -->
        <tr>
            <td><label>Date et heure de début</label></td>
            <td>
                <input
                    type="datetime-local"
                    name="dateheuredebut"
                    class="form-control"
                    value="<?= ($lePlanning == null) ? '' : date('Y-m-d\TH:i', strtotime($lePlanning['DATEHEURDEBUT'])) ?>"
                    required
                >
            </td>
        </tr>

        <!-- DATE ET HEURE DE FIN -->
        <tr>
            <td><label>Date et heure de fin</label></td>
            <td>
                <input
                    type="datetime-local"
                    name="dateheuref"
                    class="form-control"
                    value="<?= ($lePlanning == null) ? '' : date('Y-m-d\TH:i', strtotime($lePlanning['DATEHEURFIN'])) ?>"
                    required
                >
            </td>
        </tr>

        <!-- ÉTAT -->
        <tr>
            <td><label>État</label></td>
            <td>
                <select name="etat" class="form-control">
                    <?php
                    $etats = [
                        'valide'     => 'Validé',
                        'en attente' => 'En attente',
                        'annule'     => 'Annulé',
                    ];
                    foreach ($etats as $val => $label) {
                        $selected = ($lePlanning != null && $lePlanning['ETAT'] == $val) ? 'selected' : '';
                        // Par défaut "valide" sélectionné à la création
                        if ($lePlanning == null && $val == 'valide') $selected = 'selected';
                        echo "<option value='" . $val . "' " . $selected . ">" . $label . "</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>

        <!-- BOUTONS -->
        <tr>
            <td>
                <input type="reset" value="Annuler" class="btn btn-secondary">
            </td>
            <td>
                <?php if ($lePlanning == null) : ?>
                    <input type="submit" name="Valider" value="Ajouter" class="btn btn-primary">
                <?php else : ?>
                    <input type="submit" name="Modifier" value="Enregistrer les modifications" class="btn btn-warning">
                <?php endif; ?>
            </td>
        </tr>

    </table>

    <!-- Champ caché ID planning en mode édition -->
    <?php if ($lePlanning != null) : ?>
        <input type="hidden" name="idplanning" value="<?= $lePlanning['IDPLANNING'] ?>">
    <?php endif; ?>

</form>
