<?php
// Déterminer la page active
$page_courante = basename($_SERVER['PHP_SELF']);
?>

<!-- ===== WRAPPER PRINCIPAL ===== -->
<div class="wrapper">

<!-- ===== MENU VERTICAL GAUCHE ===== -->
<nav class="menu-lateral">
    <div class="menu-titre">Navigation</div>
    <ul>
        <li>
            <a href="index.php" class="<?php echo ($page_courante == 'index.php') ? 'actif' : ''; ?>">
                <span class="menu-icon">🏠</span> Accueil
            </a>
        </li>
        <li>
            <a href="commande.php" class="<?php echo ($page_courante == 'commande.php') ? 'actif' : ''; ?>">
                <span class="menu-icon">📋</span> Réservation
            </a>
        </li>
        <li>
            <a href="liste.php" class="<?php echo ($page_courante == 'liste.php') ? 'actif' : ''; ?>">
                <span class="menu-icon">📊</span> Liste des commandes
            </a>
        </li>
        <li>
            <a href="contact.php" class="<?php echo ($page_courante == 'contact.php') ? 'actif' : ''; ?>">
                <span class="menu-icon">✉️</span> Contact
            </a>
        </li>
    </ul>

    <div class="menu-info">
        <p>🇧🇫 Burkina Faso</p>
        <p>Ouagadougou</p>
        <p>+226 25 XX XX XX</p>
    </div>
</nav>

<!-- ===== CONTENU PRINCIPAL ===== -->
<main class="contenu-principal">
