<?

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=TotalNomina.xls");

include 'conexion.php';

$emp = $_GET["emp"];
$criterio = $_GET["criterio"];

$emp = preg_replace('/[^A-Za-z0-9\-]/', '', $emp);


$txt_criterio = "where Estado != 'NO_APLICA' ";
if ($_GET["criterio"]!="")
{

$txt_criterio = $_GET["criterio"];


$criterio = " where Estado != 'NO_APLICA' and ( Rut like  '%".trim($txt_criterio)."%' or Nombre like '%".trim($txt_criterio)."%' or ApellidoP like '%".trim($txt_criterio)."%' or ApellidoM like '%".trim($txt_criterio)."%' or Email like '%".trim($txt_criterio)."%' or Despacho like '%".trim($txt_criterio)."%')" ;


 // $criterio = "where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE'  and EstadoT = 'OK' and IDNegocio='".$emp."' ";
}

$sql="SELECT funcionarios.*, ADDDATE(Despacho, INTERVAL 30 DAY) as FechaEntrega FROM funcionarios where Estado !='NO_APLICA' ";


//$sql="SELECT * FROM funcionarios where IDNegocio = ".$emp." ";
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total=mysql_num_rows($res);

?>

<table border="1">
<th rowspan="1">ID</th>
<th rowspan="1">Rut</th>
<th rowspan="1">Nombre Completo</th>
<th rowspan="1">Email</th>
<th rowspan="1">Segmento</th>
<th rowspan="1">Proveedor</th>
<th rowspan="1">Sucursal</th>
<th rowspan="1">Direccion</th>
<th rowspan="1">Comuna</th>
<th rowspan="1">Region</th>
<th rowspan="1">Estado</th>
<th rowspan="1">F_Ingreso</th>
<th rowspan="1">F_Talla</th>
<th rowspan="1">Corte</th>
<th rowspan="1">F_Confeccion</th>
<th rowspan="1">F_Probable Entrega</th>
<th rowspan="1">Guia</th>
<th rowspan="1">F_Despacho</th>
<th rowspan="1">F_Recibido</th>
<th rowspan="1">F_Entregado</th>
<th rowspan="1">Responsabe Entrega</th>
<th rowspan="1">Factura</th>
<th rowspan="1">F_Factura</th>
<th rowspan="1">Observación</th>
<th rowspan="1">Cambio</th>
<th rowspan="1">F_CamSolicitado</th>
<th rowspan="1">F_CamProveedor</th>
<th rowspan="1">F_CamProceso</th>
<th rowspan="1">GuiaCambio</th>
<th rowspan="1">F_CamDespacho</th>
<th rowspan="1">F_CamRecibido</th>
<th rowspan="1">F_CamEntregado</th>
<th rowspan="1">Responsabe Entrega Cambio</th>
<tr>

<?
while ($row=mysql_fetch_array($res))
{

$queryneg=mysql_query("select * from negocio where ID = '".$row['IDNegocio']."' ");
while ($filaneg=mysql_fetch_array($queryneg))
{
$nomEmpresa = $filaneg['Nombre'];
$nomProv = $filaneg['Email'];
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

$FechaGuia = $row['FechaGuia'];
			if($FechaGuia != '0000-00-00')
			{				
				$FechaGuia =  date("d-m-Y", strtotime($row['FechaGuia']));
			}else
			{
				$FechaGuia = "";
			}

$FechaTalla = $row['FechaTalla'];
			if($FechaTalla != '0000-00-00')
			{				
				$FechaTalla =  date("d-m-Y", strtotime($row['FechaTalla']));
			}else
			{
				$FechaTalla = "";
			}
			
$FechaRecep = $row['FechaRecep'];
			if($FechaRecep != '0000-00-00')
			{				
				$FechaRecep =  date("d-m-Y", strtotime($row['FechaRecep']));
			}else
			{
				$FechaRecep = "";
			}
			
$FechaFact = $row['FechaFact'];
			if($FechaFact != '0000-00-00')
			{				
				$FechaFact =  date("d-m-Y", strtotime($row['FechaFact']));
			}else
			{
				$FechaFact = "";
			}
			
$FechaCambio = $row['FechaCambio'];
			if($FechaCambio != '0000-00-00')
			{				
				$FechaCambio =  date("d-m-Y", strtotime($row['FechaCambio']));
			}else
			{
				$FechaCambio = "";
			}
			
$FRecepCambioP = $row['FRecepCambioP'];
			if($FRecepCambioP != '0000-00-00')
			{				
				$FRecepCambioP =  date("d-m-Y", strtotime($row['FRecepCambioP']));
			}else
			{
				$FRecepCambioP = "";
			}
			
$FEnvioCambio = $row['FEnvioCambio'];
			if($FEnvioCambio != '0000-00-00')
			{				
				$FEnvioCambio =  date("d-m-Y", strtotime($row['FEnvioCambio']));
			}else
			{
				$FEnvioCambio = "";
			}

$FechaRecepC = $row['FechaRecepC'];
			if($FechaRecepC != '0000-00-00')
			{				
				$FechaRecepC =  date("d-m-Y", strtotime($row['FechaRecepC']));
			}else
			{
				$FechaRecepC = "";
			}
			
			

//DV: <td>".$rut[1]."</td>
echo "
<td>".$i."</td>
<td>".$rut[0]."</td>
<td>".$row['ApellidoP']." ".$row['ApellidoM'].", ".$row['Nombre']."</td>
<td>".$row['Email']."</td>
<td>".$nomEmpresa."</td>
<td>".$nomProv."</td>
<td>".$row9['Nombre']."</td>
<td>".$row9['Direccion']."</td>
<td>".$row9['Comuna']."</td>
<td>".$row9['Region']."</td>
<td>".$row['Estado']."</td>
<td>".$row['Celular']."</td>
<td>".$FechaTalla."</td>
<td>".$row['DespachoN']."</td>
<td>".$row['Despacho']."</td>
<td>".$row['FechaEntrega']."</td>
<td>".$row['Guia']."</td>
<td>".$FechaGuia."</td>
<td>".$row['DespachoF']."</td>
<td>".$FechaRecep."</td>
<td>".$row['Recepcion']."</td>
<td>".$row['Factura']."</td>
<td>".$FechaFact."</td>
<td>".$row['observacion']."</td>
<td>".$row['PVenta']."</td>
<td>".$FechaCambio."</td>
<td>".$row['DespachoFF']."</td>
<td>".$FRecepCambioP."</td>
<td>".$row['GuiaC']."</td>
<td>".$FEnvioCambio."</td>
<td>".$row['Prioridad']."</td>
<td>".$FechaRecepC."</td>
<td>".$row['RecepcionC']."</td>

";		


}//while sucursal
echo "</tr>";

}//while funcionarios
?>

</table>
