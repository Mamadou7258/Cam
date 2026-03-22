<?php
require __DIR__ . '/includes/data.php';
$pageTitle = 'Produits & réalisations | SIMPARA SERVICES';
$currentPage = 'products';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="section">
  <div class="container">
    <h1>Produits & réalisations</h1>
    <p class="section-intro">Cette section présente des exemples de produits fournis et de réalisations effectuées. Aucune vente en ligne n’est proposée sur ce site.</p>

    <div class="card-grid">
      <?php foreach ($products as $item): ?>
        <article class="card">
          <p class="badge"><?php echo htmlspecialchars($item['category']); ?></p>
          <h2><?php echo htmlspecialchars($item['name']); ?></h2>
          <p><?php echo htmlspecialchars($item['description']); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
