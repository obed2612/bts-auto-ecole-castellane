<h3>Ajout d'un Moniteur</h3>
<form method="post">
    <table>
        <tr>
            <td>Nom :</td>
            <td><input type="text" name="nom" value="<?= ($leMoniteur == null) ? '' : $leMoniteur['NOM'] ?>"></td>
        </tr>
        <tr>
            <td>Prénom :</td>
            <td><input type="text" name="prenom" value="<?= ($leMoniteur == null) ? '' : $leMoniteur['PRENOM'] ?>"></td>
        </tr>
        <tr>
            <td>Email :</td>
            <td><input type="text" name="email" value="<?= ($leMoniteur == null) ? '' : $leMoniteur['EMAIL'] ?>"></td>
        </tr>
        <tr>
            <td>Mot de passe :</td>
            <td><input type="text" name="mdp" value="<?= ($leMoniteur == null) ? '' : $leMoniteur['MDP'] ?>"></td>
        </tr>
        <tr>
            <td>Téléphone :</td>
            <td><input type="text" name="numero_telephone" value="<?= ($leMoniteur == null) ? '' : $leMoniteur['NUMERO_TELEPHONE'] ?>"></td>
        </tr>
        <tr>
            <td> Role : </td>
            <td> 
            <select name ="type_user">
                <option value="Moniteur">Moniteur</option>
            </select>
            </td>
        </tr>
        <tr>
            <td>Responsable :</td>
            <td>
                <select name="idresponsable">
                    <?php
                    // Récupérer la liste des responsables
                    $lesResponsables = $unControleur->selectAllResponsables("");
                    foreach ($lesResponsables as $unResponsable) {
                        $selected = ($leMoniteur != null && $leMoniteur['IDRESPONSABLE'] == $unResponsable['IDresponsable']) ? 'selected' : '';
                        echo "<option value='" . $unResponsable['IDresponsable'] . "' $selected>" . $unResponsable['NOM'] . " " . $unResponsable['PRENOM'] . "</option>";
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td><input type="reset" name="Annuler" value="Annuler"></td>
            <td><input type="submit" <?= ($leMoniteur == null) ? 'name="Valider" value="Valider"' : 'name="Modifier" value="Modifier"' ?>></td>
        </tr>
        <?= ($leMoniteur == null) ? '' : '<input type="hidden" name="idmoniteur" value="' . $leMoniteur['IDmoniteur'] . '">' ?>
    </table>
</form>