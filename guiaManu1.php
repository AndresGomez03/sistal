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
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">

<link rel="stylesheet" href="css/menuBC.css" type="text/css" />
<title>SISTAL</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut8").mask("99999999-*");
	
})
</script>
<script type="text/javascript">
function showUser(str)
{
if (str=="")
  {
  document.getElementById("txtHint").innerHTML="";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }

else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }

xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("txtHint").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","guiaManua.php?q="+str,true);
xmlhttp.send();
}
</script>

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

<script>
    $(document).ready(function(){
        $('#mySelect').change(function(){
            myform2.submit();
        });
    });
</script>

<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />
<style type="text/css">
          
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:10px;
    		overflow-x: hidden;
 	    position:relative;	
            }
                      
</style>
</head>
<body class="body">
<?
$fechahoy=strftime( "%Y-%m-%d", time() );

include 'cabecera2.php';
include 'conexion.php';
include 'cambia_fecha.php';

?>


<!-- tabla que divide la pantalla, para verla poner border="1" -->
<table border="0" width="100%"><tr>
<td valign="top" width="237">

<!-- menu vertical desplegable -->
<div id='flyout_menu'>
<ul>

<li><a href='pdC1.php'><span>Cortes Disponibles</span></a></li>
<li><a href='pdFaINDProv.php'><span>Funcionarios</span></a>
 <ul>
	   <li><a href='pdFaINDProv.php'><span>Busqueda</span></a></li>
	   <li><a href='IngMan.php'><span>Ingreso de Tallas</span></a></li>
         <li><a href='arr.php'><span>Registro de Cambios</span></a></li>
         </ul>

<li><a href='#'><span>Procesos</span></a>   	
       <ul>
	     <li><a href='guiaManu.php'><span>Despacho Uniformes</span></a></li>
		 <li><a href='devolucionSet.php'><span>Devoluci&oacute;n Uniforme</span></a></li>
         <li><a href='ingTE.php'><span>Datos Recepci&oacute;n</span></a></li>
		 <li><a href='ingTF.php'><span>Ingreso Factura</span></a></li>
         <li><a href='guiaManuC.php'><span>Despacho Composturas</span></a></li>
		 <li><a href='ingTEC.php'><span>Datos Recepción Composturas</span></a></li>
       </ul>
<li><a href='#'><span>Consultas</span></a>   	
       <ul>
	  	 <li><a href='oc.php'><span>Curva de Tallas</span></a></li>
         <li><a href='pdC1.php'><span>Detalle Despacho</span></a></li>
		 <li><a href='pdSuc.php'><span>Funcionarios por Sucursal</span></a></li>
		 <li><a href='pdFaDE.php'><span>Uniformes Despachados</span></a></li>
		 <li><a href='pdFaEN.php'><span>Uniformes Entregados</span></a></li>
         <li><a href='pdFaRF.php'><span>Uniformes Facturados</span></a></li>
         <li><a href='pdFaARRProv.php'><span>Cambios por Funcionario</span></a></li>
		 <li><a href='pdFaARR.php'><span>Cambios por Prenda</span></a></li>
        </ul>
<li><a href='mPssProv.php'><span>Cambiar Contrase&ntilde;a</span></a></li>
<li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>




<!-- fin menu vertical desplegable --></td>
<td width="1053" valign="top">

<div align="left">



<?


$emp = $_POST['emp'];


