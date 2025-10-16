<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==3 or $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==5  or $_SESSION["k_rol"]==6  )
{
 include 'conexion.php';
include 'm6.php';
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

 <table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">
  <tr class="modo1">
 <!--<tr><td colspan='2'><hr noshade></td></tr>-->

<th  bgcolor='#0B0B61' colspan='2'><font color="#FFFFFF">DATOS CONFIRMADOS</th>
</tr>
<tr  class="modo2">
<th  bgcolor='#CCCCCC'>Numero Ficha</th>
<th bgcolor='#CCCCCC'>Fecha Confirmacion Productos</th>
</tr>

<tr class="modo1">
<?

$queryf=mysql_query("select * from funcionarios where Rut = '".$rutF."' ");
while ($filasf=mysql_fetch_array($queryf))
{
echo "<td align='center'><b>&nbsp;".$filasf['ID']."</b></td>";
/******** FECHA CONFIRMACION **************/
$query2=mysql_query("select * from tallaje where RutFun = '".$rutF."' ORDER BY IDProducto ");
if ($filas2=mysql_fetch_array($query2))
{
echo "<td align='center'><b>&nbsp;".cambiaNormal($filas2['FechaModificacion'])."</b></td>";
}
echo "</tr></table>";



/************************/
?>
<br>
 <table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">
 <tr class="modo1"><th colspan='4' bgcolor='#0B0B61'>DATOS PERSONALES</th></tr>
<?
//echo " <table align='center' border='1' cellspacing='1' cellpadding='0'>";


//echo "<br>";

//echo "<tr><th colspan='4' bgcolor='#0B0B61'>DATOS PERSONALES</th></tr>";
echo "<tr class='modo1'>";
echo "<th  bgcolor='#CCCCCC'>Rut</th>";
echo "<th  bgcolor='#CCCCCC'>Nombre</th>";

echo "</tr>";
echo "<tr  class='modo2'>";
echo "<td>".$filasf['Rut']."</td><td>".$filasf['ApellidoP']." ".$filasf['ApellidoM'].", ".$filasf['Nombre']."</td></tr></table>";
/**************EMPRESA Y SUCURSAL******************/

$querysuc=mysql_query("select * from sucursal where Codigo = '".$filasf['IDSucursal']."' ");
while ($filasuc=mysql_fetch_array($querysuc))
{ 

//echo $filasf['IDSucursal']."<br>";
//echo $filasuc['IDEmpresa']."<br>";

	$queryemp=mysql_query("select * from negocio where ID = '".$filasf['IDNegocio']."' ");
	while ($filaemp=mysql_fetch_array($queryemp))
	{

//echo " <table align='center' border='1' cellspacing='1' cellpadding='0'>";
?>
<table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">
<?

echo "<br>";
echo "<tr class='modo1'><th colspan='4' bgcolor='#2E2EFE'>DATOS SEGMENTO Y DIRECCION</th></tr>";
echo "<tr class='modo2'>";
echo "<th  bgcolor='#CCCCCC'>Segmento</th>";
echo "<th  bgcolor='#CCCCCC'>Direcci&oacute;n</th>";
echo "<th  bgcolor='#CCCCCC'>Regi&oacute;n</th>";
echo "</tr>";
echo "<tr  class='modo1'>";
echo "<td>".$filaemp['Nombre']."</td><td>".$filasuc['Direccion'].", ".$filasuc['Comuna']."</td><td>".$filasuc['Region']."</td></tr></table>";
	

	}
}
/***************************/

/************TABLA PRODUCTOS Y TALLAS*********/

//echo " <table align='center' border='1' cellspacing='1' cellpadding='0'>";
?>
<table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">
<?


echo "<br>";
//echo "<tr><td colspan='3'><hr noshade></td></tr>";
echo "<tr class='modo1'><th colspan='10' bgcolor='#2E2EFE'>ESTADO UNIFORME</th></tr>";
echo "<tr class='modo2'>";
echo "<tr class='modo2'>";
echo "<th  bgcolor='#CCCCCC'>Estado</th>";
echo "<th  bgcolor='#CCCCCC'>Guia</th>";
echo "<th  bgcolor='#CCCCCC'>FechaGuia</th>";
echo "<th  bgcolor='#CCCCCC'>Voucher</th>";
echo "<th  bgcolor='#CCCCCC'>Empresa Transp</th>";
echo "</tr>";
echo "<tr  class='modo1'>";
echo "<td>&nbsp;".$filasf['Estado']."</td><td>&nbsp;".$filasf['Guia']."</td><td>&nbsp;".$filasf['FechaGuia']."</td><td>&nbsp;".$filasf['Voucher']."</td><td>&nbsp;".$filasf['EmpTransp']."</td></tr></table>";

$query=mysql_query("select *  from tallaje where RutFun = '".$rutF."' ");


while ($filas=mysql_fetch_array($query))
{
echo "<tr class='modo1'>";
	/**** 	prendas		**/
	$queryp=mysql_query("select Guia , Voucher, FechaGuia,EmpTransp, Estado from funcionarios where Rut = '".$rutF."'");
	while ($filasp=mysql_fetch_array($queryp))
	{	
	//echo "<td>".$filasp['Descripcion']."</td><td>".$filasp['Modelo']."</td>";
	}//while prenda	
	
	$queryCant=mysql_query("select * from arreglo where RutFun = '".$rutF."' and IDProducto = '".$filas['IDProducto']."' ");
	
	/*
	if($filasCant=mysql_fetch_array($queryCant)){
		echo "<td>".$filasCant['Cantidad']."</td>";
	}else{
		echo "<td>N</td>";
	}	

	echo "<td>".$filasp['Estado']."</td>";	
	echo "<td>".$filasp['Guia']."</td>";	
	echo "<td>".$filasp['FechaGuia']."</td>";
	echo "<td>".$filasp['Voucher']."</td>";
	echo "<td>".$filasp['EmpTransp']."</td>";	
	*/
	
	echo "<td>".$filasp['Tipo']."</td>";	
	echo "<td>".$filasp['Cantidad']."</td>";	
	echo "<td>".$filasp['TallaDespacho']."</td>";
	echo "<td>".$filasp['TallaArreglo']."</td>";
	echo "<td>".cambiaNormal($filasp['FechaIngreso'])."</td>";		
	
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