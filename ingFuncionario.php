<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2)
  {
?>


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
xmlhttp.open("GET","ingFa.php?q="+str,true);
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

<? include ('m1.php'); ?>


<?

$idNegocio = $_GET['idNegocio'];

?>


<?
$sql4="Select * From empresa where IDNegocio = '".$idNegocio."' ";
$result4=mysql_query($sql4);
?>
<form>
 <h2>1- Seleccione Empresa a la que pertenece:</h2><br>

<select name="users" onChange="showUser(this.value)">
<option value="">Seleccionar Empresa:</option>
<?
while ($row4=mysql_fetch_array($result4))
{ 
  echo '<option value="'.$row4["ID"].'">'.$row4["RFantasia"]; 

  }
?>
</select><br>
</form>




<form action="ingFuncionario.php" name="frmDatos" id="frmDatos" method="post"  enctype="multipart/form-data" > 
<div id="txtHint">
<!-- <b>Seleccione Empresa a la que pertenece</b> -->
</div>
<br>



<table>
	<tr>
		<td>
			<b>Seleccionar Archivo con extension CSV (delimitado por comas)</b>
			<br>
			<input name="archivo"  type="file" id="archivo"><br/>
			
		</td>
	</tr>
</table>

<table border="00" cellpadding="00" cellspacing="00"  class="tabla1">
	<tr  class="modo2">
<td colspan="7" align="center">
<strong>ORDEN COLUMNAS</strong>
</td>
</tr>
<tr  class="modo1">

		<td>
		Rut
		</td>
		<td>
		Nombre
		</td>
		<td>
		ApellidoP
		</td>
		<td>
		ApellidoM
		</td>
		<td>
		Telefono
		</td>
		<td>
		Email
		</td>
		
		<td>
		Sexo
		</td>
		
		<td>
		CentroC
		</td>
		
		<td>
		DescripcionCentro
		</td>
		<td>
		Cargo
		</td>
		
	</tr>
	
	<tr  class="modo3">

		<td>
		12.345.678-K
		</td>
		<td>
		maria
		</td>
		<td>
		perez
		</td>
		<td>
		Lopez
		</td>
		<td>
		89786654
		</td>
		<td>
		m.lopez@email.com
		</td>		
		<td>
		DAMA
		</td>
		
		<td>
		CentroC
		</td>
		
		<td>
		DescripcionCentro
		</td>	
		
		<td>
		Cargo
		</td>
		
		
	</tr>	
</table>


<table width="400" align="center">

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

$idNeg = $_POST['idNeg'];
echo "idNeg: ".$idNeg."<br>";
$suc = $_POST['sucu'];
echo " ID sucursal:".$suc."<br>";
$idEmp= $_POST['idE'];
echo "ID EMpresa: ".$idEmp."<br>";

$idNegocio = $_POST['idNegocio'];
echo "idNegocio: ".$idNegocio."<br>";


if (!empty ($idNeg) )   
{
  if (!empty ($suc) )   
  {

		$file = $HTTP_POST_FILES['archivo']['name']; //recibe el nombre del archivo seleccionado	
		$extend = tipoArchivo($file);   // se le asigna a $extend la extencion del archivo subido	
		$csv = "csv";  //se asigna la extencion q se desea
		
		if (empty ($extend) )   //si no hay extencion (si no se sube un archivo)
		{ 
		echo "Debe ingresar un archivo con extencion csv";
		
		}
		else 
		{
			echo " -	La extencion del archivo es   .".$extend . "  "; //muestra la extencion del archivo 
			if ($extend == $csv)  //si el archivo corresponde a un csv
			{
				echo " -	Nombre archivo : ".$file."  ";
				$dirfinal = "csv/".$file."";
				echo " -	Direccion : ".$dirfinal."<br>";
				
					if (is_uploaded_file($HTTP_POST_FILES['archivo']['tmp_name']))
					 {
						 copy($HTTP_POST_FILES['archivo']['tmp_name'], $dirfinal);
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
					
					$sqlDel="DELETE FROM tallaje Where RutFun ='".$datos[0]. "'";
					mysql_query($sqlDel);
					
					$rutt = $datos[0];
					$nomFun = $datos[1];
				
					$sql = "INSERT INTO ".$tabla." (IDNegocio ,IDSucursal ,Estado ,Rut , Nombre, ApellidoP,ApellidoM, Telefono,Email, Sexo, CentroC , DescripcionCentro, Cargo) 	
					VALUE ('".$idNeg."','".$suc."' , '' , '".$datos[0]. "','".$datos[1]."','" .$datos[2]. "','" .$datos[3]. "','" .$datos[4]. "','" .$datos[5]. "','" .$datos[6]. "','" .$datos[7]. "','" .$datos[8]. "','" .$datos[9]. "') ";
				
					
				 $result=mysql_query($sql, $Con);
				 
				 $sqlPrenda = "select * from prenda where IDNegocio = '".$idNeg."' and Genero = '".$sexo."'  ";
				$res8 = mysql_query($sqlPrenda);
				if(mysql_affected_rows())
				{  
					while ($fil9 = mysql_fetch_array($res8))
					{			
						
						
						$srt  =  sprintf("INSERT INTO tallaje ( RutFun, IDProducto , Confeccion ) VALUES ( '%s', '%s', '%s')", mysql_real_escape_string($datos[0]), mysql_real_escape_string($fil9['ID']), mysql_real_escape_string($fil9['Descripcion'])	);
				$rest=mysql_db_query($BD,$srt,$Con);
						
						
					}
				}
				 
				 /////consulta si existe rut en login
				 $sqlCL = "select * from login where Rut='".$datos[0]."'";
				 $rCL = mysql_query($sqlCL);
				 if(mysql_num_rows($rCL) > 0)
				 {  
				 	$sqlLog="UPDATE login SET rol = '3' usuario = '".$datos[0]."' ,password = '".$datos[0]."'  ,nombres = '".$datos[1]."' ,ApellidoP = '".$datos[2]."' ,ApellidoP = '".$datos[3]."' ,email = '".$datos[5]."' ,Cargo= '".$datos[9]."' ,IDNegocio = '".$idNeg."' WHERE Rut = '".$datos[0]."' ";
					mysql_query($sqlLog);	
				 
				 }else
				 {
			    $roll="3";			
			    $sqlh3  =  sprintf("INSERT INTO login ( Rut, usuario , password, rol, nombres ,ApellidoP , ApellidoM , Cargo , email ,IDNegocio ) VALUES ('%s','%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')", mysql_real_escape_string($datos[0]), mysql_real_escape_string($datos[0]), mysql_real_escape_string($datos[0]), mysql_real_escape_string("3"), mysql_real_escape_string($datos[1])	, mysql_real_escape_string($datos[2])	, mysql_real_escape_string($datos[3])	, mysql_real_escape_string($datos[9]), mysql_real_escape_string($datos[5]), mysql_real_escape_string($idNeg)	);
					$res=mysql_db_query($BD,$sqlh3,$Con);
				 
				 }
				 
				 /////
				 			
				 
		}//fin while
		fclose($handle);
				echo "se insertaron " .$row." en la tabla de la BD ";		
			}
			
			else {
			echo ". Debe ser CSV";
			}
			
		}//fin else epmty $extend
	} //else { echo "debe apretar el boton";} //POST Submit

 }//empty sucursal
 else{
 	echo "Debe ingresar sucursal";
 }

}// empty idNegocio
else{
//echo "Debe ingresar negocio";
}
?>


<?
echo "<br>";
	include'pie.php';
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