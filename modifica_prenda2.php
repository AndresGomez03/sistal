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

$idNegocio = $_GET['emp']; 

$id = $_POST['idP'];
$modelo = $_POST['modelo'];
$descripcion = $_POST['descripcion'];
$cantidad = $_POST['cantidad'];
$temporada = $_POST['temporada'];
$precioventa = $_POST['precioventa'];
$tipo= $_POST['tipo'];


$genero = $_POST['genero'];
$ubicacion = $_POST['ubicacion'];


$sql="Update prenda Set  Modelo='".$modelo."', Descripcion='".$descripcion."', Cantidad='".$cantidad."',  Temporada='".$temporada."', PrecioVtaCliente='".$precioventa."', Tipo='".$tipo."', Genero='".$genero."', Ubicacion='".$ubicacion."' Where ID='".$id."'";
//echo $sql."<br />";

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
<td><strong><a href='modifica_prenda.php<? echo "?emp=".$idNegocio ; ?>'>Modificar Otro</a></strong></td>
</table>
</BODY>
</HTML> <?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>