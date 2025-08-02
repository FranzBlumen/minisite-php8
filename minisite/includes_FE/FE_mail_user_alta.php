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
				    <td><font size="2" face="Arial, Helvetica, sans-serif"><?php echo cfig_fra_registro_cliente ?>
						  <br /><br /><?php echo cfig_mensaje_alta ?>
						  <br /><br />
				          <strong>----------------------------------------------</strong><br />
						  <strong><?php echo tex_email ?>: </strong> <?php echo $_POST['email'] ?><br /><br />
						  
						  <strong><?php echo tex_usuario ?>: </strong> <?php echo $_POST['user'] ?><br />
						  <strong><?php echo tex_contrasenia ?>: </strong> <?php echo $_POST['pass'] ?><br /><br />
			          <?php
					  
					  for($j = 0; $j < count($clientes[$tipoUser]['fichas'][0]['campos']); $j++){
						  
						  if($clientes[$tipoUser]['fichas'][0]['campos'][$j]['tipo'] == "editorLongText" || $clientes[$tipoUser]['fichas'][0]['campos'][$j]['tipo'] == "longText"){
						  	
							?><strong><?php echo $clientes[$tipoUser]['fichas'][0]['campos'][$j]['nombre'] ?>: </strong> <br /><?php echo nl2br(stripslashes ($_POST['campo_0_' . $j])) ?><br /><?php
							
						  }else if(($clientes[$tipoUser]['fichas'][0]['campos'][$j]['tipo'] == "menuSelect" || $clientes[$tipoUser]['fichas'][0]['campos'][$j]['tipo'] == "radioButton") && !empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['origen'])){
						  	
							?><strong><?php echo $clientes[$tipoUser]['fichas'][0]['campos'][$j]['nombre'] ?>: </strong> <?php echo $clientes[$tipoUser]['fichas'][0]['campos'][$j]['origen'][$_POST['campo_0_' . $j]] ?><br /><?php
							
						  }else if($clientes[$tipoUser]['fichas'][0]['campos'][$j]['tipo'] == "checkBox"  && !empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['origen'])){
							  	$arrItems = isset($_POST['campo_0_' . $j])?$_POST['campo_0_' . $j]:'';
								$campoCheck = NULL;
								if(is_array($arrItems) AND count($arrItems) > 0){
									
									?><strong><?php echo $clientes[$tipoUser]['fichas'][0]['campos'][$j]['nombre'] ?>: </strong><br /> <blockquote><?php
									
									for ($i = 0; $i < count($arrItems); $i++){
										
										echo $clientes[$tipoUser]['fichas'][0]['campos'][$j]['origen'][$arrItems[$i]] . "<br />";
										
									}
									
									?></blockquote><?php
									
								}
							
						  }else{
						  	
							///////////////////////////////////////////////
							if(isset($_POST['campo_0_' . $j])){
								
								?><strong><?php echo $clientes[$tipoUser]['fichas'][0]['campos'][$j]['nombre'] ?>: </strong> <?php echo $_POST['campo_0_' . $j] ?><br /><?php
								
							}else{
								
								?><strong><?php echo $clientes[$tipoUser]['fichas'][0]['campos'][$j]['nombre'] ?>: </strong> <br /><?php
								
							}
							
						  }
						  
					  }
					  ?></font></td>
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