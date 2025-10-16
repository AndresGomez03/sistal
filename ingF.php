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
            .btnIngresa
            {
            background: url(/img/continuar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 30px;
	    width: 90px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
             
            
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:10px;
    		
            }
                      
.Estilo1 {font-family: Candara}
.Estilo2 {font-family: "Candara"}
.Estilo3 {
	font-family: "Candara";
	font-weight: bold;
}
.Estilo4 {font-family: "Candara"}
</style>

<html>
<head>
</head>
<body class="body">
<center>
<?
include 'cabecera2.php'; 
echo "<br><br>";


if(!empty($_POST["nombre"]))
{
	$nombre = $_POST["nombre"];
}
else if(!empty($_GET["nombre"]))
{
	$nombre = $_GET["nombre"];
}

if(!empty($_POST["users"]))
{
	$segmento = $_POST["users"];
}
else if(!empty($_GET["users"]))
{
	$segmento = $_GET["users"];
}
  
  
include 'conexion.php';
$sql4="Select * From negocio where IDCliente ='0'";
$result4=mysql_query($sql4);
?>


<form action="ingF.php?users=<? echo $segmento;?>&nombre=<? echo $nombre;?>" name="frmN" id="frmN" method="post">
<div align="left">
  <table> 
  <tr> 
  	<td><img src="/img/num1.jpg">  	</td>
  	<td>&nbsp;</td>
  	<td>
		<h2 align="left" class="Estilo2">	<font  color="#00568F">Seleccione segmento de uniforme al que pertenece:</font></h2>  	</td>
  </tr>
  <tr>
  <td></td>
   <td></td>
   <td>
 
      <select name="users"  onchange="this.form.submit()">
        <option value="">Seleccionar Segmento:</option>
        
        <?
		
while ($row4=mysql_fetch_array($result4))
{ 
  if($segmento==$row4["ID"])
  {
	echo '<option selected="true" value="'.$row4["ID"].'">'.$row4["Nombre"]; 
  }else
  {
	echo '<option value="'.$row4["ID"].'">'.$row4["Nombre"]; 
  }
  
}
?>
      </select>  
   </td>
  </tr>
  </table>
  
</div>

<br>
<div align="left">

</form>


<form action="ingF.php?users=<? echo $segmento;?>&nombre=<? echo $nombre;?>" name="frmC" id="frmC" method="post">
<?
$sqlc="SELECT distinct Comuna  FROM sucursal  ORDER BY Comuna";
$resultc = mysql_query($sqlc);
?>
<div align='left'>
<table>
<tr>
	<td>
	<img src='/img/num2.jpg'>
	</td>
	<td>&nbsp;</td>
	<td>
	<h2 class="Estilo2"> <font  color='#00568F'>Seleccione ciudad o comuna donde trabaja:</font></h2>	</td>
</tr>
<tr>
	<td></td>
	<td></td>
	<td>
	<?
	
	echo '<select name="nombre" onchange="this.form.submit()">';
	echo "<option value=''>Seleccionar sucursal</option>";
	while($rowc = mysql_fetch_array($resultc))
	{		  
	  if($nombre==$rowc['Comuna']){
		echo "<option selected='true' value = '".$rowc['Comuna']."' >". $rowc['Comuna']."" ;	  
	  }else
	  {
		echo "<option value = '".$rowc['Comuna']."' >". $rowc['Comuna']."";	  
	  }
	}	 
	echo "</select>";  
	?>
	</td>
</tr>
</form>

<form action="ingFb.php?n=x" name="frmDatos" id="frmDatos" method="post">

<?
$sql="SELECT * FROM sucursal where Comuna = '".$_POST["nombre"]."'  ORDER BY Comuna, Nombre, Direccion, Region";
$result = mysql_query($sql);
?>
<tr>
	<td>
	</td>
	<td>&nbsp;</td>
	<td>
	<h2 class="Estilo2"> <font face='Candara' color='#00568F'>Seleccione la dirección donde trabaja:</font></h2>	</td>
</tr>
<tr>
	<td></td>
	<td></td>
	<td>
	<?
	echo '<select name="sucu" >';
	echo "<option value=''>Seleccionar direcci&oacute;n de tu sucursal</option>";
	while($row = mysql_fetch_array($result))
	  {
	// echo "<option value = '".$row['Codigo']."' >" .$row['Direccion']." , ". $row['Comuna'];  }
	 
	  echo "<option value = '".$row['Codigo']."' > " .$row['Nombre']." /// ".$row['Direccion'] ;
	  
	  } 
	 
	echo "</select>";  
	?>
	</td>
</tr>
<table>


<td>&nbsp;</td>
<table>
<td>
	<img src="/img/num3.jpg"> 
</td>
<td>&nbsp;</td>
<td>
	<h2 align="left" class="Estilo2"><font  color="#00568F">Informaci&oacute;n personal:</font></h2></td>
</tr>

<tr>
	<td></td>
	<td></td>
	<td>
	
<table width="914" align="left">
  <!--<input type="text" name="ruttt" id="rutF">-->
  <tr>
    <td width="300" height="23"><span class="Estilo3"> <font  color="#00568F" size="+1">Nombre</font></span></td>
    <td width="288"><span class="Estilo3"><font  color="#00568F" size="+1">Apellido Paterno</font></span></td>
    <td width="288"><span class="Estilo3"><font color="#00568F" size="+1"><b>Apellido Materno</font></span></td>
    <td width="91"><span class="Estilo3"><font color="#00568F" size="+1">Genero</font></span></td>
  </tr>
  <tr>
    <td height="29"><input name="nomFun" type="text" id="nombre" size="40"></td>
    <td><input name="appFun" type="text" id="apellidoP" size="40"></td>
    <td><input name="apmFun" type="text" id="apellidoM" size="40"></td>
    
	<td colspan="2">
	
	<?
if($segmento=="4" or $segmento=="7" )
{
?>
<select name="Sexo">
      <option value="DAMA">FEMENINO</option>
    </select>
<?
}
?>

<?
if($segmento=="2" or $segmento=="3" or $segmento=="6" )
{
?>
<select name="Sexo">
      <option value="VARON">MASCULINO</option>
    </select>
<?
}
?>
	
	</td>
	
  </tr>
  <tr>
    <td><span class="Estilo4"><b><font color="#00568F" size="+1">Rut</font></b></span></td>
    <td><span class="Estilo4"><b><font color="#00568F" size="+1">Tel&eacute;fono</font></b></span></td>
    <td><span class="Estilo4"><b><font color="#00568F" size="+1">Email</font></b></span></td>
    <td>&nbsp;</td>
  <tr>
    <td height="34"><input name="rutFun" type="text" id="rut8" size="40"></td>
    <td><input name="fonoFun" type="text" id="telefono" size="40"></td>
    <td><input name="emailFun" type="text" id="mail" size="40"></td>
    
	
	<td>
	
		
<?
if($segmento=="1" or $segmento=="7" )
{
?>
<select name="cargoFun">
<option value="">Seleccionar Red</option>
<option value="RED CHILE">RED CHILE</option>
<option value="RED EDWARDS">RED EDWARDS</option>
</select>
<?
}
?>
	
	<div id="txtHint" align="left">
      <!-- <b>Seleccione Segmento</b>  -->
    </div></td>
  </tr>
  <tr>
    <td height="34" colspan="3"><div align="right" class="Estilo4"><font  color="#00568F" size="+1"><b>Recuerda completar todos los campos antes de continuar</b></font></div></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="45"><div align="right"></div></td>
    <td><div align="right"></div></td>
    <td>
      <div align="right">
        <input type="submit" name="submit" value="Continuar" class="btnIngresa" />
        </div></td>
    <td><div align="right"></div></td>
  </tr>
  <tr>
    <td height="34" colspan="4"><div align="center"><span class="Estilo1">
    
    </span></div></td>
    </tr>
</table>
<p align="left">&nbsp;</p>
	
	</td>
</tr>

</table>
<br>
<?

$sql2="SELECT * FROM negocio WHERE ID = '".$segmento."' ";
$result2 = mysql_query($sql2);


while($row2 = mysql_fetch_array($result2))
{
	  echo " <input name='rfan' type='hidden' value= ".$row2["Nombre"].">";
	  echo " <input name='rut' type='hidden' value= ".$row2["Nombre"].">";
	  echo " <input name='giro' type='hidden' value= ".$row2["Nombre"].">";
	  echo " <input name='dire' type='hidden' value= ".$row2["Nombre"].">";
	  echo " <input name='rsoc' type='hidden' value= ".$row2["Nombre"].">";
	  echo " <input name='idE' type='hidden' value= ".$row2["ID"].">";
	  echo " <input name='idNeg' type='hidden' value= ".$row2["ID"].">";
      echo " <input name='segmento' type='hidden' value= ".$row2["ID"].">";
	
}
?>

</form>

</center>

</body>
</html>
 
 