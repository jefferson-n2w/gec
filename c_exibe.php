<?php
	
	if(($dados=$base->Econsulta('campeonatos', '*', sprintf("usuario='%s' AND id=%s", $_SESSION['logDados']['controle'], $_GET['camp'])))!=0){
		
	}else{
		include('404.php');
		exit;
	}
	
?>
<script>
	$(document).ready(function(){
		ctitulo()
		
		
		
		$('.conteudo .tab-linha').click(function(){			
			location.href='?link=campeonatos&camp='+$(this).attr('id')
			return false
		})
		
		
		
	})
</script>
<div class="conteudo">    
    <h1><?php echo isset($_GET['final']) ? 'GRANDE FINAL '.$dados[0]['nome'] : $dados[0]['nome'];?></h1>    
    
    <?php
		if(!isset($_GET['final'])){
			include('jogo.php');
		}else{
			include('final.php');
		}
		
		include('classificacao.php');
		include('jogos.php');
		include('artilheiros.php');
	?>

	    
</div>