<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<style type="text/css">
<!--
.Estilo8 {font-size: 10px; }
.Estilo11 {font-size: 12px}
.Estilo12 {font-size: 9px}
-->
</style>

<script>
    $(document).ready(function(){
        $('#mySelect').change(function(){
            myform.submit();
        });
    });
</script>

<script>
    $(document).ready(function(){
        $('#mySelect').change(function(){
            myform2.submit();
        });
    });
</script>

<?
include 'cabeceraf.php'; 
echo "<br><br>";

include 'conexion.php';


$emp =  $_GET["emp"];
if(!empty($_GET["emp"]))
{
$emp = $_GET["emp"];
}
if(!empty($_POST["emp"]))
{
$emp=  $_POST["emp"];
}


if(!empty($_GET["idEmp"]))
{
$idEmp = $_GET["idEmp"];
}
if(!empty($_POST["idEmp"]))
{
$idEmp=  $_POST["idEmp"];
}else{
$idEmp= "";
}


if(!empty($_GET["guia"]))
{
$guia = $_GET["guia"];
}
if(!empty($_POST["guia"]))
{
$guia=  $_POST["guia"];
}


//$guia =  $_POST["guia"];

//echo "idEmp= ".$idEmp."<br />";



if(!empty($guia))
{
$cguia = " and Guia = ".$guia."";
}


$criterio = "WHERE Estado != 'PENDIENTE' ".$cguia." and IDNegocio = ".$emp."";
$sql="SELECT * FROM funcionarios ".$criterio;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
if($row = mysql_fetch_array($res))
{



}


$sqlNegocio = mysql_query("SELECT * FROM negocio WHERE ID = ".$emp." ");
if($filaNegocio = mysql_fetch_array($sqlNegocio))
{
	$Nombre = $filaNegocio['Nombre'];
	$FechaInicio = $filaNegocio['FechaInicio'];
	$Telefono = $filaNegocio['Telefono'];
	$Contacto = $filaNegocio['Contacto'];
	$Email = $filaNegocio['Email'];
	
}


?>

</head>

<body>
<?
if(!empty($idEmp))
{
	
	$sqlEmpresa = mysql_query("SELECT * FROM empresa WHERE ID = ".$idEmp." ");
	if($fEmp = mysql_fetch_array($sqlEmpresa))
	{
		$RFantasia = $fEmp['RFantasia'];
		$Direccion  = $fEmp['Direccion'];
		$Telefono = $fEmp['Telefono'];
		$Contacto = $fEmp['Contacto'];
		$Rut = $fEmp['Rut'];
		
	}

}
?>

<table width="847" border='1' align='center' cellpadding='0' cellspacing='1' bordercolor="#FFFFFF" bgcolor="#FFFFFF">
  <!--<tr><td colspan='2'><hr noshade></td></tr>-->
  <tr bordercolor="#FFFFFF" bgcolor="#FFFFFF">
    <td width="150" height="21" align="left" valign="top"><div align="right"></div></td>
    <td width="151" align="left" valign="top"><div align="right"></div></td>
    <td width="146" align="left" valign="top"><div align="right">

	  
<?
echo '<form method="post" action="guiadespacho.php?emp='.$emp.'&idEmp='.$idEmp.'&guia="'.$guia.' name="myform2">    ';
?>
	  
<input type="hidden" name ="guia" value="<? echo $guia; ?>" />	  
<select name="idEmp"  onchange="myform2.submit();">
<option value="">Seleccione Empresa:</option>
<?

$sqlT="SELECT * FROM empresa where IDNegocio = ".$emp." ";	
$resE = mysql_query($sqlT);
while ($rowE=mysql_fetch_array($resE))
{ 

   if($idEmp == $rowE["ID"] )
   {
	  echo '<option value="'.$rowE["ID"].'" selected = "true">'.$rowE["RFantasia"]."</option>";   
   }else{
  	  echo '<option value="'.$rowE["ID"].'" >'.$rowE["RFantasia"]."</option>";    
   }   
}

?>
</select>	  
	  
</form>	  
    
	  
    </div>
    </td>
    <td width="98" align="left" valign="top"><div align="right">


	
<?
echo '<form method="post" action="guiadespacho.php?emp='.$emp.'&idEmp='.$idEmp.'&guia="'.$guia.' name="myform">    ';
?>		
<input type="hidden" name ="idEmp" value="<? echo $idEmp; ?>" />
<select name="guia"  onchange="myform.submit();">
<option value="">Guia:</option>
<?

$sqlT="SELECT distinct Guia FROM funcionarios ";	
$resT = mysql_query($sqlT);
while ($row4=mysql_fetch_array($resT))
{ 

   if($guia == $row4["Guia"] )
   {
	  echo '<option value="'.$row4["Guia"].'" selected = "true">'.$row4["Guia"];   
   }else{
  	  echo '<option value="'.$row4["Guia"].'">'.$row4["Guia"]; 
   }
}
?>
</select> 
</form>	 

    </div></td>
  </tr>
