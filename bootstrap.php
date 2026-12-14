<?php
    //Als eerste inladen op elke pagina

    //Autoloading van classes
    spl_autoload_register(function ($class) {
        include_once(__DIR__ . '/classes/' . str_replace('\\', '/', $class) . '.php');
    });

    //Tijdzone instellen
    date_default_timezone_set('Europe/Brussels');

    //Sessie starten
    //  session_start();