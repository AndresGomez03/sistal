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
include 'conexion.php';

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

<TITLE>INGRESAR SUCURSAL</TITLE>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<div align="center"  >

<form id="form1" name="form1" method="post" action="ingresar_sucursal1.php">
 

<input name="idNeg"  type="hidden"  value="<? echo $idNegocio ; ?>">
	
<table border="00" cellpadding="00" cellspacing="00"  class="tabla1">
	<tr  class="modo2">
<td colspan="2" align="center">
<strong>INGRESAR SUCURSAL</strong>

</td>
</tr>

<tr  class="modo1">
<td align="center">
Empresa
</td>

<td >


<select name="idempresa" >
<option value="">Seleccionar Empresa:</option>
<?
               
	     $sql4="Select ID, RSocial From empresa where IDNegocio = ".$idNegocio." ";
		$result4=mysql_query($sql4);

		while ($row4=mysql_fetch_array($result4))
		{   
			//if($row4["ID"] == $emp)
			//{		
			//echo '<option selected="True" value="'.$row4["ID"].'">'.$row4["RSocial"];   
			
			//}else
			//{
			echo '<option value="'.$row4["ID"].'">'.$row4["RSocial"];   
			//}
				
		}
	?>
</select><br>

</td>
</tr>

<tr  class="modo1">
<td align="center">
Nombre (*)
</td>
<td >
<input name="nombre" type="text"  size="50">
</td>
</tr>

<tr  class="modo1">
<td align="center">
Direccion (*)
</td>
<td >
<input name="direccion"  id="direccion" type="text"  size="50">
</td>
</tr>
     
<tr  class="modo1">
<td align="center">
Comuna (*)
</td>
<td >
<input name="comuna" type="text" id="comuna" size="50"></td>
</td>
</tr>


<tr  class="modo1">
<td align="center">
Region
</td>
<td >

<select name="region" >
<option value="01 REGION DE TARAPACA">01 REGION DE TARAPACA</option>
<option value="15 REGION ARICA Y PARINACOTA">15 REGION ARICA Y PARINACOTA </option>
<option value="02 REGION DE ANTOFAGASTA">02 REGION DE ANTOFAGASTA</option>
<option value="03 REGION DE ATACAMA">03 REGION DE ATACAMA</option>
<option value="04 REGION DE COQUIMBO">04 REGION DE COQUIMBO</option>
<option value="05 REGION DE VALPARAISO">05 REGION DE VALPARAISO</option>
<option value="REGION METROPOLITANA">REGION METROPOLITANA</option>
<option value="06 REGION LIB. B. O HIGGINS">06 REGION LIB. B. O HIGGINS</option>
<option value="07 REGION DEL MAULE">07 REGION DEL MAULE</option>
<option value="08 REGION DEL BIOBIO">08 REGION DEL BIOBIO</option>
<option value="09 REGION DE LA ARAUCANIA">09 REGION DE LA ARAUCANIA</option>
<option value="10 REGION DE LOS LAGOS">10 REGION DE LOS LAGOS </option>
<option value="11 REGION DE AYSEN">11 REGION DE AYSEN </option>
<option value="12 REGION MAGALLANES Y ANT.">12 REGION MAGALLANES Y ANT. </option>
<option value="14 REGION DE LOS RIOS">14 REGION DE LOS RIOS </option>
</select>






</td>
</tr>

<tr  class="modo1">
<td align="center">
Telefono
</td>
<td >
<input name="telefono" type="text" id="telefono" size="50">
</td>
</tr>

<tr  class="modo1">
<td align="center">
Email
</td>

<td >
<input name="email" type="text" id="email" size="50">
</td>
</tr>

<tr  class="modo1">
<td align="center">
Encargado
</td>

<td >
<input name="encargado" type="text" id="encargado" size="50">
</td>
</tr>



</table>



        <input name="enviar" type="submit"  id="enviar" value="Enviar">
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