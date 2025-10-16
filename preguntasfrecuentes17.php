<?php 

session_start();

if(!$_SESSION) {

  session_destroy();

  header("Location: intranet.php"); }

else {

if($_SESSION["k_rol"]==16 or $_SESSION["k_rol"]==15 or $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4 or $_SESSION["k_rol"]==17)

{





include 'conexion.php';

include 'm15.php';



?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>SISTAL</title>







<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />



<style type="text/css">

            .btnIngresa

            {

            background: url(/img/continuar.png) no-repeat;

            cursor:pointer;

            border: none;

            height: 24px;

	    width: 73px;

	    padding: 10px;

	    line-height: 48px;

            color : transparent;

            }

             

            

            

            .body

            {

            background: url(/img/nubes.jpg) no-repeat;

            margin-left:25px;

    		

            }

</style>



</head>

<body class="body">
<center>
<table width="86%" border="00" cellpadding="00" cellspacing="00" class="tabla">
    <tr> <br />
        <br />
        <br />
      <td width="100%" height="325"><font color="#003366">&nbsp;
          </font>
        <div align="center">
        <p><font color="#003366" size=5>En el Chile nos preocupamos por entregarte la mejor experiencia con tu </font></p>
        <p><font color="#003366" size=5>uniforme, por lo que te invitamos a revisar los siguientes m&oacute;dulos, que </font></p>
        <p><font color="#003366" size=5>responder&aacute;n las dudas que puedas tener relacionadas con este beneficio.</font></p>
        </div>
        <div align="center">
        <p><font color="#003366"><br />

            <br />

              </font>            </p>

            <table width="786" height="139" border="0">

              <tr>

                <td width="436" height="75"><div align="center"><a href="javascript:void(0)"onclick="window.open('http://www.demo.sistal.cl/Convertidor de tallas.pdf', 'View','width=670px,height=650px,menubar=no,status=no')"><img src="img/manuales/convertidor.jpg" width="149" height="43"  /></a></div></td>

                <td width="435" height="75"><div align="center"><a href="javascript:void(0)"onclick="window.open('http://www.demo.sistal.cl/Preguntas frecuentes.pdf', 'View','width=670px,height=650px,menubar=no,status=no')"><img src="img/manuales/preguntas.jpg" width="149" height="43"  /></a></div></td>

              </tr>

              <tr>

                <td width="436" height="39"><div align="center"><a href="javascript:void(0)"onclick="window.open('http://www.demo.sistal.cl/manuales.php', 'View','width=670px,height=650px,menubar=no,status=no')"><img src="img/manuales/manuales.jpg" width="149" height="43" /></a></div></td>

                <td width="435" height="39"><div align="center"><a href="javascript:void(0)"onclick="window.open('http://www.demo.sistal.cl/mantencion.png', 'View','width=670px,height=650px,menubar=no,status=no')"><img src="img/manuales/videos.jpg" width="149" height="43" /></a></div></td>

              </tr>

            </table>
          </div> </td>
    </tr>
  </table>
</center>
</body>

</html>



<?php 

echo "<br><br><br><br><br><br><br><br>";

	





}

else

{session_destroy();

 header("Location: intranet.php");}

}





?>