<?php
class ODBCmanager{
	
	/*Propiedades Privadas*/
	var $conn;
	
	/*Propiedades Publicas*/
	
	
	function ODBCmanager($conn){
		$this->conn=$conn;
	}
	
	function queryToArray($sql){
		$array=array();
		$rs=$this->conn->Execute($sql);
		if($rs===false){
			echo "<strong>ERROR DE SQL: </strong>".$sql.'<br>';
			echo $this->conn->ErrorMsg();
			echo '<br>';
			if(function_exists('debug_backtrace')){
				echo "<div style=\"text-align:left;\"><strong>SEGUIMIENTO DEL ERROR: </strong>";
				echo '<pre>';
				print_r(debug_backtrace());
				echo '</pre></div>';
			}
			echo 'Terminación del programa<br>-------------------------------------------------------------------';
			exit();
		}
		if($rs->RecordCount() > 0){
			while(!$rs->EOF){
				$array[]=$rs->fields;
				$rs->MoveNext();
			}
		}
		$rs->Close();
		return $array;
	}
	
	function querySimple($sql){
		$rs=$this->conn->Execute($sql);
		//$rs->Close();
	}
	
	function insertSql($sql){
		$this->conn->Execute($sql);
		$last_id = $this->conn->Insert_ID();
		return $last_id;
	}
	
}
?>