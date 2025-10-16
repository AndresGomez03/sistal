<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Formulario de Ingreso</title>
<link href="css/tblAm.css" rel="stylesheet" type="text/css"   />
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>

<script type="text/javascript">
function showUser(str)
{
if (str=="")
  {
  document.getElementById("txtHint").innerHTML="";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==7 && xmlhttp.status==200)
    {
    document.getElementById("txtHint").innerHTML=xmlhttp.responseText;
	
    }
  }
xmlhttp.open("GET","ingFc.php?qr="+str,true);
xmlhttp.send();
}
</script>
</head><body>
<?
function elimina_acentos($cadena){
$tofind = "Ã€ÃÃ‚ÃƒÃ„Ã…Ã Ã¡Ã¢Ã£Ã¤Ã¥Ã’Ã“Ã”Ã•Ã–Ã˜Ã²Ã³Ã´ÃµÃ¶Ã¸ÃˆÃ‰ÃŠÃ‹Ã¨Ã©ÃªÃ«Ã‡Ã§ÃŒÃÃŽÃÃ¬Ã­Ã®Ã¯Ã™ÃšÃ›ÃœÃ¹ÃºÃ»Ã¼Ã¿Ã‘Ã±";
$replac = "AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuyNn";
return(strtr($cadena,$tofind,$replac));
}

?>

<?
include 'cabeceraf.php';
//echo "<br><br>";
include 'conexion.php';
$fechahoy=strftime( "%Y-%m-%d", time() );

//echo "EMPRESA<BR>";/////////////
$rt = $_POST['rut'];
//echo "Rut Empresa: ".$rt."<br>";
$idEmp= $_POST['idE'];
//echo "ID EMpresa: ".$idEmp."<br>";
$idNeg = $_POST['idNeg'];
//echo "idNeg: ".$idNeg."<br>";
$gir = $_POST['giro'];
//echo "Giro: ".$gir."<br>";
$dress = $_POST['dire'];
//echo "Direccion".$dress."<br>";
$contact = $_POST['contacto'];
//echo "Contacto: ".$contact."<br>";
$rsoci= $_POST['rsoc'];
//echo "rsoci: ".$rsoci."<br>";
$rfant= $_POST['rfan'];
//echo "razon fantasia: ".$rfant."<br>";

//echo "SUCURSAL<BR>";/////////////
$suc = $_POST['sucu'];
//echo " ID sucursal:".$suc."<br>";

//Datos Recien Ingresados por Funcionaria
//echo "INFO FUNCIONARIA  Recien ingresado";
$rutt1 = $_POST['rutFun'];
$rutt = strtoupper($rutt1);
//echo "_--".$rutt."--_";
$nomFun1 = $_POST['nomFun'];
$nomFun2 = strtoupper($nomFun1);
$nomFun= elimina_acentos($nomFun2);
//echo "_--".$nomFun."--_";
$appFun1 = $_POST['appFun'];
$appFun2 = strtoupper($appFun1);
$appFun= elimina_acentos($appFun2);
//echo "_--".$appFun."--_";
$apmFun1 = $_POST['apmFun'];
$apmFun2 = strtoupper($apmFun1);
$apmFun = elimina_acentos($apmFun2);
//echo "_--".$apmFun."--_";

$fonoFun1 = $_POST['fonoFun'];
$fonoFun= strtoupper($fonoFun1);
//echo "_--".$fonoFun."--_";
$emailFun1 = $_POST['emailFun'];
$emailFun = strtoupper($emailFun1);
//echo "_--".$emailFun."--_";
$estado = "PENDIENTE";
$sexo = $_POST['Sexo'];



/************************* VALIDAR RUT ***********************************/
function val_rut($r)
{
	$r=strtoupper(ereg_replace('\.|,|-','',$r));
	$sub_rut=substr($r,0,strlen($r)-1);
	$sub_dv=substr($r,-1);
	$x=2;
	$s=0;
	for ( $i=strlen($sub_rut)-1;$i>=0;$i-- )
	{
		if ( $x >7 )
		{
			$x=2;
		}
		$s += $sub_rut[$i]*$x;
		$x++;
	}
	$dv=11-($s%11);
	if ( $dv==10 )
	{
		$dv='K';
	}
	if ( $dv==11 )
	{
		$dv='0';
	}
	if ( $dv==$sub_dv )
	{
		return true;
	}
	else
	{
		return false;
	}
}
/************************* FIN FUNCION VALIDA RUT ***********************************/

