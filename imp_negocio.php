<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>

</head><body>
<form action="imp_negocio.php" method="post" enctype="multipart/form-data" name="form2" >

<b>Seleccionar Archivo</b><input name="archivo"  type="file" id="archivo"><br/>
<br>
<input name="submit" type="submit" id="button" value="Cargar">
</form>

<?php

include 'conexion.php';
// funcion retorna extencion de archivo a subir
function tipoArchivo($elArchivo)
{
$laExtension=strtolower(end(explode('.',$elArchivo)));
return $laExtension;
}

// guardar archivos al servidor

if($_POST['submit'] ) //si se apreta el boton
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

$tabla = "negocio"; // nombre de la tabla de la BD
$row = 0;
$handle = fopen($dirfinal, "r");

while (($data = fgetcsv($handle, 1000, ",")) !== FALSE ) 
{
    $num = count($data);
    $row++;
	$datos = explode(";", $data[0]);
/*
	echo " data0: ".$datos[0] ." <br>";
	echo " data1: ". $datos[1]." <br>";
	echo " data2: ".$datos[2] ." <br>";
	echo " data3: ". $datos[3]." <br>";
	echo " data4: ".$datos[4] ." <br>";
	echo " data5: ". $datos[5]." <br>";
	echo " data6: ".$datos[6] ." <br>";						
*/
	$fech  = date('Y-m-d', strtotime($datos[3])); 
 				

	$sql = "INSERT INTO ".$tabla." ( ID, Nombre, IDCliente, FechaInicio, Contacto, Telefono, Email ) 
	VALUE ('".$datos[0]."','".$datos[1]."','".$datos[2]."','".$fech."','" .$datos[4]. "','" .$datos[5]. "','" .$datos[6]. "') ";

//	$sql = "INSERT INTO ".$tabla." (  Nombre, IDCliente, FechaInicio, FechaTermino,	Contacto, Telefono, Email ) 
//	VALUE ('".$datos[1]."','".$datos[2]."','".$fech."','" .$termino. "','" .$datos[5]. "','" .$datos[6]. "','" .$datos[7]. "') ";


	echo $sql. "<br>";
     $result=mysql_query($sql, $Con);
}//fin while
fclose($handle);
echo "se insertaron " .$row." en la tabla de la BD ";

}
else {
echo ". Debe ser CSV";
}

}//fin else epmty $extend
} //else { echo "debe apretar el boton";} //POST Submit
?>


</body>
</html>
