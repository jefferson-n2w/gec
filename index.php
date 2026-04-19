<?php 

if($_SERVER['QUERY_STRING']==''){
	header('Location: ?link=campeonatos');
	exit;
}

session_start();
header("Content-Type: text/html; charset=ISO-8859-1", true);
$tempo_inicial=microtime(true);

$Nsite="gec";
$Ntipo="ferramenta";
$Ntitulo=(isset($_GET['link']))||(isset($_GET['tag'])) ? '' : 'Bem vindo ao Gerador! - ';
$Ntitulo.='GeC';


if(!isset($_SESSION['logDados'])){
	include("classes/loginN2.php");exit;
}



if($_SERVER['HTTP_HOST']=='localhost'){
	$rootEnd='http://localhost/n2w/gec/';
}else if($_SERVER['HTTP_HOST']=='192.168.0.100'){
	$rootEnd='http://192.168.0.100/n2w/gec/';
}else{
	$rootEnd='https://n2w.com.br/gec/';
}

require_once("classes/cnnN2W.php");

if(($base->navegador('IE ')==1)&&(!$_COOKIE['navegador'])){
	header("Location: ../500.php");	exit;
}

?>
<html>
<head>
<link rel="shortcut icon" href="favicon.png" type="image/x-icon" />
<link rel="manifest" href="manifesto.json">

<link rel="stylesheet" type="text/css" href="css/base.css"/>

<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="icone_4x.png">

<meta name="theme-color" content="#00CCFF"/>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta name="viewport" content="width=device-width, user-scalable=no">

<title><?php echo $titulo;?></title><?php if(isset($_GET['stop'])){exit;}?>
<script src="scripts/base.js" ></script>
<script src="scripts/suporte.js" ></script>
<script>

	if ('serviceWorker' in navigator) {
		window.addEventListener('load', function(){
			navigator.serviceWorker.register('swN2W.js');
		});
	}
	
	$(document).ready(function(){
		alinhaItens()
	})
</script>


</head>
<body>

	<div class="load"></div>

	<div class="inline lateral">
    	<!--<div class="logo"><img src="images/logo.png" alt="logoGeC"/></div>-->
        <nav class="menu-p">
		<?php 
			$itensM=array('campeonatos'/*, 'times', 'artilharia'*/);
			$menu='';
			for($i=0; $i<count($itensM); $i++){
				$classe=$_GET['link']==$itensM[$i] ? 'a1' : 'a0';
				$menu.=sprintf(str_replace('{I}', $itensM[$i], '<li class="%s"><a href="?link={I}"><img src="images/ic_{I}.svg" alt="{I}"/></a></li>'), $classe);
			}
			
			echo "<ul>$menu</ul>";
		?>        
        </nav>
    </div>
    
    <section class="inline principal">
        
		<div class="padding">
        	<div id="onde"><a href="/gec">GeC</a> // <?php echo $base->onde($base->URLstr());?></div>
            <?php 
				include('painel.php');
				
				if(isset($_GET['link']) && $_GET['link']=='campeonatos'){
					include('campeonatos.php');
				}
				
			?>
            
        </div>
    </section>
    
    <div class="inline lateral-d"></div>
    
</body>
</html>