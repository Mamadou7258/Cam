<?php
require __DIR__ . '/includes/data.php';
$pageTitle = 'Contact | SIMPARA SERVICES';
$currentPage = 'contact';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';

$phone = $company['phone'] ?? '';
$phoneDisplay = $company['phone_display'] ?? $phone;
$whatsapp = $company['whatsapp'] ?? $phone;
$email = $company['email'] ?? '';
?>
<main class="section">
  <div class="container">
    <h1>Contact</h1>
    <p class="section-intro">Nous sommes disponibles pour répondre à vos demandes d’informations, besoins de service et propositions de collaboration.</p>

    <div class="card-grid">
      <article class="card">
        <h2>Téléphone</h2>
        <p><?php echo htmlspecialchars($phoneDisplay); ?></p>
        <a class="btn btn-primary" href="tel:<?php echo htmlspecialchars($phone); ?>">Appeler maintenant</a>
      </article>

      <article class="card">
        <h2>WhatsApp</h2>
        <p>Contact direct pour une réponse rapide.</p>
        <a class="btn btn-primary" href="https://wa.me/<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $whatsapp)); ?>" target="_blank" rel="noopener">Écrire sur WhatsApp</a>
      </article>

      <article class="card">
        <h2>Email</h2>
        <p><?php echo htmlspecialchars($email); ?></p>
        <a class="btn btn-primary" href="mailto:<?php echo htmlspecialchars($email); ?>">Envoyer un email</a>
      </article>
    </div>

    <div class="contact-note">
      <p><strong>Adresse :</strong> <?php echo htmlspecialchars($company['address'] ?? ''); ?></p>
      <p>Pour une meilleure expérience mobile et WebView Android, les actions Appel, WhatsApp et Email sont accessibles en un clic.</p>
    </div>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
