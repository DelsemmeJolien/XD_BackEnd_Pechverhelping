<!-- Elk teamlid maakt voor zichzelf een config.php bestand aan in de root van het project. 
In dit bestand staan de database gegevens. Het config.php bestand wordt niet gecommit 
naar GitHub, maar er is een config.example.php bestand aanwezig met voorbeeld gegevens. 
Elk teamlid moet dit bestand kopiëren naar config.php en de juiste gegevens invullen. -->

<?php
return [
    'db_host' => 'localhost',
    'db_name' => 'pechverhelping',
    'db_user' => 'root',
    'db_pass' => 'password',
];