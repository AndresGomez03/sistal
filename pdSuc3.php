<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=PDporSucursal.xls");
header("Pragma: no-cache");
header("Expires: 0");

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>

<?php
include 'conexion.php';

$idSuc= $_POST['idSucursal'];
//echo "idSuc:".$idSuc."<br>";
$idEmp= $_POST['idEmpresa'];
//echo "idEmp:".$idEmp."<br>";

$sqle="SELECT * FROM empresa WHERE ID='".$idEmp."' ";
$rese = mysql_query($sqle);
while ($rowe= mysql_fetch_array($rese))
{
echo "<h3>Empresa:  ".$rowe['RFantasia']."</h3>";
$qry=mysql_query("SELECT * FROM prenda where IDNegocio='".$rowe['IDNegocio']."' order by ID ASC");
$t=mysql_num_rows($qry);

}

$sqs="SELECT * FROM sucursal WHERE Codigo='".$idSuc."' ";
$rss = mysql_query($sqs);
while ($rws= mysql_fetch_array($rss))
{
echo "<h3>Direccion Sucursal:  ".$rws['Direccion']."</h3>";
}

	$sqlf="SELECT * FROM funcionarios WHERE Estado !='RECHAZADO' and Estado !='PENDIENTE' and IDSucursal = '".$idSuc."'";
	$resultf = mysql_query($sqlf);
$numeroRegistros=mysql_num_rows($resultf);
//	echo $tf;

if ($numeroRegistros<='0')
{
echo "No HAy Funcionarios, o estan PENDIENTES";
}
else{
	
$sql="SELECT * FROM funcionarios WHERE Estado !='RECHAZADO' and Estado !='PENDIENTE' and IDSucursal = '".$idSuc."' ORDER BY IDSucursal DESC LIMIT ".$limitInf.",".$tamPag;
$res=mysql_query($sql);	

if(isset($txt_criterio))
{
}
echo "<div align='center'>";

echo "<table align='center' width='80%' border='0' cellspacing='1' cellpadding='0'>";
echo "<tr><td colspan='12'><hr noshade></td></tr>";
echo "<th bgcolor='#CCCCCC' rowspan='2'>Rut</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Nombre</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>ApellidoP</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>ApellidoM</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Estado</th>";
//echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=DireccionLaboral&criterio=".$txt_criterio."'>DireccionLaboral</a></th>";
//echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Comuna&criterio=".$txt_criterio."'>Comuna</a></th>";
//echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?pagina = ".$pagina."&orden=Region&criterio=".$txt_criterio."'>Region</a></th>";
echo "<th bgcolor='#CCCCCC'colspan='7'>Modelos y Tallas</th>";
echo"<tr>";
while ($rw=mysql_fetch_array($qry))
{
echo "<th th bgcolor='#CCCCCC'>".$rw['Modelo']."</th>";
}
echo"</tr>";

/*************************/

	while($rowf = mysql_fetch_array($resultf))
	{
	if ($rowf['EstadoT']=='')
	{
?>
 <tr   >
<?
	echo "<td>".$rowf['Rut']."</td><td>".$rowf['Nombre']." </td><td>".$rowf['ApellidoP']."</td><td> ".$rowf['ApellidoM']."</td><td>SIN PRODUCTOS</td></tr>";
	}
	else 
	{
		if ($rowf['EstadoT']=='NA')
		{
?>
 <tr   >
<?		
	echo "<td>".$rowf['Rut']."</td><td>".$rowf['Nombre']."</td><td> ".$rowf['ApellidoP']." </td><td>".$rowf['ApellidoM']."</td><td>TALLA NO ACTUALIZADA</td></tr>";
		}
		else 
		{
			if ($rowf['EstadoT']=='OK')
			{
?>
 <tr  >
<?
	echo "<td>".$rowf['Rut']."</td><td>".$rowf['Nombre']."</td><td> ".$rowf['ApellidoP']."</td><td> ".$rowf['ApellidoM']."</td><td>OK</td>";
	
	
		$sq="SELECT * FROM tallaje where RutFun='".$rowf['Rut']."' and TallaFinal IS NOT NULL order by IDProducto ASC ";
	$rs=mysql_query($sq) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
	set_time_limit(150); 
	$tot=mysql_num_rows($rs);
	//echo "Total tallaje : ".$tot."<br>"
	while ($row2=mysql_fetch_array($rs))
	{

	$sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'  ";
	$rs7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
	while ($row7=mysql_fetch_array($rs7))
	{
//	echo "Producto-".$row2['IDProducto']."-Talla-".$row2['TallaFinal']."---";
		if (empty($row2['TallaFinal']))
		{
		echo "<td>N/C- TallaAnterior:".$row2['Talla']."</td>";
		}
		else{
		echo "<td>".$row2['TallaFinal']."</td>";
			}
	}	//while prenda
	}	//while tallaje
	
echo "</tr>";			
			}
		}
	}
}//else si hay 
}//fin while funcionarios

?> 
</table>

 
</body></html>