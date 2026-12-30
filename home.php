<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home – Pechpunt</title>
</head>
<body>

  <!-- Navigation -->
  <nav class="nav">
    <header class="logo">
      <img src="images/logo.svg" alt="Pechpunt logo">
      <span>Pechpunt</span>
    </header>

    <ul class="nav-links">
      <li><a href="home.php" class="nav-link active">Home</a></li>
      <li><a href="calls.php" class="nav-link">Mijn oproepen</a></li>
      <li><a href="profile.php" class="nav-link">Profiel</a></li>
      <li><a href="login.php" class="nav-link">Uitloggen</a></li>
    </ul>
  </nav>

  <!-- Main content -->
  <main class="content">
    <header class="page-heading">
      <h1>Hallo Sarah</h1>
      <p class="subtitle">Fijn dat je er bent. Hulp nodig? Wij staan klaar.</p>
    </header>

    <!-- Membership -->
    <section class="card">
      <h2>Lidmaatschap</h2>
      <p class="status active">Actief tot 14/09/2027</p>
      <p class="note">Je hebt dit jaar nog 3 gratis oproepen.</p>
    </section>

    <!-- Vehicle -->
    <section class="card">
      <h2>Jouw voertuig</h2>
      <p><strong>VW Golf</strong></p>
      <p>Nummerplaat: 1-ABC-123</p>
    </section>

    <!-- Breakdown call to action -->
    <section class="card highlight">
      <h2>Pech onderweg?</h2>
      <p>Meld je pech en wij sturen zo snel mogelijk een dépanneur.</p>
      <a href="report-breakdown.php" class="btn">Ik sta in panne</a>
    </section>

    <!-- Previous calls -->
    <section class="card">
      <h2>Vorige oproepen</h2>
      <ul class="call-list">
        <li class="call-item">
          <strong>Lekke band</strong>
          <span>12/08/2026</span>
          <span class="status">Afgesloten</span>
        </li>
        <li class="call-item">
          <strong>Batterij leeg</strong>
          <span>03/02/2026</span>
          <span class="status">Afgesloten</span>
        </li>
      </ul>
      <a href="calls.php" class="switch">Alle oproepen bekijken</a>
    </section>
  </main>

</body>
</html>