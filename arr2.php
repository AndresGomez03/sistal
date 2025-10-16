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
function elimina_acentos($cadena){
$tofind = "�����������������������������������������������������";
$replac = "AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuyNn";
return(strtr($cadena,$tofind,$replac));
}

include 'conexion.php';
//include 'cabeceraf.php';
include 'cambia_fecha.php';

$rutF = strtoupper($_POST['rutF']);
$rutFo = strtoupper($_POST['rutFo']);
//echo "rut funcionaria".$rutFo."<br>" ;

$nomF1= strtoupper($_POST['nomF']);
$nomF = elimina_acentos($nomF1);
$appF1=strtoupper($_POST['appF']);
$appF = elimina_acentos($appF1);
$appM1=strtoupper($_POST['appM']);
$appM = elimina_acentos($appM1);
$cargoF=strtoupper($_POST['cargoF']);
$mailF=strtoupper($_POST['mailF']);
$fonoF=strtoupper($_POST['fonoF']);
$celuF=strtoupper($_POST['celuF']);

$dird=strtoupper($_POST['dird']);
$idnego=strtoupper($_POST['idnego']);//echo "IDNEGOCIOOO".$idnego."";
$comunaa=strtoupper($_POST['comuna']);
$regionn=strtoupper($_POST['region']);
$tipoa ='CAMBIO';

$fechahoy=strftime( "%Y-%m-%d", time() );

//echo $fechahoy."<br>";
if (empty($rutFo) )
{ echo "<br><br><br><center><h2>No dejar campos incompletos</h2><br><a href='arr.php'>Volver</a></center>";  }
else 
{ // si no esta vacio rut - empty rut

	$qf=mysql_query("select * from funcionarios where Rut = '".$rutFo."' ");
	while ($ff=mysql_fetch_array($qf))
	{
	$iddocf = $ff['IDDocumento'];
	$fcorte = $ff['Despacho'];
	$fdfinal = $ff['DespachoFF'];
	$ncorte = $ff['DespachoN'];
	}
//echo $iddocf."<br>";

$sq9 = mysql_query("SELECT * FROM prenda where IDNegocio = '".$idnego ."'");
$numeroRegistros=mysql_num_rows($sq9);
while ($fil9 = mysql_fetch_array($sq9))
{/// de prenda por idnegocio   prenda general
	if (!empty($_POST['talla'.$fil9['ID']]) and !empty($_POST['tallaR'.$fil9['ID']]) )
	{

	$tallad = $_POST['talla'.$fil9['ID']];
//echo "talla des".$tallad."<br>";
	$tallaa = $_POST['tallaR'.$fil9['ID']];
//echo "tallaa".$tallaa."<br>";
	$dobs = strtoupper($_POST['obs'.$fil9['ID']]);
//echo "dobs".$dobs."<br>";
	$tipo = $_POST['tipo'.$fil9['ID']];
//echo "tipo".$tipo."<br>";
	$chkb = $_POST['mas'.$fil9['ID']];	
//echo "chkb".$chkb."<br>";
	$recep = $_POST['det'.$fil9['ID']];	
//	echo "recep".$recep."<br>";
	$entrega = $_POST['entrega'.$fil9['ID']];	
//echo "entrega".$entrega."<br>";
	$idprod = $_POST['idprod'.$fil9['ID']];	



if ($recep=="SI")
{
$fecharec=$fechahoy;
}
else
{
$fecharec="0000-00-00";
}

if ($entrega=="SI")
{
$fechaent=$fechahoy;
}
else
{
$fechaent="0000-00-00";
}

//echo"IDproducto".$fil9['ID']."<br>";				
//echo "IDProducto pasado".$idprod."<br>";

$sqla = mysql_query("select * from arreglo where RutFun = '".$rutFo."' and IDProducto = '".$fil9['ID'] ."'");
	if(mysql_affected_rows())
		{ 
//echo "<br><br><br><h3><div align='center'>Ya ingreso cambio para este producto</div></h3>";
		   $sql77="Update arreglo Set  IDProducto = '".$fil9['ID']."' , TallaDespacho = '".$tallad."', TallaArreglo = '".$tallaa."' ,Cantidad = '".$conti."', Tipo  = '".$tipo."', Observacion = '".$dobs."', FechaRecepcion  = '".$fecharec."' , RecepcionP = '".$recep."' , RolIngreso = '".$rol."' , EntregaP = '".$entrega."' , FechaEntrega = '".$fechaent."' Where RutFun='".$rutFo."' and IDProducto= '".$fil9['ID']."'";
mysql_query($sql77) or die(mysql_error());
//	   echo $sql77."<br>";



	   
		   } 

		else {		
		
//($filas2=mysql_fetch_array($query2))		
//if($rsarg['IDProducto'] == $fil9['ID']) 	
/* -------------------------------------------  */
//echo " Inserta:<br>";
	$sqlhh  =  sprintf("INSERT INTO arreglo ( RutFun, IDProducto , TallaDespacho, TallaArreglo ,FechaIngreso ,Cantidad, Tipo , Observacion, FechaRecepcion , RecepcionP , RolIngreso, EntregaP, FechaEntrega) VALUES ('%s','%s', '%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s')", mysql_real_escape_string($rutFo), mysql_real_escape_string($fil9['ID']), mysql_real_escape_string($tallad), mysql_real_escape_string($tallaa), mysql_real_escape_string($fechahoy), mysql_real_escape_string($conti)	, mysql_real_escape_string($tipo), mysql_real_escape_string($dobs), mysql_real_escape_string($fecharec), mysql_real_escape_string($recep), mysql_real_escape_string($rol), mysql_real_escape_string($entrega), mysql_real_escape_string($fechaent));
////////
$res=mysql_db_query($BD,$sqlhh,$Con);
//echo " insercion:".$sqlhh."<br>";
			  }
	
//******************************************************************//
			}// si no esta vacia la talla
		} //mientras haya prenda por negocio seleccionado
	} //  fin si hay rut en tallaje


