<?php $page='pricing'; $title='Pricing | Sparqlean Laundry'; $desc='Transparent per‑item and per‑kg pricing.'; include __DIR__.'/partials/header.php'; ?>
<section class="section">
  <div class="container">
    <h1>Pricing</h1>
    <p class="muted">Transparent rates. No surprises.</p>
    <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
      <div class="card price-card"><h3>Wash & Fold</h3><p class="price">₹69/kg <small>Min 4kg</small></p><a href="/request.php" class="btn btn-primary">Request Service</a></div>
      <div class="card price-card"><h3>Iron (Shirt)</h3><p class="price">₹15 <small>per item</small></p><a href="/request.php" class="btn btn-primary">Request Service</a></div>
      <div class="card price-card"><h3>Dry Clean (Suit)</h3><p class="price">₹299 <small>per suit</small></p><a href="/request.php" class="btn btn-primary">Request Service</a></div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>