$s = 0;
	if(empty($_POST['numDoc'] ))
	{
	
	?>
	<br />
	<br /><br /><br /><br />
	<br />
	<left>
	<p><font color="#003366" face='BCH Beta Light' size='+1'>Debe ingresar n&uacute;mero de gu&iacute;a </font>     
	<p><br />
	  <a href='guiaManu.php<? echo "?emp=".$emp ; ?>'>Volver</a>
	  </left>
		
	
	<?
	}
	else
	{
		
		$sqlR="SELECT * FROM funcionarios WHERE Estado NOT LIKE  'RECHAZADO'
		AND Estado NOT LIKE  'PENDIENTE'
		AND IDNegocio =  '".$emp."'
		AND EstadoT =  'OK'
		AND DespachoN != ''
		AND DespachoN != '0'
		AND Guia = ''
		ORDER BY Rut ASC 
		";
		
		//echo $sqlR."<br />";
		
		$resR=mysql_query($sqlR);
		
		$asunto="Tu uniforme ha sido despachado";
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
		$headers .= 'From: <uniformes@bancochile.cl>' . "\r\n";
		
        while ($rowR=mysql_fetch_array($resR))
		{ 		
				 
				 if($_POST['mas'.$rowR['Rut'] ])
				 {				 
					$rutMail = $rowR['Rut'];
					$sqlUp = "Update funcionarios set  Estado = 'DESPACHO' , Guia = '".$_POST['numDoc']."', Voucher = '".$_POST['numVou']."', EmpTransp = '".$_POST['EmpDes']."', FechaGuia = '".$fechahoy."' Where Rut ='".$rowR['Rut']."' " ;
					//echo $sqlUp."<br />";
					mysql_query($sqlUp);		 
					if(mysql_affected_rows())							
					{
						$s = $s + 1 ;	
						
						$mail = $rowR['Email'];					
						$mensaje .= "<html><head></head><body> ";			
						$mensaje = "<p>Estimado(a): </p>";
						$mensaje .= "<p>Le informamos que su Uniforme ha sido despachado por medio de la empresa de transportes '".$_POST['EmpDes']."'  orden '".$_POST['numVou']."'. </p>";
						$mensaje .= "<p></p>";
						$mensaje .= "<p>Una vez que lo reciba le agradecemos ingresar al portal de uniformes y seleccionar el menu <b>Revisa tu Despacho</b>, para confirmar la recepcion conforme, o bien para gestionar el cambio de prenda. Si tienes problemas para acceder, puedes intentarlo mediante google chrome o algun otro buscador, ademas el portal esta habilitado para utilizarlo desde cualquier ubicacion y dispositivo con conexion a Internet.</p>";
						$mensaje .= "<p>Este correo es solo informativo, favor no responder.</p>";
						$mensaje .= "<p> </p>";
						$mensaje .= "<p> </p>";
						$mensaje .= "<p>Cordialmente</p>";
						$mensaje .= "<p>".$_SESSION["k_nombres"]."</p>";
						
						$mensaje .= "</body></html>";
									
						
						//echo "mensaje:".$mensaje."<br />";
						//echo "mail:".$mail."<br />";
						//echo "mensaje:".$mensaje."<br />";
						
						
						if(!empty($mail)){
						mail($mail, $asunto, utf8_decode($mensaje), $headers);
						}
						
					}										
				 }
		
		}
		
		
		//while fun
		if($s > 0)
		{
			/*
			$sqlR="SELECT * FROM funcionarios WHERE ID = '".$rutMail."'	";
			$resR=mysql_query($sqlR);			
			$asunto = "Estado de Solicitud Uniforme Corporativo ";			
			while ($rowR=mysql_fetch_array($resR))
			{ 		
				$mail = $rowR['Email'];
				
				$headers = "MIME-Version: 1.0" . "\r\n";
				$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
				$headers .= 'From: <uniformes@bancochile.cl>' . "\r\n";
							
				$mensaje = "Estimado(a): ";
				$mensaje .= "Su Uniforme Corporativo fue procesado exitosamente y pr&oacute;ximo a ser despachado. ";
				$mensaje .= "El env&iacute;o a su sucursal est&aacute; programado para el: " . date('d/m/Y', time());
				$mensaje .= ", con n&uacute;mero de Gu&iacute;a: '".$_POST['numDoc']."'. ";
				$mensaje .= "Le solicitamos por favor acusar recepci&oacute;n conforme siguiendo el siguiente enlace: http://www.bancochile.sistal.cl ingresando su rut en nombre de usuario y contrase&ntilde;a. ";
				$mensaje .= "Adem&aacute;s podr&aacute; solicitar cambio de uno o m&aacute;s productos siguiendo los pasos indicados en la p&aacute;gina. ";
				$mensaje .= "No responda este mensaje, ante cualquier duda comunicarse al mail: uniformes@bancochile.cl .";
				
				mail($mail, $asunto, utf8_decode($mensaje), $header);

			}
			*/
		
		
		
		
			echo '<font color="#003366" face="BCH Beta Light" size="+1">Completado</font> <br /><br /><br /><br />';
			?>
			<left>
			<a href='guiaManu.php<? echo "?emp=".$emp ; ?>'>Volver</a>
			</left>
			
			<br /><br /><br /><br /><br /><br /><br /><br /><br />
			<?
		
		}
			
	}


?>

</table>
	
	
</body>
</html>
<br />
<br />

<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>