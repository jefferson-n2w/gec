<?php

require_once('cabecalho.php');


$dados=$base->Econsulta('campeonatos_jogos', '*', sprintf("campeonato='%s' ORDER BY id ASC", $_GET['camp']));

$resultados='';
foreach($dados as $a){	
	$g1=$a['gols_t1'];
	$g2=$a['gols_t2'];
	$t1=$a['time1'];
	$t2=$a['time2'];
	
	if($a['status']==2){
		if($g1>$g2){
			$t1=sprintf('<strong>%s</strong>', $t1);
		}else if($g1<$g2){
			$t2=sprintf('<strong>%s</strong>', $t2);
		}
		$r=sprintf('<li class="jj"><div class="cc">%s</div><div class="vs">%s</div><div class="vs">vs</div><div class="vs">%s</div><div class="cc">%s</div></li>', $t1, $g1, $g2, $t2);
	}else if($a['status']==1){
		$r=sprintf('<li class="ea"><div class="cc">%s</div><div class="vs">vs</div><div class="cc">%s</div></li>', $t1, $t2);
	}else if($a['status']>=3){
		if($g1>$g2){
			$t1=sprintf('<strong>%s</strong> <input type="button" id="ic_ouro"/>', $t1);
		}else if($g1<$g2){
			$t2=sprintf('<strong>%s</strong> <input type="button" id="ic_ouro"/>', $t2);
		}
		$r=sprintf('<li><div class="fn">%s</div><div class="vs">%s</div><div class="vs">vs</div><div class="vs">%s</div><div class="fn">%s</div></li>', $t1, $g1, $g2, $t2);
	}else{
		$r=sprintf('<li class="na"><div class="cc">%s</div><div class="vs">vs</div><div class="cc">%s</div></li>', $t1, $t2);
	}
	$resultados.=$r;
}

$resultados=sprintf('<ol>%s</ol>', $resultados);



?>

<div class="inline janela jogos m-top m-l30">
    <div class="pad-10">
    	<h2>Jogos</h2>
        <?php echo $resultados;?>
    </div>
</div>