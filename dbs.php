<?php
	define('DB_NAME', 'slukasa25'); //define se nemuze prepsat v kodu jakmilke je jedou nadefinovany
	define('DB_USER', 'slukasa25');
	define('DB_PASSWORD', 'Qhs7SE2T');
	define('DB_HOST', '127.0.0.1');

	global $db;  //mezi superglobal a normalni do funkce se davaji cele objektz ne jen promene
    $db = new PDO(
            "mysql:host=" .DB_HOST. ";dbname=" .DB_NAME. ";charset=utf8mb4",DB_USER,DB_PASSWORD,            
          );

          // pripojuje nas do nasi databaze
?>