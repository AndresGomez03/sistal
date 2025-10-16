<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>
<body>

<?


include'conexion.php';
//include'cabecerapd.php';
//include'm2.php';
$q=$_GET["q"];

?>
<table align='center' width='100' border='0' cellspacing='1' cellpadding='0'>
<td bgcolor="#CCCCCC">Corre Guia</td>
<td  bgcolor="#EFEFEF"><b><? echo $q;?></b></td>
</table>
<br />


<table align='center' width='100%' border='0' cellspacing='1' cellpadding='0'>
<tr>
<th  bgcolor='#CCCCCC'>RutFun</th>
<th bgcolor='#CCCCCC'>Nombre</th>
<th bgcolor='#CCCCCC'>ApellidoP</th>
<th bgcolor='#CCCCCC'>ApellidoM</th>
<th bgcolor='#CCCCCC'>Empresa</th>
<th bgcolor='#CCCCCC'>DireccionLaboral</th>
<th bgcolor='#CCCCCC'>Comuna</th>
<th bgcolor='#CCCCCC'>Region</th>
<th bgcolor='#CCCCCC'>cant</th>
<th bgcolor='#CCCCCC'>Firma</th>
</tr>

<?

$sqldoc=mysql_query("Select * From documento where ID = '".$q."' ");
while ($rowdoc=mysql_fetch_array($sqldoc))
{

	$sqlfun=mysql_query("Select * From funcionarios where IDDocumento = '".$rowdoc['ID']."' ");
	while ($rowfun=mysql_fetch_array($sqlfun))
	{
	//	echo $rowfun['Rut']."<br>";
		
		$sqlsucu=mysql_query("Select * From sucursal where Codigo = '".$rowfun['IDSucursal']."' ");
		while ($rowsucu=mysql_fetch_array($sqlsucu))
		{

		   $sqlemp=mysql_query("Select * From empresa where ID = '".$rowsucu['IDEmpresa']."' ");
		   while ($rowemp=mysql_fetch_array($sqlemp))
			{$i++;
			?>
	<tr bgcolor="#FFFFCC" onMouseOver="this.style.backgroundColor='#FF9900';this.style.cursor='hand';" onMouseOut="this.style.backgroundColor='#FFFFCC'"o"];" onClick="#">				
			<?
	echo "<td>".$rowfun['Rut']."</td><td>".$rowfun['Nombre']."</td><td>".$rowfun['ApellidoP']."</td><td>".$rowfun['ApellidoM']."</td><td>".$rowemp['RFantasia']."</td><td>".$rowsucu['Direccion']."</td><td>".$rowsucu['Comuna']."</td><td>".$rowsucu['Region']."</td><td>1</td><td></td></tr>";
			}//while sucursal	
		}//while sucursal	
	}//while fun

}//while doc



?>
<tr>
<td colspan="8" bgcolor="#EFEFEF" align="right">Total: </td>
<td ><b><? echo $i;?></b></td>
<td  bgcolor="#EFEFEF"></td>
</tr>
</table>
</body>
</html>
