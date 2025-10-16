<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==4 )
{

$rol=$_SESSION["k_rol"];
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script language="Javascript">
function imprSelec(nombre)
{
  var ficha = document.getElementById(nombre);
  var ventimp = window.open(' ', 'popimpr');
  ventimp.document.write( ficha.innerHTML );
  ventimp.document.close();
  ventimp.print( );
  ventimp.close();
}
</script> 

<title>FORMULARIO INGRESADO</title>
</head>

<body>

<DIV ID="seleccion">

<? 
include 'conexion.php';
include 'cabecera2.php';



?>

<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
<script language="JavaScript" src="js/checkbox.js" type="text/javascript"></script>

<script type="text/javascript">
function imprSelec(nombre)

</script>

</head>
<body>
<DIV ID="seleccion">

<table border="0" width="100%"><tr>
<td valign="top" width="27">
<td width="1263" valign="top">

<div align="center">



<?
$q=$_GET["rt"];
$rutfun = $q;
$emp=0;


if($_SESSION["k_idnegocio"]!=0)
{
	$emp= $_SESSION["k_idnegocio"];
}

//$queryf=mysql_query("select * from documento where Rut = '".$rutfun."' ");
//while ($filasf=mysql_fetch_array($queryf))
//{
	$queryd=mysql_query("select * from documento where Rut = '".$rutfun."' and Ciclo != 'CERRADO' and Temporada ='3'");
	while ($filasd=mysql_fetch_array($queryd))
	{
		echo "</tr></table>";
		/************************/
		echo "<br>";
		echo "<table align='center' border='1' cellspacing='1' cellpadding='0' width='80%'>";
		echo "<tr><th colspan='4' bgcolor='#FFFFFF'>DATOS PERSONALES</th></tr>";
		echo "<tr>";
		echo "<th  bgcolor='#CCCCCC'>Rut</th>";
		echo "<th  bgcolor='#CCCCCC'>Nombre</th>";
		echo "<th  bgcolor='#CCCCCC'>ApellidoP</th>";
		echo "<th  bgcolor='#CCCCCC'>Apellidom</th>";
		echo "</tr>";
		echo "<tr  bgcolor='#EFEFEF'>";
		echo "<td>".$filasd['Rut']."</td><td>".$filasd['Nombre']."</td><td>".$filasd['ApellidoP']."</td><td>".$filasd['ApellidoM']."</td></tr></table>";
	}
//}



$queryf=mysql_query("select * from documento where Rut = '".$rutfun."' and Ciclo != 'CERRADO' and Temporada ='3'");
while ($filasf=mysql_fetch_array($queryf))
{

	$idSuc= $filasf["IDSucursal"];
	$idNeg= $filasf["IDNegocio"];

	$querysuc=mysql_query("select * from sucursal where Codigo = '".$idSuc."' ");
	while ($filasuc=mysql_fetch_array($querysuc))
	{ 
		$queryneg=mysql_query("select * from negocio where ID = '".$idNeg."' ");
		while ($filaneg=mysql_fetch_array($queryneg))
		{ 
			echo "</tr></table>";
			/************************/
			echo "<br>";
			echo "<table align='center' border='1' cellspacing='1' cellpadding='0' width='80%'>";
			echo "<tr><th colspan='4' bgcolor='#FFFFFF'>DATOS SEGMENTO</th></tr>";
			echo "<tr>";
			echo "<th  bgcolor='#CCCCCC'>Direcci&oacute;n</th>";
			echo "<th  bgcolor='#CCCCCC'>Comuna</th>";
			echo "<th  bgcolor='#CCCCCC'>Regi&oacute;n</th>";
			echo "<th  bgcolor='#CCCCCC'>Segmento</th>";
			echo "</tr>";
			echo "<tr  bgcolor='#EFEFEF'>";
			echo "<td>".$filasuc['Direccion']."</td><td>".$filasuc['Comuna']."</td><td>".$filasuc['Region']."</td><td>".$filaneg['Nombre']."</td></tr></table>";
			echo "<br>";	

		}
	}
}
?>


<?
$q=$_GET["rt"];
$rutfun = $q;
?>

<p><font color="#003366" face='Calibri' size='+1'></font>

<table align="left" border="1" cellpadding="4" cellspacing="1" width="100%">
<tr bgcolor="#ccddee" class="small">
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Modelo</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Cantidad</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Talla Recibida</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Talla Solicitada</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Observacion</font></th>
</tr>

<?

$emp=0;


if($_SESSION["k_idnegocio"]!=0)
{
	$emp= $_SESSION["k_idnegocio"];
}

$sqlt=mysql_query("select * from arreglo_hist where RutFun='".$rutfun."' and Maternal ='3'");
//echo $sqlt."<br>";
while($rowt=mysql_fetch_array($sqlt))
{
	$i++;

	echo "<tr bgcolor='#FFFFFF' class='tabla'>";
	$sqlp=mysql_query("select * from prenda where ID ='".$rowt['IDProductoA']."'");
	while($rowp=mysql_fetch_array($sqlp))
	{
		echo "<td>".$rowp['Modelo']."</td><td>".$rowt['Cantidad']."</td><td>".$rowt['TallaDespacho']."</td><td>".$rowt['TallaArreglo']."</td><td>".$rowt['Observacion']."</td></tr>";
		//echo "<input type='hidden' name='cod".$rowp['CODIGO']."' value='' ";
	}

}

?>



</table></td></tr></table>
<p>&nbsp;</p>
<p><br>
      
  
</p>
</div>

<div align="left">
<table>
<tr>

	
   </tr>
   <p><a href="javascript:imprSelec('seleccion')" >IMPRIMIR</a></p>
  </table> 
  
   
</div>

<br><br><br><br><br>
    
<?
//include 'pie.php';
?>

</table> 
</DIV>
</body>
</html>

<?php 




}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>