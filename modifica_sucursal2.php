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

$id = $_POST['codigo'];
$direccion = $_POST['direccion'];
$comuna = $_POST['comuna'];
$region = $_POST['region'];
$encargado= $_POST['encargado'];
$email = $_POST['email'];
$idnegocio = $_POST['idneg'];
$idempresa= $_POST['idempresa'];

$sql="Update sucursal Set  Direccion='$direccion', Comuna='$comuna', Region='$region',  Encargado='$encargado', Email='$email'  Where Codigo=".$id."";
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
<td><strong><a href='modifica_sucursal.php<? echo "?emp=".$idnegocio."&idempresa=".$idempresa."";?>'>Modificar Otro</a></strong></td>
</table>
</BODY>
</HTML> <?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>