<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==3 or $_SESSION["k_rol"]==12  or $_SESSION["k_rol"]==5 or $_SESSION["k_rol"]==6 or $_SESSION["k_rol"]==4 )
{
 include 'conexion.php';
include 'm8d.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Tallas</title>

<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />


<style type="text/css">
            .btnIngresa
            {
            background: url(/img/continuar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 24px;
	    width: 73px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
             
            
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:25px;
    		
            }
                      
</style>

</head>
<body class="body">
<?
include 'conexion.php';
include 'cambia_fecha.php';

$rutF = $_SESSION["k_rut"];

$message = "<html><head><title>Comprobante de confirmacion de tallas</title></head><body>";		


?>


<center>

 <table width="80%" border="00" cellpadding="00" cellspacing="00" class="tabla">
 <!--<tr><td colspan='2'><hr noshade></td></tr>-->
<tr class='modo2'>

</tr>



<?

$queryf=mysql_query("select * from funcionarios where Rut = '".$rutF."' ");
while ($filasf=mysql_fetch_array($queryf))
{
	/******** FECHA CONFIRMACION **************/
	$query2=mysql_query("select * from tallaje where RutFun = '".$rutF."' ORDER BY IDProducto ");
	if ($filas2=mysql_fetch_array($query2))
	{
	}

echo "</tr></table>";

$mailF=$filasf['Email'];
$estadoT=$filasf['EstadoT'];

/************************/
?>
 <table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">
<?
$message = $message . "<left><font face='BCH Beta Light' color='#000000' size='+1'><p>
Estimado (a):
	Te confirmamos que tus tallas fueron confirmadas y registradas correctamente.</p>
	 <p>
<p>La informaci&oacute;n ingresada es la siguiente:<br></p></ br></font></left>";



$message = $message.'<table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">';
$message = $message.'<tr class="modo1x"><td colspan="8"><font color="#000000"><div align="center"><h3>DATOS PERSONALES</h3></div></td></tr>';
$message = $message."<tr class='modo1'><th  bgcolor='#CCCCCC'>Rut</th><th  bgcolor='#CCCCCC'>Nombre</th></tr><tr  class='modo2'>";
$message = $message. "<td>".$filasf['Rut']."</td><td>".$filasf['ApellidoP']." ".$filasf['ApellidoM'].", ".$filasf['Nombre']."</td></tr></table>";

echo "<br>";
echo "<br>";
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS PERSONALES</h3></div></td></tr>';

echo "<tr class='modo1'>";
echo "<th  bgcolor='#CCCCCC'>Rut</th>";
echo "<th  bgcolor='#CCCCCC'>Nombre</th>";

echo "</tr>";
echo "<tr  class='modo2'>";
echo "<td>".$filasf['Rut']."</td><td>".$filasf['ApellidoP']." ".$filasf['ApellidoM'].", ".$filasf['Nombre']."</td></tr></table>";

$maternal = $filasf['Maternal'];
/**************EMPRESA Y SUCURSAL******************/

$querysuc=mysql_query("select * from sucursal where Codigo = '".$filasf['IDSucursal']."' ");
while ($filasuc=mysql_fetch_array($querysuc))
{ 

//echo $filasf['IDSucursal']."<br>";
//echo $filasuc['IDEmpresa']."<br>";


$idNeg =  $filasf['IDNegocio'];
//echo "idNeg=".$idNeg."<br>";

	$queryemp=mysql_query("select * from negocio where ID = '".$filasf['IDNegocio']."' ");
	while ($filaemp=mysql_fetch_array($queryemp))
	{

?>
 <table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">
<?
$message = $message.'<table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">';
$message = $message. '<tr class="modo1x"><td colspan="8"><font color="#000000"><div align="center"><h3>DATOS SEGMENTO Y DIRECCI&Oacute;N</h3></div></td></tr>';
$message = $message. "<tr class='modo1'>";
$message = $message. "<th  bgcolor='#CCCCCC'>Segmento</th>";
$message = $message. "<th  bgcolor='#CCCCCC'>Direcci&oacute;n</th>";
$message = $message. "<th  bgcolor='#CCCCCC'>Regi&oacute;n</th>";


echo "<br>";

echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS SEGMENTO Y DIRECCI&Oacute;N</h3></div></td></tr>';
echo "<tr class='modo1'>";
echo "<th  bgcolor='#CCCCCC'>Segmento</th>";
echo "<th  bgcolor='#CCCCCC'>Direcci&oacute;n</th>";
echo "<th  bgcolor='#CCCCCC'>Regi&oacute;n</th>";

if($idNeg=="7")
{
	echo "<th  bgcolor='#CCCCCC'>Red</th>";
	$message = $message."<th  bgcolor='#CCCCCC'>Red</th>";
}

$message = $message."</tr><tr class='modo2'>";
$message = $message. "<td>".$filaemp['Nombre']."</td><td>".$filasuc['Direccion'].", ".$filasuc['Comuna']."</td><td>".$filasuc['Region']."</td>";

echo "</tr>";
echo "<tr class='modo2'>";
echo "<td>".$filaemp['Nombre']."</td><td>".$filasuc['Direccion'].", ".$filasuc['Comuna']."</td><td>".$filasuc['Region']."</td>";

if($idNeg=="7")
{
	echo "<td>".$filasf['Cargo']."</td>";
	$message = $message."<td>".$filasf['Cargo']."</td>";
}

echo "</tr></table>";
$message = $message."</tr></table>";

	}
}
/*****************medidas**********/

?>
 <table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">
<?
$message = $message . "<left><font face='BCH Beta Light' color='#000000' size='+1'><p>
Estimado (a):
	Te confirmamos que tus tallas fueron confirmadas y registradas correctamente.</p>
	 <p>
<p>La informaci&oacute;n ingresada es la siguiente:<br></p></ br></font></left>";



$message = $message.'<table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">';
$message = $message.'<tr class="modo1x"><td colspan="8"><font color="#000000"><div align="center"><h3>MEDIDAS</h3></div></td></tr>';
$message = $message."<tr class='modo1'><th  bgcolor='#CCCCCC'>Altura</th><th  bgcolor='#CCCCCC'>Busto</th><th  bgcolor='#CCCCCC'>Cintura</th><th  bgcolor='#CCCCCC'>Cadera</th></tr><tr  class='modo2'>";
$message = $message. "<td>".$filasf['Altura']."</td><td>".$filasf['Busto']."</td><td>".$filasf['Cintura']."</td><td>".$filasf['Cadera']."</td></tr></table>";

echo "<br>";
echo "<br>";
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>MEDIDAS</h3></div></td></tr>';

echo "<tr class='modo1'>";
echo "<th  bgcolor='#CCCCCC'>Estatura</th>";
echo "<th  bgcolor='#CCCCCC'>Busto</th>";
echo "<th  bgcolor='#CCCCCC'>Cintura</th>";
echo "<th  bgcolor='#CCCCCC'>Cadera</th>";
echo "</tr>";
echo "<tr  class='modo2'>";
echo "<td>".$filasf['Altura']."</td><td>".$filasf['Busto']."</td><td>".$filasf['Cintura']."</td><td>".$filasf['Cadera']."</td></tr></table>";

$maternal = $filasf['Maternal'];





/************TABLA PRODUCTOS Y TALLAS*********/
?>
 <table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">
<?
$message = $message.'<table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">';
$message = $message.'<tr class="modo1x"><td colspan="8"><font color="#000000"><div align="center"><h3>DATOS PRODUCTOS</h3></div></td></tr>';
$message = $message."<tr class='modo1'>";

$message = $message."<th  bgcolor='#CCCCCC'>Prenda</th>";
$message = $message."<th  bgcolor='#CCCCCC'>Cantidad</th>";
$message = $message."<th  bgcolor='#CCCCCC'>Talla</th>";
$message = $message."<th  bgcolor='#CCCCCC'>Largos</th>";
echo "<br>";
//echo "<tr><td colspan='3'><hr noshade></td></tr>";

echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS PRODUCTOS</h3></div></td></tr>';
echo "<tr class='modo1'>";

echo "<th  bgcolor='#CCCCCC'>Prenda</th>";
echo "<th  bgcolor='#CCCCCC'>Cantidad</th>";
echo "<th  bgcolor='#CCCCCC'>Talla</th>";
echo "<th  bgcolor='#CCCCCC'>Largos</th>";
//echo "<th  bgcolor='#CCCCCC'>Largo</th>";
if(!empty($maternal))
{
	echo "<th  bgcolor='#CCCCCC'>Maternal</th>";
	$message = $message."<th  bgcolor='#CCCCCC'>Maternal</th>";
}

echo "</tr>";
$message = $message."</tr>";

$query=mysql_query("select *  from tallaje where RutFun = '".$rutF."' ORDER BY IDProducto ");
while ($filas=mysql_fetch_array($query))
{
echo "<tr class='modo2'>";
$message = $message. "<tr class='modo2'>";
	/**** 	prendas		**/
	$queryp=mysql_query("select Descripcion , Modelo from prenda where ID='".$filas['IDProducto']."' ORDER BY ID ASC");
	while ($filasp=mysql_fetch_array($queryp))
	{	
		echo "<td>&nbsp;".$filasp['Modelo']."</td>";
		$message = $message."<td>&nbsp;".$filasp['Modelo']."</td>";
	}//while prenda	modo1
	$queryCant=mysql_query("select * from tallaje where RutFun = '".$rutF."' and IDProducto = '".$filas['IDProducto']."' ");
	
	if($filasCant=mysql_fetch_array($queryCant)){
		echo "<td>&nbsp;".$filasCant['Cantidad']."</td>";
		$message = $message."<td>&nbsp;".$filasCant['Cantidad']."</td>";
	}else{
		echo "<td>N</td>";
		$message = $message."<td>N</td>";
	}	
	
	
	echo "<td>&nbsp;".$filas['TallaFinal']."</td>";
	$message = $message."<td>&nbsp;".$filas['TallaFinal']."</td>";
	echo "<td>&nbsp;".$filas['LargoManga']."</td>";
	$message = $message. "<td>&nbsp;".$filas['LargoManga']."</td>";
	//echo "<td>".$filas['Largo']."</td>";
	
	if(!empty($maternal))
	{
		echo "<td>&nbsp;".$filas['Maternal']."</td>";
		$message = $message."<td>&nbsp;".$filas['Maternal']."</td>";
	}
	
echo "</tr>";
$message = $message."</tr>";

	
		
}//while tallaje



}//while funcionarios




$message = $message."</table>";
?>
</table>

</div>


 <?
echo "<br>";
	include'pie.php';
?>
<br><br>

<?
if($estadoT != "OK")
{
?>
 <a href="TallasFun.php?ac=si" ><img src="../img/confirmacion.jpg"></a>
<?
}
?>
</body>
</html>

<?php 
$fechahoy=strftime( "%Y-%m-%d", time() );
$confirmo = $_GET["ac"];

	if($confirmo=="si")
	{
		$sql2 = "Update funcionarios set   EstadoT = 'OK'  ,FechaTalla = '".$fechahoy."'   Where Rut ='".$rutF."' " ;	
		//echo "sql=".$sql2."<br>";
		mysql_query($sql2);
		
		$sending = "T";
		$asunto="Uniformes Banco De Chile";
		
		// enviar mail
		$nombre = $nomF;
		$mail = $mailF;
		//$empresa = $_POST['empresa'];
		$asunto = "Comprobante de confirmacion de tallas";
		
		//$header = 'Desde: ' . $mail . " ";
		//$mensaje .= "Su e-mail es: " . $mail . " ";
			
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
		$headers .= 'From: <contacto@sistal.cl>' . "\r\n";
		
		$message = $message . "</table><font face='BCH Beta Light' color='#000000' size='+1'>
		<p>
		Cordialmente,
		</p>
		<p>
		Uniformes Banco de Chile</p></font></body>
		</html>
		";
		
		
		//echo "</br>".$message;
		mail($mail,$asunto,$message,$headers);
		echo "<script> location.replace('\TallasFun.php'); </script>";		
					
	}

}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>