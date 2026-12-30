<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gegevens wijzigen – Pechpunt</title>
</head>
<body>

  <!-- Navigation -->
  <nav class="nav">
    <header class="logo">
      <img src="images/logo.svg" alt="Pechpunt logo">
      <span>Pechpunt</span>
    </header>

    <ul class="nav-links">
      <li><a href="home.php" class="nav-link">Home</a></li>
      <li><a href="calls.php" class="nav-link">Mijn oproepen</a></li>
      <li><a href="profile.php" class="nav-link active">Profiel</a></li>
      <li><a href="login.php" class="nav-link">Uitloggen</a></li>
    </ul>
  </nav>

  <!-- Main content -->
  <main class="content">
    <header class="page-heading">
      <h1>Gegevens wijzigen</h1>
      <p class="subtitle">Pas je persoonlijke gegevens of je voertuig aan.</p>
    </header>

    <form action="" method="post" class="card">

      <!-- Personal details -->
      <div class="step">
        <h2>Persoonlijke gegevens</h2>

        <div class="row">
          <div class="field">
            <label for="firstname">Voornaam</label>
            <input type="text" id="firstname" name="firstname" value="Sarah" required>
          </div>

          <div class="field">
            <label for="lastname">Achternaam</label>
            <input type="text" id="lastname" name="lastname" value="Peeters" required>
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label for="email">E-mailadres</label>
            <input type="email" id="email" name="email" value="sarah@voorbeeld.be" required>
          </div>

          <div class="field">
            <label for="phone">Telefoonnummer</label>
            <input type="tel" id="phone" name="phone" value="+32 470 12 34 56" required>
          </div>
        </div>
      </div>

      <!-- Vehicle -->
      <div class="step">
        <h2>Jouw voertuig</h2>

        <div class="field">
          <label for="plate">Nummerplaat</label>
          <input type="text" id="plate" name="plate" value="1-ABC-123" required>
        </div>

        <div class="row">
          <div class="field">
            <label for="car-brand">Merk</label>
            <input type="text" id="car-brand" name="car_brand" value="Volkswagen" required>
          </div>

          <div class="field">
            <label for="car-model">Model</label>
            <input type="text" id="car-model" name="car_model" value="Golf" required>
          </div>
        </div>
      </div>

      <input type="submit" value="Wijzigingen opslaan" class="btn">

      <p class="switch"><a href="profile.php">Annuleren</a></p>
    </form>
  </main>

</body>
</html>