<?php

require_once('cabecalho.php');

if(($artilharia=$base->Econsulta('campeonatos_jogos', 'gols', "gols!='' AND campeonato=".$_GET['camp']))!=0){

	$artilheiros='';
	
	for($i=0; $i<count($artilharia); $i++){
		$artilheiros.=$artilheiros!='' ? '##' : '';
		$artilheiros.=$artilharia[$i]['gols'];
	}
		if(preg_match('/##/', $artilheiros)==1){
			$art_=explode('##', $artilheiros);

			$a_v=array_count_values($art_);
			$art_=array_unique($art_);
	
			$ng=array();
			foreach($art_ as $at){
				$ng[]=$a_v[$at].'@'.$at;
			}
			rsort($ng);
			$w=0;
			$checaGOLS='';
			$art='';
			foreach($ng as $at){
				
				$w++;
				
				$bc=explode('@', $at);
				if($checaGOLS!='' && $checaGOLS==$bc[0]){
					$w-=1;
				}				
				$checaGOLS=$bc[0];
				
				$e=explode('-', $bc[1]);
				$j=trim($e[0]);
				$n=trim($e[1]);
				$art.=sprintf('<tr class="linha">
							<td>%s</td>
							<td>%s</td>
							<td>%s</td>							
							<td>%s</td>
						  </tr>', $w, strtoupper($j), $n, $bc[0]);
			}
			
			//$art='<tr class="linha">'.$art.'</tr>';
		}else{
			
			$e=explode('-', $artilharia[0]['gols']);
			$j=trim($e[0]);
			$c=trim($e[1]);
			
			$art=sprintf('<tr class="linha">
							<td>1</td>
							<td>%s</td>
							<td>%s</td>							
							<td>1</td>
						  </tr>', strtoupper($j), $c);
		}
}else{
	$art='Nenhum jogador marcou gol.';
}

if(isset($_POST['artilharia'])){
	echo $art;exit;
}



?>

<div class="inline janela artilheiros m-top m-l30">
    <div class="pad-10">
    	<h2>Artilharia</h2>
		<table class="tabela" width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr class="titulo">
            <td width="11%"><div class="pad-10">P</div></td>
            <td width="67%"><div class="pad-10">JOGADOR</div></td>
            <td width="11%"><div class="pad-10">N&ordm;</div></td>            
            <td width="11%">G</td>
          </tr>          
          <?php echo $art;?>
        </table>

    </div>
</div>