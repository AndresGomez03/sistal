<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==15 or $_SESSION["k_rol"]==2)
{
 include 'conexion.php';
include 'm17.php';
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


<?


$rutfun = $_SESSION["k_rut"];
$fechahoy=strftime( "%Y-%m-%d", time() );
$rutfun2 = $_POST["rutfun2"];


if (empty($rutfun))
{

?>
	<font color="#003366" size=5><h2>No existe Rut, favor volver a ingresar</h2></font>
<?
}
else 
{

$sql="Update documento Set TipoPrenda = 'RECIBIDO' ,DespachoF = '".$fechahoy."', Ciclo = 'CERRADO' Where Rut ='".$rutfun."' and Ciclo != 'CERRADO' and Temporada ='3'";
//echo "CONSULTA:".$sql."<br>";
mysql_query($sql);


//cambiar a rol ='12' en un proceso normal de actualizacion de tallas
$sql2="Update login Set rol = '3'  Where Rut ='".$rutfun."'";
mysql_query($sql2);

?>


<p><font color="#003366" size=5> El proceso de confecci&oacute;n y entrega de tu uniforme corporativo <br />se realiz&oacute; satisfactoriamente, cualquier duda comunicarse al anexo 32549 <br />o via correo al mail centroatencionpersonas@bancochile.cl. </font></p>
<br /><br /><br /><br /><br />

<p align="center"><a href="usu17b.php"><img src="img/finalizar.jpg" border = "00" width="149" height="43"></a></p>

<?
}

?>



<br />

<!--
<table align="center" bgcolor="#AAAAAA" border="0" cellpadding="0" cellspacing="0">
<tr><td>
<table align="center" border="0" cellpadding="4" cellspacing="1" width="100%">
<tr bgcolor="#ccddee" class="small">
<th bgcolor='#CCCCCC' >Seleccionar</th>
<th bgcolor='#CCCCCC'>Talla</th>
<th bgcolor='#CCCCCC'>Modelo</th>
<th bgcolor='#CCCCCC'>Descripcion</th>
</tr>

-->

<?

/*
$sqlt=mysql_query("select * from tallaje where RutFun='".$rutfun."'");
while($rowt=mysql_fetch_array($sqlt))
{
$i++;
echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FF9900';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>
<td><input name='mas".$rowt['Rut']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$rowt['Rut']."'></td><td>".$rowt['TallaFinal']."</td>";
	$sqlp=mysql_query("select * from prenda where ID ='".$rowt['IDProducto']."'");
	while($rowp=mysql_fetch_array($sqlp))
	{
//	echo "<td>".$rowp['Modelo']."</td><td>".$rowp['D
	}
	
}
*/

?>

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