<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==3 or $_SESSION["k_rol"]==2  or $_SESSION["k_rol"]==16 )
{
 include 'conexion.php';
include 'm17.php';
?>




<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Tallas</title>


<link href="css/tblAm.css" rel="stylesheet" type="text/css"   />

</head>

<body>

<?

include 'conexion.php';

include 'cambia_fecha.php';



$rutF = $_SESSION["k_rut"];




?>
<center>

 <table align='center' border='1' cellspacing='1' cellpadding='0'>
 <!--<tr><td colspan='2'><hr noshade></td></tr>-->
<tr>
<th  bgcolor='#0B0B61' colspan='2'><font color="#FFFFFF">DATOS CONFIRMADOS</th>
</tr>
<tr>
<th  bgcolor='#CCCCCC'>Numero Ficha</th>
<th bgcolor='#CCCCCC'>Fecha Confirmacion Productos</th>
</tr>


<?

$queryf=mysql_query("select * from documento where Rut = '".$rutF."' ");
while ($filasf=mysql_fetch_array($queryf))
{
echo "<td align='center'><b>".$filasf['ID']."</b></td>";
/******** FECHA CONFIRMACION **************/
$query2=mysql_query("select * from tallaje_hist where RutFun = '".$rutF."' ORDER BY IDProducto ");
if ($filas2=mysql_fetch_array($query2))
{
echo "<td align='center'><b>".cambiaNormal($filas2['FechaModificacion'])."</b></td>";
}
echo "</tr></table>";



/************************/
echo " <table align='center' border='1' cellspacing='1' cellpadding='0'>";
echo "<br>";
echo "<tr><th colspan='4' bgcolor='#0B0B61'>DATOS PERSONALES</th></tr>";
echo "<tr>";
echo "<th  bgcolor='#CCCCCC'>Rut</th>";
echo "<th  bgcolor='#CCCCCC'>Nombre</th>";
echo "<th  bgcolor='#CCCCCC'>ApellidoP</th>";
echo "<th  bgcolor='#CCCCCC'>ApellidoM</th>";
echo "</tr>";
echo "<tr  bgcolor='#EFEFEF'>";
echo "<td>".$filasf['Rut']."</td><td>".$filasf['Nombre']."</td><td>".$filasf['ApellidoP']."</td><td>".$filasf['ApellidoM']."</td></tr></table>";

/**************EMPRESA Y SUCURSAL******************/

$querysuc=mysql_query("select * from sucursal where Codigo = '".$filasf['IDSucursal']."' ");
while ($filasuc=mysql_fetch_array($querysuc))
{ 

//echo $filasf['IDSucursal']."<br>";
//echo $filasuc['IDEmpresa']."<br>";

	$queryemp=mysql_query("select * from empresa where ID = '".$filasuc['IDEmpresa']."' ");
	while ($filaemp=mysql_fetch_array($queryemp))
	{

echo " <table align='center' border='1' cellspacing='1' cellpadding='0'>";
echo "<br>";
echo "<tr><th colspan='4' bgcolor='#2E2EFE'>DATOS SEGMENTO Y DIRECCION</th></tr>";
echo "<tr>";
echo "<th  bgcolor='#CCCCCC'>Segmento</th>";
echo "<th  bgcolor='#CCCCCC'>Cod Sucursal</th>";
echo "<th  bgcolor='#CCCCCC'>Sucursal</th>";
echo "<th  bgcolor='#CCCCCC'>Direccion</th>";
echo "</tr>";
echo "<tr  bgcolor='#EFEFEF'>";
echo "<td>".$filaemp['RFantasia']."</td><td>".$filasuc['Nombre']."</td><td>".$filasuc['SucursalR']."</td><td>".$filasuc['Direccion']."</td></tr></table>";
	

	}
}
/***************************/

/************TABLA PRODUCTOS Y TALLAS*********/
echo " <table align='center' border='1' cellspacing='1' cellpadding='0'>";
echo "<br>";
//echo "<tr><td colspan='3'><hr noshade></td></tr>";
echo "<tr><th colspan='10' bgcolor='#2E2EFE'>DATOS PRODUCTOS</th></tr>";
echo "<tr>";
echo "<th  bgcolor='#CCCCCC'>Descripcion</th>";
echo "<th  bgcolor='#CCCCCC'>Modelo</th>";
echo "<th  bgcolor='#CCCCCC'>Cantidad</th>";
echo "<th  bgcolor='#CCCCCC'>Talla</th>";
echo "<th  bgcolor='#CCCCCC'>Largos</th>";
//echo "<th  bgcolor='#CCCCCC'>Largo</th>";
echo "<th  bgcolor='#CCCCCC'>Maternal</th>";
echo "</tr>";

$query=mysql_query("select *  from tallaje_hist where RutFun = '".$rutF."' ORDER BY IDProducto ");
while ($filas=mysql_fetch_array($query))
{
echo "<tr bgcolor='#EFEFEF'>";
	/**** 	prendas		**/
	$queryp=mysql_query("select Descripcion , Modelo from prenda where ID='".$filas['IDProducto']."' ORDER BY ID ASC");
	while ($filasp=mysql_fetch_array($queryp))
	{	
	echo "<td>".$filasp['Descripcion']."</td><td>".$filasp['Modelo']."</td>";
	}//while prenda	
	$queryCant=mysql_query("select * from tallaje_hist where RutFun = '".$rutF."' and IDProducto = '".$filas['IDProducto']."' ");
	
	if($filasCant=mysql_fetch_array($queryCant)){
		echo "<td>".$filasCant['Cantidad']."</td>";
	}else{
		echo "<td>N</td>";
	}	
	
	
	echo "<td>".$filas['TallaFinal']."</td>";
	echo "<td>".$filas['LargoManga']."</td>";
	//echo "<td>".$filas['Largo']."</td>";
	echo "<td>".$filas['Maternal']."</td>";
	
	
echo "</tr>";
	
}//while tallaje

}//while funcionarios

?>
</table>

</div>

</body>
</html>



<?php 


}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>