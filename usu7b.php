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
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">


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
            .btnguardar
            {
            background: url(/img/guardar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 34px;
	    width: 155px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
             
            .btnIngresa
            {
            background: url(/img/ingresar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 31px;
	    width: 90px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:25px;
    		
            }
                      
.Estilo11 {
	font-size: 19px;
	font-family: "BCH Beta Bold";
}
.Estilo12 {font-size: 18px}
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


//se quito encuesta para eso se reemplazo $sqlQ5 por $sqlQ11.
$sqlQ5 = "select RutFun from encuesta where RutFun = '".$rutfun."'";
$resQ5 = mysql_query($sqlQ5);

if(mysql_affected_rows())
{



}else{
?>


<div id="my_popup" style="border:1px dotted gray;padding:.3em;background-color:#EFEFEF;position:absolute;width:875px;height:886px;right:209px;top:71px">
    <div align="right">
        <a href="javascript:hide_popup('my_popup')"></a>    </div>
   
    <table width="862" height="89" border="0">
      <tr>
        <td height="87"><p class="Estilo11 "><font color="#000066">Te agradecemos responder esta peque&ntilde;a encuesta. No tardar&aacute;s m&aacute;s de cinco minutos en completarla y nos ser&aacute; de gran ayuda conocer tu opini&oacute;n y grado de satisfacci&oacute;n respecto al proceso de uniformes:</font></p>        </td>
      </tr>
    </table>

<form id="formQ" name="formQ" method="post" action="usu7c.php">
  <table width="864" height="465">

<tr>
	<td><font face="BCH Beta Light" color="#000066" size="+1">1.-  ¿Recibiste tu uniforme en el plazo señalado?<font><td></tr>
<tr>
	
	<td><p>
	  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name="pregunta1">
        <option >
          <?pregunta1?>
          </option>
        <option value='SI'>SI &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
        <option value='NO'>NO &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
      </select>
	</p>
	  <p>&nbsp; </p></td>

<td>
	
	<br>	</td>
</tr>

<tr>
	<td><font face="BCH Beta Light" color="#000066"  size="+1">2.-  ¿La talla del uniforme recibido, es la misma que tienes ingresada en el portal?<font><td></tr>
<tr>
	<td><p>
	  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name="pregunta2">
        <option >
          <?pregunta2?>
          </option>
       <option value='SI'>SI &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
        <option value='NO'>NO &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
      </select>
	</p>
	  <p>&nbsp;</p></td>
</tr>

<tr>
	<td><font face="BCH Beta Light" color="#000066"  size="+1">3.-  ¿Cómo evalúas las prendas entregadas en relación a las costuras, el pegado de botones, durabilidad de los forros, peeling, etc.?<font><td></tr>
<tr>
	<td><p>
	  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name="pregunta3">
        <option >
          <?pregunta3?>
          </option>
       <option value='5'>Excelente</option>
       <option value='4'>Muy Buena</option>
	   <option value='3'>Buena</option>
	   <option value='2'>Mala</option>
	   <option value='1'>Muy Mala</option>
      </select>
	</p>
	  <p>&nbsp; </p></td>
</tr>

<tr>
	<td><font face="BCH Beta Light" color="#000066" size="+1">4.-  ¿Cómo consideras la calidad de las telas de las prendas del uniforme?<font><td></tr>
<tr>
	<td><p>
	  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name="pregunta4">
        <option >
          <?pregunta4?>
          </option>
       <option value='5'>Excelente</option>
       <option value='4'>Muy Buena</option>
	   <option value='3'>Buena</option>
	   <option value='2'>Mala</option>
	   <option value='1'>Muy Mala</option>
      </select>
	</p>
	  <p>&nbsp; </p></td>
</tr>

<tr>
	<td><font face="BCH Beta Light" color="#000066" size="+1">5.-  ¿Cómo evalúas la comodidad de las prendas de tu uniforme?<font><td></tr>
<tr>
	<td><p>
	  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name="pregunta5">
        <option >
          <?pregunta5?>
          </option>
       <option value='5'>Excelente</option>
       <option value='4'>Muy Buena</option>
	   <option value='3'>Buena</option>
	   <option value='2'>Mala</option>
	   <option value='1'>Muy Mala</option>
      </select>
	</p>
	  <p>&nbsp; </p></td>
</tr>

<tr>
	<td><font face="BCH Beta Light" color="#000066" size="+1">6.-  ¿Cómo evalúas el portal para registrar tallas y solicitudes de cambios en cuanto a la facilidad y rapidez?<font><td></tr>
<tr>
	<td><p>
	  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name="pregunta7">
        <option >
          <?pregunta7?>
          </option>
       <option value='5'>Excelente</option>
       <option value='4'>Muy Buena</option>
	   <option value='3'>Buena</option>
	   <option value='2'>Mala</option>
	   <option value='1'>Muy Mala</option>
      </select>
	</p>
	  <p>&nbsp; </p></td>
</tr>

<tr>
	<td><font face="BCH Beta Light" color="#000066" size="+1">7.-  ¿Cómo evalúas la oportunidad para responder tu consultas dentro de las 48 horas establecidas?<font><td></tr>
<tr>
	<td><p>
	  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name="pregunta8">
        <option >
          <?pregunta8?>
          </option>
       <option value='5'>Excelente</option>
       <option value='4'>Muy Buena</option>
	   <option value='3'>Buena</option>
	   <option value='2'>Mala</option>
	   <option value='1'>Muy Mala</option>
      </select>
	</p>
	  <p>&nbsp; </p></td>
</tr>

<tr>
	<td><font face="BCH Beta Light" color="#000066" size="+1">8.-  Finalmente, ¿cómo evalúas tu experiencia con el beneficio del uniforme?<font><td></tr>
<tr>
	<td><p>
	  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name="pregunta9">
        <option >
          <?pregunta9?>
          </option>
       <option value='5'>Excelente</option>
       <option value='4'>Muy Buena</option>
	   <option value='3'>Buena</option>
	   <option value='2'>Mala</option>
	   <option value='1'>Muy Mala</option>
      </select>
	</p>
	  <p>&nbsp; </p></td>
</tr>


<tr>
	<td align="center"><font face="BCH Beta Light" color="#000066" size="+1">
	Si deseas realizar alguna sugerencia y/o comentario, favor ingresalo aqui 
	<?
	echo "<input  type='hidden' name='preguntaRut' id='preguntaRut' value='".$rutfun."' size='60'>";
	?>
	</font><td></tr>
<tr>
	<td align="center">
	  <p>
	    <textarea name="pregunta6" cols="90" id="pregunta6"></textarea>
	    <br>	
	    </p>
	 
	  <tr>
	<td align="center"><input name="submit" type="submit" value="Guardar" class="btnguardar"/></a></td>
</tr>
	  
	  </td>
</tr>

<tr>	</tr>
</table>

</form>

</div>

<?
}


?>




<?



if (($_POST["pregunta1"] != "") and ($_POST["pregunta2"] != "") and ($_POST["pregunta3"] != "") and ($_POST["pregunta4"] != "") and ($_POST["pregunta5"] != "") and ($_POST["pregunta7"] != "") and ($_POST["pregunta8"] != "") and ($_POST["pregunta9"] != "")) 
{

	$sqlQ  =  sprintf("INSERT INTO encuesta( RutFun, respuesta1 , respuesta2,respuesta3,respuesta4,respuesta5,respuesta6,respuesta7,respuesta8,respuesta9) VALUES ('%s','%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')", mysql_real_escape_string($respuestaRut), mysql_real_escape_string($respuesta1), mysql_real_escape_string($respuesta2), mysql_real_escape_string($respuesta3), mysql_real_escape_string($respuesta4), mysql_real_escape_string($respuesta5), mysql_real_escape_string($respuesta6), mysql_real_escape_string($respuesta7), mysql_real_escape_string($respuesta8), mysql_real_escape_string($respuesta9));
	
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