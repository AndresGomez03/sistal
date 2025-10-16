// JavaScript Document

isIE=document.all?true:false;
var isNS4=document.layers?true:false;
var isNS6=navigator.userAgent.indexOf("Gecko")!=-1?true:false;
	function coloreaf(_v,num){
		var res;
		res=num%2;
			if(eval("document.nombreform.op"+_v+".checked")==1){
				eval("document.nombreform.op"+_v+".checked=0");
					}
			else{
				eval("document.nombreform.op"+_v+".checked=1");
					}
			if(res==0){
			var bC=new Array('#0099FF','white');//(primera color ya clikeada,nose)
			var C=new Array('white','black');
					 }
			else{
			var bC=new Array('#0099FF','#DFEBFF');//(primera ya clikeada,nose)
			var C=new Array('white','black');
					}
			var X=eval("document.nombreform.op"+_v+".checked?0:1");
		if(isIE) {
			eval("t"+_v+".style.backgroundColor=bC[X]");
			eval("t"+_v+".style.color=C[X]");
					} if(isNS6) {
			document.getElementById("t"+_v).style.backgroundColor=bC[X]; document.getElementById("t"+_v).style.color=C[X];
					 }
			 }

isIE=document.all?true:false;
var isNS4=document.layers?true:false;
var isNS6=navigator.userAgent.indexOf("Gecko")!=-1?true:false;
	function colorea(_v,num){
		var res;
		res=num%2;
			if(eval("document.nombreform.op"+_v+".checked")==1){
				eval("document.nombreform.op"+_v+".checked=0");
					}
			else{
				eval("document.nombreform.op"+_v+".checked=1");
					 }
			if(res==0){
				var bC=new Array('#0099FF','white');
				var C=new Array('white','black');
					}
				else {
				var bC=new Array('#0099FF','#DFEBFF');
				var C=new Array('white','black');
					}
				var X=eval("document.nombreform.op"+_v+".checked?0:1");
			if(isIE){
				eval("t"+_v+".style.backgroundColor=bC[X]");
				eval("t"+_v+".style.color=C[X]");
				}
			if(isNS6){
			document.getElementById("t"+_v).style.backgroundColor=bC[X];
			document.getElementById("t"+_v).style.color=C[X];
				}
		 }


isIE=document.all?true:false;
var isNS4=document.layers?true:false;
var isNS6=navigator.userAgent.indexOf("Gecko")!=-1?true:false;
	function coloreamosin(_v,num){
		var res;
		res=num%2;
		if(eval("document.nombreform.op"+_v+".checked")==0){
			//aqui intercalamos los colores %2 del mouse over ;)
			if(res==0){
				document.getElementById("t"+_v).style.backgroundColor="#4F80FF";
				document.getElementById("t"+_v).style.color="#003366";
					}
			else{
				document.getElementById("t"+_v).style.backgroundColor="#4F80FF";
				document.getElementById("t"+_v).style.color="#003366";
					}
				}
			}



isIE=document.all?true:false;
var isNS4=document.layers?true:false;
var isNS6=navigator.userAgent.indexOf("Gecko")!=-1?true:false;
	function coloreamosout(_v,num){
		var res;
		res=num%2;
			if(eval("document.nombreform.op"+_v+".checked")==0){
			if(res==0){
				document.getElementById("t"+_v).style.backgroundColor="#ffffff";
				document.getElementById("t"+_v).style.color="#003366";
					}
			else{
				document.getElementById("t"+_v).style.backgroundColor="#DFEBFF";
				document.getElementById("t"+_v).style.color="#003366";
					}
				}
			}
function checkUncheckAll(theElement) {
     var theForm = theElement.form, z = 0;
	 for(z=0; z<theForm.length;z++){
	     if(theForm[z].type == 'checkbox' && theForm[z].name != 'checkall'){
	 		 theForm[z].checked = theElement.checked;
	  			}
		     }
    }
