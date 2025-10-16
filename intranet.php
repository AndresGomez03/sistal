<?php
include 'cabecera2.php';
?>

<html>
<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Uniformes Banco de Chile</title>

<style type="text/css">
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
            
            
            .btnRecupera
            {
            background: url(/img/recuperar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 31px;
	    width: 90px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
			
			#contenedor {
  width: 100%;

}
            
.Estilo1 {font-size: 16px}
.Estilo6 {font-family: "Candara"}

.Estilo7 {color: #00568F}
.Estilo8 {font-size: 15px}
</style>
</head>

<body align="center">
<div align="center">

  
  <p class="Estilo8">&nbsp;</p>

  <table width="1230" align="center" >
    <tr>
      <td width="637" align="center"><img src="img/chaquetasola.png" align="center"></td>
      <td width="593">
        
        <div align="justify">
          <table align="center" border="0">
            <tr>	
              
              <form name="iniciar_sesiom" method="post" action="validar_usuario.php">
                
                
                <tr><td height="46"><span class="Estilo1 Estilo6 Estilo7" >Usuario (Ej: 09458985-K)</span></td>
		              <td align="right"><font color="#00568F"><input type="text" name="usuario" size="40" maxlength="40" /></font></td>
                  </tr>
                  <tr><td height="46"><span class="Estilo7 Estilo1 Estilo6">Contrase&ntilde;a (Ej: 09458985-K)</span></td>
	                  <td align="right"><font color="#00568F"><input type="password" name="password" size="40" maxlength="40" /></font></td>                        
	                </tr>
                    <tr><td height="51" colspan="2"><div align="right"><input name="submit" type="submit" value="ingresar" class="btnIngresa" ></div></td>
	                  </tr>
              </form>
		             
		     <form action="recuperar_password.php" method="post" name="form_recuperar_pass" id="form_recuperar_pass">
		       <tr><td height="46" colspan="3"><h4 align="left">&nbsp;</h4>
		               <h4 align="left" class="Estilo6 Estilo7">Recuperar contrase&ntilde;a. </h4></td>
	              </tr>							
		         <tr><td height="46"><span class="Estilo7 Estilo1 Estilo6">Email registrado: </span></td>
	   	              <td align="right"><font color="#00568F"><input name="email" type="text" id="email" size="40"></font></td>
	               </tr>
		           <tr><td height="51" colspan="2"><div align="right"><input name="recuperar_pass" type="submit" id="recuperar_pass" class="btnRecupera" value="a"></div></td>
		             </tr>
              </form>
            </tr>
          </table>
      </div></td>
    </tr>
  </table>
  
 
</div>
</body>
<div align="center">
<?
include'pie.php';
?>
</div>
</html>