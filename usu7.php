<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if( $_SESSION["k_rol"]==7)
{
 include 'conexion.php';
include 'm5.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>

<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />
   
   <style type="text/css">
            .btnIngresa
            {
            background: url(/img/continuar.png) no-repeat;
            cursor:pointer;
            border: none;
            height: 24px;
	    width: 73px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
             
</style>
   
</head>



<body>

<div align="center">


<?


$rutfun = $_SESSION["k_rut"];

$sqlfuncio = mysql_query("SELECT * FROM funcionarios WHERE Rut = '".$rutfun."' ");
while ($fila = mysql_fetch_array($sqlfuncio))
	{
	$idsuc = $fila['IDSucursal'];
	$rutF = 	$fila['Rut'];
	$nomF= 	$fila['Nombre'];
	$appF= 	$fila['ApellidoP'];
	$apmF= 	$fila['ApellidoM'];
	$cargoF= 	$fila['Cargo'];
	$mailF = 	$fila['Email'];
	$telF= 	$fila['Telefono'];
	$celF = 	$fila['Celular'];
	$altF= 	$fila['Altura'];
	$bustoF= 	$fila['Busto'];
	$cadF= 	$fila['Cadera'];
	$cintF= 	$fila['Cintura'];
	$mangF= 	$fila['Manga'];
	$tprom =$fila['TallaPromedio'];
	$dird = $fila['DireccionDespacho'];
	$comun = $fila['Comuna'];
	$regi = $fila['Region'];
	$estado = $fila['Estado'];
	$guia = $fila['GuiaC'];
	$idNego = $fila['IDNegocio'];	
	$maternal = $fila['Maternal'];
	$idNeg = $fila['IDNegocio'];	

		$sql2 = mysql_query("SELECT * FROM sucursal WHERE Codigo = '$idsuc'");
		while ($fila2 = mysql_fetch_array($sql2))
		{
		$idemp = $fila2['IDEmpresa'];
		$dirS=$fila2['Direccion'];
		$comS=$fila2['Comuna'];
		$regS=$fila2['Region'];
		$encS=$fila2['Encargado'];
		$telS=$fila2['Telefono'];
		$mailS=$fila2['Email'];
		$idSuc=$fila2['Codigo'];

			$sql3 = mysql_query("SELECT * FROM empresa WHERE ID = '$idemp'");
			while ($fila3 = mysql_fetch_array($sql3))
			{ 
			$rsocE =$fila3['RSocial'];
			$rfanE =$fila3['RFantasia'];
			$mailE =$fila3['Email'];
			$dirE =$fila3['Direccion'];
			$comE =$fila3['Comuna'];
			$regE =$fila3['Region'];
		//	$idNego = $fila3['IDNegocio'];
			$rutE= $fila3['Rut'];
					
				
?>






			
							
<?			
								
			}//Fin while  Tabla Empresa
		}//Fin while  Tabla Sucursal
	}//Fin while  Tabla funcionarios
?>


<br />


<?   
////////////////
/************************/
?>

 <table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">

<?


echo "<br>";
echo "<br>";
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS PERSONALES</h3></div></td></tr>';

echo "<tr class='modo1'>";
echo "<th >Rut</th>";
echo "<th >Nombre</th>";

echo "</tr>";
echo "<tr class='modo2'>";
echo "<td>".$rutF."</td><td>".$appF." ".$apmF.", ".$nomF."</td></tr></table>";
echo "<br>";

/**************EMPRESA Y SUCURSAL******************/

$querysuc=mysql_query("select * from sucursal where Codigo = '".$idSuc."' ");
while ($filasuc=mysql_fetch_array($querysuc))
{ 

	$queryemp=mysql_query("select * from negocio where ID = '".$idNeg."' ");
	while ($filaemp=mysql_fetch_array($queryemp))
	{

?>
 <table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">
<?
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS SEGMENTO Y DIRECCI&Oacute;N</h3></div></td></tr>';
echo "<tr class='modo1'>";
echo "<th  bgcolor='#CCCCCC'>Segmento</th>";
echo "<th  bgcolor='#CCCCCC'>Direcci&oacute;n</th>";
echo "<th  bgcolor='#CCCCCC'>Regi&oacute;n</th>";

if($idNeg=="7")
{
	echo "<th  bgcolor='#CCCCCC'>Red</th>";
}

echo "</tr>";
echo "<tr class='modo2'>";
echo "<td>&nbsp;".$filaemp['Nombre']."</td><td>&nbsp;".$filasuc['Direccion'].", ".$filasuc['Comuna']."</td><td>&nbsp;".$filasuc['Region']."</td>";

if($idNeg=="7")
{
	echo "<td>&nbsp;".$cargoF."</td>";
}

echo "</tr></table>";
	

	}

}

/***************************/
/////////
?>
 <table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">
<?

echo "<br>";
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS PRODUCTOS</h3></div></td></tr>';
echo "<tr class='modo1'>";


echo "<th bgcolor='#CCCCCC'>Prenda</th>";
echo "<th bgcolor='#CCCCCC'>Talla Enviada</th>";
echo "<th bgcolor='#CCCCCC'>Talla Solicitada</th>";
echo "<th bgcolor='#CCCCCC'>Cantidad</th>";

	echo "<th  bgcolor='#CCCCCC'>Maternal</th>";


echo "</tr>";


$sqlt=mysql_query("select * from arreglo where RutFun='".$rutfun."' ORDER BY IDProducto  ");
while($rowt=mysql_fetch_array($sqlt))
{
$maternalA = $rowt['Maternal'];


echo "<tr class='modo2'>";
	$sqlp=mysql_query("select * from prenda where ID ='".$rowt['IDProducto']."'");
	while($rowp=mysql_fetch_array($sqlp))
	{




	echo "<td>&nbsp;".$rowp['Modelo']."</td><td>&nbsp;".$rowt['TallaDespacho']."</td><td>&nbsp;".$rowt['TallaArreglo']."</td><td>&nbsp;".$rowt['Cantidad']."</td><td>".$rowt['Maternal']."</td></tr>";
	
	
	}

}
?>
</table>
<br><br><br>
<?
if($guia>0)
{
?>  
<div align="center">
            <p><font color="#003366" size=5>Tu(s) cambio(s) solicitado(s) fueron despachados ,<br /> 
            una vez recibido debes ir al menu "Revisa Tu Despacho" y confirmar recepci&oacute;n.</font></p>
			
            <p>
</div>

              <?
}
else
{
?>
            </a></p>
             <p><font color="#003366" size=5>Tu(s) cambio(s) se encuentra(n) en proceso</font></p>
            
    
             <?
}
?>
</body>

</html>
<?php 
echo "<br><br><br>";
include'pie.php';

}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>