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
				    <td><blockquote><font size="2" face="Arial, Helvetica, sans-serif">
					Gracias por planear tu evento con LeonelFernandez. Debajo encontrar&aacute;s los detalles del mismo.<br />
					<br />Desde <a href="http://<?php echo $_SERVER['HTTP_HOST'].$baseURL; ?>system/panel.php"><strong>tu panel</strong></a> en el sitio, podr&aacute;s editar y modificar cualquiera de los datos.<br />
					Para verlo dir&iacute;gete a:<br />
					<a href="http://<?php echo $_SERVER['HTTP_HOST'].$baseURL; ?>system/eventos_detalle.php?id_prod=<?php echo $id_producto; ?>"><strong>http://<?php echo $_SERVER['HTTP_HOST'].$baseURL; ?>system/eventos_detalle.php?id_prod=<?php echo $id_producto; ?></strong></a><br />
<br />
				          <strong>----------------------------------------------</strong><br /><?php
			          
					  for($j = 0; $j < count($objetos[4]['fichas'][0]['campos']); $j++){
						  
						  if($objetos[4]['fichas'][0]['campos'][$j]['tipo'] == "editorLongText" || $objetos[4]['fichas'][0]['campos'][$j]['tipo'] == "longText"){
						  	
							?><strong><?php echo $objetos[4]['fichas'][0]['campos'][$j]['nombre'] ?>: </strong> <br /><?php echo nl2br(stripslashes ($_POST['campo_0_' . $j])) ?><br /><?php
							
						  }else if(($objetos[4]['fichas'][0]['campos'][$j]['tipo'] == "menuSelect" || $objetos[4]['fichas'][0]['campos'][$j]['tipo'] == "radioButton") && !empty($objetos[4]['fichas'][0]['campos'][$j]['origen'])){
						  	
							?><strong><?php echo $objetos[4]['fichas'][0]['campos'][$j]['nombre'] ?>: </strong><?php echo $objetos[4]['fichas'][0]['campos'][$j]['origen'][$_POST['campo_0_' . $j]] ?><br /><?php
							
						  }else if($objetos[4]['fichas'][0]['campos'][$j]['tipo'] == "checkBox"  && !empty($objetos[4]['fichas'][0]['campos'][$j]['origen'])){
							  	$arrItems = isset($_POST['campo_0_' . $j])?$_POST['campo_0_' . $j]:'';
								$campoCheck = NULL;
								if(is_array($arrItems) AND count($arrItems) > 0){
									
									?><strong><?php echo $objetos[4]['fichas'][0]['campos'][$j]['nombre'] ?>: </strong><br /> <blockquote><?php
									
									for ($i = 0; $i < count($arrItems); $i++){
										
										echo $objetos[4]['fichas'][0]['campos'][$j]['origen'][$arrItems[$i]] . "<br />";
									}
									
									?></blockquote><?php
								}
							
						  }else if($objetos[4]['fichas'][0]['campos'][$j]['tipo'] == "image"  || $objetos[4]['fichas'][0]['campos'][$j]['tipo'] == "file"){
						  	
							if(!empty($_POST['campo_0_' . $j])){
								?><strong><?php echo $objetos[4]['fichas'][0]['campos'][$j]['nombre'] ?>: </strong><a href="http://<?php echo $_SERVER['HTTP_HOST'] ?>/contenido/formularios/<?php echo $_POST['campo_0_' . $j] ?>"><?php echo $_POST['campo_0_' . $j] ?></a><br /><?php
							}
							
						  }else{
						  	
							/////// averiguar si es el campo e-mail //////////
							if(!empty($objetos[4]['fichas'][0]['campos'][$j]['esEmail']) && empty($indiceCampoEmail)){
								$indiceCampoEmail = $j;
							} 
							///////////////////////////////////////////////
							?><strong><?php echo $objetos[4]['fichas'][0]['campos'][$j]['nombre'] ?>: </strong><?php echo $_POST['campo_0_' . $j] ?><br /><?php
							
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