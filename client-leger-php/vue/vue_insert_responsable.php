<h3>Ajout d'un Responsable</h3>
<form method="post">
    <table>
        <tr>
            <td>Nom :</td>
            <td><input type="text" name="nom" value="<?= ($leResponsable == null) ? '' : $leResponsable['NOM'] ?>"></td>
        </tr>
        <tr>
            <td>Prénom :</td>
            <td><input type="text" name="prenom" value="<?= ($leResponsable == null) ? '' : $leResponsable['PRENOM'] ?>"></td>
        </tr>
        <tr>
            <td>Email :</td>
            <td><input type="text" name="email" value="<?= ($leResponsable == null) ? '' : $leResponsable['EMAIL'] ?>"></td>
        </tr>
        <tr>
            <td>Mot de passe :</td>
            <td><input type="text" name="mdp" value="<?= ($leResponsable == null) ? '' : $leResponsable['MDP'] ?>"></td>
        </tr>
        <tr>
            <td>Téléphone :</td>
            <td><input type="text" name="telephone" value="<?= ($leResponsable == null) ? '' : $leResponsable['NUMERO_TELEPHONE'] ?>"></td>
        </tr>
        <tr>
            <td><input type="reset" name="Annuler" value="Annuler"></td>
            <td><input type="submit" <?= ($leResponsable == null) ? 'name="Valider" value="Valider"' : 'name="Modifier" value="Modifier"' ?>></td>
        </tr>
        <?= ($leResponsable == null) ? '' : '<input type="hidden" name="idresponsable" value="' . $leResponsable['IDresponsable'] . '">' ?>
    </table>
</form>