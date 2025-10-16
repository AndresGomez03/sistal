<head>
<title>Envio Mail </title>
</head>

<body>

<?
$nombre = $_POST['nombre'];
$mail = $_POST['mail'];
$empresa = $_POST['empresa'];
$asunto = $_POST['asunto'];
//$asunto = 'Contacto desde www.serviciosgyv.cl';

$header = 'Desde: ' . $mail . " ";


$mensaje = "Mensaje enviado por: " . $nombre . ", de la empresa: " . $empresa . " ";
//$mensaje .= "Su e-mail es: " . $mail . " ";
$mensaje .= "Mensaje: " . $_POST['mensaje'] . " ";
$mensaje .= "Enviado el " . date('d/m/Y', time());

mail($mail, $asunto, utf8_decode($mensaje), $header);

echo '<br><br><h1>Mensaje Enviado</h1>';
?> 

</body>
<a href="aEmp.php"> Salir </a>
</html>
