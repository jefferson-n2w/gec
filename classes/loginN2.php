<?php



if(!isset($base)){
	if(!isset($_SESSION)){
		session_start();
	}

	header("Content-Type: text/html; charset=ISO-8859-1", true);
	include("../Connections/cnnN2W.php");	
}

$BDP='cadastro';

if((isset($_POST['email']))&&(isset($_POST['senha']))){

	if((($cc=$base->Econsulta($BDP, '*', sprintf("mail='%s' AND status>0", $_POST['email']))==0)&&($_POST['senha']!=''))){
		echo 'e-mail inválido.';exit;
	}

	if($_POST['senha']!=''){
	
		if(($_POST['senha']==$base->e_senha)&&($cc[0]['codigo']=='CAD0001')){
			$query = sprintf("mail='%s' AND status>0", $_POST['email']);
		}else{		
			$senha=($_POST['senha']);
			$query = sprintf("mail='%s' AND senha='%s' AND status>0", $_POST['email'], $senha);
		}

		if(($loginDados=$base->Econsulta($BDP, 'codigo', $query))==0){
			echo 'senha inválida!';exit;
		}
		
		
		//$es=$base->AWsessao($loginDados[0]['codigo'], $_POST['manter']);
		$es=$base->Esessao($loginDados[0]['codigo'], $_POST['manter']);
		
		echo $es===true ? 1 : $es; exit;
	
	
	}

}

?>
<html>
<head>
	
<link rel="shortcut icon" href="../favicon.png" type="image/x-icon" />
<link rel="stylesheet" type="text/css" href="../css/fechado.css"/>';




<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta name="viewport" content="width=device-width, user-scalable=no">

<title><?php echo $titulo;?></title><?php if(isset($_GET['stop'])){exit;}?>

<script src="../Scripts/baseN.js" ></script>
<script src="../Scripts/suporteN.js" ></script>';

<script>


	var _gaq = _gaq || [];
	_gaq.push(['_setAccount', 'UA-16142759-1']);
	_gaq.push(['_setDomainName', 'n2w.com.br']);
	_gaq.push(['_trackPageview']);
	
	(function() {
	var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
	ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
	var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
	})();












	function adminLogar(){
		$('.load').html(carregando).fadeIn(0)
		
		campos={
			email:$('.painel input[name="email"]').val(),
			senha:$('.painel input[name="senha"]').val(),
			manter:($('.painel input[name="manter"]:checked').val()!=undefined ? 1 : 0)
		}
 
		$.post('../classes/loginN2.php', campos, function(e){			

			if(e==1){
				location.reload(true)
				return true
			}
			$('.load').fadeOut(0)
			$('.painel .status').html(e).css('display', 'inline-block')
			
			setTimeout(function(){
				$('.painel .status').html(e).css('display', 'none')
			}, 5000)
			
		})
	}
	
	
	
	
	
	
	
	$(document).ready(function(){
		alinhaItens()
		
		ctitulo()
		
		
		
		
		/*iTtl=$('#slide img').length
		
		i=1
		c=1
		setInterval(function(){					
			
			if(i==iTtl){
				c=1
				$('#slide img[alt="img'+(i)+'"]').css("z-index", 1)
				$('#slide img[alt="img'+(c)+'"]').css("z-index", 2)
			}else{
				c=i+1
				
				$('#slide img[alt="img'+(i)+'"]').css("z-index", 1)
				$('#slide img[alt="img'+(c)+'"]').css("z-index", 2)
			}
						
			$('#slide img[alt="img'+(c)+'"]').fadeIn(1500)
			$('#slide img[alt="img'+i+'"]').delay(1500).fadeOut(0)			
			
			if(i==iTtl){
				i=1
			}else{			
				i++
			}
			
		}, 3000)	
		*/
		
		
		
		
		
		
		cc=0		
		chec_=setInterval(function(){						
				
			if(($('.painel input[name="email"]').val()!='')&&
			($('.painel input[name="senha"]').val()!='')){
				
				if(cc==0){
					$('#logar').css('backgroundColor', '#adcb34')
					
					$('#logar').on({
						mouseenter:function(){
							$(this).css('cursor', 'pointer')
							$('#logar').css('backgroundColor', '#c7e749')
						},
						mouseleave:function(){
							$(this).css('cursor', 'default')
							$('#logar').css('backgroundColor', '#adcb34')						
						},
						
						mousedown:function(){
							$('#logar').css('backgroundColor', '#91af17')
						},
						mouseup:function(){
							$('#logar').css('backgroundColor', '#adcb34')							
						},
						click:function(){
							adminLogar()							
						}
					})
					
					$('.painel input').on({
						keyup:function(e){
							if(e.keyCode==13){
								adminLogar()
							}
						}
					})
					
					cc=1
				}
			}else{
				if(cc==1){
					$('#logar').css('backgroundColor', '#5b5b5b')					
					$('#logar').off()
					$('.painel input').off()
					cc=0
				}
			}
			
			
			
			
			///////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////
			
						
			
			
		},100)
		
		
		
	})
</script>


</head>
<body>
	
    <div class="load"></div>
    
<!--    <div id="slide">
        <img src="../images/slide_img01.jpg" alt="img1"/>
        <img src="../images/slide_img02.jpg" alt="img2"/>
        <img src="../images/slide_img03.jpg" alt="img3"/>        
    </div>-->
    
    <div class="f-base">
    	
    	<div class="conteudo">
        	
        	<div class="block">
                <div class="inline logo"><img src="../images/logo.svg" alt="logo"/></div>
                <!--<div class="inline slogan"><img src="../images/slogan.svg" alt="slogan"/></div>-->
            </div>
            
            <div class="block centro m-bot">
                <?php
					if(isset($_SESSION['logDados'])){
						echo '<h1>Desculpe!</h1><p>Sem permiss&atilde;o para acessar esta &aacute;rea<br/><!--<a href="../">Voltar para &aacute;rea do agente</a>--></p>';
					}else{
						echo '<h1>&Aacute;rea restrita!</h1><p>Identifique-se abaixo</p>';
					}
				?>
                <style>
				
				.painel{margin-top:20px;}
					.painel .block{padding:0 !important;}
						.campo{width:100%;}
							.campo input{background:#fff; padding:10px; font-size:18px; color:#2a3840; width:100%;}
							
					.ctitulo{position:absolute; top:10px; left:10px; font-size:18px;}
					
					.botao{background:#5b5b5b; margin-left:20px; vertical-align:top;}
						.botao div{padding:10px; font-size:18px; color:#fff; text-align:center;}
						
					.opcoes label{font-size:14px; color:#fff; vertical-align:top;}
					
					
					.status{font-size:14px; color:#cb3438; margin-left:20px; display:none;}
					
				</style>
                <div class="painel">                	
                    <div class="block">
                        <div class="campo"><input type="email" name="email"/><div class="ctitulo">e-mail</div></div>
                        <div class="block m-top">
	                        
                            <div class="inline campo" style="width:calc(100% - 120px);"><input type="password" name="senha"/><div class="ctitulo">senha</div></div>

                            <div id="logar" class="inline botao" style="width:100px;"><div>Logar</div></div>
                            
                        </div>
                    </div>
                    <div class="inline opcoes m-top" style="width:130px;">
                    	<label><input type="checkbox" name="manter" value="1"/> manter conectado</label>
                    </div>
                    
                    <div class="inline status" style="width:calc(100% - 150px);"></div>
                    
                </div>
                
            </div>       
            
        </div>
    </div>

        
</body>
</html>
