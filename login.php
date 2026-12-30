<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login – Pechpunt</title>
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

  <!-- Right side: login form -->
  <main class="login">
    <form action="" method="post" class="card">
      <h2>Welkom terug</h2>
      <p class="subtitle">Log in om pechhulp aan te vragen</p>

      <div class="field">
        <label for="email">E-mailadres</label>
        <input type="email" id="email" name="email" placeholder="naam@voorbeeld.be" required>
      </div>

      <div class="field">
        <label for="password">Wachtwoord</label>
        <input type="password" id="password" name="password" placeholder="Voer je wachtwoord in" required>
      </div>

      <input type="submit" value="Inloggen" class="btn">

      <a href="forgot-password.php" class="forgot">Wachtwoord vergeten?</a>

      <hr>

      <p class="signup">Nog geen account? <a href="register.php">Account aanmaken</a></p>
    </form>
  </main>

</body>
</html>