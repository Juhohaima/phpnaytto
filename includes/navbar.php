<nav class="navbar">
    <div class="navbar-logo">
        <a href="index.php">Band Night Kulttuuritalo 2026</a>
    </div>

    <!-- Hamburger -->
    <div class="navbar-toggle" id="mobile-menu">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </div>

    <div class="navbar-links desktop-links">
        <a href="index.php">Etusivu</a>
        <a href="contact.php">Yhteystiedot</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="profile.php">Profiili</a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin.php">Admin</a>
            <?php endif; ?>
            <a href="logout.php">Kirjaudu ulos</a>
        <?php else: ?>
            <a href="login.php">Kirjaudu</a>
            <a href="register.php">Rekisteröidy</a>
        <?php endif; ?>
    </div>
</nav>

<!-- valikko mobiilissa nav barin alapuolella -->
<div class="mobile-menu-links" id="mobileMenu">
    <a href="index.php">Etusivu</a>
    <a href="contact.php">Yhteystiedot</a>

    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="profile.php">Profiili</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin.php">Admin</a>
        <?php endif; ?>
        <a href="logout.php">Kirjaudu ulos</a>
    <?php else: ?>
        <a href="login.php">Kirjaudu</a>
        <a href="register.php">Rekisteröidy</a>
    <?php endif; ?>
</div>
