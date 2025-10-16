<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=SolicitudesCambios.xls");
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
$criterio = $_GET["criterio"];
$emp = preg_replace('/[^A-Za-z0-9\-]/', '', $emp);

$criterio = "where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE'  and  EstadoT = 'OK' and PVenta != ''";
$txt_criterio = "";
if ($_GET["criterio"]!="")
{

$txt_criterio = $_GET["criterio"];


$criterio = " where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE'  and  EstadoT = 'OK' and PVenta != ''  and  ( Rut like  '%".trim($txt_criterio)."%' or Nombre like '%".trim($txt_criterio)."%' or ApellidoP like '%".trim($txt_criterio)."%' or ApellidoM like '%".trim($txt_criterio)."%' or Email like '%".trim($txt_criterio)."%' or Despacho like '%".trim($txt_criterio)."%')" ;


 // $criterio = "where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE'  and EstadoT = 'OK' and IDNegocio='".$emp."' ";
}



$sql="SELECT funcionarios.*, ADDDATE(FRecepCambioP, INTERVAL 15 DAY) as FechaEntrega FROM funcionarios ".$criterio;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total=mysql_num_rows($res);

?>
<h3>Total <? echo $total ;?> Funcionarios Con Cambios Solicitados</h3>

<table border="1">
<tr>

<th rowspan="1">Rut</th>
<th rowspan="1">Nombre</th>
<th rowspan="1">Segmento</th>
<th rowspan="1">Fecha&nbsp;Cambio</th>
<th rowspan="1">Corte</th>
<th rowspan="1">Fecha Probable Envio</th>
<th rowspan="1">Fecha Despacho</th>
<th rowspan="1">Recepcion Cambio</th>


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

$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))

{


if(!empty($row['Rut']))
{

$rut = split ("-", $row['Rut']); 


}
echo "<tr>";
echo "<td align='left'>".$row['Rut']."</td><td align='left'>".$row['ApellidoP']." ".$row['ApellidoM']." ".$row['Nombre']."</td><td align='left'>".$row8['Nombre']."</td><td align='left'>&nbsp;".$row['FechaCambio']."</td><td align='left'>&nbsp;".$row['DespachoN']."</td><td align='left'>&nbsp;".$row['FechaEntrega']."</td><td align='left'>&nbsp;".$row['FEnvioCambio']."</td><td align='left'>&nbsp;".$row['DespachoFF']."</td>";		

}//while empresa
}//while sucursal
}
echo "</tr>";


?>

</table>
</body>
</html>