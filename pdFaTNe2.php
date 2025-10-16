<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=FunCT2.xls");
header("Pragma: no-cache");
header("Expires: 0");

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 

<title>SISTAL</title>
</head><body>

<?
include 'conexion.php';

$emp = $_GET["emp"];

$emp = preg_replace('/[^A-Za-z0-9\-]/', '', $emp);

$sql="SELECT * FROM funcionarios where IDNegocio = '$emp' and Estado != 'PENDIENTE' and Estado != 'RECHAZADO'  and Estado != 'ACEPTADO' and Estado != 'NO_APLICA' ORDER BY ApellidoP, ApellidoM, Nombre";
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total=mysql_num_rows($res);

?>
<table border="1">
<tr>
<th rowspan="1">Nº</th>
<th rowspan="1">Codbar</th>
<th rowspan="1">Rut</th>
<th rowspan="1">ApellidoP</th>
<th rowspan="1">ApellidoM</th>
<th rowspan="1">Nombre</th>
<th rowspan="1">Celular</th>
<th rowspan="1">Email</th>
<th rowspan="1">Genero</th>
<th rowspan="1">Red</th>
<th rowspan="1">Reasignacion</th>
<th rowspan="1">Empresa</th>
<th rowspan="1">DireccionLaboral</th>
<th rowspan="1">Comuna</th>
<th rowspan="1">Region</th>
<th rowspan="1">Cierre</th>
<th rowspan="1">Fecha Cierre</th>
<th rowspan="1">Talla</th>
<th rowspan="1">FechaTalla</th>
<th rowspan="1">Guia</th>
<th rowspan="1">FechaGuia</th>
<th rowspan="1">Estado</th>
<th rowspan="1">FechaRecepcion</th>
<th rowspan="1">Voucher</th>
<th rowspan="1">Empresa Transp</th>
<th rowspan="1">Factura</th>
<th rowspan="1">FechaFact</th>
<th rowspan="1">Recepcion</th>
<th rowspan="1">Guia Adic.</th>
<th rowspan="1">Fecha Guia Adic</th>
<th rowspan="1">Voucher Adic</th>
<th rowspan="1">Transporte adic</th>
<th rowspan="1">Recepcion Adic.</th>
<th rowspan="1">Fecha Recep Adic</th>

<!-- <th colspan="7">Modelo y Talla anterior</th>-->
</tr>

<tr>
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


echo "<td>".$row['ID']."</td><td>*".$row['ID']."*</td><td>".$row['Rut']."</td><td>".$row['ApellidoP']."</td><td>".$row['ApellidoM']."</td><td>".$row['Nombre']."</td><td>".$row['Celular']."</td><td>".$row['Email']."</td><td>".$row['Sexo']."</td><td>".$row['Cargo']."</td><td>".$row['Manga']."</td><td>".$nomEmpresa."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td><td>".$row['DespachoN']."</td><td>".$row['Despacho']."</td><td>".$row['EstadoT']."</td><td>".$row['FechaTalla']."</td><td>".$row['Guia']."</td><td>".$row['FechaGuia']."</td><td>".$row['Estado']."</td><td>".$row['FechaRecep']."</td><td>".$row['Voucher']."</td><td>".$row['EmpTransp']."</td><td>".$row['Factura']."</td><td>".$row['FechaFact']."</td><td>".$row['Recepcion']."</td><td>".$row['GuiaAD']."</td><td>".$row['FechaGuiaAD']."</td><td>".$row['VoucherAD']."</td><td>".$row['EmpTranspAD']."</td><td>".$row['RecepcionAD']."</td><td>".$row['FechaRecepAD']."</td>";		


}//while sucursal
echo "</tr>";

}//while funcionarios
?>

</table>
</body>
</html>