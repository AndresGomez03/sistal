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



$sql=mysql_query("select * from funcionarios where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and EstadoT='OK' and Despacho=''");



//echo $sql."<br>";





while($row=mysql_fetch_array($sql))

{

$rutf=$_POST['mas'.$row['Rut']];

//echo $mas."<br>"; 

	$sql2=mysql_query("select * from funcionarios where Rut = '".$rutf."' ");

	set_time_limit(150); 

	while($row2=mysql_fetch_array($sql2))

	{

		$sqlu="UPDATE funcionarios SET Despacho = '".$fechahoy."' , Estado='CONFECCION' , DespachoN='".$numd."' WHERE Rut = '".$row2['Rut']."'";

		mysql_query($sqlu);
			//echo $sqlu."<br>";
		set_time_limit(150); 	
	

		$sqll="UPDATE login SET rol = '5' WHERE Rut = '".$row2['Rut']."' and rol = '3'";
		mysql_query($sqll);	
		//echo $sqll."<br>";
		set_time_limit(150); 
		
		$sql5="UPDATE login SET rol = '5' WHERE Rut = '".$row2['Rut']."' and rol = '12'";
		mysql_query($sql5);	
		//echo $sqll."<br>";
		set_time_limit(150); 
	


		$sqlt=mysql_query("select * from tallaje where RutFun = '".$row2['Rut']."' ");
		while($rowf=mysql_fetch_array($sqlt))
		{

			$sqlta="UPDATE tallaje SET Estado = 'CONFECCION' , FechaEnvio='".$fechahoy."' WHERE RutFun = '".$row2['Rut']."' ";//Estado toma valores: ENVIADO - ARREGLO - ENTREGADO
			mysql_query($sqlta);	
	//		echo $sqlta."<br>";
			set_time_limit(150); 

		}//while tallaje

	}//while funcionarios 2

}//while funcionarios 1

print("<script>window.location.replace('pdFaOk1d.php?emp=".$emp."');</script>");

?>



</body></html>

<?php 

}

else

{session_destroy();

 header("Location: intranet.php");}

}

?>