<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>

<?php

include 'cabeceraf.php'; 
echo "<br><br>";
include 'conexion.php';


////////// creacion  de PDF con codigos de barra
require('code39.php');

$pdf = new PDF_Code39();

for ($i = 1; $i < 30; $i++) 
{

	//crea paginas con 6 codigos de barras
	if((($i % 6) == 0) or ($i == 1))
	{
		$pdf->AddPage();
		$j = 3;
		$k = 10;		
		$c = 18;		
	}	
	$pdf->SetFont('Arial','B',10);  
    
	$cord = $c + 13;
	
	$pdf->SetXY($j,$c);
	$pdf->Multicell(0,2," Linea 1 \n \n Linea 2 \n \n Linea 3");
	
	$pdf->Code39($j, $cord, '123456789');	
	
	$c = $c + 45;
}


 $pdf->Output("nom.pdf","");

////////// fin creacion  de PDF con codigos de barra
?>


<a href="nom.pdf">Documento PDF</a>


</body>

</html>
