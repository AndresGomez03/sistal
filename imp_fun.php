<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>

</head><body>
<H1>IMPORTAR CSV FUNCIONARIOS</H1>

<form action="imp_fun.php" method="post" enctype="multipart/form-data" name="form2" >

<b>Seleccionar Archivo</b><input name="archivo"  type="file" id="archivo"><br/>
<br>
<input name="submit" type="submit" id="button" value="Cargar">
</form>

El orden de las colunas es: <br />
ID, IDSucursal,	Rut	,Nombre	,ApellidoP	,ApellidoM	,Sexo, IDNegocio, Cargo	,Email	,Telefono, , celular, region<br />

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

$tabla = "funcionarios"; // nombre de la tabla de la BD
$row = 0;
$handle = fopen($dirfinal, "r");

while (($data = fgetcsv($handle, 1000, ",")) !== FALSE ) 
{
    $num = count($data);
    $row++;
	$datos = explode(";", $data[0]);
/*
	$Rut = strtoupper($datos[0]);
	$Nombre = strtoupper($datos[0]);
	$ApellidoP = strtoupper($datos[0]);
	$ApellidoM = strtoupper($datos[0]);
	$Cargo = strtoupper($datos[0]);
$Email = strtoupper($datos[0]);
$Cargo = strtoupper($datos[0]);
$Cargo = strtoupper($datos[0]);*/


	$sql = "INSERT INTO ".$tabla." (ID, IDSucursal,	Rut	,Nombre	,ApellidoP	,ApellidoM	,Sexo, IDNegocio, Cargo	,Email	,Telefono, Celular, Region	) 
	VALUE ('".strtoupper($datos[0]). "','".strtoupper($datos[1])."','" .strtoupper($datos[2]). "','" .strtoupper($datos[3]). "','" .strtoupper($datos[4]). "','" .strtoupper($datos[5]). "','" .strtoupper($datos[6]). "','" .strtoupper($datos[7]). "','" .strtoupper($datos[8]). "','" .strtoupper($datos[9]). "','" .strtoupper($datos[10]). "','" .strtoupper($datos[11]). "','" .strtoupper($datos[12]). "' ) ";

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
