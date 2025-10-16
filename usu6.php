<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==6 or $_SESSION["k_rol"]==2)
{
 include 'conexion.php';
 include 'm6.php';


if (isset($_POST['idtemporada']))
{
	//echo "valorCombo =".$_POST['idtemporada']."<br>";	
	$idt = $_POST['idtemporada'];	
	
}


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
<script language="JavaScript" src="js/checkbox.js" type="text/javascript"></script>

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

</head>

<body>
<br>
<div align="center">

<h2 align="center"><font face="BCH Beta Light" color="#003366" size="+2">Seleccione &uacutenicamente los productos que necesita cambiar con 1 click en el cuadro selecci&oacuten,<br> cuando esten marcados presione aceptar</font></h2>

<br>

<!--  Habilitar para habilitar temporada
<form method="post" action="usu6.php" name="myformu">


	<select name="idtemporada" onchange="myformu.submit();">
         <option value="">Temporada</option>    
        
        <?	        			
        
        /*
        $sqltempo=mysql_query("select * from temporada");
	while($rowtempo=mysql_fetch_array($sqltempo))
	{
	
		if($idt == $rowtempo['IDTemp'])
		{
			echo "<option value=".$rowtempo['IDTemp']." selected  >".$rowtempo['NomTemporada']."</option>";   				
		}else
		{
			echo "<option value=".$rowtempo['IDTemp'].">".$rowtempo['NomTemporada']."</option>";   				
		}		
	}
	*/
		       	
	?>
      </select>
</form>
-->



<?

/////habilitar para incluir temporada

$idt = "3";
if (!empty($idt))
{
	//descomentar para habilitar temporada
	//$idt = $_POST['idtemporada'];	
?>	


<table align="center" bgcolor="#AAAAAA" border="0" cellpadding="0" cellspacing="0">
<tr><td>
<table align="center" border="0" cellpadding="4" cellspacing="1" width="100%">
<tr bgcolor="#003366" class="small">
<th bgcolor='#CCCCCC' >Seleccionar</th>
<!-- <th bgcolor='#CCCCCC'>Talla</th> -->
<th bgcolor='#CCCCCC'>Descripcion</th>
</tr>

	
	<form action="usu6a.php" method="post" name="nombreform">
<?

$rutfun = $_SESSION["k_rut"];

$sqlt=mysql_query("select * from tallaje where RutFun='".$rutfun."'");
while($rowt=mysql_fetch_array($sqlt))
{
$i++;



	$sqlp=mysql_query("select * from prenda where ID ='".$rowt['IDProducto']."' and IDTemp = ".$idt."");
	
	
	while($rowp=mysql_fetch_array($sqlp))
	{
	$j++;
	echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FF9900';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'><td><input name='mas".$rowt['IDProducto']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$rowt['IDProducto']."'></td>";
	echo "<td>".$rowp['Modelo']."</td></tr>";
	
	
	}
}

if($j<=0)
{
echo "<tr><td colspan='2' >No hay productos</td></tr>";
}


?>


<?		
}// fin isset
else{

echo "<br><br><br><br><br><br><br><br><br><br>";
}

///// fin habilitacion para incluir temporada


?>



</table></td></tr></table>
<br />
<input type="hidden" name="rutfun" value="<? echo $rutfun ;?>" />

<?
if($j>0)
{
?>

<input type="submit" value="ACEPTAR"/>

<?
}else
{
echo "<br><br><br><br><br><br><br><br><br>";
}
?>
</form>	
<br><br><br>

</div>
<br><br><br><br><br>
<?
//include 'pie.php';
?>

</body>
<div align="center">
<br><br><br><br><br><br><br><br>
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