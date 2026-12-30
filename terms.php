<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Voorwaarden – Pechpunt</title>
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

  <!-- Right side: terms and conditions -->
  <main class="panel">
    <div class="card">
      <h2>Voorwaarden</h2>
      <p class="subtitle">Wat je kunt verwachten als lid van Pechpunt.</p>

      <div class="notice">
        <strong>Tijdelijke tekst</strong>
        <p>Deze voorwaarden zijn een voorbeeld voor een schoolproject.</p>
      </div>

      <section class="step">
        <h3>Lidmaatschap</h3>
        <ul>
          <li>Een lidmaatschap kost €200 per jaar (excl. btw).</li>
          <li>Je lidmaatschap loopt 1 jaar vanaf de dag dat je account actief is.</li>
          <li>Je account wordt pas actief nadat Pechpunt je aanvraag heeft goedgekeurd.</li>
        </ul>
      </section>

      <section class="step">
        <h3>Oproepen</h3>
        <ul>
          <li>Je krijgt 3 gratis oproepen per lidmaatschapsjaar.</li>
          <li>Vanaf de 4e oproep betaal je €80 per oproep.</li>
          <li>Je kunt alleen pechhulp aanvragen voor het voertuig dat in je profiel staat.</li>
        </ul>
      </section>

      <section class="step">
        <h3>Annuleren</h3>
        <p>Je kunt een oproep annuleren zolang de dépanneur nog niet ter plaatse is. Een geannuleerde oproep telt niet mee voor je 3 gratis oproepen.</p>
      </section>

      <section class="step">
        <h3>Je gegevens</h3>
        <p>Hoe we met je gegevens omgaan, lees je in ons <a href="privacy.php">privacybeleid</a>.</p>
      </section>

      <a href="login.php" class="btn">Naar inloggen</a>
      <p class="switch"><a href="home.php">Naar Home</a></p>
    </div>
  </main>

</body>
</html>