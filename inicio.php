<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==1)
  {
// include 'cabecera.php';
?>
<html>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<head>
<link href="css/tablaCab.css" rel="stylesheet" type="text/css"   />
<title>Area Usuario</title>
</head>
<body>


<?
 include 'menu1.php';
?>

 </body>
</html>

<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>
