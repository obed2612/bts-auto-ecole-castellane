<h3> Liste des Moniteurs ( <?= (isset($lesMoniteurs)) ? count($lesMoniteurs) : '0' ?> )</h3>

<form method="post">
    Filtrer par : <input type="text" name="filtre">
    <input type="submit" name="Filtrer" value="Filtrer">
</form>
<br>

<table class="table table-dark" border="1">
    <thead class="thead-dark">
        <tr>
            <td>ID Moniteur</td>
            <td>Nom</td>
            <td>Prénom</td>
            <td>Email</td>
            <td>Téléphone</td>
            <td>Responsable</td>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") { echo "<td>Opérations</td>"; } ?>
        </tr>
    </thead>
    <tbody>
        <?php
        if (isset($lesMoniteurs)) {
            foreach ($lesMoniteurs as $unMoniteur) {
                echo "<tr>";
                echo "<td>" . $unMoniteur['IDmoniteur'] . "</td>";
                echo "<td>" . $unMoniteur['NOM'] . "</td>";
                echo "<td>" . $unMoniteur['PRENOM'] . "</td>";
                echo "<td>" . $unMoniteur['EMAIL'] . "</td>";
                echo "<td>" . $unMoniteur['NUMERO_TELEPHONE'] . "</td>";
                echo "<td>" . $unMoniteur['IDRESPONSABLE'] . "</td>";
                if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
                    echo "<td>";
                    echo "<a href='admin.php?page=3&action=sup&idmoniteur=" . $unMoniteur['IDmoniteur'] . "'><img src='images/supprimer.png' height='30' width='30'></a>";
                    echo "<a href='admin.php?page=3&action=edit&idmoniteur=" . $unMoniteur['IDmoniteur'] . "'><img src='images/editer.png' height='30' width='30'></a>";
                    echo "</td>";
                }
                echo "</tr>";
            }
        }
        ?>
    </tbody>
</table>
<br><br><br>