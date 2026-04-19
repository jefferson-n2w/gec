<script>




	function gerar(){
		
		nome=$('.formulario input[name="nome"]').val()
		times=$('.formulario input[name="times"]').val()
		tempo=$('.formulario select[name="tempo"]').val()
				
		jvol=$('.formulario input[name="volta"]:checked').val()
		volta=jvol!=1 ? 0 : jvol
		
		$('.principal .load').html(carregando).fadeIn(0)		
		$('.conteudo').load('jogos_tabela.php', {nome:nome, times:times, tempo:tempo, volta:volta}, function(){
			$('.principal .load').fadeOut(0)
		})
	}





	$(document).ready(function(){
		ctitulo()
		
		
		
		c=0		
		chec_=setInterval(function(){						
			
						
			if(($('.formulario input[name="nome"]').val()!='')&&
			($('.formulario input[name="times"]').val()!='')&&
			($('.formulario select[name="tempo"]').val()!='')){
				
				if(c==0){
					$('#gerar').css('backgroundColor', '#8bb224')
					
					$('#gerar').on({
						mouseenter:function(){
							$(this).css('cursor', 'pointer')
							$('#gerar').css('backgroundColor', '#a6d232')
						},
						mouseleave:function(){
							$(this).css('cursor', 'default')
							$('#gerar').css('backgroundColor', '#8bb224')						
						},
						
						mousedown:function(){
							$('#gerar').css('backgroundColor', '#6c9209')
						},
						mouseup:function(){
							$('#gerar').css('backgroundColor', '#8bb224')							
						},
						click:function(){
							gerar()
							clearInterval(chec_)
							return false							
						}
					})					
					
					c=1
				}
			}else{
				if(c==1){
					$('#gerar').css('backgroundColor', '#e3e3e3')					
					$('#gerar').off()
					c=0
				}
			}
			
			
			
			
			///////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////
			
			
			
		},100)
		
		
		<?php
			if(isset($_SESSION['campeonato']) && $_SESSION['campeonato']['volta']==1){
				echo '$(\'.formulario input[name="volta"]\').attr("checked", "checked");';
			}
			
			if(isset($_SESSION['campeonato']['tempo'])){
				 echo str_replace('{T}', $_SESSION['campeonato']['tempo'], '$(\'.formulario select[name="tempo"]\').prepend("<option value=\"{T}\">{T} min</option>");');
				 echo '$(".formulario select[name=\"tempo\"] option:first").attr(\'selected\',\'selected\');';
			}
		?>
	})
</script>
<div class="conteudo">    
    <h1>NOVO CAMPEONATO</h1>    
    
    <div class="janela formulario">
	    <div class="campo"><input type="text" name="nome" value="<?php echo isset($_SESSION['campeonato']) ? $_SESSION['campeonato']['nome'] : '';?>"/><div class="ctitulo">Nome do campeonato</div></div>
        <div class="campo"><input type="text" name="times" value="<?php echo isset($_SESSION['campeonato']) ? $_SESSION['campeonato']['times'] : '';?>"/><div class="ctitulo">Times separados por "," (virgula)</div></div>
        
        <div class="inline campo">
        	<select name="tempo">
            	<option value="">Tempo de partida</option>
                <option value="5">5 min</option>
                <option value="10">10 min</option>
                <option value="15">15 min</option>
            </select>
        </div>
        <div class="inline campo checkbox"><label><div class="inline box"><input type="checkbox" name="volta" value="1"/></div><div class="inline leg">Jogo de volta</div></label></div>
    </div>
    
    <div id="gerar" class="botao m-top"><div>GERAR CAMPEONATO</div></div>
    
</div>