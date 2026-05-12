<?php

$dbhost="localhost";
$dbuser="root";
$dbhpass="";
$dbname="login";

if(!$con =mysqli_connect($dbhost,$dbuser,$dbhpass,$dbname)){

die("fail to connect") ;

}




?>