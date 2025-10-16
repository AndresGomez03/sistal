<?php 


session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4)
{



?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />

<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
<script language="JavaScript" src="js/checkbox.js" type="text/javascript"></script>

<script language="JavaScript" src="js/jquery-1.3.2.min.js" type="text/javascript"></script>


<script type="text/javascript">
function seleccionar_todo(){
   for (i=0;i<document.nombreform.elements.length;i++)
      if(document.nombreform.elements[i].type == "checkbox")
         document.nombreform.elements[i].checked=1
} 


function deseleccionar_todo(){
   for (i=0;i<document.nombreform.elements.length;i++)
      if(document.nombreform.elements[i].type == "checkbox")
         document.nombreform.elements[i].checked=0
} 
</script>

<script>
    $(document).ready(function(){
        $('#mySelect').change(function(){
            myform.submit();
        });
    });
</script>

</head><body>

<center>
<?
include 'conexion.php';
include 'cabecerapd.php';
include 'cambia_fecha.php';


$emp =  $_GET["emp"];

$sexo =  $_POST["sexo"];
$despacho = $_GET['despacho'];

echo '<form action="docPri.php?emp='.$emp.'" method="post">';
?>

<table border="00" cellpadding="00" width="50%" cellspacing="00"  class="tabla1">
<tr  class="modo2">
<td colspan="2" align="center">
<h3>PRIORIDAD</h3>

</td>
</tr>
<tr  class="modo1">
<td colspan="2" align="center">
<?
$sql4="Select * From empresa where IDNegocio = '".$emp."' ";
$result4=mysql_query($sql4);
?>

 <h3>1- Seleccione Empresa</h3>

<select name="empresa" onchange = "this.form.submit()" >
<option value="">Seleccionar Empresa:</option>
<?
while ($row4=mysql_fetch_array($result4))
{ 
  echo '<option value="'.$row4["ID"].'">'.$row4["RFantasia"]; 
}
?>
</select>
<a href="docPri_e.php?emp=<? echo $emp; ?>&empresa=<? echo $empresa; ?>" ><strong>Enviar Tabla a Excel <img src="export_to_excel.gif" class="botonExcel" /></strong></a>
</td>
</tr>
<?

$sqld=mysql_query("select distinct DespachoN from funcionarios where DespachoN !='' and IDNegocio=".$emp." group by DespachoN ASC ");
if(mysql_affected_rows())
{ 

?>
<tr class="modo1">
<td  colspan="2" >
 <h3>2- Seleccione Despacho</h3>
<select name="despacho" >
<option value="">Seleccionar Despacho:</option>
<?
while ($fil=mysql_fetch_array($sqld))
{
	echo "<option value='".$fil['DespachoN']."' onclick='preshow()'>".$fil['DespachoN']."</option>";
}

?>
</select>
<?
}
?>


</td>
</tr>

<tr  class="modo2">
<td colspan="2" align="center">
<strong>Ingresar Prioridad por Region</strong>
</td>
</tr>
<tr  class="modo1">
	<td>01 REGION DE TARAPACA</td>
<td>
		<input name="r1" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>15 REGION ARICA Y PARINACOTA </td>
<td>
		<input name="r15" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>02 REGION DE ANTOFAGASTA</td>
<td>
		<input name="r2" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>03 REGION DE ATACAMA</td>
<td>
		<input name="r3" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>04 REGION DE COQUIMBO</td>
<td>
		<input name="r4" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>05 REGION DE VALPARAISO</td>
<td>
		<input name="r5" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>RM REGION METROPOLITANA</td>
<td>
		<input name="r13" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>06 REGION LIB. B. O HIGGINS</td>
<td>
		<input name="r6" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>07 REGION DEL MAULE</td>
<td>
		<input name="r7" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>08 REGION DEL BIOBIO</td>
<td>
		<input name="r8" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>09 REGION DE LA ARAUCANIA</td>
<td>
		<input name="r9" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>10 REGION DE LOS LAGOS </td>
<td>
		<input name="r10" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>11 REGION DE AYSEN </td>
<td>
		<input name="r11" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>12 REGION MAGALLANES Y ANT. </td>
<td>
		<input name="r12" type="text" size="2">
	</td>
</tr>	
<tr  class="modo1">
<td>14 REGION DE LOS RIOS </td>
<td>
		<input name="r14" type="text" size="2">
	</td>
</tr>	
<tr  class="modo2">
<td colspan="2" align="center">
<input type="submit" name="submit" value="        Enviar         " />
</td>
</tr>	
</table>

</form>
<br>
<?


if(isset($_POST['submit']))
{

$empresa = $_POST['empresa'];
$despacho = $_POST['despacho'];


if(!empty($empresa) and !empty($despacho))
{

//echo "des=".$despacho."<br />";

$r1 = $_POST['r1'];
$r2 = $_POST['r2'];
$r3 = $_POST['r3'];
$r4 = $_POST['r4'];
$r5 = $_POST['r5'];
$r6 = $_POST['r6'];
$r7 = $_POST['r7'];
$r8 = $_POST['r8'];
$r9 = $_POST['r9'];
$r10 = $_POST['r10'];
$r11 = $_POST['r11'];
$r12 = $_POST['r12'];
$r13 = $_POST['r13'];
$r14 = $_POST['r14'];
$r15 = $_POST['r15'];


$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '01 REGION DE TARAPACA' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{  
		$sql="Update funcionarios Set Prioridad='".$r1."'  Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = '' ";
		mysql_query($sql);		
}		
		
$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '02 REGION DE ANTOFAGASTA'";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 
		
		$sql="Update funcionarios Set Prioridad='".$r2."'    Where IDNegocio ='".$emp."'  and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = '' ";
		mysql_query($sql);
		
}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '03 REGION DE ATACAMA' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 		
		
		$sql="Update funcionarios Set  Prioridad='".$r3."'    Where IDNegocio ='".$emp."'  and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = ''";
			mysql_query($sql);
}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '04 REGION DE COQUIMBO' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 		
		$sql="Update funcionarios Set  Prioridad='".$r4."'  Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = ''";
		mysql_query($sql);
}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '05 REGION DE VALPARAISO' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 		
		$sql="Update funcionarios Set  Prioridad='".$r5."'   Where IDNegocio ='".$emp."'and IDSucursal = ".$rowS["Codigo"]."   and DespachoN = '".$despacho."' and Prioridad = ''";
		mysql_query($sql);
}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '06 REGION LIB. B. O HIGGINS' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 		
		$sql="Update funcionarios Set  Prioridad='".$r6."'    Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = ''";
		mysql_query($sql);
}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '07 REGION DEL MAULE' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 		
		$sql="Update funcionarios Set  Prioridad='".$r7."'    Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."'  and Prioridad = ''";
		mysql_query($sql);
}		

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '08 REGION DEL BIOBIO' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 
		$sql="Update funcionarios Set  Prioridad='".$r8."' Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."'  and Prioridad = ''";
		mysql_query($sql);
}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '09 REGION DE LA ARAUCANIA' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 
		
		$sql="Update funcionarios Set  Prioridad='".$r9."'   Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = ''";
		mysql_query($sql);
}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '10 REGION DE LOS LAGOS' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 
		
		$sql="Update funcionarios Set  Prioridad='".$r10."'    Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = ''";
		mysql_query($sql);

}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '11 REGION DE AYSEN' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 		
		$sql="Update funcionarios Set  Prioridad='".$r11."'    Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = ''";
		mysql_query($sql);
}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '12 REGION MAGALLANES Y ANT.' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 		
		$sql="Update funcionarios Set  Prioridad='".$r12."'   Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = ''";
		mysql_query($sql);
}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = 'REGION METROPOLITANA' ";
$resS=mysql_query($sqlS);
//echo "sql=".$sqlS."<br />";es esta linea, ya la descomente 
while ($rowS=mysql_fetch_array($resS))

