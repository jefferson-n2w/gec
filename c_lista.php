<?php
	if(($dados=f_basicas::Econsulta('campeonatos', '*', sprintf("usuario='%s' AND status>-1 ORDER BY status ASC", $_SESSION['logDados']['controle'])))!=0){
		
		if(!isset($campeonato)){
			include('../classes/campeonato.php');
		}
		
		$linhas='';
		$campeao='';
		for($i=0; $i<count($dados); $i++){

			if($dados[$i]['status']==1){
				$campeao=f_basicas::Econsulta('campeonatos_classificacao', 'id, time', sprintf("campeonato=%s AND status=1", $dados[$i]['id'])); 
				$campeao=$campeao[0]['time'];
				$campeao=' Campe&atilde;o: '.strtoupper($campeao);
			}
		
			/*$linhas.=sprintf('<tr id="%s" class="tab-linha"><td>%s</td>
								<td>%s</td>
								<td class="t-center">%s</td>
								<td class="t-center">%s</td>
								<td>%s</td>								
								<td>%s%s</td></tr>', $dados[$i]['id'], $dados[$i]['nome'], $dados[$i]['times'], $dados[$i]['jogos'], $dados[$i]['rodada'], $base->formatadata($dados[$i]['data_inicio'], 'd/m/Y H:i'), $campeonato->status($dados[$i]['status']), $campeao);*/
			$linhas.=sprintf('<div id="%s" class="inline janela c-item">
								<p><strong>Campeonato:</strong> %s</p>
								<p><strong>Times:</strong> %s</p>
								<p><strong>Jogos:</strong> %s</p>
								<p><strong>Jogo atual:</strong> %s</p>
								<p><strong>Data:</strong> %s</p>								
								<p><strong>status:</strong> %s%s</p></div>', $dados[$i]['id'], $dados[$i]['nome'], $dados[$i]['times'], $dados[$i]['jogos'], $dados[$i]['rodada'], $base->formatadata($dados[$i]['data_inicio'], 'd/m/Y H:i'), $campeonato->status($dados[$i]['status']), $campeao);
		}
		$conteudo=$linhas;
		/*$conteudo='<table class="tabela" width="100%" border="0" cellspacing="0" cellpadding="0">
					  <tr class="tab-titulo">
						<td width="20%">TITULO</td>
						<td width="30%">TIMES</td>
						<td class="t-center" width="10%">JOGOS</td>
						<td class="t-center" width="10%">JOGO</td>
						<td width="15%">DATA CRIA&Ccedil;&Atilde;O</td>
						<td width="15%">STATUS</td>
					  </tr>
					  '.$linhas.'
					</table>';*/
		
	}else{
		//$conteudo='<p>Nenhum campeonato cadastrado.</p>';
		echo '<script>location.href="?link=campeonatos&sc1=novo";</script>';
		exit;
	}
?>
<script>
	$(document).ready(function(){
		ctitulo()
		
		
		
		/*$('.conteudo .tab-linha').click(function(){			
			location.href='?link=campeonatos&camp='+$(this).attr('id')
			return false
		})*/
		
		$('.conteudo').on('click', '.c-item', function(e){
			
			$('.load').html(carregando).fadeIn(0)
			url='?link=campeonatos&camp='+$(this).attr('id')
			if(e.ctrlKey==true){
				window.open(url, '_blank')
			}else{
				location.href=url
			}

		})
		
		
		
	})
</script>
<div class="conteudo">    
    <!--<h1>CAMPEONATOS</h1>-->
    <?php echo $conteudo;?>
    <!--<div class="janela">
    	
        <?php echo $conteudo;?>

    </div>-->
	    
</div>