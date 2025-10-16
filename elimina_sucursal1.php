<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2)
  {
?>

<? include ('m1.php'); ?>

<HTML>
<HEAD>
<TITLE>Elimina Sucursal</TITLE>
</HEAD>
<BODY>
<?
include ('conexion.php');

$re = $_POST['sucursal'];
if(empty($re))
{
echo "<br><br><br><center><b>Debe Seleccionar una Sucursal</b></center>";
}
else 
{
//Creamos la sentencia SQL y la ejecutamos
$sql="DELETE FROM sucursal Where Codigo='$re'";
mysql_query($sql);

if(mysql_affected_rows())
	{
	echo "<br><br><br><center><h1>Eliminado</h1></center>";
	}
	else
	{
	echo "No se pudo Eliminar";
	}
	}
?>
<br><br><br>

<div align="center"><a href="elimina_sucursal.php">Eliminar Otro</a></div>
</BODY>
</HTML> 

<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>