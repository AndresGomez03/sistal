<?php 

session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1)
{

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
</head><body>

<?php
$fechahoy=strftime( "%Y-%m-%d", time() );
include 'conexion.php';
$numd=$_POST['despachoNS'];
//$numd='1';
//	$aux = "";
$sql=mysql_query("select * from funcionarios where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='1' and EstadoT='OK'  and DespachoN = '".$numd."' ");
while($row=mysql_fetch_array($sql))
{//$i++;
$rutf=$_POST['mas'.$row['Rut']];
//echo $mas."<br>"; 
	$sql2=mysql_query("SELECT * from funcionarios where Rut = '".$rutf."'  ");
	set_time_limit(150); 
	while($row2=mysql_fetch_array($sql2))
	{
$sqlfu="UPDATE funcionarios SET DespachoF ='OK' WHERE Rut = '".$row2['Rut']."' ";
mysql_query($sqlfu);
//echo $sqlfu."<br>";	
	}
}	
$tv='VENTA';
//echo "<br>------------------- insertar sucursales a documento ---------------------<br>";		
////// sacar la sucursal para insertar a documento	
$sqlf2=mysql_query("select distinct IDSucursal from funcionarios where  IDNegocio='1' and DespachoF ='OK' and  DespachoN = '".$numd."' group by IDSucursal");
$totalf2 = mysql_num_rows($sqlf2);
while($rowf2=mysql_fetch_array($sqlf2))
{
	$sqlsuc=mysql_query("select * from sucursal where Codigo = '".$rowf2['IDSucursal']."' ");
	while($rowsuc=mysql_fetch_array($sqlsuc))
	{
//INSERT DE VERDAD

$idsucursal=  $rowf2['IDSucursal'] ;  
$idsucursalr=  $rowsuc['SucursalR'] ;

// Inserto los datos en la tabla
$sqldg  =  sprintf("INSERT INTO documento ( IDSucursal , Tipo , SucursalR , DespachoN ) VALUES ('%s','%s', '%s','%s')", mysql_real_escape_string($idsucursal), mysql_real_escape_string($tv), mysql_real_escape_string($idsucursalr), mysql_real_escape_string($numd) );

$res=mysql_db_query($BD,$sqldg,$Con);


//echo "INSERT INTO documento ".$row['IDSucursal']."<br>"; 
$sqldoc  = " sprintf(INSERT INTO documento ( IDSucursal , SucursalR, Tipo, DespachoN  ) VALUES ('".$rowf2['IDSucursal']." , '".$rowsuc['SucursalR']." ' , 'VENTA' ,  '".$numd."' )";
//echo $sqldoc."<br>";
	}
}
	
//echo "<br>------------------- insertar id documento a funcionarios---------------------<br>";	
	
	
$sqlf=mysql_query("select * from funcionarios where DespachoF ='OK' and  IDNegocio='1' and DespachoN = '".$numd."' ");
while($rowf=mysql_fetch_array($sqlf))
{

$sqldoc2=mysql_query("select * from documento where DespachoN = '".$numd."' and  IDSucursal = '".$rowf['IDSucursal']."' ");
	if($rowdoc2=mysql_fetch_array($sqldoc2))
	{	$iddoc=$rowdoc2['ID'];
	}

$sqlfuncionario="UPDATE funcionarios SET DespachoFF = '".$fechahoy."' , DespachoF ='ENVIADO' , IDDocumento='".$iddoc."'  WHERE Rut = '".$rowf['Rut']."' ";
mysql_query($sqlfuncionario);
//echo $sqlfuncionario."<br>";

}
/*-------------- inserta en tallaje ---------------*/
$sqlftalla=mysql_query("select * from funcionarios where DespachoF ='ENVIADO' and  IDNegocio='1' and DespachoN = '".$numd."' and IDNegocio='1' ");
while($rowft=mysql_fetch_array($sqlftalla))
{
	$sqlta="UPDATE tallaje SET IDDocumento = '".$rowft['IDDocumento']."' , Estado='ENVIO' , FechaEnvio='".$fechahoy."'  WHERE RutFun = '".$rowft['Rut']."' ";//Estado toma valores: ENVIADO - ARREGLO - ENTREGADO
		mysql_query($sqlta);	
//		echo $sqlta."<br>";
		set_time_limit(150); 

}//while funcionarios tallaje
/*--------------- finainserta en tallaje ------------------*/

print("<script>window.location.replace('pdCD1.php ');</script>");

?>

</body></html>
<?php 

}
else
{session_destroy();
 header("Location: intranet.php");}
}

?>