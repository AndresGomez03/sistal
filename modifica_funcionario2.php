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
$rut = $_POST['rut'];
$nombre = $_POST['nombre'];
$giro = $_POST['giro'];
$direccion = $_POST['direccion'];
$contacto = $_POST['contacto'];

$rutFun ="";
$sql3 = mysql_query("SELECT Rut FROM funcionarios WHERE ID=".$id."";
if ($fila3 = mysql_fetch_array($sql3))
{ 
$rutFun = $fila3["Rut"]; 
}

$sql="Update tallaje Set  RutFun='".$rut."' Where RutFun=".$rutFun."";
mysql_query($sql);


$sql="Update funcionarios Set  Nombre='".$nombre."', Rut='".$rut."',   ApellidoP='".$direccion."', Email='".$contacto."'  Where ID=".$id."";
mysql_query($sql);

if(mysql_affected_rows())
{
    echo "<br><br><br><h1><div align='center'>Actualizado</div></h1>";
} else 
{
	echo "No se pudo";
} 


?>

<BR>
<table align="center">
<td><strong><a href='modifica_funcionario.php'>Modificar Otro</a></strong></td>
</table>
</BODY>
</HTML> <?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>