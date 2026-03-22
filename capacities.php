<?php
require __DIR__ . '/includes/data.php';
$pageTitle = 'Qualités & capacités | SIMPARA SERVICES';
$currentPage = 'capacities';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="section">
  <div class="container">
    <h1>Qualités & capacités</h1>
    <p class="section-intro">Notre crédibilité repose sur une méthode de travail structurée et une culture de résultat.</p>

    <ul class="capacity-list">
      <?php foreach ($capacities as $capacity): ?>
        <li><?php echo htmlspecialchars($capacity); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
