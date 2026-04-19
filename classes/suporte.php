<?php
class suporte{
	var $cnnN2W;
	
	function status($c=false){
		if($c===false){
			return false;
		}
		
		switch($c){
			case 0;
				$b='em andamento';
			break;		
			
			case 2;
				$b='terminado';
			break;	
		}
		
		return $b;
	}
}
if(!$base){
	session_start();
	header("Content-Type: text/html; charset=ISO-8859-1", true);
	include("../Connections/cnnN2W.php");
}
$suporte=new suporte();
$suporte->cnnN2W=$base->cnnN2W;
?>