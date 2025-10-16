<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2)
  {
?>

<? include ('m1.php'); 
include ('conexion.php'); 

$idNegocio = $_GET['emp'];

?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>

<script type="text/javascript">
function showUser(str)
{
if (str=="")
  {
  document.getElementById("txtHint").innerHTML="";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }

else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }

xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("txtHint").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","ingFa.php?q="+str,true);
xmlhttp.send();
}
</script>


<TITLE>INGRESAR MODELO</TITLE>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<div align="center"  >
<form id="formP" name="formP" method="post" action="ingresar_prenda1.php">
	
<table border="00" cellpadding="00" cellspacing="00"  class="tabla1">
<tr  class="modo2">
<td colspan="2" align="center">
<strong>INGRESAR MODELO</strong>
</td>
</tr>


<tr  class="modo1">
<td align="center">
Modelo (*)
</td>
<td >


<?
echo '<input name="negocio"  id="negocio" type="hidden"  value="'.$idNegocio.'">';
?>


<input name="modelo"  id="modelo" type="text"  size="50">



</td>
</tr>
     
<tr  class="modo1">
<td align="center">
Descripcion (*)
</td>
<td >
<select name="descripcion">';
<option value="AMBO">AMBO</option>';
<option value="BLUSA">BLUSA</option>';
<option value="BLAZER">BLAZER</option>';
<option value="BUZO">BUZO</option>';
<option value="CALCETIN">CALCETIN</option>';
<option value="CAMISA">CAMISA</option>';
<option value="CASACA">CASACA</option>';
<option value="CHAQUETON">CHAQUETON</option>';
<option value="CORBATA">CORBATA</option>';
<option value="GILETE">GILETE</option>';
<option value="GORRA">GORRA</option>';
<option value="FALDA">FALDA</option>';
<option value="PANTALON">PANTALON</option>';
<option value="PARCA">PARCA</option>';
<option value="POLERA">POLERA</option>';
<option value="SHORT">SHORT</option>';
<option value="SWEATER">SWEATER</option>';
<option value="TRAJE">TRAJE</option>';
<option value="VESTON">VESTON</option>';
<option value="ZAPATOS">ZAPATOS</option>';
<option value="ZAPATILLAS">ZAPATILLAS</option>';
</select>
</td>
</tr>

<tr  class="modo1">
<td align="center">
Cantidad
</td>
<td >
<input name="cantidad" type="text" id="cantidad" size="50">
</td>
</tr>

<tr  class="modo1">
<td align="center">
Temporada
</td>
<td >
<select name="IDTemp">';
<option value="1">INVIERNO 2015</option>';
<option value="2">VERANO 2015</option>';
<option value="3">INVIERNO 2016</option>';
<option value="4">VERANO 2016</option>';
</select>
</td>
</tr>

<tr  class="modo1">
<td align="center">
Precio Venta
</td>
<td >
<input name="precioventa" type="text" id="precioventa" size="50">
</td>
</tr>


<tr  class="modo1">
<td align="center">
Tipo Talla
</td>
<td >
<select name="tipo">';
<option value="INTERMEDIA">INTERMEDIA</option>';
<option value="ESTATURA">ESTATURA</option>';
<option value="CONTINUA">CONTINUA</option>';
<option value="LETRAS">LETRAS</option>';
<option value="SINTALLA">SINTALLA</option>';
<option value="CAMISA">CAMISA</option>';
<option value="CENTIMETRO">CENTIMETRO</option>';
<option value="CALZADO">CALZADO</option>';
</select>
</td>
</tr>

<tr  class="modo1">
<td align="center">
Genero
</td>

<td >
<select name="genero">';
<option value="DAMA">DAMA</option>';
<option value="VARON">VARON</option>';
</select>
</td>
</tr>

<tr  class="modo1">
<td align="center">
Largo Esp
</td>

<td >
<select name="ubicacion">';
<option value="ARRIBAMC">SIN LARGO MANGA</option>';
<option value="ARRIBA">CON LARGO MANGA</option>';
<option value="NEUTRO">SIN LARGO</option>';
<option value="ABAJOP">LARGO PANTALON</option>';
<option value="ABAJOF">LARGO FALDA</option>';
</select>
</td>

<tr  class="modo1">
<td align="center">
Anno
</td>
<td >
<input name="Anno" type="text" id="cantidad" size="10">
</td>
</tr>


</tr>

</table>

  <input name="enviar" type="submit"  value="Enviar">
		
</form>
   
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