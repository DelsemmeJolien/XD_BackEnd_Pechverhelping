<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");

    // Laat de browser weten dat deze pagina niet bestaat
    http_response_code(404);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pagina niet gevonden – Pechpunt</title>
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

  <!-- Right side: not found message -->
  <main class="panel">
    <div class="card">
      <h2>Pagina niet gevonden</h2>
      <p class="subtitle">Oeps, deze pagina bestaat niet of is verplaatst.</p>

      <p class="note">Controleer het adres of ga terug naar een van de pagina's hieronder.</p>

      <a href="home.php" class="btn">Terug naar Home</a>
      <p class="switch"><a href="login.php">Naar inloggen</a></p>
    </div>
  </main>

</body>
</html>