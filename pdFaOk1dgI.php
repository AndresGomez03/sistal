<?php 

session_start();

if(!$_SESSION) {

  session_destroy();

  header("Location: intranet.php"); }

else {

if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==4)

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

//echo $emp."<br>";

$sql=mysql_query("select * from funcionarios where Estado='CERRADO'");



//echo $sql."<br>";





while($row=mysql_fetch_array($sql))

{

$rutf=$_POST['mas'.$row['Rut']];

//echo $mas."<br>"; 

	$sql2=mysql_query("select * from funcionarios where Rut = '".$rutf."' ");
	set_time_limit(150); 
	while($row2=mysql_fetch_array($sql2))
	{
		$sqlu="UPDATE funcionarios SET Tipo = '' , Manga = '' , Estado = '' , EstadoT = 'OK' , Despacho = '' , DespachoN = '' , DespachoF = '' , DespachoFF = '' , IDDocumento = '', Maternal = '', CentroC = '', DescripcionCentro = '', observacion = '', Prioridad = '', Guia = '0' , FechaTalla = '2017-12-05' , PVenta = '' , FechaCambio = '0000-00-00' , FEnvioCambio = '0000-00-00' , FechaGuia = '0000-00-00' , Voucher = '' , EmpTransp = '' , Factura = '0' , FechaFact = '0000-00-00' , Recepcion = '' , FechaRecep = '0000-00-00' , GuiaC = '0' , VoucherC = '' , EmpTranspC = '' , FechaRecepC = '0000-00-00' , RecepcionC = '' , FRecepCambioP = '0000-00-00' WHERE Rut = '".$row2['Rut']."'";
		mysql_query($sqlu);
		set_time_limit(150); 	
		//HABILITAR A ROL 12 PROXIMA CIERRE TEMPORADA
		$sqll1="UPDATE login SET rol = '15' WHERE Rut = '".$row2['Rut']."' and rol = '5'";
		mysql_query($sqll1);	
		set_time_limit(150); 
	
		$sqll2="UPDATE login SET rol = '16' WHERE Rut = '".$row2['Rut']."' and rol = '6'";
		mysql_query($sqll2);	
		set_time_limit(150); 
	
		$sqll3="UPDATE login SET rol = '17' WHERE Rut = '".$row2['Rut']."' and rol = '7'";
		mysql_query($sqll3);	
		set_time_limit(150); 
	
		$sqll4="UPDATE login SET rol = '3' WHERE Rut = '".$row2['Rut']."' and rol = '11'";
		mysql_query($sqll4);	
		set_time_limit(150); 
	
	
	
	
		
		$sqlt=mysql_query("select * from tallaje where RutFun = '".$row2['Rut']."' ");
		while($rowf=mysql_fetch_array($sqlt))
		{
					
			$sqlTa = "delete from tallaje Where RutFun= '".$row2['Rut']."'" ;//HABILITAR PARA PROXIMO CIERRE DE TEMPORADA
			mysql_query($sqlTa);

			$sqlTe = "delete from tallaje_temp Where RutFun= '".$row2['Rut']."'" ;
			mysql_query($sqlTe);
			
			
		}//while tallaje

		$sqlA=mysql_query("select * from arreglo where RutFun = '".$row2['Rut']."' ");
		while($rowA=mysql_fetch_array($sqlA))
		{
					
			$sqlTaA = "delete from arreglo Where RutFun= '".$row2['Rut']."'" ; 
			mysql_query($sqlTaA);

				
		}//while arreglo


	}//while funcionarios 2

}//while funcionarios 1

print("<script>window.location.replace('pdFaOk1dI.php');</script>");

?>



</body></html>

<?php 

}

else

{session_destroy();

 header("Location: intranet.php");}

}

?>