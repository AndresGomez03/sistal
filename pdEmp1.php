<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
</head><body>

<?php
include 'conexion.php';

$q=$_GET["q"];
//echo "--- ".$q."  --- ";
?>
<div align="center">
<form name="formImp" action="pdEmp2.php" method="post">
<input type="hidden" name="idEmpresa" value="<? echo $q;?>" />
<input type="submit" value="Exportar a Excel" />
</form></div><br />

<?

$sqle="SELECT * FROM empresa WHERE ID = '".$q."'";
$resulte = mysql_query($sqle);
while($rowe = mysql_fetch_array($resulte))
{

	$qry=mysql_query("SELECT * FROM prenda where IDNegocio='".$rowe['IDNegocio']."' order by ID ASC");
	$t=mysql_num_rows($qry);
	
	echo '<div align="center">';
	echo "<table border='0'>
	<tr bgcolor='#CCCCCC'>
	<th>Rut Empresa</th>
	<th>Razon Social</th>
	<th>Razon Fantasia</th>
	</tr>";
	  echo "<tr bgcolor='#EFEFEF'>";
	  echo "<td>".$rowe["Rut"]."</td>";
	  echo "<td>".$rowe["RSocial"]."</td>";
	  echo "<td>".$rowe["RFantasia"]."</td>";
	  echo "</tr>";
	echo "</table>";
	echo "</div><br />";
}//while empresa para el titulo



echo "<table align='center' width='80%' border='0' cellspacing='1' cellpadding='0'>";
echo "<tr><td colspan='15'><hr noshade></td></tr>";
echo "<th bgcolor='#CCCCCC' rowspan='2'></th>";
echo "<th bgcolor='#CCCCCC' rowspan='2'>Rut</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Nombre</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>ApellidoP</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>ApellidoM</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Region</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Comuna</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Direccion</th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'>Estado</th>";
echo "<th bgcolor='#CCCCCC'colspan='7'>Modelos y Tallas</th>";
echo"<tr>";
while ($rw=mysql_fetch_array($qry))
{
echo "<th th bgcolor='#CCCCCC'>".$rw['Modelo']."</th>";
}
echo"</tr>";

$sql="SELECT * FROM sucursal WHERE IDEmpresa = '".$q."'";
$result = mysql_query($sql);
while($row = mysql_fetch_array($result))
{

	$sqlf="SELECT * FROM funcionarios WHERE Estado !='RECHAZADO' and Estado !='PENDIENTE' and IDSucursal = '".$row['Codigo']."'";
	$resultf = mysql_query($sqlf);
	$i = 0;
	while($rowf = mysql_fetch_array($resultf))
	{ $i = $i + 1;
	?>
	<tr bgcolor="#33CCFF" onMouseOver="this.style.backgroundColor='#FF3300';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#33CCFF'"o"];" >
	
	<?	//echo "<tr>";
		if ($rowf['EstadoT']=='')
		{
		echo "<td>".$i."</td><td>".$rowf['Rut']."</td><td>".$rowf['Nombre']."</td><td> ".$rowf['ApellidoP']." </td><td>".$rowf['ApellidoM']."</td><td>".$row['Region']."</td><td>".$row['Comuna']."</td><td>".$row['Direccion']."</td><td>SIN PRODUCTOS</td>";
		}
		else 
		{
		if ($rowf['EstadoT']=='NA')
		{
		echo "<td>".$i."</td><td>".$rowf['Rut']."</td><td>".$rowf['Nombre']."</td><td> ".$rowf['ApellidoP']." </td><td>".$rowf['ApellidoM']."</td><td>".$row['Region']."</td><td>".$row['Comuna']."</td><td>".$row['Direccion']."</td><td>TALLA NO ACTUALIZADA</td>";
		}
		else 
		{
		if ($rowf['EstadoT']=='OK')
		{ 
		echo "<td>".$i."</td><td>".$rowf['Rut']."</td><td>".$rowf['Nombre']."</td><td> ".$rowf['ApellidoP']." </td><td>".$rowf['ApellidoM']."</td><td>".$row['Region']."</td><td>".$row['Comuna']."</td><td>".$row['Direccion']."</td><td>OK</td>";
				
/***************************************************************************************************/				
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
	
/***************************************************************************************/		
		}
		echo "</tr>";
	}//while funcionarios
} //while sucursal
	}//fin while funcionarios
}//fin while sucursal 
?> 

</table>
</body></html>
