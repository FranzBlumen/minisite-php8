<? 
if($this->MSG){ 
	 $_GET['msgx']=urlencode($this->MSG);
} 
?>

<? 
if($this->ERROR){ 
	 $_GET['msg']=urlencode(implode("<br>",$this->ERRORS));
} 
?>

<? if($this->show('panelListado')){ ?>
<link href="../../style/style.css" rel="stylesheet" type="text/css" />

  	
  <div style="border:#3A70B8 solid 1px;">

  <table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td height="22" class="titulo_ext" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;">Clientes</td>
    </tr>
    <tr>
      <td class="td_col_fondoLogin" style="padding-left:5">
      
      
      
      <table width="100%"  border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td>&nbsp;</td>
          <td align="center" class="status">&nbsp;</td>
         
          <td align="right" onmouseover="" onmouseout="">&nbsp;</td>
        </tr>
      </table>
      
      </td>
    </tr>
    
   
      
    <tr class="td_col_fondoLogin">
      <td style="padding-left:5">
      
        <!-- INICIO TABLA REGISTROS --> 
      
      
      <table width="100%" height="30" border="0" cellpadding="0" cellspacing="0" class="pag_nav">
            <tr>
              <td colspan="3" align="left" nowrap="nowrap" class="status"><table width="100%"  border="0" cellspacing="0" cellpadding="3">
                <tr class="td_col_fondoLogin">
                  <td width="3%"><input name="" type="checkbox" id="" value="" onclick="" /></td>
                  <td width="14%" class="etiquetas">Nombre</td>
                  <td width="21%" class="etiquetas">Apellido</td>
                  <td width="18%" class="etiquetas">Usuario</td>
                  <td width="18%" class="etiquetas">ID llave</td>
                  <td width="16%" class="etiquetas">Fecha de Caducidad</td>
                  <td width="5%" class="etiquetas">&nbsp;</td>
                  <td width="5%" class="etiquetas">&nbsp;</td>
                </tr>
                
                <? foreach($this->arrayClientes as $item){ ?>
                <tr class="" onmouseover="" onmouseout="">
                  <td ><input name="aCliente[]" type="checkbox" id="aCliente<? echo $item['id_cliente']; ?>" value="<? echo $item['id_cliente']; ?>" onclick="" /></td>
                  <td class="menu_categorias" ><a href="mod_usuario.php?accion=editarCliente&id_cliente=<? echo $item['id_cliente']; ?>" class="link"><? echo htmlspecialchars($item['nombre']); ?></a></td>
                  <td class="menu_categorias" ><? echo htmlspecialchars($item['apellido']); ?></td>
                  <td class="menu_categorias" ><? echo htmlspecialchars($item['usuario_cliente']); ?></td>
                  <td class="menu_categorias" ><? echo $item['id_llave']; ?></td>
                  <td class="menu_categorias" ><? echo $item['fecha_caducidad']; ?></td>
                  <td class="link">
                  <? if($this->mostrarEdicion){ ?>
                  <a href="mod_usuario.php?accion=editarCliente&id_cliente=<? echo $item['id_cliente']; ?>" class="accion"><img src="../control_images/icon_editar.gif" alt="" border="0" align="absmiddle" /></a>
                  <? } ?>                  </td>
                  <td class="link">
                  <? if($this->mostrarEliminacion){ ?>
                  <a style="cursor:pointer;" onclick="rusure('Está seguro de eliminar este cliente?', '', 'mod_usuario.php?accion=eliminarCliente&id_cliente=<? echo $item['id_cliente']; ?>');"><img src="../control_images/icon_eliminar.gif" alt="" border="0" align="absmiddle" /></a>
                 <? } ?>                  </td>
                </tr>
                <? } ?> 
                <? if($this->cantidad==0){ ?>
                <tr>
                  <td colspan="8" align="center" class="error">No hay clientes</td>
                </tr>
               <? } ?>
              </table>
              
             <!-- FIN TABLA REGISTROS --> 
              
              </td>
            </tr>
            <tr>
              <td width="24%" align="left" nowrap="nowrap" class="status">&nbsp;</td>
              <td width="20%" align="center" class="status">&nbsp;</td>
              <td width="56%" align="right">
              
              <!-- INICIO TABLA PAGINACION -->
              
              <table border="0" cellpadding="0" cellspacing="2">
                  <tr align="center" class="trNormal2">
                  
                   
                    <td  width="25">
                    
                    <a href="mod_usuario.php?accion=verListado&inicio=0" class="parrafo" id="primero">&lt;&lt;</a>
                    
                    </td>
                   
                    <td  width="25">
                    <? if($this->anterior!==false){ ?>
                    <a href="mod_usuario.php?accion=verListado&inicio=<? echo $this->anterior; ?>" class="parrafo" id="anterior">&lt;</a>
                     <? } else { ?>&nbsp;<? } ?>
                    </td>
                   
                   
                    <td  width="25">
                    <? if($this->proximo!==false){ ?>
                    <a href="mod_usuario.php?accion=verListado&inicio=<? echo $this->proximo; ?>" class="parrafo" id="siguiente">&gt;</a>
                    <? } else { ?>&nbsp;<? } ?>
                    </td>
                   
                    <td  width="25">
                    
                    <a href="mod_usuario.php?accion=verListado&inicio=<? echo $this->ultimo; ?>" class="parrafo" id="ultimo">&gt;&gt;</a>
                    
                    </td>
                    
                  </tr>
              </table>
              
               <!-- FIN TABLA PAGINACION -->
              
              </td>
            </tr>
        </table>
      </td>
    </tr>
   
    <tr>
      <td height="22" background="../control_images/pie.jpg" style="background-repeat:repeat-x">&nbsp;</td>
    </tr>
  </table>
</div>
<? } ?>


