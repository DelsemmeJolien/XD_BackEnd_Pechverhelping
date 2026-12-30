<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pech melden – Pechpunt</title>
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
      <li><a href="profile.php" class="nav-link">Profiel</a></li>
      <li><a href="login.php" class="nav-link">Uitloggen</a></li>
    </ul>
  </nav>

  <!-- Main content -->
  <main class="content">
    <header class="page-heading">
      <h1>Pech melden</h1>
      <p class="subtitle">Vertel ons wat er aan de hand is. We sturen zo snel mogelijk hulp.</p>
    </header>

    <form action="" method="post" class="card">

      <!-- Step 1: problem -->
      <fieldset class="step">
        <legend>1. Wat is er aan de hand?</legend>

        <div class="radio">
          <input type="radio" id="problem-tire" name="problem" value="tire" required>
          <label for="problem-tire">Lekke band</label>
        </div>

        <div class="radio">
          <input type="radio" id="problem-battery" name="problem" value="battery">
          <label for="problem-battery">Batterij leeg</label>
        </div>

        <div class="radio">
          <input type="radio" id="problem-accident" name="problem" value="accident">
          <label for="problem-accident">Ongeval</label>
        </div>

        <div class="radio">
          <input type="radio" id="problem-key" name="problem" value="key">
          <label for="problem-key">Sleutel kwijt of opgesloten</label>
        </div>

        <div class="radio">
          <input type="radio" id="problem-other" name="problem" value="other">
          <label for="problem-other">Andere</label>
        </div>
      </fieldset>

      <!-- Step 2: location -->
      <fieldset class="step">
        <legend>2. Jouw locatie</legend>
        <p class="note">Controleer waar je voertuig staat.</p>

        <div class="field">
          <label for="location">Locatie</label>
          <input type="text" id="location" name="location" placeholder="Straat, huisnummer en gemeente" required>
        </div>
      </fieldset>

      <!-- Step 3: extra info -->
      <fieldset class="step">
        <legend>3. Extra info (optioneel)</legend>

        <div class="field">
          <label for="description">Beschrijving</label>
          <textarea id="description" name="description" rows="4" placeholder="Bijv. auto staat op de pechstrook"></textarea>
        </div>
      </fieldset>

      <div class="notice">
        <strong>Dit is je 1e oproep van 3 gratis oproepen dit jaar.</strong>
        <p>Vanaf de 4e oproep betaal je €80 per oproep.</p>
      </div>

      <input type="submit" value="Oproep versturen" class="btn">

      <p class="switch"><a href="home.php">Annuleren</a></p>
    </form>
  </main>

</body>
</html>