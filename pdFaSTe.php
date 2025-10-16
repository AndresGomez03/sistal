<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=SinTallaje.xls");
header("Pragma: no-cache");
header("Expires: 0");

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252/>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 


</head><body>

<?
include 'conexion.php';

$emp = $_GET["emp"];
$emp = preg_replace('/[^A-Za-z0-9\-]/', '', $emp);

$sql="SELECT * FROM funcionarios where Estado NOT LIKE 'RECHAZADO' and  Estado NOT LIKE 'PENDIENTE' and EstadoT = '' and IDNegocio = '$emp' order by ApellidoP";
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total=mysql_num_rows($res);

?>
<h3>Total <? echo $total ;?> Funcionarios Sin Talla</h3>

<table border="1">
<tr>
<th rowspan="1">ID</th>
<th rowspan="1">Rut</th>
<th rowspan="1">Nombre Completo</th>
<th rowspan="1">Telefono</th>
<th rowspan="1">Email</th>
<th rowspan="1">Segmento</th>
<th rowspan="1">Sucursal</th>
<th rowspan="1">Direccion</th>
<th rowspan="1">Comuna</th>
<th rowspan="1">Region</th>


</tr>


<?

while ($row=mysql_fetch_array($res))
{

$queryneg=mysql_query("select * from negocio where ID = '".$row['IDNegocio']."' ");
while ($filaneg=mysql_fetch_array($queryneg))
{
$nomEmpresa = $filaneg['Nombre'];
}

$i++;
$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{

if(!empty($row['Rut']))
{

$rut = split ("-", $row['Rut']); 


}
echo "<tr>";
echo "<td>".$i."</td><td>".$rut[0]."</td><td>".$row['ApellidoP']." ".$row['ApellidoM']." ".$row['Nombre']."</td><td>".$row['Telefono']."</td><td>".$row['Email']."</td><td>".$nomEmpresa."</td><td>".$row9['Nombre']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td>";

}//while empresa
}//while sucursal
echo "</tr>";


?>

</table>
</body>
</html>