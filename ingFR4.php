<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if( $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4 or $_SESSION["k_rol"]==3)
{
include 'conexion.php';
include 'm4a.php';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<head>

<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />

<title>Formulario</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>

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

<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>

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
            margin-left:10px;
    		
            }
</style>
<html>
<head>
</head>
<body class="body">
<center>
<?

$sql4="Select * From negocio ";
$result4=mysql_query($sql4);
?>




<form action="ingFb.php?n=x" name="frmDatos" id="frmDatos" method="post">
  <h2 align="left"><font face="Calibri">1- Seleccione Segmento:</font></h2>
  <div align="left"><br>
      <select name="users" onChange="showUser(this.value)">
        <option value="">Seleccionar Segmento:</option>
        <?
while ($row4=mysql_fetch_array($result4))
{ 
  echo '<option value="'.$row4["ID"].'">'.$row4["Nombre"]; 

  }
?>
      </select>
    <br>
  </div>


<div align="left">
<?
$sql="SELECT * FROM sucursal  ORDER BY Region, Comuna, Direccion";
$result = mysql_query($sql);
echo "<br> <div align='left'><h2><font face='Calibri'>2- Seleccione Sucursal:</font></h2></div><br>";


echo '<select name="sucu" >';
echo "<option value=''>Seleccionar</option>";
while($row = mysql_fetch_array($result))
  {
// echo "<option value = '".$row['Codigo']."' >" .$row['Direccion']." , ". $row['Comuna'];  }
 
  echo "<option value = '".$row['Codigo']."' >".$row['Nombre']." , " .$row['SucursalR']." , ". $row['Direccion'];  
  
  } 
 
echo "</select>";  
?>
<br />
</div>

<p>&nbsp;</p>
<h2 align="left"><font face="Calibri">Datos del Funcionario :</font></h2>
<br>
</p>
<table width="714" align="left">
<!--<input type="text" name="ruttt" id="rutF">-->
<tr>
<td width="195" height="23"><b>
<font face="Calibri">Nombre(*)</font>
</b></td>
<td width="195">
<b><font face="Calibri">Apellido Paterno(*)</font></b></td>
<td width="199">
<b><font face="Calibri"><b>Apellido Materno(*)</font></b></td>
<td width="101">
<b><font face="Calibri">Sexo(*)</font></b></td>
</tr>
<tr>
<td height="29">
<input name="nomFun" type="text" id="nombre" size="30"></td>
<td>
<input name="appFun" type="text" id="apellidoP" size="30"></td>
<td>
<input name="apmFun" type="text" id="apellidoM" size="30"></td>
<td><select name="Sexo">
    <option value="DAMA">DAMA</option>
    <option value="VARON">VARON</option>
  </select>
</td>

<td width="10">
</tr>

<tr>
<td height="28">
<b><font face="Calibri">Rut (*) </font></b>ej: 06830147-K</td>
<td>
<b><font face="Calibri">Telefono</font></b></td>
<td>
<b><font face="Calibri">Email</font></b></td>
<td>&nbsp;</td>
<tr>
<td height="34">
<input name="rutFun" type="text" id="rut8" size="30"></td>
<td>
<input name="fonoFun" type="text" id="telefono" size="30"></td>
<td>
<input name="emailFun" type="text" id="mail" size="30"></td>
<td>
  <div id="txtHint" align="left">
<!-- <b>Seleccione Segmento</b> -->
</div>
</td>

</tr>
</table>
 <p><br>
 </p>
 <p>&nbsp;</p>
 <table width="241" align="center">
<tr>
<td width="587" align="center"><font face="Calibri"><b>Recuerde completar todos los campos antes de continuar</b></font></td>
</tr>
<tr>
<td height="42" colspan="3" align="center"><input type="submit" name="submit" value="Continuar" class="btnIngresa" /></td>
</tr>
</table>
</form>
</center>

<br><br><br><br><br><br>
<?

	include'pie.php';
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