<?php
session_start();
require_once("controleur/controleur.class.php");
$unControleur = new Controleur();

// ── Inscription candidat ──────────────────────────────────────────
$messageInscription = $_SESSION['inscription'] ?? ($_GET['inscription'] ?? '');
unset($_SESSION['inscription']);
if (isset($_POST['InscrireCandidat'])) {
    $tab = [
        'nom'       => trim($_POST['nom']       ?? ''),
        'prenom'    => trim($_POST['prenom']    ?? ''),
        'age'       => trim($_POST['age']       ?? ''),
        'email'     => trim($_POST['email']     ?? ''),
        'mdp'       => trim($_POST['mdp']       ?? ''),
        'telephone' => trim($_POST['telephone'] ?? ''),
        'type_user' => 'Candidat',
    ];
    if ($tab['nom'] && $tab['email'] && $tab['mdp']) {
        $unControleur->insertCandidat($tab);
        $_SESSION['inscription'] = 'success';
        header("Location: index.php?inscription=success");
        exit;
    } else {
        $_SESSION['inscription'] = 'error';
        header("Location: index.php?inscription=error");
        exit;
    }
}

// ── Connexion espace élève ────────────────────────────────────────
$messageConnexion = '';
if (isset($_POST['ConnexionEleve'])) {
    $unUser = $unControleur->verifConnexion(
        trim($_POST['email_co'] ?? ''),
        trim($_POST['mdp_co']   ?? '')
    );
    if ($unUser) {
        $_SESSION['nom']    = $unUser['NOM']    ?? $unUser['nom']    ?? '';
        $_SESSION['prenom'] = $unUser['PRENOM'] ?? $unUser['prenom'] ?? '';
        $_SESSION['email']  = $unUser['EMAIL']  ?? $unUser['email']  ?? '';
        $_SESSION['role']   = $unUser['TYPE_USER'] ?? $unUser['role'] ?? 'Candidat';
        if (($_SESSION['role'] ?? '') === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php?connecte=1");
        }
        exit;
    } else {
        $messageConnexion = 'error';
    }
}

