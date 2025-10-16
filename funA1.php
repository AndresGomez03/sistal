<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==4 or $_SESSION["k_rol"]==1)
{
?>
<?
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=FuncionariasAceptadas.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 


</head>

<body>
<b>FUNCIONARIOS ACEPTADOS</b>
<br />
<?
include 'conexion.php';


$emp = $_GET["emp"];

$sql="SELECT * FROM funcionarios where  IDNegocio='".$emp."' and Estado = 'ACEPTADO' ";
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros=mysql_num_rows($res);

echo " Total de Resultados: ".$numeroRegistros;
echo "<table align='center' width='80%' border='0' cellspacing='1' cellpadding='0'>";
echo "<th bgcolor='#EFEFEF'>Empresa</th>";
echo "<th bgcolor='#EFEFEF'>Sucursal</th>";
echo "<th bgcolor='#CCCCCC'>Rut</th>";
echo "<th bgcolor='#CCCCCC'>Nombres</th>";
echo "<th bgcolor='#CCCCCC'>ApellidoPaterno</th>";
echo "<th bgcolor='#CCCCCC'>ApellidoMaterno</th>";
echo "<th bgcolor='#EFEFEF'>Estado</th>";

while($registro=mysql_fetch_array($res))
{
//************** busca direccion de la sucursal
	$sqls = "select * from sucursal where Codigo = '".$registro['IDSucursal']."' ";
	$rss = mysql_query($sqls);
	while($fls = mysql_fetch_array($rss))
	{	//echo $fls['Direccion']."<br>";
/////////////////////////
/*	$sqls2 = "select * from sucursal where Codigo = '".$registro['EstadoE']."' ";
	$rss2 = mysql_query($sqls2);
	while($fls2 = mysql_fetch_array($rss2))
	{//	echo $fls2['Direccion']."<br>";*/
/////////////////////////
		$sqle = "select * from empresa where ID = '".$fls['IDEmpresa']."' ";
		$rse = mysql_query($sqle);
		while($fle = mysql_fetch_array($rse))
		{ //echo $fle['RFantasia']."<br>";
///////////////////////	
/*		$sqle2 = "select * from empresa where ID = '".$fls['IDEmpresa']."' ";
		$rse2 = mysql_query($sqle2);
		while($fle2 = mysql_fetch_array($rse2))
		{ //echo $fle2['RFantasia']."<br>";*/
//////////////////////////////
?>
   <!-- tabla de resultados -->
<tr bgcolor="#33CCFF" onMouseOver="this.style.backgroundColor='#FF3300';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#33CCFF'"o"];" >
<td align="center"><? echo $fle['RFantasia']; ?></td>
<td align="center"><? echo $fls['Direccion']; ?></td>
<td align="center"><? echo $registro["Rut"]; ?></td>
<td align="center"><? echo $registro["Nombre"]; ?></td>
<td align="center"><? echo $registro["ApellidoP"];?></td>
<td align="center"><? echo $registro["ApellidoM"];?></td>
<td><? echo $registro["Estado"]; ?></td>
</tr>
<!-- fin tabla resultados -->
<?
			}//while empresa	
		//	}//while empresa	
	//	}////while sucursal 
		}////while sucursal anterior		
}//fin while
echo "</table>";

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