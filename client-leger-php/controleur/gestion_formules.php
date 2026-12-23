<h2>📦 Gestion des Formules</h2>

<?php
// ── Sécurité : réservé au responsable ────────────────────────────
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<p style='color:red;'>Accès refusé — réservé aux responsables.</p>";
    return;
}

$laFormule = null;

// ── Actions (supprimer / éditer) ──────────────────────────────────
if (isset($_GET['action']) && isset($_GET['idformule'])) {
    $action    = $_GET['action'];
    $idformule = (int) $_GET['idformule'];

    switch ($action) {
        case 'sup':
            $unControleur->deleteFormule($idformule);
            echo "<div class='alert alert-success'>✅ Formule supprimée avec succès.</div>";
            break;

        case 'edit':
            $laFormule = $unControleur->selectWhereFormule($idformule);
            break;
    }
}

// ── Insertion ─────────────────────────────────────────────────────
if (isset($_POST['Valider'])) {
    $unControleur->insertFormule($_POST);
    echo "<div class='alert alert-success'>✅ Formule ajoutée avec succès.</div>";
}

// ── Modification ──────────────────────────────────────────────────
if (isset($_POST['Modifier'])) {
    $unControleur->updateFormule($_POST);
    // Redirection admin.php?page=9 (meta refresh : le HTML est déjà
    // affiché, header() provoquerait un warning « headers already sent »)
    echo "<meta http-equiv=\"refresh\" content=\"0;url=admin.php?page=9\">";
}

// ── Filtre ────────────────────────────────────────────────────────
$filtre      = $_POST['filtre'] ?? '';
$lesFormules = $unControleur->selectAllFormules($filtre);

// ── Formulaire insert / modify ────────────────────────────────────
require_once("vue/vue_insert_formule.php");

// ── Tableau liste ─────────────────────────────────────────────────
require_once("vue/vue_select_formules.php");
?>
