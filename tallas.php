<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Tallas</title>

<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />

</head>

<body>

<?

include 'conexion.php';

include 'cambia_fecha.php';


$rutF = $_GET["rt"];




?>

 


<?

$queryf=mysql_query("select * from funcionarios where Rut = '".$rutF."' ");
while ($filasf=mysql_fetch_array($queryf))
{
//echo "<td align='center'><b>".$filasf['ID']."</b></td>";
/******** FECHA CONFIRMACION **************/
$query2=mysql_query("select * from tallaje where RutFun = '".$rutF."' ORDER BY IDProducto ");
if ($filas2=mysql_fetch_array($query2))
{
//echo "<td align='center'><b>".cambiaNormal($filas2['FechaModificacion'])."</b></td>";
}

echo "</tr></table>";
/************************/
echo "<br>";
echo '<table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">';
echo "<tr class='modo1x'><td colspan='8'><font color='#FFFFFF'><div align='center'><h3>DATOS PERSONALES</h3></div></td></tr>";
echo "<tr  class='modo1'>";
echo "<th  bgcolor='#CCCCCC'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rut&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>";
echo "<th  bgcolor='#CCCCCC'>Nombre</th>";
echo "<th  bgcolor='#CCCCCC'>Telefono</th>";
echo "<th  bgcolor='#CCCCCC'>Mail</th>";
echo "<th  bgcolor='#CCCCCC'>Red</th>";
echo "</tr>";
echo "<tr   class='modo2'>";
echo "<td>".$filasf['Rut']."</td><td>".$filasf['ApellidoP']." ".$filasf['ApellidoM'].", ".$filasf['Nombre']."</td><td>".$filasf['Telefono']."</td><td>".$filasf['Email']."</td><td>".$filasf['Cargo']."</td></tr></table>";

/**************EMPRESA Y SUCURSAL******************/

$querysuc=mysql_query("select * from sucursal where Codigo = '".$filasf['IDSucursal']."' ");
while ($filasuc=mysql_fetch_array($querysuc))
{ 

//echo $filasf['IDSucursal']."<br>";
//echo $filasuc['IDEmpresa']."<br>";

	$queryemp=mysql_query("select * from negocio where ID = '".$filasf['IDNegocio']."' ");

	while ($filaemp=mysql_fetch_array($queryemp))

	{



//echo " <table align='center' border='1' cellspacing='1' cellpadding='0'>";

?>

<table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">

<?



echo "<br>";

echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS SEGMENTO Y DIRECCI&Oacute;N</h3></div></td></tr>';

echo "<tr class='modo1'>";

echo "<th  bgcolor='#CCCCCC'>Valija Cambio</th>";

echo "<th  bgcolor='#CCCCCC'>Segmento</th>";

echo "<th  bgcolor='#CCCCCC'>Direcci&oacute;n</th>";

echo "<th  bgcolor='#CCCCCC'>Regi&oacute;n</th>";


echo "</tr>";

echo "<tr  class='modo2'>";

echo "<td>&nbsp;".$filasf['Valija']."</td><td>&nbsp;".$filaemp['Nombre']."</td><td>&nbsp;".$filasuc['Direccion'].", ".$filasuc['Comuna']."</td><td>&nbsp;".$filasuc['Region']."</td></tr></table>";

		}

}
/***************************/
echo "<br>";
echo '<table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">';
echo "<tr class='modo1x'><td colspan='8'><font color='#FFFFFF'><div align='center'><h3>OBSERVACION</h3></div></td></tr>";
echo "<tr  class='modo1'>";


echo "</tr>";
echo "<tr   class='modo2'>";
echo "<td>".$filasf['observacion']."</td></tr></table>";


/************TABLA PRODUCTOS Y TALLAS*********/
?>

<table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">

<?







//echo "<tr><td colspan='3'><hr noshade></td></tr>";

echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS PRODUCTOS</h3></div></td></tr>';
echo "<tr class='modo1'>";
echo "<th  bgcolor='#CCCCCC'>Prenda</th>";
echo "<th  bgcolor='#CCCCCC'>Cantidad</th>";
echo "<th  bgcolor='#CCCCCC'>Talla</th>";
echo "<th  bgcolor='#CCCCCC'>Largos</th>";
//echo "<th  bgcolor='#CCCCCC'>Largo</th>";
echo "<th  bgcolor='#CCCCCC'>Maternal</th>";
echo "<th  bgcolor='#CCCCCC'>Cambio Solicitado</th>";
echo "<th  bgcolor='#CCCCCC'>Observacion cambio</th>";

echo "</tr>";



$query=mysql_query("select *  from tallaje where RutFun = '".$rutF."' ORDER BY IDProducto ");
while ($filas=mysql_fetch_array($query))
{
echo "<tr  class='modo3'>";
	/**** 	prendas		**/
	$queryp=mysql_query("select Descripcion , Modelo from prenda where ID='".$filas['IDProducto']."' ORDER BY ID ASC");
	while ($filasp=mysql_fetch_array($queryp))
	{
	
	echo "<td>".$filasp['Descripcion']."</td>";
	

	}//while prenda
	
	$queryCant=mysql_query("select * from tallaje where RutFun = '".$rutF."' and IDProducto = '".$filas['IDProducto']."' ");
	
	if($filasCant=mysql_fetch_array($queryCant))
	{
		echo "<td>".$filasCant['Cantidad']."</td>";
	}else{
		echo "<td>N</td>";
	}	
	
	
	echo "<td>&nbsp;".$filas['TallaFinal']."</td>";
	echo "<td>&nbsp;".$filas['LargoManga']."</td>";
	//echo "<td>".$filas['Largo']."</td>";
	echo "<td>&nbsp;".$filas['Maternal']."</td>";
	
	$querya=mysql_query("select *  from arreglo where RutFun = '".$rutF."' and IDProducto = '".$filas['IDProducto']."'");
if ($filasa=mysql_fetch_array($querya))
{
	
	echo "<td>&nbsp;".$filasa['TallaArreglo']."</td>";
	echo "<td>&nbsp;".$filasa['Observacion']."</td>";
	}else{
		echo "<td>No</td>";
		echo "<td>No</td>";
	}	

echo "</tr>";

}//while tallaje

}//while funcionarios



?>
</table>

</body>
</html>
