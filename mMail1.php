<?php 

 include 'conexion.php';

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<head>
<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />

<title>Formulario</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>
<style type="text/css">
            .btnIngresa
            {
            background: url(/img/continuar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 30px;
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
                      
</style>

</head>
<body class="body">

<?php 
$listos=0; 
$rutF =  $_POST["rutF"];
$email =  $_POST["email"];

if (empty($rutF) )
{
echo "<br><br><br><h2 color='#003366' align='center' >Debe Ingresar Datos<br><br><br><br><br><br><br><br></h2>";
}
else
{

	$sql="Update login Set email='".$email."' Where Rut='".$rutF."'";
	//echo $sql;
	mysql_query($sql);
	if(mysql_affected_rows())
	{
	   $listos=$listos+1;
	} 
	 

	$sql="Update funcionarios Set Email='".$email."' Where Rut='".$rutF."'";
	//echo $sql;
	mysql_query($sql);
	if(mysql_affected_rows())
	{
	   $listos=$listos+1;

	} 

		
	if($listos>0)
	{
		
		echo "<br><br><center><font face='Calibri' color='#003366' size='+2'>Actualizado</font></center><br>";
	}	
		
		
}


?>
<br>
<br>
<br>
<br>
	
<br>
<br><br><br>

<?



?>