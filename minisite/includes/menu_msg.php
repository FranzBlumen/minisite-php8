<div id="msg_ajax" class="msgOculto">
	<script language="javascript" type="text/javascript">
	
	function cerrarMsg_ajax(){
		
		document.getElementById('msg_ajax').className='msgOculto';
		
		document.getElementById('iconoOkMsgAjax').className = 'iconoOculto';
		document.getElementById('textoAvisoOk').innerHTML = '';
		
		document.getElementById('iconoErrorMsgAjax').className = 'iconoOculto';
		document.getElementById('textoAvisoError').innerHTML = '';
		
		mostrarSelect();
	}
	
    </script>
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td width="1" height="100%" valign="top">
		  <div id="iconoOkMsgAjax" class="iconoOculto"><img src="../control_images/icon_exito.gif" width="45" height="45" hspace="5"></div>
		  <div id="iconoErrorMsgAjax" class="iconoOculto"><img src="../control_images/icon_error.gif" width="45" height="45" hspace="5"></div>
		  <div id="iconoErrorMsgAjax" class="iconoOculto"><img src="../control_images/icon_error.gif" width="45" height="45" hspace="5"></div>
		</td>
		<td width="100%" valign="top">
		  <div id="textoAvisoOk" class="exito"></div>
		  <div id="textoAvisoError" class="error"></div>
		  <input name="aceptarAdvAjax" id="aceptarAdvAjax" type="button" value="<?php echo tex_aceptar ?>" class="bot" onClick="Javascript: cerrarMsg_ajax();"><br>
        </td>
      </tr>
    </table>
</div>
<div id="msga" class="msgOculto">
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td width="1" height="100%" valign="top">
		  <img src="../control_images/icon_aviso.gif" width="45" height="45" hspace="5">
		</td>
		<td width="100%" valign="top" class="parrafo">
		  <label id="textoAviso">Aviso</label><br><br>
		  <br>
		  <script language="javascript">

		  function varAccionFunc(){
		  	
			if(document.varAccionTipo == 'submit'){
				document.varAccion.submit();
			}else if(document.varAccionTipo == 'url'){
				location.href = document.varAccion;
			}else if(document.varAccionTipo == 'func'){
				return eval(document.varAccion);
			}else{
				return false;
			}
			
		  }
		  </script>
		  <input name="aceptarAdv" id="aceptarAdv" type="button" value="<?php echo tex_aceptar ?>" class="bot" onClick="Javascript: document.getElementById('msga').className='msgOculto';mostrarSelect();varAccionFunc();document.getElementById('cancelarAdv').className='box';">&nbsp;
		  <input name="cancelarAdv" id="cancelarAdv" type="button" value="<?php echo tex_cancelar ?>" class="bot" onClick="Javascript: document.getElementById('msga').className='msgOculto';mostrarSelect();"><br>
        </td>
      </tr>
    </table>
</div>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <? 
      if((isset($_GET["msg"]) && $_GET["msg"] != "") || (isset($_GET["msgx"]) && $_GET["msgx"] != "")){

      $altotabla = "height=\"100%\"";
      if((isset($_GET["msg"]) && $_GET["msg"] != "") && (isset($_GET["msgx"]) && $_GET["msgx"] != "")){
        $altotabla = "";
      }
?><tr>
    <td><div id="msg" class="msgVisible">
    <?php
    if(isset($_GET["msg"]) && $_GET["msg"] != ""){
    ?>
    <table width="100%" <?php echo $altotabla ?> border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td width="1" height="100%" valign="top"><img src="../control_images/icon_error.gif" width="45" height="45" hspace="5"><br>
          <br>            </td>
        <td width="100%" class="error"><? echo urldecode($_GET["msg"]); ?><br><br><br>
          <?php
        if(!isset($_GET["msgx"]) || $_GET["msgx"] == ""){
        ?>
          <input name="aceptar_msgx" id="aceptar_msgx" type="button" value="<?php echo tex_aceptar ?>" class="bot" onClick="Javascript: document.getElementById('msg').className='msgOculto';mostrarSelect();">
          <script language="javascript">
            document.getElementById('aceptar_msgx').focus();
          </script>
          <br>
          <?php
          }
          ?>			  </td>
      </tr>
    </table>
    <?php
    }
    if(isset($_GET["msgx"]) && $_GET["msgx"] != ""){
    ?>
    <table width="100%" <?php echo $altotabla ?> border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td width="1" height="100%" valign="top"><img src="../control_images/icon_exito.gif" width="45" height="45" hspace="5"><br>
          <br></td>
        <td width="100%" class="exito"><? echo urldecode($_GET["msgx"]); ?><br><br><br>
          <input name="aceptar_msg" id="aceptar_msg" type="button" value="<?php echo tex_aceptar ?>" class="bot" onClick="Javascript: document.getElementById('msg').className='msgOculto';mostrarSelect();">
          <script language="javascript">
            document.getElementById('aceptar_msg').focus();
          </script>
          <br></td>
      </tr>
    </table>
    <?php
    }
    ?>
    </div></td>
  </tr>
  <? } ?>
</table>
<script language="javascript">
PosYs = (document.body.clientHeight - 200) / 2;
//PosYs = (screen.height - 400) / 2;
if(document.getElementById('msg')){
	document.getElementById('msg').style.top = PosYs;
}
if(document.getElementById('msga')){
	document.getElementById('msga').style.top = PosYs;
}
</script>