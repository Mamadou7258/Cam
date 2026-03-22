<?php
require __DIR__ . '/includes/data.php';
$pageTitle = 'Accueil | SIMPARA SERVICES';
$currentPage = 'home';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main>
  <section class="hero">
    <div class="container">
      <h1><?php echo htmlspecialchars($company['name'] ?? 'SIMPARA SERVICES'); ?></h1>
      <p><?php echo htmlspecialchars($company['description'] ?? 'Entreprise multiservices professionnelle.'); ?></p>
      <div class="cta-row">
        <a class="btn btn-primary" href="services.php">Découvrir nos services</a>
        <a class="btn btn-outline" href="contact.php">Nous contacter</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <h2>Nos domaines d’intervention</h2>
      <div class="card-grid">
        <?php foreach ($services as $service): ?>
          <article class="card">
            <h3><?php echo htmlspecialchars($service['title']); ?></h3>
            <p><?php echo htmlspecialchars($service['short']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
