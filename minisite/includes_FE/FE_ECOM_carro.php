<?php
class carro
{
	var $carro = array();
	var $cantItems = 0;
	
	function carro(){
		if(isset($_SESSION['sess_carro']) && is_array($_SESSION['sess_carro'])){
			$this->carro = $_SESSION['sess_carro'];
			if(!isset($this->carro['moneda']) || empty($this->carro['moneda'])){
				$this->carro['moneda'] = "$";
			}
		}else{
			$this->carro['items'] = array();
			$this->carro['moneda'] = "$";
		}
		$this->cantItems = count($this->carro['items']);
	}
	
	
	//////////////////////////////////////////////////////////////////////////
	// agregar un item al carrito
	//////////////////////////////////////////////////////////////////////////
	function agregar_item($param=array()){
		
		$agregado = false;
		reset($this->carro);
		
		if(!isset($param['unico']) || empty($param['unico'])){ 
		/// si el item existe, solo aumentar la cantidad
		/// no crear nuevo item
		
			while(list($i,$v)=each($this->carro['items'])){

				if (isset($param['ID']) && isset($this->carro['items'][$i]['ID']) && $this->carro['items'][$i]['ID'] == $param['ID']){
				
					if(!empty($param['cantidad'])){
						$this->carro['items'][$i]['cantidad'] += $param['cantidad'];
					}else{
						$this->carro['items'][$i]['cantidad'] += 1;
					}
					$agregado = true;
				}
			}
		} // fin si no es unico
		
		if(!$agregado){
		$ca = count($this->carro['items']);
			if(!empty($param['cantidad'])){
				$this->carro['items'][$ca]['cantidad'] = $param['cantidad'];
			}else{
				$this->carro['items'][$ca]['cantidad'] = 1;
			}
			
			$this->carro['items'][$ca]['ID'] = isset($param['ID']) ? $param['ID'] : "";
			$this->carro['items'][$ca]['nombre'] = isset($param['nombre']) ? $param['nombre'] : "";
			$this->carro['items'][$ca]['punitario'] = isset($param['punitario']) ? $param['punitario'] : 0;
			if(isset($param['moneda']) && !empty($param['moneda'])){
				$this->carro['moneda'] = $param['moneda'];
			}
			//$this->carro[$ca]['moneda'] = isset($param['moneda']) ? $param['moneda'] : "$";

			
		}
		$this->cantItems = count($this->carro['items']);
		$_SESSION['sess_carro'] = $this->carro;
		
	}
	
	
	
	//////////////////////////////////////////////////////////////////////////
	// editar un item al carrito
	//////////////////////////////////////////////////////////////////////////
	function editar_item($param=array()){
		
		while(list($i,$v) = each($this->carro)){
			if (isset($param['ID']) && $this->carro['items'][$i]['ID'] == $param['ID']){
				
				if(!empty($param['cantidad'])){
					$this->carro['items'][$i]['cantidad'] = $param['cantidad'];
				}else{
					$this->carro['items'][$i]['cantidad'] = 1;
				}

				$this->carro['items'][$ca]['ID'] = isset($param['ID']) ? $param['ID'] : "";
				$this->carro['items'][$ca]['nombre'] = isset($param['nombre']) ? $param['nombre'] : "";
				$this->carro['items'][$ca]['punitario'] = isset($param['punitario']) ? $param['punitario'] : 0;
				//$this->carro[$ca]['moneda'] = isset($param['moneda']) ? $param['moneda'] : "$";


			}
		}
		$this->cantItems = count($this->carro['items']);
		$_SESSION['sess_carro'] = $this->carro;
		
	}
	
	
	
	//////////////////////////////////////////////////////////////////////////
	// eliminar uno del item dado
	//////////////////////////////////////////////////////////////////////////
	function borrar_uno($ID=0){
		
		if ($this->carro['items'][$ID]['cantidad'] <= 1){
			array_splice ($this->carro['items'], $ID, 1);
		}else{
			$this->carro['items'][$ID]['cantidad']--;
		}

		$this->cantItems = count($this->carro['items']);
		$_SESSION['sess_carro'] = $this->carro;
		
	}
	
	
	//////////////////////////////////////////////////////////////////////////
	// eliminar todos del item dado
	//////////////////////////////////////////////////////////////////////////
	function borrar_todos($ID=0){
		
		array_splice ($this->carro['items'], $ID, 1);

		$this->cantItems = count($this->carro['items']);
		$_SESSION['sess_carro'] = $this->carro;
		
	}
	
	//////////////////////////////////////////////////////////////////////////
	// vaciar el carro
	//////////////////////////////////////////////////////////////////////////
	function vaciar(){
		
		array_splice ($this->carro['items'], 0);

		$this->cantItems = 0;
		//$_SESSION['sess_carro'] = array();
		unset($_SESSION['sess_carro']);
		
	}
	
	
	
	//////////////////////////////////////////////////////////////////////////
	// obtener la suma de precios de items del carrito
	//////////////////////////////////////////////////////////////////////////
	function get_monto(){
		
		$total = 0;
		while(list($i,$v) = each($this->carro['items'])){
				
				$subtot = $this->carro['items'][$i]['cantidad'] * $this->carro['items'][$i]['punitario'];
				$total += $subtot;
				
		}
		return number_format($total,2,".","");
		
	}
	
} // fin clase carro
?>