if (empty($rutt))
{
echo "<br><br><br><br><br><br><h2 align='center'>Debe Ingresar Rut</h2><br><br><br><br><br><br><br><br><br><br><br>";
} else 
{
	if ( val_rut($_POST['rutFun']) )
	{
	//echo 'el rut es CORRECTO :-)';
		if (empty($suc))
		{
echo "<br><br><br><h2 align='center'>Ha ocurrido un error, Por favor vuelva a seleccionar Empresa y Direccion laboral</h2><br><center><a href='ingF.php'>VOLVER</a><center><br><br><br><br><br><br><br><br>";
}else{

    
  if (empty($nomFun) or empty($appFun)or empty($apmFun )or empty($fonoFun)or empty($emailFun) )
		{echo "<br><br><center><h2>Debe Ingresar todos sus datos</h2><a href='ingF.php'>Volver</a></center> <br><br><br><br><br><br><br><br><br>";}
		else {
  
	$sqlfun ="select * from funcionarios where Rut = '".$rutt ."'";
	$resfun = mysql_query($sqlfun);
	if(mysql_affected_rows())
	{
	echo "<br><br><br><center><h3>Usted ya se encuentra registrado</h3><a href='intranet.php'>Ingrese</a> </center>";
	} 
	else 
	{

	$srh  =  sprintf("INSERT INTO funcionarios ( Rut, IDSucursal , Nombre, ApellidoP,ApellidoM, Telefono,Email, Estado, IDNegocio,Sexo) VALUES ('%s','%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')", mysql_real_escape_string($rutt), mysql_real_escape_string($suc), mysql_real_escape_string($nomFun), mysql_real_escape_string($appFun), mysql_real_escape_string($apmFun), mysql_real_escape_string($fonoFun), mysql_real_escape_string($emailFun), mysql_real_escape_string($estado), mysql_real_escape_string($idNeg), mysql_real_escape_string($sexo)	);

	$res=mysql_db_query($BD,$srh,$Con);

		if(mysql_affected_rows()){
			//	echo "<br><br><br><center><h1>COMPLETADO</h1></center>";
		} else {
		echo "<center>No se pudo Guardar en la Base Datos, Intentelo Nuevamente</center>";
			} /* Cierre del else */



	$sqlPrenda = "select * from prenda where IDNegocio = '".$idNeg."' and Genero = '".$sexo."'  ";
	$res8 = mysql_query($sqlPrenda);
	if(mysql_affected_rows())
	{  
  		while ($fil9 = mysql_fetch_array($res8))
		{			
			
			$srt  =  sprintf("INSERT INTO tallaje ( RutFun, IDProducto , Confeccion ) VALUES ( '%s', '%s', '%s')", mysql_real_escape_string($rutt), mysql_real_escape_string($fil9['ID']), mysql_real_escape_string($fil9['Descripcion'])	);
	$rest=mysql_db_query($BD,$srt,$Con);
			
			
	        }
	}
	

	$roll="3";			
	$sqlh3  =  sprintf("INSERT INTO login ( Rut, usuario , password, rol, nombres) VALUES ('%s','%s', '%s', '%s', '%s')", mysql_real_escape_string($rutt), mysql_real_escape_string($rutt), mysql_real_escape_string($rutt), mysql_real_escape_string($roll), mysql_real_escape_string($nomFun)	);
			$res=mysql_db_query($BD,$sqlh3,$Con);
			if(mysql_affected_rows()){
		//		echo "<br><br><br><center><h1>COMPLETADO</h1></center>";
				} else {
				echo "<center>No se pudo Guardar en la Base Datos, Intentelo Nuevamente</center>";
				} /* Cierre del else */
			
////****************************asegurarse q los datos sean ingresados
	} /* Cierre del else */

	$qry = "select * from funcionarios where Rut ='".$rutt."' ";
	$rslt= mysql_query($qry);
	if ($filas = mysql_fetch_array($rslt))
	{ echo "<br><br><h2><center>Ingrese o Actualice sus datos.<br> presione continuar </h2></center><br><br><br>";	
		?>
		
	<form name="iniciar_sesiom" method="post" action="validar_usuario.php">
    <br />
<br />

<?
$jq = "select * from login where Rut = '".$rutt."' ";
$resi= mysql_query($jq);

if ($rww = mysql_fetch_array($resi))
{

?>
	 <table width="100%"  border="0" align="center">
     <tr>
     <td width="57%" align="center">
     <input type="text" name="usuario" size="0"  readonly="" maxlength="30" value="<? echo $rww['usuario'] ;?>" />
     </td>
     </tr>

      <tr>
      <td align="center">
              <input type="password" name="password" size="0"  readonly="" maxlength="30" value="<? echo $rww['password'] ;?>" />
    </td>
     </tr>
     <tr>
      <td align="center"><br />
          <input  name="submit" type="submit"  value="CONTINUAR" />
       </td>
         </tr>
       </table>
          
</form>
<br /><br /><br /><br /><br /><br />
		
		<?
		}//if existe rut en login  
		}else {

///////////**********************************************************
		}

}
}
}
else
{
	echo "<br><br><br><br><br><br>";
echo"<br><br><center><h2>Rut Incorrecto <br><br>Debe ingresar correctamente su Rut, deacuerdo al ejemplo (09452478-K) o tener la precaucion de anteponer '0' cuando su rut sea inferior a 10000000-0 </h2><a href='ingF.php'>Volver</a></center><br><br><br><br><br><br><br><br><br>";
}
}
?>

<?
//echo "<br><br><br><br><br><br>";
	include'pie.php';
?>

</body>
</html>