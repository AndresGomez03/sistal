<?php	

	session_start(); 
	
	include 'cabecera2.php';
	include("conexion.php");  
	
?>	

<html>
<head>

<style type="text/css">
          
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            }
                                   
	    .Estilo1 {font-family: Candara}
</style>
</head>

<body  class="body">




<?php	

	if(!empty($_POST["cambiousu6"]))
	{
		//echo "USURUT=".$_POST["cambiousu6"]."<br>";
		
		$sql3 = "Update login set  rol='6' Where Rut= '".$_POST["cambiousu6"]."' " ;
		mysql_query($sql3);
		
	}
	
	if(!empty($_POST["cambiousu16"]))
	{
		//echo "USURUT=".$_POST["cambiousu6"]."<br>";
		
		$sql5 = "Update login set  rol='16' Where Rut= '".$_POST["cambiousu16"]."' " ;
		mysql_query($sql5);
		
	}
	
	//echo "usuario=".$_POST["usuario"]."<br />";
		 
	if(trim($_POST["usuario"]) != "" && trim($_POST["password"]) != "")
	{
		

	    $usuario = strtolower(htmlentities($_POST["usuario"], ENT_QUOTES));  
	    $password = $_POST["password"];
	    
	    
		
	    $result = mysql_query('SELECT * FROM login WHERE usuario=\''.$usuario.'\'');
	    if($row = mysql_fetch_array($result))
	    {
	    
	        if($row["password"] == $password){
	 
	            $_SESSION["k_usuario"] = $row['usuario'];
				$_SESSION["k_nombres"] = $row['nombres'];
				$_SESSION["k_apellidoP"] = $row['ApellidoP'];
				$_SESSION["k_apellidoM"] = $row['ApellidoM'];
				$_SESSION["k_rut"] = $row['Rut'];
				$_SESSION["k_password"] = $row['password'];
				$_SESSION["k_cargo"] = $row['Cargo'];
				$_SESSION["k_id"] = $row['ID'];								
				$_SESSION["k_email"] = $row['email'];												
				$_SESSION["k_rol"] = $row['rol'];
				$_SESSION["k_idnegocio"] = $row['IDNegocio'];
					          						  
	            	           ?>
							   
                <SCRIPT LANGUAGE="JavaScript">
              
	            location.href = "validar_tipo_usuario.php";
	            </SCRIPT>
		 
	<?php
	        }else{
	            echo '<h2 align="center"><font face="Candara"  color="#00568F">Contrase&ntildea incorrecta, intente nuevamente. <br>Si la olvidaste, debes ingresar a la opci&oacute;n  "Recuperar Contrase&ntildea"<br><br><br><A HREF="intranet.php">Volver<A></font></h2>';
	        }
	    }else{
	    
	    		$password= strtolower(htmlentities($_POST["password"], ENT_QUOTES));  
	  	    
			    $resultp = mysql_query('SELECT usuario FROM login WHERE password=\''.$password.'\'');
			    if($rowp = mysql_fetch_array($resultp))
			    {
			    
			    echo '<h2 align="center"><font face="Candara"  color="#00568F">Nombre de usuario incorrecto, intente nuevamente. <br>Si lo olvidaste, debes ingresar a la opci&oacute;n  "Recuperar Contrase&ntildea"<br><br><br><A HREF="intranet.php">Volver<A></font></h2>';
			    
			    
			    }else{
			        echo '<h2 align="center"><font face="Candara"  color="#00568F">Estimado (a) para registrarse en el portal de uniformes <br>debe hacer click en continuar. <br><A HREF="http://www.demo.sistal.cl/ingF.php"><br>Continuar<A><br><br><A HREF="ingF.php"><br><br><h5></h5><A></font></h2>';
			    //cambiar a http://www.uniformesbch.sistal.cl/ingF.php
			    }
			    
	    
	    
	   
	    
	    
	    }
	    	    
	    
	    mysql_free_result($result);
	}else{
	    echo '<h2 align="center"><font face="Candara"  color="#00568F">Debe especificar un usuario y password <br><br><A HREF="intranet.php">Volver<A></font></h2>';
	}
	mysql_close();
	
?>



</body>

</head>