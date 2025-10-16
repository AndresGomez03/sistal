<?


include 'conexion.php';


$to = 'julio.gomez@insetdata.cl';
$subject = 'Confirmacion de Recepcion de tu Uniforme';

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= 'From: <contacto@sistal.cl>' . "\r\n";

$message .= "<html><head></head><body>";
					$message .= "<p><font face='Calibri'>Estimado(a):</font></p> ";
					$message .= "<p><font face='Calibri'>Nuestro proveedor nos inform&oacute; que ya realiz&oacute; el despacho de tu uniforme.  Si ya lo recibiste necesitamos que ingreses al portal www.uniformesbch.sistal.cl ,  y confirmes su recepci&oacute;n. Este paso es muy importante para cerrar el  proceso de entrega y para validar que &eacute;ste haya sido entregado en las fechas programadas. Si tienes problemas para acceder, puedes intentarlo mediante google chrome o algun otro buscador, ademas el portal esta habilitado para utilizarlo desde cualquier ubicacion y dispositivo con conexion a Internet.</font></p>";
					$message .= "<p><font face='Calibri'>Cualquier duda respecto a este proceso, te agradecemos canalizarla directamente con nuestro Centro de Atenci&oacute;n Personas al anexo 32549, o enviando un correo a centroatencionpersonas@bancochile.cl.</font></p>";

					$message .= "<br><p><font face='Calibri'>Atentamente.</font></p>";
					$message .= "<p><font face='Calibri'>Uniformes Bancochile</font></p>";
					$message .= "</body></html>";


					//mail("sagv.82@gmail.com", $subject, $message, $headers);
					
					
					/*
$sqlD="SELECT Email,Rut FROM funcionarios where Guia != 0 and Estado = 'DESPACHO' ";
if($filD=mysql_fetch_array(mysql_query($sqlD)))
{		
	$email=$filD['Email'];
	$Rut=$filD['Rut'];
		
	mail($email, $subject, $message, $headers);
	
}
*/

?>

