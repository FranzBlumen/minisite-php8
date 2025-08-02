<div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;"><? echo clientes_titImportar ?></span></td>
  </tr>
  <tr>
    <td height="240" align="center" valign="top">
	  <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr class="trNormal2">
		    <td height="40" class="subtitulo" style="padding-left:8"><? echo clientes_titImportar ?></td>
	      </tr>
		  <tr class="trNormal2">
          <td>&nbsp;</td>
        </tr>
        <tr class="trNormal2">
          <td height="240" align="center" valign="top"><form name="form2" id="form2" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
            <table width="95%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="50%" valign="top">
              <?php
			  
			  if(!empty($_GET['accion']) && $_GET['accion'] == "columnas"){
			  
			  
			  
			  
			  
			  
			  $fileImportado = "../contenido/clientes/" . $_GET['file'];

			  if(is_file($fileImportado)){
				
				$fe = fopen($fileImportado, "r");
				$filesize = filesize($fileImportado);
				$separador = ";";
				$sepvalue = 0;
				if(!empty($_GET['separador'])){
					$separador = ",";
					$sepvalue = 1;
				}
				while($linea = fgetcsv($fe, $filesize, $separador)){
					
					$romper = false;
					while(list($clave,$valor) = each($linea)){
						if($valor != ""){
							$romper = true;
						}
					}
					
					if($romper){
						break;
					}
				}
				//print_r($linea);
				
				
			  ?>
			  <table width="98%"  border="0" cellspacing="1" cellpadding="0">
				<tr>
				  <td colspan="2" class="parrafo"><?php echo clientes_msg_asignarcolumnas; ?>: </td>
				  </tr>
				<tr>
				  <td width="26%">&nbsp;</td>
				  <td width="74%">&nbsp;</td>
				  </tr>
				<tr>
					<td align="right" class="status"><?php echo tex_email ?>: </td>
					<td><select name="email" class="box">
                     <option value="_" selected="selected"><? echo clientes_ignorar ?></option>
					 <?php
					 
					 reset($linea);
					 while(list($id, $valor) = each($linea)){
					 
					 if(strlen($valor) > 30){
					 	$valor = substr($valor, 0, 29) . "...";
					 }
					 
					 ?>
                    <option value="<? echo $id ?>"><? echo clientes_columna . " " . $id . ": \"" . $valor . "\"" ?></option>
                     <?
					 }
					 ?>
                 </select></td>
				</tr>
				<?php
				
				if(isset($clientes[$tipoUser])){
				
				if(!empty($clientes[$tipoUser]['password'])){
				
				
				?><tr>
					<td align="right" class="status"><?php echo tex_usuario ?>: </td>
					<td><select name="user" class="box">
                     <option value="_" selected="selected"><? echo clientes_ignorar ?></option>
					 <?php
					 
					 reset($linea);
					 while(list($id, $valor) = each($linea)){
					 
					 if(strlen($valor) > 30){
					 	$valor = substr($valor, 0, 29) . "...";
					 }
					 
					 ?>
                    <option value="<? echo $id ?>"><? echo clientes_columna . " " . $id . ": \"" . $valor . "\"" ?></option>
                     <?
					 }
					 ?>
                 </select></td>
				</tr>
				<tr>
					<td align="right" class="status"><?php echo tex_contrasenia ?>: </td>
					<td><select name="pass" class="box">
                     <option value="_" selected="selected"><? echo clientes_ignorar ?></option>
					 <?php
					 
					 reset($linea);
					 while(list($id, $valor) = each($linea)){
					 
					 if(strlen($valor) > 30){
					 	$valor = substr($valor, 0, 29) . "...";
					 }
					 
					 ?>
                    <option value="<? echo $id ?>"><? echo clientes_columna . " " . $id . ": \"" . $valor . "\"" ?></option>
                     <?
					 }
					 ?>
                 </select></td>
				</tr><?php
				
				
				}
				
				
				
				
				?><tr>
				  <td align="right" class="status"></td>
				  <td style="height:5"></td>
				  </tr>
				<?php
				
				for($i = 0; $i < count($clientes[$tipoUser]['fichas'][0]['campos']); $i++){
				//// dejando fuera algunos campos
				if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] != "image" && $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] != "file" && $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] != "checkBox" && $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] != "radioButton" && $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] != "menuSelect"){
				
				?>
				<tr>
				  <td align="right" class="status"><?php  if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'])){echo $clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'] . ":";} ?></td>
				  <td><select name="campo_0_<? echo $i ?>" class="box">
                     <option value="_" selected="selected"><? echo clientes_ignorar ?></option>
					 <?php
					 
					 reset($linea);
					 while(list($id, $valor) = each($linea)){
					 
					 if(strlen($valor) > 30){
					 	$valor = substr($valor, 0, 29) . "...";
					 }
					 
					 ?>
                    <option value="<? echo $id ?>"><? echo clientes_columna . " " . $id . ": \"" . $valor . "\"" ?></option>
                     <?
					 }
					 ?>
                 </select></td>
				</tr>
				<?php
				}
				}
				}
				?>
				<tr>
				  <td align="right" class="status"></td>
				  <td style="height:5"></td>
				  </tr>
				<tr>
				  <td><input name="archivoImportado" type="hidden" value="<? echo $_GET['file'] ?>">&nbsp;</td>
				  <td><input name="separador" type="hidden" value="<? echo $sepvalue ?>">
				  <input type="submit" name="importarBdiscriminado" id="importarBdiscriminado" value="<? echo menuImportar ?>" class="bot" /> 
				  <input type="button" name="cancelar" id="cancelar" value="<? echo tex_cancelar ?>" class="bot" onClick="javascript: window.location='<? echo $_SERVER['PHP_SELF'] . "?solapa=importar" ?>'"></td>
				  </tr>
				<tr>
				  <td>&nbsp;</td>
				  <td>&nbsp;</td>
				  </tr>
              </table>
			  <?php
			  }
			  
			  
			  
			  
			  
			  }else{
			  
			  
			  
			  
			  
			  
			  ?>
			  <table width="98%"  border="0" cellspacing="1" cellpadding="0">
				<tr>
				  <td colspan="2" class="parrafo"><?php echo clientes_msg_subirarchivo; ?>: </td>
				  </tr>
				<tr>
				  <td width="26%">&nbsp;</td>
				  <td width="74%">&nbsp;</td>
				  </tr>
				<tr>
					<td align="right" class="status"><?php echo clientes_archivo ?>: </td>
					<td><input name="archivoImportado" type="file" class="box" id="<? echo $tagID; ?>" size="40" /></td>
				</tr>
				<tr>
				  <td align="right" class="status"><?php echo clientes_separador ?>: </td>
				  <td>
				    <table width="100%" border="0" cellspacing="4" cellpadding="0">
                      <tr>
                        <td width="20%" nowrap class="status">
                          <label for="sep1">
                          <input name="separador" type="radio" id="sep1" value="0" checked>
                            <?php echo clientes_separador_puntocoma ?> </label>                        </td>
                        <td width="20%" nowrap class="status">
                          <label for="sep2">
                          <input name="separador" type="radio" id="sep2" value="1">
                            <?php echo clientes_separador_coma ?></label>                        </td>
                        </tr>
                    </table>				  </td>
				</tr>
				<tr>
				  <td align="right" class="status"></td>
				  <td style="height:5"></td>
				  </tr>
				<tr>
				  <td align="right" class="status">&nbsp;</td>
				  <td><input type="submit" name="importarB" id="importarB" value="<? echo menuImportar ?>" class="bot"></td>
				  </tr>
              </table>
			  <?php
			  
			  }
			  
			  ?></td>
              </tr>
          </table></form></td>
        </tr>
        <tr class="trNormal2">
          <td>&nbsp;</td>
        </tr>
      </table>
	</td>
  </tr>
  <tr>
    <td class="trNormal2">&nbsp;</td>
  </tr>
<tr>
    <td height="1" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
</tr>
  <tr>
    <td height="22" background="../control_images/pie.jpg" style="background-repeat:repeat-x">&nbsp;</td>
  </tr>          
</table></div>