<?php

ob_start ();

?><table width="550" border="0" cellspacing="0" cellpadding="0">
  <tr> 
    <td width="100%" align="center" valign="top"><?php include("../includes_FE/FE_mail_header.php"); ?></td>
  </tr>
  <tr> 
    <td align="center" valign="top"><table width="95%" border="0" cellpadding="0" cellspacing="0">
				  <tr>
				  	<td>&nbsp;</td>
				  </tr>
				  <tr>
				    <td><blockquote><font size="2" face="Arial, Helvetica, sans-serif"><?php 
						  
						  echo $rs->fields['asunto'];
				        
						
						if(!empty($formularios[$id_form]['email']['mensaje'])){
						  
						  ?><br /><br /><?php
						  
						  echo stripslashes ($rs->fields['mensaje']);
						  
						}
						  ?><br /><br />
				          <strong>----------------------------------------------</strong><br /><?php
			          
					  for($j = 0; $j < count($formularios[$id_form]['campos']); $j++){
						  if($formularios[$id_form]['campos'][$j]['tipo'] == "separador"){
						  	
							?><strong>----------------------------------------------</strong><br /><?php
							
						  }else if($formularios[$id_form]['campos'][$j]['tipo'] == "editorLongText" || $formularios[$id_form]['campos'][$j]['tipo'] == "longText"){
						  	
							?><strong><?php echo $formularios[$id_form]['campos'][$j]['nombre'] ?>: </strong> <br /><?php echo nl2br(stripslashes ($_POST['campo_0_' . $j])) ?><br /><?php
							
						  }else if(($formularios[$id_form]['campos'][$j]['tipo'] == "menuSelect" || $formularios[$id_form]['campos'][$j]['tipo'] == "radioButton") && !empty($formularios[$id_form]['campos'][$j]['origen'])){
						  	
							?><strong><?php echo $formularios[$id_form]['campos'][$j]['nombre'] ?>: </strong><?php echo $formularios[$id_form]['campos'][$j]['origen'][$_POST['campo_0_' . $j]] ?><br /><?php
							
						  }else if($formularios[$id_form]['campos'][$j]['tipo'] == "checkBox"  && !empty($formularios[$id_form]['campos'][$j]['origen'])){
							  	$arrItems = isset($_POST['campo_0_' . $j])?$_POST['campo_0_' . $j]:'';
								$campoCheck = NULL;
								if(is_array($arrItems) AND count($arrItems) > 0){
									
									?><strong><?php echo $formularios[$id_form]['campos'][$j]['nombre'] ?>: </strong><br /> <blockquote><?php
									
									for ($i = 0; $i < count($arrItems); $i++){
										
										echo $formularios[$id_form]['campos'][$j]['origen'][$arrItems[$i]] . "<br />";
									}
									
									?></blockquote><?php
								}
							
						  }else if($formularios[$id_form]['campos'][$j]['tipo'] == "image"  || $formularios[$id_form]['campos'][$j]['tipo'] == "file"){
						  	
							if(!empty($_POST['campo_0_' . $j])){
								?><strong><?php echo $formularios[$id_form]['campos'][$j]['nombre'] ?>: </strong><a href="http://<?php echo $_SERVER['HTTP_HOST'] ?>/contenido/formularios/<?php echo $_POST['campo_0_' . $j] ?>"><?php echo $_POST['campo_0_' . $j] ?></a><br /><?php
							}
							
						  }else{
						  	
							/////// averiguar si es el campo e-mail //////////
							if(!empty($formularios[$id_form]['campos'][$j]['esEmail']) && empty($indiceCampoEmail)){
								$indiceCampoEmail = $j;
							} 
							///////////////////////////////////////////////
							?><strong><?php echo $formularios[$id_form]['campos'][$j]['nombre'] ?>: </strong><?php echo $_POST['campo_0_' . $j] ?><br /><?php
							
						  }
						  
					  }

 						?></font>
						</blockquote>
				    </td>
		</tr>
					<tr>
				  		<td>&nbsp;</td>
				    </tr>
				</table></td>
  </tr>
  <tr>
    <td align="center" valign="top"><?php include("../includes_FE/FE_mail_pie.php"); ?></td>
  </tr>
</table><?php

$buffer = ob_get_contents();
ob_end_clean ();


//echo $buffer;

?>