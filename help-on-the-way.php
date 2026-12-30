<?php
    //bootstrap.php inladen
    require_once(__DIR__ . "/bootstrap.php");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hulp is onderweg – Pechpunt</title>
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
      <h1>Hulp is onderweg</h1>
      <p class="subtitle">Dossier #1042 · Lekke band</p>
    </header>

    <!-- Mechanic -->
    <section class="card">
      <h2>Jouw dépanneur</h2>
      <p><strong>Kevin</strong></p>
      <p>Takelwagen · 1-TOW-777</p>
      <p class="status">Verwachte aankomst: ongeveer 20 minuten</p>
    </section>

    <!-- Call status -->
    <section class="card">
      <h2>Status van je oproep</h2>
      <ol class="timeline">
        <li class="done">Oproep ontvangen</li>
        <li class="done">Dépanneur toegewezen</li>
        <li class="current" aria-current="step">Onderweg</li>
        <li>Ter plaatse</li>
        <li>Afgesloten</li>
      </ol>
    </section>

    <!-- Contact -->
    <section class="card">
      <h2>Contact met de dépanneur</h2>
      <p>Bel Kevin als je iets wilt doorgeven.</p>
      <a href="tel:+32470000000" class="btn">Bel de dépanneur</a>
    </section>

    <!-- Cancel call -->
    <section class="card">
      <h2>Oproep annuleren?</h2>
      <p class="note">Is je probleem al opgelost? Dan kun je de oproep annuleren.</p>
      <form action="" method="post">
        <input type="hidden" name="call_id" value="1042">
        <input type="submit" value="Oproep annuleren" class="btn btn-secondary">
      </form>
    </section>
  </main>

</body>
</html>