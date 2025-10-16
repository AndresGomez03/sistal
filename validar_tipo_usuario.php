<?
	session_start();

    if($_SESSION)
    {
	 if($_SESSION["k_rol"]==1)
	     { header("Location: regPClient.php"); }
	  else
	     { 
		 if($_SESSION["k_rol"]==2)
		   { header("Location: aEmp.php"); } 
//		   { header("Location: mant.php"); } 
		   else
		      {
		        if($_SESSION["k_rol"]==3)
		        { header("Location: TallasFun.php"); }
//		        { header("Location: mant.php"); }
		        
			      else
				  {
			        if($_SESSION["k_rol"]==4)
			        { header("Location: pdC1.php"); }
//			        { header("Location: mant.php"); }
							        
				      else
					  {
			        	if($_SESSION["k_rol"]==5)
				        { header("Location: usu5.php"); }
//				        { header("Location: mant.php"); }						
		        
					      else
						  {

					        if($_SESSION["k_rol"]==6)
					        { header("Location: usu6.php"); }
//					        { header("Location: mant.php"); }		        
						      else
							  {
					   
							    if($_SESSION["k_rol"]==8)
//						     		
							{ header("Location: frmR8.php"); }						        
							      else
								  {
								  
								 if($_SESSION["k_rol"]==7)
//						     		
							{ header("Location: usu7.php"); }						        
							      else
								  {
								  
								  if($_SESSION["k_rol"]==9)
//						     		
							{ header("Location: pdFaINDUnif.php"); }						        
							      else
								  {
								  if($_SESSION["k_rol"]==10)
//						     		
							{ header("Location: usu7a.php"); }						        
							      else
								  {
								  if($_SESSION["k_rol"]==11)
//						     		
							{ header("Location: usu7b.php"); }						        
							      else
								  {
								 
								  if($_SESSION["k_rol"]==12)
//						     		
							{ header("Location: frm.php"); }						        
							      else
								  {
								  
							if($_SESSION["k_rol"]==15)
					        { header("Location: usu15.php"); }
//					  	        
						      else
							  {
					   
							    if($_SESSION["k_rol"]==16)
//						     		
							{ header("Location: usu16.php"); }						        
							      else
								  {
								  
								 if($_SESSION["k_rol"]==17)
//						     		
							{ header("Location: usu17.php"); }						        
							      else
								  {


				    session_destroy();
                    header("Location: intranet.php");
													    }
													}
												}	
					
					
												}
					
											}
					
										}

									}
					 			}
							}				  
						}
			   		}			  			  
			    }
		   }
	    }
	}
}	
	
    else
    {
      session_destroy();
      header("Location: intranet.php");
    }
?>
