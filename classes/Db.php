<?php
    class Db {
        private static $conn;

        public static function getConnection(){
            //singleton: maak de connectie maar één keer aan
            $config = require(__DIR__ . "/../config.php");

            //conn via singleton patroon
            if(self::$conn === null){
                self::$conn = new PDO(
                    'mysql:host='. $config['db_host'] .'
                    ;port='. $config['db_port'] .'
                    ;dbname='. $config['db_name'] , 
                    $config['db_user'], 
                    $config['db_pass']);
            } 
             return self::$conn;
        }
    }