{ 		
		$sql="Update funcionarios Set  Prioridad='".$r13."'    Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = ''";
		
	//echo "up=".$sql."<br />";	
		mysql_query($sql);
	
}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '14 REGION DE LOS RIOS' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 		
		$sql="Update funcionarios Set  Prioridad='".$r14."'    Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = ''";
		mysql_query($sql);
}

$sqlS="SELECT * FROM sucursal where IDEmpresa = ".$empresa." and region = '15 REGION ARICA Y PARINACOTA' ";
$resS=mysql_query($sqlS);
while ($rowS=mysql_fetch_array($resS))
{ 		

		$sql="Update funcionarios Set  Prioridad='".$r15."'    Where IDNegocio ='".$emp."' and IDSucursal = ".$rowS["Codigo"]."  and DespachoN = '".$despacho."' and Prioridad = ''";
		mysql_query($sql); 
 
}



 echo "<script>window.location = 'docPri_e.php?emp=".$emp."&empresa=".$empresa." &despacho=".$despacho."'</script>";
 

}else{
echo "<h3>Ingrese datos</h3><br />";
}


}

?>
	
	</center>
</body>
</html>
<br />
<br />
<? include'pie.php' ; ?>
<?php 





}
else
{session_destroy();
 header("Location: intranet.php");}
}

?>