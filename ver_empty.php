<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<?
 include ('conexion.php');
 
 $result = mysql_query("SELECT * FROM funcionarios ");
$numeroRegistros=mysql_num_rows($result);

if ($row = mysql_fetch_array($result)){



do {

if (empty ($row["Email"]))
{
$i++;
echo "  ".$row["Nombre"]."  ";
echo "  ".$row["ApellidoP"]."  ";
echo "  ".$row["ApellidoM"]."  ";
echo "  ".$row["Cargo"]."  ";
echo "<br>";
}

} while ($row = mysql_fetch_array($result));
echo $numeroRegistros;
echo "<br>";
echo $i;
echo "<br>";
//echo "</table> style="margin-left: 50"> echo "</table> \\n";

} else {
echo "¡ La base de datos está vacia !";
}
 

?>
</body>
</html>
