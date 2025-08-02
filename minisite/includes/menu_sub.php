<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td background="../control_images/sub_menu.jpg" style="padding:0px 0px 0px 0px;"><?
		
		reset($menu);
		$smenu = $ssmenu = $menu;
		$im = 0;
		
		while (list ($clave, $val) = each ($smenu)) {
		if(isset($menu[$clave]['indice']) && $menu[$clave]['indice'] == $id_menu && !empty($id_menu)){
		
		if(!empty($menu[$clave]['nombre'])){
			
		?><div style="white-space:nowrap;"><? 
		
		?><a href="<? echo $menu[$clave]['url'] . urlConcat($menu[$clave]['url']) ?>idm=<? echo $clave ?>" class="<? if(!empty($id_menu) && $clave == $id_smenu){echo "menu_sub_2_actual";}else{echo "menu_sub_2";} ?>"><? echo $menu[$clave]['nombre'] ?></a><? 

			/////////// subSubMenu ///////////////////
			reset($ssmenu);
			while (list ($sclave, $sval) = each ($ssmenu)) {
				if(isset($menu[$sclave]['indice']) && $menu[$sclave]['indice'] == $clave && isset($id_smenu) && $clave == $id_smenu){
					
					?><a href="<? echo $menu[$sclave]['url'] . urlConcat($menu[$sclave]['url']) ?>idm=<? echo $sclave ?>" class="<? if(!empty($id_ssmenu) && $sclave == $id_ssmenu){echo "menu_sub_sub";}else{echo "menu_sub_sub";} ?>"> · <? echo $menu[$sclave]['nombre'] ?></a><?
					
				}
			}
			//////////////////////////////////////////
			//////////////////////////////////////////
			?></div><?php
			
			$im++;
			}
			
		}
		} /// fin while
		
		?>
		
		</td>
      </tr>
      <tr>
        <td height="1" background="../control_images/div_hor_pie.gif" style="background-repeat:repeat-x;"><img src="../control_images/spacer.gif" width="180" height="2"></td>
      </tr>
    </table>