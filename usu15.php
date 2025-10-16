<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==15 or $_SESSION["k_rol"]==16 or $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4)
{
 include 'conexion.php';
include 'm17.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<script language="javascript">
function show_popup(id) {
    if (document.getElementById){
        obj = document.getElementById(id);
        if (obj.style.display == "none") {
            obj.style.display = "";
        }
    }
}
function hide_popup(id){
    if (document.getElementById){
        obj = document.getElementById(id);
        if (obj.style.display == ""){
            obj.style.display = "none";
        }
    }
}
</script>


<title>SISTAL</title>

<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />
   
   <style type="text/css">
            .btnIngresa
            {
            background: url(/img/continuar.png) no-repeat;
            cursor:pointer;
            border: none;
            height: 24px;
	    width: 73px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
             
</style>
   
</head>

<? 
include 'conexion.php';

$sending = "F";

$fechahoy=strftime( "%Y-%m-%d", time() );
//////////////
//cuestionario
$respuesta1=strtoupper($_POST['pregunta1']);
$respuesta2=strtoupper($_POST['pregunta2']);
$respuesta3=strtoupper($_POST['pregunta3']);
$respuesta4=strtoupper($_POST['pregunta4']);
$respuesta5=strtoupper($_POST['pregunta5']);
$respuesta6=strtoupper($_POST['pregunta6']);
$respuestaRut=strtoupper($_POST['preguntaRut']);

//<body onload="javascript:show_popup('my_popup')">
//<body>
//<body onload="javascript:show_popup('my_popup')">


	

?>

<body>

<div align="center">


<?

$rutF = strtoupper($_POST['rutF']);
$rutFo = strtoupper($_POST['rutFo']);
$rutfun = $_SESSION["k_rut"];

$sqlfuncio = mysql_query("SELECT * FROM documento WHERE Rut = '".$rutfun."' and Ciclo != 'CERRADO'");
while ($fila = mysql_fetch_array($sqlfuncio))
	{
	$idsuc = $fila['IDSucursal'];
	$rutF = 	$fila['Rut'];
	$nomF= 	$fila['Nombre'];
	$appF= 	$fila['ApellidoP'];
	$apmF= 	$fila['ApellidoM'];
	$estado = $fila['TipoPrenda'];
	$guia = $fila['Guia'];
	$idNego = $fila['IDNegocio'];	
	$idNeg = $fila['IDNegocio'];	

		$sql2 = mysql_query("SELECT * FROM sucursal WHERE Codigo = '$idsuc'");
		while ($fila2 = mysql_fetch_array($sql2))
		{
		$idemp = $fila2['IDEmpresa'];
		$dirS=$fila2['Direccion'];
		$comS=$fila2['Comuna'];
		$regS=$fila2['Region'];
		$encS=$fila2['Encargado'];
		$telS=$fila2['Telefono'];
		$mailS=$fila2['Email'];
		$idSuc=$fila2['Codigo'];

			$sql3 = mysql_query("SELECT * FROM empresa WHERE ID = '$idemp'");
			while ($fila3 = mysql_fetch_array($sql3))
			{ 
			$rsocE =$fila3['RSocial'];
			$rfanE =$fila3['RFantasia'];
			$mailE =$fila3['Email'];
			$dirE =$fila3['Direccion'];
			$comE =$fila3['Comuna'];
			$regE =$fila3['Region'];
		//	$idNego = $fila3['IDNegocio'];
			$rutE= $fila3['Rut'];
			
				$sqlfuncio4 = mysql_query("SELECT * FROM funcionarios WHERE Rut = '".$rutfun."' ");
while ($fila4 = mysql_fetch_array($sqlfuncio4))
	{

	
	$cargoF= 	$fila4['Cargo'];
	$mailF = 	$fila4['Email'];
	$telF= 	$fila4['Telefono'];
	$celF = 	$fila4['Celular'];
	$altF= 	$fila4['Altura'];
	$bustoF= 	$fila4['Busto'];
	$cadF= 	$fila4['Cadera'];
	$cintF= 	$fila4['Cintura'];
	$mangF= 	$fila4['Manga'];
	$tprom =$fila4['TallaPromedio'];
	$dird = $fila4['DireccionDespacho'];
	$comun = $fila4['Comuna'];
	$regi = $fila4['Region'];
	
					
?>
			
<?			
				}//Fin while  Tabla Empresa					
			}//Fin while  Tabla Empresa
		}//Fin while  Tabla Sucursal
	}//Fin while  Tabla funcionarios
?>



<?
$sqlQ1 = "select RutFun from encuesta where RutFun = '".$rutF."'";
$resQ1 = mysql_query($sqlQ1);

if(mysql_affected_rows())
{
echo "<body>";
}else{
?>
<body>

<?
}



?>


<div id="my_popup" style="display:none;border:1px dotted gray;padding:.3em;background-color:#EFEFEF;position:absolute;width:727px;height:546px;right:215px;top:19px">
    <div align="right">
        <a href="javascript:hide_popup('my_popup')">X</a>
    </div>
    
<h3  align="center">Le tomar&aacute; solo 30 segundos!!!</h3>
<p  align="center">&nbsp;</p>
<h4  align="left">Con el objetivo de conocer tu opini&oacute;n respecto a esta nueva herramienta, te solicitamos puedas responder estas preguntas.</h4>
<p  align="center">&nbsp;</p>
<form id="formQ" name="formQ" method="post" action="usu5.php">
<table height="465">
<tr>
	<td>
	
	1.- Al momento de ingresar al portal tuviste problemas de acceso?
	<td></tr>
<tr>
	
	<td><p>
	  <select name="pregunta1">
        <option >
          <?pregunta1?>
          </option>
        <option>No, al digitar mi usuario y contrasena ingrese inmediatamente</option>
        <option>Si, el acceso fue complicado y tuve que solicitar ayuda</option>
      </select>
	</p>
	  <p>&nbsp; </p></td>

<td>
	
	<br>	</td>
</tr>

<tr>
	<td>
	2.- Consideras que el dise&ntilde;o del portal es amigable, con men&uacute;s claros y de f&aacute;cil navegaci&oacute;n
	<td></tr>
<tr>
	<td><p>
	  <select name="pregunta2">
        <option >
          <?pregunta2?>
          </option>
        <option>Si</option>
        <option>No</option>
      </select>
	</p>
	  <p>&nbsp; </p></td>
</tr>

<tr>
	<td>
	3.- Consideras que la implementaci&oacute;n de este Portal de Uniformes, facilita el proceso de ingreso o confirmaci&oacute;n de tallas?
	<td></tr>
<tr>
	<td><p>
	  <select name="pregunta3">
        <option >
          <?pregunta3?>
          </option>
        <option>Si</option>
        <option>No, prefiero el sistema de completar fichas </option>
      </select>
	</p>
	  <p>&nbsp; </p></td>
</tr>

<tr>
	<td>
	4.- Te pareci&oacute; oportuno conocer la informaci&oacute;n respecto al despacho de tu uniforme
	<td></tr>
<tr>
	<td><p>
	  <select name="pregunta4">
        <option >
          <?pregunta4?>
          </option>
        <option>Si, ya que me mantuvo informada del proceso</option>
        <option>No, esa informacion no fue util para el proceso</option>
      </select>
	</p>
	  <p>&nbsp; </p></td>
</tr>

<tr>
	<td>
	5.- Finalmente, consideras que esta nueva herramienta tecnol&oacute;gica facilit&oacute; el proceso de confecci&oacute;n y entrega del uniforme. 
	<td></tr>
<tr>
	<td><p>
	  <select name="pregunta5">
        <option >
          <?pregunta5?>
          </option>
        <option>Si</option>
        <option>No</option>
      </select>
	</p>
	  <p>&nbsp; </p></td>
</tr>

<tr>
	<td>
	6.- Comentario 
	<?
	echo "<input  type='hidden' name='preguntaRut' id='preguntaRut' value='".$rutF."' size='60'>";
	?>
	<td></tr>
<tr>
	<td>
	<input  type="text" name="pregunta6" id="pregunta6" size="60">
	<br>	</td>
</tr>

<?

?>

<tr>
	<td><input name="submit" type="submit" onclick="javascript:hide_popup('my_popup')" value="Guardar" /></td>
</tr>
</table>

</form>

</div>

<?



if ($_POST["pregunta1"] != "") 
{

	$sqlQ  =  sprintf("INSERT INTO encuesta( RutFun, respuesta1 , respuesta2,respuesta3,respuesta4,respuesta5,respuesta6) VALUES ('%s','%s', '%s', '%s', '%s', '%s', '%s')", mysql_real_escape_string($respuestaRut), mysql_real_escape_string($respuesta1), mysql_real_escape_string($respuesta2), mysql_real_escape_string($respuesta3), mysql_real_escape_string($respuesta4), mysql_real_escape_string($respuesta5), mysql_real_escape_string($respuesta6));
	
	$resQ=mysql_db_query($BD,$sqlQ,$Con);
			
	if(mysql_affected_rows())
	{
		
	}
	
}








////////////////
/************************/
?>

 <table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">

<?


echo "<br>";
echo "<br>";
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS PERSONALES</h3></div></td></tr>';

echo "<tr class='modo1'>";
echo "<th >Rut</th>";
echo "<th >Nombre</th>";

echo "</tr>";
echo "<tr class='modo2'>";
echo "<td>".$rutF."</td><td>".$appF." ".$apmF.", ".$nomF."</td></tr></table>";
echo "<br>";

/**************EMPRESA Y SUCURSAL******************/

$querysuc=mysql_query("select * from sucursal where Codigo = '".$idSuc."' ");
while ($filasuc=mysql_fetch_array($querysuc))
{ 

	$queryemp=mysql_query("select * from negocio where ID = '".$idNeg."' ");
	while ($filaemp=mysql_fetch_array($queryemp))
	{

?>
 <table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">
<?
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS SEGMENTO Y DIRECCI&Oacute;N</h3></div></td></tr>';
echo "<tr class='modo1'>";
echo "<th  bgcolor='#CCCCCC'>Segmento</th>";
echo "<th  bgcolor='#CCCCCC'>Direcci&oacute;n</th>";
echo "<th  bgcolor='#CCCCCC'>Regi&oacute;n</th>";


if($idNeg=="7")
{
	echo "<th  bgcolor='#CCCCCC'>Red</th>";
}

echo "</tr>";
echo "<tr class='modo2'>";
echo "<td>&nbsp;".$filaemp['Nombre']."</td><td>&nbsp;".$filasuc['Direccion'].", ".$filasuc['Comuna']."</td><td>&nbsp;".$filasuc['Region']."</td>";

if($idNeg=="7")
{
	echo "<td>&nbsp;".$cargoF."</td>";
}

echo "</tr></table>";
	

	}
}
/***************************/
/////////
?>
 <table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">
<?
echo "<br>";
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS PRODUCTOS</h3></div></td></tr>';
echo "<tr class='modo1'>";


echo "<th bgcolor='#CCCCCC'>Prenda</th>";
echo "<th bgcolor='#CCCCCC'>Talla</th>";
echo "<th bgcolor='#CCCCCC'>Largo</th>";
//echo "<th bgcolor='#CCCCCC'>Descripcion</th>";
if(!empty($maternal))
{
	echo "<th  bgcolor='#CCCCCC'>Maternal</th>";
}

echo "</tr>";


$sqlt=mysql_query("select * from tallaje_hist where RutFun='".$rutfun."' and Maternal ='3' ORDER BY IDProducto  ");
while($rowt=mysql_fetch_array($sqlt))
{

echo "<tr class='modo2'>";
	$sqlp=mysql_query("select * from prenda where ID ='".$rowt['IDProducto']."'");
	while($rowp=mysql_fetch_array($sqlp))
	{




	echo "<td>&nbsp;".$rowp['Modelo']."</td><td>&nbsp;".$rowt['TallaFinal']."</td><td>&nbsp;".$rowt['Largo']."</td></tr>";
	if(!empty($maternal))
	{
		echo "<td>".$filas['Maternal']."</td>";
	}
	
	}

}
?>
</table>
<br><br><br>
<?
if($guia>0)
{
?>  
<div align="center">
            <p><font color="#003366" size=5>Tu uniforme esta en proceso de despacho, una vez recibido debes ir al menu "Revisa Tu Despacho"</font></p>
			<p><font color="#003366" size=5>para continuar con el proceso</font></p>
            <p>
</div>

              <?
}
else
{
?>
            </a></p>
             <p><font color="#003366" size=5>Tu uniforme se encuentra en proceso de confecci&oacute;n,</font></p>
            <p><font color="#003366" size="5">por lo tanto no podr&aacute;s realizar cambios de talla en esta etapa.</font></p>
    
<?
}
?>
</body>
<div align="center">
<?
include'pie.php';
?>
</div>
</html>
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>