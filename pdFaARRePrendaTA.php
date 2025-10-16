<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==4)
{
 
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=Cambios.xls");
header("Pragma: no-cache");
header("Expires: 0");
   ?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />


</head><body>

<?
include 'conexion.php';
$idNegocio = $_GET['emp'];
$emp = $_GET["emp"];

?>

<br />

<?
//echo "</div>";��
echo '<table align="center" bgcolor="#AAAAAA" border="0" cellpadding="0" cellspacing="0" width="90%">
';
echo "<tr><td>";
echo '<table align="center" border="0" cellpadding="4" cellspacing="1" width="100%">
		<tr bgcolor="#ccddee" class="small">' ;

//echo "<th bgcolor='#CCCCCC' >Enviar</th>";
echo "<th bgcolor='#CCCCCC' ><a class='ord'>Rut</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Apellido Pat</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Apellido Mat</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Nombre</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Email</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Telefono</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Segmento</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Sucursal</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Direccion</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Comuna</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Region</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Num Despacho</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Modelo</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Talla Recibida</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Talla Sol</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Tipo A</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Observacion</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Cant</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >FechaRecepcion</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >FechaEntrega</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >FechaIngreso</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >RecepcionP</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >EntregaP</a></th>";

echo"</tr>";


$sqlarr="SELECT * FROM arreglo_hist where Tipo='CAMBIO' group by IDProductoA , RutFun , ID order by RutFun , IDProductoA , ID";
$resarr=mysql_query($sqlarr);
 while ( $fila = mysql_fetch_array($resarr))
  {
 
$sql="SELECT * FROM documento WHERE Rut = '".$fila['RutFun']."' ";
$res=mysql_query($sql);
while ($row=mysql_fetch_array($res))
{

$sqlfun="SELECT * FROM funcionarios WHERE Rut = '".$row['Rut']."' ";
	$resfun=mysql_query($sqlfun);
	while ($rowfun=mysql_fetch_array($resfun))
	{


$i++;

$sq9="SELECT IDEmpresa, Direccion , Comuna, Region FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{

$sqp="SELECT ID, Modelo FROM prenda where ID = '".$fila['IDProductoA']."' ";//total funcionarios 
$rowp=mysql_query($sqp) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($filap=mysql_fetch_array($rowp))
{

$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
{

echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FF9900';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>";

//echo "<td align='center'>";
//echo "<input name='mas".$row['Rut']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$row['Rut']."'></td> ";
echo "<td>".$row['Rut']."</td>";
echo "<td>".$rowfun['ApellidoP']."</td>";
echo "<td>".$rowfun['ApellidoM']."</td>";
echo "<td>".$rowfun['Nombre']."</td>";
echo "<td>".$rowfun['Email']."</td>";
echo "<td>".$rowfun['Telefono']."</td>";
echo "<td>".$row8['Nombre']."</td>";
echo "<td>".$row9['Nombre']."</td>";
echo "<td>".$row9['Direccion']."</td>";
echo "<td>".$row9['Comuna']."</td>";
echo "<td>".$row9['Region']."</td>";
echo "<td>".$row['DespachoN']."</td>";
echo "<td>".$filap['Modelo']."</td>";
echo "<td>".$fila['TallaDespacho']."</td>";
echo "<td>".$fila['TallaArreglo']."</td>";
echo "<td>".$fila['Tipo']."</td>";
echo "<td>".$fila['Observacion']."</td>";
echo "<td>".$fila['Cantidad']."</td>";
echo "<td>".$fila['FechaRecepcion']."</td>";
echo "<td>".$fila['FechaEntrega']."</td>";
echo "<td>".$fila['FechaIngreso']."</td>";
echo "<td>".$fila['RecepcionP']."</td>";
echo "<td>".$fila['EntregaP']."</td>";




}
}//while empresa
}//while sucursal
}
}
}
////////////
echo "</table>	</td></tr></table>";

?>
</form>
  <br>
  <div align="center">
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">

    </td></tr>
    </table>
	</div>
</body>
</html>
<br />
<br />


<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>