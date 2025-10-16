<?php 
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=gb18030">

<?
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==1)
  {   
  
  $fechahoy=strftime( "%Y-%m-%d", time() );
?>

<? 
include 'conexion.php';
include 'cabecera2.php';


?>


<link rel="stylesheet" href="css/menuBC.css" type="text/css" />
<!--[if IE 6]><style>#menu ul li.nivel1 {margin-bottom:-1px}</style><![endif]-->
<!--[if IE 7]><style>#menu ul li.nivel1 {margin-bottom:-2px}</style><![endif]-->

<!-- contenido javascript -->

<META NAME="googlebot" CONTENT="noarchive,nofollow"> 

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


<!-- fin contenido javascript -->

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
//parametroe que se reciben del menu (la opcion de negocio como vigilatesm, mujeres , etc)
$idNegocio = $_GET['emp'];
$emp = $_GET['emp']; 

?>


<p> </p>
<table border="0" width="100%"><tr>
<td valign="top" width="238">

<!-- menu vertical desplegable -->
<div id='flyout_menu'>
<ul>

<li><a href='pdFaINDCliente.php'><span>Buscar Trabajador</span></a></li>
<li><a href='editFun.php'><span>Mantenedor</span></a></li>
<li><a href='regPClient.php'><span>Nuevas Solicitudes</span></a></li>
<li><a href='#'><span>Envio a Corte</span></a>
           <ul>	               
		<?
		 $sql4="Select * From negocio ";
	         $result4=mysql_query($sql4);						
		 while ($row4=mysql_fetch_array($result4))
	 	  { 
		  echo "<li><a href='pdFaOk1d.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
		  }
		  ?>
        </ul></li>
		<li><a href='#'><span>Consultas</span></a>   	
      <ul> 
         <li><a href='#'><span>Uniformes en Confeccion</span></a>
		 <ul><?
			 $sql4="Select * From negocio ";
				 $result4=mysql_query($sql4);						
			 while ($row4=mysql_fetch_array($result4))
			  { 
			  echo "<li><a href='pdFaCTCliente.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
			  }
			  ?>
			</ul>
		 </li>
		 <li><a href='#'><span>Curva de Tallas</span></a>
		 <ul><?
			 $sql4="Select * From negocio ";
				 $result4=mysql_query($sql4);						
			 while ($row4=mysql_fetch_array($result4))
			  { 
			  echo "<li><a href='ocCliente.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
			  }
			  ?>
			</ul>		 
		 </li>
		  <li><a href='regPClientST.php'><span>Nuevos ingresos sin Talla</span></a></li>
		  <li><a href='funCECliente.php'><span>Cambios de Direccion</span></a></li>
         <li><a href='funACliente.php'><span>Solicitudes Aprobadas</span></a></li>
		 <li><a href='funRCliente.php'><span>Solicitudes Rechazadas</span></a></li>
         <li><a href='#'><span>Uniformes Despachados</span></a>
		 <ul><?
			 $sql4="Select * From negocio ";
				 $result4=mysql_query($sql4);						
			 while ($row4=mysql_fetch_array($result4))
			  { 
			  echo "<li><a href='pdFaDECliente.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
			  }
			  ?>
			</ul>
		 </li>
		 <li><a href='pdFaENCliente.php'><span>Uniformes Recibidos</span></a></li>
         <li><a href='pdFaRFCliente.php'><span>Uniformes Facturados</span></a></li>
		 <li><a href='#'><span>Resumen Cambios</span></a>
      <ul>
      		<li><a href='pdFaARRCliente.php'><span>Informe Por Persona</span></a></li>
         		<li><a href='pdFaARRPrenda.php'><span>Informe Por Prenda</span></a></li>
       		</ul>
       </ul>
		<li><a href='#'><span>Cambios Solicitados</span></a>
			<ul>	               
		<?
		 $sql4="Select * From negocio ";
	         $result4=mysql_query($sql4);						
		 while ($row4=mysql_fetch_array($result4))
	 	  { 
		  echo "<li><a href='regAClient.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
		  }
		  ?>
        </ul>
		</li>
	<li><a href='#'><span>Facturacion</span></a>
	<ul>	               
		<?
		 $sql4="Select * From negocio ";
	         $result4=mysql_query($sql4);						
		 while ($row4=mysql_fetch_array($result4))
	 	  { 
		  echo "<li><a href='pdF1.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
		  }
		  ?>
        </ul></li>
	<li><a href='#'><span>Exportar Excel</span></a>   	
     <ul>
         <li><a href='pdFaTNeCliente.php'><span>Total Funcionarios</span></a></li>
         <li><a href='#'><span>Tallas Funcionarios</span></a>
		 <ul>	               
		<?
		 $sql4="Select * From negocio ";
	         $result4=mysql_query($sql4);						
		 while ($row4=mysql_fetch_array($result4))
	 	  { 
		  echo "<li><a href='pdC1_eCliente.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
		  }
		  ?>
        </ul>
		  </li>
		  <li><a href='encuesta.php'><span>Encuesta Funcionarios</span></a></li>
		 </ul>
	<li><a href='mPssClient.php'><span>Cambiar Contrase&ntilde;a</span></a></li>
 <li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>
 
 <li></li> <li></li> <li></li>
 <li><a href='#'><span>Nueva Temporada</span></a>
	<ul><li><a href='pdFaOk1dC.php'><span>1. Cierre Temporada</span></a></li>
	<li><a href='pdFaOk1dI.php'><span>2. Inicio Nueva Temporada</span></a></ul></li>
<li><a href='#'><span>Otras Temporadas</span></a>
	<ul><li><a href='pdFaTAe.php'><span>Total Temporada</span></a></li>
	<li><a href='#'><span>Detalle Facturas</span></a><ul>     
		<?
		 $sql4="Select * From negocio ";
	         $result4=mysql_query($sql4);						
		 while ($row4=mysql_fetch_array($result4))
	 	  { 
		  echo "<li><a href='pdF1TA.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
		  }
		  ?>
        </ul></li>
		<li><a href='editFunTA.php'><span>Mantenedor</span></a>
		</ul></ul>
</li>
<!-- fin menu vertical desplegable -->


</td>
<td width="989" valign="top">


<div align="left">

<font face="BCH Beta Light" color="#003366"><div align="left"><h3>NUEVAS SOLICITUDES SIN TALLA</h3>
  </div></font><br />


<?

include 'cambia_fecha.php';



if($_GET["tip"]=="sel")
{
//echo "seleccionados";

$msj="";
//echo  "acc=".$_POST["accionFun"];

if(empty($_POST["accionFun"]))
{
$msj= "<h3 align='center'>Debe seleccionar una acci&oacute;n</h3>";
echo $msj;
$msj= "";
}
else
{

	$accion = $_POST["accionFun"];
	$msj= "";

	if($accion=="RECHAZADO")
	{
		$accion="RECHAZADO";
	}else{
		$accion="CORREO";
	}

	$sql=mysql_query("select * from funcionarios where Estado = 'PENDIENTE' ");
	while($row=mysql_fetch_array($sql))
	{
	   $rutf=$_POST['mas'.$row['Rut']];
	  // echo $rutf."<br>"; 	
  		
  	    if(!empty($rutf)){
  	    
  	    	if($accion=="RECHAZADO")
  	    	{
  	    	$mensaje="";
  	    		$sql2 ="delete from login where Rut = '".$rutf."' ";
			$res2= mysql_query($sql2);
			//echo $sql2."<br>";
			
			$sql3 ="update funcionarios set Estado = 'RECHAZADO' , EstadoT='RECHAZADO' where Rut = '".$rutf."' ";
			mysql_query($sql3);
			//echo $sql3."<br>";
			if(mysql_affected_rows())
			{
				$sqlR="SELECT * FROM funcionarios WHERE Rut = '".$rutf."'	";
				$resR=mysql_query($sqlR);			
				$asunto = "Solicitud de Uniforme Rechazado";			
				while ($rowR=mysql_fetch_array($resR))
				{ 		
					$mail = $rowR['Email'];
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";  //hay que agregar esta cabecera para que lo tome como html 
					$headers .= 'From: <uniformes@bancochile.cl>' . "\r\n";
					
					$mensaje .= "<html><head></head><body> ";
					$mensaje .= "<p>Estimado(a): </p>";
					$mensaje .= "<p>Lamentamos comunicarle que la solicitud de uniforme ingresda fue rechazada por no cumplir con los requisitos. </p>";
					$mensaje .= "<p>No responda este mensaje, ante cualquier duda comunicarse al mail: centroatencionpersonas@bancochile.cl .</p>";
					$mensaje .= "</body></html>";
					
					if(!empty($mail)){					
						mail($mail,$asunto,$mensaje ,$headers);
					}
	
				}
			
			
			}
				
			
			$sql4 ="delete from tallaje where RutFun = '".$rutf."' ";
			mysql_query($sql4);
			//echo $sql4."<br>";
			
			$sql5 ="delete from funcionarios where Rut = '".$rutf."' ";
			mysql_query($sql5);
  	    	
  	    	}else if($accion=="CORREO")
  	    	{
  	    	
  	    	$mensaje = "";
  	    	
  	    	
  	    		$sql2="Update funcionarios Set  Estado='PENDIENTE' where Rut = '".$rutf."' ";
			mysql_query($sql2);
			
			
		
			if(mysql_affected_rows())
			{
				$sqlRm="SELECT Email FROM funcionarios WHERE Rut = '".$rutf."'	";
				$resRm=mysql_query($sqlRm);	
				
				//echo "sql= ".$sqlRm."<br>";		
				
				$asunto = "Ingresar nuevamente al portal para registrar sus tallas";			
				while ($rowRm=mysql_fetch_array($resRm))
				{									
					$mail = $rowRm['Email'];				
				}				
				
				    if(!empty($mail)){
				
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";//hay que agregar esta cabecera para que lo tome como html 
					$headers .= 'From: <uniformes@bancochile.cl>' . "\r\n";
					$mensaje .= "<html><head></head><body>";
					$mensaje .= "<p><font face='BCH Beta Light'>Estimado(a):</font></p> ";
					$mensaje .= "<p><font face='BCH Beta Light'>Mediante el presente, le solicitamos ingresar al portal de tallas para generar nuevamente la solicitud de uniforme, ya que no quedo grabada la que realizo anteriormente.</font></p>";
					$mensaje .= "<p><font face='BCH Beta Light'>No olvide presionar el boton GUARDAR para que sea efectivo y esperar hasta que aparezca el comprobante.</font></p>";
					
					$mensaje .= "<br><p><font face='BCH Beta Light'>Atentamente.</font></p>";
					$mensaje .= "<p><font face='BCH Beta Light'>Uniformes Bancochile</font></p>";
					$mensaje .= "</body></html>";
					
					echo "mail: ".$mail." msj= ".$mensaje."<br>";
					
					mail($mail,$asunto,$mensaje ,$headers);
					
				     }
			
			
			}else{//se mantiene el estado PENDIENTE
			
				$sqlRm="SELECT Email FROM funcionarios WHERE Rut = '".$rutf."'	";
				$resRm=mysql_query($sqlRm);	
				
				//echo "sql= ".$sqlRm."<br>";		
				
				$asunto = "Ingresar nuevamente al portal para registrar sus tallas";			
				while ($rowRm=mysql_fetch_array($resRm))
				{									
					$mail = $rowRm['Email'];				
				}				
				
				    if(!empty($mail)){
				
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";//hay que agregar esta cabecera para que lo tome como html 
					$headers .= 'From: <uniformes@bancochile.cl>' . "\r\n";
					$mensaje .= "<html><head></head><body>";
					$mensaje .= "<p><font face='BCH Beta Light'>Estimado(a):</font></p> ";
					$mensaje .= "<p><font face='BCH Beta Light'>Mediante el presente, le solicitamos ingresar al portal de tallas para generar nuevamente la solicitud de uniforme, ya que no quedo grabada la que realizo anteriormente.</font></p>";
					$mensaje .= "<p><font face='BCH Beta Light'>No olvide presionar el boton GUARDAR para que sea efectivo y esperar hasta que aparezca el comprobante.</font></p>";
					
					$mensaje .= "<br><p><font face='BCH Beta Light'>Atentamente.</font></p>";
					$mensaje .= "<p><font face='BCH Beta Light'>Uniformes Bancochile</font></p>";
					$mensaje .= "</body></html>";
					
					//echo "mail: ".$mail." msj= ".$mensaje."<br>";
					
					mail($mail,$asunto,$mensaje ,$headers);
					
				     }
			
			}
					//echo "update funcionarios set ESTADO = 'ENTREGADO' where ID = '".$rowT["RutFun"]."' <br />"; 	
		
		/////////////////////
	
		
		//////////////////
		
		
		
			$sql3 = "Update login set  Rol='8' Where Rut= '".$rutf."' " ;
			mysql_query($sql3);
		
  	    	
  	    	
  	    	}
  	    
  	    
 		

	    }
	
	}
	
	

}

$_GET["tip"]="";
}else if($_GET["tip"]=="tod")
{


echo "todos";
$_GET["tip"]="";
}
else
{


}
	

	$criterio = "where Estado = 'PENDIENTE'  and EstadoT!='OK' ";
	$txt_criterio = "";
	if ($_GET["criterio"]!="")
	{
	$txt_criterio = $_GET["criterio"];
	$criterio = " where Estado = 'PENDIENTE'  and EstadoT!='OK'  and (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
	

	}


$sql="SELECT * FROM funcionarios ".$criterio;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );




