<?php
include("../includes/categorias_menu_combo.php");
if(!empty($_GET['ba'])){
	unset($_SESSION['sess_BA']);
	
	$url = stripURL("ba");
	if(strstr ($url, '?')){
		$nexo = "&" . $url;
	}else{
		$nexo = $url;
	}
	
	header("location:" . $_SERVER['PHP_SELF'] . $nexo);
}
//////////////////////////////////////////////////////////////////////

	
function FE_buscador($nivel = "normal"){
	
	global $objetos, $conn;
	
	
if($nivel == "normal"){

?><form name="form1" method="post" action="../includes_FE/FE_CTDO_buscador_config.php" style="margin:25px"><table width="168" border="0" align="center" cellpadding="0" cellspacing="0">
    <tr>
      <td align="center" style="background-image:url(../images/menu_ppal.png); background-repeat:no-repeat;"><input name="buscar" type="text" onfocus="clearText(this)" class="box_mini" id="buscar" style="width:90%" value="<? echo !empty($_SESSION['sess_BA']['buscar']) ? $_SESSION['sess_BA']['buscar'] : "Buscar..."; ?>" maxlength="40" /></td>
      <td width="1"><input type="image" name="boton_buscar" id="boton_buscar" src="../images/buscador1_02.png" />
      <input name="buscador" type="hidden" id="buscador" value="0" />
      <input name="bbuscador" type="hidden" id="bbuscador" value="true"/></td>
    </tr>
  </table>
</form><?php

}else if($nivel == "videos" || $nivel == "imagenes"){

?>
<div style="width:100%; height:27px; background:url(../images/fdo_buscador.jpg) repeat-x ">
<form name="form1" method="post" action="../includes_FE/FE_CTDO_buscador_config.php" style="margin:0px">
  <table width="100%" height="27" border="0" cellpadding="0" cellspacing="0">
    <tbody>
      <tr>
        <td width="360" height="0" valign="middle" ><table width="351" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="149" align="right" valign="middle" class="class_tit_bus"><div align="center">Buscar en <?php echo $nivel ?></div></td>
            <td width="10" align="right" valign="middle"><img src="../images/campo_busc_iz.gif" width="7" height="20" /></td>
            <td width="182" valign="middle">
          <input name="buscar" type="text" onfocus="clearText(this)" class="box_video" id="buscar" style="width:100%" value="<? echo !empty($_SESSION['sess_BA']['buscar']) ? $_SESSION['sess_BA']['buscar'] : "Buscar..."; ?>" maxlength="40" />        </td>
            <td width="13" align="left" valign="middle"><img src="../images/campo_busc_der.gif" width="7" height="20" /></td>
          </tr>
        </table></td>
        <td width="615" height="22" valign="middle"><input name="srch" type="image" id="srch" src="../images/buscar.gif" alt="Buscar" align="middle" />
          <input name="buscador" type="hidden" id="buscador" value="3" />
          <input name="bbuscador" type="hidden" id="bbuscador" value="true"/>
          <input name="buscarTipo" type="hidden" value="<?php if($nivel=="videos"){ echo "3"; }else{ echo "2";  } ?>" />
           <input name="id_cat" type="hidden" value="<?php echo $_GET['id_cat']; ?>" />
          </td>
        </tr>
    </tbody>
  </table>
</form></div><?php

}else if ($nivel == "avanzado"){

?>
<script src="../SpryAssets/SpryTabbedPanels.js" type="text/javascript"></script>
<link href="../SpryAssets/SpryTabbedPanels.css" rel="stylesheet" type="text/css" />
<script src="../SpryAssets/SpryAccordion.js" type="text/javascript"></script>
<link href="../SpryAssets/SpryAccordion.css" rel="stylesheet" type="text/css" />
<div id="TabbedPanels1" class="TabbedPanels">
  <ul class="TabbedPanelsTabGroup">
    <li class="TabbedPanelsTab" tabindex="0">B&uacute;squeda en secciones</li>
    <li class="TabbedPanelsTab" tabindex="0">B&uacute;squeda en categor&iacute;as</li>
  </ul>
  <div class="TabbedPanelsContentGroup">
    <div class="TabbedPanelsContent">Buascar en las diferentes secciones. <br />
      <div id="Accordion1" class="Accordion" tabindex="0">
      <div class="AccordionPanel">
        <div class="AccordionPanelTab"><?Php echo objetos_0 ?></div>
          <div class="AccordionPanelContent">
            <table width="100%"  border="0" cellspacing="4" cellpadding="0">
                <form action="../includes_FE/FE_CTDO_buscador_config.php" method="post" name="form_Noticias" id="form_Noticias" style="margin:0px" >
                  <tr>
                    <td width="19%" align="right" class="subtitulo_obj" style="padding-right:10px">&nbsp;</td>
                    <td colspan="3">&nbsp;</td>
                  </tr>
                  <tr>
                    <td align="right" class="etiquetas" style="padding-right:10px">T&iacute;tulo: </td>
                    <td colspan="3" align="left"><input name="titulo" type="text" class="box" id="titulo" value="<? echo !empty($_SESSION['sess_BA']['titulo']) ? $_SESSION['sess_BA']['titulo'] : ""; ?>" size="20" maxlength="255" />                  </td>
                  </tr>
                  <tr>
                    <td align="right" class="etiquetas" style="padding-right:10px">Descripcion: </td>
                    <td colspan="3" align="left"><input name="descripcion" type="text" id="descripcion" value="<? echo !empty($_SESSION['sess_BA']['contenido']) ? $_SESSION['sess_BA']['descripcion'] : ""; ?>" size="20" maxlength="255" class="box" /></td>
                  </tr>
                  <tr>
                    <td align="right" class="etiquetas" style="padding-right:10px">Contenido:</td>
                    <td colspan="3" align="left" class="etiquetas"><input name="contenido" type="text" id="contenido" value="<? echo !empty($_SESSION['sess_BA']['contenido']) ? $_SESSION['sess_BA']['contenido'] : ""; ?>" size="20" maxlength="255" class="box" /></td>
                  </tr>
                  <tr>
                    <td align="right" class="subtitulo_obj" style="padding-right:10px">&nbsp;</td>
                    <td colspan="3">&nbsp;</td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td width="64%"><input name="buscador" type="hidden" id="buscador" value="4" />
                        <input type="submit" name="Submit2" value="<?php echo FE_tex_buscar ?>" class="bot" />
                    <input name="buscarTipo" type="hidden" id="buscarTipo" value="0" /></td>
                    <td width="12%">&nbsp;</td>
                    <td width="5%">&nbsp;</td>
                  </tr>
                </form>
              </table>
          </div>
        </div>
        <div class="AccordionPanel">
            <div class="AccordionPanelTab"><?Php echo objetos_2 ?></div>
          <div class="AccordionPanelContent">
              <table width="100%"  border="0" cellspacing="4" cellpadding="0">
                <form action="../includes_FE/FE_CTDO_buscador_config.php" method="post" name="form_Obras" id="form_Obras" style="margin:0px" onsubmit="FE_validateForm('fecha_d','','isDate','fecha_h','','isDate');return document.returnValue;">
                  <tr>
                    <td width="19%" align="right" class="subtitulo_obj" style="padding-right:10px">&nbsp;</td>
                    <td colspan="3">&nbsp;</td>
                  </tr>
                  <tr>
                    <td align="right" class="etiquetas" style="padding-right:10px">T&iacute;tulo: </td>
                    <td colspan="3" align="left"><input name="titulo" type="text" class="box" id="titulo" value="<? echo !empty($_SESSION['sess_BA']['titulo']) ? $_SESSION['sess_BA']['titulo'] : ""; ?>" size="20" maxlength="255" />                  </td>
                  </tr>
                  <tr>
                    <td align="right" class="etiquetas" style="padding-right:10px">Descripcion: </td>
                    <td colspan="3" align="left"><input name="descripcion" type="text" id="descripcion" value="<? echo !empty($_SESSION['sess_BA']['contenido']) ? $_SESSION['sess_BA']['descripcion'] : ""; ?>" size="20" maxlength="255" class="box" /></td>
                  </tr>
                  <tr>
                    <td align="right" class="etiquetas" style="padding-right:10px">Contenido:</td>
                    <td colspan="3" align="left" class="etiquetas"><input name="contenido" type="text" id="contenido" value="<? echo !empty($_SESSION['sess_BA']['contenido']) ? $_SESSION['sess_BA']['contenido'] : ""; ?>" size="20" maxlength="255" class="box" /></td>
                  </tr>
                  <tr>
                    <td align="right" class="subtitulo_obj" style="padding-right:10px">&nbsp;</td>
                    <td colspan="3">&nbsp;</td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td width="64%"><input name="buscador" type="hidden" id="buscador" value="7" />
                        <input name="Submit" type="submit" class="bot" id="Submit" value="<?php echo FE_tex_buscar ?>" />
                    <input name="buscarTipo" type="hidden" id="buscarTipo" value="3" /></td>
                    <td width="12%">&nbsp;</td>
                    <td width="5%">&nbsp;</td>
                  </tr>
                </form>
              </table>
          </div>
        </div>
        <div class="AccordionPanel">
            <div class="AccordionPanelTab"><?Php echo objetos_4 ?></div>
          <div class="AccordionPanelContent">
              <table width="100%"  border="0" cellspacing="4" cellpadding="0">
                <form action="../includes_FE/FE_CTDO_buscador_config.php" method="post" name="form_Blog" id="form_Blog" style="margin:0px" onsubmit="FE_validateForm('fecha_d','','isDate','fecha_h','','isDate');return document.returnValue;">
                  <tr>
                    <td width="19%" align="right" class="subtitulo_obj" style="padding-right:10px">&nbsp;</td>
                    <td colspan="3">&nbsp;</td>
                  </tr>
                  <tr>
                    <td align="right" class="etiquetas" style="padding-right:10px">T&iacute;tulo: </td>
                    <td colspan="3" align="left"><input name="titulo" type="text" class="box" id="titulo" value="<? echo !empty($_SESSION['sess_BA']['titulo']) ? $_SESSION['sess_BA']['titulo'] : ""; ?>" size="20" maxlength="255" />                  </td>
                  </tr>
                  <tr>
                    <td align="right" class="etiquetas" style="padding-right:10px">Mensaje: </td>
                    <td colspan="3" align="left"><input name="descripcion" type="text" id="descripcion" value="<? echo !empty($_SESSION['sess_BA']['contenido']) ? $_SESSION['sess_BA']['descripcion'] : ""; ?>" size="20" maxlength="255" class="box" /></td>
                  </tr>
                  <tr>
                    <td align="right" class="subtitulo_obj" style="padding-right:10px">&nbsp;</td>
                    <td colspan="3">&nbsp;</td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td width="64%"><input name="buscador" type="hidden" id="buscador" value="8" />
                        <input name="Submit" type="submit" class="bot" id="Submit" value="<?php echo FE_tex_buscar ?>" />
                    <input name="buscarTipo" type="hidden" id="buscarTipo" value="5" /></td>
                    <td width="12%">&nbsp;</td>
                    <td width="5%">&nbsp;</td>
                  </tr>
                </form>
              </table>
          </div>
        </div>
        </div>
    </div>
    <div class="TabbedPanelsContent"><br />
      Buscar en contenido de categor&iacute;as <br />
<table width="100%"  border="0" cellspacing="4" cellpadding="0">
<form name="form_avanzada" method="post" action="../includes_FE/FE_CTDO_buscador_config.php" onsubmit="FE_validateForm('fecha_d','','isDate','fecha_h','','isDate');return document.returnValue;" style="margin:0px">
 <tr>
   <td width="19%" align="right" class="subtitulo_obj" style="padding-right:10px">&nbsp;</td>
       <td colspan="3">&nbsp;</td>
      </tr>
	  <tr>
        <td align="right" class="etiquetas" style="padding-right:10px"><?php echo contenidos_0_0 ?>:</td>
        <td colspan="3" align="left"><input name="nombre" type="text" class="box" id="nombre" value="<? echo !empty($_SESSION['sess_BA']['titulo']) ? $_SESSION['sess_BA']['nombre'] : ""; ?>" size="20" maxlength="255" />        </td>
      </tr>	  
	  <tr>
        <td align="right" class="etiquetas" style="padding-right:10px"><?php echo contenidos_0_1 ?>:</td>
        <td colspan="3" align="left"><input name="titulo" type="text" id="titulo" value="<? echo !empty($_SESSION['sess_BA']['contenido']) ? $_SESSION['sess_BA']['titulo'] : ""; ?>" size="20" maxlength="255" class="box" /></td>
      </tr>
	
	  <tr>
	    <td align="right" class="etiquetas" style="padding-right:10px"><span class="etiquetas"><?php echo contenidos_0_2 ?>:</span></td>
	    <td colspan="3" align="left" class="etiquetas"><input name="descripcion" type="text" id="descripcion" value="<? echo !empty($_SESSION['sess_BA']['contenido']) ? $_SESSION['sess_BA']['contenido'] : ""; ?>" size="30" maxlength="255" class="box" /></td>
    </tr>
	  <tr>
        <td align="right" class="subtitulo_obj" style="padding-right:10px">&nbsp;</td>
        <td colspan="3">&nbsp;</td>
	  </tr>
      <tr>
        <td>&nbsp;</td>
        <td width="64%"><input name="buscador" type="hidden" id="buscador" value="2" />
          <input type="submit" name="Submit" value="<?php echo FE_tex_buscar ?>" class="bot" /></td>
        <td width="12%">&nbsp;</td>
        <td width="5%">&nbsp;</td>
	  </tr>
	 </form>
 </table>
    </div>
  </div>
</div>
<p>&nbsp;</p>
<script type="text/javascript">
<!--
var TabbedPanels1 = new Spry.Widget.TabbedPanels("TabbedPanels1");
var Accordion1 = new Spry.Widget.Accordion("Accordion1");
//-->
</script>
<?php

/*
?><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="parrafo"></td>
  </tr>
  <tr>
    <td align="center"><form name="form_avanzada" method="post" action="../includes_FE/FE_CTDO_buscador_config.php" onsubmit="FE_validateForm('fecha_d','','isDate','fecha_h','','isDate');return document.returnValue;" style="margin:0px"><table width="60%"  border="0" cellspacing="2" cellpadding="0">
      <tr>
        <td width="25%" align="right" class="subtitulo" style="padding-right:10px">&nbsp;</td>
        <td width="1%">&nbsp;</td>
        <td width="25%">&nbsp;</td>
        <td width="49%">&nbsp;</td>
      </tr>
	  <tr>
        <td align="right" class="etiquetas" style="padding-right:10px"><?php echo objeto_0_0_0 ?>:</td>
        <td colspan="3"><input name="nombre" type="text" class="box" id="nombre" value="<? echo !empty($_SESSION['sess_BA']['nombre']) ? $_SESSION['sess_BA']['nombre'] : ""; ?>" size="20" maxlength="255" />
        </td>
      </tr>	  
	  <tr>
        <td align="right" class="etiquetas" style="padding-right:10px"><?php echo objeto_0_0_2 ?>:</td>
        <td colspan="3"><input name="titulo" type="text" id="titulo" value="<? echo !empty($_SESSION['sess_BA']['titulo']) ? $_SESSION['sess_BA']['titulo'] : ""; ?>" size="20" maxlength="255" class="box" /></td>
      </tr>
	  <tr>
        <td align="right" class="subtitulo" style="padding-right:10px"><?php echo objeto_0_0_4 ?></td>
        <td colspan="3">&nbsp;</td>
	  </tr>
      <tr>
        <td align="right" nowrap="nowrap" class="etiquetas" style="padding-right:10px"><?php echo FE_tex_desde;//tex_fecha ?>:</td>
        <td nowrap="nowrap" class="etiquetas">
		<? 
		$nombreDesde = objeto_0_0_4 . " - " . FE_tex_desde
		?>
		<script language="javascript" type="text/javascript">
		addCalendar("calendar_fecha_d", "<? echo $nombreDesde ?>", "fecha_d", "form_avanzada");
		setColor("#71A4D7", "#E6E0CA", "#ECE9D8", "#F9F8F2", "#23507C", "#E6E0CA", "#ffffff");
		setFontColor("#F9F8F2", "#000000", "#333333", "#ffffff", "#23507C");
		</script>
		<input name="fecha_d" onclick="Javascript: showCal('calendar_fecha_d')" type="text" value="<? echo !empty($_SESSION['sess_BA']['fecha_d']) ? $_SESSION['sess_BA']['fecha_d'] : ""; ?>" id="<? echo $nombreDesde ?>" class="box" size="10" maxlength="10" />
		<a href="Javascript: showCal('calendar_fecha_d')"><img src="../control/contenido/images/icon_cal_fe.gif" border="0" align="middle" /></a>
		<? // ?>
		</td>
        <td align="center" class="etiquetas" style="padding-right:10px"><?php echo FE_tex_hasta ?>:</td>
        <td nowrap="nowrap" class="etiquetas">
		<? 
		$nombreHasta = FE_tex_disponibilidad . " - " . FE_tex_hasta
		?>
		<script language="javascript" type="text/javascript">
		addCalendar("calendar_fecha_h", "<? echo $nombreHasta ?>", "fecha_h", "form_avanzada");
		setColor("#71A4D7", "#E6E0CA", "#ECE9D8", "#F9F8F2", "#23507C", "#E6E0CA", "#ffffff");
		setFontColor("#F9F8F2", "#000000", "#333333", "#ffffff", "#23507C");
		</script>
		<input name="fecha_h" onclick="Javascript: showCal('calendar_fecha_h')" type="text" value="<? echo !empty($_SESSION['sess_BA']['fecha_h']) ? $_SESSION['sess_BA']['fecha_h'] : ""; ?>" id="<? echo $nombreHasta ?>" class="box" size="10" maxlength="10" />
		<a href="Javascript: showCal('calendar_fecha_h')"><img src="../control/contenido/images/icon_cal_fe.gif" border="0" align="middle" /></a>
		<? // ?></td>
      </tr>
	  <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td><input name="buscador" type="hidden" id="buscador" value="1" />
		  <input name="buscarTipo" type="hidden" id="buscarTipo" value="0" />
          <input type="submit" name="Submit" value="<?php echo FE_tex_buscar ?>" onclick="FE_validateForm('fecha_d','','isDate','fecha_h','','isDate');return document.returnValue;" class="bot" /></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
    </table></form>
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<?php
*/
}

}/// fin funcion

?>