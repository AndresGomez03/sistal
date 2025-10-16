<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link href="css/tabla3.css" rel="stylesheet" type="text/css"   />
<link href="css/tblAm.css" rel="stylesheet" type="text/css"   />
<link href="css/tablaCab.css" rel="stylesheet" type="text/css"   />
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head><body>

<?
include 'conexion.php';

//$tipoC = "PENDIENTE";
//$criterio = "where Estado like '%" . $tipoC . "%'";
$sql0="SELECT * FROM funcionarios ";//total funcionarios 
$res0=mysql_query($sql0) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros0=mysql_num_rows($res0);

$sql0a="SELECT * FROM funcionarios where Estado != 'RECHAZADO' ";//total funcionarios 
$res0a=mysql_query($sql0a) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros0a=mysql_num_rows($res0a);




$tipoC = "PENDIENTE";
$criterio = "where Estado like '%" . $tipoC . "%'";
$sql="SELECT * FROM funcionarios ".$criterio;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros=mysql_num_rows($res);

$tipoC2 = "RECHAZADO";
$criterio2 = "where Estado like '%" . $tipoC2 . "%'";
$sql2="SELECT * FROM funcionarios ".$criterio2;
$res2=mysql_query($sql2) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros2=mysql_num_rows($res2);

$tipoC3 = "ACEPTADO";
$criterio3 = "where Estado like '%" . $tipoC3 . "%'";
$sql3="SELECT * FROM funcionarios ".$criterio3;
$res3=mysql_query($sql3) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros3=mysql_num_rows($res3);

$criterio4 = "where  EstadoE != '' and Estado != 'RECHAZADO' ";
$sql4="SELECT * FROM funcionarios ".$criterio4;
$res4=mysql_query($sql4) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numeroRegistros4=mysql_num_rows($res4);

//////////////FROM TALLAJE

$st0="SELECT * FROM tallaje  ";
$rt0=mysql_query($st0) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$num0=mysql_num_rows($rt0);

///solo con tallafinal
$str5="SELECT * FROM tallaje where TallaFinal !='' ";
$rtr5=mysql_query($str5) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numr5=mysql_num_rows($rtr5);
///
$str51="SELECT * FROM tallaje where Talla !='' ";
$rtr51=mysql_query($str51) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numr51=mysql_num_rows($rtr51);
///
$str6="SELECT * FROM tallaje where TallaFinal ='' ";
$rtr6=mysql_query($str6) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numr6=mysql_num_rows($rtr6);

///
$str61="SELECT * FROM tallaje where Talla ='' ";
$rtr61=mysql_query($str61) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numr61=mysql_num_rows($rtr61);

///
$st="SELECT * FROM tallaje where Talla ='' and TallaFinal ='' ";
$rt=mysql_query($st) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$numt=mysql_num_rows($rt);
///
$st1="SELECT * FROM tallaje where Talla !='' and TallaFinal='' ";
$rt1=mysql_query($st1) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$num1=mysql_num_rows($rt1);
///
$st2="SELECT * FROM tallaje where Talla ='' and TallaFinal !='' ";
$rt2=mysql_query($st2) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$num2=mysql_num_rows($rt2);

$dt="SELECT * FROM tallaje where Talla !='' and TallaFinal !='' ";
$rdt=mysql_query($dt) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
$tot=mysql_num_rows($rdt);


$res= $numeroRegistros0a - ($num0/7);//calculo funcionarios sin talla

echo "TOTAL FUNCIONARIOS:<b>".$numeroRegistros0a."</b><br>";
echo "TOTAL FUNCIONARIOS+RECHAZADOS:<b>".$numeroRegistros0." </b>Incluidos Rechazados<br>";
echo "NUEVOS ACEPTADOS:<b>".$numeroRegistros3."</b><br>";
echo "NUEVOS PENDIENTES:<b>".$numeroRegistros."</b><br>";
echo "NUEVOS RECHAZADOS:<b>".$numeroRegistros2."</b><br>";
echo "CON CAMBIO DE EMPRESA:<b>".$numeroRegistros4."</b><br><br>";
//echo "TALLAJEE:<b> ".$num0 ."</b><br>";// 7 produtos
echo "CON TALLA:<b> ".$num0/7 ."</b><br>";// 7 produtos

$res5= $num0/7;
echo "CON TALLA:<b> ". round($res5)."</b><br>";

echo "sin tallaaaaaa:".$numt."<br>";///////tallafinal='' y talla =''

echo "toootaaal tallaaaaaas:".$tot."<br>";///////tallafinal='' y talla =''


echo "SIN TALLA:<b> ". $res ."</b><br>";
echo "SIN TALLA:<b> ". round($res) ."</b><br>";

echo "SOLO CON TALLA FINAL :<b> ". $numr5/7 ."</b><br>";
echo "SOLO CON TALLA FINAL :<b> ". round($numr5/7) ."</b><br>";

echo "SOLO CON TALLA INICIAL:<b> ". round($numr51/7) ."</b><br>";

?>



</body>
</html>
