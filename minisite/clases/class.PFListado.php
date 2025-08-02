<?php 
class PFListado{
	
	var $recordSet;
	var $buttons;
	var $source;
	var $titulo;
	var $recordSetKey;
	var $recordSetLengh;
	var $useAjax;
	var $init;
	var $recordSetCols;
	var $varInit;
	var $recordSetTotal;
	var $id;
	var $mostrarPaginacion;
	var $codificarURLs;
	
	var $anterior;
	var $proximo;
	var $rutaUltimo;
	var $rutaPrimero;
	var $rutaProximo;
	var $rutaAnterior;
	var $fin;
	var $rows;
	var $headerRow;
	var $cantCols;
	var $final;
	
	
	
	function PFListado(){
		$this->useAjax=false;
		$this->init=0;
		$this->varInit='inicio';
		$this->titulo=false;
		$this->id='';
		$this->mostrarPaginacion=true;
		$this->codificarURLs=true;
	}
	
	function render($forceReturn=false){
		if($forceReturn){
			$this->generarListado();
		}
		else{
			echo $this->generarListado();
		}
	}
	
	function generarListado(){
		
		if($this->mostrarPaginacion){
			$this->generarMenuPaginacion();
		}
		
		$this->cantCols=count($this->recordSetCols)+count($this->buttons);
		
		$this->generarEncabezado();
		$this->generarCuerpo();
		
		$this->final='<table id="'.$this->id.'">';
		$this->final.=$this->headerRow;
		$this->final.=$this->rows;
		$this->final.='</table>';
		
		return $this->final;
	}
	
	function generarEncabezado(){
		$this->headerRow='<thead>';
		if($this->titulo){
			$this->headerRow.='<tr><td id="'.$this->id.'_titulo" colspan="'.$this->cantCols.'">'.html($this->titulo, true).'</td></tr>';
		}
		if($this->mostrarPaginacion){
			$this->headerRow.='<tr><td id="'.$this->id.'_paginacion" colspan="'.$this->cantCols.'">Items '.$this->init.' a '.$this->fin.' de '.$this->recordSetTotal.'</td></tr>';
		}
		$this->headerRow.='<tr>';
		foreach($this->recordSetCols as $item){
			$this->headerRow.='<td>'.html($item['titulo'], true).'</td>';
		}
		foreach($this->buttons as $boton){
			$this->headerRow.='<td>&nbsp;</td>';
		}
		$this->headerRow.='</tr></thead>';
	}
	
	function generarCuerpo(){
		$this->rows='<tbody>';
		foreach($this->recordSet as $fila){
			$this->rows.='<tr>';
			foreach($this->recordSetCols as $col){
				if(isset($col['custom'])){
					$this->rows.='<td '.$col['custom'].'>'.html($fila[$col['campo']],true).'</td>';
				}
				else{
					$this->rows.='<td>'.html($fila[$col['campo']],true).'</td>';
				}
			}
			foreach($this->buttons as $boton){
				if(isset($boton['custom'])){
					$this->rows.='<td '.$boton['custom'].'>';
				}
				else{
					$this->rows.='<td>';
				}
				
				$contenido=$this->armarBoton($boton,$fila);
				
				$this->rows.=$contenido.'</td>';
			}
			$this->rows.='</tr>'."\r\n";
		}
		$this->rows.='</tbody>';
		if($this->mostrarPaginacion){
			$this->rows.='<tr id="'.$this->id.'_paginacion_baja"><td colspan="'.$this->cantCols.'"><a href="'.$this->rutaPrimero.'">&lt;&lt;</a><a href="'.$this->rutaAnterior.'">&lt;</a><a href="'.$this->rutaProximo.'">&gt;</a><a href="'.$this->rutaUltimo.'">&gt;&gt;</a></td></tr>';
		}
	}
	
	function generarMenuPaginacion(){
		$this->fin=$this->init+$this->recordSetLengh;
		$this->anterior=false;
		$this->proximo=false;
		$this->rutaAnterior='#';
		$this->rutaProximo='#';
		
		if(ereg('\?',$this->source)){
			$union='&';
		}
		else{
			$union='?';
		}
		$this->rutaPrimero=$this->source.$union.$this->varInit.'=0';
		$this->rutaUltimo=$this->source.$union.$this->varInit.'='.(floor($this->recordSetTotal/$this->recordSetLengh)*$this->recordSetLengh);
		if($this->recordSetTotal>$this->init+$this->recordSetLengh){
			$this->proximo=$this->init+$this->recordSetLengh;
			$this->rutaProximo=$this->source.$union.$this->varInit.'='.$this->proximo;
		}
		if($this->init-$this->recordSetLengh>=0){
			$this->anterior=$this->init-$this->recordSetLengh;
			$this->rutaAnterior=$this->source.$union.$this->varInit.'='.$this->anterior;
		}
		
		if($this->codificarURLs){
			$this->rutaPrimero=$this->codeURL($this->rutaPrimero);
			$this->rutaUltimo=$this->codeURL($this->rutaUltimo);
			$this->rutaProximo=$this->codeURL($this->rutaProximo);
			$this->rutaAnterior=$this->codeURL($this->rutaAnterior);
		}
	}
	
	function armarBoton($boton,$data){
		if(isset($boton['contenido'])){
			$contenido=$boton['contenido'];
		}
		if(isset($boton['opciones'])){
			$value=$data[$boton['nombre']];
			$contenido=$boton['opciones'][$value];
		}
		if(isset($boton['rutas'])){
			foreach($boton['rutas'] as $n => $url){
				$url=$this->reemplazarClaves($url,$data);
				$url=$this->codeURL($url);
				$contenido=str_replace('#RUTA'.$n.'#',$url,$contenido);
			}
		}
		$contenido=$this->reemplazarClaves($contenido,$data);
		return $contenido;
	}
	
	function reemplazarClaves($contenido,$data){
		$contenido=str_replace('#ID#',$data[$this->recordSetKey],$contenido);
		$contenido=str_replace('#KEY#',$this->recordSetKey,$contenido);
		foreach($data as $var => $item){
			$contenido=str_replace('#'.$var.'#',$item,$contenido);
		}
		return $contenido;
	}
	
	function codeURL($url){
		if(ereg('\?',$url)){
			$partes=explode('?',$url);
			$archivo=$partes[0].'?';
			return $archivo.encodeURL($partes[1],true);
		}
		else{
			return $url;
		}
	}
	

	
}
?>