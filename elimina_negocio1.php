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
<TITLE>Elimina Negocio</TITLE>
</HEAD>
<BODY>
<?
include ('conexion.php');

$re = $_POST['negocio'];
if(empty($re))
{
echo "<br><br><br><center><b>Debe Seleccionar un Negocio</b></center>";
}
else 
{
//Creamos la sentencia SQL y la ejecutamos
$sql="DELETE FROM negocio Where ID='$re'";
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

<div align="center"><a href="elimina_negocio.php">Eliminar Otro</a></div>
</BODY>
</HTML> 

<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>