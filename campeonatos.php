<?php

require_once('cabecalho.php');

if(isset($_POST['nome'])){
	$base->dorme(1);
	extract($_POST);
	
	$nome=utf8_decode($nome);
	$times=utf8_decode($times);
	$j_ida=utf8_decode($j_ida);
	//$j_volta=utf8_decode($j_volta);
	$jogos;
	
	if(($err=f_basicas::insert('campeonatos', 'usuario, nome, times, jogos, rodada, status, data_criacao, data_inicio', sprintf("'%s', '%s', '%s', %s, 1, -1, '%s', '%s'", $_SESSION['logDados']['controle'], $nome, $times, $jogos, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'))))==1){	

		$camp_id=(int) f_basicas::insertID();
		$times_array=explode(',', $times);
		
		$errosT=array();
		
		for($i=0; $i<count($times_array);$i++){
			$c_campos='campeonato, time';
			$c_valores=sprintf("%s, '%s'", $camp_id, trim(ucfirst($times_array[$i])));		
	
			if(($errCC=f_basicas::insert('campeonatos_classificacao', $c_campos, $c_valores))!=1){
				$errosT[]=$errCC;
			}
			
		}

		$jogos=explode('##', $j_ida);
		
		if(isset($j_volta)){
			$j_volta=explode('##', $j_volta);
			$jogos=array_merge($jogos, $j_volta);
		}
		
		$y=0;
		
		for($i=0;$i<count($jogos);$i++){
			if($jogos[$i]!=''){
				$t=explode("&&", $jogos[$i]);
				$t1=$t[0];
				$t2=$t[1];
				
				if(($t1!='')&&($t2!='')){
					$st=!$y ? 1 : 0;
					$campos='campeonato, partida, time1, time2, status';
					$valores=sprintf("%s, %s, '%s', '%s', %s", $camp_id, $i, $t1, $t2, $st);
					if(($errCC=f_basicas::insert('campeonatos_jogos', $campos, $valores))!=1){
						$errosT[]=$errCC;
					}else{
						$y++;
					}
				}
			}
		}
		
		
		if(count($errosT)>0){
			print_r($errosT);exit;
		}
		
		if(($errCCup=f_basicas::update('campeonatos', 'status=0', $camp_id))!=1){
			echo 'Ops! '.$errCCup;exit;
		}
		
		
		
		$red_url=explode("/", $base->URLend());
		unset($red_url[count($red_url)-1]);
		$red_url=join('/', $red_url);
		$red_url.=sprintf('/?link=campeonatos&camp=%s', $camp_id);
						
		unset($_SESSION['campeonato']);
		
		echo 'sucesso::'.$red_url;
		
		exit;	
	}
	
	echo $err;
	exit;
}


	include('c_menu.php');

	if(isset($_GET['camp'])){
		include('c_exibe.php');
	}else if(isset($_GET['sc1']) && $_GET['sc1']=='novo'){
		include('c_novo.php');
	}else{
		include('c_lista.php');
	}
		

?>