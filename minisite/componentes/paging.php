<?php
class paging {
var $default_NumRows = 0;
var $default_NumPage = 0;
var $default_SkipPage = 0;

var $Total_Rows = 0;
var $Tota_Page = 0;

var $NumPage = 0;
var $NumRows = 0;

var $OffSet = 0;
function paging($var_NumRows=5,$var_SkipPage=4){
         // if ($var_NumRows < 1)$var_NumRows = 5;
         $this->default_NumRows = ($var_NumRows < 1)? $var_NumRows = 5 : $var_NumRows;
         $this->default_SkipPage = ($var_SkipPage < 1)? $var_SkipPage = 4 : $var_SkipPage;
}////// fin de paging
function StartNumRows($var_sess, $numrows){
         if (is_null($var_sess)){$var_sess = (!is_null($this->default_NumRows))? $this->default_NumRows : "5";}
         if ($var_sess != $numrows AND !is_null($numrows)){$var_sess = $numrows;}
         $this->NumRows = $var_sess;
         return $this->NumRows;
}///// fin de NumRows
function StartNumPage($var_sess, $numpage){
         if (is_null($var_sess)){$var_sess = (!is_null($this->default_NumPage))? $this->default_NumPage : "0";}
         if ($var_sess != $numpage AND !is_null($numpage)){$var_sess = $numpage;}
         $this->NumPage = $var_sess;
         return $this->NumPage;
}///// fin de NumPage
function InitPaging($total_rows){
         $this->Total_Rows = $total_rows;
		 $this->Tota_Page = ceil ($this->Total_Rows / $this->NumRows);
         if ($this->NumPage >= $this->Tota_Page)$this->NumPage = 0;
         $this->OffSet = ($this->Total_Rows < $this->NumRows)? 0 : $this->NumRows * $this->NumPage;
}///// fin de InitPaging
function StatusNav($name_rows=tex_registros){
         $status = $name_rows . " ";
         $status .= ($this->Total_Rows > 0)? ($this->OffSet + 1). " " . tex_a . " " : "0 " . tex_a . " ";
         $status .= (($this->OffSet + $this->NumRows) > $this->Total_Rows)? $this->Total_Rows : ($this->OffSet + $this->NumRows);
         $status .= " " . tex_de . " " . $this->Total_Rows;
         return $status;
}///// fin de StatusNav
function StatusPage($titulo=tex_pag){
         $status = $titulo . " <strong>" . ($this->NumPage + 1) . "</strong>/" . $this->Tota_Page;
         return $status;
}///// fin de StatusPage
function SkipPage($target,$var_page="num_page",$class="",$solapa="general"){
         $query_page = $this->stripURL($var_page);
         $desde = ((($this->NumPage + 1) - $this->default_SkipPage) > 0)? (($this->NumPage + 1) - $this->default_SkipPage) : 1;
         $hasta = ((($this->NumPage + 1) + $this->default_SkipPage) <= $this->Tota_Page)? (($this->NumPage + 1) + $this->default_SkipPage) : $this->Tota_Page;
         for ($c = $desde; $c <= $hasta; $c++){
               if ($c == ($this->NumPage + 1)){
                   echo "<strong><font color='#000000' size='2pt'>$c</font></strong>";
               } else { ?>
                   <a href="<?php printf("%s?solapa=%s&$var_page=%d&%s", $target, $solapa, $c - 1, $query_page); ?>" class="<? echo $class; ?>" title="Ir a pagina Nro. <? echo $c; ?>"><? echo $c; ?></a>
            <? }
         }
         return;
}///// fin de SkipPage
function SkipPage_FE($target,$var_page="num_page",$class=""){
         $query_page = $this->stripURL($var_page);
         if($query_page != ""){
		 	$query_page = "&" . $query_page;
		 }
		 $desde = ((($this->NumPage + 1) - $this->default_SkipPage) > 0)? (($this->NumPage + 1) - $this->default_SkipPage) : 1;
         $hasta = ((($this->NumPage + 1) + $this->default_SkipPage) <= $this->Tota_Page)? (($this->NumPage + 1) + $this->default_SkipPage) : $this->Tota_Page;
         for ($c = $desde; $c <= $hasta; $c++){
               if ($c == ($this->NumPage + 1)){
                   echo "<font size=\"2\"><strong>$c</strong></font>";
               } else { ?>
                   <a href="<?php printf("%s?$var_page=%d&%s", $target, $c - 1, $query_page); ?>" class="<? echo $class; ?>" title="Ir a página nro. <? echo $c; ?>"><? echo $c; ?></a>
            <? }
         }
         return;
}///// fin de SkipPage
function ISFirst(){
         if ($this->NumPage == 0 OR $this->Tota_Page == 0){return true;}else{return false;}
}///// fin de ISFirst
function ISLast(){
         if ($this->NumPage == ($this->Tota_Page - 1) OR $this->Tota_Page == 0){return true;}else{return false;}
}///// fin de ISLast
function PageFirst($target,$var_page="num_page",$solapa="general"){
         $query_page = $this->stripURL($var_page);
         $link = sprintf("%s?solapa=%s&$var_page=%d&%s", $target, $solapa, 0, $query_page);
         return $link;
}///// fin de PageFirst
function PagePrev($target,$var_page="num_page",$solapa="general"){
         $query_page = $this->stripURL($var_page);
         $link = sprintf("%s?solapa=%s&$var_page=%d&%s", $target, $solapa, ($this->NumPage - 1), $query_page);
         return $link;
}///// fin de PagePrev
function PageNext($target,$var_page="num_page",$solapa="general"){
         $query_page = "&" . $this->stripURL($var_page);
         $link = sprintf("%s?solapa=%s&$var_page=%d&%s", $target, $solapa, ($this->NumPage + 1), $query_page);
         return $link;
}///// fin de PageNext
function PageLast($target,$var_page="num_page",$solapa="general"){
         $query_page = "&" . $this->stripURL($var_page);
         $link = sprintf("%s?solapa=%s&$var_page=%d&%s", $target, $solapa, ($this->Tota_Page - 1), $query_page);
         return $link;
}///// fin de PageLast
function JumpNumRows($target,$var_page="num_rows",$class="",$solapa="general",$arrayjump=""){
         $query_page = "&" . $this->stripURL($var_page);
         if (!is_array($arrayjump) OR count($arrayjump) < 3)$arrayjump = array(0 => 10,1 => 20,2 => 30,3 => 50,4 => 100,5 => 500,6 => 1000);
         ?>
         <select name="JumpNumRows" id="JumpNumRows" class="<? echo $class; ?>" onChange="location=this.options[this.selectedIndex].value;">
         <? for ($s = 0;$s < count($arrayjump);$s++){
                 if ($arrayjump[$s] != $this->default_NumRows){
         ?>
          <option value="<?php printf("%s?solapa=%s&$var_page=%d&%s", $target, $solapa, $arrayjump[$s], $query_page);?>" <? if ($this->NumRows == $arrayjump[$s])echo "selected"; ?>><? echo $arrayjump[$s]; ?></option>
         <?
		 		}else{
		 ?>
          <option value="<?php printf("%s?solapa=%s&$var_page=%d&%s", $target, $solapa, $this->default_NumRows, $query_page);?>" <? if ($this->NumRows == $this->default_NumRows)echo "selected"; ?>><? echo $this->default_NumRows; ?></option>
         <?
		 		}
			}
		 ?>
         </select>
         <?
         return;
}///// fin de JumpNumRows
function stripURL($var_strip){
         $query = "";
         if (!empty($_SERVER['QUERY_STRING'])) {
             $params = explode("&", $_SERVER['QUERY_STRING']);
             $newParams = array();
             foreach ($params as $param) {
                      //if (stristr($param, "$var_strip") == false && stristr($param, "msg") == false && stristr($param, "accion") == false && stristr($param, "solapa") == false) {
					  if (stristr($param, "$var_strip") == false && stristr($param, "msg") == false && stristr($param, "solapa") == false) {
                          array_push($newParams, $param);
                      }
             }
             if (count($newParams) > 0) {
                 $query = implode("&", $newParams);
             }
         }
         return  $query;
} ///// fin de stripURL
}///// fin de la clase
?>