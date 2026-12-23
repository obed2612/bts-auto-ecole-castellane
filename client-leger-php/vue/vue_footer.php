<?php
// Footer chargé via fetch depuis admin.php : démarrer la session
// si elle ne l'est pas déjà, pour connaître le rôle.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<div id="footer">
    <p id="contact">Contact : castellane@gmail.com</p> <!-- Contact en haut -->
    <ul>
        <li> <a href="index.php"> 🏠 Site Officiel </a> </li>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
        <li> <a href="admin.php?page=2"> 👥 Candidats </a> </li>
        <li> <a href="admin.php?page=3"> 👨‍🏫 Moniteurs </a> </li>
        <li> <a href="admin.php?page=4"> 🔑 Responsables </a> </li>
        <li> <a href="admin.php?page=5"> 🚗 Véhicules </a> </li>
        <li> <a href="admin.php?page=6"> 📚 Leçons </a> </li>
        <li> <a href="admin.php?page=7"> 📅 Planning </a> </li>
        <li> <a href="admin.php?page=8"> 📝 Examens </a> </li>
        <?php endif; ?>
    </ul>
    <p id="copyright">Tous droits réservés à l'Auto Ecole Castellane - 2025.</p>
</div>
