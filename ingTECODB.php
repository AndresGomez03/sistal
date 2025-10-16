<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4)
{

//$_SESSION["newsession"]="antes de post<br>";
?>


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
    xmlHttp.open('GET','ingTECODBa.php?content='+document.getElementById('search_text').value,true);
    xmlHttp.send(null);
	
	
	var mytext = document.getElementById("search_text"); 
	mytext.value = "";
	mytext.focus();

}
</script>


<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />
<style type="text/css">
          
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:10px;
    		overflow-x: hidden;
 	    position:relative;	
            }
                      
</style>
</head>
<body class="body">

<table border="00" cellpadding="00" cellspacing="00" class="tabla">
<tr class="modo2">
 
</strong>
    </td>
    
</tr>
</table>

<center>
<?


include 'cambia_fecha.php';
include 'cabecera2.php';
include 'conexion.php';
	
$emp =  $_SESSION["k_idnegocio"];


$sexo =  $_POST["sexo"];
$sucu =  $_POST["sucu"];

$fechahoy=strftime( "%Y-%m-%d", time() );




//$vaciaTicket=mysql_query("delete from ticket");

//$sql4="Select * From empresa ";
//$result4=mysql_query($sql4);
?>




<h3>Ingrese Ticket</h3>
<form name='myForm'>
    <input type="text" id="search_text" onChange="update()">
</form>



<div id="content"></div>
<div id="q"></div>



<form action="ingTECODB.php" name="frmDatos" id="frmDatos" method="post"> 


<table>



<td colspan="5" align="center"  bgcolor="#CCCCCC">
<strong>RUT / NOMBRE RECEPCION</strong>
 <input type="text"  name="Recepcion" >
</td>
</tr>




</table>

<input type="submit"  name="submit" value="Grabar Datos Despacho" />


</form>

</center>
<?

if(isset($_POST['submit']) )
{


$Recepcion = $_POST['Recepcion'];



$fechahoy=strftime( "%Y-%m-%d", time() );

	$sqlT="SELECT * FROM ticket ";
	
	//echo $sqlT."<br />";
	
	$resT = mysql_query($sqlT);


	while($rowT = mysql_fetch_array($resT))
	 {	 
	 	$sqlUp = "update funcionarios set FechaRecep = '".$fechahoy."',Recepcion = '".$Recepcion."'  where ID = '".$rowT["RutFun"]."' ";
		 
		mysql_query($sqlUp);		 
		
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
<br />
<br />

<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>