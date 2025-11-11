<?php $page='request'; $title='Request Service | Sparqlean Laundry'; $desc='Book pickup & delivery in 60 seconds.'; include __DIR__.'/partials/header.php'; ?>
<section class="section">
  <div class="container">
    <h1>Request Service</h1>
    <form class="card" method="post" action="/submit.php" onsubmit="validateRequestForm(event)">
      <div class="grid" style="grid-template-columns:1fr 1fr;">
        <div>
          <label>Full name*</label>
          <input type="text" name="name" required class="input">
        </div>
        <div>
          <label>Phone*</label>
          <input type="tel" name="phone" required class="input">
        </div>
        <div>
          <label>Email</label>
          <input type="email" name="email" class="input">
        </div>
        <div>
          <label>PIN code*</label>
          <input type="text" name="pin" required class="input">
        </div>
        <div style="grid-column:1/-1;">
          <label>Address*</label>
          <input type="text" name="address" required class="input">
        </div>
        <div>
          <label>Pickup date*</label>
          <input type="date" name="date" required class="input">
        </div>
        <div>
          <label>Pickup slot*</label>
          <select name="slot" required class="input">
            <option value="">Choose…</option>
            <option>9–12</option><option>12–3</option><option>3–6</option><option>6–9</option>
          </select>
        </div>
        <div style="grid-column:1/-1;">
          <label>Notes</label>
          <textarea name="notes" rows="4" class="input"></textarea>
        </div>
      </div>
      <div class="section-cta">
        <button class="btn btn-primary" type="submit">Request Service</button>
      </div>
    </form>
    <p class="small muted">By submitting, you agree to our <a href="/terms.php">Terms</a> and <a href="/privacy.php">Privacy Policy</a>.</p>
  </div>
</section>
<style>
.input{width:100%;padding:12px;border-radius:12px;border:1px solid #e5e7eb}
label{display:block;margin:8px 0 6px;font-weight:600}
</style>
<?php include __DIR__ . '/partials/footer.php'; ?>