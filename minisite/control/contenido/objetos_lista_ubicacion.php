<?php

$id_prod = (int) $_GET['id_prod'];
$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = ".$id_prod." AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = $id_traduccion");

if($rs->RecordCount() > 0){

$tipoObj = $rs->fields['id_tipo'];
$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);


?><script language="javascript">
	<!--
	function enviarContRel(){
							
		if(document.getElementById('ubicarB')){
			document.getElementById('ubicarB').style.display = 'none';
			document.getElementById('ubicar').value=true;
		}
			
		if(document.getElementById('enviadoDatos')){document.getElementById('enviadoDatos').style.display = 'inline';}
			
		document.getElementById('form1').submit();
			
		return true;
	
	}
	-->
	</script><form name="form1" id="form1" method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>" style="margin:0">
	<div style="border:#3A70B8 solid 1px;" class="trNormal2"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
      <tr>
        <td class="titulo_cat" style="padding-left:10px;"><?php echo $arrDatos[0] ?></td>
        </tr>
		<?php
		if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
		?>
		<tr>
        <td class="subtitulo" style="padding-left:10px;"><?php echo fra_ubicar_en ?></td>
        </tr>
      <tr>
        <td align="center">
          <table width="95%"  border="0" cellspacing="2" cellpadding="0">
          <tr>
            <td width="5%" align="right"><img src="../control_images/spacer.gif" width="10" height="3"></td>
            <td width="95%"><img src="../control_images/spacer.gif" width="10" height="3"></td>
          </tr>
		  <?php 
		  $relModulos = $modulos;
		  reset($relModulos);
		  while (list ($clave, $val) = each ($relModulos["CONTENIDO"]['grupo'])) {
			if(!empty($relModulos["CONTENIDO"]['grupo'][$clave]['objetos'][$tipoObj])){
		  ?>
		  <tr>
            <td align="right" class="status">&nbsp;</td>
            <td class="status"><?php 
			
			$idioma						=	$_SESSION['sess_idioma'];
			$param["div"]				=	"-";
			$param["nombreCombo"]		=	"ubicacion_" . $clave;
			$param["nombreModulo"]		=	$relModulos["CONTENIDO"]['grupo'][$clave]['nombre'];
			$param['objeto']			=	1;
			$param['ubicacion']			=	1;
			$param['tipoObj']			=	$tipoObj;
			$activa = "";
			$disabled = "";
			
			categorias_menu_combo($clave, $idioma, $param, $activa, $disabled);
			
			
			?>
            </td>
          </tr>
		  <?php	}
		  }
		  ?>
          <tr>
            <td colspan="2" align="right" class="status"><img src="../control_images/spacer.gif" width="100" height="7"></td>
          </tr>
          <tr>
            <td align="right" class="error">&nbsp;</td>
            <td><input name="id_prod" type="hidden" id="id_prod" value="<?php echo $id_prod; ?>">
			  <input name="tipoObj" type="hidden" id="tipoObj" value="<?php echo $tipoObj; ?>">
			  <input name="ubicar" id="ubicar" type="hidden" value="false">
			  <input type="button" name="ubicarB" id="ubicarB" value="<?php echo tex_guardar ?>" class="bot" onClick="return enviarContRel();">
			  <input type="button" id="enviadoDatos" name="enviadoDatos" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none"></td>
          </tr>
          <tr>
            <td align="right" class="status">&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
        </table></td>
      </tr>
	  <?php
		}
		?>
      <tr>
        <td style="padding:10px;"><?php 	
		
		echo "<input name=\"dummy_envio\" type=\"text\" id=\"dummy_envio\" style=\"visibility:hidden\" value=\"false\" size=\"2\">";
			
		
		
		$var_listado = "itemUbicacion";
		$var_listado_accion = "itemUbicacion";
		
		$urlArgumentos = "urlModulo=../control/contenido/objetos_lista_accion.php&tipoList=".$var_listado_accion."&id_grupo=".$id_grupo."&id_traduccion=".$id_traduccion."&tipoObj=".$tipoObj."&id_cat=".$id_cat."&id_producto=".$id_prod;
		listadoAJAX($var_listado, $urlArgumentos);

		
		
		?></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
<tr>
    <td height="1" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
</tr>
  <tr>
    <td height="22" background="../control_images/pie.jpg" style="background-repeat:repeat-x">&nbsp;</td>
  </tr>          
</table></div></form>
<?php
}
$rs->Close();

?>