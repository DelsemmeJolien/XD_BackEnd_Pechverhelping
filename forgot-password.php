<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wachtwoord vergeten – Pechpunt</title>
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

  <!-- Right side: forgot password form -->
  <main class="panel">
    <form action="" method="post" class="card">
      <h2>Wachtwoord vergeten?</h2>
      <p class="subtitle">Vul je e-mailadres in. We sturen je een link om een nieuw wachtwoord te kiezen.</p>

      <div class="field">
        <label for="email">E-mailadres</label>
        <input type="email" id="email" name="email" placeholder="naam@voorbeeld.be" required>
      </div>

      <input type="submit" value="Herstellink versturen" class="btn">

      <p class="switch"><a href="login.php">Terug naar inloggen</a></p>

      <p class="note">Geen mail ontvangen? Controleer ook je spamfolder.</p>
    </form>
  </main>

</body>
</html>