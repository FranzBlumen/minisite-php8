<?php
require_once("../includes/session.php");
require_once("../includes/config.php");

$id_formulario = $_GET['id_dato'];
$rs = $conn->Execute("SELECT * FROM " . preDB . "formularios, " . preDB . "formularios_traduccion WHERE " . preDB . "formularios.id_formulario = " . preDB . "formularios_traduccion.id_formulario AND " . preDB . "formularios_traduccion.id_traduccion = " . $id_formulario);
$id_form = $rs->fields['id_formulario'];

if(!empty($rs->fields['asunto'])){
	
	$nombre = $rs->fields['asunto'];
	
}else{

$nombre = $formularios[$id_form]['nombre'];
while(list($ig, $form) = each($modulos['CONTENIDO']['grupo'])){
	if(!empty($form['formularios'][$id_form])){
		$nombre = $modulos['CONTENIDO']['grupo'][$ig]['nombre'];
	}
}

}

?>
<html>
<head>
<style type="text/css">
<!--
body {
	padding: 5px;
}
-->
</style><?php include("../includes/meta_tags.php"); ?>
<title><? echo tit_pagina ?> | Administraci&oacute;n</title>
</head>

<body>
<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="4" class="td_col_hoja">
  <tr>
    <td height="1" colspan="2" class="titulo_cat"><?php echo $nombre ?></td>
  </tr>
  <tr>
    <td width="38%" height="1">&nbsp;</td>
    <td width="62%">&nbsp;</td>
  </tr>
  <?php
  
  $arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
  for($b = 0; $b < count($formularios[$id_form]['campos']); $b++){
  
  ?>
  <tr>
    <td height="1" align="right" valign="top" class="status"><?php if(isset($formularios[$id_form]['campos'][$b]['nombre'])){echo $formularios[$id_form]['campos'][$b]['nombre'] . ": ";} ?></td>
    <td valign="top" class="parrafo"><?php
	
	$datoForm = "";
	if(isset($arrDatos)){
		if($formularios[$id_form]['campos'][$b]['tipo'] == "checkBox"){
			
			$valoresCheckBox = split(";", $arrDatos[$b]);
			while(list($id, $valor) = each($valoresCheckBox)){
				if($valor != ""){
					$datoForm .= $formularios[$id_form]['campos'][$b]['origen'][$valor] . "<br>";
				}
			}
			
		}else if($formularios[$id_form]['campos'][$b]['tipo'] == "radioButton" || $formularios[$id_form]['campos'][$b]['tipo'] == "menuSelect"){
			$datoForm = (!empty($formularios[$id_form]['campos'][$b]['origen'][$arrDatos[$b]])) ? $formularios[$id_form]['campos'][$b]['origen'][$arrDatos[$b]] : "";
		}else{
			$datoForm = (!empty($arrDatos[$b])) ? $arrDatos[$b] : "";
		}
	}
	
	echo $datoForm;
	
	
	?></td>
  </tr>
  <?php
  
  }
  $rs->Close();
  ?>
  <tr>
    <td height="1">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="1">&nbsp;</td>
    <td><input type="button" name="imprimir" id="imprimir" value="<? echo tex_imprimir ?>" class="bot" onClick="javascript:window.print();">&nbsp;
    <input type="button" name="cerrar" id="cerrar" value="<? echo tex_cerrar?>" class="bot" onClick="javascript:window.close();"></td>
  </tr>
  <tr>
    <td height="100%">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
        <td height="1" colspan="2" background="../control_images/pie.jpg" style="background-repeat:repeat-x"><? include("../includes/pie.php"); ?></td>
  </tr>
</table>
</body>
</html>
