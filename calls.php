<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mijn oproepen – Pechpunt</title>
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
      <li><a href="calls.php" class="nav-link active">Mijn oproepen</a></li>
      <li><a href="profile.php" class="nav-link">Profiel</a></li>
      <li><a href="login.php" class="nav-link">Uitloggen</a></li>
    </ul>
  </nav>

  <!-- Main content -->
  <main class="content">
    <header class="page-heading">
      <h1>Mijn oproepen</h1>
      <p class="subtitle">Bekijk je lopende en vorige pechmeldingen.</p>
    </header>

    <!-- Current call -->
    <section class="card highlight">
      <h2>Lopende oproep</h2>
      <article class="call-item">
        <strong>Lekke band</strong>
        <span>30/12/2026 · Dossier #1042</span>
        <span class="status active">Hulp is onderweg</span>
        <a href="help-on-the-way.php" class="btn">Oproep volgen</a>
      </article>
    </section>

    <!-- Previous calls -->
    <section class="card">
      <h2>Vorige oproepen</h2>
      <ul class="call-list">
        <li class="call-item">
          <strong>Batterij leeg</strong>
          <span>12/08/2026 · Dossier #0987</span>
          <span class="status">Afgesloten</span>
          <a href="call-closed.php" class="switch">Details bekijken</a>
        </li>
        <li class="call-item">
          <strong>Sleutel kwijt</strong>
          <span>03/02/2026 · Dossier #0812</span>
          <span class="status">Afgesloten</span>
          <a href="call-closed.php" class="switch">Details bekijken</a>
        </li>
      </ul>
    </section>

    <p class="note">Je hebt dit jaar 2 van je 3 gratis oproepen gebruikt.</p>

    <a href="report-breakdown.php" class="btn">Nieuwe pechmelding</a>
  </main>

</body>
</html>