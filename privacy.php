<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacybeleid – Pechpunt</title>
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

  <!-- Right side: privacy policy -->
  <main class="panel">
    <div class="card">
      <h2>Privacybeleid</h2>
      <p class="subtitle">Zo gaat Pechpunt om met je gegevens.</p>

      <div class="notice">
        <strong>Tijdelijke tekst</strong>
        <p>Dit privacybeleid is een voorbeeld voor een schoolproject.</p>
      </div>

      <section class="step">
        <h3>Welke gegevens bewaren we?</h3>
        <ul>
          <li>Je naam, e-mailadres en telefoonnummer.</li>
          <li>De gegevens van je voertuig (nummerplaat, merk en model).</li>
          <li>Je oproepen: datum, probleem en locatie.</li>
        </ul>
      </section>

      <section class="step">
        <h3>Waarom bewaren we die gegevens?</h3>
        <p>We gebruiken je gegevens enkel om je pechhulp te geven, je lidmaatschap te beheren en je facturen op te maken.</p>
      </section>

      <section class="step">
        <h3>Met wie delen we je gegevens?</h3>
        <p>Alleen de dépanneur die jouw oproep afhandelt, ziet je naam, je voertuig en je locatie. We verkopen je gegevens nooit aan anderen.</p>
      </section>

      <section class="step">
        <h3>Jouw rechten</h3>
        <p>Je mag je gegevens altijd inkijken, laten aanpassen of laten verwijderen. Stuur daarvoor een mail naar <a href="mailto:privacy@pechpunt.be">privacy@pechpunt.be</a>.</p>
      </section>

      <a href="login.php" class="btn">Naar inloggen</a>
      <p class="switch"><a href="home.php">Naar Home</a></p>
    </div>
  </main>

</body>
</html>