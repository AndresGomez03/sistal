<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2)
  {
?>


<? include ('m1.php'); ?>
<? include ('conexion.php'); 

$emp = $_GET['emp']; 

?>

<? //include ('menuAdmin.php'); ?>



<html xmlns="http://www.w3.org/1999/xhtml">
<head>


<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>



<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />


<TITLE>INGRESAR EMPRESA</TITLE>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>



<table>
<tr>
<td>

</td>
<td></td>
</tr>
</table>


<?
$idNegocio = $_GET['emp'];
?>

<div align="center"  >

<form id="form1" name="form1" method="post" action="ingresar_empresa1.php">
 

<table border="00" cellpadding="00" cellspacing="00"   class="tabla1">
<tr  class="modo2">
<td colspan="2" align="center">
<strong>INGRESAR EMPRESA</strong>
</td>
</tr>



<tr  class="modo1">
<td align="center">
Rut (*)
</td>
<td >
<input name="rut"  id="rut" type="text"  size="50">


</td>
</tr>

<tr  class="modo1">
<td align="center">
Nombre o Razon Social (*)
</td>
<td >
<input name="nombre" type="text" size="50">
</td>
</tr>


<tr  class="modo1">
<td align="center">
Razon Fantasía
</td>
<td >
<input name="rfantasia" type="text" size="50">
</td>
</tr>



<tr  class="modo1">
<td align="center">
Nombre o Razon Social (*)
</td>
<td >
<input name="nombre" type="text" size="50">
</td>
</tr>




<tr  class="modo1">
<td align="center">
Direccion
</td>
<td >
<input name="direccion" type="text" id="direccion" size="50">
</td>
</tr>


<tr  class="modo1">
<td align="center">
Giro
</td>
<td >
<input name="giro" type="text" id="giro" size="50">
</td>
</tr>




<tr  class="modo1">
<td align="center">
Contacto
</td>

<td >
<input name="contacto" type="text" id="contacto" size="50">
</td>
</tr>


<?
echo '<input name="idneg"  type="hidden"  value="'.$emp.'" >';
?>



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