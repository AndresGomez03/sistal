<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Pie</title>

<style type="text/css">
            .btnPie
            {
            background: url(/img/footer.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 56px;
	    width: 1230px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
             
        
                      
</style>

</head>

<body >
<br >
<?php 

$proovedor = "";
if($_SESSION["k_rol"]==3 or $_SESSION["k_rol"]==2  or $_SESSION["k_rol"]==8)
{
 include 'conexion.php';
 	

	//echo "Pro1:".$proovedor."<br>";
 
 	$sqlSuc= "select distinct negocio.Proveedor as proveedor from login inner join negocio on negocio.ID = login.IDNegocio
			where  login.Rut= '".$_SESSION["k_rut"]."'";
			
				//echo "sql:".$sqlSuc."<br>";
			
	
	$resSuc = mysql_query($sqlSuc);
	while($filSuc = mysql_fetch_array($resSuc))
	{
		$proovedor  = $filSuc['proveedor'];	
	}

	
	if($proovedor  == "Lady Keylon")	
	{
	
	 ?>
		<table align="center" width="50%"  height="10"  bgcolor="#ffffff" >
			<tr>
			<br >
			<td align="center"><font color="#00568F" ><h4>Cualquier consulta referente al despacho de su uniforme, contactarse con el proveedor <? echo $proovedor;  ?> al fono XXXXXXXX o env&iacute;e un mail a :  <A  HREF="mailto:XXXXXXX@XXXXXX.cl"><font color="#FFFFFF">XXXXXX@XXXXXXX.cl  <A></h4></font></td></tr>
</table> 
	 <?
	
	}
	else if($proovedor  == "Bensons")	
	{
	
	//echo "Pro:".$proovedor."<br>";
	
	 ?>	 
		<table align="center" width="50%"  height="10"  bgcolor="#ffffff" >
			<tr>
			<br >
			<td align="center"><font color="#00568F"><h4>Cualquier consulta referente al despacho de su uniforme, contactarse con el proveedor <? echo $proovedor;  ?> al fono YYYYYYYYY o env&iacute;e un mail a :  <A  HREF="mailto:YYYYYY@YYYYYYY.cl"><font color="#FFFFFF">YYYYYYY@YYYYYYY.cl<A></h4></font></td>
			</tr>
</table> 
	 <?
	
	}
	else if($proovedor  == "Scappini")
	{
	 ?>
		<table align="center" width="50%"  height="10"  bgcolor="#fffffff" >
			<tr>
			<br >
			<td align="center"><font color="#00568F"><h4>Cualquier consulta referente al despacho de su uniforme, contactarse con el proveedor <? echo $proovedor;  ?> al fono WWWWWWWW o env&iacute;e un mail a :  <A  HREF="mailto:WWWWWWW@WWWWWWW.cl"><font color="#00568F">WWWWWWW@WWWWWWWW.cl<A></h4></font></td>
			</tr>
		</table> 
	 <?
		
	}
	else //ninguno
	{
	 ?>
		<table align="center" width="61%"  height="10"   >
			<tr>
			<td align="center"><font color="#00568F">&nbsp;</font>
			<h4><font color="#00568F"></h4>
			<h4>&nbsp;</h4>
			<h4>Si tienes dudas y/o consultas sobre el proceso de la entrega del Uniforme Corporativo, puedes contactarnos telefónicamente al anexo ZZZZZZ o al correo ZZZZZZZZZZZZ@ZZZZZZZZ.cl</h4></td>
			</tr>
</table> 
	    
        <div align="center">
  <?
	} 

 
}
else
{
?>
  <table align="center" width="61%"  height="10"   >
			<tr>
			<td align="center">
			<h4><font face='Candara' color='#00568F' size='+0'></h4>
			
			<h4>Si tienes dudas y/o consultas sobre el proceso de la entrega del Uniforme Corporativo, puedes contactarnos telef&oacute;nicamente al XXXXXX o al correo XXXXXXX@XXXXXXXX.cl</h4></td>
			</tr>
</table> 
  <?
}

	
?>
        </div>
</body>
</html>