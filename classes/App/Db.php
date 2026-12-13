<?php
    namespace App;

    class Db {
        private static $conn;

        public static function getConnection(){
            //conn via singleton patroon
            if(self::$conn === null){

                //singleton: maak de connectie maar één keer aan
                $config = require(__DIR__ . "/../../config.php");

                self::$conn = new \PDO(
                    'mysql:host=' . $config['db_host'] .
                    ';port=' . $config['db_port'] .
                    ';dbname=' . $config['db_name'] .
                    ';charset=utf8mb4',
                    $config['db_user'], 
                    $config['db_pass']);
            } 
             return self::$conn;
        }
    }