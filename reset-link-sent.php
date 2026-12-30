<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Controleer je inbox – Pechpunt</title>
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

  <!-- Right side: confirmation message -->
  <main class="panel">
    <div class="card">
      <h2>Controleer je inbox</h2>
      <p class="subtitle">Als dit e-mailadres bij ons bekend is, hebben we je een link gestuurd om een nieuw wachtwoord te kiezen.</p>

      <div class="notice">
        <strong>De link is 1 uur geldig</strong>
        <p>Klik in de mail op de knop om je nieuwe wachtwoord in te stellen.</p>
      </div>

      <p class="note">Geen mail ontvangen? Controleer ook je spamfolder.</p>

      <a href="login.php" class="btn">Terug naar inloggen</a>

      <p class="switch">Verkeerd e-mailadres? <a href="forgot-password.php">Ander e-mailadres</a></p>
    </div>
  </main>

</body>
</html>