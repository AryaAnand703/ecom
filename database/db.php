<?php
define("host","localhost");
define("user","root");
define("password","Root@123");
define("database","ecom");
$connect= mysqli_connect(host, user, password, database)or die("Connection failed: ");

?>