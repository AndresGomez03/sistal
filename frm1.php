 <?php 
 /*
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==3 or $_SESSION["k_rol"]==2  )
{
*/
// include 'conexion.php';
include 'm8a.php';
?>




<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />

<script language="javascript">
function show_popup(id) {
    if (document.getElementById){
        obj = document.getElementById(id);
        if (obj.style.display == "none") {
            obj.style.display = "";
        }
    }
}
function hide_popup(id){
    if (document.getElementById){
        obj = document.getElementById(id);
        if (obj.style.display == ""){
            obj.style.display = "none";
        }
    }
}
</script>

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
             
            
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:25px;
    		
            }
                      
</style>

</head>




<? 
include 'conexion.php';
//include 'm9.php';

$sending = "F";

$fechahoy=strftime( "%Y-%m-%d", time() );
//////////////
//cuestionario
$respuesta1=strtoupper($_POST['pregunta1']);
$respuesta2=strtoupper($_POST['pregunta2']);
$respuesta3=strtoupper($_POST['pregunta3']);
$respuesta4=strtoupper($_POST['pregunta4']);
$respuesta5=strtoupper($_POST['pregunta5']);
$respuesta6=strtoupper($_POST['pregunta6']);
$respuestaRut=strtoupper($_POST['preguntaRut']);

//<body onload="javascript:show_popup('my_popup')">
//<body>
//<body onload="javascript:show_popup('my_popup')">


	

$temporada ="";	
$anno = date("Y");
$mes = date("m");
$mes = str_replace('0', '', $mes);
if($mes > 3 and $mes < 8)
{
	$temporada = "INV";
}else
{
	$temporada = "VER";
}


?>
 




<DIV ID="seleccion">
<?
function elimina_acentos($cadena){
$tofind = "�����������������������������������������������������";
$replac = "AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuyNn";
return(strtr($cadena,$tofind,$replac));
}



//include 'cabeceraf.php';
include 'cambia_fecha.php';

$rutF = strtoupper($_POST['rutF']);
$rutFo = strtoupper($_POST['rutF']);
//echo "rut funcionaria".$rutF."<br>" ;

//str_replace("ñ","n",$s)

$nomF1= strtoupper(str_replace("ñ","n",$_POST['nomF']));
$nomF = elimina_acentos($nomF1);
$appF1=strtoupper($_POST['appF']);
$appF = elimina_acentos($appF1);
$appM1=strtoupper($_POST['appM']);
$appM = elimina_acentos($appM1);
$cargoF=strtoupper($_POST['cargoF']);
$mailF=strtoupper($_POST['mailF']);
$fonoF=strtoupper($_POST['fonoF']);
$celuF=strtoupper($_POST['celuF']);
$altura=strtoupper($_POST['altura']);
$busto=strtoupper($_POST['busto']);
$cadera=strtoupper($_POST['cadera']);
$cintura=strtoupper($_POST['cintura']);
$manga=strtoupper($_POST['manga']);
$tprom=strtoupper($_POST['tprom']);
$dird=strtoupper($_POST['dird']);
$idnego=strtoupper($_POST['idnego']);//echo "IDNEGOCIOOO".$idnego."";
$comunaa=strtoupper($_POST['comuna']);
$regionn=strtoupper($_POST['region']);
$maternal=strtoupper($_POST['maternal']);
$genero1=strtoupper($_POST['genero1']);
$tipoF=strtoupper($_POST['Tipo']);
$observacion=strtoupper($_POST['observacion']);

$CantBajo = 0;
$CantBajoVaron = 0;
$CantBajoNuevo = 0;
$CantBajoNuevoV = 0;

$segmentoN = "";

$cant0=0;
$cant1=0;


$sqlN = "select * from negocio where ID = '".$idnego."'";
$resN = mysql_query($sqlN);
while ($filaN = mysql_fetch_array($resN))
{
	/*
	$CantBajo = $filaN['CantBajo'];
	$CantBajoVaron = $filaN['CantBajoVaron'];	
	$CantBajoNuevo = $filaN['CantBajoNuevo'];
	$CantBajoNuevoV = $filaN['CantBajoNuevoV'];
	*/
	
	$red =  $filaN['RED'];
	$segmentoN =  $filaN['Nombre'];
	
	if($tipoF=="NUEVO")
	{		
		$CantBajo = $filaN['CantBajoNuevo'];
		$CantBajoVaron = $filaN['CantBajoNuevoV'];
	}else
	{		
		$CantBajo = $filaN['CantBajo'];
		$CantBajoVaron = $filaN['CantBajoVaron'];
	}
	
	
}


