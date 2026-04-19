<?php

require_once('cabecalho.php');


$dados=$base->Econsulta('campeonatos_classificacao', '*', sprintf("campeonato='%s' ORDER BY pontos DESC, g_saldo DESC, g_marcados DESC", $_GET['camp']));

$w=0;
$classificacao='';

foreach($dados as $ab){	
	$w++;

	$time=ucfirst($ab['time']);
	$pontos=$base->zeros($ab['pontos'], 2, 0);
	$vitorias=$base->zeros($ab['vitorias'], 2, 0);
	$empates=$base->zeros($ab['empates'], 2, 0);
	$derrotas=$base->zeros($ab['derrotas'], 2, 0);
	$gm=$base->zeros($ab['g_marcados'], 2, 0);
	$gs=$base->zeros($ab['g_sofridos'], 2, 0);
	$sg=$base->zeros($ab['g_saldo'], 2, 0);
	$jogos=$ab['jogos'];
	$titulo=sprintf('%s, esta em %s&ordm; lugar com %s jogos.', $time, $w, $jogos);
	
	$classificacao.=sprintf('<tr class="linha" title="%s"><td>%s&ordm;</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td><td>%s</td></tr>', $titulo, $w, $time, $pontos, $vitorias, $empates, $derrotas, $gm, $gs, $sg);
}



?>

<div class="inline janela classificacao m-top">
    <div class="pad-10">
    	<table class="tabela" width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr class="titulo">
            <td width="8.560875%"><div class="pad-10">C</div></td>
            <td width="31.513%"><div class="pad-10">TIME</div></td>
            <td width="8.560875%"><div class="pad-10">P</div></td>
            <td width="8.560875%"><div class="pad-10">V</div></td>
            <td width="8.560875%"><div class="pad-10">E</div></td>
            <td width="8.560875%"><div class="pad-10">D</div></td>
            <td width="8.560875%"><div class="pad-10">GM</div></td>
            <td width="8.560875%"><div class="pad-10">GS</div></td>
            <td width="8.560875%"><div class="pad-10">SG</div></td>
          </tr>
          <?php echo $classificacao;?>
        </table>
    </div>
</div>