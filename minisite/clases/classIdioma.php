<?
class Idioma{
	
	var $aIdiomas;
	
	/*
	* Constructor
	* 
	*
	*/
	function Idioma(){
		
		@session_start();
		$this->aIdiomas=array(1=>'es.php',2=>'en.php');
		
		if(isset($_GET['idioma'])){
			$_SESSION['CONTROL']['IDIOMA']=$_GET['idioma'];
			$_SESSION['sess_idioma_diccionario']=$this->aIdiomas[$_GET['idioma']];
			$_SESSION['sess_idioma']=$_GET['idioma'];
		}
		if(!isset($_SESSION['CONTROL']['IDIOMA'])){
			$_SESSION['CONTROL']['IDIOMA']=1;
			$_SESSION['sess_idioma']=1;
			$_SESSION['sess_idioma_diccionario']=$this->aIdiomas[1];
		}
		
		
	}
	
	function getIdioma(){
		return $_SESSION['CONTROL']['IDIOMA'];
	}

	function setIdioma($idioma){
		$_SESSION['CONTROL']['IDIOMA']=$idioma;
		$_SESSION['sess_idioma_diccionario']=$this->aIdiomas[$idioma];
		$_SESSION['sess_idioma']=$idioma;
	}
	
}

?>