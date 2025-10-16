<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=FuncionariosTallados.xls");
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
$despacho = $_GET["despacho"];
$criterio = $_GET["criterio"];
$emp = preg_replace('/[^A-Za-z0-9\-]/', '', $emp);

if(empty($emp))
{
$criterio = "where Estado = 'PENDIENTE'  and  EstadoT = 'OK' ";
}
else
{
$criterio = "where Estado = 'PENDIENTE'  and  EstadoT = 'OK' ";
}



$txt_criterio = "";
if ($_GET["criterio"]!="")
{

$txt_criterio = $_GET["criterio"];

if(empty($emp))
{
$criterio = " where  Estado = 'PENDIENTE'  and ( Rut like  '%".trim($txt_criterio)."%' or Nombre like '%".trim($txt_criterio)."%' or ApellidoP like '%".trim($txt_criterio)."%' or ApellidoM like '%".trim($txt_criterio)."%' or Email like '%".trim($txt_criterio)."%' or Despacho like '%".trim($txt_criterio)."%')" ;
}
else
{
$criterio = " where  Estado = 'PENDIENTE'  and ( Rut like  '%".trim($txt_criterio)."%' or Nombre like '%".trim($txt_criterio)."%' or ApellidoP like '%".trim($txt_criterio)."%' or ApellidoM like '%".trim($txt_criterio)."%' or Email like '%".trim($txt_criterio)."%' or Despacho like '%".trim($txt_criterio)."%')" ;
}





 // $criterio = "where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE'  and EstadoT = 'OK' and IDNegocio='".$emp."' ";
}



$sql="SELECT funcionarios.*, ADDDATE(Despacho, INTERVAL 30 DAY) as FechaEntrega FROM funcionarios ".$criterio;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total=mysql_num_rows($res);

?>
<h3>Total <? echo $total ;?> Funcionarios Con Talla</h3>

<table border="1">
<tr>
<th rowspan="1">Nº</th>
<th rowspan="1">Rut</th>
<th rowspan="1">Nombre Completo</th>
<th rowspan="1">Telefono</th>
<th rowspan="1">Email</th>
<th rowspan="1">Segmento</th>
<th rowspan="1">F_Tallaje</th>
<th rowspan="1">F_Probable</th>
<th rowspan="1">Corte</th>
<th rowspan="1">F_Corte</th>

<!-- <th colspan="7">Modelo y Talla anterior</th>-->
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
echo "<td>".$i."</td><td>".$rut[0]."</td><td>".$row['ApellidoP']." ".$row['ApellidoM'].", ".$row['Nombre']."</td><td>".$row['Telefono']."</td><td>".$row['Email']."</td><td>".$nomEmpresa."</td><td>".$row['FechaTalla']."</td><td>".$row['FechaEntrega']."</td><td>".$row9['DespachoN']."</td><td>".$row9['Despacho']."</td>";		

}//while empresa
}//while sucursal
echo "</tr>";


?>

</table>
</body>
</html>