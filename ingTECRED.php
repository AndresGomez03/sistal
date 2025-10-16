<html>
<head>  
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Formulario Ingreso</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>   
<script type="text/javascript">
$(function(){
		$("#rut8").mask("99999999-*");
	
})
</script>


<style type="text/css">
<!--
.Estilo2 {color: #FF0000}
-  ->
</style>

<script type="text/javascript">
//function which is called as soon as a user types a single character
function update()
{   
    //Step 1:create XMLHttpRequest object to make AJAX call.
    try{
        //for firefox,chrome and opera.
        xmlHttp=new XMLHttpRequest();
    }catch(e){
        try{
        //for IE    
        xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
    }
    catch(e2){
        //Otherwise, notify browser doesn't support ajax.
        alert('Sorry ! AJAX not supported');
    }
    }
    //create a handler function to handle the response
    xmlHttp.onreadystatechange=function(){
        //execute the code only when response is successfull
        //readyState=4 denotes success
        //HTTP status=200 denotes OK.
        if(xmlHttp.readyState==4&&xmlHttp.status==200){
            //update the div inside HTML with the respone text received.
            document.getElementById('content').innerHTML=xmlHttp.responseText;
        }
    }
    //make AJAX call
    xmlHttp.open('GET','ingTECREDa.php?content='+document.getElementById('search_text').value,true);
    xmlHttp.send(null);
	
	
	var mytext = document.getElementById("search_text"); 
	mytext.value = "";
	mytext.focus();

}
</script>


</head>

<body>

<table border="00" cellpadding="00" cellspacing="00" class="tabla">
<tr class="modo2">
  <td width="30%"valign="top" style="padding-left:10px;">Usuario :<strong><span class="Estilo4">
  </span>
   <?php 
	if (isset($_SESSION['k_usuario'])) 
	{
	   echo '<b>'.$_SESSION['k_nombres'].'</b>';
	}	
	?>
</strong>
    </td>
	<td  width="50%" valign="top"><? include'reloj.php' ;?></td>
    <td width="20%" valign="top"><div align="center" style="font-size:14px"><strong><a href="cerrar_sesion.php" class="Estilo5">Cerrar Sesion</a> </strong></div></td>
</tr>
</table>

<center>
<?
include 'cabecera.php'; 
echo "<br><br>";

include 'conexion.php';


//$vaciaTicket=mysql_query("delete from ticket");

//$sql4="Select * From empresa ";
//$result4=mysql_query($sql4);
?>

<h2>Ingrese Credencial </h2>
<p>Para ingresar RUT manualmente, se debe anteponer 3705600+(rut sin DV)+000 </p>
<p>&nbsp;</p>
<form name='myForm'>
    <input type="text" id="search_text" onChange="update()">
</form>



<div id="content">
  <p>&nbsp;</p>
  <p>&nbsp;</p>
</div>




<form action="ingTECRED.php" name="frmDatos" id="frmDatos" method="post"> 

<table width="539">

  <td align="center"  bgcolor="#CCCCCC">
<strong>Observaci&oacute;n (Opcional) </strong>
 <input type="text"  name="EmpTransp" ></td>
</tr>
</table>

<p>&nbsp;  </p>
<p>
  <input type="submit"  name="submit" value="Grabar Datos Despacho" />
  
  
</p>
</form>

</center>
<?

if(isset($_POST['submit']) )
{

$guia = $_POST['guia'];
$Voucher = $_POST['Voucher'];
$EmpTransp = $_POST['EmpTransp'];


$fechahoy=strftime( "%Y-%m-%d", time() );

	$sqlT="SELECT * FROM ticket ";
	
	//echo $sqlT."<br />";
	
	$resT = mysql_query($sqlT);


	while($rowT = mysql_fetch_array($resT))
	 {	 
	 	$sqlUp = "update funcionarios set Estado = 'ENTREGADO' ,FechaGuia = '".$fechahoy."' ,EmpTransp = '".$EmpTransp."'  where Region = '".$rowT["RutFun"]."' ";
		 
		mysql_query($sqlUp);		 
		if(mysql_affected_rows())
		{
			$sqlR="SELECT * FROM funcionarios WHERE Region = '".$rowT["RutFun"]."'	";
			$resR=mysql_query($sqlR);			
			$asunto = "Estado de Entrega Invitacion";			
			while ($rowR=mysql_fetch_array($resR))
			{ 		
				$mail = $rowR['Email'];
				$headers = "MIME-Version: 1.0" . "\r\n";
				$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";//hay que agregar esta cabecera para que lo tome como html 
				$headers .= 'From: <contacto@sistal.cl>' . "\r\n";			
				$mensaje = "Estimado(a): ";
				$mensaje .= "Su invitacion fue entregada exitosamente con fecha: " . date('d/m/Y', time());
				$mensaje .= ". No responda este mensaje, ante cualquier duda comunicarse al mail: contacto@santander.cl .";
				
				mail($mail, $asunto, utf8_decode($mensaje), $headers);

			}
		
		
		}
			//echo "update funcionarios set ESTADO = 'ENTREGADO' where ID = '".$rowT["RutFun"]."' <br />"; 	
	  }




$vaciaTicket=mysql_query("delete from ticket");

}else
{

$vaciaTicket=mysql_query("delete from ticket");
}

?>


</body>
</html>  