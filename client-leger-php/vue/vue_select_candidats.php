<br>
<h3> Liste des candidats ( <?= (isset($lesCandidats))? count($lesCandidats) : '' ?> )</h3>

<form method="post">
	Filtrer par : <input type="text" name="filtre">
	<input type="submit" name="Filtrer" value="Filtrer">
</form>
<br>

<table class="table table-dark" border="1">
  <thead class="thead-dark">
  	<tr>
		<td> Id Candidat</td>
		<td> Nom </td>
		<td> Prénom </td>
		<td> Age</td>
		<td> Email </td>
		<td> Mot de passe</td>
		<td> Téléphone </td>
<?php
if(isset($_SESSION['role']) && $_SESSION['role']=="admin") {
		echo "<td> Opérations </td>"; 
	} ?>
	</tr>
	</thead>
<tbody>
	<?php
	//liste des Candidat de la BDD 
	if(isset($lesCandidats)){
		foreach ($lesCandidats as $unCandidat) {
			echo "<tr>";
			echo "<td>" . $unCandidat["IDcandidat"] . "</td>";
			echo "<td>" . $unCandidat["NOM"] . "</td>";
			echo "<td>" . $unCandidat["PRENOM"] . "</td>";
			echo "<td>" . $unCandidat["AGE"] . "</td>";
			echo "<td>" . $unCandidat["EMAIL"] . "</td>";
			echo "<td>" . $unCandidat["MDP"] . "</td>";
			echo "<td>" . $unCandidat["NUMERO_TELEPHONE"] . "</td>";

if(isset($_SESSION['role']) && $_SESSION['role']=="admin") {
			echo "<td>" ;

			echo "<a href='admin.php?page=2&action=sup&idcandidat=".$unCandidat["IDcandidat"]."'> <img src='images/supprimer.png' heigth='30' width='30'> </a>"; 

			echo "<a href='admin.php?page=2&action=edit&idcandidat=".$unCandidat["IDcandidat"]."'> <img src='images/editer.png' heigth='30' width='30'> </a>"; 

			echo "</td>";
		}

			echo "</tr>";
		}
	}
	?>
	</tbody>
</table>
<br> <br> <br> 









