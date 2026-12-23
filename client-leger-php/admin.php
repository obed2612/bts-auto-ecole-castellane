<?php
session_start();
// Tampon de sortie : les Modifier appellent header() après l'affichage
// de la navbar/sidebar ; sans tampon, warning « headers already sent ».
ob_start();
require_once("controleur/controleur.class.php");
$unControleur = new Controleur();

// ── Connexion admin ───────────────────────────────────────────────
$messageConnexionAdmin = '';
if (isset($_POST['ConnexionAdmin'])) {
    $unUser = $unControleur->verifConnexion(
        trim($_POST['email_admin'] ?? ''),
        trim($_POST['mdp_admin']   ?? '')
    );
    if ($unUser && ($unUser['role'] === 'admin' || $unUser['TYPE_USER'] === 'admin')) {
        $_SESSION['nom']    = $unUser['nom']    ?? $unUser['NOM']    ?? '';
        $_SESSION['prenom'] = $unUser['prenom'] ?? $unUser['PRENOM'] ?? '';
        $_SESSION['email']  = $unUser['email']  ?? $unUser['EMAIL']  ?? '';
        $_SESSION['role']   = 'admin';
        header("Location: admin.php");
        exit;
    } else {
        $messageConnexionAdmin = 'error';
    }
}

// ── Déconnexion ───────────────────────────────────────────────────
if (isset($_GET['deconnexion'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Auto-École Castellane</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background: #1a1a2e; color: #eee; font-family: 'Segoe UI', sans-serif; }
        .admin-navbar {
            background: #16213e; padding: 14px 30px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 2px solid #d94f1a; position: sticky; top: 0; z-index: 100;
        }
        .admin-navbar .brand { font-size: 20px; font-weight: 700; color: #fff; }
        .admin-navbar .brand span { color: #d94f1a; }
        .admin-navbar .user-info { display: flex; align-items: center; gap: 14px; font-size: 14px; color: #aaa; }
        .admin-navbar .user-info strong { color: #fff; }
        .btn-deco-admin {
            padding: 6px 14px; border-radius: 8px; font-size: 13px; font-weight: 600;
            background: rgba(217,79,26,.15); border: 1px solid rgba(217,79,26,.3);
            color: #f07340; text-decoration: none; transition: background .2s;
        }
        .btn-deco-admin:hover { background: rgba(217,79,26,.3); color: #f07340; }
        .admin-layout { display: flex; min-height: calc(100vh - 56px); }
        .sidebar {
            width: 230px; background: #16213e; padding: 24px 0;
            border-right: 1px solid rgba(255,255,255,.07); flex-shrink: 0;
        }
        .sidebar-section {
            font-size: 10px; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: rgba(255,255,255,.25); padding: 16px 20px 8px;
        }
        .sidebar a {
            display: flex; align-items: center; gap: 10px; padding: 10px 20px;
            font-size: 14px; color: rgba(255,255,255,.6); text-decoration: none;
            transition: background .2s, color .2s; border-left: 3px solid transparent;
        }
        .sidebar a:hover { background: rgba(255,255,255,.06); color: #fff; }
        .sidebar a.active { background: rgba(217,79,26,.12); color: #fff; border-left-color: #d94f1a; }
        .sidebar a .ico { font-size: 15px; width: 20px; text-align: center; }
        .admin-content { flex: 1; padding: 32px 36px; }
        .admin-content h2 {
            font-size: 22px; font-weight: 700; color: #fff; margin-bottom: 24px;
            padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .admin-content h3 { font-size: 17px; font-weight: 600; color: #ddd; margin: 28px 0 16px; }
        /* Login */
        .login-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #1a1a2e; }
        .login-card { background: #16213e; border: 1px solid rgba(255,255,255,.1); border-radius: 18px; padding: 44px; width: 100%; max-width: 420px; }
        .login-card h2 { color: #fff; font-size: 24px; font-weight: 800; margin-bottom: 6px; }
        .login-card p { color: rgba(255,255,255,.4); font-size: 13.5px; margin-bottom: 28px; }
        .lf { display: flex; flex-direction: column; gap: 7px; margin-bottom: 16px; }
        .lf label { font-size: 12.5px; color: rgba(255,255,255,.5); font-weight: 500; }
        .lf input { padding: 12px 15px; border-radius: 10px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.12); color: #fff; font-size: 14px; outline: none; transition: border-color .2s; }
        .lf input:focus { border-color: #d94f1a; }
        .btn-login { width: 100%; padding: 13px; background: #d94f1a; color: #fff; border: none; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; margin-top: 8px; transition: opacity .2s; }
        .btn-login:hover { opacity: .87; }
        .login-err { background: rgba(217,79,26,.12); border: 1px solid rgba(217,79,26,.3); color: #f07340; border-radius: 9px; padding: 11px 15px; font-size: 13px; margin-top: 14px; text-align: center; }
        .back-link { display: block; text-align: center; margin-top: 18px; font-size: 13px; color: rgba(255,255,255,.35); text-decoration: none; }
        .back-link:hover { color: #fff; }
        /* Tableaux */
        .table { color: #ccc; }
        .table thead th { color: #fff; border-color: rgba(255,255,255,.1); font-size: 13px; }
        .table td, .table th { border-color: rgba(255,255,255,.07); font-size: 13.5px; vertical-align: middle; }
        .table-hover tbody tr:hover { background: rgba(255,255,255,.04); }
        /* Formulaires */
        .form-card { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.08); border-radius: 14px; padding: 28px; margin-bottom: 28px; }
        .form-card label { color: rgba(255,255,255,.6); font-size: 13px; }
        .form-card .form-control { background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.12); color: #fff; border-radius: 9px; }
        .form-card .form-control:focus { background: rgba(255,255,255,.1); border-color: #d94f1a; color: #fff; box-shadow: none; }
        .form-card select.form-control option { background: #16213e; }
        /* Badges état */
        .badge-valide  { background: rgba(26,158,95,.2);  color: #2ecc71; padding: 4px 10px; border-radius: 100px; font-size: 12px; }
        .badge-attente { background: rgba(240,180,41,.2); color: #f0b429; padding: 4px 10px; border-radius: 100px; font-size: 12px; }
        .badge-annule  { background: rgba(231,76,60,.2);  color: #e74c3c; padding: 4px 10px; border-radius: 100px; font-size: 12px; }
        /* Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px,1fr)); gap: 18px; margin-bottom: 32px; }
        .stat-card { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.08); border-radius: 14px; padding: 24px; text-align: center; }
        .stat-card .stat-num { font-size: 36px; font-weight: 800; color: #d94f1a; letter-spacing: -1px; }
        .stat-card .stat-lbl { font-size: 12.5px; color: rgba(255,255,255,.4); margin-top: 4px; }
        .alert { border-radius: 10px; font-size: 14px; }
        /* Aperçu formules */
        .formule-preview-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap: 16px; margin-bottom: 28px; }
        .formule-preview-card { border-radius: 14px; padding: 22px; }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') : ?>
<!-- ══════════════════════════ LOGIN -->
<div class="login-wrap">
    <div class="login-card">
        <h2>⚙ Espace Admin</h2>
        <p>Connectez-vous avec votre compte responsable.</p>
        <form method="POST" action="admin.php">
            <div class="lf"><label>Email</label>
                <input type="email" name="email_admin" placeholder="votre@email.com" required></div>
            <div class="lf"><label>Mot de passe</label>
                <input type="password" name="mdp_admin" placeholder="••••••••" required></div>
            <button type="submit" name="ConnexionAdmin" class="btn-login">Se connecter →</button>
            <?php if ($messageConnexionAdmin === 'error') : ?>
                <div class="login-err">⚠️ Identifiants incorrects ou accès non autorisé.</div>
            <?php endif; ?>
        </form>
        <a href="index.php" class="back-link">← Retour au site</a>
    </div>
</div>

<?php else : ?>
<!-- ══════════════════════════ INTERFACE ADMIN -->

<div class="admin-navbar">
    <div class="brand">Auto<span>École</span> Castellane &nbsp;·&nbsp;
        <small style="font-size:13px;color:#aaa;">Back-office</small>
    </div>
    <div class="user-info">
        👤 <strong><?= htmlspecialchars($_SESSION['prenom'].' '.$_SESSION['nom']) ?></strong>
        <a href="index.php" class="btn-deco-admin">🌐 Site</a>
        <a href="admin.php?deconnexion=1" class="btn-deco-admin">⏻ Déconnexion</a>
    </div>
</div>

<div class="admin-layout">
    <!-- SIDEBAR -->
    <nav class="sidebar">
        <div class="sidebar-section">Tableau de bord</div>
        <a href="admin.php?page=1" class="<?= $page==1?'active':'' ?>"><span class="ico">🏠</span> Accueil</a>
        <div class="sidebar-section">Gestion</div>
        <a href="admin.php?page=2" class="<?= $page==2?'active':'' ?>"><span class="ico">👥</span> Candidats</a>
        <a href="admin.php?page=3" class="<?= $page==3?'active':'' ?>"><span class="ico">👨‍🏫</span> Moniteurs</a>
        <a href="admin.php?page=4" class="<?= $page==4?'active':'' ?>"><span class="ico">🔑</span> Responsables</a>
        <a href="admin.php?page=5" class="<?= $page==5?'active':'' ?>"><span class="ico">🚗</span> Véhicules</a>
        <a href="admin.php?page=6" class="<?= $page==6?'active':'' ?>"><span class="ico">📚</span> Leçons</a>
        <a href="admin.php?page=7" class="<?= $page==7?'active':'' ?>">
            <span class="ico">📅</span> Plannings
            <?php $nbA = count($unControleur->selectPlanningsEnAttente());
            if ($nbA > 0) echo "<span class='badge badge-warning ml-auto'>$nbA</span>"; ?>
        </a>
        <a href="admin.php?page=8" class="<?= $page==8?'active':'' ?>"><span class="ico">📝</span> Examens</a>
        <a href="admin.php?page=9" class="<?= $page==9?'active':'' ?>"><span class="ico">📦</span> Formules</a>
    </nav>

    <!-- CONTENU -->
    <main class="admin-content">
    <?php switch ($page) {

        // ══ PAGE 1 — ACCUEIL ══════════════════════════════════════
        case 1:
        default:
            $nbCandidats   = count($unControleur->selectAllCandidats(''));
            $nbMoniteurs   = count($unControleur->selectAllMoniteurs(''));
            $nbVehicules   = count($unControleur->selectAllVehicules(''));
            $nbPlannings   = count($unControleur->selectAllPlannings(''));
            $nbFormules    = count($unControleur->selectAllFormules(''));
            $nbAttenteDash = count($unControleur->selectPlanningsEnAttente());
            ?>
            <h2>🏠 Tableau de bord</h2>
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-num"><?= $nbCandidats ?></div><div class="stat-lbl">Candidats</div></div>
                <div class="stat-card"><div class="stat-num"><?= $nbMoniteurs ?></div><div class="stat-lbl">Moniteurs</div></div>
                <div class="stat-card"><div class="stat-num"><?= $nbVehicules ?></div><div class="stat-lbl">Véhicules</div></div>
                <div class="stat-card"><div class="stat-num"><?= $nbPlannings ?></div><div class="stat-lbl">Plannings</div></div>
                <div class="stat-card"><div class="stat-num"><?= $nbFormules ?></div><div class="stat-lbl">Formules</div></div>
                <div class="stat-card"><div class="stat-num" style="color:#f0b429;"><?= $nbAttenteDash ?></div><div class="stat-lbl">En attente</div></div>
            </div>
            <?php if ($nbAttenteDash > 0) : ?>
                <div class="alert alert-warning">
                    ⏳ <strong><?= $nbAttenteDash ?> demande(s)</strong> en attente de validation.
                    <a href="admin.php?page=7" class="alert-link">Voir les demandes →</a>
                </div>
            <?php else : ?>
                <div class="alert alert-success">✅ Aucune demande en attente.</div>
            <?php endif; ?>
            <?php break;

        // ══ PAGE 2 — CANDIDATS ════════════════════════════════════
        case 2:
            $leCandidat = null;
            if (isset($_GET['action'], $_GET['idcandidat'])) {
                $idc = (int)$_GET['idcandidat'];
                if ($_GET['action'] === 'sup') { $unControleur->deleteCandidat($idc); echo "<div class='alert alert-success'>✅ Candidat supprimé.</div>"; }
                elseif ($_GET['action'] === 'edit') { $res = $unControleur->selectWhereCandidat($idc); $leCandidat = $res[0] ?? null; }
            }
            if (isset($_POST['Valider'])) { $unControleur->insertCandidat(['nom'=>$_POST['nom'],'prenom'=>$_POST['prenom'],'age'=>$_POST['age'],'email'=>$_POST['email'],'mdp'=>$_POST['mdp'],'telephone'=>$_POST['telephone']]); echo "<div class='alert alert-success'>✅ Candidat ajouté.</div>"; }
            if (isset($_POST['Modifier'])) { $unControleur->updateCandidat($_POST); header("Location: admin.php?page=2"); exit; }
            $filtre = $_POST['filtre'] ?? '';
            $lesCandidats = $unControleur->selectAllCandidats($filtre);
            ?>
            <h2>👥 Gestion des Candidats</h2>
            <div class="form-card">
                <h3><?= $leCandidat ? 'Modifier' : 'Ajouter un candidat' ?></h3>
                <form method="POST" action="admin.php?page=2">
                    <div class="row">
                        <div class="col-md-6 form-group"><label>Nom *</label><input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($leCandidat['NOM'] ?? '') ?>"></div>
                        <div class="col-md-6 form-group"><label>Prénom</label><input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($leCandidat['PRENOM'] ?? '') ?>"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group"><label>Âge</label><input type="number" name="age" class="form-control" value="<?= htmlspecialchars($leCandidat['AGE'] ?? '') ?>"></div>
                        <div class="col-md-5 form-group"><label>Email *</label><input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($leCandidat['EMAIL'] ?? '') ?>"></div>
                        <div class="col-md-4 form-group"><label>Téléphone</label><input type="tel" name="telephone" class="form-control" value="<?= htmlspecialchars($leCandidat['NUMERO_TELEPHONE'] ?? '') ?>"></div>
                    </div>
                    <div class="form-group"><label>Mot de passe</label><input type="text" name="mdp" class="form-control" value="<?= htmlspecialchars($leCandidat['MDP'] ?? '') ?>"></div>
                    <?php if ($leCandidat) : ?><input type="hidden" name="idcandidat" value="<?= $leCandidat['IDCANDIDAT'] ?? $leCandidat['IDcandidat'] ?>"><button type="submit" name="Modifier" class="btn btn-warning">💾 Modifier</button>
                    <?php else : ?><button type="submit" name="Valider" class="btn btn-success">➕ Ajouter</button><?php endif; ?>
                    <a href="admin.php?page=2" class="btn btn-secondary ml-2">Annuler</a>
                </form>
            </div>
            <form method="POST" action="admin.php?page=2" class="form-inline mb-3">
                <input type="text" name="filtre" class="form-control mr-2" placeholder="Rechercher..." value="<?= htmlspecialchars($filtre) ?>">
                <button type="submit" name="Filtrer" class="btn btn-outline-light btn-sm">🔍</button>
                <a href="admin.php?page=2" class="btn btn-outline-secondary btn-sm ml-2">Réinitialiser</a>
            </form>
            <p class="text-muted"><?= count($lesCandidats) ?> candidat(s)</p>
            <table class="table table-dark table-hover table-bordered">
                <thead><tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($lesCandidats as $c) : ?>
                <tr>
                    <td><?= $c['IDCANDIDAT'] ?? $c['IDcandidat'] ?></td>
                    <td><?= htmlspecialchars($c['NOM'] ?? '') ?></td>
                    <td><?= htmlspecialchars($c['PRENOM'] ?? '') ?></td>
                    <td><?= htmlspecialchars($c['EMAIL'] ?? '') ?></td>
                    <td><?= htmlspecialchars($c['NUMERO_TELEPHONE'] ?? '') ?></td>
                    <td>
                        <a href="admin.php?page=2&action=edit&idcandidat=<?= $c['IDCANDIDAT'] ?? $c['IDcandidat'] ?>" class="btn btn-warning btn-sm">✏️</a>
                        <a href="admin.php?page=2&action=sup&idcandidat=<?= $c['IDCANDIDAT'] ?? $c['IDcandidat'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php break;

        // ══ PAGE 3 — MONITEURS ════════════════════════════════════
        case 3:
            $leMoniteur = null;
            if (isset($_GET['action'], $_GET['idmoniteur'])) {
                $idm = (int)$_GET['idmoniteur'];
                if ($_GET['action'] === 'sup') { $unControleur->deleteMoniteur($idm); echo "<div class='alert alert-success'>✅ Moniteur supprimé.</div>"; }
                elseif ($_GET['action'] === 'edit') { $leMoniteur = $unControleur->selectWhereMoniteur($idm); }
            }
            if (isset($_POST['Valider'])) { $unControleur->insertMoniteur($_POST); echo "<div class='alert alert-success'>✅ Moniteur ajouté.</div>"; }
            if (isset($_POST['Modifier'])) { $unControleur->updateMoniteur($_POST); header("Location: admin.php?page=3"); exit; }
            $filtre = $_POST['filtre'] ?? '';
            $lesMoniteurs = $unControleur->selectAllMoniteurs($filtre);
            ?>
            <h2>👨‍🏫 Gestion des Moniteurs</h2>
            <div class="form-card">
                <h3><?= $leMoniteur ? 'Modifier' : 'Ajouter un moniteur' ?></h3>
                <form method="POST" action="admin.php?page=3">
                    <div class="row">
                        <div class="col-md-6 form-group"><label>Nom *</label><input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($leMoniteur['NOM'] ?? '') ?>"></div>
                        <div class="col-md-6 form-group"><label>Prénom</label><input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($leMoniteur['PRENOM'] ?? '') ?>"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($leMoniteur['EMAIL'] ?? '') ?>"></div>
                        <div class="col-md-6 form-group"><label>Téléphone</label><input type="tel" name="numero_telephone" class="form-control" value="<?= htmlspecialchars($leMoniteur['NUMERO_TELEPHONE'] ?? '') ?>"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group"><label>Mot de passe</label><input type="text" name="mdp" class="form-control" value="<?= htmlspecialchars($leMoniteur['MDP'] ?? '') ?>"></div>
                        <div class="col-md-6 form-group"><label>ID Responsable</label><input type="number" name="idresponsable" class="form-control" value="<?= htmlspecialchars($leMoniteur['IDRESPONSABLE'] ?? '1') ?>"></div>
                    </div>
                    <?php if ($leMoniteur) : ?><input type="hidden" name="idmoniteur" value="<?= $leMoniteur['IDmoniteur'] ?? $leMoniteur['IDMONITEUR'] ?>"><button type="submit" name="Modifier" class="btn btn-warning">💾 Modifier</button>
                    <?php else : ?><button type="submit" name="Valider" class="btn btn-success">➕ Ajouter</button><?php endif; ?>
                    <a href="admin.php?page=3" class="btn btn-secondary ml-2">Annuler</a>
                </form>
            </div>
            <form method="POST" action="admin.php?page=3" class="form-inline mb-3">
                <input type="text" name="filtre" class="form-control mr-2" placeholder="Rechercher..." value="<?= htmlspecialchars($filtre) ?>">
                <button type="submit" name="Filtrer" class="btn btn-outline-light btn-sm">🔍</button>
                <a href="admin.php?page=3" class="btn btn-outline-secondary btn-sm ml-2">Réinitialiser</a>
            </form>
            <table class="table table-dark table-hover table-bordered">
                <thead><tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($lesMoniteurs as $m) : ?>
                <tr>
                    <td><?= $m['IDmoniteur'] ?? $m['IDMONITEUR'] ?></td>
                    <td><?= htmlspecialchars($m['NOM'] ?? '') ?></td>
                    <td><?= htmlspecialchars($m['PRENOM'] ?? '') ?></td>
                    <td><?= htmlspecialchars($m['EMAIL'] ?? '') ?></td>
                    <td><?= htmlspecialchars($m['NUMERO_TELEPHONE'] ?? '') ?></td>
                    <td>
                        <a href="admin.php?page=3&action=edit&idmoniteur=<?= $m['IDmoniteur'] ?? $m['IDMONITEUR'] ?>" class="btn btn-warning btn-sm">✏️</a>
                        <a href="admin.php?page=3&action=sup&idmoniteur=<?= $m['IDmoniteur'] ?? $m['IDMONITEUR'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php break;

        // ══ PAGE 4 — RESPONSABLES ═════════════════════════════════
        case 4:
            $leResponsable = null;
            if (isset($_GET['action'], $_GET['idresponsable'])) {
                $idr = (int)$_GET['idresponsable'];
                if ($_GET['action'] === 'sup') { $unControleur->deleteResponsable($idr); echo "<div class='alert alert-success'>✅ Responsable supprimé.</div>"; }
                elseif ($_GET['action'] === 'edit') { $leResponsable = $unControleur->selectWhereResponsable($idr); }
            }
            if (isset($_POST['Valider'])) { $unControleur->insertResponsable($_POST); echo "<div class='alert alert-success'>✅ Responsable ajouté.</div>"; }
            if (isset($_POST['Modifier'])) { $unControleur->updateResponsable($_POST); header("Location: admin.php?page=4"); exit; }
            $filtre = $_POST['filtre'] ?? '';
            $lesResponsables = $unControleur->selectAllResponsables($filtre);
            ?>
            <h2>🔑 Gestion des Responsables</h2>
            <div class="form-card">
                <h3><?= $leResponsable ? 'Modifier' : 'Ajouter un responsable' ?></h3>
                <form method="POST" action="admin.php?page=4">
                    <div class="row">
                        <div class="col-md-6 form-group"><label>Nom *</label><input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($leResponsable['nom'] ?? '') ?>"></div>
                        <div class="col-md-6 form-group"><label>Prénom</label><input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($leResponsable['prenom'] ?? '') ?>"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group"><label>Email *</label><input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($leResponsable['email'] ?? '') ?>"></div>
                        <div class="col-md-6 form-group"><label>Téléphone</label><input type="tel" name="telephone" class="form-control" value="<?= htmlspecialchars($leResponsable['NUMERO_TELEPHONE'] ?? $leResponsable['numero_telephone'] ?? '') ?>"></div>
                    </div>
                    <div class="form-group"><label>Mot de passe *</label><input type="text" name="mdp" class="form-control" required value="<?= htmlspecialchars($leResponsable['mdp'] ?? '') ?>"></div>
                    <?php if ($leResponsable) : ?><input type="hidden" name="idresponsable" value="<?= $leResponsable['IDresponsable'] ?? $leResponsable['idresponsable'] ?>"><button type="submit" name="Modifier" class="btn btn-warning">💾 Modifier</button>
                    <?php else : ?><button type="submit" name="Valider" class="btn btn-success">➕ Ajouter</button><?php endif; ?>
                    <a href="admin.php?page=4" class="btn btn-secondary ml-2">Annuler</a>
                </form>
            </div>
            <table class="table table-dark table-hover table-bordered">
                <thead><tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($lesResponsables as $r) : ?>
                <tr>
                    <td><?= $r['idresponsable'] ?? $r['IDresponsable'] ?></td>
                    <td><?= htmlspecialchars($r['nom'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['prenom'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['email'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['NUMERO_TELEPHONE'] ?? $r['numero_telephone'] ?? '') ?></td>
                    <td>
                        <a href="admin.php?page=4&action=edit&idresponsable=<?= $r['idresponsable'] ?? $r['IDresponsable'] ?>" class="btn btn-warning btn-sm">✏️</a>
                        <a href="admin.php?page=4&action=sup&idresponsable=<?= $r['idresponsable'] ?? $r['IDresponsable'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php break;

        // ══ PAGE 5 — VÉHICULES ════════════════════════════════════
        case 5:
            $leVehicule = null;
            if (isset($_GET['action'], $_GET['idvehicule'])) {
                $idv = (int)$_GET['idvehicule'];
                if ($_GET['action'] === 'sup') { $unControleur->deleteVehicule($idv); echo "<div class='alert alert-success'>✅ Véhicule supprimé.</div>"; }
                elseif ($_GET['action'] === 'edit') { $leVehicule = $unControleur->selectWhereVehicule($idv); }
            }
            if (isset($_POST['Valider'])) { $unControleur->insertVehicule($_POST); echo "<div class='alert alert-success'>✅ Véhicule ajouté.</div>"; }
            if (isset($_POST['Modifier'])) { $unControleur->updateVehicule($_POST); header("Location: admin.php?page=5"); exit; }
            $filtre = $_POST['filtre'] ?? '';
            $lesVehicules = $unControleur->selectAllVehicules($filtre);
            ?>
            <h2>🚗 Gestion des Véhicules</h2>
            <div class="form-card">
                <h3><?= $leVehicule ? 'Modifier' : 'Ajouter un véhicule' ?></h3>
                <form method="POST" action="admin.php?page=5">
                    <div class="row">
                        <div class="col-md-4 form-group"><label>Marque *</label><input type="text" name="marque" class="form-control" required value="<?= htmlspecialchars($leVehicule['MARQUE'] ?? '') ?>"></div>
                        <div class="col-md-4 form-group"><label>Modèle *</label><input type="text" name="modele" class="form-control" required value="<?= htmlspecialchars($leVehicule['MODELE'] ?? '') ?>"></div>
                        <div class="col-md-4 form-group"><label>Immatriculation *</label><input type="text" name="immatriculation" class="form-control" required value="<?= htmlspecialchars($leVehicule['IMMATRICULATION'] ?? '') ?>"></div>
                    </div>
                    <?php if ($leVehicule) : ?><input type="hidden" name="idvehicule" value="<?= $leVehicule['IDvehicule'] ?? $leVehicule['IDVEHICULE'] ?>"><button type="submit" name="Modifier" class="btn btn-warning">💾 Modifier</button>
                    <?php else : ?><button type="submit" name="Valider" class="btn btn-success">➕ Ajouter</button><?php endif; ?>
                    <a href="admin.php?page=5" class="btn btn-secondary ml-2">Annuler</a>
                </form>
            </div>
            <table class="table table-dark table-hover table-bordered">
                <thead><tr><th>ID</th><th>Marque</th><th>Modèle</th><th>Immatriculation</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($lesVehicules as $v) : ?>
                <tr>
                    <td><?= $v['IDvehicule'] ?? $v['IDVEHICULE'] ?></td>
                    <td><?= htmlspecialchars($v['MARQUE'] ?? '') ?></td>
                    <td><?= htmlspecialchars($v['MODELE'] ?? '') ?></td>
                    <td><?= htmlspecialchars($v['IMMATRICULATION'] ?? '') ?></td>
                    <td>
                        <a href="admin.php?page=5&action=edit&idvehicule=<?= $v['IDvehicule'] ?? $v['IDVEHICULE'] ?>" class="btn btn-warning btn-sm">✏️</a>
                        <a href="admin.php?page=5&action=sup&idvehicule=<?= $v['IDvehicule'] ?? $v['IDVEHICULE'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php break;

        // ══ PAGE 6 — LEÇONS ═══════════════════════════════════════
        case 6:
            $laLecon = null;
            if (isset($_GET['action'], $_GET['idlecon'])) {
                $idl = (int)$_GET['idlecon'];
                if ($_GET['action'] === 'sup') { $unControleur->deleteLecon($idl); echo "<div class='alert alert-success'>✅ Leçon supprimée.</div>"; }
                elseif ($_GET['action'] === 'edit') { $laLecon = $unControleur->selectWhereLecon($idl); }
            }
            if (isset($_POST['Valider'])) { $unControleur->insertLecon($_POST); echo "<div class='alert alert-success'>✅ Leçon ajoutée.</div>"; }
            if (isset($_POST['Modifier'])) { $unControleur->updateLecon($_POST); header("Location: admin.php?page=6"); exit; }
            $filtre = $_POST['filtre'] ?? '';
            $lesLecons = $unControleur->selectAllLecons($filtre);
            ?>
            <h2>📚 Gestion des Leçons</h2>
            <div class="form-card">
                <h3><?= $laLecon ? 'Modifier' : 'Ajouter une leçon' ?></h3>
                <form method="POST" action="admin.php?page=6">
                    <div class="row">
                        <div class="col-md-4 form-group"><label>Type *</label><input type="text" name="type_lecon" class="form-control" required value="<?= htmlspecialchars($laLecon['TYPE_DE_LECON'] ?? '') ?>"></div>
                        <div class="col-md-8 form-group"><label>Titre *</label><input type="text" name="titre" class="form-control" required value="<?= htmlspecialchars($laLecon['TITRE'] ?? '') ?>"></div>
                    </div>
                    <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($laLecon['DESCRIPTION'] ?? '') ?></textarea></div>
                    <?php if ($laLecon) : ?><input type="hidden" name="idlecon" value="<?= $laLecon['IDlecon'] ?? $laLecon['IDLECON'] ?>"><button type="submit" name="Modifier" class="btn btn-warning">💾 Modifier</button>
                    <?php else : ?><button type="submit" name="Valider" class="btn btn-success">➕ Ajouter</button><?php endif; ?>
                    <a href="admin.php?page=6" class="btn btn-secondary ml-2">Annuler</a>
                </form>
            </div>
            <form method="POST" action="admin.php?page=6" class="form-inline mb-3">
                <input type="text" name="filtre" class="form-control mr-2" placeholder="Rechercher..." value="<?= htmlspecialchars($filtre) ?>">
                <button type="submit" name="Filtrer" class="btn btn-outline-light btn-sm">🔍</button>
                <a href="admin.php?page=6" class="btn btn-outline-secondary btn-sm ml-2">Réinitialiser</a>
            </form>
            <table class="table table-dark table-hover table-bordered">
                <thead><tr><th>ID</th><th>Type</th><th>Titre</th><th>Description</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($lesLecons as $l) : ?>
                <tr>
                    <td><?= $l['IDlecon'] ?? $l['IDLECON'] ?></td>
                    <td><?= htmlspecialchars($l['TYPE_DE_LECON'] ?? '') ?></td>
                    <td><?= htmlspecialchars($l['TITRE'] ?? '') ?></td>
                    <td><?= htmlspecialchars(substr($l['DESCRIPTION'] ?? '', 0, 50)) ?>...</td>
                    <td>
                        <a href="admin.php?page=6&action=edit&idlecon=<?= $l['IDlecon'] ?? $l['IDLECON'] ?>" class="btn btn-warning btn-sm">✏️</a>
                        <a href="admin.php?page=6&action=sup&idlecon=<?= $l['IDlecon'] ?? $l['IDLECON'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php break;

        // ══ PAGE 7 — PLANNINGS ════════════════════════════════════
        case 7:
            $lePlanning = null;
            if (isset($_GET['action'], $_GET['idplanning'])) {
                $idp = (int)$_GET['idplanning'];
                switch ($_GET['action']) {
                    case 'sup':    $unControleur->deletePlanning($idp); echo "<div class='alert alert-success'>✅ Planning supprimé.</div>"; break;
                    case 'edit':   $lePlanning = $unControleur->selectWherePlanning($idp); break;
                    case 'valider': $nb = $unControleur->validerPlanning($idp); echo $nb > 0 ? "<div class='alert alert-success'>✅ Réservation #$idp validée.</div>" : "<div class='alert alert-warning'>⚠️ Impossible de valider.</div>"; break;
                    case 'refuser': $nb = $unControleur->refuserPlanning($idp); echo $nb > 0 ? "<div class='alert alert-info'>❌ Réservation #$idp refusée — créneau libéré.</div>" : "<div class='alert alert-warning'>⚠️ Impossible de refuser.</div>"; break;
                }
            }
            if (isset($_POST['Valider'])) { if (($_POST['idcandidat'] ?? '') === '') { $_POST['idcandidat'] = null; } $unControleur->insertPlanning($_POST); echo "<div class='alert alert-success'>✅ Planning ajouté.</div>"; }
            if (isset($_POST['Modifier'])) { if (($_POST['idcandidat'] ?? '') === '') { $_POST['idcandidat'] = null; } $unControleur->updatePlanning($_POST); header("Location: admin.php?page=7"); exit; }
            $filtre = $_POST['filtre'] ?? '';
            $lesPlannings         = $unControleur->selectAllPlannings($filtre);
            $lesDemandesEnAttente = $unControleur->selectPlanningsEnAttente();
            $lesLeconsPl          = $unControleur->selectAllLecons('');
            $lesMoniteursPl       = $unControleur->selectAllMoniteurs('');
            ?>
            <h2>📅 Gestion des Plannings</h2>
            <div class="form-card">
                <h3><?= $lePlanning ? 'Modifier' : 'Créer un créneau' ?></h3>
                <form method="POST" action="admin.php?page=7">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Leçon *</label>
                            <select name="idlecon" class="form-control" required>
                                <option value="">-- Choisir --</option>
                                <?php foreach ($lesLeconsPl as $l) : ?>
                                    <option value="<?= $l['IDlecon'] ?? $l['IDLECON'] ?>" <?= ($lePlanning && $lePlanning['IDLECON'] == ($l['IDlecon'] ?? $l['IDLECON'])) ? 'selected' : '' ?>><?= htmlspecialchars($l['TITRE'] ?? '') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Moniteur *</label>
                            <select name="idmoniteur" class="form-control" required>
                                <option value="">-- Choisir --</option>
                                <?php foreach ($lesMoniteursPl as $m) : ?>
                                    <option value="<?= $m['IDmoniteur'] ?? $m['IDMONITEUR'] ?>" <?= ($lePlanning && $lePlanning['IDMONITEUR'] == ($m['IDmoniteur'] ?? $m['IDMONITEUR'])) ? 'selected' : '' ?>><?= htmlspecialchars(($m['PRENOM'] ?? '').' '.($m['NOM'] ?? '')) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>État</label>
                            <select name="etat" class="form-control">
                                <option value="valide"     <?= ($lePlanning['ETAT'] ?? '') === 'valide'     ? 'selected' : '' ?>>Valide</option>
                                <option value="en attente" <?= ($lePlanning['ETAT'] ?? '') === 'en attente' ? 'selected' : '' ?>>En attente</option>
                                <option value="annule"     <?= ($lePlanning['ETAT'] ?? '') === 'annule'     ? 'selected' : '' ?>>Annulé</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group"><label>Date/heure début *</label><input type="datetime-local" name="dateheuredebut" class="form-control" required value="<?= isset($lePlanning['DATEHEURDEBUT']) ? date('Y-m-d\TH:i', strtotime($lePlanning['DATEHEURDEBUT'])) : '' ?>"></div>
                        <div class="col-md-6 form-group"><label>Date/heure fin *</label><input type="datetime-local" name="dateheuref" class="form-control" required value="<?= isset($lePlanning['DATEHEURFIN']) ? date('Y-m-d\TH:i', strtotime($lePlanning['DATEHEURFIN'])) : '' ?>"></div>
                    </div>
                    <p class="text-muted" style="font-size:12px;">ℹ️ Laissez sans candidat pour créer un créneau libre réservable depuis le site.</p>
                    <?php if ($lePlanning) : ?>
                        <input type="hidden" name="idplanning" value="<?= $lePlanning['IDPLANNING'] ?>">
                        <input type="hidden" name="idcandidat" value="<?= $lePlanning['IDCANDIDAT'] ?? '' ?>">
                        <button type="submit" name="Modifier" class="btn btn-warning">💾 Modifier</button>
                    <?php else : ?>
                        <input type="hidden" name="idcandidat" value="">
                        <button type="submit" name="Valider" class="btn btn-success">➕ Créer le créneau</button>
                    <?php endif; ?>
                    <a href="admin.php?page=7" class="btn btn-secondary ml-2">Annuler</a>
                </form>
            </div>

            <?php if (!empty($lesDemandesEnAttente)) : ?>
            <div style="background:rgba(240,180,41,.08);border:1px solid rgba(240,180,41,.25);border-radius:14px;padding:24px;margin-bottom:28px;">
                <h3 style="color:#f0b429;">⏳ Demandes en attente — <?= count($lesDemandesEnAttente) ?></h3>
                <table class="table table-dark table-hover table-bordered mb-0">
                    <thead><tr><th>#</th><th>Candidat</th><th>Email</th><th>Leçon</th><th>Début</th><th>Fin</th><th>Moniteur</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($lesDemandesEnAttente as $d) : ?>
                    <tr>
                        <td><?= $d['IDPLANNING'] ?></td>
                        <td><strong><?= htmlspecialchars(($d['PRENOM_CANDIDAT'] ?? '?').' '.($d['NOM_CANDIDAT'] ?? '?')) ?></strong></td>
                        <td><?= htmlspecialchars($d['EMAIL_CANDIDAT'] ?? '') ?></td>
                        <td><?= htmlspecialchars($d['TITRE_LECON'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($d['DATEHEURDEBUT'] ?? '') ?></td>
                        <td><?= htmlspecialchars($d['DATEHEURFIN'] ?? '') ?></td>
                        <td><?= htmlspecialchars(($d['PRENOM_MONITEUR'] ?? '').' '.($d['NOM_MONITEUR'] ?? '')) ?></td>
                        <td>
                            <a href="admin.php?page=7&action=valider&idplanning=<?= $d['IDPLANNING'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Valider ?')">✅</a>
                            <a href="admin.php?page=7&action=refuser&idplanning=<?= $d['IDPLANNING'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Refuser ?')">❌</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <form method="POST" action="admin.php?page=7" class="form-inline mb-3">
                <input type="text" name="filtre" class="form-control mr-2" placeholder="Filtrer..." value="<?= htmlspecialchars($filtre) ?>">
                <button type="submit" name="Filtrer" class="btn btn-outline-light btn-sm">🔍</button>
                <a href="admin.php?page=7" class="btn btn-outline-secondary btn-sm ml-2">Réinitialiser</a>
            </form>
            <table class="table table-dark table-hover table-bordered">
                <thead><tr><th>#</th><th>Leçon</th><th>Candidat</th><th>Début</th><th>Fin</th><th>Moniteur</th><th>État</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($lesPlannings as $p) :
                    $ek = strtolower($p['ETAT'] ?? '');
                    $badge = match($ek) { 'valide'=>'badge-valide', 'en attente'=>'badge-attente', 'annule'=>'badge-annule', default=>'badge-attente' };
                ?>
                <tr>
                    <td><?= $p['IDPLANNING'] ?></td>
                    <td><?= htmlspecialchars($p['IDLECON'] ?? '') ?></td>
                    <td><?= $p['IDCANDIDAT'] ? htmlspecialchars($p['IDCANDIDAT']) : '<span style="color:#777">Libre</span>' ?></td>
                    <td><?= htmlspecialchars($p['DATEHEURDEBUT'] ?? '') ?></td>
                    <td><?= htmlspecialchars($p['DATEHEURFIN'] ?? '') ?></td>
                    <td><?= htmlspecialchars($p['IDMONITEUR'] ?? '') ?></td>
                    <td><span class="<?= $badge ?>"><?= htmlspecialchars($p['ETAT'] ?? '') ?></span></td>
                    <td>
                        <a href="admin.php?page=7&action=edit&idplanning=<?= $p['IDPLANNING'] ?>" class="btn btn-warning btn-sm">✏️</a>
                        <a href="admin.php?page=7&action=sup&idplanning=<?= $p['IDPLANNING'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php break;

        // ══ PAGE 8 — EXAMENS ══════════════════════════════════════
        case 8:
            $lExamen = null;
            if (isset($_GET['action'], $_GET['idexamen'])) {
                $ide = (int)$_GET['idexamen'];
                if ($_GET['action'] === 'sup') { $unControleur->deleteExamen($ide); echo "<div class='alert alert-success'>✅ Examen supprimé.</div>"; }
                elseif ($_GET['action'] === 'edit') { $lExamen = $unControleur->selectWhereExamen($ide); }
            }
            if (isset($_POST['Valider'])) { $unControleur->insertExamen($_POST); echo "<div class='alert alert-success'>✅ Examen ajouté.</div>"; }
            if (isset($_POST['Modifier'])) { $_POST['vehicule'] = $_POST['idvehicule'] ?? $_POST['vehicule'] ?? ''; $unControleur->updateExamen($_POST); header("Location: admin.php?page=8"); exit; }
            $filtre = $_POST['filtre'] ?? '';
            $lesExamens = $unControleur->selectAllExamens($filtre);
            ?>
            <h2>📝 Gestion des Examens</h2>
            <div class="form-card">
                <h3><?= $lExamen ? "Modifier l'examen" : 'Ajouter un examen' ?></h3>
                <form method="POST" action="admin.php?page=8">
                    <div class="row">
                        <div class="col-md-5 form-group"><label>Date et heure *</label><input type="datetime-local" name="date_et_heure_examen" class="form-control" required value="<?= isset($lExamen['date_et_heure_examen']) ? date('Y-m-d\TH:i', strtotime($lExamen['date_et_heure_examen'])) : '' ?>"></div>
                        <div class="col-md-4 form-group"><label>Type de permis *</label><input type="text" name="type_de_permis" class="form-control" required placeholder="B, A, A2..." value="<?= htmlspecialchars($lExamen['type_de_permis'] ?? '') ?>"></div>
                        <div class="col-md-3 form-group"><label>Véhicule (ID)</label><input type="text" name="idvehicule" class="form-control" value="<?= htmlspecialchars($lExamen['vehicule'] ?? '') ?>"></div>
                    </div>
                    <?php if ($lExamen) : ?>
                        <input type="hidden" name="idexamen" value="<?= $lExamen['idexamen'] ?>">
                        <input type="hidden" name="date_et_heure_d_examen" value="<?= $lExamen['date_et_heure_examen'] ?? '' ?>">
                        <input type="hidden" name="vehicule" value="<?= $lExamen['vehicule'] ?? '' ?>">
                        <button type="submit" name="Modifier" class="btn btn-warning">💾 Modifier</button>
                    <?php else : ?>
                        <button type="submit" name="Valider" class="btn btn-success">➕ Ajouter</button>
                    <?php endif; ?>
                    <a href="admin.php?page=8" class="btn btn-secondary ml-2">Annuler</a>
                </form>
            </div>
            <table class="table table-dark table-hover table-bordered">
                <thead><tr><th>ID</th><th>Date/heure</th><th>Type permis</th><th>Véhicule</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($lesExamens as $ex) : ?>
                <tr>
                    <td><?= $ex['idexamen'] ?? '' ?></td>
                    <td><?= htmlspecialchars($ex['date_et_heure_examen'] ?? $ex['DATE_ET_HEURE_D_EXAMEN'] ?? '') ?></td>
                    <td><?= htmlspecialchars($ex['type_de_permis'] ?? $ex['TYPE_DE_PERMIS'] ?? '') ?></td>
                    <td><?= htmlspecialchars($ex['vehicule'] ?? $ex['VEHICULE'] ?? '') ?></td>
                    <td>
                        <a href="admin.php?page=8&action=edit&idexamen=<?= $ex['idexamen'] ?>" class="btn btn-warning btn-sm">✏️</a>
                        <a href="admin.php?page=8&action=sup&idexamen=<?= $ex['idexamen'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php break;

        // ══ PAGE 9 — FORMULES ═════════════════════════════════════
        case 9:
            $laFormule = null;
            if (isset($_GET['action'], $_GET['idformule'])) {
                $idf = (int)$_GET['idformule'];
                if ($_GET['action'] === 'sup') { $unControleur->deleteFormule($idf); echo "<div class='alert alert-success'>✅ Formule supprimée.</div>"; }
                elseif ($_GET['action'] === 'edit') { $laFormule = $unControleur->selectWhereFormule($idf); }
            }
            if (isset($_POST['Valider'])) { $unControleur->insertFormule($_POST); echo "<div class='alert alert-success'>✅ Formule ajoutée.</div>"; }
            if (isset($_POST['Modifier'])) { $unControleur->updateFormule($_POST); header("Location: admin.php?page=9"); exit; }
            $filtre      = $_POST['filtre'] ?? '';
            $lesFormules = $unControleur->selectAllFormules($filtre);
            ?>
            <h2>📦 Gestion des Formules</h2>

            <!-- Formulaire -->
            <div class="form-card">
                <h3><?= $laFormule ? 'Modifier la formule' : 'Ajouter une formule' ?></h3>
                <form method="POST" action="admin.php?page=9">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Nom * <small style="color:#888">(ex: Starter)</small></label>
                            <input type="text" name="nom" class="form-control" required
                                   placeholder="Starter, Confort, Accéléré..."
                                   value="<?= htmlspecialchars($laFormule['nom'] ?? '') ?>">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Label * <small style="color:#888">(ex: Essentiel)</small></label>
                            <input type="text" name="label" class="form-control" required
                                   placeholder="Essentiel, Premium..."
                                   value="<?= htmlspecialchars($laFormule['label'] ?? '') ?>">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Prix (€) *</label>
                            <input type="number" name="prix" class="form-control" required
                                   step="0.01" min="0" placeholder="499"
                                   value="<?= htmlspecialchars($laFormule['prix'] ?? '') ?>">
                        </div>
                        <div class="col-md-2 form-group">
                            <label>Recommandée ?</label>
                            <div class="mt-2">
                                <input type="checkbox" name="recommande" id="recommande"
                                       <?= !empty($laFormule['recommande']) && $laFormule['recommande'] == 1 ? 'checked' : '' ?>>
                                <label for="recommande" style="color:#aaa;font-size:13px;">⭐ Oui</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Points inclus * <small style="color:#888">— séparer par une virgule</small></label>
                        <textarea name="description" class="form-control" rows="3" required
                                  placeholder="Code de la route inclus,20 heures de conduite,Moniteur diplômé d'État"><?= htmlspecialchars($laFormule['description'] ?? '') ?></textarea>
                        <small style="color:#666;">Exemple : <em>Code de la route inclus,30 heures de conduite,Moniteur attitré</em></small>
                    </div>
                    <?php if ($laFormule) : ?>
                        <input type="hidden" name="num_formule" value="<?= $laFormule['num_formule'] ?? '' ?>">
                        <button type="submit" name="Modifier" class="btn btn-warning">💾 Modifier</button>
                    <?php else : ?>
                        <button type="submit" name="Valider" class="btn btn-success">➕ Ajouter</button>
                    <?php endif; ?>
                    <a href="admin.php?page=9" class="btn btn-secondary ml-2">Annuler</a>
                </form>
            </div>

            <!-- Aperçu des cartes tel qu'elles apparaissent sur le site -->
            <?php if (!empty($lesFormules)) : ?>
            <h3>Aperçu sur le site</h3>
            <div class="formule-preview-grid">
                <?php foreach ($lesFormules as $f) :
                    $star = !empty($f['recommande']) && $f['recommande'] == 1;
                    $pts  = array_filter(array_map('trim', explode(',', $f['description'] ?? '')));
                ?>
                <div class="formule-preview-card" style="
                    background: <?= $star ? '#0f0e0d' : 'rgba(255,255,255,.05)' ?>;
                    border: 1px solid <?= $star ? '#d94f1a' : 'rgba(255,255,255,.1)' ?>;">
                    <div style="font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#d94f1a;margin-bottom:8px;">
                        <?= $star ? '⭐ ' : '' ?><?= htmlspecialchars($f['label'] ?? '') ?>
                    </div>
                    <div style="font-size:20px;font-weight:800;color:#fff;margin-bottom:6px;">
                        <?= htmlspecialchars($f['nom'] ?? '') ?>
                    </div>
                    <div style="font-size:30px;font-weight:800;color:#fff;margin:10px 0;">
                        <sup style="font-size:13px;">€</sup><?= number_format((float)($f['prix'] ?? 0), 0) ?>
                        <small style="font-size:12px;color:#777;">dès</small>
                    </div>
                    <ul style="list-style:none;padding:0;margin:0 0 14px;">
                        <?php foreach ($pts as $pt) : ?>
                            <li style="font-size:12px;color:rgba(255,255,255,.6);padding:4px 0;border-bottom:1px solid rgba(255,255,255,.05);">
                                ✓ <?= htmlspecialchars($pt) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div style="font-size:11px;color:#666;text-align:center;">carte <?= $star ? '⭐ recommandée' : 'standard' ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Filtre + tableau -->
            <form method="POST" action="admin.php?page=9" class="form-inline mb-3">
                <input type="text" name="filtre" class="form-control mr-2" placeholder="Rechercher..." value="<?= htmlspecialchars($filtre) ?>">
                <button type="submit" name="Filtrer" class="btn btn-outline-light btn-sm">🔍</button>
                <a href="admin.php?page=9" class="btn btn-outline-secondary btn-sm ml-2">Réinitialiser</a>
            </form>
            <?php if (empty($lesFormules)) : ?>
                <div class="alert alert-secondary">Aucune formule pour le moment.</div>
            <?php else : ?>
                <p class="text-muted"><?= count($lesFormules) ?> formule(s)</p>
                <table class="table table-dark table-hover table-bordered">
                    <thead><tr><th>#</th><th>Nom</th><th>Label</th><th>Prix</th><th>⭐</th><th>Points</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($lesFormules as $f) : ?>
                    <tr>
                        <td><?= $f['num_formule'] ?></td>
                        <td><strong><?= htmlspecialchars($f['nom'] ?? '') ?></strong></td>
                        <td><?= htmlspecialchars($f['label'] ?? '') ?></td>
                        <td><?= number_format((float)($f['prix'] ?? 0), 0) ?> €</td>
                        <td><?= !empty($f['recommande']) && $f['recommande'] == 1 ? '⭐' : '—' ?></td>
                        <td style="font-size:12px;color:#aaa;"><?= htmlspecialchars(substr($f['description'] ?? '', 0, 55)) ?>...</td>
                        <td>
                            <a href="admin.php?page=9&action=edit&idformule=<?= $f['num_formule'] ?>" class="btn btn-warning btn-sm">✏️</a>
                            <a href="admin.php?page=9&action=sup&idformule=<?= $f['num_formule'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            <?php break;

    } // fin switch ?>
    </main>
</div>

<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>