</table>


<p class="Estilo12">&nbsp;</p>
<p class="Estilo12">&nbsp;</p>
<p class="Estilo12">&nbsp;</p>
<table width="809" border='1' align='center' cellpadding='0' cellspacing='1' bordercolor="#FFFFFF" bgcolor="#FFFFFF">
  <!--<tr><td colspan='2'><hr noshade></td></tr>-->
  <tr bordercolor="#FFFFFF" bgcolor="#FFFFFF">
    <td width="150" align="left" valign="top"><? echo "Guia: ".$guia."<br />";   ?>   <div align="right"></div></td>
    <td width="151" align="left" valign="top"><div align="right">dia</div></td>
    <td width="146" align="left" valign="top">      <div align="center">mes</div></td><td width="98" align="left" valign="top"><div align="right">a&ntilde;o</div></td>
  </tr>
</table>
<table width="653" border='1' align='center' cellpadding='0' cellspacing='1' bordercolor="#FFFFFF" bgcolor="#FFFFFF">
  <!--<tr><td colspan='2'><hr noshade></td></tr>-->
  <tr bordercolor="#FFFFFF" bgcolor="#FFFFFF">
    <td width="519" height="19" align="left" valign="top"><div align="left" class="Estilo8">RAZON SOCIAL = <? echo $RFantasia ; ?></div></td>
    <td width="94" align="left" valign="top"><div align="right" class="Estilo8"> 
      <div align="left">RUT : <? echo $Rut; ?></div>
    </div></td>
  </tr>
  <tr bordercolor="#FFFFFF" bgcolor="#FFFFFF">
    <td height="19" align="left" valign="top"><span class="Estilo8">DIRECCION : <? echo $Direccion; ?></span></td>
    <td align="left" valign="top"><div align="right" class="Estilo8">
      <div align="left">COMUNA</div>
    </div></td>
  </tr>
  <tr bordercolor="#FFFFFF" bgcolor="#FFFFFF">
    <td align="left" valign="top"><span class="Estilo8">GIRO</span></td>
    <td align="left" valign="top"><div align="left"></div></td>
  </tr>
</table>
<p class="Estilo11">&nbsp;</p>
<table width="831" border='1' align='center' cellpadding='0' cellspacing='1' bordercolor="#FFFFFF" bgcolor="#FFFFFF">
  <!--<tr><td colspan='2'><hr noshade></td></tr>-->
  <tr bordercolor="#FFFFFF" bgcolor="#FFFFFF">
    <td width="57" align="left" valign="top"><div align="right" class="Estilo11">
      <div align="left">SET</div>
    </div></td>
    <td width="67" align="left" valign="top"><div align="right" class="Estilo11">
      <div align="left">VARIOS</div>
    </div></td>
    <td width="84" align="left" valign="top"><div align="right" class="Estilo11">
      <div align="left">CANT</div>
    </div></td>
    <td width="486" align="left" valign="top"><div align="left" class="Estilo11">GLOSA REFERENCIA </div></td>
    <td width="119" align="left" valign="top"><div align="left" class="Estilo11">NETO</div></td>
  </tr>
</table>
<p>&nbsp;</p>
<table width="308" height="34" border='1' align='center' cellpadding='0' cellspacing='1' bordercolor="#FFFFFF" bgcolor="#FFFFFF">
  <!--<tr><td colspan='2'><hr noshade></td></tr>-->
  <tr bordercolor="#FFFFFF" bgcolor="#FFFFFF">
    <td width="302" align="left" valign="top"><div align="right" class="Estilo8">
      <div align="center" class="Estilo11">MAS 19% I.V.A.</div>
    </div></td>
  </tr>
</table>
<table width="321" height="38" border='1' align='center' cellpadding='0' cellspacing='1' bordercolor="#FFFFFF" bgcolor="#FFFFFF">
  <!--<tr><td colspan='2'><hr noshade></td></tr>-->
  <tr bordercolor="#FFFFFF" bgcolor="#FFFFFF">
    <td width="302" align="left" valign="top"><div align="right" class="Estilo8">CAJAS A DOMICILIO: </div></td>
    <td width="302" align="left" valign="top"> <div align="center" class="Estilo8">CANT </div></td>
  </tr>
</table>
<table width="331" height="25" border='1' align='center' cellpadding='0' cellspacing='1' bordercolor="#FFFFFF" bgcolor="#FFFFFF">
  <!--<tr><td colspan='2'><hr noshade></td></tr>-->
  <tr bordercolor="#FFFFFF" bgcolor="#FFFFFF">
    <td width="206" align="left" valign="top"><div align="right"><span class="Estilo8">CANTIDAD TOTAL DE PRENDAS POR SET </span></div></td>
    <td width="106" align="left" valign="top"><div align="center" class="Estilo8">CANT</div></td>
  </tr>
</table>
</body>
</html>