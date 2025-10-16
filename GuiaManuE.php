<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=Detalle Guias.xls");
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

$emp = $_GET["emp"];

$emp = preg_replace('/[^A-Za-z0-9\-]/', '', $emp);

$sql="SELECT * FROM funcionarios where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE' and EstadoT = 'OK' and IDNegocio = ".$emp." ";
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total=mysql_num_rows($res);

?>


<table border="0">

<th rowspan="1">Nº</th>
<th rowspan="1">Guia</th>
<th rowspan="1">FechaGuia</th>
<th rowspan="1">Rut</th>
<th rowspan="1">Nombre</th>
<th rowspan="1">ApellidoP</th>
<th rowspan="1">ApellidoM</th>
<th rowspan="1">Email</th>
<th rowspan="1">RutEmp</th>
<th rowspan="1">GiroEmp</th>
<th rowspan="1">Empresa</th>
<th rowspan="1">DireccionLaboral</th>
<th rowspan="1">Comuna</th>
<th rowspan="1">Region</th>
<th rowspan="1">FechaIngresoTalla</th>
<th rowspan="1">Cierre</th>
<th rowspan="1">Voucher</th>
<th rowspan="1">Transporte</th>
<th rowspan="1">CCosto</th>
<th rowspan="1">CentroCost</th>
<!-- <th colspan="7">Modelo y Talla anterior</th>-->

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

echo "<td>".$i."</td><td>".$row['Guia']."</td><td>".$row['FechaGuia']."</td><td>".$row['Rut']."</td><td>".$row['Nombre']."</td><td>".$row['ApellidoP']."</td><td>".$row['ApellidoM']."</td><td>".$row['Email']."</td><td>".$row8['Rut']."</td><td>".$row8['Giro']."</td><td>".$row8['RFantasia']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td><td>".$row['FechaTalla']."</td><td>".$row['DespachoN']."</td><td>".$row['Voucher']."</td><td>".$row['EmpTransp']."</td><td>".$row['CentroC']."</td><td>".$row['DescripcionCentro']."</td>";		

}//while empresa
}//while sucursal
echo "</tr>";

}//while funcionarios
?>

</table>
</body>
</html>