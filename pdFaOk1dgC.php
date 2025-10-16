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

$temporada= strftime( "%Y", time() );

include 'conexion.php';

$numd=$_POST['despachoNS'];

//echo $emp."<br>";

$sql=mysql_query("select * from funcionarios where Estado!='CERRADO'");
while($row=mysql_fetch_array($sql))
{
	$emp = $row['IDNegocio'];
	$rutf=$_POST['mas'.$row['Rut']];


	//echo $mas."<br>"; 

			
		$sqlt=mysql_query("select * from tallaje where RutFun = '".$rutf."' ");
		while($rowf=mysql_fetch_array($sqlt))
		{		
			
		//cambiar MAternal ='2' por el id de la temporada anterior
			$sqlth=mysql_query("select * from tallaje_hist where RutFun = '".$rutf."' and IDProducto = '".$rowf['IDProducto']."' and Maternal ='3'");
			if(mysql_affected_rows())
			{
				}
			else
			{
					$sqltb="INSERT INTO tallaje_hist (Confeccion, LargoManga , RutFun, TallaFinal, Largo, IDProducto, Cantidad, FechaIngreso, FechaModificacion, Maternal, MAT) SELECT Confeccion, LargoManga , RutFun, TallaFinal, Largo, IDProducto, Cantidad, FechaIngreso, FechaModificacion, '3', Maternal FROM tallaje WHERE tallaje.RutFun = '".$rutf."'";
						mysql_query($sqltb);	
			}
			
		}	
			
			
		$sqly=mysql_query("select * from arreglo where RutFun = '".$rutf."' ");
		while($rowy=mysql_fetch_array($sqly))
		{		
		
							
			$sqltw=mysql_query("select * from arreglo_hist where RutFun = '".$rutf."' and IDProductoA = '".$rowy['IDProducto']."' and Maternal ='3'");
			if(mysql_affected_rows())
			{
				}
			else
			{
					$sqltc="INSERT INTO arreglo_hist (IDProductoA, RutFun , TallaDespacho, TallaArreglo, FechaIngreso, FechaEntrega, FechaRecepcion, Observacion, Cantidad, RecepcionP, EntregaP, Largo, Maternal, Tipo, MAT) SELECT IDProducto, RutFun , TallaDespacho, TallaArreglo, FechaIngreso, FechaEntrega, FechaRecepcion, Observacion, Cantidad, RecepcionP, EntregaP, Largo, '3', Tipo, Maternal FROM arreglo WHERE arreglo.RutFun = '".$rutf."'";
						mysql_query($sqltc);
			
			}//while tallaje
	


	}


$sqlth=mysql_query("select * from documento where Rut = '".$rutf."' and Ciclo != 'CERRADO' ");
	if($rowth=mysql_fetch_array($sqlth))
	{
	
			$sqld="INSERT INTO documento (Rut, Nombre, ApellidoP, ApellidoM, IDNegocio,	TipoPrenda, Tipo,	IDSucursal,	DespachoN,	Guia,	FechaGuia,	Recepcion,	DespachoF,	Factura,	Voucher,	FechaRecep,	Despacho,	FechaTalla,	EmpTransp,	FechaFactura, Temporada ,FechaCierre, GuiaC,	FEnvioCambio,	RecepcionC,	VoucherC,	FechaRecepC,	FechaCambio,	EmpTranspC, PVenta, Celular, observacion, DespachoFF, FRecepCambioP, Prioridad) SELECT Rut,	Nombre, ApellidoP, ApellidoM, IDNegocio, Estado, Tipo,	IDSucursal,	DespachoN,	Guia,	FechaGuia,	Recepcion,	DespachoF,	Factura,	Voucher,	FechaRecep,	Despacho,	FechaTalla,	EmpTransp,	FechaFact , '3' as Temporada , '".$fechahoy."' as FechaCierre, GuiaC,	FEnvioCambio,	RecepcionC,	VoucherC,	FechaRecepC,	FechaCambio,	EmpTranspC, PVenta, Celular, observacion, DespachoFF, FRecepCambioP, Prioridad FROM funcionarios WHERE funcionarios.Rut = '".$rutf."'";
			mysql_query($sqld);
								
		}else
		{
			$sqltc="INSERT INTO documento (Rut, Nombre, ApellidoP, ApellidoM, IDNegocio,	TipoPrenda, Tipo,	IDSucursal,	DespachoN,	Guia,	FechaGuia,	Recepcion,	DespachoF,	Factura,	Voucher,	FechaRecep,	Despacho,	FechaTalla,	EmpTransp,	FechaFactura, Temporada ,FechaCierre, GuiaC,	FEnvioCambio,	RecepcionC,	VoucherC,	FechaRecepC,	FechaCambio,	EmpTranspC, PVenta, Celular, observacion, DespachoFF, FRecepCambioP, Prioridad) SELECT Rut,	Nombre, ApellidoP, ApellidoM, IDNegocio, Estado, Tipo,	IDSucursal,	DespachoN,	Guia,	FechaGuia,	Recepcion,	DespachoF,	Factura,	Voucher,	FechaRecep,	Despacho,	FechaTalla,	EmpTransp,	FechaFact , '3' as Temporada , '".$fechahoy."' as FechaCierre, GuiaC,	FEnvioCambio,	RecepcionC,	VoucherC,	FechaRecepC,	FechaCambio,	EmpTranspC, PVenta, Celular, observacion, DespachoFF, FRecepCambioP, Prioridad FROM funcionarios WHERE funcionarios.Rut = '".$rutf."'";
			mysql_query($sqltc); 
		}


$sqlu="UPDATE funcionarios SET Estado='CERRADO' WHERE Rut = '".$rutf."'";
		mysql_query($sqlu);



}//while funcionarios 1


print("<script>window.location.replace('pdFaOk1dC.php');</script>");

?>



</body></html>

<?php 

}

else

{session_destroy();

 header("Location: intranet.php");}

}

?>