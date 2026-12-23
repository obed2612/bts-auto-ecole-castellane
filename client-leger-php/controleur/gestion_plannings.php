<h2>Gestion des Plannings</h2>

<?php
// ── Sécurité : actions réservées au responsable ───────────────────
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {

    $lePlanning = null;

    // ── Actions standard (supprimer / éditer) ─────────────────────
    if (isset($_GET['action']) && isset($_GET['idplanning'])) {
        $action     = $_GET['action'];
        $idplanning = (int) $_GET['idplanning'];

        switch ($action) {
            case 'sup':
                $unControleur->deletePlanning($idplanning);
                echo "<div class='alert alert-success'>✅ Planning #$idplanning supprimé.</div>";
                break;

            case 'edit':
                $lePlanning = $unControleur->selectWherePlanning($idplanning);
                break;

            // ── Valider une demande en attente ────────────────────
            case 'valider':
                $nb = $unControleur->validerPlanning($idplanning);
                if ($nb > 0) {
                    echo "<div class='alert alert-success'>✅ Réservation #$idplanning validée.</div>";
                } else {
                    echo "<div class='alert alert-warning'>⚠️ Impossible de valider (déjà traité ?).</div>";
                }
                break;

            // ── Refuser une demande en attente ────────────────────
            case 'refuser':
                $nb = $unControleur->refuserPlanning($idplanning);
                if ($nb > 0) {
                    echo "<div class='alert alert-info'>❌ Réservation #$idplanning refusée — créneau remis à disposition.</div>";
                } else {
                    echo "<div class='alert alert-warning'>⚠️ Impossible de refuser (déjà traité ?).</div>";
                }
                break;
        }
    }

    // ── Formulaire insertion / modification ───────────────────────
    require_once("vue/vue_insert_planning.php");

    if (isset($_POST["Valider"])) {
        // Créneau libre : candidat optionnel vide -> NULL
        if (($_POST['idcandidat'] ?? '') === '') { $_POST['idcandidat'] = null; }
        $unControleur->insertPlanning($_POST);
        echo "<div class='alert alert-success'>✅ Planning ajouté avec succès.</div>";
    }

    if (isset($_POST["Modifier"])) {
        if (($_POST['idcandidat'] ?? '') === '') { $_POST['idcandidat'] = null; }
        $unControleur->updatePlanning($_POST);
        // Redirection admin.php?page=7 (meta refresh : le HTML de
        // admin.php est déjà affiché, header() provoquerait un warning)
        echo "<meta http-equiv=\"refresh\" content=\"0;url=admin.php?page=7\">";
    }
}

// ── Liste de tous les plannings (avec filtre) ─────────────────────
$filtre       = $_POST['filtre'] ?? "";
$lesPlannings = $unControleur->selectAllPlannings($filtre);

require_once("vue/vue_select_plannings.php");

// ── Section demandes en attente — RESPONSABLE UNIQUEMENT ──────────
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") :

    $lesDemandesEnAttente = $unControleur->selectPlanningsEnAttente();
?>

<hr style="margin: 40px 0; border-color: #555;">

<h3>📋 Demandes de réservation en attente
    <span class="badge badge-warning" style="font-size:14px;">
        <?= count($lesDemandesEnAttente) ?>
    </span>
</h3>
<br>

<?php if (empty($lesDemandesEnAttente)) : ?>
    <div class="alert alert-secondary">
        Aucune demande en attente pour le moment.
    </div>

<?php else : ?>

    <table class="table table-dark table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>#</th>
                <th>Candidat</th>
                <th>Email</th>
                <th>Leçon</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Moniteur</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lesDemandesEnAttente as $d) :
                $nomCand     = htmlspecialchars(($d['PRENOM_CANDIDAT'] ?? '?') . ' ' . ($d['NOM_CANDIDAT'] ?? '?'));
                $emailCand   = htmlspecialchars($d['EMAIL_CANDIDAT']   ?? '');
                $titreLecon  = htmlspecialchars($d['TITRE_LECON']      ?? '—');
                $typeLecon   = htmlspecialchars($d['TYPE_DE_LECON']    ?? '');
                $debut       = htmlspecialchars($d['DATEHEURDEBUT']    ?? '');
                $fin         = htmlspecialchars($d['DATEHEURFIN']      ?? '');
                $nomMon      = htmlspecialchars(($d['PRENOM_MONITEUR'] ?? '') . ' ' . ($d['NOM_MONITEUR'] ?? ''));
                $idp         = (int) $d['IDPLANNING'];
            ?>
            <tr>
                <td><?= $idp ?></td>
                <td><strong><?= $nomCand ?></strong></td>
                <td><?= $emailCand ?></td>
                <td>
                    <?= $titreLecon ?>
                    <?php if ($typeLecon) : ?>
                        <br><small class="text-muted"><?= $typeLecon ?></small>
                    <?php endif; ?>
                </td>
                <td><?= $debut ?></td>
                <td><?= $fin ?></td>
                <td><?= $nomMon ?></td>
                <td>
                    <a href="admin.php?page=7&action=valider&idplanning=<?= $idp ?>"
                       class="btn btn-success btn-sm"
                       onclick="return confirm('Valider la réservation de <?= $nomCand ?> ?')">
                        ✅ Valider
                    </a>
                    &nbsp;
                    <a href="admin.php?page=7&action=refuser&idplanning=<?= $idp ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Refuser ? Le créneau sera remis à disposition.')">
                        ❌ Refuser
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>

<?php endif; // fin bloc admin ?>
