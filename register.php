<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registreren – Pechpunt</title>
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

  <!-- Right side: register form -->
  <main class="panel">
    <form action="" method="post" class="card">
      <h2>Welkom bij Pechpunt</h2>
      <p class="subtitle">Maak je profiel klaar voor je eerste rit.</p>

      <div class="notice">
        <strong>Nog geen abonnement actief</strong>
        <p>Vul eerst je gegevens in. Kies daarna je abonnement.</p>
      </div>

      <!-- Step 1: personal details -->
      <div class="step">
        <h3>1. Persoonlijke gegevens</h3>

        <div class="row">
          <div class="field">
            <label for="firstname">Voornaam</label>
            <input type="text" id="firstname" name="firstname" placeholder="Je voornaam" required>
          </div>

          <div class="field">
            <label for="lastname">Achternaam</label>
            <input type="text" id="lastname" name="lastname" placeholder="Je achternaam" required>
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label for="email">E-mailadres</label>
            <input type="email" id="email" name="email" placeholder="naam@voorbeeld.be" required>
          </div>

          <div class="field">
            <label for="phone">Telefoonnummer</label>
            <input type="tel" id="phone" name="phone" placeholder="+32 ..." required>
          </div>
        </div>

        <div class="field">
          <label for="password">Wachtwoord</label>
          <input type="password" id="password" name="password" placeholder="Kies een wachtwoord" required>
        </div>
      </div>

      <!-- Step 2: vehicle -->
      <div class="step">
        <h3>2. Jouw voertuig</h3>

        <div class="field">
          <label for="plate">Nummerplaat</label>
          <input type="text" id="plate" name="plate" placeholder="Bijv. 1-ABC-123" required>
        </div>

        <div class="row">
          <div class="field">
            <label for="car-brand">Merk</label>
            <input type="text" id="car-brand" name="car_brand" placeholder="Bijv. Volkswagen" required>
          </div>

          <div class="field">
            <label for="car-model">Model</label>
            <input type="text" id="car-model" name="car_model" placeholder="Bijv. Golf" required>
          </div>
        </div>
      </div>

      <div class="checkbox">
        <input type="checkbox" id="terms" name="terms" required>
        <label for="terms">Ik ga akkoord met de <a href="terms.php">voorwaarden</a> en het <a href="privacy.php">privacybeleid</a>.</label>
      </div>

      <input type="submit" value="Aanvraag versturen" class="btn">

      <p class="switch">Al een account? <a href="login.php">Inloggen</a></p>

      <p class="note">Je ontvangt een bevestigingsmail zodra je account actief is.</p>
    </form>
  </main>

</body>
</html>