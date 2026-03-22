<?php
$currentPage = $currentPage ?? '';
?>
<header class="site-header">
  <div class="container nav-wrap">
    <a href="index.php" class="brand">
      <span class="brand-main">SIMPARA</span>
      <span class="brand-sub">SERVICES</span>
    </a>

    <button class="menu-toggle" id="menuToggle" aria-label="Ouvrir le menu">☰</button>

    <nav class="site-nav" id="siteNav">
      <a class="<?php echo $currentPage === 'home' ? 'active' : ''; ?>" href="index.php">Accueil</a>
      <a class="<?php echo $currentPage === 'about' ? 'active' : ''; ?>" href="about.php">À propos</a>
      <a class="<?php echo $currentPage === 'services' ? 'active' : ''; ?>" href="services.php">Services</a>
      <a class="<?php echo $currentPage === 'products' ? 'active' : ''; ?>" href="products.php">Produits & réalisations</a>
      <a class="<?php echo $currentPage === 'capacities' ? 'active' : ''; ?>" href="capacities.php">Qualités & capacités</a>
      <a class="<?php echo $currentPage === 'contact' ? 'active' : ''; ?>" href="contact.php">Contact</a>
    </nav>
  </div>
</header>
