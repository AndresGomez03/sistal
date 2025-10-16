<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Formulario Ingreso</title></head>

<body>
<?php
include 'cabeceraf.php';
echo "<br><br>";
include'conexion.php';

$rutfun=  strtoupper($_POST['rutfun']);
$idsucursal= strtoupper($_POST['idsucursal']);
$idempresa= strtoupper($_POST['idempresa']);
$nomfun= strtoupper($_POST['nomfun']);
$appfun= strtoupper($_POST['appfun']);
$apmfun= strtoupper($_POST['apmfun']);
$mailfun= strtoupper($_POST['mailfun']);
$fonofun= strtoupper($_POST['fonofun']);
$dird= strtoupper($_POST['ddespacho']);
$fechahoy=strftime( "%Y-%m-%d", time() );
$idneg = $_POST['idnego'];

echo "id negocio".$idneg ."<br>";

$reg=$_POST['users'];
//echo $reg;//ID Region

$sql2="SELECT * FROM region WHERE ID = '".$reg."' ";
$result2 = mysql_query($sql2);
while($row2 = mysql_fetch_array($result2))
  {
  $region= $row2["Region"];
   }
$comuna=$_POST['comuna'];

$sq9 = mysql_query("SELECT * FROM prenda WHERE IDNegocio = '".$idneg."'  ");
$numeroRegistros=mysql_num_rows($sq9);
while ($fil9 = mysql_fetch_array($sq9))
{
echo "descripcion:::".$fil9['Descripcion']." - ";
echo "tallaaaaaaaa:::::".$_POST['talla'.$fil9['ID']]."<br>";
}


/* 
$sl="select * from temporal where Rut = '".$rutfun."'";
$ree= mysql_query($sl);
if ($rowi=mysql_fetch_array($ree) )
{ echo "Usted se encuentra en periodo de confirmacion, se ruega esperar";}
else
{
   $sql  =  sprintf("INSERT INTO temporal ( Rut, Nombre, ApellidoP, ApellidoM, Telefono, Email, IDSucursal, IDEmpresa, Direccion, Comuna, Region, FechaIngreso ) VALUES ('%s','%s', '%s','%s','%s','%s','%s','%s','%s','%s','%s','%s')", mysql_real_escape_string($rutfun), mysql_real_escape_string($nomfun), mysql_real_escape_string($appfun), mysql_real_escape_string($apmfun), mysql_real_escape_string($fonofun), mysql_real_escape_string($mailfun), mysql_real_escape_string($idsucursal), mysql_real_escape_string($idempresa), mysql_real_escape_string($dird), mysql_real_escape_string($comuna), mysql_real_escape_string($region), mysql_real_escape_string($fechahoy)	);
	$res=mysql_db_query($BD,$sql,$Con);
	if(mysql_affected_rows())
	{echo "<br><br><br><center><h1>COMPLETADO</h1></center>";} 
	else {echo "<center>No se pudo Guardar en la Base Datos, Intentelo Nuevamente</center>";} 
}
*/




?>


</body>
</html>
