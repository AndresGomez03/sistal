<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>
<body>
<form action="busca_producto.php" method="post">  
<?
include'conexion.php';

$sql4="Select * From prenda ";
$result4=mysql_query($sql4);
?>

Seleccionar ID Producto: 
<select name="idprod" >
<option value="">Seleccione :</option>
<?
while ($row4=mysql_fetch_array($result4))
{ 
  echo '<option value="'.$row4["ID"].'">'.$row4["CodigoCliente"]	.'  -  '.$row4["Descripcion"]; 
  }
?>
</select>

Seleccionar ID Producto: 
<select name="tal" >
<option >40</option>
<option >44</option>
<option >46</option>
<option >42</option>
<option >48</option>
<option >S</option>
<option >M</option>
<option >L</option>

</select>



<input type="submit" name="submit" value="Consultar" /></form>


<?
if ($_POST['submit']) 
{

$idp = $_POST['idprod'];
$talla = $_POST['tal'];
 echo "idProducto".$idp."<br>";
  echo "Talla".$tal."<br>";
 
 
$sql="SELECT * FROM tallaje WHERE IDProducto = '".$idp."' and Talla = '".$talla."'";
$result = mysql_query($sql);
$numeroRegistros=mysql_num_rows($result);
echo "numeroRegistros: ".$numeroRegistros."<br />";
/*
while($row = mysql_fetch_array($result))
  {

  echo "RutFun: " . $row['RutFun']."<br>";
  echo "IDProducto: " . $row['IDProducto']."<br>";
    echo "Cantidad: " . $row['Cantidad']."<br>";
	    echo "Talla: " . $row['Talla']."<br>";
    echo "FechaIngreso: " . $row['FechaIngreso']."<br>";

  }*/


}


?>


</body>
</html>
