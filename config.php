<?php
return [
    //'db_host' => 'localhost',
    //'db_name' => 'pechverhelping',
    //'db_user' => 'root',
    //'db_pass' => '',

    'db_host' => getenv('MYSQLHOST') ?: 'localhost',
    'db_port' => getenv('MYSQLPORT') ?: '3306',
    'db_name' => getenv('MYSQLDATABASE') ?: 'pechverhelping',
    'db_user' => getenv('MYSQLUSER') ?: 'root',
    'db_pass' => getenv('MYSQLPASSWORD') ?: '',
];