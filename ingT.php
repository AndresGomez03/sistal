<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if( $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4 or $_SESSION["k_rol"]==1
)
{
include 'conexion.php';
include 'cabecera2.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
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
    xmlHttp.open('GET','ingTa.php?content='+document.getElementById('search_text').value,true);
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
    
</table>

<center>
<?

echo "<br><br>";

include 'conexion.php';


//$vaciaTicket=mysql_query("delete from ticket");

//$sql4="Select * From empresa ";
//$result4=mysql_query($sql4);
?>

<h3>Ingrese Ticket</h3>
<form name='myForm'>
    <input type="text" id="search_text" onChange="update()">
</form>



<div id="content"></div>




<form action="ingT.php" name="frmDatos" id="frmDatos" method="post"> 

<table>

<td colspan="5" align="center"  bgcolor="#CCCCCC">
<strong>Guia</strong>
 <input type="text"  name="guia" >
</td>
</tr>

<td colspan="5" align="center"  bgcolor="#CCCCCC">
<strong>Voucher</strong>
 <input type="text"  name="Voucher" >
</td>
</tr>

<td colspan="5" align="center"  bgcolor="#CCCCCC">
<strong>Empresa Transporte</strong>
 <input type="text"  name="EmpTransp" >
</td>
</tr>


</table>

<input type="submit"  name="submit" value="Grabar Datos Despacho" />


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
	 	$sqlUp = "update funcionarios set Estado = 'DESPACHO' ,Guia = '".$guia."' ,FechaGuia = '".$fechahoy."' ,Voucher = '".$Voucher."' ,EmpTransp = '".$EmpTransp."'  where ID = '".$rowT["RutFun"]."' ";
		 
		mysql_query($sqlUp);		 
		if(mysql_affected_rows())
		{
			$sqlR="SELECT * FROM funcionarios WHERE ID = '".$rowT["RutFun"]."'	";
			$resR=mysql_query($sqlR);			
			$asunto = "Estado de Solicitud Uniforme Corporativo ";			
			while ($rowR=mysql_fetch_array($resR))
			{ 		
				$mail = $rowR['Email'];
				$header = 'Desde: ' . $mail . " ";					
				$mensaje = "Estimado(a): ";
				$mensaje .= "Su Uniforme ha sido despachado por medio de la empresa de transporte '".$_POST['EmpTransp']."'. ";
						$mensaje .= "El env&iacute;o a su sucursal est&aacute; programado para el: " . date('d/m/Y', time());
						$mensaje .= "";
						$mensaje .= "Le agradecemos confirmar la recepcion ingresando al portal de uniformes: http://www.demo.sistal.cl en el menu Revisa Tu Despacho. ";
				
				mail($mail, $asunto, utf8_decode($mensaje), $header);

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


<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>