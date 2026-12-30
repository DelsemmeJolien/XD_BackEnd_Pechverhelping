<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hulp nodig? – Pechpunt</title>
</head>
<body>

  <!-- Left side: branding -->
  <section class="brand">
    <header class="logo">
      <img src="images/logo.svg" alt="Pechpunt logo">
      <span>Pechpunt</span>
    </header>

    <img src="images/truck.svg" alt="Takelwagen met een auto erop" class="truck">

    <div class="headline">
      <h1>Altijd onderweg voor jou</h1>
    </div>

    <footer>
      <p>Met een gerust gevoel onderweg.</p>
    </footer>
  </section>

  <!-- Right side: help information -->
  <main class="panel">
    <div class="card">
      <h2>Hulp nodig?</h2>
      <p class="subtitle">Zo werkt Pechpunt.</p>

      <section class="step">
        <h3>Zo vraag je pechhulp aan</h3>
        <ol>
          <li>Log in met je account.</li>
          <li>Klik op "Ik sta in panne".</li>
          <li>Kies je probleem en controleer je locatie.</li>
          <li>Verstuur je oproep. Je ziet meteen wanneer de dépanneur onderweg is.</li>
        </ol>
      </section>

      <section class="step">
        <h3>Je lidmaatschap</h3>
        <p>Een lidmaatschap kost €200 per jaar (excl. btw). Je krijgt 3 gratis oproepen per jaar. Vanaf de 4e oproep betaal je €80 per oproep.</p>
      </section>

      <section class="step">
        <h3>Contact</h3>
        <p>E-mail: <a href="mailto:info@pechpunt.be">info@pechpunt.be</a></p>
        <p>Telefoon: <a href="tel:+3232000000">+32 3 200 00 00</a></p>
      </section>

      <div class="notice">
        <strong>Sta je op een gevaarlijke plek?</strong>
        <p>Bel bij een ongeval met gewonden altijd eerst 112.</p>
      </div>

      <a href="login.php" class="btn">Naar inloggen</a>
      <p class="switch"><a href="home.php">Naar Home</a></p>
    </div>
  </main>

</body>
</html>