//****************  despues de insertar en tallaje, para los dos casos (si existe o no en tallaje) actualiza funcionarios  y login  **********///////////
$sql2 = "Update funcionarios set  Cargo = '".$cargoF."' , Email = '".$mailF."' , Telefono = '".$fonoF."', Celular = '".$celuF."', PVenta = 'CAMBIO_PROV', FechaCambio = '".$fecharec."'  Where Rut ='".$rutFo."' " ;
	mysql_query($sql2);
//echo $sql2."<br>";

$sql3 = "Update login set  email = '".$mailF."', Cargo = '".$cargoF."', rol = '7' Where Rut= '".$rutFo."' " ;
	mysql_query($sql3);
//echo $sql3."<br>";

	//echo "<br><br><center> <br> <h2>SUS DATOS FUERON INGRESADOS AL SISTEMA.<br> Sus dudas dirigirlas a F:(09)66189606 o <A HREF='mailto:servicioalcliente@marketgroup.cl'>servicioalcliente@marketgroup.cl<A> </h2><br><br></center>";

/////**  DATOS INGRESADOS PARA IMPRIMIR ***/////
?>
<center>
<br />


 <table align='center' border='1' cellspacing='1' cellpadding='0' width='80%'>
 <!--<tr><td colspan='2'><hr noshade></td></tr>-->
<tr><th  bgcolor='#FFFFFF' colspan='2'>DATOS CONFIRMADOS</th></tr>
<tr>
<th  bgcolor='#CCCCCC'><font size='2'>N&uacute;mero Ficha</font></th>
<th bgcolor='#CCCCCC'><font size='2'>Fecha Confirmaci&oacute;n Productos</font></th>
</tr>
<tr bgcolor="#EFEFEF" >
<?

