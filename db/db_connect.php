<?php

define('DB_USER', "Enter here!");
define('DB_PASSWORD', "Enter here!");
define('DB_DATABASE', "Enter here!");
define('DB_SERVER', "Enter here!");
 
$con = mysqli_connect(DB_SERVER,DB_USER,DB_PASSWORD,DB_DATABASE);

// Check connection
if(mysqli_connect_errno()) {
	echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

?>