<? if($this->show('panelForm')){ ?>
<style type="text/css">
/********** PERSONALIZADO *****************/

#divMenuForm{
	width:750px;
}

#divMenuForm select{
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #333333;
}

#divMenuForm input[type="text"]{
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #333333;
}

#divMenuForm span{
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
	color: #333333;
}

#divMenuForm div{
	height:30px;
	margin-left:30px;
}

#divMenuForm label{
	display:block;
	float:left;
	width:150px;
}
</style>
<div style="border:#3A70B8 solid 1px;">
  <table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
    </tr>
    <form name="formCliente" id="formCliente" method="post" action="mod_usuario.php">

     <input type="hidden" name="form" value="formCliente" id="form" />
     
      <tr>
        <td align="center" class="td_col_fondoLogin"><table width="97%"  border="0" cellspacing="0" cellpadding="0">
          <tr valign="bottom">
            <td><span class="titulo_cat"><? echo ($this->edicion)? 'Editando':'Crear' ; ?> Usuario</span></td>
          </tr>
        </table></td>
      </tr>
      <tr class="td_col_fondoLogin">
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td background="../control_images/fondo_solapa.jpg"><table width="5%"  border="0" cellspacing="0" cellpadding="0">
          <tr align="center">
            <td class="botiVisible" id="boti_general"><img src="../control_images/spacer.gif" width="7" height="21" /></td>
            <td class="botVisible" width="100%" nowrap="nowrap" id="bot_general"><span class="accion">Usuario</span></td>
            <td class="botdVisible" id="botd_general"><img src="../control_images/spacer.gif" width="11" height="21" /></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td bgcolor="#FFFFFF"><table width="97%"  border="0" align="center" cellpadding="1" cellspacing="0">
          <tr>
            <td width="28%"><span style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">
              <input type="hidden" name="accion" id="accion" />
              <input type="hidden" name="id_cliente" id="id_cliente" />
            </span></span></td>
            <td width="72%">&nbsp;</td>
          </tr>
          <tr>
            <td align="right" valign="top" class="status">Nombre: </td>
            <td valign="top"><input name="nombre" type="text" id="nombre" size="30" maxlength="250" class="box" />
                  <span class="error">&nbsp;</span></td>
          </tr>
          <tr>
            <td align="right" valign="top" class="status">Apellido: </td>
            <td valign="top"><input name="apellido" type="text" id="apellido" size="30" maxlength="250" class="box" /></td>
          </tr>
          <tr>
            <td align="right" valign="top" class="status">Email: </td>
            <td valign="top"><input name="email" type="text" id="email" size="30" maxlength="250" class="box" /></td>
          </tr>
          <tr>
            <td align="right" valign="top" class="status">Tel&eacute;fono:</td>
            <td valign="top"><input name="telefono" type="text" id="telefono" size="30" maxlength="250" class="box" /></td>
          </tr>
          <tr>
            <td align="right" valign="top" class="status">ID de Llave:</td>
            <td valign="top"><input name="id_llave" type="text" id="id_llave" size="30" maxlength="250" class="box" /></td>
          </tr>
          <tr>
            <td align="right" valign="top" class="status">Fecha de Caducidad:</td>
            <td valign="top"><? I::displayCalendar('fecha_caducidad','formCliente'); ?>
            </td>
          </tr>
          <tr>
            <td align="right" valign="top" class="status">Nombre de Usuario: </td>
            <td valign="top"><input name="usuario_cliente" type="text" id="usuario_cliente" size="30" maxlength="250" class="box" /></td>
          </tr>
          <tr>
            <td align="right" valign="top" class="status">Password:</td>
            <td valign="top"><input name="pass_cliente" type="text" id="pass_cliente" size="30" maxlength="250" class="box" /></td>
          </tr>
          <tr>
            <td align="right" valign="top" class="status">Activo:</td>
            <td valign="top"><input name="activo" type="checkbox" id="activo" value="1" /></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td><input type="submit" value="<? echo ($this->edicion)? 'Actualizar':'Crear' ; ?> Usuario" class="bot" />
                  
              <input type="button" name="cancelar" id="cancelar" value="<? echo tex_cancelar ?>" class="bot" onclick="javascript: window.location.href='mod_usuario.php?accion=verListado'" /></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
        </table></td>
      </tr>
    </form>
    <tr>
      <td height="1" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2" /></td>
    </tr>
    <tr>
      <td height="22" background="../control_images/pie.jpg" style="background-repeat:repeat-x">&nbsp;</td>
    </tr>
  </table>
</div>
<? } ?>
