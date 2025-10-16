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

<div align="left">



<?
$q=$_GET["rt"];
$rutfun = $q;
?>




<p><font color="#003366" face='Calibri' size='+1'></font>
<table align="left" bgcolor="#AAAAAA" border="0" cellpadding="0" cellspacing="0">
<tr><td>
<table align="left" border="1" cellpadding="4" cellspacing="1" width="100%">
<tr bgcolor="#ccddee" class="small">
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Talla Recibida</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Talla Solicitada</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Cantidad</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Modelo</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Observacion</font></th>

<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Rut</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Nombre</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Direcci&oacute;n</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Comuna</font></th>
<th bgcolor='#CCCCCC'><font face='Calibri' size='+0'>Regi&oacute;n</font></th>

</tr>

<?

$emp=0;


if($_SESSION["k_idnegocio"]!=0)
{
$emp= $_SESSION["k_idnegocio"];
}

$sqlAdd="Select * From documento where (TipoPrenda = 'RECIBIDO' or TipoPrenda = 'ENTREGADO') and Ciclo != 'CERRADO' and IDNegocio = '".$emp."'  and Rut in (select RutFun from arreglo_hist) and Temporada ='3' order by Rut asc";
	$resultAdd=mysql_query($sqlAdd);
	while ($rowAdd=mysql_fetch_array($resultAdd))
	{
		if(!empty($_POST['ad'.$rowAdd["Rut"]]))
		{
		
		$queryd=mysql_query("select * from documento where Rut = '".$rowAdd["Rut"]."' and Ciclo != 'CERRADO' and Temporada ='3'");
while ($filasd=mysql_fetch_array($queryd))
{
		
		
			//echo "Actualiza";
			$IdAdd = $rowAdd["ID"];
			$rutfun= $rowAdd["Rut"];
			$nombre= $filasd["Nombre"]." ".$filasd["ApellidoP"]." ".$filasd["ApellidoM"]."";
			$idSuc= $rowAdd["IDSucursal"];
			
			$sqlSuc="Select * From sucursal where Codigo = '".$idSuc."' ";
			$resultSuc=mysql_query($sqlSuc);
			while ($rowSuc=mysql_fetch_array($resultSuc))
			{
				$direccion = $rowSuc["Direccion"];
				$comuna = $rowSuc["Comuna"];
				$region = $rowSuc["Region"];
			}			
			}
			
		}
	}


//echo $rutfun."<br>";

$sqlt=mysql_query("select * from arreglo_hist where RutFun='".$rutfun."' and Maternal ='3'");
//echo $sqlt."<br>";
while($rowt=mysql_fetch_array($sqlt))
{
$i++;

echo "<tr bgcolor='#FFFFFF' class='tabla'><td>".$rowt['TallaDespacho']."</td><td>".$rowt['TallaArreglo']."</td><td>".$rowt['Cantidad']."</td>";
	$sqlp=mysql_query("select * from prenda where ID ='".$rowt['IDProductoA']."'");
	while($rowp=mysql_fetch_array($sqlp))
	{
	echo "<td>".$rowp['Modelo']."</td><td>".$rowt['Observacion']."</td><td>".$rutfun."</td><td>".$nombre."</td><td>".$direccion."</td><td>".$comuna."</td><td>".$region."</td></tr>";
	//echo "<input type='hidden' name='cod".$rowp['CODIGO']."' value='' ";
	}

}

?>
</table></td></tr></table>
<p>&nbsp;</p>
<p><br>
      <br>
    <br>
  
  
  
  
</p>
</div>

<div align="left">
<table>
<tr>
<td>	
	    <form action="arrTA.php?emp=<? echo $emp; ?>&ac=1" method="post">
	        <input name="q1" type="hidden" value="<? echo $rutfun ; ?>"/>
		<input type="submit" name="submit" value="ENVIO POSTERIOR" />
            </form>	
	</td>
	
	<td>
           <form action="arrTA.php?emp=<? echo $emp; ?>&ac=2" method="post">
	    <input name="q2" type="hidden" value="<? echo $rutfun ;?>"/>  		
           <input type="submit" name="submit" value="ENTREGA PRESENCIAL" />
	   </form>
	</td>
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