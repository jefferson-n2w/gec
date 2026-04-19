<?php
require_once('cabecalho.php');

if(!isset($_POST['nome'])){
	echo 'Falha!';exit;
}
	
	$base->dorme(1);
	extract($_POST);
	
	$_SESSION['campeonato']['nome']=$nome=utf8_decode($nome);
	$_SESSION['campeonato']['times']=$times=utf8_decode($times);
	$_SESSION['campeonato']['tempo']=$tempo;
	$_SESSION['campeonato']['volta']=$volta;
	
	
	$times_array=explode(',', $times);
	$times_total=count($times_array);
	
	$jogos=array();
	
	if(!isset($j_ida)){
		//Consultor logico GR
		
		for($i=0; $i<$times_total; $i++){						
			for($x=0; $x<$times_total; $x++){
				if($x!=$i){
					$t1=trim($times_array[$i]);
					$t2=trim($times_array[$x]);
					$jogo=array($t1, $t2);
					$xec_jogo=array($t2, $t1);
					
					if((count($jogos)==0) || ((in_array($jogo, $jogos)==false)&&(in_array($xec_jogo, $jogos)==false))){
						$jogos[]=$jogo;
					}
				}
			}
		}
		//
	}else{
		
		$j_ida=utf8_decode($j_ida);
		
		$jogos='';
		$je=explode('#', $j_ida);
		foreach($je as $j){
			if($j!=''){
				$jee=explode("&&", $j);
				$jogos[]=array($jee[0], $jee[1]);
			}
		}
	}

	shuffle($jogos);
	
	
	$jogos_ida=$jogos;
	$jogos_total=count($jogos);
	
	$jogos_ida_join='';	
	
	$jogos_volta_join='';
	$jvolta='';
	
	if($volta==1){
		$jvolta='<h2>Jogos de volta</h2><div><ol>';
		foreach($jogos as $b){
			$t1=$b[1];
			$t2=$b[0];
			$jogos_volta[]=array($t1, $t2);
			
			$jvolta.=sprintf('<li>%s vs %s</li>', $t1, $t2);
			$jogos_volta_join.=isset($jogos_volta_join) ? '##' : '';
			$jogos_volta_join.=sprintf('%s&&%s', $t1, $t2);
		}
		$jvolta.='</ol></div>';
		$jogos_total=$jogos_total*2;
	}
	
	$jida='<h2>Jogos de ida</h2><div><ol>';
	foreach($jogos_ida as $b){
		$t1=$b[0];
		$t2=$b[1];
		$jida.=sprintf('<li>%s vs %s</li>', $t1, $t2);
		$jogos_ida_join.='##';
		$jogos_ida_join.=sprintf('%s&&%s', $t1, $t2);
	}
	$jida.='</ol></div>';
	
	$duracao=$volta==1 ? (count($jogos_ida)*2)*$tempo : count($jogos_ida)*$tempo;
	$duracao+=15;

?>

<script>
	$(document).ready(function(){
				
		$('#atualizar').click(function(){
			j_ida='<?php echo $jogos_ida_join;?>'
			//console.log(j_ida)
			$('.principal .load').html(carregando).fadeIn(0)
			$('.conteudo').load("jogos_tabela.php", {nome:'<?php echo $nome;?>', times:'<?php echo $times;?>', j_ida:j_ida, tempo:<?php echo $tempo;?>, volta:<?php echo $volta;?>}, function(){
				$('.principal .load').fadeOut(0)
			})
		})
		
		$('#start').click(function(){
			j_ida='<?php echo $jogos_ida_join;?>'
			$(this).parent('.status').html('<small>aguarde...</small>')
			
			$('.principal .load').html(carregando).fadeIn(0)
			$.post("campeonatos.php", {nome:'<?php echo $nome;?>', times:'<?php echo $times;?>', jogos:<?php echo $jogos_total;?>, j_ida:j_ida<?php echo !$jogos_volta_join ? '' : ", j_volta:'".$jogos_volta_join."'";?>}, function(e){


				if(e.indexOf('sucesso::')!=-1){
					url=e.split('sucesso::')
					url=url[1]
					location.href=url
				}else{
					alert("Falha!")
					console.log(e)
				}
			})
		})
		
		$('#voltar').click(function(){
			location.reload(true)
		})
	
	})
</script>

<h1>JOGOS - <?php echo strtoupper($nome);?></h1>    
    
    <div class="janela m-jogos">
	    <?php
		echo $jida.$jvolta;
		printf(utf8_decode('<div class="texto-g m-top">*Duração minima aproximada %s minutos</div>'), $duracao);
		?>
    </div>
    
    <div id="voltar" class="botao voltar m-top"><div>VOLTAR</div></div>
    <div id="atualizar" class="botao atualizar m-top"><div>ATUALIZAR</div></div>
    <div id="start" class="botao start m-top"><div>INICIAR CAMPEONATO</div></div>