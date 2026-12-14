<?php
	define('DB_NAME', 'hermaja25');
	define('DB_USER', 'hermaja25');
	define('DB_PASSWORD', 'J49tFk6t');          //když dam define tak už se pak hodnota nedá ničim zmenit, konstanta
	define('DB_HOST', '127.0.0.1');     

	global $db;         //globalni funkce
    $db = new PDO(
            "mysql:host=" .DB_HOST. ";dbname=" .DB_NAME. ";charset=utf8mb4",DB_USER,DB_PASSWORD,            
            );
?>