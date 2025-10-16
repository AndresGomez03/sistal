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

  if($_SESSION["k_rol"]==1)

  {   

  

  $fechahoy=strftime( "%Y-%m-%d", time() );

?>



<? 

include 'conexion.php';

include 'cabecera2.php';





?>



<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<link rel="stylesheet" href="css/menuBC.css" type="text/css" />

<!--[if IE 6]><style>#menu ul li.nivel1 {margin-bottom:-1px}</style><![endif]-->

<!--[if IE 7]><style>#menu ul li.nivel1 {margin-bottom:-2px}</style><![endif]-->



<!-- contenido javascript -->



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



<font face="BCH Beta Light" color="#003366"><div align="left"><h3>MAESTRO FUNCIONARIOS</h3>

  </div></font><br />





<?



include 'cambia_fecha.php';



$fechahoy=strftime( "%Y-%m-%d", time() );





if(!empty($_GET["rtF"]))

{

	$rtF = $_GET["rtF"];

}else if(!empty($_POST["rtF"]))

{

	$rtF = $_POST["rtF"];

}



if(!empty($_POST["comu"]))

{

	$comuna = $_POST["comu"];

}

else if(!empty($_GET["comu"]))

{

	$comuna = $_GET["comu"];

}



if($_GET["tip"]=="sel")

{

	//echo "seleccionados";



	$msj="";

	//echo  "acc=".$_POST["accionFun"];



	if(empty($_POST["accionFun"]))

	{

		$pass = $_POST['password'];	

        if(!empty($pass))

		{

			$sql=mysql_query("select * from funcionarios where 1=1 ");

			while($row=mysql_fetch_array($sql))

			{

			   echo $_POST['pass'.$row['Rut']];

			   

			}	

			

			

				echo "pass".$rtF;

			

		}

		else

		{

			$msj= "Debe seleccionar una acci&acute;n";

			echo $msj;

			$msj= "";

		}     

		

		

	}

	else

	{



	$accion = $_POST["accionFun"];

	$msj= "";



	

$realizado = 0;

		$sql=mysql_query("select * from funcionarios where 1=1 ");

		while($row=mysql_fetch_array($sql))

		{

		   $rutf=$_POST['mas'.$row['Rut']];

		  	

			

			if(!empty($rutf)){

			

				if($accion=="RECHAZADO")
				{
					$mensaje="";
					$sql2 ="delete from login where Rut = '".$rutf."' ";
					//echo $sql2."<br>";					
					$res2= mysql_query($sql2);
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
					
					$sql4 ="delete from tallaje where RutFun = '".$rutf."' ";
					mysql_query($sql4);
					//echo $sql4."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
		

					$sql5 ="delete from funcionarios where Rut = '".$rutf."' ";
					mysql_query($sql5);
					//echo $sql5."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}

					$sql6 ="delete from arreglo where RutFun = '".$rutf."' ";
					mysql_query($sql6);
					//echo $sql6."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
			

									
				}



				else if($accion=="ACEPTADO")

				{				
					$mensaje = "";				
					$sql2="Update funcionarios Set  Estado='RECIBIDO' ,DespachoF='".$fechahoy."' where Rut = '".$rutf."' and Guia != '0'";					
					mysql_query($sql2);
					//echo $sql2."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
		

					$sql2="Update login Set  rol='11'  where Rut = '".$rutf."' ";					
					mysql_query($sql2);
					//echo $sql2."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
	
				}
				
				
					else if($accion=="REINTEGRON")

				{				
					$mensaje = "";				
					$sql2="Update funcionarios Set  Estado='PENDIENTE' ,Celular='".$fechahoy."', Tipo='NUEVO' where Rut = '".$rutf."' and (Estado ='L_MEDICA' or Estado ='NO_APLICA')";					
					mysql_query($sql2);
					//echo $sql2."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
		

					$sql2="Update login Set  rol='8'  where Rut = '".$rutf."' ";					
					mysql_query($sql2);
					//echo $sql2."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
	
				}
				
				
				else if($accion=="REINTEGROA")

				{				
					$mensaje = "";				
					$sql2="Update funcionarios Set  Estado='PENDIENTE' ,Celular='".$fechahoy."', Tipo='0' where Rut = '".$rutf."' and (Estado ='L_MEDICA' or Estado ='NO_APLICA')";					
					mysql_query($sql2);
					//echo $sql2."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
		
 
					$sql2="Update login Set  rol='3'  where Rut = '".$rutf."' ";					
					mysql_query($sql2);
					//echo $sql2."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
	
				}
				
				
					else if($accion=="LICENCIA")

				{				
					$mensaje = "";				
					$sql2="Update funcionarios Set  Estado='L_MEDICA', EstadoT ='', Despacho ='0000-00-00', DespachoN ='' where Rut = '".$rutf."' and (Estado ='CONFECCION' or Estado ='DESPACHO') ";					
					mysql_query($sql2);
					//echo $sql2."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
		

					$sql3="Update login Set  rol='11'  where Rut = '".$rutf."' ";					
					mysql_query($sql3);
					//echo $sql2."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
					
					$sql4 ="delete from tallaje where RutFun = '".$rutf."' ";
					mysql_query($sql4);
					//echo $sql4."<br>";
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
	
				}
				
				
				
				else if($accion=="PASSWORD")
				{
					$sql3 = "Update login set  usuario='".$rutf."', password='".$rutf."' Where Rut= '".$rutf."' " ;
					//echo $sql3;
					mysql_query($sql3);
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
				}
				
				
				else if($accion=="CAMBIO")

				{
					$sql3 = "Update login set  rol='5' Where Rut= '".$rutf."' " ;
					//echo $sql3;
					mysql_query($sql3);
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
					
					$sql4 = "Update funcionarios Set Estado = 'RECIBIDO' ,DespachoF = '".$fechahoy."' Where Rut ='".$rutf."' and Guia != '0' ";
					//echo $sql3;
					mysql_query($sql4);
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
				}
				
				
				else if($accion=="VALIJA")
				{
					$sql4 = "Update funcionarios Set PVenta = 'CAMBIO SOLICITADO' Where Rut ='".$rutf."' and PVenta ='CAMBIO PRESENCIAL'" ;
					//echo $sql3;
					mysql_query($sql4);
					if(mysql_affected_rows())
					{						
						$realizado=$realizado+1;
					}
				}
				

				else if($accion=="OBS")

				{

					$sql3 = "Update funcionarios set  Observacion='".$_POST["txtObs"]."' Where Rut= '".$rutf."' " ;

					//echo $sql3;

					mysql_query($sql3);

					if(mysql_affected_rows())

					{						

						$realizado=$realizado+1;

					}

					

				}
				
				
				else if($accion=="EGRESO")

				{

					$sql3 = "Update funcionarios set  Estado='EGRESADO' Where Rut= '".$rutf."' " ;

					//echo $sql3;

					mysql_query($sql3);

					if(mysql_affected_rows())

					{						

						$realizado=$realizado+1;

					}

					

				}
				
				
				else if($accion=="PURGAR")

				{

					$sql3 = "delete from funcionarios where RutFun = '".$rutf."' " ;

					//echo $sql3;

					mysql_query($sql3);

					if(mysql_affected_rows())

					{						

						$realizado=$realizado+1;

					}

					

				}
				
				

				if($realizado>0)

				{

					

					echo "<script>alert('Realizado Con Exito');</script>";	

				}

				



			}

		

		}



	}



$_GET["tip"]="";



}//fin si hay postback



else if($_GET["tip"]=="tod")

{

	echo "todos";

	$_GET["tip"]="";

}

else if($_GET["acc"]=="cmbP")

{

	echo "Pass1=".$_GET["rtF"];

}

else if($_GET["acc"]=="cmbS")

{

	echo "Suc=".$_GET["rtF"];

}	

else if($_GET["acc"]=="cmbM")

{

	echo "Mail=".$_GET["rtF"];

}	



?>
<form action="editFun.php" method="get">

  <p><font face="BCH Beta Light" color="#003366">Seleccione Rut, Nombre o Apellido del funcionario:</font></p>
  <p>
        <input type="text" name="criterio" size="22" maxlength="150">
    
        <? echo  "<input type='hidden' name='emp'  value='".$emp."'>" ?>
    
        <input type="submit" value="Buscar">
  </p>
  <p>&nbsp;  </p>
</form>
	

<form action="editFun.php?emp=<? echo $emp;?>&comu=<? echo $comuna;?>&rtF=<? echo $rutF;?>" name="frmC" id="frmC" method="post">

<font face='BCH Beta Light' color='#003366'>Seleccione comuna para comenzar la b&uacute;squeda:</font>

<?

$sqlc="SELECT distinct Comuna  FROM sucursal  ORDER BY Comuna";

$resultc = mysql_query($sqlc);

?>

<div align='left'  style="margin-right: 100px;">



	<?

	echo '<select name="comu" onchange="this.form.submit()">';

	echo "<option value=''>Seleccione comuna</option>";

	while($rowc = mysql_fetch_array($resultc))

	{		  

	  if($comuna==$rowc['Comuna']){

		echo "<option selected='true' value = '".$rowc['Comuna']."' >". $rowc['Comuna']."" ;	  

	  }else

	  {

		echo "<option value = '".$rowc['Comuna']."' >". $rowc['Comuna']."";	  

	  }

	}	 

	echo "</select>";  

	?>





</form>



<br /><br />



<?	





if(empty($comuna))

{

	$sinFiltro = " Rut = 'false' ";

}





$criterio = " where ".$sinFiltro;

$txt_criterio = "";

if ($_GET["criterio"]!="")
{
	$txt_criterio = $_GET["criterio"];	
	//echo "criterio=".$txt_criterio;
	
	$mystring = $txt_criterio;
	$findme   = ' ';
	$pos = strpos($mystring, $findme);

	if ($pos === false) 
	{
		$criterio = " where  (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%' or Guia like '%" . $txt_criterio . "%' or Voucher like '%" . $txt_criterio . "%' )" ;
	} 
	else 
	{					
		$porcion = explode(" ", $txt_criterio);
		
		
		
					
		$criterio = " where ( Nombre like '%" . $porcion[0] . "%' and ApellidoP like '%" . $porcion[1] . "%' and ApellidoM like '%".$porcion[2]."%')" ;
		
	}

}



$sql="SELECT * FROM funcionarios ".$criterio;



$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );



