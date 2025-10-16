<?php 
session_start();
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<?
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4 or $_SESSION["k_rol"]==1)
  {   
?>

<? 
include 'conexion.php';
include 'cabecera2.php';


?>

<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>


<link rel="stylesheet" href="css/menuBC.css" type="text/css" />
<!--[if IE 6]><style>#menu ul li.nivel1 {margin-bottom:-1px}</style><![endif]-->
<!--[if IE 7]><style>#menu ul li.nivel1 {margin-bottom:-2px}</style><![endif]-->

<!-- contenido javascript -->

<script language="JavaScript" src="js/checkbox.js" type="text/javascript"></script>
<script language="JavaScript" src="js/jquery-1.3.2.min.js" type="text/javascript"></script>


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

<!-- fin menu vertical desplegable --></td>
<td width="964" valign="top">

<div align="left"  >
  <div align="left">
    <?
//include 'conexion.php';
//include 'cabecera2.php';
include 'cambia_fecha.php';

$idNegocio = $_GET['emp'];
$emp =  $_GET["emp"];

$sexo =  $_POST["sexo"];


//echo "POST=".$_POST["sexo"]."<br>";



//////************** consultas de tabla
if(!empty($sexo))
{

	$criterio = "where Estado!='PENDIENTE' and Estado!='ACEPTADO' and Estado!='CERRADO' and Estado!='RECHAZADO' and Estado!='EGRESADO' and Estado!='L_MEDICA' and Estado!='NO_APLICA' and Estado!=''";
	$txt_criterio = "";
	if ($_GET["criterio"]!="")
	{
		$txt_criterio = $_GET["criterio"];
		$criterio = " where Estado!='PENDIENTE' and Estado!='ACEPTADO' and Estado!='CERRADO' and Estado!='RECHAZADO' and Estado!='EGRESADO' and Estado!='L_MEDICA' and Estado!='NO_APLICA' and Estado!='' and (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
	
	}

}else
{

//echo  "busqueda sin se";
	//$qry=mysql_query("SELECT * FROM prenda where  order by ID ASC");
	//$t=mysql_num_rows($qry);
	

	$criterio = "where Estado!='PENDIENTE' and Estado!='ACEPTADO' and Estado!='CERRADO' and Estado!='RECHAZADO' and Estado!='EGRESADO' and Estado!='L_MEDICA' and Estado!='NO_APLICA' and Estado!=''";
	$txt_criterio = "";
	if ($_GET["criterio"]!="")
	{
	$txt_criterio = $_GET["criterio"];
	$criterio = " where Estado!='PENDIENTE' and Estado!='ACEPTADO' and Estado!='CERRADO' and Estado!='RECHAZADO' and Estado!='EGRESADO' and Estado!='L_MEDICA' and Estado!='NO_APLICA' and Estado!='' and (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
	
	}
	
	
}


$sql="SELECT * FROM funcionarios ".$criterio ;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );



