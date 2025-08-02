<div id="msgBuscador0" style="position:relative;width:100%">
<div id="msgBuscador1" style="position:absolute;width:100%;left:0%">
<div id="msgExportar_<?php echo $param['identificadorListado']; ?>" class="msgOcultoBuscador">
<table width="250"  border="0" cellspacing="0" cellpadding="0">
  <tr valign="top">
    <td align="right"><a href="Javascript: ocultarBuscador('msgExportar_<?php echo $param['identificadorListado']; ?>');"><img src="../control_images/icon_cerrar.gif" width="20" height="20" border="0"></a></td>
    </tr>
  <tr valign="top">
    <td align="center">
      <table width="95%"  border="0" cellspacing="0" cellpadding="0">
        <?php
		
		$archivoExportado = $param['titulo'] . "_" . $param['identificadorListado'] . ".csv";
		$archivoExportado = ereg_replace(" ", "_", $archivoExportado);
		$archivoExportado = ereg_replace("[^0-9,a-z,A-Z,\.,\_]*", "",$archivoExportado);
		$archivoExportado = strtolower($archivoExportado);
		/*
		$archivoExportado = strtolower($archivoExportado);
		$archivoExportado = ereg_replace(" ", "_", $archivoExportado);
		$archivoExportado = ereg_replace("#", "_", $archivoExportado);
		$archivoExportado = ereg_replace("&", "_", $archivoExportado);
		$archivoExportado = ereg_replace("/", "-", $archivoExportado);
		$archivoExportado = ereg_replace("%20", " ", $archivoExportado);
		*/
		if(is_file("../contenido/csv/".$archivoExportado) || (is_file("../contenido/csv/".$archivoExportado) && !empty($_GET['exportCSV']) && $_GET['exportCSV'] == $param['identificadorListado'])){
		
		?>
		<tr>
          <td height="20" class="etiquetas">
            <?php

			echo tex_archivo_exportado;
			
			?>          </td>
        </tr>
		<tr>
          <td><a href="../contenido/csv/<?php echo $archivoExportado ?>" class="link"><img src="../control_images/iconos/icono16_xls.gif" alt="CSV" width="16" height="16" hspace="5" border="0" align="absmiddle" /><?php echo $archivoExportado; ?></a></td>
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

		echo tex_exportar_csv;
		
			?>          </td>
        </tr>
		<tr>
		  <td height="20" class="parrafo"><?php echo cfig_separador ?>: </td>
		  </tr>
		<tr>
		  <td class="status" style="padding:2px 0px 5px 0px">
		  <label for="sep1"><input name="separador" type="radio" id="sep1" value="0" checked="checked"> <?php echo cfig_separador_puntocoma ?></label> <br />
		  <label for="sep2"><input name="separador" type="radio" id="sep2" value="1"> <?php echo cfig_separador_coma ?></label></td>
		  </tr>
        <tr>
          <td><?php
		  
		  $subijoBuscador = "";
		  if(isset($_GET['buscador']) && $_GET['buscador'] == $param['identificadorListado'] && isset($_GET['buscar']) && $_GET['buscar'] != ""){
			$subijoBuscador = "&buscar=" . urlencode($_GET['buscar']) . "&buscador=" . $param['identificadorListado'];
		  }
		  ?>
		  <input type="button" name="exportar_lista" value="<?php echo tex_exportar_lista ?>" class="bot" onClick="javascript: if(document.getElementById('sep2').checked){ action_<?php echo $var_listado ?>('exportCSV=<?php echo $param['identificadorListado']; ?>&tipoCSV=lista<?php echo $subijoBuscador; ?>&comma=1'); }else{ action_<?php echo $var_listado ?>('exportCSV=<?php echo $param['identificadorListado']; ?>&tipoCSV=lista<?php echo $subijoBuscador; ?>'); }">
		  <input type="button" name="exportar_lista" value="<?php echo tex_exportar_vista ?>" class="bot" onClick="javascript: if(document.getElementById('sep2').checked){ action_<?php echo $var_listado ?>('exportCSV=<?php echo $param['identificadorListado']; ?>&tipoCSV=vista<?php echo $subijoBuscador; ?>&comma=1'); }else{ action_<?php echo $var_listado ?>('exportCSV=<?php echo $param['identificadorListado']; ?>&tipoCSV=vista<?php echo $subijoBuscador; ?>'); }">		  </td>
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