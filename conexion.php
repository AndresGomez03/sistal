<?php
$Ser="localhost";
$Usu="sistalcl_root";
$Pas="Gyv760766615";
//$BD="servici7_sistal";
$BD="sistalcl_demo";
//$BD="servici7_bancochile";
$Con=mysql_connect($Ser,$Usu,$Pas) or die("No se pudo Conectar a la Base Datos");
mysql_select_db($BD,$Con);
?>