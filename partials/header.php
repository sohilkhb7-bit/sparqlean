<?php
  $title     = $title ?? "Sparqlean Laundry | Pickup & Delivery, Dry Cleaning, Wash & Fold";
  $desc      = $desc ?? "Doorstep pickup & delivery laundry. Dry cleaning, wash & fold, and ironing with next-day options. Transparent pricing.";
  $canonical = $canonical ?? "https://www.example.com" . $_SERVER['REQUEST_URI'];
  $page      = $page ?? "home";

  // Determine header mode
  // Home → transparent, white text
  // Others → white background, dark text
  $isHome = ($page === "home");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= htmlspecialchars($title) ?></title>
<meta name="description" content="<?= htmlspecialchars($desc) ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonical) ?>" />
<meta name="theme-color" content="#4F46E5" />

<!-- OG -->
<meta property="og:title" content="<?= htmlspecialchars($title) ?>" />
<meta property="og:description" content="<?= htmlspecialchars($desc) ?>" />
<meta property="og:type" content="website" />
<meta property="og:url" content="<?= htmlspecialchars($canonical) ?>" />
<meta property="og:image" content="https://www.example.com/assets/og-sparqlean.jpg" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?= htmlspecialchars($title) ?>" />
<meta name="twitter:description" content="<?= htmlspecialchars($desc) ?>" />
<meta name="twitter:image" content="https://www.example.com/assets/og-sparqlean.jpg" />

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/styles.css?v=1.0" />

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "DryCleaningOrLaundry",
  "name": "Sparqlean Laundry",
  "url": "https://www.example.com/",
  "logo": "https://www.example.com/assets/logo.svg",
  "image": "https://www.example.com/assets/og-sparqlean.jpg",
  "telephone": "+91-00000-00000",
  "priceRange": "$$",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Your City",
    "addressRegion": "IN",
    "postalCode": "400000",
    "addressCountry": "IN"
  }
}
</script>
</head>

<body>
<a class="skip-link" href="#main">Skip to content</a>

<header 
  class="site-header <?= $isHome ? 'header--transparent' : 'header--solid' ?>"
>
  <div class="container header-inner">

    <div class="brand">
      <a href="/">
        <img src="./assets/images/logo-2.png" alt="Sparqlean logo" class="logo" loading="lazy">
      </a>
    </div>

    <nav class="nav" aria-label="Primary">
      <a href="/#services"   class="<?= $page==='home'      ? 'active' : '' ?>">Services</a>
      <a href="/pricing.php" class="<?= $page==='pricing'   ? 'active' : '' ?>">Pricing</a>
      <a href="/locations.php" class="<?= $page==='locations' ? 'active' : '' ?>">Locations</a>
      <a href="/faq.php"     class="<?= $page==='faq'       ? 'active' : '' ?>">FAQ</a>
      <a href="/contact.php" class="<?= $page==='contact'   ? 'active' : '' ?>">Contact</a>
    </nav>

    <div class="header-cta">
      <a href="/request.php" class="btn btn-primary">Request Service</a>
    </div>

    <button class="nav-toggle" aria-expanded="false" onclick="window.toggleNav()">☰</button>
  </div>
</header>

<div class="mobile-cta">
  <a href="/request.php" class="btn btn-primary btn-block">Request Service</a>
</div>

<main id="main">