$sqlQ1 = "select RutFun from encuesta where RutFun = '".$rutF."'";
$resQ1 = mysql_query($sqlQ1);

if(mysql_affected_rows())
{
echo "<body class='body'>";
}else{
?>
<body class="body">

<?
}


?>

<?php /*?><div id="my_popup" style="border:1px dotted gray;padding:.3em;background-color:#999B9A;position:absolute;width:450px;height:200px;right:187px;top:85px">
    <div align="right">
        <a href="javascript:hide_popup('my_popup')"></a>
    </div>
    
<h1  align="center"><font face="BCH Beta Light"><font color="White"><br>
Este comprobante es el respaldo de su solicitud, NO enviar por mail.</font></font></h1>
<div align="center"><br>
<a href="javascript:hide_popup('my_popup')"><font face="BCH Beta Light" size="+2"><font color="black">CERRAR</font></font></a></div>
</div><?php */?>

<?

if ($_POST["pregunta1"] != "") 
{

	$sqlQ  =  sprintf("INSERT INTO encuesta( RutFun, respuesta1 , respuesta2,respuesta3,respuesta4,respuesta5,respuesta6) VALUES ('%s','%s', '%s', '%s', '%s', '%s', '%s')", mysql_real_escape_string($respuestaRut), mysql_real_escape_string($respuesta1), mysql_real_escape_string($respuesta2), mysql_real_escape_string($respuesta3), mysql_real_escape_string($respuesta4), mysql_real_escape_string($respuesta5), mysql_real_escape_string($respuesta6));
	
	$resQ=mysql_db_query($BD,$sqlQ,$Con);
			
	if(mysql_affected_rows())
	{
		
	}
	
}

