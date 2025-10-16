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
include 'cambia_fecha.php';

$idNegocio = $_GET['emp'];
$emp = $_GET["emp"];

?>

<br />

<?
//echo "</div>";
echo '<table align="center" border="1" cellpadding="0" cellspacing="0" width="90%">
';
echo "<tr><td>";
echo '<table align="center" border="1" cellpadding="4" cellspacing="0" width="100%">
		<tr>' ;

//echo "<th bgcolor='#CCCCCC' >Enviar</th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Rut</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Nombre Completo</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Sucursal</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Direccion</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Comuna</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Region</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Modelo</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Talla Recibida</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Talla Sol</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Cant</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>F_Ingreso</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>En Provedor</font></th>";
echo "<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Despacho</font></th>";

echo"</tr>";


$sqlarr="SELECT * FROM arreglo  where FechaCorte='0000-00-00' order by IDProducto";
$resarr=mysql_query($sqlarr);
 while ( $fila = mysql_fetch_array($resarr))
  {
 
$sql="SELECT * FROM funcionarios WHERE Rut = '".$fila['RutFun']."' and IDNegocio = '$emp' ";
$res=mysql_query($sql);


while ($row=mysql_fetch_array($res))
{
$i++;

$sq9="SELECT IDEmpresa, Direccion , Comuna, Region FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{

$sqp="SELECT ID, Modelo FROM prenda where ID = '".$fila['IDProducto']."' ";//total funcionarios 
$rowp=mysql_query($sqp) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($filap=mysql_fetch_array($rowp))
{

echo "<tr><td>".$row['Rut']."</td><td>".$row['ApellidoP']." ".$row['ApellidoM'].", ".$row['Nombre']."</td><td>".$row9['Nombre']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td><td>".$filap['Modelo']."</td><td>".$fila['TallaDespacho']."</td><td>".$fila['TallaArreglo']."</td><td>".$fila['Cantidad']."</td><td>".cambiaNormal($fila['FechaIngreso'])."</td><td>".$fila['RecepcionP']."</td><td>".$row['GuiaC']."</td></tr>";





}//while empresa
}//while sucursal
}
}////////////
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