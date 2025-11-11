<?php
  $page = "home";
  $title = "Sparqlean Laundry | Pickup & Delivery, Dry Cleaning, Wash & Fold";
  $desc = "Doorstep pickup & delivery laundry. Dry cleaning, wash & fold, and ironing with next‑day options. Transparent pricing. Book in 60 seconds.";
  include __DIR__ . '/partials/header.php';
?>
<section class="hero">
  <div class="container grid grid-2">
    <div>
      <span class="badge">Pickup & Delivery • Dry Clean • Wash & Fold</span>
      <h1>Laundry & Dry Cleaning. <span style="color:var(--indigo);">Picked up</span>, cleaned, and delivered to your door.</h1>
      <p class="lead">Save 3+ hours a week. Transparent pricing, real-time updates, and next‑day options in select areas.</p>
      <div class="hero-cta">
        <a href="/request.php" class="btn btn-primary">Request Service</a>
        <a href="/pricing.php" class="btn btn-outline">View Pricing</a>
      </div>
      <div class="kpis">
        <span>⭐ 4.8 average rating</span>
        <span>• Eco detergents on request</span>
        <span>• Secure online payments</span>
      </div>
    </div>
    <figure class="hero-img">
      <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?q=80&w=1400&auto=format&fit=crop" alt="Courier picking up Sparqlean laundry bag" loading="lazy" decoding="async">
    </figure>
  </div>
</section>

<section id="services" class="section">
  <div class="container">
    <h2>Services</h2>
    <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
      <div class="card">
        <div class="feature"><div class="feature-icon">W</div><div><h3>Wash & Fold</h3><p class="muted">Everyday laundry, neatly folded. Next‑day options available.</p></div></div>
        <div class="section-cta"><a href="/request.php" class="btn btn-primary">Request Service</a></div>
      </div>
      <div class="card">
        <div class="feature"><div class="feature-icon">D</div><div><h3>Dry Cleaning</h3><p class="muted">Delicates & formalwear, professionally cleaned and pressed.</p></div></div>
        <div class="section-cta"><a href="/request.php" class="btn btn-primary">Request Service</a></div>
      </div>
      <div class="card">
        <div class="feature"><div class="feature-icon">I</div><div><h3>Ironing</h3><p class="muted">Sharp creases, crisp looks. Shirts, trousers, sarees, and more.</p></div></div>
        <div class="section-cta"><a href="/request.php" class="btn btn-primary">Request Service</a></div>
      </div>
      <div class="card">
        <div class="feature"><div class="feature-icon">H</div><div><h3>Household</h3><p class="muted">Bedding, curtains, blankets, and soft furnishings.</p></div></div>
        <div class="section-cta"><a href="/request.php" class="btn btn-primary">Request Service</a></div>
      </div>
    </div>
  </div>
</section>

<section id="how" class="section">
  <div class="container grid grid-2">
    <div>
      <h2>How it works</h2>
      <ol class="list-plain muted">
        <li><strong>1. Schedule:</strong> Pick a slot & place your request.</li>
        <li><strong>2. Pickup:</strong> We collect your bag from your doorstep.</li>
        <li><strong>3. Clean:</strong> Professional cleaning with quality checks.</li>
        <li><strong>4. Deliver:</strong> We drop off on time — guaranteed.</li>
      </ol>
      <div class="section-cta"><a href="/request.php" class="btn btn-primary">Request Service</a></div>
    </div>
    <div class="card">
      <h3>Why Sparqlean?</h3>
      <ul class="list-plain">
        <li>• Real-time SMS/WhatsApp updates</li>
        <li>• Clear per‑item pricing</li>
        <li>• Stain experts & eco options</li>
        <li>• On-time delivery or money-back*</li>
      </ul>
      <div class="section-cta"><a href="/request.php" class="btn btn-primary">Request Service</a></div>
    </div>
  </div>
</section>

<section id="pricing" class="section" aria-labelledby="pricing-title">
  <div class="container">
    <h2 id="pricing-title">Popular pricing</h2>
    <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
      <div class="card price-card">
        <h3>Wash & Fold</h3>
        <p class="price">₹69/kg <small>Min 4kg</small></p>
        <ul class="list-plain muted">
          <li>• Machine wash, tumble dry</li><li>• Fabric softener included</li>
        </ul>
        <div class="section-cta"><a href="/request.php" class="btn btn-primary">Request Service</a></div>
      </div>
      <div class="card price-card">
        <h3>Shirt (Iron)</h3>
        <p class="price">₹15 <small>per item</small></p>
        <ul class="list-plain muted"><li>• Crisp press</li><li>• Hanger or fold</li></ul>
        <div class="section-cta"><a href="/request.php" class="btn btn-primary">Request Service</a></div>
      </div>
      <div class="card price-card">
        <h3>Dry Clean (Suit)</h3>
        <p class="price">₹299 <small>per suit</small></p>
        <ul class="list-plain muted"><li>• Gentle solvents</li><li>• Detailed finish</li></ul>
        <div class="section-cta"><a href="/request.php" class="btn btn-primary">Request Service</a></div>
      </div>
    </div>
  </div>
</section>

<section id="locations" class="section">
  <div class="container">
    <h2>Locations</h2>
    <p class="muted">Operating in Your City and nearby areas. Enter your PIN on the request page to confirm coverage.</p>
    <div class="section-cta"><a href="/request.php" class="btn btn-primary">Request Service</a></div>
  </div>
</section>

<section id="faq" class="section">
  <div class="container">
    <h2>FAQs</h2>
    <div class="card">
      <table class="table">
        <tbody>
          <tr><th>Pickup window</th><td>9am–9pm, 7 days</td><td><a href="/request.php" class="btn btn-primary">Request Service</a></td></tr>
          <tr><th>Turnaround</th><td>Next‑day in select areas</td><td><a href="/request.php" class="btn btn-primary">Request Service</a></td></tr>
          <tr><th>Payments</th><td>UPI, cards, COD (limited)</td><td><a href="/request.php" class="btn btn-primary">Request Service</a></td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
