# SIMPARA SERVICES - Application vitrine PHP

Application vitrine professionnelle (non e-commerce) pour présenter l’entreprise **SIMPARA SERVICES**, ses services, ses produits/réalisations et faciliter le contact client.

## 1) Arborescence du projet

```text
Cam/
├── index.php
├── about.php
├── services.php
├── products.php
├── capacities.php
├── contact.php
├── includes/
│   ├── data.php
│   ├── header.php
│   ├── navbar.php
│   └── footer.php
├── data/
│   └── site.json
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   └── images/
└── README.md
```

## 2) Exemple d’affichage PHP depuis JSON

Le fichier `includes/data.php` charge les données depuis `data/site.json`.

```php
$siteDataPath = __DIR__ . '/../data/site.json';
$siteDataRaw = file_get_contents($siteDataPath);
$siteData = json_decode($siteDataRaw, true);
$services = $siteData['services'] ?? [];
```

Exemple d’affichage dans `services.php` :

```php
<?php foreach ($services as $service): ?>
  <article class="card">
    <h2><?php echo htmlspecialchars($service['title']); ?></h2>
    <p><?php echo htmlspecialchars($service['details']); ?></p>
  </article>
<?php endforeach; ?>
```

## 3) Contenu textuel prêt à l’emploi

Le contenu éditorial est déjà intégré dans `data/site.json` :
- Présentation de l’entreprise
- Mission et vision
- Description des 5 services
- Qualités & capacités
- Coordonnées de contact (appel, WhatsApp, email)

## 4) Recommandations UX/UI

- Design sobre et crédible, couleurs principales **orange / bleu / blanc**.
- Navigation claire à 6 rubriques : Accueil, À propos, Services, Produits, Capacités, Contact.
- Mise en avant des preuves de sérieux : mission claire, domaines d’intervention, capacités.
- Version mobile optimisée :
  - menu responsive (bouton burger),
  - cartes lisibles,
  - boutons de contact immédiats.

## 5) Conseils d’intégration Android WebView

- Garder les liens `tel:`, `mailto:`, `https://wa.me/...` pour actions directes.
- Activer JavaScript côté WebView (`main.js` gère le menu mobile).
- Conserver un design léger (CSS/JS minimal) pour un chargement rapide.
- Éviter tout flux e-commerce (aucun panier, paiement, compte utilisateur).
- Héberger le site en HTTPS pour une meilleure compatibilité mobile.

---

## Lancement local

```bash
php -S 0.0.0.0:8080
```

Puis ouvrir `http://localhost:8080`.
