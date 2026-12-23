<?php /* vue_connexion.php — inclus dans admin.php quand pas de session */ ?>

<div class="login-wrapper">
    <div class="login-card">

        <!-- Logo -->
        <div class="login-logo">
            <img src="images/logor.png" alt="Logo Auto-École" height="36" width="36"
                 style="border-radius:8px; object-fit:cover;">
            Auto<span>École</span>
        </div>

        <div class="login-badge">🔐 Espace administration</div>
        <h2>Bon retour 👋</h2>
        <p class="sub">Connectez-vous pour accéder au back-office Castellane.</p>

        <form method="POST" action="admin.php">
            <div class="fg">
                <label for="email">Adresse email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="votre@email.com"
                    value="<?= isset($_POST['EMAIL']) ? htmlspecialchars($_POST['EMAIL']) : '' ?>"
                    required
                    autofocus>
            </div>

            <div class="fg">
                <label for="mdp">Mot de passe</label>
                <input
                    type="password"
                    id="mdp"
                    name="mdp"
                    placeholder="••••••••"
                    required>
            </div>

            <div style="display:flex; gap:10px; margin-top:6px;">
                <input type="reset" name="Annuler" value="Annuler" class="btn-reset">
                <button type="submit" name="Connexion" class="btn-login" style="flex:1;">
                    Se connecter →
                </button>
            </div>
        </form>

        <div class="login-back">
            <a href="index.php">← Retour au site public</a>
        </div>
    </div>
</div>

<style>
    /* ── Styles spécifiques à cette vue ───────────────────────────────
       Les variables (--accent, --gris-lt, etc.) sont définies dans admin.php
    ──────────────────────────────────────────────────────────────── */

    .login-wrapper {
        min-height: 100vh;
        display: flex; align-items: center; justify-content: center;
        background: var(--noir);
        background-image:
            radial-gradient(ellipse 70% 60% at 70% 50%, rgba(232,79,28,.13) 0%, transparent 65%),
            linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
        background-size: auto, 50px 50px, 50px 50px;
    }

    .login-card {
        background: #fff;
        border-radius: 20px;
        padding: 44px 40px;
        width: 100%; max-width: 420px;
        box-shadow: 0 32px 80px rgba(0,0,0,.35);
        animation: slideUp .35s ease;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .login-logo {
        font-family: var(--font-h); font-size: 20px; font-weight: 800;
        letter-spacing: -0.5px;
        display: flex; align-items: center; gap: 10px;
        margin-bottom: 24px; color: var(--noir);
    }
    .login-logo span { color: var(--accent); }

    .login-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(232,79,28,.1); border: 1px solid rgba(232,79,28,.25);
        color: var(--accent); padding: 5px 12px; border-radius: 100px;
        font-size: 12px; font-weight: 600; margin-bottom: 18px;
    }

    .login-card h2 {
        font-family: var(--font-h); font-size: 26px; font-weight: 800;
        letter-spacing: -0.8px; margin-bottom: 5px;
    }

    .login-card p.sub { font-size: 14px; color: #888; margin-bottom: 26px; }

    /* Champs */
    .fg { display: flex; flex-direction: column; gap: 6px; margin-bottom: 15px; }
    .fg label { font-size: 13px; font-weight: 500; color: #555; }
    .fg input[type="email"],
    .fg input[type="password"] {
        padding: 12px 16px; border-radius: 10px;
        background: var(--gris-lt, #f0ede8);
        border: 1.5px solid #e5e0d8;
        font-family: var(--font-b); font-size: 14.5px; color: var(--noir);
        outline: none;
        transition: border-color .2s, background .2s;
        width: 100%;
    }
    .fg input[type="email"]:focus,
    .fg input[type="password"]:focus {
        border-color: var(--accent); background: #fff;
    }

    /* Bouton Connexion */
    .btn-login {
        padding: 13px 20px;
        background: var(--accent); color: #fff;
        border: none; border-radius: 10px;
        font-family: var(--font-b); font-size: 15px; font-weight: 600;
        cursor: pointer;
        transition: opacity .2s, transform .2s;
    }
    .btn-login:hover { opacity: .87; transform: translateY(-1px); }

    /* Bouton Annuler */
    .btn-reset {
        padding: 13px 20px;
        background: transparent;
        border: 1.5px solid #e0dbd3; border-radius: 10px;
        font-family: var(--font-b); font-size: 14px; font-weight: 500;
        color: #777; cursor: pointer;
        transition: background .2s, border-color .2s;
    }
    .btn-reset:hover { background: var(--gris-lt, #f0ede8); border-color: #ccc; }

    /* Lien retour site */
    .login-back {
        text-align: center; margin-top: 22px;
        font-size: 13px; color: #bbb;
    }
    .login-back a {
        color: var(--accent); font-weight: 600;
        transition: opacity .2s;
    }
    .login-back a:hover { opacity: .75; }
</style>
