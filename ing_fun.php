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


<html>
<head>  
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Formulario Ingreso</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>   
<script type="text/javascript">
$(function(){
		$("#rut8").mask("99999999-*");
	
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
<style type="text/css">
<!--
.Estilo2 {color: #FF0000}
-->
</style>
</head>
<body>
<center>
<?


include 'conexion.php';

$idNegocio = $_GET['emp'];

$sql4="Select * From empresa where IDNegocio = ".$idNegocio."";
$result4=mysql_query($sql4);
?>

<form>
 <h2>1- Seleccione Empresa</h2><br>

<select name="users" onChange="showUser(this.value)">
<option value="">Seleccionar Empresa:</option>
<?
while ($row4=mysql_fetch_array($result4))
{ 
  echo '<option value="'.$row4["ID"].'">'.$row4["RFantasia"]; 

  }
?>
</select><br>
</form>


<form action="ing_fun1.php" name="frmDatos" id="frmDatos" method="post"> 
<div id="txtHint">
<!-- <b>Seleccione Empresa a la que pertenece</b> -->
</div>
<br>
 <table>
<!--<input type="text" name="ruttt" id="rutF">-->
<td colspan="5" align="center"  bgcolor="#CCCCCC">
<strong>Informacion personal</strong>
</td>
</tr>
<tr>
<td><b>
Nombre(*)
</b></td>
<td>
<b>Apellido Paterno(*)</b>
</td>
<td>
<b>Apellido Materno(*)</b>
</td>
<td>
<b>Sexo(*)</b>
</td>

</tr>
<tr>
<td>
<input name="nomFun" type="text" id="nombre" size="30">
</td>
<td>
<input name="appFun" type="text" id="apellidoP" size="30">
</td>
<td>
<input name="apmFun" type="text" id="apellidoM" size="30">
</td>
<td>
<select name="Sexo">';
<option value="DAMA">DAMA</option>';
<option value="VARON">VARON</option>';
</select>

</td>

</td>
</tr>

<tr>
<td>
<b>Rut (*) </b>ej: 06830147-K
</td>
<td>
<b>Telefono</b>
</td>
<td>
<b>Email</b>
</td>
</tr>

<tr>
<td>
<input name="rutFun" type="text" id="rut8" size="30">
</td>
<td>
<input name="fonoFun" type="text" id="telefono" size="30">
</td>
<td>
<input name="emailFun" type="text" id="mail" size="30">
</td>
</tr>

</table><br>

<table width="400" align="center">
<tr>
<td align="center"> <span class="Estilo2"><b>Recuerde completar todos los campos antes de continuar</b></span><br></td>
</tr>
<tr>
<td align="center"><input type="submit" name="submit" value="Continuar" /></td>
</tr>
</table>


</form>


</center>

</body>
</html> 

<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>