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
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="css/menuBC.css" type="text/css" />
<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />
<title>SISTAL</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script language="javascript">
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
xmlhttp.open("GET","IngMan.php?q="+str,true);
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



</script>

<style type="text/css">
		.combo
		{
		 width: 70px;
		}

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
             
            .btnGuardar
            {
            background: url(/img/btnGuardar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 45px;
	    width: 130px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
             
            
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

include 'conexion.php';
include 'cambia_fecha.php';
include 'cabecera2.php';

?>


<!-- tabla que divide la pantalla, para verla poner border="1" -->
<table border="0" width="82%">
  <tr>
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
<td width="878" valign="top">

<div align="left">


<?php 

$rut = $_POST["rutFuncionaria"];
//$emp = $_GET["emp"];
//$rut = $_SESSION["k_rut"];
$emp = $_SESSION["k_idnegocio"];

$rt = $_GET["rt"];



$genero1="";

if (isset($_SESSION['k_usuario'])) 
{



?>


	 <div align="center"><FORM name="form1" METHOD="POST" ACTION="IngMan.php?emp=<? echo $emp; ?>">
	   <table width="20%"  border="0" align="center"  >
     <tr>
     <td  align="center"><font face="Calibri" size="+2">Ingrese Rut</font></span></td>
     </tr>
     
     <tr>
     <td width="57%" align="center">
     <input name="rutFuncionaria" type="text" size="0"   maxlength="30" value="<? echo $rt;?>" />     </td>
     </tr>

     <tr>
      <td align="center"><span class="Estilo2"><strong><br />
          <input  name="submit" type="submit"  value="CONTINUAR" />
       </strong></span></td>
       </tr>
  </table>          

</FORM>
</div>

<?


if(!empty($_POST["rutFuncionaria"]))
{
$rut = $_POST["rutFuncionaria"];

  $sqli = mysql_query("SELECT * FROM funcionarios WHERE Rut = '".$rut."' and IDNegocio = '".$emp."' ");
  
 // echo "TotAl".mysql_num_rows($sqli);
  
  if(mysql_num_rows($sqli)<=0)
  { 
  //echo 
 // echo "SELECT * FROM funcionarios WHERE Rut = '".$rut."' and Estado = 'RECHAZADO' ";
   // echo "No existe el rut";
  
	echo "<script> location.replace('\ingFProv.php?emp=".$emp."&rt=".$_POST["rutFuncionaria"]."'); </script>";

 	 //echo "<br><br><br><center><h1>NO TIENE PERMISOS</h1></center>";
  	
  } 
  else 
  {
  
  
//  echo "SELECT * FROM funcionarios WHERE Rut = '".$rut."'  ";
  
  //echo "existe el rut";
  //echo "<center>No se pudo Guardar en la Base Datos, Intentelo Nuevamente</center>";

	$sql = mysql_query("SELECT * FROM funcionarios WHERE Rut = '".$rut."' and IDNegocio='".$emp."'");
	while ($fila = mysql_fetch_array($sql))
	{
	$idsuc = $fila['IDSucursal'];
	$rutF = $fila['Rut'];
	$nomF= 	$fila['Nombre'];
	$appF= 	$fila['ApellidoP'];
	$apmF= 	$fila['ApellidoM'];
	$cargoF= $fila['Cargo'];
	$mailF = $fila['Email'];
	$telF= 	$fila['Telefono'];
	$celF = $fila['Celular'];
	$altF= 	$fila['Altura'];
	$bustoF= $fila['Busto'];
	$cadF= 	$fila['Cadera'];
	$cintF= $fila['Cintura'];
	$mangF= $fila['Manga'];
	$tprom =$fila['TallaPromedio'];
	$dird = $fila['DireccionDespacho'];
	$comun = $fila['Comuna'];
	$regi = $fila['Region'];
	$idNego = $fila['IDNegocio'];	
	$generoooo = $fila['Sexo'];
	$genero1 = $generoooo;
	$genero = $fila['Sexo'];
	$EstadoFun = $fila['Estado'];
	$tipoF = $fila['Tipo'];
	
	
		$sql2 = mysql_query("SELECT * FROM sucursal WHERE Codigo = '$idsuc'");
		while ($fila2 = mysql_fetch_array($sql2))
		{
		$idemp = $fila2['IDEmpresa'];
		$nomb=$fila2['Nombre'];
		$dirS=$fila2['Direccion'];
		$comS=$fila2['Comuna'];
		$regS=$fila2['Region'];
		$encS=$fila2['Encargado'];
		$telS=$fila2['Telefono'];
		$mailS=$fila2['Email'];
/*
			$sql3 = mysql_query("SELECT * FROM empresa WHERE ID = '$idemp'");
			while ($fila3 = mysql_fetch_array($sql3))
			{ 
			$rsocE =$fila3['RSocial'];
			$rfanE =$fila3['RFantasia'];
			$mailE =$fila3['Email'];
			$dirE =$fila3['Direccion'];
			$comE =$fila3['Comuna'];
			$regE =$fila3['Region'];
			$idNego = $fila3['IDNegocio'];
			$rutE= $fila3['Rut'];
									
			}//Fin while  Tabla Empresa
			
			/*/
		}//Fin while  Tabla Sucursal
	}//Fin while  Tabla funcionarios
	
	if(empty($idNego))
	{
	$idNego=0;
	}
	
	
	$sqlNegocio = mysql_query("SELECT * FROM negocio WHERE ID = ".$idNego." ");
	
	//echo "SELECT * FROM negocio WHERE ID = ".$idNego." ";
	
	if($filaNegocio = mysql_fetch_array($sqlNegocio))
	{
		$segmento = $filaNegocio['Nombre'];		
		$mat = $filaNegocio['Maternal'];
		
		if($tipoF=="NUEVO")
		{
			$maxAbajo = $filaNegocio['CantBajoNuevo'];		
			$maxAbajoVaron = $filaNegocio['CantBajoNuevoV'];
		}else
		{
			$maxAbajo = $filaNegocio['CantBajo'];		
			$maxAbajoVaron = $filaNegocio['CantBajoVaron'];
		}
		//$maxAbajo = $filaNegocio['CantBajo'];
		//$maxAbajoVaron = $filaNegocio['CantBajoVaron'];
		
		$red = $filaNegocio['RED'];
	}
	
	
	/*
	if($EstadoFun == "PENDIENTE" )
	{
		echo "     <script>alert('Funcionario se encuentra en estado PENDIENTE'); </script>";
		
		
		
	}else*/ 
	if ($EstadoFun == "RECHAZADO")
	{
		echo "     <script> alert('Funcionario se encuentra en estado RECHAZADO'); </script>";
	}else
	{
		if($EstadoFun == "PENDIENTE" )
		{
		echo "     <script>alert('Funcionario se encuentra en estado PENDIENTE'); </script>";
		}
		
	?>
	
<br>
<div align="center">
<table width="99%" border="0" cellpadding="00" cellspacing="00" class="tabla">
    <tr class="modo1x">
      <td colspan="4"><div align="center">
        <h3><font face="Calibri" color="#FFFFFF">DIRECCI&Oacute;N LABORAL Y SEGMENTO </h3>
      </div></td>
    </tr>
    <tr class="modo1" align="center">
      <th width="15%" font style="background-color:#FFFFFF"><font color="#000000">DIRECCI&Oacute;N SUCURSAL</font></th>
      <th width="17%" font style="background-color:#FFFFFF"><font color="#000000">C&Oacute;DIGO SUCURSAL</font></th>
      <th width="17%" font style="background-color:#FFFFFF"><font color="#000000">NOMBRE SUCURSAL</font></th>
      <th width="20%" font style="background-color:#FFFFFF"><font color="#000000">SEGMENTO</font></th>
    </tr>
    <tr class="modo2" align="center">
      <td><? echo $dirS;?></td>
      <td><? echo $nomb;?></td>
      <td><? echo $encS;?></td>
      <td><? echo $segmento;?></td>
    </tr>
  <!--</table>-->

<form action="IngMan1.php" method="post">

<input name="Tipo" type="hidden"  value="<? echo $tipoF;?>" />

  <td height="11"><div align="center">
  <br>
    <!--<table border="1" cellpadding="00" width="96%" cellspacing="00" class="tabla">-->
      <tr class="modo1x"><td colspan="8"><font color="#FFFFFF">
      <div align="center"><h3>DATOS PERSONALES</h3></div></td></tr>
      <tr class="modo1" align="center">
        <th font style="background-color:#FFFFFF"><font color="#000000">RUT (06830147-K)</font></th>
    <th font style="background-color:#FFFFFF"><font face="Calibri" color="#000000">NOMBRES</font></th>
    <th font style="background-color:#FFFFFF"><font face="Calibri" color="#000000">APELLIDO PATERNO</font></th>
    <th font style="background-color:#FFFFFF"><font face="Calibri" color="#000000">APELLIDO MATERNO</font></th>
    </tr>
      <tr class="modo1" align="center">
        <td><input name="rutF"  readonly="" type="text" id="rut" value="<? echo $rutF;?>"></td>
    <input name="rutFo" type="hidden" id="rut" value="<? echo $rutF;?>">
        <input name="genero1" type="hidden" id="genero1" value="<? echo $genero1;?>">
        <td><input name="nomF" type="text"  value="<? echo $nomF;?>"></td>
    <td><input name="appF" type="text"  value="<? echo $appF;?>"></td>
    <td><input name="appM" type="text"  value="<? echo $apmF;?>"></td>
    </tr>
      <tr class="modo1" align="center">
<?

if($idNego == 7)
{
	echo '<th font style="background-color:#FFFFFF"><font color="#000000">RED</font></th>';
}
else{
	//echo '<th></th>';
}
?>




        <th font style="background-color:#FFFFFF"><font face="Calibri" color="#000000">EMAIL</font></th>
    <th font style="background-color:#FFFFFF"><font face="Calibri" color="#000000">TEL&Eacute;FONO</font></th>
    <th font style="background-color:#FFFFFF" colspan="2"><font face="Calibri" color="#000000">ESTATURA</font></th>
    </tr>
      <tr class="modo1" align="center">
        
        <?
     if($idNego == 7)
	{
	echo '<td><input name="cargoF"  readonly="" type="text" id="rut" value="'.$cargoF.'"></td>';
	}
	else{
	//echo '<td></td>';	
        }

        ?>
            

    <td><input name="mailF" type="text"  value="<? echo $mailF;?>"></td>
    <td><input name="fonoF" type="text"  value="<? echo $telF;?>"></td>
<td><div align="center">
  <select name="altura" >
    <option ><? echo $altF;?>-</option>
    <option>1.50</option>
    <option>1.51</option>
    <option>1.52</option>
    <option>1.53</option>
    <option>1.54</option>
    <option>1.55</option>
    <option>1.56</option>
    <option>1.57</option>
    <option>1.58</option>
    <option>1.59</option>
    <option>1.60</option>
    <option>1.61</option>
    <option>1.62</option>
    <option>1.63</option>
    <option>1.64</option>
    <option>1.65</option>
    <option>1.66</option>
    <option>1.67</option>
    <option>1.68</option>
    <option>1.69</option>
    <option>1.70</option>
    <option>1.71</option>
    <option>1.72</option>
    <option>1.73</option>
    <option>1.74</option>
    <option>1.75</option>
    <option>1.76</option>
    <option>1.77</option>
    <option>1.78</option>
    <option>1.79</option>
    <option>1.80</option>
    <option>1.81</option>
    <option>1.82</option>
    <option>1.83</option>
    <option>1.84</option>
    <option>1.85</option>
    <option>1.86</option>
    <option>1.87</option>
    <option>1.88</option>
    <option>1.89</option>
    <option>1.90</option>
    <option>1.91</option>
    <option>1.92</option>
    <option>1.93</option>
    <option>1.94</option>
    <option>1.95</option>
    <option>1.96</option>
    <option>1.97</option>
    <option>1.98</option>
    <option>1.99</option>
    <option>2.00</option>
    <option>2.01</option>
    <option>2.02</option>
    </select>
  </div></td>



<td>

<tr class="modo1">
  <td colspan="4">
</tr>

<!--</table>
 <table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla" align="center">
 -->
<tr class="modo1x" >
  <td colspan="5"><div align="center"><font color="#FFFFFF"><h3>PRODUCTOS (SELECCIONE TODAS LAS TALLAS)</h3></font></div></td>
  </tr>
  <!--
</table>
-->

<?

$sql7 = mysql_query("SELECT RutFun FROM tallaje WHERE RutFun = '".$rut."'");
if(!mysql_affected_rows())
{ // si no existe rut en tallaje 
	$sqlPrenda = "select * from prenda where IDNegocio = '".$idNego."' and Genero = '".$genero1."' and Estado = '".$tipoF."' ";
	$res8 = mysql_query($sqlPrenda);
	if(mysql_affected_rows())
	{  
  		while ($fil9 = mysql_fetch_array($res8))
		{			//inserta a tallaje cada prenda segun el idnegocio 
			$srt  =  sprintf("INSERT INTO tallaje ( RutFun, IDProducto,Confeccion ,Cantidad ) VALUES ( '%s', '%s', '%s', '%s')", mysql_real_escape_string($rut), 	mysql_real_escape_string($fil9['ID']), mysql_real_escape_string($fil9['Descripcion']), mysql_real_escape_string($fil9['Cantidad'])	);
			$rest=mysql_db_query($BD,$srt,$Con);
			
	     }
	}
			
}
else //si existe rut en tallaje
{

//echo "existe rut<br />";

	$sqlPrenda = "select * from prenda where IDNegocio = '".$idNego."' and Genero = '".$genero1."'  and Estado = '".$tipoF."'  ";
	$res8 = mysql_query($sqlPrenda);
	if(mysql_affected_rows())
	{  
  		while ($fil9 = mysql_fetch_array($res8))
		{			
			$rtal = mysql_query("select * from tallaje where  RutFun = '".$rut."' and IDProducto = '".$fil9['ID']."'  ");
	        	if(mysql_affected_rows())
			{ // actualiza campo Confeccion en tallaje
				while ($ftal = mysql_fetch_array($rtal))
				{
				
				
					if($ftal['Cantidad']!= '0' and !empty($ftal['Cantidad']) )
					{
					//echo "cantidad tallaje mayor a cero<br />";
					$restallaje = mysql_query("update tallaje set Confeccion = '".$fil9['Descripcion']."' , Cantidad = '".$ftal['Cantidad']."' where RutFun = '".$rut."' and IDProducto = '".$fil9['ID']."'");	
					}else{
					
					}	
					
				
				}			
					
		 	}else{
				//inserta prendas a tallaje 
		 		$srt  =  sprintf("INSERT INTO tallaje ( RutFun, IDProducto,Confeccion ,Cantidad ) VALUES ( '%s', '%s', '%s', '%s')", mysql_real_escape_string($rut), mysql_real_escape_string($fil9['ID']), mysql_real_escape_string($fil9['Descripcion']), mysql_real_escape_string($fil9['Cantidad'])	);
				$rest=mysql_db_query($BD,$srt,$Con);	 
		    }			
        }// fin ciclo prendas 
     }//fin si existen prendas para el negocio
} //fin si existe rut en tallaje



// tallaje_temp
$sqlPrenda = "select distinct descripcion from prenda where IDNegocio = '".$idNego."' and Genero = '".$genero1."'  and Estado = '".$tipoF."'  ";	
$res8 = mysql_query($sqlPrenda);
if(mysql_affected_rows())
{  
	while ($fil9 = mysql_fetch_array($res8))
	{
	
		$sql7 = mysql_query("SELECT * FROM tallaje_temp WHERE RutFun = '".$rut."' and Confeccion = '".$fil9['descripcion']."'");
		
		if(!mysql_affected_rows())
		{										
			$srt  =  sprintf("INSERT INTO tallaje_temp ( RutFun, Confeccion ) VALUES ( '%s', '%s')", mysql_real_escape_string($rut), mysql_real_escape_string($fil9['descripcion'])	);
			$rest=mysql_db_query($BD,$srt,$Con);
		}
		
	}
}		

?>
<!--
<table border="1" cellpadding="00" width="96%" cellspacing="00" class="tabla">
-->
    <tr class="modo1" align="center">
      <th width="90" font style="background-color:#FFFFFF"><font face="Calibri" color="#000000">PRENDA</font></th>      
      <th width="90" font style="background-color:#FFFFFF"><font face="Calibri" color="#000000">TALLA</font></th>
    <th colspan="2" font style="background-color:#FFFFFF"><font face="Calibri" color="#000000">LARGO PRENDA</font></th>
    

<?

$sql7t = mysql_query("SELECT * FROM tallaje_temp WHERE RutFun = '".$rut."'");
if(mysql_affected_rows())
{  
	while ($filat = mysql_fetch_array($sql7t))
	{
	echo '<tr  class="modo2">';
	
		$sql7 = mysql_query("SELECT *   FROM tallaje WHERE RutFun = '".$rut."' and Confeccion = '".$filat['Confeccion']."'");		
		if(mysql_affected_rows())
		{  
			if ($fila7 = mysql_fetch_array($sql7))
			{ //ciclo en tallaje filtrado por rut y confeccion 
				$idpre = $fila7['IDProducto'];
				//echo $idpre."<br>";									
				$sqlPrenda = "select *  from prenda where ID = '".$idpre."'  and Genero= '".$genero1."' and Estado = '".$tipoF."'  ";	
				$resPrenda = mysql_query($sqlPrenda);
				if(mysql_affected_rows())
				{  
					while ($filas9 = mysql_fetch_array($resPrenda))
					{						
////COLUMNA DESCRIPCION								
?>
						<td width='90'>
						<!--<a href="javascript:void(0)"onclick="window.open('http://test.sistal.cl/img.php?imagen=<? //echo $filas9['Descripcion']; ?>&emp=<? //echo $idNego; ?>', 'View','width=760,height=625px,menubar=no,status=no')"><? //echo $filas9['Modelo']; ?></a>-->
						<? echo $filas9['Modelo']; ?>
						</td>
	  <? 			//echo "<td width='90'><a href='javascript:show_popup('my_popup')'>".$filas9['Descripcion']."</a></td>";		 	
					}	// fin ciclo muestra imagen prenda
				}				

////COLUMNA CANTIDAD
/*
				echo "<td width='90'  align='center'>";				
				$sq9 = mysql_query("SELECT * FROM prenda WHERE ID= '".$idpre."' and Genero= '".$genero1."' ORDER BY Modelo");
				$numeroRegistros=mysql_num_rows($sq9);
				while ($fil9 = mysql_fetch_array($sq9))
				{	// ciclo consulta prenda			

					if ($fil9['Descripcion'] == "PANTALON" or $fil9['Descripcion'] == "FALDA") // si tipo de talla es:
					{					
						//echo $fila7['Cantidad'];						
						echo "<input type='text'  name='cant".$fila7['IDProducto']."' size='1' maxlength='1'  value='".$fila7['Cantidad']."'>";
						echo "falda + pantalon < ".$maxAbajo."  prendas";
						
					 }else{
						echo $fila7['Cantidad'];		 
					 }                         


				}				
				echo "</td>";				
				*/
				
////COLUMNA TALLA
				echo "<td width='90'  align='center'>";		
				echo "<select class='combo' name='talla".$fila7['IDProducto']."'>";
				
				if (empty ($fila7['TallaFinal'])) //si esta vacia talla final para el select
				{
					$sqltf = mysql_query("SELECT *   FROM tallaje WHERE RutFun = '".$rut."' and Confeccion = '".$filat['Confeccion']."' and TallaFinal != ''");		
					if(mysql_affected_rows())
					{  
						if ($filatf = mysql_fetch_array($sqltf))
						{ //ciclo en tallaje filtrado por rut y confeccion 
									
							echo "<option>" .$$filatf['TallaFinal']."</option>";
						}
					}
				}
				else 
				{
					echo "<option>".$fila7['TallaFinal']."</option>";
				}
	
				$sq9 = mysql_query("SELECT * FROM prenda WHERE ID= '".$idpre."' and Genero= '".$genero1."'  and Estado = '".$tipoF."' ORDER BY Modelo");
				$numeroRegistros=mysql_num_rows($sq9);
				while ($fil9 = mysql_fetch_array($sq9))
				{	// ciclo consulta prenda								
					
					
					if($fil9['Tipo'] == "SINTALLA") 
					{			
					echo "<option value='ST' selected='true'>ST</option>";
					}
					
					else if ($fil9['Tipo'] == "INTERMEDIA") // si tipo de talla es:
					{
						echo "<option></option>";
						echo "<option>32</option>";
						echo "<option>34</option>";
						echo "<option>36</option>";
						echo "<option>38</option>";
						echo "<option>40</option>";
						echo "<option>42</option>";
						echo "<option>44</option>";
						echo "<option>46</option>";
						echo "<option>48</option>";
						echo "<option>50</option>";
						echo "<option>52</option>";
						echo "<option>54</option>";
						echo "<option>56</option>";
						echo "<option>58</option>";
						echo "<option>60</option>";
						echo "<option>62</option>";
						echo "<option>64</option>";
						echo "<option>66</option>";
						echo "<option>68</option>";
						
					
					}
					else if ($fil9['Tipo'] == "ALTERNATIVA") // si tipo de talla es:
					{
						echo "<option>-</option>";
						echo "<option>32</option>";
						echo "<option>33</option>";
						echo "<option>34</option>";
						echo "<option>35</option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						echo "<option>49</option>";
						echo "<option>50</option>";
						echo "<option>51</option>";
						echo "<option>52</option>";
						echo "<option>53</option>";
						echo "<option>54</option>";
						echo "<option>55</option>";
						echo "<option>56</option>";
						echo "<option>57</option>";
						echo "<option>58</option>";
						echo "<option>59</option>";
						echo "<option>60</option>";
						echo "<option>61</option>";
						echo "<option>62</option>";
						echo "<option>63</option>";
						echo "<option>64</option>";
						echo "<option>65</option>";
						echo "<option>66</option>";
						echo "<option>67</option>";
						echo "<option>68</option>";
				
					}
					else if($fil9['Tipo'] == "CONTINUA") 
					{
						echo "<option></option>";
						echo "<option>32</option>";
						echo "<option>33</option>";
						echo "<option>34</option>";
						echo "<option>35</option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						echo "<option>49</option>";
						echo "<option>50</option>";
						echo "<option>51</option>";
						echo "<option>52</option>";
						echo "<option>53</option>";
						echo "<option>54</option>";
						echo "<option>55</option>";
						echo "<option>56</option>";
						echo "<option>57</option>";
						echo "<option>58</option>";
						echo "<option>59</option>";
						echo "<option>60</option>";
						echo "<option>61</option>";
						echo "<option>62</option>";
						echo "<option>63</option>";
						echo "<option>64</option>";
						echo "<option>65</option>";
						echo "<option>66</option>";
						echo "<option>67</option>";
						echo "<option>68</option>";
											
					}
					else if($fil9['Tipo'] == "LETRAS") 
					{
						echo "<option></option>";
						echo "<option>XXS</option>";
						echo "<option>XS</option>";
						echo "<option>S</option>";
						echo "<option>M</option>";
						echo "<option>L</option>";
						echo "<option>XL</option>";
						echo "<option>XXL</option>";
						echo "<option>XXXL</option>";
						echo "<option>XXXXL</option>";
					
					}
					else if($fil9['Tipo'] == "ESTATURA") 
					{
						echo "<option></option>";
						echo "<option>21</option>";
						echo "<option>22</option>";
						echo "<option>23</option>";
						echo "<option>24</option>";
						echo "<option>25</option>";
						echo "<option>26</option>";
						echo "<option>27</option>";
						echo "<option>28</option>";
						echo "<option>29</option>";
						echo "<option>30</option>";
						echo "<option>31</option>";
						echo "<option>32</option>";
						echo "<option>33</option>";
						
						echo "<option>42</option>";
						echo "<option>44</option>";
						echo "<option>46</option>";
						echo "<option>48</option>";
						echo "<option>50</option>";
						echo "<option>52</option>";
						echo "<option>54</option>";
						echo "<option>56</option>";
						echo "<option>58</option>";
						echo "<option>60</option>";
						echo "<option>62</option>";
						echo "<option>64</option>";
						echo "<option>66</option>";					
						
						
						echo "<option>88</option>";
						echo "<option>92</option>";
						echo "<option>96</option>";
						echo "<option>100</option>";
						echo "<option>104</option>";
						echo "<option>108</option>";
						echo "<option>112</option>";
						echo "<option>116</option>";
						echo "<option>120</option>";
						echo "<option>124</option>";
						
					}
					
					else if($fil9['Tipo'] == "CAMISA") 					
					{
						echo "<option></option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
							
					}
					
					else if($fil9['Tipo'] == "CENTIMETRO") 					
					{
						echo "<option></option>";
						echo "<option value='50'>50 CM</option>";
						echo "<option value='51'>51 CM</option>";
						echo "<option value='52'>52 CM</option>";
						echo "<option value='53'>53 CM</option>";
						echo "<option value='54'>54 CM</option>";
						echo "<option value='55'>55 CM</option>";
						echo "<option value='56'>56 CM</option>";
						echo "<option value='57'>57 CM</option>";
						echo "<option value='58'>58 CM</option>";
						echo "<option value='59'>59 CM</option>";
						echo "<option value='60'>60 CM</option>";
						echo "<option value='61'>61 CM</option>";
						echo "<option value='62'>62 CM</option>";
						echo "<option value='63'>63 CM</option>";
						
					}
					
					else if($fil9['Tipo'] == "CALZADO") 					
					{
						echo "<option></option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						
					}
					
/////COLUMNA LARGO					
				echo "<td width='90' colspan='2'>"; 
				
				
				if ($fil9['Ubicacion'] ==  "MANGA_BLAZER")
				{			
				echo "<select class='combo'  name='LargoManga".$fila7['IDProducto']."'>";			
					if($fila7['LargoManga']== ""){
						echo '<option selected="true">60</option>';
					}else{			
						echo "<option>" .$fila7['LargoManga']."</option>";
					}
					
					echo "<option value='60'>60</option>";
					echo "<option value='63'>63</option>";
					echo "<option value='66'>66</option>";
					echo "<option value='68'>68</option>";
						
					echo '</select>';			
				
				}
				else if ($fil9['Ubicacion'] ==  "MANGA_BLUSA")
				{			
				echo "<select class='combo'  name='LargoManga".$fila7['IDProducto']."'>";			
					if($fila7['LargoManga']== ""){
						echo '<option selected="true">60</option>';
					}else{			
						echo "<option>" .$fila7['LargoManga']."</option>";
					}
					
					echo "<option value='60'>60</option>";
					echo "<option value='63'>63</option>";
					echo "<option value='66'>66</option>";
					echo "<option value='68'>68</option>";
						
					echo '</select>';			
				
				}
				
				else if($fil9['Ubicacion'] ==  "PANTALON" )
				{
				echo "<select class='combo' name='LargoManga".$fila7['IDProducto']."'>";							
					if($fila7['LargoManga']== ""){
						echo '<option selected="true">100</option>';
					}else{				
						echo "<option>" .$fila7['LargoManga']."</option>";
					}
					
					
				echo '<option >100</option>';
					echo '<option >104</option>';
					echo '<option >108</option>';
					echo '<option >110</option>';
					echo '<option >112</option>';
					echo '<option >115</option>';
					
					echo '</select>';	
						
					
					
				}
				else if($fil9['Ubicacion'] ==  "FALDA" )
				{
					echo "<select class='combo' name='LargoManga".$fila7['IDProducto']."'>";
					if($fila7['LargoManga']== ""){
						echo '<option selected="true">60</option>';
					}else{					
						echo "<option>" .$fila7['LargoManga']."</option>";
					}				
					
					echo '<option >50</option>';
					echo '<option >55</option>';
					echo '<option >60</option>';
					echo '<option >65</option>';
					echo '<option >70</option>';
					echo '<option >75</option>';
					echo '</select>';			
				}				
				else 				
				{
				/*
				echo "<select  name='LargoManga".$fila7['IDProducto']."' visible='false'>";
					echo '<option ></option>';					
				echo '</select>';
				*/
				echo "<input type='hidden' name ='LargoManga".$fila7['IDProducto']."'>";
								
				}
				
				
				
				echo "</td>";					
						
		}//fin while tabla prenda ID = idpre 	
		
	}//Fin while  sql tallaje RutFun= rut (= 7 filas)
	
}// fin if afected rows (si hay) sql tallaje RutFun= rut (= 7 filas)

	echo "</tr> ";	
	}
	
}
echo "<br> ";

if ($genero1 == "VARON" and $maxAbajoVaron > "0")
				{			

echo '<tr>';
echo "<br> ";
	echo "<td colspan='3'><font face='Calibri' color='#003366' align='center'><b> INGRESA LA CANTIDAD DE PRENDAS SEGUN TU PREFERENCIA, PERO NO PUEDEN EXCEDER DE ".$maxAbajoVaron.": </b></font></td>";
echo "</tr> ";	
}
if ($genero1 == "DAMA" and $maxAbajo > "0")
				{			

echo '<tr>';
echo "<br> ";
echo "<br> ";
	echo "<td><font face='Calibri' color='#003366' align='right'><b> INGRESA LA CANTIDAD DE PRENDAS SEGUN TU PREFERENCIA, PERO NO PUEDEN EXCEDER DE ".$maxAbajo.": </b></font></td>";
echo "</tr> ";	
echo "</table> ";	
echo "<table> ";	
}
/*
if ($genero1 == "VARON" and $maxAbajoNuevoV > "0")
				{			

echo '<tr>';
echo "<br> ";
	echo "<td colspan='3'><font face='Calibri' color='#003366' align='right'><b> INGRESA LA CANTIDAD DE PRENDAS SEGUN TU PREFERENCIA, PERO NO PUEDEN EXCEDER DE ".$maxAbajoNuevoV.": </b></font></td>";
echo "</tr> ";	
}
if ($genero1 == "DAMA" and $maxAbajoNuevo > "0")
				{			

echo '<tr>';
echo "<br> ";
echo "<br> ";
	echo "<td><font face='Calibri' color='#003366' align='right'><b> INGRESA LA CANTIDAD DE PRENDAS SEGUN TU PREFERENCIA, PERO NO PUEDEN EXCEDER DE ".$maxAbajoNuevo.": </b></font></td>";
echo "</tr> ";	
echo "</table> ";	
echo "<table> ";	
}
*/


$sql7 = mysql_query("SELECT * , prenda.Cantidad as preCant , tallaje.Cantidad as tallCant   FROM tallaje join prenda on tallaje.IDProducto = prenda.ID  WHERE RutFun = '".$rut."' and prenda.Cantidad = 0  and prenda.Estado = '".$tipoF."' ");

if(mysql_affected_rows())
{  
	while($fila7 = mysql_fetch_array($sql7))
	{ //ciclo en tallaje filtrado por rut y confeccion 
		$idpre = $fila7['IDProducto'];
		echo '<tr align="left" class="modo2">';
		echo '<p>';
		echo "<td><b><font face='Calibri' align='left' color='#003366' size='2'>".$fila7['Descripcion']."</font></b></td>";
		echo "<td align='left'>".$fila7['']."</td>";
		
		if ($fila7['preCant'] > 0 )
		{			
			echo "<td align='left'>".$fila7['preCant']."</td>";	
			echo "<input type='hidden'  name='cantO".$fila7['IDProducto']."' size='1' maxlength='1'  value='".$fila7['preCant']."' >";
		}
		else if ($fila7['tallaCant'] > 0 ) 
		{					
							
			echo "<td>&nbsp;&nbsp;<input type='text'  name='cant".$fila7['IDProducto']."' size='1' maxlength='1'  value='".$fila7['tallCant']."'></td>";
		}
		else
		{
			//echo "<td>&nbsp;&nbsp;<input type='text'  name='cant".$fila7['IDProducto']."' size='1' maxlength='1'  value='".$fila7['preCant']."'></td>";		

			//echo 'select name="cant'.$fila7["IDProducto"].'"';
			echo '<td align="center">&nbsp;&nbsp;';
			echo '<select name="cant'.$fila7["IDProducto"].'">';
			echo '<option value="0" >0</option>';
			echo '<option  value="1" >1</option>';
			echo '<option  value="2" >2</option>';
			echo '<option  value="3" >3</option>';
			echo '</select>';
		}		
		
		echo "</tr> ";	
			
	}
}
?>
</table>

  <div align="center">
    <?


if ($genero1 == "DAMA" and $mat == "SI"  )
{
	echo '<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">';
	echo '<tr  class="modo2">';
	echo "<td>SELECCIONE OPCI&Oacute;N MATERNAL</td>";
	echo "<td align='left'>";
	echo '<select class="combo" name="maternal">';
	echo '<option ></option>';
	echo '<option >MAT</option>';
	echo '</select>';
	echo '</td></tr></table>';
}


if ($genero1 == "DAMA" and ($idNego=="ingresar num negocio" ) )
	{
	echo '<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">
		  <tr  class="modo1">';
	echo "<td>SELECCIONE OPCI&Oacute;N DE UNIFORME, DEBE ELEGIR AL MENOS UNA ALTERNATIVA</td>";
	echo "<td align='left'>
	<input type='radio' value='2' name='opcionUniforme'>&nbsp;A) 2 Pantalones<br />
	<input type='radio' value='3' name='opcionUniforme'>&nbsp;B) 2 Falda  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br />
	<input type='radio' value='1' name='opcionUniforme'>&nbsp;C) 1 Pantalon  1 Falda  &nbsp;&nbsp;&nbsp;&nbsp;<br />";
	echo "</td></tr></table>";
	}



?>
      
    <input name="idnego" type="hidden" value="<? echo $idNego ;?>" />
      
    <table width="84%" bgcolor="#CCCCCC">
      <tr>
        <td>
          <div align="center">
              
            Observaci&oacuten  <input type="text" name="obs" value ="" >
          </div></td>
      </tr>
        
      <tr>
        <td  align="center" width="100%"><input type="submit" value="              GUARDAR DATOS                   "></td>
      </tr>
    </table>
    <?

?>
    </div>
</form>			

</table>		
</body>
</html>
	<?
	
	}	
	
?>


<?php 
  } // SI TIENE PERMISOS, ESTADO != RECHAZADO
  
 }
  
}//if isset usuario


}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>