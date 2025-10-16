<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1)
{
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link href="css/tablapd.css" rel="stylesheet" type="text/css"   />

<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>

</head><body>

<?
include 'conexion.php';
include 'cambia_fecha.php';
$q=$_GET["q"]; //DespachoN
$emp=$_GET["emp"]; 


$sqld=mysql_query("select * from funcionarios where DespachoN ='".$q."' and IDNegocio='".$emp."' order by DespachoN DESC ");
echo "select * from funcionarios where DespachoN ='".$q."' and IDNegocio='".$emp."' order by DespachoN DESC "; 

$total=mysql_num_rows($sqld);
if(mysql_affected_rows())
{ 
/**********************////////
	if($fil=mysql_fetch_array($sqld))
	{
	$ndes=$fil['DespachoN']; ///numero despacho
	$fdes=$fil['Despacho']; ///fecha despacho
	}
}
//echo $total."<br>";
//echo $ndes."<br>";
$fechad = cambiaNormal($fdes);
?>

<div align="center">
<table border="1">
<tr align="center">
<td colspan="4" >Seleccionados Pre-Despacho</td>
</tr>
<tr>
<td><b>Total Enviados</b></td>
<td><b>Orden</b></td>
<td><b>Fecha</b></td>
</tr>
<tr>
<td><? echo $total;?></td>
<td><? echo $ndes;?></td>
<td><? echo $fechad;?></td>
</tr>
</table>

<form action="pdCD1_1.php" method="post">
<input type="hidden" name="q" value="<? echo $ndes ;?>" />
<input type="submit" value="Continuar" />
</form>
</div>

</body>
</html>

<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>