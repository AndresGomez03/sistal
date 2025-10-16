<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==5 or $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==6 or $_SESSION["k_rol"]==7 or $_SESSION["k_rol"]==11)
{
 include 'conexion.php';
include 'cabecera2.php';


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<script language="javascript">
function show_popup(id) {
    if (document.getElementById){
        obj = document.getElementById(id);
        if (obj.style.display == "none") {
            obj.style.display = "";
        }
    }
}
function hide_popup(id){
    if (document.getElementById){
        obj = document.getElementById(id);
        if (obj.style.display == ""){
            obj.style.display = "none";
        }
    }
}
</script>


<title>Tallas</title>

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
<br>
<div align="center">


<?
include 'conexion.php';

$sending = "F";

$fechahoy=strftime( "%Y-%m-%d", time() );
//////////////
//cuestionario
$respuesta1=strtoupper($_POST['pregunta1']);
$respuesta2=strtoupper($_POST['pregunta2']);
$respuesta3=strtoupper($_POST['pregunta3']);
$respuesta4=strtoupper($_POST['pregunta4']);
$respuesta5=strtoupper($_POST['pregunta5']);
$respuesta6=strtoupper($_POST['pregunta6']);
$respuesta7=strtoupper($_POST['pregunta7']);
$respuesta8=strtoupper($_POST['pregunta8']);
$respuesta9=strtoupper($_POST['pregunta9']);
$respuestaRut=strtoupper($_POST['preguntaRut']);



$rutF = strtoupper($_POST['rutF']);
$rutFo = strtoupper($_POST['rutFo']);
$rutfun = $_SESSION["k_rut"];
$fechahoy=strftime( "%Y-%m-%d", time() );
$rutfun2 = $_POST["rutfun2"];


//se quito encuesta para eso se reemplazo $sqlQ5 por $sqlQ1.
$sqlQ5 = "select RutFun from encuesta where RutFun = '".$rutfun."'";
$resQ5 = mysql_query($sqlQ5);

if(mysql_affected_rows())
{

?>
<div id="my_popup" style="display:none;border:1px dotted gray;padding:.3em;background-color:#EFEFEF;position:absolute;width:590px;height:546px;right:277px;top:19px">
    <div align="right">
        <a href="javascript:hide_popup('my_popup')">X</a>
    </div>


<p  align="center">&nbsp;</p>
<h4  align="left">Muchas gracias por contestar la encuesta.</h4>
<p  align="center">&nbsp;</p>
<form id="formQ" name="formQ" method="post" action="usu7c.php">
<input name="submit" type="submit" value="SALIR" />
</form>

</div>
<?

}else{
?>
<div id="my_popup" style="display:none;border:1px dotted gray;padding:.3em;background-color:#EFEFEF;position:absolute;width:395px;height:136px;right:478px;top:76px">
    <div align="right">
        <a href="javascript:hide_popup('my_popup')">X</a>
    </div>
    


<h3  align="center"><p  align="center">Muchas gracias por contestar la encuesta.</p></h3>
<p  align="center">&nbsp;</p>
<form id="formQ" name="formQ" method="post" action="usu7c.php">
<input name="submit" type="submit" value="SALIR" />
</form>

</div>

<?
}





if (($_POST["pregunta1"] != "") and ($_POST["pregunta2"] != "") and ($_POST["pregunta3"] != "") and ($_POST["pregunta4"] != "") and ($_POST["pregunta5"] != "") and ($_POST["pregunta7"] != "") and ($_POST["pregunta8"] != "") and ($_POST["pregunta9"] != "")) 
{

	$sqlQ  =  sprintf("INSERT INTO encuesta( RutFun, respuesta1 , respuesta2,respuesta3,respuesta4,respuesta5,respuesta7,respuesta8,respuesta9,respuesta6) VALUES ('%s','%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')", mysql_real_escape_string($respuestaRut), mysql_real_escape_string($respuesta1), mysql_real_escape_string($respuesta2), mysql_real_escape_string($respuesta3), mysql_real_escape_string($respuesta4), mysql_real_escape_string($respuesta5), mysql_real_escape_string($respuesta7), mysql_real_escape_string($respuesta8), mysql_real_escape_string($respuesta9), mysql_real_escape_string($respuesta6));
	
	$resQ=mysql_db_query($BD,$sqlQ,$Con);
			
	if(mysql_affected_rows())
	{
		
	}
	
}



if (empty($rutfun) and empty($_POST["pregunta1"]) and empty($_POST["pregunta2"]) and empty($_POST["pregunta3"]) and empty($_POST["pregunta4"]) and empty($_POST["pregunta5"]) and empty($_POST["pregunta7"]) and empty($_POST["pregunta8"]) and empty($_POST["pregunta9"]))
{
	echo "<br><center><font face='BCH Beta Light' color='#003366' size='+2'>Para completar la encuesta, debe contestar todas las preguntas<br><br><center><a href='javascript:window.history.back();'>Volver</a></font></center><br>"; 
}
else 
{

$sql2="Update login Set rol = '11'  Where Rut ='".$rutfun."'";
mysql_query($sql2);

}

?>




<br>
<br />
	<form name="iniciar_sesiom" method="post" action="validar_usuario.php">
    <br />
<br />

<?
$jq = "select * from login where Rut = '".$rutfun."' ";
$resi= mysql_query($jq);

if ($rww = mysql_fetch_array($resi))
{

?>
	 <table width="60%"  border="00" align="center">
     <tr><td width="57%" align="center">
     <input type="hidden" name="usuario" size="0"  readonly="" maxlength="30" value="<? echo $rww['usuario'] ;?>" />
     </td>
     </tr>

      <tr>
      <td align="center">
              <input type="hidden" name="password" size="0"  readonly="" maxlength="30" value="<? echo $rww['password'] ;?>" />
                            <input type="hidden" name="cambiousu6" size="0"  readonly="" maxlength="30" value="<? echo $rutfun ;?>" />
    </td>
     </tr>
     <tr>
      <div align="center">
            <p>&nbsp;</p>
            <p><font face='BCH Beta Light' color="#003366" size=5>  Gracias por confirmar la recepción de tu uniforme.<br><br> Recuerda que su uso es obligatorio. </font></p>
                        <p>&nbsp;</p> 
						<p>&nbsp;</p>
						
</div>
          <?php /*?><input  name="submit" type="submit"  value="Para cambiar la talla de uno o m&aacute;s productos recibidos, pinchar AQUI   " /><?php */?>
       </td>
       </tr>
      </table>
          
</form>
    
    <p align="center"><a href="cerrar_sesion.php"><img src="img/finalizar.jpg"></a></p>
</div>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<? }
//include 'pie.php';
?>

</body>
<div align="center">
<?
include'pie.php';
?>
</div>
</html>
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>