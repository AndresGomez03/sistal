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

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$fechainicio = $_POST['fechainicio'];

$contacto = $_POST['contacto'];
$telefono = $_POST['telefono'];
$email = $_POST['email'];
$CantBajo = $_POST['CantBajo'];

$sql="Update negocio Set  Nombre='".$nombre."', FechaInicio='".$fechainicio."', Contacto='".$contacto."', CantBajo=".$CantBajo.",  Telefono='".$telefono."', Email='".$email."'  Where ID=".$id."";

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
<td><strong><a href='modifica_negocio.php'>Modificar Otro</a></strong></td>
</table>
</BODY>
</HTML> <?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>