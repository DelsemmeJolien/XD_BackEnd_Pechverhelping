<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mijn profiel – Pechpunt</title>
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
      <h1>Mijn profiel</h1>
      <p class="subtitle">Je gegevens, je voertuig en je lidmaatschap.</p>
    </header>

    <!-- Personal details -->
    <section class="card">
      <h2>Persoonlijke gegevens</h2>
      <dl class="details">
        <dt>Naam</dt>
        <dd>Sarah Peeters</dd>

        <dt>E-mailadres</dt>
        <dd>sarah@voorbeeld.be</dd>

        <dt>Telefoonnummer</dt>
        <dd>+32 470 12 34 56</dd>
      </dl>
    </section>

    <!-- Vehicle -->
    <section class="card">
      <h2>Voertuig</h2>
      <dl class="details">
        <dt>Nummerplaat</dt>
        <dd>1-ABC-123</dd>

        <dt>Merk</dt>
        <dd>Volkswagen</dd>

        <dt>Model</dt>
        <dd>Golf</dd>
      </dl>
    </section>

    <!-- Membership -->
    <section class="card">
      <h2>Lidmaatschap</h2>
      <p class="status active">Actief tot 14/09/2027</p>
      <p class="note">€200 per jaar (excl. btw) · 3 gratis oproepen per jaar</p>
    </section>

    <a href="edit-profile.php" class="btn">Gegevens wijzigen</a>
  </main>

</body>
</html>