// ── Déconnexion ───────────────────────────────────────────────────
if (isset($_GET['deconnexion'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// ── Réservation d'un créneau ──────────────────────────────────────
$messageReservation = '';
if (isset($_POST['ReserverPlanning']) && isset($_SESSION['email']) && (($_SESSION['role'] ?? '') === 'admin')) {
    $messageReservation = 'admin_forbidden';
} elseif (isset($_POST['ReserverPlanning']) && isset($_SESSION['email'])) {
    $candidat = $unControleur->selectCandidatByEmail($_SESSION['email']);
    if ($candidat) {
        $idCandReserv = $candidat['IDcandidat'] ?? $candidat['idcandidat'] ?? $candidat['IDCANDIDAT'];
        $resultat     = $unControleur->reserverPlanning(
            (int) $_POST['idplanning'],
            (int) $idCandReserv
        );
        $messageReservation = $resultat ? 'success' : 'already_taken';
    } else {
        $messageReservation = 'not_candidate';
    }
}

// ── Chargement des données ────────────────────────────────────────
$lesMoniteurs            = $unControleur->selectAllMoniteurs('');
$lesVehicules            = $unControleur->selectAllVehicules('');
$lesLecons               = $unControleur->selectAllLecons('');
$lesExamens              = $unControleur->selectAllExamens('');
$lesPlanningsDisponibles = $unControleur->selectPlanningsDisponibles();
$lesFormules             = $unControleur->selectAllFormules('');

$mesPlannings    = [];
$candidatSession = null;
if (isset($_SESSION['email'])) {
    $candidatSession = $unControleur->selectCandidatByEmail($_SESSION['email']);
    if ($candidatSession) {
        $idCandSess   = $candidatSession['IDcandidat'] ?? $candidatSession['idcandidat'] ?? $candidatSession['IDCANDIDAT'];
        $mesPlannings = $unControleur->selectMesPlannings((int)$idCandSess);
    }
}

// ── Helper dates en français ──────────────────────────────────────
function dateFr(string $dateStr): array {
    $jourfr = ['Monday'=>'Lundi','Tuesday'=>'Mardi','Wednesday'=>'Mercredi',
               'Thursday'=>'Jeudi','Friday'=>'Vendredi','Saturday'=>'Samedi','Sunday'=>'Dimanche'];
    $moisfr = ['January'=>'janvier','February'=>'février','March'=>'mars',
               'April'=>'avril','May'=>'mai','June'=>'juin','July'=>'juillet',
               'August'=>'août','September'=>'septembre','October'=>'octobre',
               'November'=>'novembre','December'=>'décembre'];
    try { $dt = new DateTime($dateStr); }
    catch (Exception $e) { return ['date'=>$dateStr,'heure'=>'','dt'=>null]; }
    $date = ($jourfr[$dt->format('l')] ?? $dt->format('l'))
          .' '.$dt->format('j').' '
          .($moisfr[$dt->format('F')] ?? $dt->format('F'))
          .' '.$dt->format('Y');
    return ['date'=>$date, 'heure'=>$dt->format('H\hi'), 'dt'=>$dt];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auto-École Castellane — Votre permis, simplement.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Fraunces:ital,wght@0,300;0,700;1,300&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
    /* ══ VARIABLES ════════════════════════════════════════════════ */
    :root {
        --noir:    #0f0e0d;
        --blanc:   #faf8f4;
        --accent:  #d94f1a;
        --accent2: #f07340;
        --gris:    #1e1c1a;
        --gris-lt: #f0ede7;
        --texte:   #2a2724;
        --muted:   #7a746d;
        --vert:    #1a9e5f;
        --font-h:  'Syne', sans-serif;
        --font-s:  'Fraunces', serif;
        --font-b:  'DM Sans', sans-serif;
        --nav-h:   68px;
        --r:       14px;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; font-size: 16px; }
    body { font-family: var(--font-b); background: var(--blanc); color: var(--texte); overflow-x: hidden; }
    a { text-decoration: none; color: inherit; }
    ul { list-style: none; }
    img { display: block; max-width: 100%; }

    /* ══ NAVBAR ═══════════════════════════════════════════════════ */
    .navbar {
        position: fixed; top: 0; left: 0; right: 0; z-index: 900;
        height: var(--nav-h);
        display: flex; align-items: center;
        padding: 0 36px;
        background: var(--noir);
        border-bottom: 1px solid rgba(255,255,255,.06);
        transition: background .3s;
    }
    .navbar.scrolled { background: rgba(15,14,13,.96); backdrop-filter: blur(14px); }

    .nav-logo {
        font-family: var(--font-h); font-weight: 800; font-size: 19px;
        color: var(--blanc); letter-spacing: -.5px;
        display: flex; align-items: center; gap: 9px; margin-right: 28px;
        flex-shrink: 0;
    }
    .nav-logo img { border-radius: 8px; width: 34px; height: 34px; object-fit: cover; }
    .nav-logo em { color: var(--accent); font-style: normal; }

    .nav-sep { width: 1px; height: 26px; background: rgba(255,255,255,.1); margin: 0 6px; }

    .nav-links { display: flex; align-items: center; gap: 2px; flex: 1; }
    .nav-links > li { position: relative; }
    .nav-links > li > a {
        display: flex; align-items: center; gap: 4px;
        padding: 7px 13px; border-radius: 9px;
        font-size: 13.5px; font-weight: 500;
        color: rgba(250,248,244,.65);
        transition: color .2s, background .2s;
    }
    .nav-links > li > a:hover,
    .nav-links > li > a.active {
        color: var(--blanc); background: rgba(255,255,255,.08);
    }
    .nav-links > li > a .chev { font-size: 9px; opacity: .5; transition: transform .2s; }
    .nav-links > li:hover > a .chev { transform: rotate(180deg); }

    /* Dropdown */
    .drop {
        position: absolute; top: calc(100% + 8px); left: 50%;
        transform: translateX(-50%) translateY(-6px);
        min-width: 210px;
        background: var(--gris); border-radius: 12px;
        border: 1px solid rgba(255,255,255,.09);
        padding: 7px; opacity: 0; pointer-events: none;
        transition: opacity .2s, transform .2s;
    }
    .nav-links > li:hover .drop {
        opacity: 1; pointer-events: auto;
        transform: translateX(-50%) translateY(0);
    }
    .drop a {
        display: flex; align-items: center; gap: 9px;
        padding: 9px 12px; border-radius: 8px;
        font-size: 13px; color: rgba(250,248,244,.7);
        transition: background .2s, color .2s;
    }
    .drop a:hover { background: rgba(255,255,255,.09); color: var(--blanc); }
    .drop a .di { font-size: 15px; width: 18px; text-align: center; }
    .drop hr { border: none; border-top: 1px solid rgba(255,255,255,.07); margin: 5px 0; }

    /* Nav right */
    .nav-right { display: flex; align-items: center; gap: 9px; margin-left: auto; }

    /* Chip utilisateur connecté */
    .user-chip {
        display: flex; align-items: center; gap: 8px;
        background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1);
        border-radius: 100px; padding: 4px 14px 4px 4px;
    }
    .user-av {
        width: 28px; height: 28px; border-radius: 50%;
        background: var(--accent); color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700;
    }
    .user-nm { font-size: 13px; font-weight: 500; color: var(--blanc); }

    .btn-co {
        padding: 8px 17px; border-radius: 9px; font-size: 13.5px; font-weight: 500;
        color: var(--blanc); background: transparent;
        border: 1px solid rgba(255,255,255,.2); cursor: pointer;
        transition: background .2s, border-color .2s;
    }
    .btn-co:hover { background: rgba(255,255,255,.07); border-color: rgba(255,255,255,.35); }
    .btn-inscr {
        padding: 9px 19px; border-radius: 9px; font-size: 13.5px; font-weight: 600;
        background: var(--accent); color: #fff; border: none; cursor: pointer;
        transition: opacity .2s, transform .2s;
    }
    .btn-inscr:hover { opacity: .87; transform: translateY(-1px); }
    .btn-deco {
        padding: 7px 13px; border-radius: 8px; font-size: 13px; font-weight: 600;
        background: rgba(217,79,26,.12); border: 1px solid rgba(217,79,26,.25);
        color: #f07340; cursor: pointer; transition: background .2s;
    }
    .btn-deco:hover { background: rgba(217,79,26,.22); }

    /* ══ HERO ═════════════════════════════════════════════════════ */
    .hero {
        min-height: 100vh; display: flex; align-items: center;
        padding: 100px 36px 70px;
        background: var(--noir); position: relative; overflow: hidden;
    }
    .hero-bg {
        position: absolute; inset: 0; pointer-events: none;
        background:
            radial-gradient(ellipse 75% 65% at 68% 45%, rgba(217,79,26,.14) 0%, transparent 65%),
            radial-gradient(ellipse 35% 45% at 15% 85%, rgba(240,115,64,.06) 0%, transparent 55%);
    }
    .hero-grid {
        position: absolute; inset: 0;
        background-image:
            linear-gradient(rgba(255,255,255,.022) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.022) 1px, transparent 1px);
        background-size: 52px 52px;
    }
    .hero-inner {
        position: relative; z-index: 1;
        display: grid; grid-template-columns: 1fr 420px; gap: 60px;
        align-items: center; width: 100%; max-width: 1200px; margin: 0 auto;
    }
    .hero-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(217,79,26,.15); border: 1px solid rgba(217,79,26,.3);
        color: var(--accent2); padding: 6px 14px; border-radius: 100px;
        font-size: 12.5px; font-weight: 600; margin-bottom: 26px;
    }
    .hero-badge::before { content:'●'; font-size:8px; animation: pulse 2s infinite; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.35} }

    .hero h1 {
        font-family: var(--font-h); font-weight: 800;
        font-size: clamp(40px, 5.5vw, 74px); line-height: 1.04;
        letter-spacing: -2.5px; color: var(--blanc); margin-bottom: 22px;
    }
    .hero h1 em { font-style: italic; font-family: var(--font-s); font-weight: 300; color: var(--accent2); }

    .hero-sub {
        font-size: 17px; color: rgba(250,248,244,.55);
        line-height: 1.75; max-width: 480px; margin-bottom: 36px;
    }
    .hero-cta { display: flex; gap: 12px; flex-wrap: wrap; }
    .btn-hero {
        padding: 15px 32px; border-radius: 10px; font-size: 15.5px; font-weight: 600;
        background: var(--accent); color: #fff; border: none; cursor: pointer;
        transition: opacity .2s, transform .2s;
    }
    .btn-hero:hover { opacity: .87; transform: translateY(-2px); }
    .btn-hero-o {
        padding: 14px 32px; border-radius: 10px; font-size: 15.5px; font-weight: 500;
        background: transparent; color: var(--blanc);
        border: 1.5px solid rgba(255,255,255,.22); cursor: pointer;
        transition: border-color .2s, background .2s;
    }
    .btn-hero-o:hover { border-color: rgba(255,255,255,.45); background: rgba(255,255,255,.05); }

    .hero-stats { display: flex; gap: 36px; margin-top: 56px; }
    .hstat strong {
        display: block; font-family: var(--font-h); font-size: 30px;
        font-weight: 800; color: var(--blanc); letter-spacing: -1px;
    }
    .hstat span { font-size: 12.5px; color: rgba(250,248,244,.45); }

    /* Carte connexion dans le hero */
    .hero-card {
        background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.11);
        border-radius: 18px; padding: 32px; backdrop-filter: blur(10px);
    }
    .hero-card h3 {
        font-family: var(--font-h); font-size: 20px; font-weight: 700;
        color: var(--blanc); margin-bottom: 6px;
    }
    .hero-card p.sc { font-size: 13px; color: rgba(250,248,244,.45); margin-bottom: 22px; }
    .hc-fg { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
    .hc-fg label { font-size: 12.5px; color: rgba(250,248,244,.5); font-weight: 500; }
    .hc-fg input {
        padding: 11px 14px; border-radius: 9px;
        background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12);
        color: var(--blanc); font-family: var(--font-b); font-size: 14px;
        outline: none; transition: border-color .2s;
    }
    .hc-fg input:focus { border-color: var(--accent); }
    .btn-hc {
        width: 100%; padding: 12px; background: var(--accent); color: #fff;
        border: none; border-radius: 9px; font-family: var(--font-b);
        font-size: 14.5px; font-weight: 600; cursor: pointer;
        transition: opacity .2s, transform .2s; margin-top: 4px;
    }
    .btn-hc:hover { opacity: .87; transform: translateY(-1px); }
    .hc-err {
        background: rgba(217,79,26,.12); border: 1px solid rgba(217,79,26,.3);
        color: var(--accent2); border-radius: 8px; padding: 10px 14px;
        font-size: 13px; margin-top: 12px; text-align: center;
    }
    .hc-ok {
        background: rgba(26,158,95,.12); border: 1px solid rgba(26,158,95,.3);
        color: #2ecc71; border-radius: 8px; padding: 10px 14px;
        font-size: 13px; margin-top: 12px; text-align: center;
    }
    .hc-switch { text-align: center; margin-top: 16px; font-size: 13px; color: rgba(250,248,244,.4); }
    .hc-switch a { color: var(--accent2); font-weight: 600; cursor: pointer; }

    /* ══ SECTION GÉNÉRIQUE ════════════════════════════════════════ */
    section { padding: 88px 36px; }
    .sec-wrap { max-width: 1200px; margin: 0 auto; }
    .stag {
        font-size: 11.5px; font-weight: 700; letter-spacing: 2.5px;
        text-transform: uppercase; color: var(--accent); margin-bottom: 12px;
        display: block;
    }
    .stitle {
        font-family: var(--font-h); font-size: clamp(28px, 3.8vw, 48px);
        font-weight: 800; letter-spacing: -1.5px; line-height: 1.08;
        margin-bottom: 16px;
    }
    .ssub {
        font-size: 16.5px; color: var(--muted); line-height: 1.75;
        max-width: 540px; margin-bottom: 46px;
    }

    /* ══ LEÇONS ═══════════════════════════════════════════════════ */
    #lecons { background: var(--blanc); }
    .lecons-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap: 18px; }
    .lecon-card {
        border: 1.5px solid #e8e3dc; border-radius: 14px; padding: 26px;
        cursor: pointer; transition: border-color .2s, transform .2s, box-shadow .2s;
        background: var(--blanc); position: relative; overflow: hidden;
    }
    .lecon-card::after {
        content:''; position: absolute; bottom:0; left:0; right:0;
        height: 3px; background: var(--accent);
        transform: scaleX(0); transform-origin: left;
        transition: transform .25s ease;
    }
    .lecon-card:hover { border-color: var(--accent); transform: translateY(-3px); box-shadow: 0 14px 36px rgba(0,0,0,.07); }
    .lecon-card:hover::after { transform: scaleX(1); }
    .lc-ico { font-size: 26px; margin-bottom: 14px; }
    .lecon-card h3 { font-family: var(--font-h); font-size: 18px; font-weight: 700; margin-bottom: 9px; }
    .lecon-card p { font-size: 13.5px; color: var(--muted); line-height: 1.6; }
    .lc-empty {
        grid-column: 1/-1; text-align: center; padding: 40px;
        color: var(--muted); font-size: 15px;
    }

    /* ══ PERMIS ═══════════════════════════════════════════════════ */
    #permis { background: var(--gris-lt); }
    .permis-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
    .permis-steps { display: flex; flex-direction: column; gap: 0; }
    .pstep {
        display: flex; gap: 18px; padding: 20px 0;
        border-bottom: 1px solid #e2ddd6;
        transition: background .2s;
    }
    .pstep:last-child { border-bottom: none; }
    .pstep-num {
        width: 38px; height: 38px; border-radius: 10px;
        background: var(--noir); color: var(--blanc);
        display: flex; align-items: center; justify-content: center;
        font-family: var(--font-h); font-size: 15px; font-weight: 800;
        flex-shrink: 0;
    }
    .pstep h4 { font-family: var(--font-h); font-size: 16px; font-weight: 700; margin-bottom: 5px; }
    .pstep p { font-size: 13.5px; color: var(--muted); line-height: 1.6; }
    .permis-tags { display: flex; flex-wrap: wrap; gap: 9px; margin-bottom: 28px; }
    .ptag {
        padding: 8px 18px; border-radius: 100px;
        background: var(--blanc); border: 1.5px solid #ddd;
        font-size: 13.5px; font-weight: 600; cursor: pointer;
        transition: all .2s;
    }
    .ptag:hover, .ptag.on { background: var(--noir); color: var(--blanc); border-color: var(--noir); }

    /* ══ MONITEURS ════════════════════════════════════════════════ */
    #moniteurs { background: var(--noir); }
    #moniteurs .stitle { color: var(--blanc); }
    #moniteurs .ssub { color: rgba(250,248,244,.45); }
    .moniteurs-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px,1fr)); gap: 16px; }
    .moniteur-card {
        background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.09);
        border-radius: 14px; padding: 26px 20px; text-align: center;
        transition: background .2s, border-color .2s, transform .2s;
    }
    .moniteur-card:hover { background: rgba(255,255,255,.09); border-color: rgba(217,79,26,.35); transform: translateY(-3px); }
    .mon-av {
        width: 60px; height: 60px; border-radius: 50%;
        background: var(--accent); color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-family: var(--font-h); font-size: 22px; font-weight: 800;
        margin: 0 auto 14px;
    }
    .moniteur-card h4 { font-family: var(--font-h); font-size: 16px; font-weight: 700; color: var(--blanc); margin-bottom: 5px; }
    .moniteur-card p { font-size: 12.5px; color: rgba(250,248,244,.4); }
    .mon-empty { grid-column:1/-1; text-align:center; color:rgba(250,248,244,.35); padding:40px; font-size:15px; }

    /* ══ VÉHICULES ════════════════════════════════════════════════ */
    #vehicules { background: var(--blanc); }
    .vehicules-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px,1fr)); gap: 18px; }
    .vehicule-card {
        border: 1.5px solid #e8e3dc; border-radius: 14px; padding: 24px;
        transition: border-color .2s, transform .2s;
    }
    .vehicule-card:hover { border-color: var(--accent); transform: translateY(-3px); }
    .veh-ico { font-size: 30px; margin-bottom: 14px; }
    .vehicule-card h4 { font-family: var(--font-h); font-size: 17px; font-weight: 700; margin-bottom: 6px; }
    .vehicule-card p { font-size: 13px; color: var(--muted); }
    .veh-badge {
        display: inline-block; margin-top: 12px;
        background: var(--gris-lt); border-radius: 100px;
        padding: 4px 12px; font-size: 12px; font-weight: 600; color: var(--texte);
    }
    .veh-empty { grid-column:1/-1; text-align:center; color:var(--muted); padding:40px; font-size:15px; }

    /* ══ MOTO ═════════════════════════════════════════════════════ */
    #moto {
        background: var(--gris);
        background-image: repeating-linear-gradient(-45deg,transparent,transparent 28px,rgba(255,255,255,.012) 28px,rgba(255,255,255,.012) 29px);
    }
    #moto .stitle { color: var(--blanc); }
    #moto .ssub { color: rgba(250,248,244,.45); }
    .moto-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 15px; }
    .moto-card {
        background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.09);
        border-radius: 13px; padding: 24px;
        transition: background .2s, border-color .2s;
    }
    .moto-card:hover { background: rgba(255,255,255,.09); border-color: rgba(217,79,26,.35); }
    .mc-tag { font-size: 10.5px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--accent); margin-bottom: 10px; }
    .moto-card h3 { font-family: var(--font-h); font-size: 20px; font-weight: 800; color: var(--blanc); margin-bottom: 8px; }
    .moto-card p { font-size: 13.5px; color: rgba(250,248,244,.45); line-height: 1.65; }

    /* ══ TARIFS ═══════════════════════════════════════════════════ */
    #tarifs { background: var(--gris-lt); }
    .tarifs-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 18px; }
    .tarif-card {
        border: 1.5px solid #e2ddd6; border-radius: 16px; padding: 30px;
        background: var(--blanc); transition: border-color .2s, transform .2s;
    }
    .tarif-card:hover { border-color: #bbb; transform: translateY(-3px); }
    .tarif-card.star { background: var(--noir); border-color: var(--noir); transform: scale(1.03); }
    .tarif-card.star:hover { transform: scale(1.03) translateY(-3px); }
    .tlabel { font-size: 10.5px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--accent); margin-bottom: 14px; }
    .tarif-card.star .tlabel { color: var(--accent2); }
    .tarif-card h3 { font-family: var(--font-h); font-size: 21px; font-weight: 700; margin-bottom: 6px; }
    .tarif-card.star h3 { color: var(--blanc); }
    .tprix { font-family: var(--font-h); font-size: 44px; font-weight: 800; letter-spacing: -2px; margin: 18px 0 6px; }
    .tarif-card.star .tprix { color: var(--blanc); }
    .tprix sup { font-size: 19px; vertical-align: top; margin-top: 12px; }
    .tprix small { font-size: 14px; font-weight: 400; color: #999; }
    .tarif-card.star .tprix small { color: rgba(250,248,244,.35); }
    .tfeats { margin: 22px 0; display: flex; flex-direction: column; gap: 11px; }
    .tfeats li { display: flex; align-items: center; gap: 9px; font-size: 13.5px; color: #555; }
    .tarif-card.star .tfeats li { color: rgba(250,248,244,.65); }
    .tfeats li::before {
        content:'✓'; width:19px; height:19px; border-radius:50%;
        background: var(--gris-lt); color: var(--vert);
        display:flex; align-items:center; justify-content:center;
        font-size:11px; font-weight:700; flex-shrink:0;
    }
    .tarif-card.star .tfeats li::before { background: rgba(255,255,255,.1); }
    .tbtn {
        width:100%; padding:13px; border-radius:9px; font-size:14.5px; font-weight:600;
        border: 1.5px solid #ddd; background: transparent; cursor:pointer;
        font-family: var(--font-b); transition: all .2s;
    }
    .tbtn:hover { background: var(--noir); color: var(--blanc); border-color: var(--noir); }
    .tarif-card.star .tbtn { background: var(--accent); border-color: var(--accent); color:#fff; }
    .tarif-card.star .tbtn:hover { opacity:.87; }

    /* ══ ABOUT ════════════════════════════════════════════════════ */
    #about { background: var(--blanc); }
    .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
    .about-nums { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .anum {
        background: var(--gris-lt); border-radius: 13px; padding: 22px;
        border: 1.5px solid #e8e3dc;
    }
    .anum strong { display:block; font-family: var(--font-h); font-size: 34px; font-weight:800; letter-spacing:-1.5px; margin-bottom:3px; color: var(--accent); }
    .anum span { font-size: 12.5px; color: var(--muted); }
    .about-txt h2 { font-family: var(--font-h); font-size: 38px; font-weight:800; letter-spacing:-1.5px; margin-bottom:18px; line-height:1.1; }
    .about-txt p { font-size: 15.5px; color: var(--muted); line-height:1.8; margin-bottom:14px; }

    /* ══ CONTACT ══════════════════════════════════════════════════ */
    #contact { background: var(--noir); }
    #contact .stitle { color: var(--blanc); }
    #contact .ssub { color: rgba(250,248,244,.45); }
    .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: start; }
    .cform {
        background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.09);
        border-radius: 17px; padding: 34px;
    }
    .cf-row { display: grid; grid-template-columns: 1fr 1fr; gap: 13px; }
    .cf-fg { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
    .cf-fg label { font-size: 12.5px; color: rgba(250,248,244,.5); font-weight:500; }
    .cf-fg input, .cf-fg select, .cf-fg textarea {
        padding: 11px 14px; border-radius: 9px;
        background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.11);
        color: var(--blanc); font-family: var(--font-b); font-size: 14px;
        outline: none; transition: border-color .2s;
    }
    .cf-fg input:focus, .cf-fg select:focus, .cf-fg textarea:focus { border-color: var(--accent); }
    .cf-fg select option { background: var(--gris); }
    .cf-fg textarea { resize:vertical; min-height:100px; }
    .btn-cf {
        width:100%; padding:13px; background: var(--accent); color:#fff;
        border:none; border-radius:9px; font-family: var(--font-b);
        font-size:14.5px; font-weight:600; cursor:pointer;
        transition: opacity .2s, transform .2s; margin-top:4px;
    }
    .btn-cf:hover { opacity:.87; transform:translateY(-1px); }
    .cinfos { display:flex; flex-direction:column; gap:18px; }
    .ci {
        display:flex; align-items:flex-start; gap:14px;
        padding:18px; background:rgba(255,255,255,.05);
        border:1px solid rgba(255,255,255,.07); border-radius:12px;
    }
    .ci-ico {
        width:40px; height:40px; border-radius:9px;
        background:rgba(217,79,26,.15); display:flex; align-items:center;
        justify-content:center; font-size:18px; flex-shrink:0;
    }
    .ci h4 { font-size:14.5px; font-weight:600; color:var(--blanc); margin-bottom:3px; }
    .ci p { font-size:13px; color:rgba(250,248,244,.45); }

    /* ══ MODAL INSCRIPTION ════════════════════════════════════════ */
    .modal-ov {
        position:fixed; inset:0; background:rgba(0,0,0,.72);
        backdrop-filter:blur(7px); z-index:1100;
        display:none; align-items:center; justify-content:center;
    }
    .modal-ov.open { display:flex; }
    .modal {
        background:var(--blanc); border-radius:20px;
        width:100%; max-width:480px; padding:40px;
        position:relative; animation:mup .3s ease;
        max-height:90vh; overflow-y:auto;
    }
    @keyframes mup { from{transform:translateY(18px);opacity:0} to{transform:translateY(0);opacity:1} }
    .modal-x {
        position:absolute; top:14px; right:14px;
        width:30px; height:30px; border-radius:7px;
        background:var(--gris-lt); border:none; cursor:pointer;
        font-size:15px; display:flex; align-items:center; justify-content:center;
    }
    .modal h2 { font-family:var(--font-h); font-size:25px; font-weight:800; margin-bottom:5px; }
    .modal p.ms { font-size:13.5px; color:var(--muted); margin-bottom:26px; }
    .m-fg { display:flex; flex-direction:column; gap:6px; margin-bottom:13px; }
    .m-fg label { font-size:12.5px; font-weight:500; color:#555; }
    .m-fg input, .m-fg select {
        padding:11px 14px; border-radius:9px;
        background:var(--gris-lt); border:1.5px solid #e5e0d8;
        font-family:var(--font-b); font-size:14px; color:var(--texte);
        outline:none; transition:border-color .2s, background .2s;
        width:100%;
    }
    .m-fg input:focus { border-color:var(--accent); background:#fff; }
    .m-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .btn-ms {
        width:100%; padding:13px; background:var(--accent); color:#fff;
        border:none; border-radius:9px; font-family:var(--font-b);
        font-size:14.5px; font-weight:600; cursor:pointer;
        transition:opacity .2s, transform .2s; margin-top:6px;
    }
    .btn-ms:hover { opacity:.87; transform:translateY(-1px); }
    .m-ok {
        background:rgba(26,158,95,.1); border:1px solid rgba(26,158,95,.3);
        color:#1a9e5f; border-radius:9px; padding:12px 16px;
        font-size:13.5px; margin-top:14px; text-align:center;
    }
    .m-err {
        background:rgba(217,79,26,.1); border:1px solid rgba(217,79,26,.3);
        color:var(--accent); border-radius:9px; padding:12px 16px;
        font-size:13.5px; margin-top:14px; text-align:center;
    }

    /* ══ FOOTER ═══════════════════════════════════════════════════ */
    .site-footer {
        background: #080807; padding:56px 36px 28px;
        border-top:1px solid rgba(255,255,255,.05);
    }
    .footer-grid { display:grid; grid-template-columns:2fr 1fr 1fr 1fr; gap:36px; margin-bottom:44px; }
    .fbrand .flogo {
        font-family:var(--font-h); font-size:18px; font-weight:800;
        color:var(--blanc); letter-spacing:-.5px;
        display:flex; align-items:center; gap:8px; margin-bottom:14px;
    }
    .fbrand .flogo .fdot { width:7px; height:7px; background:var(--accent); border-radius:50%; }
    .fbrand .flogo em { color:var(--accent); font-style:normal; }
    .fbrand p { font-size:13.5px; color:rgba(250,248,244,.35); line-height:1.7; max-width:230px; }
    .fcol h4 { font-family:var(--font-h); font-size:13.5px; font-weight:700; color:var(--blanc); margin-bottom:16px; }
    .fcol ul { display:flex; flex-direction:column; gap:9px; }
    .fcol ul li a { font-size:13.5px; color:rgba(250,248,244,.38); transition:color .2s; }
    .fcol ul li a:hover { color:var(--blanc); }
    .fbot {
        display:flex; justify-content:space-between; align-items:center;
        padding-top:22px; border-top:1px solid rgba(255,255,255,.05);
        flex-wrap:wrap; gap:10px;
    }
    .fbot p { font-size:12.5px; color:rgba(250,248,244,.28); }
    .fbot a { font-size:12.5px; color:rgba(250,248,244,.35); margin-left:18px; transition:color .2s; }
    .fbot a:hover { color:var(--blanc); }

    /* ══ RESPONSIVE ═══════════════════════════════════════════════ */
    @media (max-width:960px) {
        .nav-links, .nav-sep { display:none; }
        .hero-inner { grid-template-columns:1fr; }
        .hero-card { display:none; }
        .permis-grid, .about-grid, .contact-grid { grid-template-columns:1fr; }
        .tarifs-grid, .moto-grid { grid-template-columns:1fr; }
        .footer-grid { grid-template-columns:1fr 1fr; }
        .tarif-card.star { transform:none; }
        section { padding:60px 22px; }
        .navbar { padding:0 18px; }
        .hero { padding:90px 22px 55px; }
    }
    @media (max-width:600px) {
        .footer-grid { grid-template-columns:1fr; }
        .cf-row, .m-row { grid-template-columns:1fr; }
    }

    /* ══ ANIMATIONS SCROLL ════════════════════════════════════════ */
    .reveal {
        opacity:0; transform:translateY(22px);
        transition:opacity .55s ease, transform .55s ease;
    }
    .reveal.vis { opacity:1; transform:translateY(0); }

    /* ══ PLANNINGS / RÉSERVATION (variante Obed) ══════════════════ */
    #plannings { background: var(--noir); }
    #plannings .stitle { color: var(--blanc); }
    #plannings .ssub { color: rgba(250,248,244,.45); }
    .resa-msg { border-radius: 12px; padding: 16px 20px; font-size: 14px; font-weight: 500; margin-bottom: 36px; }
    .resa-ok  { background: rgba(26,158,95,.12);  border: 1px solid rgba(26,158,95,.3);  color: #2ecc71; }
    .resa-err { background: rgba(217,79,26,.12);  border: 1px solid rgba(217,79,26,.3);  color: var(--accent2); }
    .plannings-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px,1fr)); gap: 18px; }
    .planning-card { background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.09); border-radius: 16px; padding: 24px; display: flex; flex-direction: column; gap: 12px; }
    .planning-card-mine { border-color: rgba(26,158,95,.25); }
    .pc-badge { display: inline-block; align-self: flex-start; background: rgba(217,79,26,.15); color: var(--accent2); border: 1px solid rgba(217,79,26,.25); border-radius: 100px; padding: 4px 12px; font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
    .pc-badge-mine { background: rgba(26,158,95,.15); color: #2ecc71; border-color: rgba(26,158,95,.25); }
    .pc-titre { font-family: var(--font-h); font-size: 17px; font-weight: 700; color: var(--blanc); }
    .pc-date, .pc-heure { display: flex; align-items: center; gap: 8px; font-size: 13.5px; color: rgba(250,248,244,.6); }
    .pc-duree { margin-left: auto; background: rgba(255,255,255,.08); border-radius: 100px; padding: 3px 10px; font-size: 11.5px; font-weight: 600; color: rgba(250,248,244,.5); }
    .pc-moniteur { display: flex; align-items: center; gap: 9px; padding-top: 4px; border-top: 1px solid rgba(255,255,255,.07); }
    .pc-av { width: 30px; height: 30px; border-radius: 50%; background: var(--accent); color: #fff; display: flex; align-items: center; justify-content: center; font-family: var(--font-h); font-size: 11px; font-weight: 800; }
    .pc-moniteur span { font-size: 13px; color: rgba(250,248,244,.55); }
    .pc-etat { align-self: flex-start; border-radius: 100px; padding: 5px 14px; font-size: 12px; font-weight: 700; }
    .btn-reserver { width: 100%; margin-top: auto; padding: 12px; background: var(--accent); color: #fff; border: none; border-radius: 10px; font-family: var(--font-b); font-size: 14px; font-weight: 600; cursor: pointer; }
    .btn-reserver-lock { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.15); color: rgba(250,248,244,.5); }
    .plannings-empty { text-align: center; padding: 64px 20px; color: rgba(250,248,244,.35); }
    .mes-resa { margin-top: 64px; }
    .mr-titre { font-family: var(--font-h); font-size: 20px; font-weight: 700; color: var(--blanc); margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid rgba(255,255,255,.08); }
    </style>
</head>
<body>

<!-- ══════════════════════════════════════════════════════
     NAVBAR
══════════════════════════════════════════════════════ -->
<nav class="navbar" id="navbar">
    <a href="index.php" class="nav-logo">
        <img src="images/logor.png" alt="Logo Castellane">
        Auto<em>École</em>&nbsp;Castellane
    </a>

    <div class="nav-sep"></div>

    <ul class="nav-links">
        <li><a href="#hero" class="active">Accueil</a></li>

        <li>
            <a href="#lecons">Leçons de conduite <span class="chev">▾</span></a>
            <ul class="drop">
                <li><a href="#lecons"><span class="di">📚</span>Nos leçons</a></li>
                <li><a href="#plannings"><span class="di">📅</span>Plannings &amp; créneaux</a></li>
                <li><a href="#moniteurs"><span class="di">👨‍🏫</span>Nos moniteurs</a></li>
                <li><a href="#vehicules"><span class="di">🚗</span>Nos véhicules</a></li>
            </ul>
        </li>

        <li><a href="#permis">Code &amp; Permis <span class="chev">▾</span></a>
            <ul class="drop">
                <li><a href="#permis"><span class="di">📋</span>Types de permis</a></li>
                <li><a href="#tarifs"><span class="di">💶</span>Financement &amp; tarifs</a></li>
                <li><a href="#examens"><span class="di">📝</span>Prochains examens</a></li>
                <li><a href="#contact"><span class="di">🤝</span>Contacter un conseiller</a></li>
            </ul>
        </li>

        <li><a href="#moto">Permis moto</a></li>
        <li><a href="#tarifs">Nos tarifs</a></li>
        <li><a href="#about">Qui sommes-nous</a></li>

        <li><a href="#" onclick="openModal()">Autres services <span class="chev">▾</span></a>
            <ul class="drop">
                <li><a href="#lecons"><span class="di">📦</span>Nos formules</a></li>
                <li><a href="#"><span class="di">🔄</span>Récupération de points</a></li>
                <li><a href="#moto"><span class="di">🏍️</span>BSR / AM</a></li>
                <li><a href="#contact"><span class="di">📄</span>Devis personnalisé</a></li>
            </ul>
        </li>
    </ul>

    <div class="nav-right">
        <?php if (isset($_SESSION['email'])) : ?>
            <div class="user-chip">
                <div class="user-av">
                    <?= strtoupper(substr($_SESSION['prenom'],0,1).substr($_SESSION['nom'],0,1)) ?>
                </div>
                <span class="user-nm"><?= htmlspecialchars($_SESSION['prenom'].' '.$_SESSION['nom']) ?></span>
            </div>
            <a href="index.php?deconnexion=1" class="btn-deco">⏻ Déconnexion</a>
        <?php else : ?>
            <button class="btn-co" onclick="showHeroCard()">Connexion</button>
            <button class="btn-inscr" onclick="openModal()">S'inscrire</button>
        <?php endif; ?>
        <a href="admin.php" class="btn-co" style="font-size:12px;padding:7px 13px;opacity:.6;">⚙ Admin</a>
    </div>
</nav>

<!-- ══════════════════════════════════════════════════════
     HERO
══════════════════════════════════════════════════════ -->
<section class="hero" id="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>
    <div class="hero-inner">

        <!-- Texte gauche -->
        <div class="hero-left">
            <div class="hero-badge">🏆 Auto-école agréée Préfecture</div>
            <h1>Votre permis,<br><em>simplement.</em></h1>
            <p class="hero-sub">Leçons flexibles, moniteurs diplômés d'État, suivi personnalisé. L'auto-école Castellane vous accompagne jusqu'à la réussite.</p>
            <div class="hero-cta">
                <button class="btn-hero" onclick="openModal()">Commencer mon inscription</button>
                <a href="#tarifs"><button class="btn-hero-o">Voir nos tarifs →</button></a>
            </div>
            <div class="hero-stats">
                <div class="hstat"><strong>83%</strong><span>taux de réussite</span></div>
                <div class="hstat"><strong>+500</strong><span>élèves formés</span></div>
                <div class="hstat"><strong>15+</strong><span>moniteurs diplômés</span></div>
            </div>
        </div>

        <!-- Carte connexion droite -->
        <div class="hero-card" id="heroCard">
            <?php if (isset($_SESSION['email'])) : ?>
                <h3>Bonjour, <?= htmlspecialchars($_SESSION['prenom']) ?> 👋</h3>
                <p class="sc">Vous êtes connecté à votre espace élève.</p>
                <a href="index.php?deconnexion=1">
                    <button class="btn-hc" style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);">
                        Se déconnecter
                    </button>
                </a>
            <?php else : ?>
                <h3>Espace élève</h3>
                <p class="sc">Connectez-vous pour suivre votre formation.</p>
                <form method="POST" action="index.php#hero">
                    <div class="hc-fg">
                        <label>Email</label>
                        <input type="email" name="email_co" placeholder="votre@email.com" required>
                    </div>
                    <div class="hc-fg">
                        <label>Mot de passe</label>
                        <input type="password" name="mdp_co" placeholder="••••••••" required>
                    </div>
                    <button type="submit" name="ConnexionEleve" class="btn-hc">
                        Se connecter →
                    </button>
                    <?php if ($messageConnexion === 'error') : ?>
                        <div class="hc-err">⚠️ Identifiants incorrects.</div>
                    <?php endif; ?>
                </form>
                <p class="hc-switch">
                    Pas de compte ? <a onclick="openModal()">S'inscrire gratuitement</a>
                </p>
            <?php endif; ?>
        </div>

    </div>
</section>

<!-- ══════════════════════════════════════════════════════
     LEÇONS DE CONDUITE
══════════════════════════════════════════════════════ -->
<section id="lecons">
    <div class="sec-wrap">
        <span class="stag">Nos leçons</span>
        <h2 class="stitle">Des leçons pour chaque niveau</h2>
        <p class="ssub">Découvrez toutes nos formules de conduite, adaptées à votre rythme et vos besoins.</p>

        <div class="lecons-grid">
            <?php if (!empty($lesLecons)) :
                $icons = ['🚗','🛣️','🏙️','🌧️','🌙','🗺️','🔄','⭐'];
                $i = 0;
                foreach ($lesLecons as $l) : ?>
                <div class="lecon-card reveal">
                    <div class="lc-ico"><?= $icons[$i % count($icons)] ?></div>
                    <h3><?= htmlspecialchars($l['TITRE']) ?></h3>
                    <p><strong><?= htmlspecialchars($l['TYPE_DE_LECON']) ?></strong></p>
                    <p><?= htmlspecialchars($l['DESCRIPTION']) ?></p>
                </div>
            <?php $i++; endforeach;
            else : ?>
                <div class="lc-empty">Aucune leçon disponible pour le moment.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════════════
     PERMIS DE CONDUIRE
══════════════════════════════════════════════════════ -->
<section id="permis">
    <div class="sec-wrap">
        <div class="permis-grid">
            <div>
                <span class="stag">Permis de conduire</span>
                <h2 class="stitle">Quel permis vous correspond ?</h2>
                <p class="ssub">Boîte manuelle, automatique, conduite accompagnée — nous vous guidons vers la formule idéale.</p>
                <div class="permis-tags">
                    <span class="ptag on">Permis B</span>
                    <span class="ptag">B automatique</span>
                    <span class="ptag">AAC (15 ans)</span>
                    <span class="ptag">Accéléré</span>
                </div>
                <button class="btn-hero" onclick="openModal()">Commencer mon inscription</button>
            </div>
            <div class="permis-steps">
                <div class="pstep reveal">
                    <div class="pstep-num">1</div>
                    <div>
                        <h4>Inscription en ligne</h4>
                        <p>Créez votre dossier en quelques minutes sans vous déplacer.</p>
                    </div>
                </div>
                <div class="pstep reveal">
                    <div class="pstep-num">2</div>
                    <div>
                        <h4>Code de la route</h4>
                        <p>Accès aux supports de révision et examens blancs illimités.</p>
                    </div>
                </div>
                <div class="pstep reveal">
                    <div class="pstep-num">3</div>
                    <div>
                        <h4>Leçons de conduite</h4>
                        <p>Planifiez vos créneaux avec votre moniteur attitré.</p>
                    </div>
                </div>
                <div class="pstep reveal">
                    <div class="pstep-num">4</div>
                    <div>
                        <h4>Examen &amp; permis</h4>
                        <p>83 % de nos élèves réussissent au premier passage.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════════════
     NOS MONITEURS
══════════════════════════════════════════════════════ -->
<section id="moniteurs">
    <div class="sec-wrap">
        <span class="stag">L'équipe</span>
        <h2 class="stitle">Nos moniteurs diplômés</h2>
        <p class="ssub">Tous nos moniteurs sont titulaires du BEPECASER ou du titre professionnel ECSR et formés en pédagogie moderne.</p>

        <div class="moniteurs-grid">
            <?php if (!empty($lesMoniteurs)) :
                foreach ($lesMoniteurs as $m) :
                    $init = strtoupper(
                        substr($m['NOM']    ?? 'M', 0, 1) .
                        substr($m['PRENOM'] ?? '',  0, 1)
                    ); ?>
                <div class="moniteur-card reveal">
                    <div class="mon-av"><?= $init ?></div>
                    <h4><?= htmlspecialchars($m['PRENOM'].' '.$m['NOM']) ?></h4>
                    <p><?= htmlspecialchars($m['EMAIL']) ?></p>
                </div>
            <?php endforeach;
            else : ?>
                <div class="mon-empty">Aucun moniteur disponible pour le moment.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════════════
     NOS VÉHICULES
══════════════════════════════════════════════════════ -->
<section id="vehicules">
    <div class="sec-wrap">
        <span class="stag">La flotte</span>
        <h2 class="stitle">Nos véhicules</h2>
        <p class="ssub">Flotte moderne, entretenue régulièrement, équipée de doubles commandes pour votre sécurité.</p>

        <div class="vehicules-grid">
            <?php if (!empty($lesVehicules)) :
                foreach ($lesVehicules as $v) : ?>
                <div class="vehicule-card reveal">
                    <div class="veh-ico">🚗</div>
                    <h4><?= htmlspecialchars($v['MARQUE'].' '.$v['MODELE']) ?></h4>
                    <p>Véhicule de formation double commande</p>
                    <span class="veh-badge"><?= htmlspecialchars($v['IMMATRICULATION']) ?></span>
                </div>
            <?php endforeach;
            else : ?>
                <div class="veh-empty">Aucun véhicule disponible pour le moment.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════════════
     PROCHAINS EXAMENS
══════════════════════════════════════════════════════ -->
<section id="examens" style="background:var(--gris-lt);">
    <div class="sec-wrap">
        <span class="stag">Examens</span>
        <h2 class="stitle">Prochains examens disponibles</h2>
        <p class="ssub">Consultez les prochaines sessions d'examen et inscrivez-vous directement en ligne.</p>

        <div class="vehicules-grid">
            <?php if (!empty($lesExamens)) :
                foreach ($lesExamens as $ex) : ?>
                <div class="vehicule-card reveal" style="border-left:3px solid var(--accent);">
                    <div class="veh-ico">📝</div>
                    <h4><?= htmlspecialchars($ex['TYPE_DE_PERMIS']) ?></h4>
                    <p>🕐 <?= htmlspecialchars($ex['date_et_heure_examen']) ?></p>
                    <p style="font-size:12.5px;color:var(--muted);margin-top:5px;">
                        Véhicule : <?= htmlspecialchars($ex['vehicule']) ?>
                    </p>
                    <span class="veh-badge" style="background:rgba(217,79,26,.1);color:var(--accent);">
                        Permis <?= htmlspecialchars($ex['TYPE_DE_PERMIS']) ?>
                    </span>
                </div>
            <?php endforeach;
            else : ?>
                <div class="veh-empty">Aucun examen planifié pour le moment.</div>
            <?php endif; ?>
        </div>

        <div style="text-align:center;margin-top:36px;">
            <button class="btn-hero" onclick="openModal()">
                S'inscrire à un examen →
            </button>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════════════
     PERMIS MOTO
══════════════════════════════════════════════════════ -->
<section id="moto">
    <div class="sec-wrap">
        <span class="stag">Deux-roues</span>
        <h2 class="stitle">Permis moto</h2>
        <p class="ssub">De l'AM au permis A, toutes nos formations moto pour chaque profil et chaque âge.</p>
        <div class="moto-grid">
            <div class="moto-card reveal">
                <div class="mc-tag">Dès 14 ans</div>
                <h3>Permis AM / BSR</h3>
                <p>Pour conduire un cyclomoteur 50cc. Obligatoire pour les personnes nées après le 1er janvier 1988.</p>
            </div>
            <div class="moto-card reveal">
                <div class="mc-tag">Dès 18 ans</div>
                <h3>Permis A2</h3>
                <p>Motos d'une puissance maximale de 35 kW. Accessible dès 18 ans sans restriction préalable.</p>
            </div>
            <div class="moto-card reveal">
                <div class="mc-tag">Dès 24 ans</div>
                <h3>Permis A (direct)</h3>
                <p>Accès direct sans restriction de puissance pour les conducteurs de 24 ans ou plus.</p>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════════════ PLANNINGS / RÉSERVATION -->
<section id="plannings">
    <div class="sec-wrap">
        <div class="sec-header">
            <span class="stag" style="color:var(--accent2);">Réservation</span>
            <h2 class="stitle">Créneaux disponibles</h2>
            <p class="ssub">
                <?= isset($_SESSION['email']) ? 'Sélectionnez un créneau et réservez-le en un clic.' : 'Connectez-vous pour réserver un créneau de conduite.' ?>
            </p>
        </div>

        <?php if ($messageReservation === 'success') : ?>
            <div class="resa-msg resa-ok">✅ Créneau réservé avec succès ! Retrouvez-le dans "Mes réservations" ci-dessous.</div>
        <?php elseif ($messageReservation === 'already_taken') : ?>
            <div class="resa-msg resa-err">⚠️ Ce créneau vient d'être pris. Choisissez-en un autre.</div>
        <?php elseif ($messageReservation === 'admin_forbidden') : ?>
            <div class="resa-msg resa-err">⚠️ Un administrateur ne peut pas réserver de créneau. Connectez-vous avec un compte élève.</div>
        <?php elseif ($messageReservation === 'not_candidate') : ?>
            <div class="resa-msg resa-err">⚠️ Seuls les candidats inscrits peuvent réserver un créneau.</div>
        <?php endif; ?>

        <?php if (!empty($lesPlanningsDisponibles)) : ?>
            <div class="plannings-grid">
                <?php foreach ($lesPlanningsDisponibles as $p) :
                    $dD = dateFr($p['DATEHEURDEBUT'] ?? '');
                    $dF = dateFr($p['DATEHEURFIN']   ?? '');
                    $dur = ($dD['dt'] && $dF['dt'])
                           ? (int)(($dF['dt']->getTimestamp() - $dD['dt']->getTimestamp()) / 60) : 0;
                ?>
                <div class="planning-card reveal">
                    <?php if (!empty($p['TYPE_DE_LECON'])) : ?>
                        <div class="pc-badge"><?= htmlspecialchars($p['TYPE_DE_LECON']) ?></div>
                    <?php endif; ?>
                    <div class="pc-titre">
                        <?= !empty($p['TITRE_LECON']) ? htmlspecialchars($p['TITRE_LECON']) : 'Leçon de conduite' ?>
                    </div>
                    <div class="pc-date">
                        <span class="pc-ico">📅</span> <?= htmlspecialchars($dD['date']) ?>
                    </div>
                    <div class="pc-heure">
                        <span class="pc-ico">🕐</span> <?= $dD['heure'] ?> → <?= $dF['heure'] ?>
                        <?php if ($dur > 0) : ?><span class="pc-duree"><?= $dur ?> min</span><?php endif; ?>
                    </div>
                    <?php if (!empty($p['NOM_MONITEUR'])) : ?>
                    <div class="pc-moniteur">
                        <div class="pc-av"><?= strtoupper(substr($p['PRENOM_MONITEUR']??'',0,1).substr($p['NOM_MONITEUR']??'',0,1)) ?></div>
                        <span><?= htmlspecialchars(($p['PRENOM_MONITEUR']??'').' '.($p['NOM_MONITEUR']??'')) ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['email']) && (($_SESSION['role'] ?? '') === 'admin')) : ?>
                        <button class="btn-reserver btn-reserver-lock" disabled>🔒 Réservation réservée aux élèves</button>
                    <?php elseif (isset($_SESSION['email'])) : ?>
                        <form method="POST" action="index.php#plannings">
                            <input type="hidden" name="idplanning" value="<?= (int)($p['IDPLANNING'] ?? 0) ?>">
                            <button type="submit" name="ReserverPlanning" class="btn-reserver">Réserver ce créneau →</button>
                        </form>
                    <?php else : ?>
                        <button class="btn-reserver btn-reserver-lock" onclick="showHeroCard()">🔒 Connectez-vous pour réserver</button>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="plannings-empty">
                <div class="pe-ico">📅</div>
                <p>Aucun créneau disponible pour le moment.</p>
            </div>
        <?php endif; ?>

        <?php if (!empty($mesPlannings)) : ?>
            <div class="mes-resa">
                <h3 class="mr-titre">📋 Mes réservations</h3>
                <div class="plannings-grid">
                    <?php foreach ($mesPlannings as $p) :
                        $dD   = dateFr($p['DATEHEURDEBUT'] ?? '');
                        $dF   = dateFr($p['DATEHEURFIN']   ?? '');
                        $dur  = ($dD['dt'] && $dF['dt'])
                                ? (int)(($dF['dt']->getTimestamp() - $dD['dt']->getTimestamp()) / 60) : 0;
                        $ek   = strtolower($p['ETAT'] ?? '');
                        $ebg  = match($ek) { 'valide'=>'rgba(26,158,95,.15)', 'annule'=>'rgba(231,76,60,.15)', default=>'rgba(240,180,41,.15)' };
                        $ec   = match($ek) { 'valide'=>'#1a9e5f', 'annule'=>'#e74c3c', default=>'#f0b429' };
                    ?>
                    <div class="planning-card planning-card-mine reveal">
                        <?php if (!empty($p['TYPE_DE_LECON'])) : ?>
                            <div class="pc-badge pc-badge-mine"><?= htmlspecialchars($p['TYPE_DE_LECON']) ?></div>
                        <?php endif; ?>
                        <div class="pc-titre">
                            <?= !empty($p['TITRE_LECON']) ? htmlspecialchars($p['TITRE_LECON']) : 'Leçon de conduite' ?>
                        </div>
                        <div class="pc-date">
                            <span class="pc-ico">📅</span> <?= htmlspecialchars($dD['date']) ?>
                        </div>
                        <div class="pc-heure">
                            <span class="pc-ico">🕐</span> <?= $dD['heure'] ?> → <?= $dF['heure'] ?>
                            <?php if ($dur > 0) : ?><span class="pc-duree"><?= $dur ?> min</span><?php endif; ?>
                        </div>
                        <?php if (!empty($p['NOM_MONITEUR'])) : ?>
                        <div class="pc-moniteur">
                            <div class="pc-av"><?= strtoupper(substr($p['PRENOM_MONITEUR']??'',0,1).substr($p['NOM_MONITEUR']??'',0,1)) ?></div>
                            <span><?= htmlspecialchars(($p['PRENOM_MONITEUR']??'').' '.($p['NOM_MONITEUR']??'')) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="pc-etat" style="background:<?= $ebg ?>;color:<?= $ec ?>;">
                            <?= ucfirst(htmlspecialchars($p['ETAT'] ?? 'en attente')) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>


<!-- ══════════════════════════════════════════════════════
     TARIFS
══════════════════════════════════════════════════════ -->
<section id="tarifs">
    <div class="sec-wrap">
        <span class="stag">Tarifs</span>
        <h2 class="stitle">Des prix transparents</h2>
        <p class="ssub">Toutes nos formules incluent le code de la route. Sans frais cachés.</p>
        <div class="tarifs-grid">
            <?php if (!empty($lesFormules)) : foreach ($lesFormules as $f) : ?>
            <div class="tarif-card<?= !empty($f['recommande']) ? ' star' : '' ?> reveal">
                <div class="tlabel"><?= !empty($f['recommande']) ? '⭐ ' : '' ?><?= htmlspecialchars($f['label'] ?? '') ?></div>
                <h3><?= htmlspecialchars($f['nom'] ?? '') ?></h3>
                <div class="tprix"><sup>€</sup><?= htmlspecialchars(rtrim(rtrim(number_format((float)($f['prix'] ?? 0), 2, ',', ' '), '0'), ',')) ?><small> dès</small></div>
                <ul class="tfeats">
                    <?php foreach (array_filter(array_map('trim', explode(',', $f['description'] ?? ''))) as $point) : ?>
                    <li><?= htmlspecialchars($point) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button class="tbtn" onclick="openModal()">Choisir</button>
            </div>
            <?php endforeach; else : /* Fallback tarifs si aucune formule en BDD */ ?>
            <div class="tarif-card reveal">
                <div class="tlabel">Essentiel</div>
                <h3>Starter</h3>
                <div class="tprix"><sup>€</sup>499<small> dès</small></div>
                <ul class="tfeats">
                    <li>Code de la route inclus</li>
                    <li>20 heures de conduite</li>
                    <li>Moniteur diplômé d'État</li>
                    <li>Suivi pédagogique</li>
                </ul>
                <button class="tbtn" onclick="openModal()">Choisir</button>
            </div>
            <div class="tarif-card star reveal">
                <div class="tlabel">⭐ Recommandé</div>
                <h3>Confort</h3>
                <div class="tprix"><sup>€</sup>699<small> dès</small></div>
                <ul class="tfeats">
                    <li>Code de la route inclus</li>
                    <li>30 heures de conduite</li>
                    <li>Moniteur attitré</li>
                    <li>Suivi personnalisé</li>
                    <li>Examen blanc offert</li>
                </ul>
                <button class="tbtn" onclick="openModal()">Choisir</button>
            </div>
            <div class="tarif-card reveal">
                <div class="tlabel">Premium</div>
                <h3>Accéléré</h3>
                <div class="tprix"><sup>€</sup>899<small> dès</small></div>
                <ul class="tfeats">
                    <li>Code de la route inclus</li>
                    <li>Heures illimitées</li>
                    <li>Formation 15 jours</li>
                    <li>Coach dédié</li>
                    <li>Priorité examen</li>
                </ul>
                <button class="tbtn" onclick="openModal()">Choisir</button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════════════
     QUI SOMMES-NOUS
══════════════════════════════════════════════════════ -->
<section id="about">
    <div class="sec-wrap">
        <div class="about-grid">
            <div class="about-nums">
                <div class="anum reveal"><strong>83%</strong><span>taux de réussite</span></div>
                <div class="anum reveal"><strong>+500</strong><span>élèves formés</span></div>
                <div class="anum reveal"><strong>15+</strong><span>moniteurs diplômés</span></div>
                <div class="anum reveal"><strong>10 ans</strong><span>d'expérience</span></div>
            </div>
            <div class="about-txt">
                <span class="stag">Qui sommes-nous</span>
                <h2>L'auto-école Castellane</h2>
                <p>Depuis plus de 10 ans, nous formons des conducteurs responsables et confiants. Notre équipe de moniteurs diplômés d'État met tout en œuvre pour vous accompagner jusqu'à l'obtention de votre permis.</p>
                <p>Agréée par la Préfecture, notre école applique une pédagogie moderne alliant cours théoriques, mises en situation pratiques et suivi individualisé.</p>
                <p>📧 castellane@gmail.com</p>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════════════
     CONTACT
══════════════════════════════════════════════════════ -->
<section id="contact">
    <div class="sec-wrap">
        <span class="stag">Contact</span>
        <h2 class="stitle">Contacter un conseiller</h2>
        <p class="ssub">Notre équipe répond du lundi au samedi. Nous vous recontactons sous 24h.</p>

        <div class="contact-grid">
            <form class="cform" method="POST" action="index.php#contact">
                <div class="cf-row">
                    <div class="cf-fg"><label>Prénom</label><input type="text" name="prenom_c" placeholder="Votre prénom"></div>
                    <div class="cf-fg"><label>Nom</label><input type="text" name="nom_c" placeholder="Votre nom"></div>
                </div>
                <div class="cf-fg"><label>Email</label><input type="email" name="email_c" placeholder="votre@email.com"></div>
                <div class="cf-fg"><label>Téléphone</label><input type="tel" name="tel_c" placeholder="06 00 00 00 00"></div>
                <div class="cf-fg">
                    <label>Sujet</label>
                    <select name="sujet_c">
                        <option value="">Choisissez un sujet</option>
                        <option>Inscription permis B</option>
                        <option>Permis moto</option>
                        <option>Code de la route</option>
                        <option>Tarifs et formules</option>
                        <option>Récupération de points</option>
                        <option>Autre demande</option>
                    </select>
                </div>
                <div class="cf-fg">
                    <label>Message</label>
                    <textarea name="message_c" placeholder="Décrivez votre demande..."></textarea>
                </div>
                <button type="submit" name="EnvoyerContact" class="btn-cf">Envoyer →</button>
            </form>

            <div class="cinfos">
                <div class="ci"><div class="ci-ico">📧</div><div><h4>Email</h4><p>castellane@gmail.com</p></div></div>
                <div class="ci"><div class="ci-ico">📍</div><div><h4>Adresse</h4><p>Auto-École Castellane<br>France</p></div></div>
                <div class="ci"><div class="ci-ico">🕐</div><div><h4>Horaires</h4><p>Lun–Ven : 9h–19h<br>Samedi : 9h–13h</p></div></div>
                <div class="ci"><div class="ci-ico">🔐</div><div><h4>Espace admin</h4><p><a href="admin.php" style="color:var(--accent2);">Accéder au back-office →</a></p></div></div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════════════
     FOOTER  (reprend le contenu de vue_footer.php)
══════════════════════════════════════════════════════ -->
<footer class="site-footer">
    <div class="footer-grid">
        <div class="fbrand">
            <div class="flogo"><div class="fdot"></div>Auto<em>École</em>&nbsp;Castellane</div>
            <p>Auto-école agréée Préfecture. Formations permis B, moto et code de la route depuis 2015.</p>
        </div>
        <div class="fcol">
            <h4>Formations</h4>
            <ul>
                <li><a href="#lecons">Leçons de conduite</a></li>
                <li><a href="#permis">Permis B</a></li>
                <li><a href="#moto">Permis moto</a></li>
                <li><a href="#permis">Conduite accompagnée</a></li>
            </ul>
        </div>
        <div class="fcol">
            <h4>Espace élève</h4>
            <ul>
                <li><a href="#" onclick="openModal()">S'inscrire</a></li>
                <li><a href="#hero">Se connecter</a></li>
                <li><a href="#tarifs">Nos tarifs</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
        <div class="fcol">
            <h4>Informations</h4>
            <ul>
                <li><a href="#about">Qui sommes-nous</a></li>
                <li><a href="mailto:castellane@gmail.com">castellane@gmail.com</a></li>
                <li><a href="admin.php">⚙ Administration</a></li>
            </ul>
        </div>
    </div>
    <div class="fbot">
        <p>© 2025 Auto-École Castellane — Tous droits réservés</p>
        <div>
            <a href="#">Mentions légales</a>
            <a href="#">CGU</a>
        </div>
    </div>
</footer>

<!-- ══════════════════════════════════════════════════════
     MODAL INSCRIPTION  (branché sur insertCandidat)
══════════════════════════════════════════════════════ -->
<div class="modal-ov" id="modalOv" onclick="closeOv(event)">
    <div class="modal">
        <button class="modal-x" onclick="closeModal()">✕</button>
        <h2>Créer mon compte</h2>
        <p class="ms">Rejoignez l'auto-école Castellane et commencez votre formation.</p>

        <form method="POST" action="index.php">
            <div class="m-row">
                <div class="m-fg">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" placeholder="Prénom" required
                           value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
                </div>
                <div class="m-fg">
                    <label>Nom *</label>
                    <input type="text" name="nom" placeholder="Nom" required
                           value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                </div>
            </div>
            <div class="m-fg">
                <label>Âge</label>
                <input type="number" name="age" placeholder="Votre âge" min="15" max="99"
                       value="<?= htmlspecialchars($_POST['age'] ?? '') ?>">
            </div>
            <div class="m-fg">
                <label>Email *</label>
                <input type="email" name="email" placeholder="votre@email.com" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="m-fg">
                <label>Mot de passe *</label>
                <input type="password" name="mdp" placeholder="••••••••" required>
            </div>
            <div class="m-fg">
                <label>Téléphone</label>
                <input type="tel" name="telephone" placeholder="06 00 00 00 00"
                       value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
            </div>
            <div class="m-fg">
                <label>Rôle</label>
                <select name="type_user">
                    <option value="Candidat">Candidat</option>
                </select>
            </div>
            <button type="submit" name="InscrireCandidat" class="btn-ms">
                Créer mon compte →
            </button>
        </form>

        <?php if ($messageInscription === 'success') : ?>
            <div class="m-ok">✅ Inscription réussie ! Vous pouvez maintenant vous connecter.</div>
        <?php elseif ($messageInscription === 'error') : ?>
            <div class="m-err">⚠️ Veuillez renseigner au minimum le nom, l'email et le mot de passe.</div>
        <?php endif; ?>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════
     JS
══════════════════════════════════════════════════════ -->
<script>
    /* Navbar scroll */
    window.addEventListener('scroll', () => {
        document.getElementById('navbar').classList.toggle('scrolled', scrollY > 50);
    });

    /* Modal inscription */
    function openModal() {
        document.getElementById('modalOv').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('modalOv').classList.remove('open');
        document.body.style.overflow = '';
    }
    function closeOv(e) { if (e.target === document.getElementById('modalOv')) closeModal(); }

    /* Afficher carte connexion hero sur mobile */
    function showHeroCard() {
        document.getElementById('heroCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    /* Permis tags */
    document.querySelectorAll('.ptag').forEach(t => {
        t.addEventListener('click', () => {
            document.querySelectorAll('.ptag').forEach(x => x.classList.remove('on'));
            t.classList.add('on');
        });
    });

    /* Scroll reveal */
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('vis'); });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal').forEach(el => obs.observe(el));

    /* Ouvrir modal si inscription réussie/erreur */
    <?php if ($messageInscription) : ?>
    window.addEventListener('DOMContentLoaded', () => openModal());
    <?php endif; ?>
</script>
</body>
</html>
