<?php
require __DIR__ . '/includes/data.php';
$pageTitle = 'Nos services | SIMPARA SERVICES';
$currentPage = 'services';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="section">
  <div class="container">
    <h1>Nos services</h1>
    <p class="section-intro">SIMPARA SERVICES propose des prestations multisectorielles, pensées pour répondre de manière pratique et professionnelle aux besoins des clients.</p>

    <div class="card-grid">
      <?php foreach ($services as $service): ?>
        <article class="card">
          <h2><?php echo htmlspecialchars($service['title']); ?></h2>
          <p><strong><?php echo htmlspecialchars($service['short']); ?></strong></p>
          <p><?php echo htmlspecialchars($service['details']); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
