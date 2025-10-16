<?php 


session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==6 or $_SESSION["k_rol"]==1 )
{

$rol=$_SESSION["k_rol"];

include 'm6.php';

?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />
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

<?
function elimina_acentos($cadena){
$tofind = "�����������������������������������������������������";
$replac = "AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuyNn";
return(strtr($cadena,$tofind,$replac));
}

include 'conexion.php';

include 'cambia_fecha.php';

$rutF = strtoupper($_POST['rutF']);
$rutFo = strtoupper($_POST['rutFo']);
//echo "rut funcionaria".$rutF."<br>" ;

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
$cargoFun = strtoupper($_POST['cargoFun']);
$maternal=strtoupper($_POST['maternal']);

$cantidadPrendas=0;
$cantidadTallas=0;

$mismaTalla=0;

$registro=0;
$sinTalla=0;
$msjTalla=0;
$tipoa ='CAMBIO';

$fechahoy=strftime( "%Y-%m-%d", time() );

//echo $fechahoy."<br>";
if (empty($rutF) )
{ 
	echo "<br><br><br><center><h2 align='center'><font face='BCH Beta Light' color='#003366' size='+2'>No dejar campos incompletos</font></h2><br><h2 align='center'><font face='BCH Beta Light' color='#003366' size='+2'><a href='usu6.php'>Volver</a></font></center>";  
}
else 
{ // si no esta vacio rut - empty rut

	$qf=mysql_query("select * from funcionarios where Rut = '".$rutF."' ");

	while ($ff=mysql_fetch_array($qf))
	{
		$iddocf = $ff['IDDocumento'];
		$fcorte = $ff['Despacho'];
		$fdfinal = $ff['DespachoFF'];
		$ncorte = $ff['DespachoN'];
		$mail = $ff['Email'];
		$valija = strtoupper($_POST['valija'.$fil9['Valija']]);
		$pventa = $ff['PVenta'];
	}
	//echo $iddocf."<br>";

	$sq9 = mysql_query("SELECT * FROM prenda where IDNegocio= '".$idnego ."'");
	$numeroRegistros=mysql_num_rows($sq9);

	while ($fil9 = mysql_fetch_array($sq9))
	{			
		if (!empty($_POST['talla'.$fil9['ID']]) and !empty($_POST['tallaR'.$fil9['ID']]))
		//if (!empty($_POST['talla'.$fil9['ID']]))
		{
			$cantidadPrendas=$cantidadPrendas+1;
			
				
				$cantidadTallas=$cantidadTallas+1;
				/*
				}
				else 
				{
				*/
				$tallad = $_POST['talla'.$fil9['ID']];
				$tallaa = $_POST['tallaR'.$fil9['ID']];
				$mat = $_POST['mat'.$fil9['ID']];
				$largoP = $_POST['LargoManga'.$fil9['ID']];
				$dobs = strtoupper($_POST['obs'.$fil9['ID']]);
				
				if(empty($largoP))
				{
					$largoP=0;
				}
		
					//echo "maternal=".$mat."/".$tallad."/".$tallaa."<br> /";
		        if ($_POST['talla'.$fil9['ID']] == $_POST['tallaR'.$fil9['ID']] )
				{
					$mismaTalla	= $mismaTalla+1;	
				}	
				
		
				$sql8 = mysql_query("select * from tallaje where RutFun = '".$rutF."' and IDProducto = '".$fil9['ID'] ."' ");
				while ($ffff=mysql_fetch_array($sql8))
				{
					 $conti = $ffff['Cantidad'];
				}

				/*  ---------------------------------------*/
				$sqla = mysql_query(" select * from arreglo where RutFun= '".$rutF."' and IDProducto = '".$fil9['ID'] ."' ");
				if(mysql_affected_rows())
				{  	
					if($mismaTalla>0)
					{
						if(!empty($mat) or !empty($dobs))
						{
							$sqlarr = "Update arreglo set TallaDespacho = '".$tallad."', TallaArreglo = '".$tallaa."', Maternal = '".$mat."' ,FechaIngreso = '".$fechahoy."' ,Cantidad = '".$conti."' , Tipo = '".$tipoa."' , Observacion = '".$dobs."', RolIngreso = '".$rol."'   where RutFun= '".$rutF."' and IDProducto = '".$fil9['ID'] ."' ";					
							mysql_query($sqlarr);
							//echo "sqarr= ".$sqlarr."</br>";
							$registro=$registro+1;
						}else{
							$msjTalla=$msjTalla+1;
							
						}		
						
					}else
					{
								
						$sqlarr = "Update arreglo set TallaDespacho = '".$tallad."', TallaArreglo = '".$tallaa."', Maternal = '".$mat."' ,FechaIngreso = '".$fechahoy."' ,Cantidad = '".$conti."' , Tipo = '".$tipoa."' , Observacion = '".$dobs."', RolIngreso = '".$rol."'   where RutFun= '".$rutF."' and IDProducto = '".$fil9['ID'] ."' ";					
						mysql_query($sqlarr);
						//echo "sqarr= ".$sqlarr."</br>";
						$registro=$registro+1;
						
					}
					
				} 
				else 
				{	
					/*--------------------------------  */
					if($mismaTalla>0)
					{
						if(!empty($mat) or !empty($dobs))
						{
							$sqlhh  =  sprintf("INSERT INTO arreglo ( RutFun, IDProducto , TallaDespacho, TallaArreglo ,FechaIngreso ,Cantidad, Tipo ,Observacion, RolIngreso, Maternal) VALUES ('%s','%s', '%s','%s','%s','%s','%s','%s','%s','%s')", mysql_real_escape_string($rutF), mysql_real_escape_string($fil9['ID']), mysql_real_escape_string($tallad), mysql_real_escape_string($tallaa), mysql_real_escape_string($fechahoy), mysql_real_escape_string($conti)	, mysql_real_escape_string($tipoa)	, mysql_real_escape_string($dobs), mysql_real_escape_string($rol)	, mysql_real_escape_string($mat));
							//echo $sqlhh ."</br>";
							$res=mysql_db_query($BD,$sqlhh,$Con);
							$registro=$registro+1;							
						}else{
							$msjTalla=$msjTalla+1;
							
						}		
						
					}else
					{
						$sqlhh  =  sprintf("INSERT INTO arreglo ( RutFun, IDProducto , TallaDespacho, TallaArreglo ,FechaIngreso ,Cantidad, Tipo , Observacion, RolIngreso, Maternal) VALUES ('%s','%s', '%s','%s','%s','%s','%s','%s','%s','%s')", mysql_real_escape_string($rutF), mysql_real_escape_string($fil9['ID']), mysql_real_escape_string($tallad), mysql_real_escape_string($tallaa), mysql_real_escape_string($fechahoy), mysql_real_escape_string($conti)	, mysql_real_escape_string($tipoa)	, mysql_real_escape_string($dobs), mysql_real_escape_string($rol)	, mysql_real_escape_string($mat));
						//echo $sqlhh ."</br>";
						$res=mysql_db_query($BD,$sqlhh,$Con);
						$registro=$registro+1;
					}
					
	
				}//si la talla enviada es distinta a la recibida
			//}// si no esta vacia la talla
		}/// si las si no ingresa ni la talla recibida ni la talla solicitada
		else
		{
			$sinTalla=$sinTalla+1;
		}
		
	} //  fin si hay rut en tallaje


	//echo "CP=".$cantidadPrendas."-CT=".$cantidadTallas."<br>";


if( $idnego=="2" or $idnego=="3" or $idnego=="4" or $idnego=="6" or $idnego=="7")
{
	$opcionUniforme = $_POST['opcionUniforme'];
	

	if (empty ($opcionUniforme))
	{ 
	echo "<br><br><br><center><h2 align='center'><font face='BCH Beta Light' color='#003366' size='+2'>No dejar campos incompletos, seleccione la alternativa de env&iacute;o de prendas que prefiera</font></h2><br><h2 align='center'><font face='BCH Beta Light' color='#003366' size='+2'><a href='usu6.php'>Volver</a></font></center>"; 
	exit;  }
	else{
		
	$opcionUniforme = $_POST['opcionUniforme'];
	
	//echo $opcionUniforme."<br />"; 
		
	switch ($opcionUniforme) {
	 
	     case "1": // A) 	 
	     if (!empty ($valija))
	{ 
			
			$sql18 = "Update funcionarios set PVenta = 'CAMBIO SOLICITADO', Valija='".$valija."'  Where Rut ='".$rutF."' " ;	
			mysql_query($sql18);
			
						
			}
	else{
	echo "<br><br><br><center><h2 align='center'><font face='BCH Beta Light' color='#003366' size='+2'>Debe ingresar numero de valija</font></h2><br><h2 align='center'><font face='BCH Beta Light' color='#003366' size='+2'><a href='usu6.php'>Volver</a></font></center>"; 
	exit;  
	
	}		 
			 break;
			 
	     case "2": // B)	 	 
	     
		 
		
	    	$sql19 = "Update funcionarios set PVenta = 'CAMBIO PRESENCIAL', Valija='".$valija."'  Where Rut ='".$rutF."' " ;	
			mysql_query($sql19);
		
			 break;	
	 }
	      
	 }
}
	
	
	//if($cantidadPrendas==$cantidadTallas)	
	if($msjTalla>0)
	{
			//echo "<br><center><font face='BCH Beta Light' color='#000000' size='+2'>Ha ingresado las mismas tallas que recibi&oacute;.</font><br></center><br>";
		
	}
		
		//****************  si las tallas ingresadas son distintas  a las recibidas**********///////////
		
		if(!empty($cargoFun))		
		{
			$sql2 = "Update funcionarios set FechaCambio = '".$fechahoy."' , Maternal = '".$maternal."' , Cargo='".$cargoFun."'  Where Rut ='".$rutF."' " ;	
			$sql3 = "Update login set  rol = '7' , email = '".$mailF."', Cargo = '".$cargoF."' Where Rut= '".$rutF."' " ;
		
		}else
		{
			$sql2 = "Update funcionarios set FechaCambio = '".$fechahoy."' , Maternal = '".$maternal."'  Where Rut ='".$rutF."' " ;	
			$sql3 = "Update login set  rol = '7' , email = '".$mailF."' Where Rut= '".$rutF."' " ;
		}
		
		//echo $sql2."<br>";
		//echo $sql3."<br>";
		
	if($registro>0)
	{		
			mysql_query($sql2);				
			mysql_query($sql3);
			
		//}
		
		
		
		?>
		<DIV ID="seleccion">
		<?		
				
		$proovedor = "";
		{
			//$sqlSuc= "select distinct negocio.Proveedor as proveedor from login inner join negocio on negocio.ID = login.IDNegocio 	where  login.Rut= '".$_SESSION["k_rut"]."'";
			$sqlSuc= "select distinct negocio.Proveedor as proveedor from funcionarios inner join negocio on negocio.ID = funcionarios.IDNegocio 	where  funcionarios.Rut= '".$_SESSION["k_rut"]."'";

			
						
			$resSuc = mysql_query($sqlSuc);
			while($filSuc = mysql_fetch_array($resSuc))
			{
				$proovedor  = $filSuc['proveedor'];	
			}
			
			if($proovedor  == "Lady Keylon" )	
			{			
			 echo "<br><center><font face='BCH Beta Light' color='#003366' size ='3' >COMPROBANTE DE INGRESO DE CAMBIOS.</h2><br><br><font face='BCH Beta Light' color='#003366' size ='3' ><br> Para hacer efectivo los cambios solicitados, debes enviar las prendas de tu uniforme que requieren cambio,<br> junto con este comprobante firmado directamente a Estado 260 Piso 4, Santiago, a nombre de Lady Keylon. <br> Las prendas que se reciban sin este comprobante, no seran gestionadas.</font><br></center>";
			}
			else if($proovedor  == "Bensons" )	
			{
			
			echo "<br><center><font face='BCH Beta Light' color='#003366'  size ='3'>COMPROBANTE DE INGRESO DE CAMBIOS.</h2><br><br><font face='BCH Beta Light' color='#003366'  size ='3' > Para hacer efectivo los cambios solicitados, debes enviar las prendas de tu uniforme que requieren cambio,<br> junto con este comprobante firmado directamente a Estado 260 Piso 4, Santiago, a nombre de  Bensons. <br> Las prendas que se reciban sin este comprobante, no seran gestionadas.</font><br></center>";
			}
			else if($proovedor  == "Scappini" )
			{
			 echo "<br><center><font face='BCH Beta Light' color='#003366'  size ='3' >COMPROBANTE DE INGRESO DE CAMBIOS.</h2><br><br><font face='BCH Beta Light' color='#003366'  size ='3' > Para hacer efectivo los cambios solicitados, debes enviar las prendas de tu uniforme que requieren cambio,<br> junto con este comprobante firmado directamente a Estado 260 Piso 4, Santiago, a nombre de Scappini <br> Las prendas que se reciban sin este comprobante, no seran gestionadas.</font><br></center>";
			}
			
			else //ninguno
			{
			 echo "<br><center><font face='BCH Beta Light' color='#003366'  size ='3' >COMPROBANTE DE INGRESO DE CAMBIOS.</h2><br><br><font face='BCH Beta Light' color='#003366'  size ='3' > Para hacer efectivo los cambios solicitados,<br> debe enviar este comprobante firmado, junto con las prendas directamente a la fabrica del proveedor ubicada en 'CHILE'<br> Las prendas que se reciban sin este comprobante, no seran gestionadas.</font><br></center>";
			} 
		} 	
		
		echo "<center>";
		/////**  DATOS INGRESADOS PARA IMPRIMIR ***/////
		$queryf=mysql_query("select * from funcionarios where Rut = '".$rutF."' ");
		while ($filasf=mysql_fetch_array($queryf))
		{
			//echo "<td align='center'><b>".$filasf['ID']."</b></td>";
			$asunto = "Confirmacion de cambios solicitados";
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			$headers .= 'From: <contacto@sistal.cl>' . "\r\n";

			$query2=mysql_query("select * from tallaje where RutFun = '".$rutF."' ORDER BY IDProducto ");

			?>
			
			
			
			
			<table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">
			<?

			echo "<br>";
			echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS PERSONALES</h3></div></td></tr>';
			echo "<tr class='modo1'>";
			echo "<th  bgcolor='#FFFFFF'>Fecha Ingreso</th>";
			echo "<th  bgcolor='#FFFFFF'>Rut</th>";
			echo "<th  bgcolor='#FFFFFF'>Nombre</th>";
			echo "</tr>";
			echo "<tr  class='modo2'>";
			echo "<td>".$filasf['FechaCambio']."</td><td>".$filasf['Rut']."</td><td>".$filasf['ApellidoP']." ".$filasf['ApellidoM'].", ".$filasf['Nombre']."</td></tr></table>";

			$mensaje = "Estimado(a): ";
			$mensaje .= "<p>Su Uniforme Corporativo fue procesado exitosamente y pr&oacute;ximo a ser despachado.</p> ";

			$mensaje .= '<table  width="100%" border="2" cellpadding="00" cellspacing="00">
			 <tr><td colspan="5" align="center"><font color="#000000"><h3>DATOS PERSONALES</h3></td></tr>';
			$mensaje .= "<tr >";
			$mensaje .=  "<th  bgcolor='#FFFFFF'>Fecha Ingreso</th>";
			$mensaje .=  "<th  bgcolor='#FFFFFF'>Rut</th>";
			$mensaje .=  "<th  bgcolor='#FFFFFF'>Nombre</th>";
			$mensaje .=  "<th  bgcolor='#FFFFFF'>Apellido Paterno</th>";
			$mensaje .=  "<th  bgcolor='#FFFFFF'>Apellido Materno</th>";
			$mensaje .=  "</tr>";
			$mensaje .=  "<tr>";
			$mensaje .=  "<td>".$filasf['FechaCambio']."</td><td>".$filasf['Rut']."</td><td>".$filasf['Nombre']."</td><td>".$filasf['ApellidoP']."</td><td>".$filasf['ApellidoM']."</td>";
			$mensaje .=  "</tr></table>";

			/**************EMPRESA Y SUCURSAL******************/

			$querysuc=mysql_query("select * from sucursal where Codigo = '".$filasf['IDSucursal']."' ");
			while ($filasuc=mysql_fetch_array($querysuc))
			{ 

				$queryemp=mysql_query("select * from negocio where ID = '".$filasf['IDNegocio']."' ");
				while ($filaemp=mysql_fetch_array($queryemp))
				{

					?>
					<table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">
					<?

					echo "<br>";
					echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>SEGMENTO Y UBICACI&Oacute;N</h3></div></td></tr>';
					echo "<tr class='modo1'>";
					echo "<th  bgcolor='#FFFFFF'>Segmento</th>";
					echo "<th  bgcolor='#FFFFFF'>Red</th>";
					echo "<th  bgcolor='#FFFFFF'>Direccion</th>";
					echo "<th  bgcolor='#FFFFFF'>Comuna</th>";
					echo "<th  bgcolor='#FFFFFF'>Region</th>";
					echo "</tr>";
					echo "<tr class='modo2'>";
					echo "<td>".$filaemp['Nombre']."</td><td>".$filasf['Cargo']."</td><td>".$filasuc['Direccion']."</td><td>".$filasuc['Comuna']."</td><td>".$filasuc['Region']."</td></tr></table>";

					$mensaje .=  '<table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">';
					//$mensaje .=  "<br>";
					$mensaje .= '<tr ><td colspan="8"><font color="#000000"><div align="center"><h3>SEGMENTO Y UBICACI&Oacute;N</h3></div></td></tr>';
					$mensaje .= "<tr class='modo1'>";
					$mensaje .= "<th  bgcolor='#FFFFFF'>Segmento</th>";
					$mensaje .= "<th  bgcolor='#FFFFFF'>Red</th>";
					$mensaje .= "<th  bgcolor='#FFFFFF'>Direccion</th>";
					$mensaje .= "<th  bgcolor='#FFFFFF'>Comuna</th>";
					$mensaje .= "<th  bgcolor='#FFFFFF'>Region</th>";
					$mensaje .= "</tr>";
					$mensaje .= "<tr class='modo2'>";
					$mensaje .= "<td>".$filaemp['Nombre']."</td><td>".$filasf['Cargo']."</td><td>".$filasuc['Direccion']."</td><td>".$filasuc['Comuna']."</td><td>".$filasuc['Region']."</td></tr></table>";

				}
			}
		

			/************TABLA PRODUCTOS Y TALLAS*********/
			?>
			<table border="1" cellpadding="00" width="100%" cellspacing="00" class="tabla">
			<?

			echo "<br>";
			//echo "<tr><td colspan='3'><hr noshade></td></tr>";
			echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>PRODUCTOS SOLICITADOS</h3></div></td></tr>';
			echo "<tr class='modo1'>";
			echo "<th  bgcolor='#FFFFFF'>Prenda</th>";
			echo "<th  bgcolor='#FFFFFF'>Cantidad</th>";
			echo "<th  bgcolor='#FFFFFF'>Talla Solicitada</th>";
			echo "<th  bgcolor='#FFFFFF'>Talla Recibida</th>";
			echo "<th  bgcolor='#FFFFFF'>Observacion</th>";
			echo "<th  bgcolor='#FFFFFF'>Maternal</th>";
			echo "</tr>";

			$mensaje .= '<table border="2" cellpadding="00" width="100%" cellspacing="00" class="tabla">';
			//echo "<tr><td colspan='3'><hr noshade></td></tr>";
			$mensaje .= '<tr ><td colspan="8" align="center"><font color="#000000"><h3>PRODUCTOS SOLICITADOS</h3></td></tr>';
			$mensaje .= "<tr >";
			$mensaje .= "<th  bgcolor='#FFFFFF'>Prenda</th>";
			$mensaje .= "<th  bgcolor='#FFFFFF'>Cantidad</th>";
			$mensaje .= "<th  bgcolor='#FFFFFF'>Talla Solicitada</th>";
			$mensaje .= "<th  bgcolor='#FFFFFF'>Talla Recibida</th>";
			$mensaje .= "<th  bgcolor='#FFFFFF'>Observacion</th>";
			$mensaje .= "<th  bgcolor='#FFFFFF'>Maternal</th>";
			$mensaje .= "</tr>";

			$query=mysql_query("select * from arreglo where RutFun = '".$rutF."' ORDER BY IDProducto ");
			while ($filas=mysql_fetch_array($query))
			{
				/**** 	prendas		**/
				$queryp=mysql_query("select * from prenda where ID='".$filas['IDProducto']."' ORDER BY ID ASC");
				while ($filasp=mysql_fetch_array($queryp))
				{
					echo "<tr class='modo2'>";
					echo "<td>".$filasp['Modelo']."</td><td>".$filas['Cantidad']."</td><td>".$filas['TallaArreglo']."</td><td>".$filas['TallaDespacho']."</td><td>".$filas['Observacion']."</td><td>".$filas['Maternal']."</td></tr>";

					$mensaje .= "<tr>";
					$mensaje .= "<td>".$filasp['Modelo']."</td><td>".$filas['Cantidad']."</td><td>".$filas['TallaArreglo']."</td><td>".$filas['TallaDespacho']."</td><td>".$filas['Observacion']."</td><td>".$filas['Maternal']."</td></tr>";

				}//while producto

			}//while tallajeencionpersonas

			$mensaje .= "</table>";
			$mensaje .= "<br> No responda este mensaje, ante cualquier duda comunicarse al mail: centroatencionpersonas@bancochile.cl .";			
				
			//echo "mail=".$mail."-mensaje:".$mensaje."<br>";
						
			// mail($mail, $asunto, utf8_decode($mensaje), $header);
			//mail($mail,$asunto,$mensaje ,$headers); COMENTADO A PETICION DE BANCOCHILE DESCOMENTAR PARA HABILITAR EL ENVIO DE EMAIL

		}//while funcionarios

		echo "</table>";
		
	?>
	
		<center>
		
		  <p>
			  <br /><br />
			______________________________
			<br />
			<font face='BCH Beta Light' color='#003366'  size='+1'>FIRMA Y RUT</font></p>
			<p>&nbsp;</p>
		  
		  
			<p><font color="#003366" size="+1" face="BCH Beta Light"><a href="javascript:imprSelec('seleccion')" >IMPRIMIR</a></font>
			<br />
			  </p>
			  <p><font color="#003366" size="+1" face="BCH Beta Light"><a href="cerrar_sesion.php" >FINALIZAR</a></font>
			<br />
		 
			 </p>

		</center>	  
		
		
		</DIV>
		<?	
			
	//} //fin si las tallas recibidas son las mismas a las solicitadas
	}else
	{
		if($sinTalla>0)
		{
		
			
			echo "<br><br><br><br><br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Debe ingresar la talla recibida y la talla solicitada, las cuales deben ser diferentes <br> o ingresar tipo maternal u observaci&oacute;n<br><br><center><a href='usu6.php'>Volver</a></center><br><br></font></center>";
		}
	
	}
	
}//empty rut

//include 'pie.php';

?>
    
    

</body>
</html>
<?php 

}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>