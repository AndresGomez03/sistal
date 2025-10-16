<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==4  or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==2)
{
?>
<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=FuncionariasPendientes.xls");
header("Pragma: no-cache");
header("Expires: 0");

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 


</head>

<body>
<b>FUNCIONARIOS PENDIENTES</b>
<br />
<?
include 'conexion.php';


$emp = $_GET["emp"];

$sqql="SELECT * FROM funcionarios where  IDNegocio='".$emp."' and  Estado = 'PENDIENTE' and EstadoT = 'OK' ";
$resq=mysql_query($sqql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistrosq=mysql_num_rows($resq);
echo " Total de Resultados: ".$numeroRegistrosq;

echo "<table align='center' width='80%' border='0' cellspacing='1' cellpadding='0'>";
//echo "<th bgcolor='#CCCCCC'></th>";
echo "<th bgcolor='#CCCCCC'>Rut</th>";
echo "<th bgcolor='#CCCCCC'>Nombres</th>";
echo "<th bgcolor='#CCCCCC'>ApellidoPaterno</th>";
echo "<th bgcolor='#CCCCCC'>ApellidoMaterno</th>";
echo "<th bgcolor='#CCCCCC'>Empresa</th>";
echo "<th bgcolor='#CCCCCC'>Direccion Laboral</th>";
echo "<th bgcolor='#CCCCCC'>Fecha Ingreso</th>";
echo "<th bgcolor='#CCCCCC'>Estado</th>";
//$i=0;
while($registroq=mysql_fetch_array($resq))
{
//$i++;

//************** busca direccion de la sucursal
	$sqls = "select * from sucursal where Codigo = '".$registroq['IDSucursal']."' ";
	$rss = mysql_query($sqls);
	while($fls = mysql_fetch_array($rss))
	{	
/////////////////////////
		$sqle = "select * from empresa where ID = '".$fls['IDEmpresa']."' ";
		$rse = mysql_query($sqle);
		while($fle = mysql_fetch_array($rse))
		{ //echo $fle['RFantasia']."<br>";
///////////////////////	
?>
   <!-- tabla de resultados -->
<tr bgcolor="#33CCFF" onMouseOver="this.style.backgroundColor='#FF3300';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#33CCFF'"o"];" >
<td align="center"><? echo $registroq["Rut"]; ?></td>
<td align="center"><? echo strtoupper($registroq["Nombre"]); ?></td>
<td align="center"><? echo strtoupper($registroq["ApellidoP"]);?></td>
<td align="center"><? echo strtoupper($registroq["ApellidoM"]);?></td>
<td align="center"><? echo $fle['RFantasia']; ?></td>
<td align="center"><? echo $fls['Direccion']; ?></td>
<td align="center"><? echo $registroq["FechaTalla"]; ?></td>
<td align="center"><? echo strtoupper($registroq["Estado"]);?></td>
<!--<td align="center"><? //echo $fls2['Direccion']; ?></td>-->
<!--<td><? //echo $registro["Estado"]; ?></td>-->
</tr>
<!-- fin tabla resultados -->
<?
			}//while empresa	
	//		}//while empresa	
		}////while sucursal 
	//	}////while sucursal anterior		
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