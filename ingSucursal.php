<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2)
  {
?>
<? include ('m1.php'); ?>
<html>
<head>  
<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Formulario Ingreso</title>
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
xmlhttp.open("GET","ingSucursal.php?q="+str,true);
xmlhttp.send();
}
</script>
<style type="text/css">
<!--
.Estilo2 {color: #FF0000}
-->
</style>
</head>
<body>
<center>
<?

include 'conexion.php';

?>


<table><tr><td>


<form action="ingSucursal.php?idNeg<? echo $idNeg ; ?>" name="frmDatos" id="frmDatos" method="post"  enctype="multipart/form-data" > 

 <table>
	<tr>
		<td>
			<b>Seleccionar Archivo</b>
			<br>
			<input name="archivo"  type="file" id="archivo"><br/>
			
		</td>
	</tr>
</table>

<table border="00" cellpadding="00" cellspacing="00"  class="tabla1">
	<tr  class="modo2">
<td colspan="8" align="center">
<strong>ORDEN COLUMNAS</strong>
</td>
</tr>
<tr  class="modo1">
	
		
		<td>
		ID
		</td>
		<td>
		Estado
		</td>
		<td>
		Guia
		</td>
		<td>
		Fecha Guia
		</td>
		<td>
		Voucher
		</td>		
		<td>
		Empresa Transp
		</td>
		<td>
		Recepcion
		</td>
		<td>
		Fecha Recepcion
		</td>

	
	</tr>
	
	<tr  class="modo3">

		
		<td>
		Numero
		</td>
		<td>
		Varchar (30)
		</td>
		<td>
		Numero
		</td>
		<td>
		Date
		</td>
		<td>
		Varchar (50)
		</td>		
		<td>
		Varchar (50)
		</td>
		<td>
		Varchar (50)
		</td>
		<td>
		Date
		</td>
	</tr>	

<tr>
<td align="center"> <span class="Estilo2"><b>Recuerde completar todos los campos antes de continuar</b></span><br></td>
</tr>
<tr>
<td align="center"><input type="submit" name="submit" value="Continuar" /></td>
</tr>
</table>


</form>
</center>

<?php


function elimina_acentos($cadena){
$tofind = "Ã€ÃÃ‚ÃƒÃ„Ã…Ã Ã¡Ã¢Ã£Ã¤Ã¥Ã’Ã“Ã”Ã•Ã–Ã˜Ã²Ã³Ã´ÃµÃ¶Ã¸ÃˆÃ‰ÃŠÃ‹Ã¨Ã©ÃªÃ«Ã‡Ã§ÃŒÃÃŽÃÃ¬Ã­Ã®Ã¯Ã™ÃšÃ›ÃœÃ¹ÃºÃ»Ã¼Ã¿Ã‘Ã±";
$replac = "AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuyNn";
return(strtr($cadena,$tofind,$replac));
}

// funcion retorna extencion de archivo a subir
function tipoArchivo($elArchivo)
{
$laExtension=strtolower(end(explode('.',$elArchivo)));
return $laExtension;
}


// guardar archivos al servidor
if($_POST['submit'] ) //si se apreta el boton
{

				$file = $_FILES['archivo']['name']; //recibe el nombre del archivo seleccionado	
			$extend = tipoArchivo($file);   // se le asigna a $extend la extencion del archivo subido	
			$csv = "csv";  //se asigna la extencion q se desea
			//echo "idNeg: ".$file."<br>";
			if (empty ($extend) )   //si no hay extencion (si no se sube un archivo)
			{ 
			echo "Debe ingresar un archivo con extencion csv";
			
			}
			else 
			{
				//echo " -	La extencion del archivo es   .".$extend . "  "; //muestra la extencion del archivo 
				if ($extend == $csv)  //si el archivo corresponde a un csv
				{
				//	echo " -	Nombre archivo : ".$file."  ";
					$dirfinal = "csv/".$file."";
				//	echo " -	Direccion : ".$dirfinal."<br>";
					
						if (is_uploaded_file($_FILES['archivo']['tmp_name']))
						 {
							 copy($_FILES['archivo']['tmp_name'], $dirfinal);
						 }
					
					$tabla = "funcionarios"; // nombre de la tabla de la BD
					$row = 0;
					$handle = fopen($dirfinal, "r");
					
					while (($data = fgetcsv($handle, 1000, ",")) !== FALSE ) 
					{
						$num = count($data);
						$row++;
						$datos = explode(";", $data[0]);
						$fch  = date('Y-m-d', strtotime($datos[10])); 
						
						if(!empty($datos[0]) and !empty($datos[1]))
						{
					
					
					$sql = "UPDATE ".$tabla." SET Estado = '".$datos[1]."', Guia = '".$datos[2]."', FechaGuia = '".$datos[3]."', Voucher = '".$datos[4]."', EmpTransp = '".$datos[5]."', Recepcion = '".$datos[6]."', FechaRecep = '".$datos[7]."' WHERE ID = '".$datos[0]."' and DespachoN > 0 and EstadoT = 'OK'";				
						
					 mysql_query($sql);
										
						//$sql = "INSERT INTO ".$tabla." (IDEmpresa, Codigo, Nombre, Direccion, SucursalR, Comuna, Region, Telefono, Email, Encargado ) 	VALUE (".$idEmp.",0,'".$datos[0]."','".$datos[1]."','".$datos[2]."','".$datos[3]."','".$datos[4]."','".$datos[5]."','".$datos[6]."','') ";				
						//echo " -	Nombre archivo : ".$sql."  ";
					// $result=mysql_query($sql, $Con);
					
						
						}
								 
			}//fin while
			fclose($handle);
					echo "se insertaron " .$row." en la tabla de la BD ";		
				}
				
				else {
				echo ". Debe ser CSV";
				}
				
			}//fin else epmty $extend
		} 
	
	
	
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