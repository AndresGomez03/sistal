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

  if($_SESSION["k_rol"]==9)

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

<li><a href='pdFaINDUnif.php'><span>Uniformes</span></a></li>
<li><a href='editFunUnif.php'><span>Mantenedor</span></a></li>
<li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>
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



	

	    //echo $accion;

		/*

		if($accion=="RECHAZADO")

		{

			$accion="RECHAZADO";

		}else{

			$accion="ACEPTADO";

		}

*/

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

					

					$sql6 ="delete from tallaje_temp where RutFun = '".$rutf."' ";

					mysql_query($sql6);

					//echo $sql6."<br>";

					if(mysql_affected_rows())

					{						

						$realizado=$realizado+1;

					}

					

					//echo $sql2."<br>";

				    /*

					$sql3 ="update funcionarios set Estado = 'RECHAZADO' , EstadoT='RECHAZADO' where Rut = '".$rutf."' ";

					//mysql_query($sql3);

					echo $sql3."<br>";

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

							$headers .= 'From: <contacto@sistal.cl>' . "\r\n";

							

							$mensaje .= "<html><head></head><body> ";

							$mensaje .= "<p>Estimado(a): </p>";

							$mensaje .= "<p>Lamentamos comunicarle que la solicitud de uniforme ingresda fue rechazada por no cumplir con los requisitos. </p>";

							$mensaje .= "<p>No responda este mensaje, ante cualquier duda comunicarse al mail: centroatencionpersonas@bancochile.cl .</p>";

							$mensaje .= "</body></html>";			

							

							//mail($mail,$asunto,$mensaje ,$headers);			

						}									

					}					

					*/

					

				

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

					

				

					//if(mysql_affected_rows())

					//{

						/*

						$sqlRm="SELECT Email FROM funcionarios WHERE Rut = '".$rutf."'	";

						//$resRm=mysql_query($sqlRm);							

						echo "sql= ".$sqlRm."<br>";		

						

						$asunto = "Solicitud de Uniforme Autorizado";			

						while ($rowRm=mysql_fetch_array($resRm))

						{											

							$mail = $rowRm['Email'];						

						}

						

						if(!empty($mail))

						{						

							$headers = "MIME-Version: 1.0" . "\r\n";

							$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";//hay que agregar esta cabecera para que lo tome como html 

							$headers .= 'From: <contacto@sistal.cl>' . "\r\n";			

							$mensaje .= "<html><head></head><body>";

							$mensaje .= "<p><font face='BCH Beta Light'>Estimado(a):</font></p> ";

							$mensaje .= "<p><font face='BCH Beta Light'>Le informamos que fue aprobada la confecci&oacute;n de su uniforme, el cual ser&aacute; despachado a su sucursal dentro de los pr&oacute;ximos 45 d&iacute;as.</font></p>";

							$mensaje .= "<p><font face='BCH Beta Light'>Favor no responda este mensaje, ante cualquier duda comunicarse al mail: centroatencionpersonas@bancochile.cl .</font></p>";

							$mensaje .= "<br><p><font face='BCH Beta Light'>Atentamente.</font></p>";

							$mensaje .= "<p><font face='BCH Beta Light'>Uniformes Bancochile</font></p>";

							$mensaje .= "</body></html>";							

							//echo "mail: ".$mail." msj= ".$mensaje."<br>";							

							//mail($mail,$asunto,$mensaje ,$headers);				

						}

						*/						

					//}

						

						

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

					$sql3 = "Update login set  rol='6' Where Rut= '".$rutf."' " ;

					//echo $sql3;

					mysql_query($sql3);

					if(mysql_affected_rows())

					{						

						$realizado=$realizado+1;

					}
					
					$sql4 = "Update funcionarios Set Estado = 'RECIBIDO' ,DespachoF = '".$fechahoy."' Where Rut ='".$rutf."' and Guia != '0'" ;

					//echo $sql3;

					mysql_query($sql4);

					if(mysql_affected_rows())

					{						

						$realizado=$realizado+1;

					}


					

				}
				
				
				else if($accion=="CAMBIO2")

				{

					$sql3 = "Update login set  rol='5' Where Rut= '".$rutf."' " ;

					//echo $sql3;

					mysql_query($sql3);

					if(mysql_affected_rows())

					{						

						$realizado=$realizado+1;

					}
					
					$sql4 = "Update funcionarios Set Estado = 'RECIBIDO' ,DespachoF = '".$fechahoy."' Where Rut ='".$rutf."' and Guia != '0'" ;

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
<form action="editFunUnif.php" method="get">

  <p><font face="BCH Beta Light" color="#003366">Seleccione Rut, Nombre o Apellido del funcionario:</font></p>
  <p>
        <input type="text" name="criterio" size="22" maxlength="150">
    
        <? echo  "<input type='hidden' name='emp'  value='".$emp."'>" ?>
    
        <input type="submit" value="Buscar">
  </p>
  <p>&nbsp;  </p>
</form>
	

<form action="editFunUnif.php?emp=<? echo $emp;?>&comu=<? echo $comuna;?>&rtF=<? echo $rutF;?>" name="frmC" id="frmC" method="post">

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

echo '<form action="editFunUnif.php?tip=sel&emp='.$emp.'&rtF='.$rtF.'" method="post" name="nombreform">';	 

?>

    <select name="accionFun" >

      <option value="">Seleccione</option>

      <option value="ACEPTADO">RECEPCION CONFORME</option>      	
	  
	  <?php /*?><option value="INGCAMBIO">INGRESAR CAMBIOS</option> 

	  <option value="PASSWORD">RESETEAR CONTRASE&Ntilde;A</option><?php */?>
	  
	  <option value="CAMBIO">HABILITAR CAMBIOS</option>
	  
	  <?php /*?><option value="CAMBIO3">HABILITAR SEGUNDO CAMBIO</option><?php */?>

	 <?php /*?> <option value="LICENCIA">LICENCIA MEDICA</option>

	  <option value="EGRESO">EGRESO O RENUNCIA</option>

	  <option value="RECHAZADO">ELIMINAR</option><?php */?>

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

echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='BCH Beta Light' size='+0'>Estado</font></th>";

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

		echo "<td align='center'><input name='mas".$row['Rut']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$row['Rut']."'></td><td align='left'><font color='#003366'>".$row['Rut']."</font></td><td align='left'><font color='#003366'>".$row['ApellidoP']." ".$row['ApellidoM']." ".$row['Nombre']."</font></td><td align='left'><font color='#003366'>&nbsp;".$segmento."</font></td><td align='left'><font color='#003366'>".$row['Estado']."</font></td><td align='left'><font color='#003366'>".$row['EstadoT']."</font></td><td align='left'><font color='#003366'>".$row9['Nombre']."</font></td><td align='left'><font color='#003366'>".$row9['Direccion']."</font></td><td align='left'><font color='#003366'>".$row9['Comuna']."</font></td>";	

		echo '<td>';

		//echo "<a href='editFunUnif.php?rtF=".$row['Rut']."&acc=cmbP'><span>Pass</span></a>|";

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

<?php 

/*?><div align="left">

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