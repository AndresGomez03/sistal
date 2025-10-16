<html>
<head>
<?
 include 'conexion.php';
?>

</head>
<body>

<?

$imagen =  $_GET["imagen"];
$idNego =  $_GET["emp"];


echo "<td align='center'>";
echo '<img src="img/'.$idNego.'/'.$imagen.'.jpg"></td>';
echo '</td>';
?>

</body>
</html>