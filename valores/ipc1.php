<script src="http://www.bci.cl/common/include/valores.js"></script>                        
<script>
  onload=function(){
  
  function format_numero(numero)
{
	var nroFormateado = '';
	var band = 0;
	for (i=0;i<=numero.length;i++){
		if(numero.charAt(i)=="-"){
			band++;
		}
		if ( numero.charAt(i)=="." || numero.charAt(i)==",")
			nroFormateado = nroFormateado + ".";		
		else
			nroFormateado = nroFormateado +  numero.charAt(i);
	}
        if(band>0){
		 nroFormateado = "-" + nroFormateado;
	}
	return nroFormateado;
}



	// if(typeof(arrValores) != "undefined")
  //   if(typeof(arrValores[55])=="object")
//	 if(typeof(arrValores[4])=="object")
  //   if(typeof(arrValores[5])=="object")
      if(typeof(arrValores[23])=="object")
 
    // document.getElementById('dolar').value = format_numero(arrValores[55].valor2);
  //   document.getElementById('uf').value = format_numero(arrValores[4].valor2);
//	 document.getElementById('utm').value = format_numero(arrValores[5].valor2); 
 	 document.getElementById('ipc').value = format_numero(arrValores[23].valor2); 
         }	     
</script>
    
IPC <input type='text' id='ipc' />

	
		   