<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=Recibidos.xls");
header("Pragma: no-cache");
header("Expires: 0");

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 


</head><body>

<?
include 'conexion.php';

$emp = $_GET["emp"];

$emp = preg_replace('/[^A-Za-z0-9\-]/', '', $emp);

$sql="SELECT * FROM funcionarios where DespachoF != ''  and EstadoT = 'OK' and Guia != '0' ";
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total=mysql_num_rows($res);

?>
<h3>Total <? echo $total ;?> Funcionarios Entregados </h3>


<table border="1">
<th rowspan="1">Nº</th>
<th rowspan="1">Rut</th>
<th rowspan="1">Nombres</th>
<th rowspan="1">Telefono</th>
<th rowspan="1">Email</th>
<th rowspan="1">Segmento</th>
<th rowspan="1">Sucursal</th>
<th rowspan="1">DireccionLaboral</th>
<th rowspan="1">Corte</th>
<th rowspan="1">FechaTalla</th>
<th rowspan="1">Guia</th>
<th rowspan="1">FechaGuia</th>
<th rowspan="1">Estado</th>
<th rowspan="1">FechaRecepcion</th>
<th rowspan="1">Voucher</th>
<th rowspan="1">Factura</th>
<th rowspan="1">FechaFact</th>
<th rowspan="1">Recepcion</th>

<!-- <th colspan="7">Modelo y Talla anterior</th>-->


<?
while ($row=mysql_fetch_array($res))
{
$i++;
$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{

$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
{

if(!empty($row['Rut']))
{

$rut = split ("-", $row['Rut']); 


}
echo "<tr>";
echo "<td>".$i."</td><td>".$rut[0]."</td><td>".$row['ApellidoP']." ".$row['ApellidoM'].", ".$row['Nombre']."</td><td>".$row['Telefono']."</td><td>".$row['Email']."</td><td>".$row8['Nombre']."</td><td>".$row9['Nombre']."</td><td>".$row9['Direccion']."</td><td>".$row['DespachoN']."</td><td>".$row['FechaTalla']."</td><td>".$row['Guia']."</td><td>".$row['FechaGuia']."</td><td>".$row['Estado']."</td><td>".$row['DespachoF']."</td><td>".$row['Voucher']."</td><td>".$row['Factura']."</td><td>".$row['FechaFact']."</td><td>".$row['Recepcion']."</td>";		

}//while empresa
}//while sucursal
echo "</tr>";

}//while funcionarios
?>

</table>
</body>
</html>