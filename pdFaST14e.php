<?



header("Content-type: application/vnd.ms-excel; name='excel'");

header("Content-Disposition: filename=FunSTNova.xls");

header("Pragma: no-cache");

header("Expires: 0");



?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<META NAME="googlebot" CONTENT="noarchive,nofollow"> 

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>SISTAL</title>

</head><body>



<?

include 'conexion.php';



$sql="SELECT * FROM funcionarios where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE' and IDNegocio='14'  and EstadoT = ''  ";

$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );

$total=mysql_num_rows($res);



?>

<h1>FUNCIONARIOS ACEPTADOS SIN TALLAJE </h1>

<h2>GRUPO NOVA</h2>

<h3>Total <? echo $total ;?> Funcionarios sin talla </h3>





<table border="1">

<tr>

<th rowspan="2">Nº</th>

<th rowspan="2">Rut</th>

<th rowspan="2">Nombre</th>

<th rowspan="2">ApellidoP</th>

<th rowspan="2">ApellidoM</th>

<th rowspan="2">Telefono</th>

<th rowspan="2">Email</th>

<th rowspan="2">Empresa</th>

<th rowspan="2">Sucursal</th>

<th rowspan="2">DireccionLaboral</th>

<th rowspan="2">Comuna</th>

<th rowspan="2">Region</th>

<!-- <th colspan="7">Modelo y Talla anterior</th>-->

</tr>



<tr>

<?

while ($row=mysql_fetch_array($res))

{

$i++;

$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 

$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );

while ($row9=mysql_fetch_array($res9))

{



$sq8="SELECT * FROM empresa where ID = '".$row9['IDEmpresa']."' ";//total funcionarios 

$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );

while ($row8=mysql_fetch_array($res8))

{



echo "<td>".$i."</td><td>".$row['Rut']."</td><td>".$row['Nombre']."</td><td>".$row['ApellidoP']."</td><td>".$row['ApellidoM']."</td><td>".$row['Telefono']."</td><td>".$row['Email']."</td><td>".$row8['RFantasia']."</td><td>".$row9['Nombre']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td>";	

	



}//while empresa

}//while sucursal

echo "</tr>";



}//while funcionarios

?>



</table>

</body>

</html>

