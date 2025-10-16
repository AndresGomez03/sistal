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
<link href="css/tabla3.css" rel="stylesheet" type="text/css"   />
<link href="css/tblAm.css" rel="stylesheet" type="text/css"   />
<link href="css/tablaCab.css" rel="stylesheet" type="text/css"   />
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
<SCRIPT LANGUAGE="JavaScript">
function salta(Sel){
if (Sel.ad.selectedIndex != 0){
document.location=Sel.ad.options[Sel.ad.selectedIndex].value
}}
</SCRIPT>

<SCRIPT LANGUAGE="JavaScript">
function salta3(Sel){
if (Sel.ad3.selectedIndex != 0){
document.location=Sel.ad3.options[Sel.ad3.selectedIndex].value
}}
</SCRIPT>

<SCRIPT LANGUAGE="JavaScript">
function salta2(Sel){
if (Sel.ae.selectedIndex != 0){
document.location=Sel.ae.options[Sel.ae.selectedIndex].value
}}
</SCRIPT>
</head><body>

<?
include 'conexion.php';
include 'cabecerapd.php';

$sql="SELECT ID FROM funcionarios where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE'  and EstadoT like 'OK' ";
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total=mysql_num_rows($res);
//echo "Total funcionarios confirmados con talla actualizada: ".$total."<br>";

$sql1="SELECT ID FROM funcionarios where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE'  and EstadoT = 'NA' ";
$res1=mysql_query($sql1) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total1=mysql_num_rows($res1);
//echo "Total funcionarios confirmados sin talla actualizada (solo con talla anterior): ".$total1."<br>";

$result=$total+$total1;
//echo "Total confirmados(en tabla tallaje):".$result."<br>";

////////******     aceptados sin talla ni productos
$sql8="SELECT ID FROM funcionarios where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE'  and EstadoT = '' ";
$res8=mysql_query($sql8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total8=mysql_num_rows($res8);
//echo "Total funcionarios sin tallaje : ".$total8."<br>";

//$sql="SELECT ID FROM funcionarios where Estado ='PENDIENTE' and IDNegocio='1' and EstadoT=''";
$slq="SELECT * FROM funcionarios where Estado ='PENDIENTE' and  EstadoT=''";
$rlq=mysql_query($slq) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$tlq=mysql_num_rows($rlq);
//echo "Total funcionarios pendientes sin talla final : ".$tlq."<br>";


$sql9="SELECT ID FROM funcionarios where  Estado = 'PENDIENTE'  and EstadoT != 'NA'  and EstadoT != 'OK' ";
$res9=mysql_query($sql9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total9=mysql_num_rows($res9);
//echo "Total funcionarios pendientes sin tallaje : ".$total9."<br>";

$sql19="SELECT ID FROM funcionarios where  Estado = 'PENDIENTE'  and  EstadoT = 'OK' ";
$res19=mysql_query($sql19) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total19=mysql_num_rows($res19);
//echo "Total funcionarios pendientes con talla actualizada : ".$total19."<br>";



$sql3="SELECT ID FROM funcionarios where Estado != 'RECHAZADO'  ";
$res3=mysql_query($sql3) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total3=mysql_num_rows($res3);
//echo "Total funcionarios Confirmados incluidos pendientes: ".$total3."<br>";


//////////funcionarios aceptados
$sql4="SELECT ID FROM funcionarios where Estado != 'RECHAZADO' and  Estado != 'PENDIENTE' ";
$res4=mysql_query($sql4) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total4=mysql_num_rows($res4);
//echo "Total funcionarios aceptados: ".$total4."<br>";
//////////////////////////////

$sql6="SELECT ID FROM funcionarios where Estado = 'RECHAZADO' ";
$res6=mysql_query($sql6) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$total6=mysql_num_rows($res6);
///echo "Total funcionarios rechazados : ".$total6."<br>";

$sqlk="SELECT ID FROM funcionarios where Estado = 'PENDIENTE' ";
$resk=mysql_query($sqlk) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$totalk=mysql_num_rows($resk);
//echo "Total funcionarios pendientes : ".$totalk."<br>";


$tacep= $total1+$total+$total8;
?>

<center>
<table class="table3" >
	<thead>
		<tr>
			<th></th>
			<th  colspan="3"scope="col" abbr="Starter">DESPACHO: Funcionarios y Tallas</th>
		</tr>
	</thead>
	<tfoot>

		<tr>
			<th scope="row">Total Aceptados</th>
			<td colspan="3"><? echo $tacep ;?></td>
		</tr>
	</tfoot>
	<tbody>

	


		<tr>
			<th scope="row"></th>
			<td>Pendientes con talla confirmada</td>
			<td><? echo $total19;?></td>
			<td><a href="pdFpTc.php"><font size="2">ver detalle</font></a></td>
		</tr>

		<tr>
			<th scope="row"></th>
			<td>Pendientes Sin talla confirmada</td>
			<td><? echo $tlq;?></td>
			<td><a href="pdFpTn.php"><font size="2">ver detalle</font></a></td>
		</tr>
		<tr>
			<th scope="row"></th>
			<td>Total Pendientes </td>
			<td><? echo $totalk;?></td>
			<td><a href="pdFpT.php"><font size="2">ver detalle</font></a></td>
		</tr>


		<tr>
			<th scope="row">Total Funcionarios + Pendientes</th>
			<td colspan="3"><? echo $total3 ;?></td>
		</tr>

	

		<tr>
			<th scope="row"></th>
			<td>Aceptados con Talla Confirmada</td>
			<td><? echo $total;?></td>
			<td>
			<font size="2">Detalle</font>
			<form>
<select name="ad" onchange="salta(this.form)">
<option selected>Seleccionar
<option value="pdFaOk1.php">GRUPO 

</select>
</form>
			
			</td>
		</tr>
		<tr>
			<th scope="row"></th>
			<td>Aceptados con talla anterior</td>
			<td><? echo $total1;?></td>
				<td>
			<font size="2">Detalle</font>
			<form>
<select name="ae" onchange="salta2(this.form)">
<option selected>Seleccionar
<option value="pdFaNa1.php">GRUPO 

</select>
</form>
	
			</td>
		</tr>

	<tr>
			<th scope="row"></th>
			<td>Aceptados sin tallas ni productos</td>
			<td><? echo $total8 ;?></td>
			<td>
			<font size="2">Detalle</font>
			<form>
<select name="ad3" onchange="salta3(this.form)">
<option selected>Seleccionar
<option value="pdFaST1.php">GRUPO 


<option value="pdFaST.php">TOTAL
</select>
</form>
			
			</td>
		</tr>

	</tbody>
</table>
</center>
<br><br>

<?
include 'pie.php';
?>
</body>
</html>
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>