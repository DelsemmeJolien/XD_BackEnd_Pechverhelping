<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nieuw wachtwoord – Pechpunt</title>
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

  <!-- Right side: new password form -->
  <main class="panel">
    <form action="" method="post" class="card">
      <h2>Nieuw wachtwoord</h2>
      <p class="subtitle">Kies een nieuw wachtwoord voor je account.</p>

      <div class="field">
        <label for="password">Nieuw wachtwoord</label>
        <input type="password" id="password" name="password" placeholder="Kies een nieuw wachtwoord" minlength="8" required>
      </div>

      <div class="field">
        <label for="password-confirm">Bevestig wachtwoord</label>
        <input type="password" id="password-confirm" name="password_confirm" placeholder="Herhaal je nieuwe wachtwoord" minlength="8" required>
      </div>

      <p class="note">Gebruik minstens 8 tekens.</p>

      <input type="submit" value="Wachtwoord opslaan" class="btn">

      <p class="switch"><a href="login.php">Terug naar inloggen</a></p>
    </form>
  </main>

</body>
</html>