$numeroRegistros=mysql_num_rows($res);
if($numeroRegistros<=0)
{
    echo "<div align='left'>";
    echo "<font face='BCH Beta Light' color='#003366' size='+1'>No se encontraron resultados, busque nuevamente</font>";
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
$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY IDNegocio, Estado ASC LIMIT ".$limitInf.",".$tamPag;
$res=mysql_query($sql);

if(empty($sexo))
{
//////////fin consulta con limites
$sqld=mysql_query("select * from funcionarios where Estado!='PENDIENTE' and Estado!='ACEPTADO' and Estado!='CERRADO' and Estado!='RECHAZADO' and Estado!='EGRESADO' and Estado!='L_MEDICA' and Estado!='NO_APLICA' and Estado!='' order by DespachoN DESC ");

}
else{
$sqld=mysql_query("select * from funcionarios where Estado!='PENDIENTE' and Estado!='ACEPTADO' and Estado!='CERRADO' and Estado!='RECHAZADO' and Estado!='EGRESADO' and Estado!='L_MEDICA' and Estado!='NO_APLICA' and Estado!='' and Sexo = '" . $sexo . "' order by DespachoN DESC ");
}


if(mysql_affected_rows())
{ 

	if($fil=mysql_fetch_array(mysql_query($sql)))
	{		
		//$ndes=$fil['DespachoN'];
		//$fdes=$fil['Despacho'];
	}
	
	$numd= $ndes+1;
 	echo $fdes;
	$fdesa=cambiaNormal($fdes);	
}
else 
{

 echo $fdes;
 $fdesa=cambiaNormal($fdes);
$ndes='0';
$numd='1';
echo "<b></b>";
}



$sql4="Select * From negocio where ID='".$emp."'";
$result4=mysql_query($sql4);


while ($row4=mysql_fetch_array($result4))
  { 
   // echo '<option value="'.$row4["ID"].'">'.$row4["RFantasia"]; 
echo '<h3><font color="#003366" face="BCH Beta Light" size="+1">'.$row4["Nombre"].'</font></h3><br>';
  }
?>

<h3><font color="#003366" face='BCH Beta Light' size='+1'>Total <? echo $numeroRegistros ;?> </font><font color="#003366" face='BCH Beta Light' size='+1'>Funcionarios disponible para cierre de temporada</font></h3>
</div>


<br />
<div align="left">
<table width="102%">
<tr>
<?
//Actual
//echo '<form name="form" action="pdFaOk1dgtC.php method="post">';
echo '<form name="form" action="pdFaOk1dgtC.php" method="post">';
//Este formulario se debe cerrar </form> antes de abrir el otro, ya que no se puede poner un formulario dentro de otro

//aca abria que poner el boton para que mande le formulario... solo basta con el porq al mandarlos todos no se necesita mas campos de texto... solo la consulta sql

echo '</form>'; // aca se cierra el formulario, pero no va a hacer nada porq adentro no hay ningun boton ni campo de texto, select... etc

?>


<td align="left" width="31%"><font color="#003366" face='BCH Beta Light' size='+1'><b></b><b></b><b></b></font></td>
<td width="12%"></form>


<?
//Actual... el problema es que no cerraste la action con la comilla , despues del pdFaOk1dgC.php

//echo '<form action="pdFaOk1dgC.php method="post" name="nombreform">';
  echo '<form action="pdFaOk1dgC.php" method="post" name="nombreform">';
//
?>


</tr>
</table>
</div>

<table width="100%">
<tr>
  <td align="left" width="57%">
<font color="#003366" face='BCH Beta Light' size='+1'><b></b></font>


<? 
echo '<input type="hidden" name="emp" value="'.$emp.'">';
?>



<input type="submit" value="Enviar Seleccionados"/></td>
  <td>&nbsp;</td>
<tr>

  <td><br />
<a href="javascript:seleccionar_todo()"><font color="#003366" face='BCH Beta Light' size='+1'>Marcar</font></a> |
<a href="javascript:deseleccionar_todo()"><font color="#003366" face='BCH Beta Light' size='+1'>Desmarcar</font></a></td>
</table>


<?
if(isset($txt_criterio))
{
}
//echo "</div>";


echo "<div align='left'>";
echo "<table align='left' width='80%' border='1' cellspacing='0' cellpadding='0'>";
echo "<tr class='modo1'>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Enviar</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rut&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Nombre</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Segmento</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Estado</font></th>";



echo"<tr>";


echo"</tr>";

while ($row=mysql_fetch_array($res))
{

$i++;
$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{

$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
{


echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' >";


echo "<td align='center'><input name='mas".$row['Rut']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$row['Rut']."'></td><td align='left'><font color='#003366'>".$row['Rut']."</font></td><td align='left'><font color='#003366'>".$row['ApellidoP']." ".$row['ApellidoM']." ".$row['Nombre']."</font></td><td align='left'><font color='#003366'>".$row8['Nombre']."</font></td><td align='left'><font color='#003366'>".$row['Estado']."</font></td>";

	
}//while negocio
}//while sucursal

}//while funcionarios}
}/////////////
echo "</table>
	</td></tr></table>";

?>
</form>
  <br>
  <div align="left">
    <table border="0" cellspacing="0" cellpadding="0" align="left">
    <tr><td align="left" valign="top">

    </td></tr>
    </table>
	</div>
</div></td>
</tr></table>
<!-- fin tabla divide pantalla-->




</body>
</html>	
	
	
	
</body>
</html>



<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>