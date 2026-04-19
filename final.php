<?php

require_once('cabecalho.php');


















if(isset($_POST['pid'])){
	
	$base->dorme(1);
	
	extract($_POST);
	$t1=utf8_decode($t1);
	$t2=utf8_decode($t2);
	
	if($base->update('campeonatos_jogos', sprintf("gols_t1=%s, gols_t2=%s, status=4, data_termino='%s'", $g1, $g2, date('Y-m-d H:i:s')), $pid)==1){

		$base->update('campeonatos', 'status=1', $camp);
		
		$chanps=$g1>$g2 ? $t1 : $t2;
		$cp=$base->Econsulta('campeonatos_classificacao', 'id', sprintf("campeonato=%s AND time='%s'", $camp, $chanps));
		$base->update('campeonatos_classificacao', 'status=1', $cp[0]['id']);
		
		$base->update('campeonatos', sprintf("data_termino='%s'", date('Y-m-d H:i:s')), $camp);
		
		echo 1;
	}else{
		echo 'Falha, tente novamente.';
	}
	exit;
}




















if(($dados=$base->Econsulta('campeonatos_jogos', 'time1, time2, gols_t1, gols_t2, id, partida, status', sprintf("campeonato=%s AND status>2", $_GET['camp'])))==0){
	include('404.php');exit;
}



?>
<script>














	function campeao(){
		camp=<?php echo $_GET['camp'];?>
			
		pid=<?php echo $dados[0]['id'];?>
		
		t1="<?php echo $dados[0]['time1'];?>"
		t2="<?php echo $dados[0]['time2'];?>"
		g1=$('.t-1 input[name="gol"]').val()
		g2=$('.t-2 input[name="gol"]').val()
		
		$(this).parent().html(carregando)
		$('.load').html(carregando).fadeIn(0)
		$.post("final.php", {camp:<?php echo $_GET['camp'];?>, pid:pid, t1:t1, t2:t2, g1:g1, g2:g2}, function(e){
			if(e==1){
				location.reload(true)
			}else{
				$('.load').html(carregando).fadeOut(0)
				console.log(e)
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
			$('#proximo-final').fadeOut(0)
			$('.jogo').load('jogo.php', {time:time, gt:gt, camp:<?php echo $_GET['camp'];?>}, function(){
				$('.load').fadeOut(0)
			})
		})
		
		
		
		
		c=0		
		chec_=setInterval(function(){						
			
						
			if($('.t-1 input[name="gol"]').val()!=$('.t-2 input[name="gol"]').val()){
				
				if(c==0){
					$('#proximo-final').css('backgroundColor', '#8bb224')
					
					$('#proximo-final').on({
						mouseenter:function(){
							$(this).css('cursor', 'pointer')
							$('#proximo-final').css('backgroundColor', '#a6d232')
						},
						mouseleave:function(){
							$(this).css('cursor', 'default')
							$('#proximo-final').css('backgroundColor', '#8bb224')						
						},
						
						mousedown:function(){
							$('#proximo-final').css('backgroundColor', '#6c9209')
						},
						mouseup:function(){
							$('#proximo-final').css('backgroundColor', '#8bb224')							
						},
						click:function(){
							campeao()
							clearInterval(chec_)
							return false							
						}
					})					
					
					c=1
				}
			}else{
				if(c==1){
					$('#proximo-final').css('backgroundColor', '#e3e3e3')					
					$('#proximo-final').off()
					c=0
				}
			}
			
			
			
			
			///////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////
			
			
			
		},100)
	})
</script>
<?php if($dados[0]['status']==3){?>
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
<div id="proximo-final" class="botao m-top"><div>FINALIZAR CAMPEONATO</div></div>

<?php }else{
	
	if($dados[0]['gols_t1']>$dados[0]['gols_t2']){
		$t1='<strong>CAMPE&Atilde;O '.$dados[0]['time1'].'</strong>';
		$t2=$dados[0]['time2'];
	}else{
		$t2='<strong>CAMPE&Atilde;O '.$dados[0]['time2'].'</strong>';
		$t1=$dados[0]['time1'];
	}
	
?>
<div class="janela jogo">
    
    <div class="inline t1">
        <h2 class="inline"><?php echo $t1;?></h2>
        <div class="inline campo">
            <input type="text" name="gol" value="<?php echo $dados[0]['gols_t1'];?>" readonly="readonly"/>
        </div>
    </div>
    <div class="inline vs">vs</div>
    <div class="inline t2">        	
        <div class="inline campo">
            <input type="text" name="gol" value="<?php echo $dados[0]['gols_t2'];?>" readonly="readonly"/>
        </div>
        <h2 class="inline"><?php echo $t2;?></h2>
    </div>

</div>

<?php }?>