$conti ='1';
$fechahoy=strftime( "%Y-%m-%d", time() );
//echo $fechahoy."<br>";
//echo $rutF."<br>";
//echo $altura."<br>";
//if (empty($rutF) or empty($cargoF) )//agregar segmento en duro
if ($tallasIng != $tallasP  )
{ 
	echo "<br><br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>No dejar campos incompletos<br><br><center><a href='javascript:window.history.back();'>Volver</a></font></center><br><br><br><br><br><br><br><br>";  
}
else if($tallasIng != $tallasP)
{

	echo "<br><br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Ingrese su estatura<br><br><center><a href='javascript:window.history.back();'>Volver</a></font></center><br><br><br><br><br><br><br><br>";

}
else 
{ // si no esta vacio rut - empty rut
	
	
	$mensaje="";
	$maxBajo=0;
	$maxBajoVaron=0;
	$maxBajoNuevo=0;
	$maxBajoNuevoV=0;
	
	
// validacion medidas OJO DESCOMENTAR if(empty($altura) or $altura == "-")

	if(empty($altura) or $altura == "-")
	{
		$mensaje="<br><br><br><center><font face='BCH Beta Light' color='#003366'  size='+2'>Debe ingresar su estatura<br><br><center><a href='javascript:window.history.back();'>Volver</a></font></center><br><br><br><br><br><br><br><br>";
	}
	
	if( $idnego == "XX" or  $idnego == "XX" or  $idnego == "XX" or  $idnego == "XX" )
	{
		if(empty($busto) or empty($cadera) or empty($cintura))
		{	
			$mensaje= $mensaje."<br><br><br><center><font face='BCH Beta Light' color='#003366'  size='+2'>Debe ingresar todas las medidas solicitadas<br><br><center><a href='javascript:window.history.back();'>Volver</a></font></center><br><br><br><br><br><br><br><br>";		
		}
	}
	

// validacion cantidades

//echo "TipoFincionario=".$tipoF."<br />";


//	$sq9 = mysql_query("SELECT * FROM prenda where IDNegocio= '".$idnego ."' and Genero= '".$genero1."'  and anno = '".$anno."' and Temporada = '".$temporada."' ");
	$sq9 = mysql_query("SELECT * FROM prenda where IDNegocio= '".$idnego ."' and Genero= '".$genero1."' and Estado = '".$tipoF."'  ");
	while ($fil9 = mysql_fetch_array($sq9))
	{				
		//if($fil9['Descripcion']=="PANTALON" or $fil9['Descripcion']=="FALDA")
			if($fil9['Cantidad'] == 0 and $fil9['Genero'] == "DAMA")		
			{			
				$maxBajo=  $maxBajo + $_POST['cant'.$fil9['ID']] + $_POST['cantO'.$fil9['ID']];					
				//echo "cant=".$_POST['cant'.$fil9['ID']]."cant0=".$_POST['cantO'.$fil9['ID']]."<br>";								
			}
			if($fil9['Cantidad'] == 0 )		
			{			
				$maxBajoVaron=  $maxBajoVaron + $_POST['cant'.$fil9['ID']] + $_POST['cantO'.$fil9['ID']];			
			}
			
			/*
			if($fil9['Cantidad'] == 0 and $fil9['Genero'] == "DAMA")		
			{			
				$maxBajoNuevo=  $maxBajoNuevo + $_POST['cant'.$fil9['ID']] + $_POST['cantO'.$fil9['ID']];					
				//echo "cant=".$_POST['cant'.$fil9['ID']]."cant0=".$_POST['cantO'.$fil9['ID']]."<br>";		
			}
			if($fil9['Cantidad'] == 0 )		
			{			
				$maxBajoNuevoV=  $maxBajoNuevoV + $_POST['cant'.$fil9['ID']] + $_POST['cantO'.$fil9['ID']];			
			}
			*/
			
			//$cant1 = $cant1 + $_POST['cant'.$fil9['ID']];
			//$cant0 = $cant0 + $_POST['cantO'.$fil9['ID']];
			
			//echo "cant= ".$_POST['cant'.$fil9['ID']]."<br>";
			//echo "cantO= ".$_POST['cantO'.$fil9['ID']]."<br>";
			
		//	echo "talla=".$_POST['talla'.$fil9['ID']];		
			//if($fil9['Tipo'] != "SINTALLA" and $fil9['Ubicacion'] != "ABAJOP" and $fil9['Ubicacion'] != "ABAJOF")			
			if($fil9['Tipo'] != "SINTALLA" )
			{
				
				if(!empty($_POST['talla'.$fil9['ID']]))				
				{				
				//$mensaje =  "<br><br><br><center><h2>aca: POR FAVOR INGRESE TALLAS Y/O ESTATURA</h2><br><a href='frm.php'>Volver</a></center>"; 
					if($_POST['talla'.$fil9['ID']]!="N/A")
					{
						$tallasIng = $tallasIng  + 1;
					}			
					
				}
				
			}			
			
		
	}//end while prenda
	//// fin validacion cantidades
		//echo "MAXBAJO=".$maxBajo."-CANTBAJO=".$CantBajo."-Genero=".$genero1."<br />";
		// prueba y ve que valores arroja
		//OK, MIRA CUANDO BORRO ESO QUEDA BIEN, PERO NO DEJA INGRESAR LOS DATOS DE VARONES.no esta pasando el genero bdesde el frm
		//PRUEBO IGUAL
		//$sq9P = mysql_query("SELECT Distinct Descripcion FROM prenda where IDNegocio= '".$idnego ."' and Genero= '".$genero1."' and Tipo != 'SINTALLA'  and anno = '".$anno."' and Temporada = '".$temporada."'");
		
		$sq9P = mysql_query("SELECT Distinct Descripcion FROM prenda where IDNegocio= '".$idnego ."' and Genero= '".$genero1."' and Tipo != 'SINTALLA' and Estado='".$tipoF."' ");
		
		while ($fil9P = mysql_fetch_array($sq9P))
		{	
		//echo $fil9P['Descripcion']."<br />";
			$tallasP = $tallasP  + 1;
		}
		if($maxBajo > $CantBajo and $genero1 == "DAMA")
		{
				$mensaje =  "<br><br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Cantidad de partes de abajo supera el m&aacute;ximo de ".$CantBajo." prendas seg&uacute;n combinaci&oacute;n<br><br><center><a href='javascript:window.history.back();'>Volver</a></font></center><br><br><br><br><br><br><br><br>"; 
		 }			
		if($maxBajo < $CantBajo and $genero1 == "DAMA"){
		//aca debiera entrar si pones mas cantidades de las q se puede, 
echo "maxBajo=".$maxBajo."/CantBajo=".$CantBajo."/genero1=".$genero1."<br>";
				$mensaje =  "<br><br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Debe ingresar  ".$CantBajo." prendas seg&uacute;n combinaci&oacute;n<br><br><center><a href='javascript:window.history.back();'>Volver</a></font></center><br><br><br><br><br><br><br><br>"; 
		}
					
		if($maxBajoVaron > $CantBajoVaron and $genero1 == "VARON")
		{
				$mensaje =  "<br><br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Cantidad de partes de abajo supera el m&aacute;ximo de ".$CantBajoVaron." prendas seg&uacute;n combinaci&oacute;n<br><br><center><a href='javascript:window.history.back();'>Volver</a></font></center><br><br><br><br><br><br><br><br>"; 
		 }			
		if($maxBajoVaron < $CantBajoVaron and $genero1 == "VARON"){
				$mensaje =  "<br><br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Debe ingresar  ".$CantBajoVaron." prendas seg&uacute;n combinaci&oacute;n<br><br><center><a href='javascript:window.history.back();'>Volver</a></font></center><br><br><br><br><br><br><br><br>"; 
		}
		
		
		
		//echo "  tallasIng:  ".$tallasIng."  tallasP:  ".$tallasP."<br />";
		if($tallasIng != $tallasP){
				$mensaje =  "<br><br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Debe ingresar TODAS las tallas<br><br><center><a href='javascript:window.history.back();'>Volver</a></font></center><br><br><br><br><br><br><br><br>"; 
		}





if($mensaje=="")
{

//$sq9 = mysql_query("SELECT * FROM prenda where IDNegocio= '".$idnego ."' and Genero= '".$genero1."' and anno = '".$anno."' and Temporada = '".$temporada."'  ");
$sq9 = mysql_query("SELECT * FROM prenda where IDNegocio= '".$idnego ."' and Genero= '".$genero1."'   and Estado='".$tipoF."' ");
$numeroRegistros=mysql_num_rows($sq9);
$res8 = mysql_query($sql8);

//echo "linea 352: SELECT * FROM prenda where IDNegocio= '".$idnego ."' and Genero= '".$genero1."'  ";					


	if(mysql_affected_rows())
	{  //echo "<br><br><br><h1><div align='center'>Actualizado</div></h1>";	

  		while ($fil9 = mysql_fetch_array($sq9))
		{		
		//echo "linea 352: SELECT * FROM prenda where IDNegocio= '".$idnego ."' and Genero= '".$genero1."'  ";					
			//$sql = "Update tallaje set TallaFinal = '".$_POST['talla'.$fil9['ID']]."' , 	FechaModificacion='".$fechahoy."', Cantidad='".$fil9['Cantidad']."' , Observacion='".$maternal."' , LargoManga='".$_POST['LargoManga'.$fil9['ID']]."'  , Largo='".$_POST['LargoManga'.$fil9['ID']]."'   , Maternal= '".$maternal."'  ,FechaIngreso = '".$fechahoy."'   Where RutFun= '".$rutFo."' and IDProducto = '".$fil9['ID']."' " ;				
			
		if($fil9['Cantidad'] != '0')
		{	
		
		$sql = "Update tallaje set  TallaFinal = '".$_POST['talla'.$fil9['ID']]."' ,	FechaModificacion='".$fechahoy."', Cantidad='".$fil9['Cantidad']."' , Observacion='".$maternal."' , LargoManga='".$_POST['LargoManga'.$fil9['ID']]."'  , Largo='".$_POST['LargoManga'.$fil9['ID']]."'   , Maternal= '".$maternal."'  ,FechaIngreso = '".$fechahoy."'   Where RutFun= '".$rutFo."' and IDProducto = '".$fil9['ID']."' " ;
		
		//echo "update linea 359: ".$sql."<br />";
		
				
		mysql_query($sql);
		
		}else{
		
		$sql = "Update tallaje set  TallaFinal = '".$_POST['talla'.$fil9['ID']]."' , FechaModificacion='".$fechahoy."', Cantidad='".$_POST['cant'.$fil9['ID']]."' , Observacion='".$maternal."' , LargoManga='".$_POST['LargoManga'.$fil9['ID']]."'  , Largo='".$_POST['LargoManga'.$fil9['ID']]."'   , Maternal= '".$maternal."'  ,FechaIngreso = '".$fechahoy."'   Where RutFun= '".$rutFo."' and IDProducto = '".$fil9['ID']."' " ;
		
		//echo "update linea 368: ".$sql."<br />";
		mysql_query($sql);					
		}
	
		//echo "sql= ".$sql."<br />";	
		
		
		$sqta = "SELECT TallaFinal, Confeccion FROM tallaje where RutFun= '".$rutFo."'  and Confeccion = '".$fil9['Descripcion']."' and TallaFinal != ''  ";			
		$resta = mysql_query($sqta);		
//		echo "sql= ".$sqta."<br />";				
		$tallaC = "";
		while ($filtall = mysql_fetch_array($resta))
		{
		
		//echo "tf= ".$filtall['TallaFinal']." .conf=".$filtall['Confeccion']." post=".$_POST['talla'.$fil9['ID']]."<br />";
		
			if(!empty($filtall['TallaFinal']))
			{
				$tallaC = $filtall['TallaFinal'];	
			}																
		}		
		
		if(!empty($_POST['talla'.$fil9['ID']]))
		{
			
		$sqtaup = "update tallaje set TallaFinal = '".$_POST['talla'.$fil9['ID']]."' where RutFun= '".$rutFo."' and Confeccion = '".$fil9['Descripcion']."' ";
		//echo "update linea 394: ".$sqtaup."<br />";
			
		$rstaup = mysql_query($sqtaup);							
		
		}else{
		$sqtaup = "update tallaje set TallaFinal = '".$tallaC."' where RutFun= '".$rutFo."' and Confeccion = '".$fil9['Descripcion']."' ";	
		//echo "update linea 400: ".$sqtaup."<br />";
		
		$rstaup = mysql_query($sqtaup);	
		
		}
		
		
		$sqtal = "SELECT LargoManga, Confeccion FROM tallaje where RutFun= '".$rutFo."'  and Confeccion = '".$fil9['Descripcion']."' and LargoManga != ''";			
		$restal = mysql_query($sqtal);		
		$largoC = "";
		while ($filtalll = mysql_fetch_array($restal))
		{
		
			if(!empty($filtalll['LargoManga']))
			{
				$largoC = $filtalll['LargoManga'];	
			}																
		}		
		
		if(!empty($_POST['LargoManga'.$fil9['ID']]))
		{
			
		$sqtaupl = "update tallaje set LargoManga = '".$_POST['LargoManga'.$fil9['ID']]."' where RutFun= '".$rutFo."' and Confeccion = '".$fil9['Descripcion']."' ";	
		//echo "update linea 423: ".$sqtaupl."<br />";
		
		$rstaupl = mysql_query($sqtaupl);							
		
		}else{
		$sqtaupl = "update tallaje set LargoManga = '".$largoC."' where RutFun= '".$rutFo."' and Confeccion = '".$fil9['Descripcion']."' ";	
		//echo "update linea 429: ".$sqtaupl."<br />";
		
		$rstaupl = mysql_query($sqtaupl);	
		
		}
				
		$tallaC = "";
		$largoC = "";
		
		
	
	} //mientras haya prenda por negocio seleccionado	


//Talla 
	
		
		
} //  fin si hay rut en tallaje




////********////

/////  despues de insertar en tallaje, para los dos casos (si existe o no en tallaje) actualiza funcionarios  y login  
$sql2 = "Update funcionarios set  Nombre = '".$nomF."', Email = '".$mailF."' , ApellidoP = '".$appF."', ApellidoM = '".$appM."', Altura = '".$altura."', Busto = '".$busto."', Cadera = '".$cadera."', Cintura = '".$cintura."' , Manga = '".$manga."', EstadoT = 'OK' , Maternal = '".$maternal."'  ,FechaTalla = '".$fechahoy."'  ,IDNegocio = '".$idnego."' , Manga = '".$observacion."' Where Rut ='".$rutF."' " ;
	mysql_query($sql2);


$sql3 = "Update login set  email = '".$mailF."', Rol='3' Where Rut= '".$rutF."' " ;
	mysql_query($sql3);


$sqlTa = "delete from tallaje Where RutFun= '".$rutF."' and (Cantidad = '0' or Cantidad = '' or TallaFinal = '') " ;
	mysql_query($sqlTa);

$sqlTe = "delete from tallaje_temp Where RutFun= '".$rutF."'  " ;
	mysql_query($sqlTe);

$sending = "T";


$message = "
<html>
<head>
<title>Comprobante</title>
</head>
<body>";


// enviar mail
$nombre = $nomF;
$mail = $mailF;
//$empresa = $_POST['empresa'];
$asunto = "Confirmacion tallas";

//$header = 'Desde: ' . $mail . " ";
//$mensaje .= "Su e-mail es: " . $mail . " ";



$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= 'From: <uniformes@bancochile.cl>' . "\r\n";






$message = $message . "<left><font face='BCH Beta Light' color='#000000' size='+1'><p>
Estimado (a):
	Te confirmamos que tus tallas fueron ingresadas y registradas correctamente.</p>
	 <p>
<p>La información ingresada es la siguiente:<br></p></ br></font></left>";

	echo "<br><center><font face='BCH Beta Light' color='#003366' size='+2'> SUS DATOS FUERON INGRESADOS AL SISTEMA<br><A></font><br></left>";

//// DATOS INGRESADOS PARA IMPRIMIR 



?>
<center>

<table border="1" cellpadding="00" width="100%" cellspacing="00" class="tabla">

<tr class="modo1x">
<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS CONFIRMADOS</h3></div></td></tr>
</tr>
<tr class="modo1">
<th bgcolor='#FFFFFF'>N&uacute;mero Ficha</th>
<th bgcolor='#FFFFFF'>Fecha Confirmaci&oacute;n Productos</th>
</tr>

<?

$queryf=mysql_query("select * from funcionarios where Rut = '".$rutF."' ");
while ($filasf=mysql_fetch_array($queryf))
{

echo '<tr class="modo2">';
//echo "<td align='center'><b>".$filasf['ID']."</b></td>";
echo "<td align='center'><b>".$filasf['ID']."</b></td>";
/******** FECHA CONFIRMACION **************/
$query2=mysql_query("select * from tallaje where RutFun = '".$rutF."' ORDER BY IDProducto ");
if ($filas2=mysql_fetch_array($query2))
{
$message = $message . "<td align='center'><b>".cambiaNormal($filas2['FechaModificacion'])."</b></td>";
echo "<td align='center'><b>".cambiaNormal($filas2['FechaModificacion'])."</b></td>";
}
$message = $message . "</tr></table>";
echo "</tr></table>";



/************************/
//$message = $message . "<table><tr><th colspan='4'>ATOSPESSONALES</th></tr><tr>"
$message = $message . "<table border='1' width='600'><tr><th colspan='4'  bgcolor='#999B9A'><font color='#FFFFFF'>DATOS PERSONALES</font></th></tr><tr>"
. "<th  bgcolor='#FFFFFF'>Rut</th>"
. "<th  bgcolor='#FFFFFF'>Nombre</th>"
. "<th  bgcolor='#FFFFFF'>Red</th>"
. "</tr>"
. "<tr  bgcolor='#FFFFFF'>"
."<td align='center'>".$filasf['Rut']."</td><td align='center'>".$filasf['ApellidoP']." ".$filasf['ApellidoM'].", ".$filasf['Nombre']."</td><td align='center'>".$filasf['Cargo']."</td></tr></table>";

?>
<table border="1" cellpadding="00" width="100%" cellspacing="00" class="tabla">
<?

echo "<br>";
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS PERSONALES</h3></div></td></tr>';
echo "<tr class='modo1'>";
echo "<th  bgcolor='#FFFFFF'>Rut</th>";
echo "<th  bgcolor='#FFFFFF'>Nombre</th>";
echo "<th  bgcolor='#FFFFFF'>Red</th>";
echo "</tr>";
echo "<tr  class='modo2'>";
echo "<td align='center'>".$filasf['Rut']."</td><td align='center'>".$filasf['ApellidoP']." ".$filasf['ApellidoM'].", ".$filasf['Nombre']."</td><td align='center'>".$filasf['Cargo']."</td></tr></table>";

/**************EMPRESA Y SUCURSAL******************/

//$message = $message . "<table><tr><th colspan='4'>DATOS PERSONALES</th></tr><tr>"
$message = $message . "<table border='1' width='600'><tr><th colspan='4'  bgcolor='#999B9A'><font color='#FFFFFF'>MEDIDAS</font></th></tr><tr>"
. "<th  bgcolor='#FFFFFF'>Estatura</th>"
. "<th  bgcolor='#FFFFFF'>Busto</th>"
. "<th  bgcolor='#FFFFFF'>Cintura</th>"
. "<th  bgcolor='#FFFFFF'>Cadera</th>"
. "</tr>"
. "<tr  bgcolor='#FFFFFF'>"
."<td align='center'>".$filasf['Altura']."</td><td align='center'>".$filasf['Busto']."</td><td align='center'>".$filasf['Cintura']."</td><td align='center'>".$filasf['Cadera']."</td></tr></table>";

?>
<table border="1" cellpadding="00" width="100%" cellspacing="00" class="tabla">
<?

echo "<br>";
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>MEDIDAS</h3></div></td></tr>';
echo "<tr class='modo1'>";
echo "<th  bgcolor='#FFFFFF'>Estatura</th>";
echo "<th  bgcolor='#FFFFFF'>Busto</th>";
echo "<th  bgcolor='#FFFFFF'>Cintura</th>";
echo "<th  bgcolor='#FFFFFF'>Cadera</th>";
echo "</tr>";
echo "<tr  class='modo2'>";
echo "<td align='center'>".$filasf['Altura']."</td><td align='center'>".$filasf['Busto']."</td><td align='center'>".$filasf['Cintura']."</td><td align='center'>".$filasf['Cadera']."</td></tr></table>";



/**************EMPRESA Y SUCURSAL******************/

$querysuc=mysql_query("select * from sucursal where Codigo = '".$filasf['IDSucursal']."' ");
while ($filasuc=mysql_fetch_array($querysuc))
{ 

//echo $filasf['IDSucursal']."<br>";
//echo $filasuc['IDEmpresa']."<br>";

	//$queryemp=mysql_query("select * from empresa where ID = '".$filasuc['IDEmpresa']."' ");
	//while ($filaemp=mysql_fetch_array($queryemp))
	//{


$message = $message . "<table border='1' width='600'><tr><th colspan='4' bgcolor='#999B9A'><font color='#FFFFFF'>DATOS SEGMENTO Y DIRECCI&Oacute;N</th></tr><tr>"
. "<th  bgcolor='#FFFFFF'>Segmento</th>"
. "<th  bgcolor='#FFFFFF'>Region</th>"
. "<th  bgcolor='#FFFFFF'>Comuna</th>"
. "<th  bgcolor='#FFFFFF'>Direcci&oacute;n</th>"
. "</tr>"
. "<tr  bgcolor='#FFFFFF'>"
."<td align='center'>".$segmentoN."</td><td align='center'>".$filasuc['Region']."</td><td align='center'>".$filasuc['Comuna']."</td><td align='center'>".$filasuc['Direccion']."</td></tr></table>";


/*echo "<th  bgcolor='#CCCCCC'>Cod Sucursal</th>"."<th  bgcolor='#CCCCCC'>Sucursal</th>"."<th  bgcolor='#CCCCCC'>Direccion</th>"."</tr>"
."<tr  bgcolor='#EFEFEF'>".
"<td>".$filaemp['RFantasia']."</td><td>".$filasuc['Nombre']."</td><td>".$filasuc['SucursalR']."</td><td>".$filasuc['Direccion']."</td></tr></table>";
*/

?>
<table border="1" cellpadding="00" width="100%" cellspacing="00" class="tabla">
<?

echo "<br>";
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>SEGMENTO Y UBICACI&Oacute;N</h3></div></td></tr>';
echo "<tr class='modo1'>";
echo "<th  bgcolor='#FFFFFF'>Segmento</th>";
echo "<th  bgcolor='#FFFFFF'>Direcci&oacute;n</th>";
echo "<th  bgcolor='#FFFFFF'>Regi&oacute;n</th>";
echo "</tr>";
echo "<tr class='modo2'>";
echo "<td align='center'>".$segmentoN."</td><td align='center'>".$filasuc['Direccion'].", ".$filasuc['Comuna']."</td><td align='center'>".$filasuc['Region']."</td></tr></table>";
	

	//}
}
/***************************/

/************TABLA PRODUCTOS Y TALLAS*********/

$message = $message . "<table border='1'  width='600'><tr><th colspan='4' bgcolor='#999B9A'><font color='#FFFFFF'>DATOS PRODUCTOS</th></tr>".
"<tr>"
."<th  bgcolor='#FFFFFF'>Prenda</th>"
."<th  bgcolor='#FFFFFF'>Cantidad</th>"
."<th  bgcolor='#FFFFFF'>Talla</th>"
."<th  bgcolor='#FFFFFF'>Largos</th>";
//echo "<th  bgcolor='#CCCCCC'>Largo</th>"

if(!empty($maternal)){
$message = $message . "<th  bgcolor='#FFFFFF'>Maternal</th>";
}

$message = $message . "</tr>";


?>
<table border="1" cellpadding="00" width="100%" cellspacing="00" class="tabla">
<?

echo "<br>";
//echo "<tr><td colspan='3'><hr noshade></td></tr>";
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>PRODUCTOS SOLICITADOS</h3></div></td></tr>';
echo "<tr class='modo1'>";
echo "<th  bgcolor='#FFFFFF'>Prenda</th>";
echo "<th  bgcolor='#FFFFFF'>Cantidad</th>";
echo "<th  bgcolor='#FFFFFF'>Talla</th>";
echo "<th  bgcolor='#FFFFFF'>Largos</th>";
//echo "<th  bgcolor='#CCCCCC'>Largo</th>";
if(!empty($maternal))
{
	echo "<th  bgcolor='#FFFFFF'>Maternal</th>";
}

echo "</tr>";

$query=mysql_query("select *  from tallaje where RutFun = '".$rutF."' ORDER BY IDProducto ");
while ($filas=mysql_fetch_array($query))
{

$message = $message . "<tr bgcolor='#FFFFFF'>";
echo "<tr class='modo2'>";
	/**** 	prendas		**/
	$queryp=mysql_query("select Descripcion , Modelo from prenda where ID='".$filas['IDProducto']."' ORDER BY ID ASC");
	while ($filasp=mysql_fetch_array($queryp))
	{	
	$message = $message . "<td align='center'>".$filasp['Modelo']."</td>";
	echo "<td align='center'>".$filasp['Modelo']."</td>";
	}//while prenda	
	$queryCant=mysql_query("select * from tallaje where RutFun = '".$rutF."' and IDProducto = '".$filas['IDProducto']."' ");
	
	if($filasCant=mysql_fetch_array($queryCant)){
		$message = $message .  "<td align='center'>".$filasCant['Cantidad']."</td>";
		echo "<td align='center'>".$filasCant['Cantidad']."</td>";
	}else{
		$message = $message . "<td>N</td>";
		echo "<td align='center'>N</td>";
	}	
	
	$message = $message . "".
	"<td align='center'>&nbsp;".$filas['TallaFinal']."</td>".
	"<td align='center'>&nbsp;".$filas['LargoManga']."</td>";
	
	 
	 if(!empty($maternal))
	 {
	 $message = $message ."<td  align='center'>".$filas['Maternal']."</td>";
	 }
	 
	echo "<td align='center'>".$filas['TallaFinal']."</td>";
	echo "<td align='center'>&nbsp;".$filas['LargoManga']."</td>";
	//echo "<td>".$filas['Largo']."</td>";
	
	if(!empty($maternal))
	{
		echo "<td>".$filas['Maternal']."</td>";
	}
	
	$message = $message . "</tr>";
echo "</tr>";
	
}//while tallaje

	$message = $message . "</table>";


//$message = $message . "<table><tr><th colspan='4'>DATOS PERSONALES</th></tr><tr>"
$message = $message . "<table border='1' width='600'><tr><th colspan='4'  bgcolor='#999B9A'><font color='#FFFFFF'>OBSERVACION</font></th></tr><tr>"
. "</tr>"
. "<tr  bgcolor='#FFFFFF'>"
."<td align='center'>".$filasf['Manga']."</td></tr></table>";

?>
<table border="1" cellpadding="00" width="100%" cellspacing="00" class="tabla">
<?

echo "<br>";
echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>OBSERVACION</h3></div></td></tr>';
echo "<tr  class='modo2'>";
echo "<td align='center'>".$filasf['Manga']."</td></tr></table>";



}//while funcionarios


if($sending=="T")
{

$message = $message . "</table><font face='BCH Beta Light' color='#000000' size='+1'>
<p>
Cordialmente,
</p>
<p>
Uniformes Banco de Chile</p></font></body>
</html>
";


//echo "</br>".$message;
mail($mail,$asunto,$message,$headers);
}

?>
</table>
<p><br>

  <td colspan="8"><font align='center' color="#003366"><div align="center"><h3>ESTE COMPROBANTE ES EL RESPALDO DE SU SOLICITUD.<br> UNA COPIA FUE ENVIADA A SU CORREO.</h3></div></font></td>

<div align="center">
      <table width="920" border="0">
        <tr>
<br>
          <td width="920"><div align="center"><a href='cerrar_sesion.php'><img src="img/finalizar.jpg" width="90" height="31" border="0" /></a></div></td>
        </tr>
  </table>

            
        <h3>
        </a> 
      
      
      
      
      
        <?
}//empty rut
else{
echo  "<br><br><br><center><h2>".$mensaje."</h2><br></center>";
}

}


echo "<br>";

// Si necesita modificar sus datos, ingrese con su rut como nombre de usuario y password a:</h3><a href='frm.php'>www.sistal.cl
?>
</DIV>
      </p>
    </div>
</body>
</html>



<?php 
  //} // SI TIENE PERMISOS, ESTADO != RECHAZADO
//}//if isset usuario
//include 'pie.php';
/*
}
else
{session_destroy();
 header("Location: intranet.php");}
}
*/

?>