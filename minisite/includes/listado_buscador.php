<div id="msgBuscador0" style="position:relative;width:100%">
<div id="msgBuscador1" style="position:absolute;width:100%;left:0%">
<div id="msgBuscador_<?php echo $param['identificadorListado']; ?>" class="msgOcultoBuscador">
<table width="250"  border="0" cellspacing="0" cellpadding="0">
  <tr valign="top">
    <td align="right"><a href="Javascript: ocultarBuscador('msgBuscador_<?php echo $param['identificadorListado']; ?>');"><img src="../control_images/icon_cerrar.gif" width="20" height="20" border="0"></a></td>
    </tr>
  <tr valign="top">
    <td align="center">
      <table width="95%"  border="0" cellspacing="0" cellpadding="0">
        <?php
		if(isset($_SESSION['sess_buscadorListado_'. $param['identificadorListado']])){
			
			$arr_buscadorListado = unserialize($_SESSION['sess_buscadorListado_'. $param['identificadorListado']]);
			$arr_count = count($arr_buscadorListado);
			
		?>
		<tr>
          <td height="20" class="etiquetas">
            <?php

		echo tex_busquedas_anteriores;
		
			?>
          </td>
        </tr>
		<tr>
          <td><select name="buscarAnteriores<?php echo $param['identificadorListado'] ?>" id="buscarAnteriores<?php echo $param['identificadorListado'] ?>" class="box" onChange="Javascript: action_<?php echo $var_listado ?>('buscar=' + escape(this.options[this.selectedIndex].text) + '&buscador=<?php echo $param['identificadorListado']; ?>');"><?php
				for($j=0;$j<$arr_count;$j++){
			?><option <?php if($j == ($arr_count-1)){echo "SELECTED";} ?>><?php echo $arr_buscadorListado[$j] ?></option><?php
				}
			?></select>
            <input type="button" name="buscara" value="<?php echo tex_buscar ?>" class="bot" onClick="enviarBusquedaAnterior<?php echo $param['identificadorListado'] ?>(this);">
          </td>
        </tr>
		<tr>
          <td>&nbsp;</td>
        </tr>
		<?php
		}
		?>
		<tr>
          <td class="subtitulo">
            <?php

		echo tex_nueva_busqueda;//$param['identificadorListado'];
		
			?>
          </td>
        </tr>
        <tr>
          <td>
            <input name="busca_<?php echo $param['identificadorListado']; ?>" type="text" class="box" id="busca_<?php echo $param['identificadorListado']; ?>" size="25">
            <input type="button" name="buscar" value="<?php echo tex_buscar ?>" class="bot" onClick="javascript: action_<?php echo $var_listado ?>('buscar=' + escape(document.getElementById('busca_<?php echo $param['identificadorListado']; ?>').value) + '&buscador=<?php echo $param['identificadorListado']; ?>');">
          </td>
        </tr>
      </table>
          </td>
    </tr>
  <tr valign="top">
    <td>&nbsp;</td>
  </tr>
</table>
</div>
</div>
</div>