$numeroRegistros=mysql_num_rows($res);

if($numeroRegistros<=0)

{

    //echo "<div align='center'>";

    //echo "<font face='BCH Beta Light' color='#003366'>No se encontraron resultados, busque nuevamente</font>";

    //echo "</div>";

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

$sql="SELECT * FROM funcionarios ".$criterio." ORDER BY Rut ASC LIMIT ".$limitInf.",".$tamPag;

$res=mysql_query($sql);





?>





<div align="left">

<table  width="69%">



<tr>

  <td width="24%" height="26" align="left"><font face="BCH Beta Light" color="#003366" size="+1">Seleccione acci&oacute;n a realizar: </font></td> </tr><tr> 

  <td align="left" width="27%"><?

echo '<form action="editFun.php?tip=sel&emp='.$emp.'&rtF='.$rtF.'" method="post" name="nombreform">';	 

?>

    <select name="accionFun" >

      <option value="">Seleccione</option>

      <option value="ACEPTADO">RECEPCION CONFORME</option>      	
	  
	  <option value="INGCAMBIO">INGRESAR CAMBIOS</option> 

	  <option value="PASSWORD">RESETEAR CONTRASE&Ntilde;A</option>
	  
	  <option value="CAMBIO">HABILITAR CAMBIOS</option>
	  
	  <option value="VALIJA">CAMBIAR A ENVIO POR VALIJA</option>

	  <option value="LICENCIA">LICENCIA MEDICA</option>
	  
	  <option value="REINTEGRON">REINTEGRO UNIFORME COMPLETO</option>
	  
	  <option value="REINTEGROA">REINTEGRO UNIFORME TEMPORADA</option>

	  <option value="EGRESO">EGRESO O RENUNCIA</option>

	  <option value="RECHAZADO">ELIMINAR</option>

	  <option value="OBS">OBSERVACION</option>
	  
	

    </select>

    </td>

  <td align="left" width="49%"><? 

echo '<input type="hidden" name="emp" value="'.$emp.'">';

?>

      <input type="submit" value="ENVIAR"/></td>

</tr>

</table>

<br />

<font face='BCH Beta Light' color='#003366'>Seleccione opci&oacute;n "OBSERVACION" e ingrese texto para los elementos seleccionados</font><br />

 <textarea name="txtObs" rows="2" cols="80"></textarea> 





<p>&nbsp;</p>

</div>



<table width="100%" >

<td>

<a href="javascript:seleccionar_todo()"><font color="#003366" face='BCH Beta Light' size='+1'>Marcar</font></a> |

<a href="javascript:deseleccionar_todo()"><font color="#003366" face='BCH Beta Light' size='+1'>Desmarcar</font></a>

</td>



</table>



<p>

  <?





echo '<table align="left" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';

echo "<tr><td>";

echo '<table align="left" border="1" cellpadding="0" cellspacing="0" width="100%"><tr bgcolor="#FFFFFF" class="small">';

echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Enviar</font></th>";

echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rut&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font></th>";

echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Nombre Completo</font></th>";

echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Segmento</font></th>";

echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Estado_Unif</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Estado_Camb</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Talla</font></th>";

echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Sucursal</font></th>";

echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Direccion</font></th>";

echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Comuna</font></th>";

echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>CAMBIAR"; 

echo "</font></th>";

 

 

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

	

	if(!empty($comuna))

	{

		$sucuF = " and Comuna = '".$comuna."' ";

	}



	$i++;

	$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ".$sucuF."";//total funcionarios 

	$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );

	while ($row9=mysql_fetch_array($res9))

	{



		echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")'>";

		echo "<td align='center'><input name='mas".$row['Rut']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$row['Rut']."'></td><td align='left'><font color='#003366'>".$row['Rut']."</font></td><td align='left'><font color='#003366'>".$row['ApellidoP']." ".$row['ApellidoM']." ".$row['Nombre']."</font></td><td align='left'><font color='#003366'>&nbsp;".$segmento."</font></td><td align='left'><font color='#003366'>".$row['Estado']."</font></td><td align='left'><font color='#003366'>".$row['PVenta']."</font></td><td align='left'><font color='#003366'>".$row['EstadoT']."</font></td><td align='left'><font color='#003366'>".$row9['Nombre']."</font></td><td align='left'><font color='#003366'>".$row9['Direccion']."</font></td><td align='left'><font color='#003366'>".$row9['Comuna']."</font></td>";	

		echo '<td>';

		//echo "<a href='editFun.php?rtF=".$row['Rut']."&acc=cmbP'><span>Pass</span></a>|";

		echo "<a href='cempF.php?rtF=".$row['Rut']."&acc=cmbS'  target='_blank'><span>Sucursal</span></a>|";

		echo "<a href='mMail.php?rtF=".$row['Rut']."&acc=cmbM' target='_blank' ><span>Email</span></a>|";
		
		//echo "<a href='usu5.php?rtF=".$row['Rut']."&acc=cmbQ' target='_blank' ><span>Cambio</span></a>";

		echo '</td>';

		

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