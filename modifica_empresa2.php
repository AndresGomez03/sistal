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
<TITLE>Actualizar</TITLE>
</HEAD>
<BODY>
<?
include ('conexion.php');

$idNegocio = $_GET['idNegocio']; 

$id = $_POST['id'];
$rut = $_POST['rut'];
$nombre = $_POST['nombre'];

$giro = $_POST['giro'];
$direccion = $_POST['direccion'];
$contacto = $_POST['contacto'];

$sql="Update empresa Set  Nombre='$nombre', Rut='$rut', Giro='$giro',  Direccion='$direccion', Contacto='$contacto'  Where ID='$id'";
mysql_query($sql);

if(mysql_affected_rows())
{
    echo "<br><br><br><h1><div align='center'>Actualizado</div></h1>";
} else {
		echo "No se pudo";
		} 
?>

<BR>
<table align="center">
<td><strong><a href='modifica_empresa.php<? echo "?idNegocio=".$idNegocio; ?>'>Modificar Otro</a></strong></td>
</table>
</BODY>
</HTML> <?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>