$queryf=mysql_query("select * from funcionarios where Rut = '".$rutFo."' ");
while ($filasf=mysql_fetch_array($queryf))
{
echo "<td align='center'><b><font size='2'>".$filasf['ID']."</font></b></td>";
/******** FECHA CONFIRMACION **************/
$query2=mysql_query("select * from tallaje where RutFun = '".$rutFo."' ORDER BY IDProducto ");
if ($filas2=mysql_fetch_array($query2))
{
echo "<td align='center'><b><font size='2'>".cambiaNormal($filas2['FechaModificacion'])."</font></b></td>";
}
echo "</tr></table>";
/************************/
echo "<br>";
echo " <table align='center' border='1' cellspacing='1' cellpadding='0' width='80%'>";
echo "<tr><th colspan='4' bgcolor='#FFFFFF'>DATOS PERSONALES</th></tr>";
echo "<tr>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Rut</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Nombre</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>ApellidoP</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Apellidom</font></th>";
echo "</tr>";
echo "<tr  bgcolor='#EFEFEF'>";
echo "<td><font size='2'>".$filasf['Rut']."</font></td><td><font size='2'>".$filasf['Nombre']."</font></td><td><font size='2'>".$filasf['ApellidoP']."</font></td><td><font size='2'>".$filasf['ApellidoM']."</font></td></tr></table>";

/**************EMPRESA Y SUCURSAL******************/

$querysuc=mysql_query("select * from sucursal where Codigo = '".$filasf['IDSucursal']."' ");
while ($filasuc=mysql_fetch_array($querysuc))
{ 

//echo $filasf['IDSucursal']."<br>";
//echo $filasuc['IDEmpresa']."<br>";

	$queryemp=mysql_query("select * from empresa where ID = '".$filasuc['IDEmpresa']."' ");
	while ($filaemp=mysql_fetch_array($queryemp))
	{

echo " <table align='center' border='1' cellspacing='1' cellpadding='0' width='80%'>";
echo "<tr><th colspan='4' bgcolor='#FFFFFF'>DATOS SEGMENTO</th></tr>";
echo "<tr>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Segmento</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Regi&oacute;n</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Comuna</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Direcci&oacute;n</font></th>";
echo "</tr>";
echo "<tr  bgcolor='#EFEFEF'>";
echo "<td><font size='2'>".$filaemp['RFantasia']."</font></td><td><font size='2'>".$filasuc['Region']."</font></td><td><font size='2'>".$filasuc['Comuna']."</font></td><td><font size='2'>".$filasuc['Direccion']."</font></td></tr></table>";
	

	}
}
/***************************/


/************TABLA PRODUCTOS Y TALLAS*********/
echo "<br> <table align='center' border='1' cellspacing='1' cellpadding='0'>";
//echo "<tr><td colspan='3'><hr noshade></td></tr>";
echo "<tr><th colspan='8' bgcolor='#FFFFFF'>DATOS PRODUCTOS</th></tr>";
echo "<tr>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Descripci&oacute;n</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Modelo</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Talla Solicitada</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Talla Recibida</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Tipo Solicitud</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Observaci&oacute;n</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Recepci&oacute;n</font></th>";
echo "<th  bgcolor='#CCCCCC'><font size='2'>Entrega</font></th>";
//echo "<th  bgcolor='#CCCCCC'>m</th>";

echo "</tr>";
$query=mysql_query("select * from arreglo where RutFun = '".$rutFo."' ORDER BY IDProducto ");
while ($filas=mysql_fetch_array($query))
{
/**** 	prendas		**/
$queryp=mysql_query("select * from prenda where ID='".$filas['IDProducto']."' ORDER BY ID ASC");
while ($filasp=mysql_fetch_array($queryp))
{
echo "<tr bgcolor='#EFEFEF'><td><font size='2'>".$filasp['Descripcion']."</font></td><td><font size='2'>".$filasp['Modelo']."</font></td>";
}//while producto

echo "<td><font size='2'>".$filas['TallaArreglo']."</font></td><td><font size='2'>".$filas['TallaDespacho']."</font></td>";
echo "<td><font size='2'>".$filas['Tipo']."</font></td><td><font size='2'>".$filas['Observacion']."</font></td><td><font size='2'>".$filas['RecepcionP']."</font></td><td><font size='2'>".$filas['EntregaP']."</font></td></tr>";
}//while tallaje

}//while funcionarios

?>
</table>

 <p><br>
   <br />
<br />

   ____________________________________________________<br>
  FIRMA</p>
  <table>
  <tr><td><strong>Nombre:</strong></td><td>_____________________________________</td></tr>
   <tr><td><strong>Rut:</strong></td><td>_____________________________________</td></tr>
  <tr><td><strong>Anexo:</strong></td><td>_____________________________________</td></tr>
  </table>
<!--
 <p align="center"><strong>Nombre:</strong></p>
 <p align="center"><strong>Rut:</strong>_________________________________________</p>
 <p align="center"><strong>Anexo:</strong>_______________________________________</p>
 -->
 <br />

<p><a href="javascript:imprSelec('seleccion')" >IMPRIMIR</a></p>
<br />

 <p align="center"><a href='arr.php'>Finalizar</a>  </p>
</center>


<?
//}//empty rut
echo "<br>";
//include 'pie.php';

?>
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