<?php
require __DIR__ . '/includes/data.php';
$pageTitle = 'À propos | SIMPARA SERVICES';
$currentPage = 'about';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="section">
  <div class="container prose">
    <h1>À propos de SIMPARA SERVICES</h1>
    <p><?php echo htmlspecialchars($company['description'] ?? ''); ?></p>

    <h2>Notre mission</h2>
    <p><?php echo htmlspecialchars($company['mission'] ?? ''); ?></p>

    <h2>Notre vision</h2>
    <p><?php echo htmlspecialchars($company['vision'] ?? ''); ?></p>

    <h2>Pourquoi nous faire confiance</h2>
    <p>Nous mettons l’accent sur la qualité de service, la transparence et la régularité dans l’exécution. Notre objectif est d’établir une relation durable avec chaque client, fondée sur des résultats concrets.</p>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
