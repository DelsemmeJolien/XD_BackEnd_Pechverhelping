<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Oproep afgesloten – Pechpunt</title>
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
      <h1>Oproep afgesloten</h1>
      <p class="subtitle">Je oproep is afgehandeld. Goede reis verder!</p>
    </header>

    <!-- Call details -->
    <section class="card">
      <h2>Dossier #1042</h2>
      <dl class="details">
        <dt>Probleem</dt>
        <dd>Lekke band</dd>

        <dt>Datum</dt>
        <dd>30/12/2026</dd>

        <dt>Jouw voertuig</dt>
        <dd>VW Golf · 1-ABC-123</dd>

        <dt>Locatie</dt>
        <dd>Kerkstraat 12, 2000 Antwerpen</dd>

        <dt>Dépanneur</dt>
        <dd>Kevin</dd>
      </dl>
    </section>

    <!-- Call status -->
    <section class="card">
      <h2>Status van je oproep</h2>
      <ol class="timeline">
        <li class="done">Oproep ontvangen</li>
        <li class="done">Dépanneur toegewezen</li>
        <li class="done">Onderweg</li>
        <li class="done">Ter plaatse</li>
        <li class="done current" aria-current="step">Afgesloten</li>
      </ol>
    </section>

    <a href="calls.php" class="btn">Naar mijn oproepen</a>
  </main>

</body>
</html>