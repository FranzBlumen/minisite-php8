<?

include('../includes/config_conexion.php');
include("../includes/config.php");

?>
<html>
<head>
<?php include("../includes/meta_tags.php"); ?>
<title><? echo tit_pagina ?> | Administraci&oacute;n</title>
</head>
<body>
<table width="100%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="100%" class="td_col_hoja"><table width="100%" height="100%"  border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td bgcolor="#000000" class="titulo_ext" style="padding:5px;"><? echo tit_pagina ?></td>
      </tr>
      <tr>
        <td height="1">&nbsp;</td>
      </tr>
      <tr>
        <td height="50" align="center" class="td_col_encabezado"><table width="98%"  border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="left" class="titulo"><? echo login_titLogin ?></td>
          </tr>          
        </table></td>
      </tr>
      <tr>
        <td align="center" valign="top" bgcolor="#FFFFFF"><table width="60%"  border="0" cellspacing="0" cellpadding="1">
          <tr>
            <td>&nbsp;</td>
          </tr>
          <? 
		  if((isset($_GET["msg"]) && $_GET["msg"] != "") || (isset($_GET["msgx"]) && $_GET["msgx"] != "")){

		  $altotabla = "height=\"100%\"";
		  if((isset($_GET["msg"]) && $_GET["msg"] != "") && (isset($_GET["msgx"]) && $_GET["msgx"] != "")){
		  	$altotabla = "";
		  }
		  ?>
          <tr>
            <td><div id="msg" class="msgVisible">
                <?php
		if(isset($_GET["msg"]) && $_GET["msg"] != ""){
		?>
                <table width="100%" <?php echo $altotabla ?> border="0" cellpadding="0" cellspacing="0">
                  <tr>
                    <td width="1" height="100%"><img src="../control_images/icon_error.gif" width="45" height="45" hspace="5"><br>
                        <br></td>
                    <td width="100%" class="error"><? echo urldecode($_GET["msg"]); ?><br>
                        <br>
                        <?php
			if(!isset($_GET["msgx"]) || $_GET["msgx"] == ""){
			?>
                        <input name="aceptar" id="aceptar" type="button" value="<?php echo tex_aceptar ?>" class="bot" onClick="Javascript: document.getElementById('msg').className='msgOculto';document.form1.user.focus();">
                        <script language="javascript">
				document.getElementById('aceptar').focus();
			  </script>
                        <?php
			  }
			  ?>
                    </td>
                  </tr>
                </table>
              <?php
		}
		if(isset($_GET["msgx"]) && $_GET["msgx"] != ""){
		?>
                <table width="100%" <?php echo $altotabla ?> border="0" cellpadding="0" cellspacing="0">
                  <tr>
                    <td width="1" height="100%"><img src="../control_images/icon_exito.gif" width="45" height="45" hspace="5"><br>
                        <br></td>
                    <td width="100%" class="exito"><? echo urldecode($_GET["msgx"]); ?><br>
                        <br>
                        <input name="aceptarx" id="aceptarx" type="button" value="<?php echo tex_aceptar ?>" class="bot" onClick="Javascript: document.getElementById('msg').className='msgOculto';document.form1.user.focus()">
                        <script language="javascript">
				document.getElementById('aceptarx').focus();
			  </script>
                    </td>
                  </tr>
                </table>
              <?php
		}
		?>
            </div></td>
          </tr>
          <? } ?>
          <tr>
            <td><img src="../control_images/spacer.gif" width="100" height="5"></td>
          </tr>
          <tr>
            <td class="td_col_fondoLogin"><div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="subtitulo" style="padding-left:3px;">&nbsp;</span></td>
                  </tr>
                <tr>
                  <td class="trNormal2"><table width="100%"  border="0" cellpadding="0" cellspacing="0">
                      <form name="form1" method="post" action="login.php">
                        <tr>
                          <td width="39%">&nbsp;</td>
                          <td width="61%">&nbsp;</td>
                        </tr>
                        <tr>
                          <td align="right" class="parrafo"><? echo login_user ?>:&nbsp; </td>
                          <td align="left"><input name="user" type="text" class="box" id="user"></td>
                        </tr>
                        <tr>
                          <td align="right" class="parrafo"><? echo login_pass ?>:&nbsp; </td>
                          <td align="left"><input name="pass" type="password" id="pass" class="box"></td>
                        </tr>
                        <tr>
                          <td>&nbsp;</td>
                          <td align="left"><input type="submit" name="Submit" value="<? echo login_enter ?>" class="bot"></td>
                        </tr>
                        <tr>
                          <td>&nbsp;</td>
                          <td>&nbsp;</td>
                        </tr>
                      </form>
                    <? 
			  
			  if((!isset($_GET["msgx"]) || $_GET["msgx"] == "") && (!isset($_GET["msg"]) || $_GET["msg"] == "")){
			  
			  ?>
                    <script> document.form1.user.focus() </script>
                    <? } ?>
                  </table></td>
                </tr>
                <tr>
                <td height="1" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
            </tr>
              <tr>
                <td height="22" background="../control_images/pie.jpg" style="background-repeat:repeat-x">&nbsp;</td>
              </tr>
            </table></div></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td>&nbsp;</td>
          </tr>
        </table></td>
        </tr>
      <tr>
        <td height="1" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
      </tr>
      <tr>
        <td height="1" background="../control_images/pie.jpg" style="background-repeat:repeat-x"><? include("../includes/pie.php"); ?></td>
      </tr>
      <tr>
        <td height="1" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
      </tr>      
    </table></td>
  </tr>
</table>
</body>
</html>