$numeroRegistros=mysql_num_rows($res);
if($numeroRegistros<=0)
{
    echo "<div align='center'>";
    echo "<font face='BCH Beta Light' color='#003366'>No se encontraron resultados, busque nuevamente</font>";
    echo "</div>";
}else
{
    if(!isset($orden))
    {
       $orden="ID";
    }
    $tamPag=10000;
    if(!isset($_GET["pagina"]))
    {
       $pagina=1;
       $inicio=1;
       $final=$tamPag;
    }else{
       $pagina = $_GET["pagina"];
    }
    $limitInf=($pagina-1)*$tamPag;
    $numPags=ceil($numeroRegistros/$tamPag);
    if(!isset($pagina))
    {
       $pagina=1;
       $inicio=1;
       $final=$tamPag;
    }else
	  {
       $seccionActual=intval(($pagina-1)/$tamPag);
       $inicio=($seccionActual*$tamPag)+1;
       if($pagina<$numPags)
       {
          $final=$inicio+$tamPag-1;
       }else{
          $final=$numPags;
       }
       if ($final>$numPags){
          $final=$numPags;
       }
    }
//////////creacion de la consulta con limites
$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY Tipo, ApellidoP, ApellidoM ASC LIMIT ".$limitInf.",".$tamPag;
$res=mysql_query($sql);

/*
if(mysql_affected_rows())
{ 

	if($fil=mysql_fetch_array(mysql_query($sql)))
	{		
		$ndes=$fil['DespachoN'];
		$fdes=$fil['Despacho'];
	}
	
	$numd= $ndes+1;
 	echo $fdes;
	$fdesa=cambiaNormal($fdes);	
}
*/


//////////////
?>



<div align="left">
<table  width="69%">

<tr>
  <td width="24%" height="26" align="left"><font face="BCH Beta Light" color="#003366" size="+1">Avisar a funcionario o rechazar: </font></td>  
  <td align="left" width="27%"><?
echo '<form action="regPClientST.php?tip=sel&emp='.$emp.'" method="post" name="nombreform">';
?>
    <select name="accionFun" >
      <option value=""></option>
      <option value="CORREO">ENVIAR CORREO</option>
      <option value="RECHAZADO">RECHAZAR</option>
    </select>
    </td>
  <td align="left" width="49%"><? 
echo '<input type="hidden" name="emp" value="'.$emp.'">';
?>
      <input type="submit" value="ENVIAR"/></td>
</tr>
</table>

<p><a href="regp1ClienteST.php?emp='.$emp.'" ></a><img src="img/excel.jpg" align="center"></p>
</div>

<table width="100%" >
<td>
<a href="javascript:seleccionar_todo()"><font color="#003366" face='BCH Beta Light' size='+1'>Marcar</font></a> |
<a href="javascript:deseleccionar_todo()"><font color="#003366" face='BCH Beta Light' size='+1'>Desmarcar</font></a>
</td>

</table>


  <?


echo '<table align="left" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';
echo "<tr><td>";
echo '<table align="left" border="1" cellpadding="0" cellspacing="0" width="100%"><tr bgcolor="#FFFFFF" class="small">';
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Enviar</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rut&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Nombre Completo</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Segmento</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Sucursal</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Direccion</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Comuna</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Correo</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Tipo</font></th>";

echo"<tr>";
echo"</tr>";
$model="";
$idmodel="";
$contM=0;



while ($row=mysql_fetch_array($res))
{

	$sql4="Select * From negocio where ID='".$row['IDNegocio']."'";
	$result4=mysql_query($sql4);
	while ($row4=mysql_fetch_array($result4))
	  { 
		$segmento = $row4["Nombre"];
	  }
	

$i++;
$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{



echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")'>";

echo "<td align='center'><input name='mas".$row['Rut']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$row['Rut']."'></td><td align='left'><font color='#003366'>".$row['Rut']."</font></td><td align='left'><font color='#003366'>".$row['ApellidoP']." ".$row['ApellidoM']." ".$row['Nombre']."</font></td><td align='left'><font color='#003366'>&nbsp;".$segmento."</font></td><td align='left'><font color='#003366'>".$row9['Nombre']."</font></td><td align='left'><font color='#003366'>".$row9['Direccion']."</font></td><td align='left'><font color='#003366'>".$row9['Comuna']."</font></td><td align='left'><font color='#003366'>".$row['Email']."</font></td><td align='left'><font color='#003366'>".$row['Tipo']."</font></td>";	


	
}//while sucursal

}//while funcionarios}
}/////////////
echo "</table>
	</td></tr></table>";

?>
  </form>
  </p>
<p><br>
  
</p>
<?php /*?><div align="left">
    <table border="1" cellspacing="0" cellpadding="0" align="left">
    <tr><td align="center" valign="top">
<?
    if($pagina>1)
    {
       echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina-1)."&orden=".$orden."&criterio=".$txt_criterio."'>";
       echo "<font face='verdana' size='-2'>anterior</font>";
       echo "</a> ";
    }
    for($i=$inicio;$i<=$final;$i++)
    {
       if($i==$pagina)
       {
          echo "<font face='verdana' size='-2'><b>".$i."</b> </font>";
       }else{
          echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".$i."&orden=".$orden."&criterio=".$txt_criterio."'>";
          echo "<font face='verdana' size='-2'>".$i."</font></a> ";
       }
    }
    if($pagina<$numPags)
   {
       echo " <a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina+1)."&orden=".$orden."&criterio=".$txt_criterio."'>";
       echo "<font face='verdana' size='-2'>siguiente</font></a>";
   }
//////////fin de la paginacion
?>
    </td></tr>
    </table>
	</div><?php */?>


</div>



</td>

</tr></table>
<!-- fin tabla divide pantalla-->




</body>
</html>



<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>