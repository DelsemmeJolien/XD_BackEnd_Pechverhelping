<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wachtwoord gewijzigd – Pechpunt</title>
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
      <h2>Je wachtwoord is gewijzigd</h2>
      <p class="subtitle">Je kunt nu inloggen met je nieuwe wachtwoord.</p>

      <div class="notice">
        <strong>Gelukt!</strong>
        <p>Bewaar je wachtwoord goed en deel het met niemand.</p>
      </div>

      <a href="login.php" class="btn">Naar inloggen</a>
    </div>
  </main>

</body>
</html>