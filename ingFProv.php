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
xmlhttp.open("GET","ingFProva.php?q="+str,true);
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
                      
.Estilo1 {font-family: Calibri}
</style>

<html>
<head>
</head>
<body class="body">
<center>
<?
include 'cabecera2.php'; 
echo "<br><br>";

include 'conexion.php';

$emp = $_GET["emp"];
$rt = $_GET["rt"];

if(!empty($rt))
{
	if(strlen($rt)<10)
	{
		$rt = "0".$rt;
	}
}


$sql4="Select * From negocio where ID= ".$emp."";
$result4=mysql_query($sql4);


?>

<form action="ingFProvb.php?n=x" name="frmDatos" id="frmDatos" method="post">
<div align="left">
  <table> 
  <tr> 
  	<td><img src="/img/num1.jpg">  	</td>
  	<td>&nbsp;</td>
  	<td>
		<h2 align="left"><font face="Calibri"  color="#333333">	Seleccione segmento de uniforme al que pertenece:</font></h2>  		
  	</td>
  </tr>
  <tr>
  <td></td>
   <td></td>
   <td>
 
      <select name="users" onChange="showUser(this.value)">
        <option value="">Seleccionar Segmento:</option>
        
        <?
		
while ($row4=mysql_fetch_array($result4))
{ 
	if($row4["ID"]!=$emp){
		echo '<option value="'.$row4["ID"].'">'.$row4["Nombre"]; 
	}else
	{
		echo '<option value="'.$row4["ID"].'" selected>'.$row4["Nombre"]; 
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


<?

$sql="SELECT * FROM sucursal  ORDER BY Comuna, Direccion, Region";
$result = mysql_query($sql);

?>
<div align='left'>
<table>
<tr>
	<td>
	<img src='/img/num2.jpg'>
	</td>
	<td>&nbsp;</td>
	<td>
	<h2><font face='Calibri'  color='#333333'> Seleccione sucursal:</font></h2>
	</td>
</tr>
<tr>
	<td></td>
	<td></td>
	<td>
	<?
	echo '<select name="sucu" >';
	echo "<option value=''>Seleccionar</option>";
	while($row = mysql_fetch_array($result))
	  {
	// echo "<option value = '".$row['Codigo']."' >" .$row['Direccion']." , ". $row['Comuna'];  }
	 
	  echo "<option value = '".$row['Codigo']."' >".$row['Comuna']." , " .$row['Direccion']." , ". $row['Region'];  
	  
	  } 
	 
	echo "</select>";  
	?>
	</td>
</tr>
<table>

</div>




<p>&nbsp;</p>

<table>
<td>
	<img src="/img/num3.jpg"> 
</td>
<td>&nbsp;</td>
<td>
	<h2 align="left"><font face="Calibri"  color="#333333">Informaci&oacute;n personal:</font></h2>
</td>
</tr>

<tr>
	<td></td>
	<td></td>
	<td>
	<p align="left">&nbsp;</p>
<table width="914" align="left">
  <!--<input type="text" name="ruttt" id="rutF">-->
  <tr>
    <td width="300" height="23"><b> <font face="Calibri"  color="#333333" size="+1">Nombre</font></b></td>
    <td width="288"><b><font face="Calibri"  color="#333333" size="+1">Apellido Paterno</font></b></td>
    <td width="288"><b><font face="Calibri" color="#333333" size="+1"><b>Apellido Materno</font></b></td>
    <td width="91"><b><font face="Calibri" color="#333333" size="+1">Genero</font></b></td>
  </tr>
  <tr>
    <td height="29"><input name="nomFun" type="text" id="nombre" size="40"></td>
    <td><input name="appFun" type="text" id="apellidoP" size="40"></td>
    <td><input name="apmFun" type="text" id="apellidoM" size="40"></td>
    <td colspan="2"><select name="Sexo">
      <option value="DAMA">FEMENINO</option>
      <option value="VARON">MASCULINO</option>
    </select></td>
  </tr>
  <tr>
    <td><b><font face="Calibri" color="#333333" size="+1">Rut  </font></b>ej: 06830147-K</td>
    <td><b><font face="Calibri" color="#333333" size="+1">Tel&eacute;fono</font></b></td>
    <td><b><font face="Calibri" color="#333333" size="+1">Email</font></b></td>
    <td>&nbsp;</td>
  <tr>
    <td height="34"><input name="rutFun" type="text" id="rut8" size="40" value="<? echo $rt;?>"></td>
    <td><input name="fonoFun" type="text" id="telefono" size="40"></td>
    <td><input name="emailFun" type="text" id="mail" size="40"></td>
    <td>
	<!--<div id="txtHint" align="left">      
    </div>-->
		
<?

	if($emp=="1" or $emp=="7" )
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
	</td>
  </tr>
  <tr>
    <td height="34" colspan="3"><div align="right"><font face="Calibri"  color="#333333" size="+1"><b>Recuerda completar todos los campos antes de continuar</b></font></div></td>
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

</form>

</center>

</body>
</html>
 
 