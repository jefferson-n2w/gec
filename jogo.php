<?php

require_once('cabecalho.php');











if(isset($_POST['pid'])){
	
	if(!isset($campeonato)){
		include("../classes/campeonato.php");
	}
	
	$base->dorme(1);
	
	extract($_POST);
	$t1=utf8_decode($t1);
	$t2=utf8_decode($t2);
	if($base->update('campeonatos_jogos', sprintf("gols_t1=%s, gols_t2=%s, status=2, data_termino='%s'", $g1, $g2, date('Y-m-d H:i:s')), $pid)==1){
		if($base->update('campeonatos_jogos', "status=1, data_inicio='".date('Y-m-d H:i:s')."'", $pid+1)==1){			
			if(($campeonato->up_classificacao($cid, $t1, $g1, $g2)==1)&&($campeonato->up_classificacao($cid, $t2, $g2, $g1)==1)){
				$rodada=$base->Econsulta('campeonatos', 'id, rodada', "id=".$cid);
				$base->update('campeonatos', "rodada=".($rodada[0]['rodada']+1), $cid);
								
				echo 1;
			}else{
				echo 0;
			}

		}
	}else{
		echo 0;
	}exit;
}














if(isset($_POST['jogador'])){
	
	$base->dorme(1);
	//extract($_POST);
	
	$_POST['time']=utf8_decode($_POST['time']);
	$_POST['jogador']=utf8_decode($_POST['jogador']);
		
	if($base->Econsulta('campeonatos_times', 'id', sprintf("time='%s' AND jogador='%s'", $_POST['time'], $_POST['jogador']))==0){
		$base->insert('campeonatos_times', 'time, jogador, numero, data', sprintf("'%s', '%s', '%s', '%s'", $_POST['time'], $_POST['jogador'], $_POST['numero'], date('Y-m-d H:i:s')));		
	}
		

	$cj_d=$base->Econsulta('campeonatos_jogos', 'id, gols, '.$_SESSION['jogo']['gt'], sprintf('campeonato=%s AND (status=1 OR status=3)', $_SESSION['jogo']['camp']));	

		
	$gols=$cj_d[0]['gols'];
	$gols.=$gols!='' ? '##' : '';
	$gols.=sprintf('%s - %s', $_POST['jogador'], $_POST['numero']);
		
	$base->update('campeonatos_jogos', sprintf("gols='%s', %s=%s", $gols, $_SESSION['jogo']['gt'], $cj_d[0][$_SESSION['jogo']['gt']]+1), $cj_d[0]['id']);
	
	unset($_SESSION['jogo']);
	
	echo 1;exit;
}


if(isset($_POST['time'])){
	$base->dorme(1);
	//extract($_POST);
	
	$d='';
	if(($dados=$base->Econsulta('campeonatos_times', 'jogador, numero', sprintf("time='%s' AND jogador!=''", utf8_decode($_POST['time']))))!=0){
	
		foreach($dados as $a){
			$d.=sprintf('<li><div>%s - %s</div></li>', $a['numero'], $a['jogador']);
		}
		
		$d='<ul>'.$d.'</ul>';
	}else{
		$d='';
	}

	$_SESSION['jogo']['gt']=$_POST['gt'];
	$_SESSION['jogo']['camp']=$_POST['camp'];

	printf('%s<div class="jogadores">%s</div>', strtr(file_get_contents('gol_jogador.html'), array('{C}'=>$_POST['camp'], '{TIME}'=>utf8_decode($_POST['time']))), $d);
	
	exit;
}








if((($dados=$base->Econsulta('campeonatos_jogos', 'partida, time1, time2, gols_t1, gols_t2, id, status', sprintf("campeonato=%s AND (status=1 OR status=3 OR status=4)", $_GET['camp'])))==0)&&
		($base->Econsulta('campeonatos_jogos', 'partida', sprintf('campeonato=%s ORDER BY partida DESC LIMIT 1', $_GET['camp']))!=0)){

	include('../classes/campeonato.php');
	
	if(($uPartida=$campeonato->uPartidas($_GET['camp']))!==false){
	
		$dados_class=$base->Econsulta('campeonatos_classificacao', 'time', sprintf("campeonato=%s ORDER BY pontos DESC, g_saldo DESC, g_marcados DESC LIMIT 2", $_GET['camp']));			
		
		$fc='campeonato, partida, time1, time2, status, data_inicio';
		$fv=sprintf("%s, %s, '%s', '%s', 3, '%s'", $_GET['camp'], $uPartida+1, $dados_class[0]['time'], $dados_class[1]['time'], date('Y-m-d H:i:s'));
		$base->insert('campeonatos_jogos', $fc, $fv);
		
		
		
		echo '<script>location.href=location+"&final"</script>';exit;
	
	}
}


if((isset($_GET['final'])==false)&&($dados[0]['status']>=3)){
	echo '<script>location.href=location+"&final"</script>';exit;
}


//print_r($dados);exit;
?>
<script>














	function proximo(){
		cid=<?php echo $_GET['camp'];?>
		
		pid=<?php echo $dados[0]['id'];?>
		
		t1="<?php echo $dados[0]['time1'];?>"
		t2="<?php echo $dados[0]['time2'];?>"
		g1=$('.t-1 input[name="gol"]').val()
		g2=$('.t-2 input[name="gol"]').val()
		$('.load').html(carregando).fadeIn(0)
		$.post("jogo.php", {cid:cid, pid:pid, t1:t1, t2:t2, g1:g1, g2:g2}, function(e){
			if(e==1){
				location.reload(true)
			}else{
				console.log(e)	
				$('.load').fadeOut(0)
			}
		})
	}












	$(document).ready(function(){
		$('.jogo .b-mais').click(function(){
			
			campo=$(this).parent().find('input[name="gol"]')
			
			t1='<?php echo $dados[0]['time1'];?>'
			t2='<?php echo $dados[0]['time2'];?>'
			
			t=$(this).parent().parent().attr('class')
			if(t=='inline t-1'){
				gt='gols_t1'
				time=t1
			}else{
				gt='gols_t2'
				time=t2
			}
			$('.load').html(carregando).fadeIn(0)
			$('#proximo').fadeOut(0)
			$('.jogo').load('jogo.php', {time:time, gt:gt, camp:<?php echo $_GET['camp'];?>}, function(){
				$('.load').fadeOut(0)
			})
		})
		
		
		
		
		$('#proximo').click(function(){
			proximo()
		})
	})
</script>
<div class="janela jogo">
    
    <div class="inline t-1">
        <h2 class="inline"><?php echo $dados[0]['time1'];?></h2>
        <div class="inline campo contador">
            <input type="text" name="gol" value="<?php echo $dados[0]['gols_t1'];?>" readonly="readonly"/>
            <div class="b-mais">+</div>
        </div>
    </div>
    <div class="inline vs">vs</div>
    <div class="inline t-2">        	
        <div class="inline campo contador">
            <input type="text" name="gol" value="<?php echo $dados[0]['gols_t2'];?>" readonly="readonly"/>
            <div class="b-mais">+</div>
        </div>
        <h2 class="inline"><?php echo $dados[0]['time2'];?></h2>
    </div>

</div>

<div id="proximo" class="botao m-top"><div>PROXIMO JOGO</div></div>
