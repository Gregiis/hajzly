<?php
	define('DB_NAME2', 'slukasa25'); //define se nemuze prepsat v kodu jakmilke je jedou nadefinovany
	define('DB_USER2', 'slukasa25');
	define('DB_PASSWORD2', 'Qhs7SE2T');
	define('DB_HOST2', '127.0.0.1');

	global $db2;  //mezi superglobal a normalni do funkce se davaji cele objektz ne jen promene
    $db2 = new PDO(
            "mysql:host=" .DB_HOST2. ";dbname=" .DB_NAME2. ";charset=utf8mb4",DB_USER2,DB_PASSWORD2,            
        );

          // pripojuje nas do nasi databaze
?>