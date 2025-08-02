<?php

$id_prod = (!empty($_GET['id_prod'])) ? $_GET['id_prod'] : 0;
if(!empty($id_prod)){

$obj = new objetos($id_prod);


?><div style="border:#cccccc solid 1px;margin-top:10px;"><table width="100%" border="0" cellspacing="0" cellpadding="4">
  <tr>
    <td><a href="../system/blog_post.php?id_prod=<?php echo $id_prod; ?>" class="titulo"><?php echo $obj->campo_0_0; ?></a></td>
  </tr>
  <tr>
    <td align="right" class="parrafo"><?php 
	
	$fecha = split("/", $obj->campo_0_2);
	$fechatimestamp = mktime(0,0,0,$fecha[1],$fecha[0],$fecha[2]);
	echo strftime( "%d de %B de %Y", $fechatimestamp ); 
	
	?></td>
  </tr>
  <tr>
    <td class="parrafo"><?php
    
	echo $obj->campo_0_1;
	
	?></td>
  </tr>
  <tr>
    <td style="padding-top:10px;" class="enlaces"><?php
    
	
	$param = array();
	$param['idCampoOrden'] = 2;
	$param['tipoCampoOrden'] = "ASC";
	
	$param['idCampoOferta'] = 3;
	$param['compCampoOferta'] = 1;
	$ficha = new fichas($id_prod, 1, $param);
	
	?>Comentarios (<?php echo $ficha->RecordCount; ?>)</td>
  </tr>
</table>
</div><?php

if($ficha->RecordCount > 0){

?><div style="margin-top:10px;" class="subtitulo">Comentarios</div><?php

while(list($clave, $fields) = each($ficha->elementos)){

?><div style="border:#cccccc solid 1px;margin-top:10px;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td class="subtitulo_obj">Por: <?php echo $fields["campo_0"]; ?></td>
    </tr>
    <tr>
      <td align="right" class="parrafo"><?php 
	  
		$fecha = split("-", $fields["campo_2"]);
		$fechatimestamp = mktime(0,0,0,$fecha[1],$fecha[2],$fecha[0]);
		echo strftime( "%d de %B de %Y", $fechatimestamp ); 
	  
	  ?></td>
    </tr>
    <tr>
      <td class="parrafo"><?php echo nl2br($fields["campo_1"]); ?></td>
    </tr>
  </table></div><?php

}

}

?><a name="comentarios"></a><?php

if(!empty($_GET["msgx"])){

?><div class="error"><?php echo urldecode($_GET["msgx"]); ?></div><?php

}

?><div style="margin-top:20px;" class="subtitulo">Participe</div>
<? if(empty($_SESSION['sess_id_usuario_FE'])){ ?>
<div style="margin-top:20px;" class="subtitulo">Debe estar registrado para poder participar<br />
  <a href="login.php" class="enlaces">Click Aqu&iacute; para registrarse </a></div>
<? }else{ ?>
<div style="border:#cccccc solid 1px;margin-top:10px;">
<script language="javascript">
	<!--

	function enviarFormulario_1(){

		FE_validateForm('campo_1_0','','R','campo_1_1','','R');


			if(document.returnValue){


				if(document.getElementById('publicar_tipo2B')){
					document.getElementById('publicar_tipo2B').style.display = 'none';
					document.getElementById('publicar_tipo2_OBJ').value = true;
				}
				if(document.getElementById('enviadoDatos')){
					document.getElementById('enviadoDatos').style.display = 'inline';
				}
				document.getElementById('ficha_1').submit();

			}
			return document.returnValue;


	}
	-->
	</script><form name="ficha_1" id="ficha_1" method="post" action="<? echo $_SERVER['PHP_SELF'] . "?id_prod=" . $id_prod; ?>" enctype="multipart/form-data" style="margin:0">
  <table width="100%" border="0" cellspacing="2" cellpadding="0">
    <tr>
      <td width="11%" valign="top" class="pie_capital" style="color:#5a2472;">Su nombre: </td>
      <td width="89%" valign="top"><input name="campo_1_0" type="text" class="box" id="Su&nbsp;nombre" size="30"></td>
    </tr>
    <tr>
      <td width="11%" valign="top" class="pie_capital" style="color:#5a2472;">Comentario: </td>
      <td width="89%" valign="top"><textarea name="campo_1_1" id="Comentario" cols="70" rows="8" class="box"></textarea></td>
    </tr>
    <tr>
      <td valign="top">&nbsp;</td>
      <td valign="top">
      <input name="campo_1_2" type="hidden" id="campo_1_2" value="<?php echo date("d/m/Y"); ?>">
      <input name="campo_1_3" type="hidden" id="campo_1_3" value="0">
      <input name="publicar_tipo2_OBJ" type="hidden" id="publicar_tipo2_OBJ" value="false">
      <input type="button" name="publicar_tipo2B" id="publicar_tipo2B" value="Enviar comentario" class="bot" onClick="return enviarFormulario_1();">
      <input type="button" id="enviadoDatos" name="enviadoDatos" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none"></td>
    </tr>
  </table>
</form>
</div>
 <?
 } //FIN CASO DE DESPLEGAR FORM
 ?>
<br /><?php

} // fin si hay id_prod

?>