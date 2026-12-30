<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/../bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medewerker inloggen – Pechpunt</title>
</head>
<body>

  <!-- Left side: branding -->
  <section class="brand">
    <header class="logo">
      <img src="../images/logo.svg" alt="Pechpunt logo">
      <span>Pechpunt</span>
    </header>

    <img src="../images/truck.svg" alt="Takelwagen met een auto erop" class="truck">

    <div class="headline">
      <h1>Altijd onderweg voor onze klanten</h1>
    </div>

    <footer>
      <p>Omgeving voor medewerkers van Pechpunt.</p>
    </footer>
  </section>

  <!-- Right side: admin login form -->
  <main class="login">
    <form action="" method="post" class="card">
      <h2>Login</h2>
      <p class="subtitle">Log in als medewerker om oproepen en klanten te beheren.</p>

      <div class="field">
        <label for="email">E-mailadres</label>
        <input type="email" id="email" name="email" placeholder="naam@pechpunt.be" required>
      </div>

      <div class="field">
        <label for="password">Wachtwoord</label>
        <input type="password" id="password" name="password" placeholder="Voer je wachtwoord in" required>
      </div>

      <input type="submit" value="Inloggen" class="btn">

      <p class="note">Ben je klant? <a href="../login.php">Log hier in</a>.</p>
    </form>
  </main>

</body>
</html>