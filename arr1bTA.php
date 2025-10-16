<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==4)

{

include 'cabecera2.php';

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

<body  bgcolor="#EFEFEF">

<br />

<br />



<div align="center">

<?

include 'conexion.php';



$q=$_POST["rutf"];



if (empty($q))

{

echo "<br><br><br><br><H3>Debe ingresar Rut<a href='arrTA.php'>VOLVER</a></H3><br><br><br>";

}

else 

{





$rutfun = $q;

//echo $rutfun;



?>

<form action="arr1TA.php" method="post" name="nombreform">
<h3>Seleccione &uacute;nicamente los productos que necesita cambiar con 1 click en el cuadro selecci&oacute;n, cuando esten marcados presione aceptar</h3>
<br><br><br>
<table align="center" bgcolor="#AAAAAA" border="0" cellpadding="0" cellspacing="0">
<tr><td>
<table align="center" border="1" cellpadding="0" cellspacing="1" width="100%">
<tr bgcolor="#ccddee" class="small">
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Seleccionar</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Talla</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Modelo</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Descripcion</font></th>
</tr>

<?

$sqlt=mysql_query("select * from arreglo_hist where RutFun='".$rutfun."'");

//echo $sqlt."<br>";

while($rowt=mysql_fetch_array($sqlt))

{

$i++;

echo "<td>".$rowt['IDProductoA']."</td><td>".$rowt['TallaFinal']."</td>";

	$sqlp=mysql_query("select * from prenda where ID ='".$rowt['IDProductoA']."'");

	while($rowp=mysql_fetch_array($sqlp))
	{
	echo "<td>".$rowp['Modelo']."</td><td>".$rowp['Descripcion']."</td></tr>";

	}
}

?>

</table></td></tr></table>

<br><br><br>

<input type="hidden" name="q" value="<? echo $rutfun ;?>" />
<input type="submit" value="ACEPTAR"/>
</form>


</div>
<br><br><br><br><br>

<?
}

//include 'pie.php';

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