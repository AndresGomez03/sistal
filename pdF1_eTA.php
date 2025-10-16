<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=RespaldoFacturas.xls");
header("Pragma: no-cache");
header("Expires: 0");


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 

</head><body>
<?php 

include 'cambia_fecha.php';
?>
<?
$idNegocio = $_GET['emp'];
$emp = $_GET['emp']; 



$emp=0;

if($_SESSION["k_idnegocio"]!=0)
{
$emp= $_SESSION["k_idnegocio"];
}
else if ($_POST['emp']!="")
{  
  $emp = $_POST['emp'];  
  }
  else if($_GET['emp']!= "")
  {
  $emp = $_GET['emp'];  	
  }


include 'conexion.php';

$Factura= $_POST['Fact'];

//////************** consultas de tabla
$sqlf=mysql_query ("SELECT * FROM documento where IDNegocio = '$emp' and Factura = '".$Factura."' ");
if ($fe=mysql_fetch_array($sqlf))
{
$fd= $fe['FechaFactura'];
}

$sql="SELECT * FROM documento where  IDNegocio = '$emp' and Factura = '".$Factura."' order by Rut ";


$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total=mysql_num_rows($res);
//echo "Total funcionarios where Estado not like 'RECHAZADO' and IDNegocio='1': ".$total."<br>";
?>
<h3>Total <? echo $total ;?> funcionarios Facturados el <? echo cambiaNormal($fd) ;?></h3>

<table border="1">
<tr>
<th rowspan="2">Rut</th>
<th rowspan="2">Nombre</th>
<th rowspan="2">Cierre</th>
<th rowspan="2">Guia</th>
<th rowspan="2">F. Guia</th>
<th rowspan="2">Voucher</th>
<th rowspan="2">Factura</th>
<th rowspan="2">F. Factura</th>
<th rowspan="2">Sucursal</th>
<th rowspan="2">Direccion</th>
<th rowspan="2">Comuna</th>
<th rowspan="2">Recepcion</th>

</tr>
<tr>
<?

?>
</tr>
<tr>
<?
while ($row=mysql_fetch_array($res))
{

$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{

$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
{

$queryfun=mysql_query("select * from funcionarios where Rut = '".$row['Rut']."' ");
while ($rowfun=mysql_fetch_array($queryfun))
{

if(!empty($row['Rut']))
{

$rut = split ("-", $row['Rut']); 


}


echo "<td>".$rut[0]."</td><td>".$rowfun['ApellidoP']." ".$rowfun['ApellidoM']." ".$rowfun['Nombre']."</td><td>".$row['DespachoN']."</td><td>".$row['Guia']."</td><td>".cambiaNormal($row['FechaGuia'])."</td><td>".$row['Voucher']."</td><td>".$row['Factura']."</td><td>".cambiaNormal($row['FechaFactura'])."</td><td>".$row9['Nombre']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row['Recepcion']."</td>";	
	
}

}//while sucursal
echo "</tr>";
}
}//while funcionarios
?>

</table>
</body>
</html>