function alinhaItens(){
	aAlturas=Array()
	$('.conteudo .itens .lista').each(function(){
		aAlturas.push($(this).find('.alinha').height())
	})
	//console.log(aAlturas)
	aAltPAD=Math.max.apply(Math,aAlturas)
	//console.log(aAltPAD)
	$('.conteudo .itens .lista').each(function(){
		$(this).find('.alinha').height(aAltPAD)
	})
}


function buscar(valor){
	if(valor.length>3){
		location.href='?link=adesivos+decorativos&tag='+valor		
	}
}


function ctitulo(){
	$('input, textarea').each(function(){

		if($(this).val().length>0){
			$(this).parent().find('.ctitulo').fadeTo(100, 0)
		}
		
	})
	
	$('input, textarea').on({
		focus:function(){
			if($(this).val().length==0){
				$(this).parent().find('.ctitulo').fadeTo(100, 0.3)
			}
		},
		blur:function(){
			if($(this).val().length==0){
				$(this).parent().find('.ctitulo').fadeTo(100, 1)
			}
		}
	})
	
	
	$('input, textarea').keyup(function(){
		if($(this).val().length>0){
			$(this).parent().find('.ctitulo').fadeTo(100, 0)
		}
	})
}





function addcarRPD(){
	$('.conteudo .itens .c-rapida .item').click(function(){
			
			OBase=$(this).parent().parent().parent().parent().parent()			
			codigo=OBase.find('.codigo').html().replace('COD. ', '')
			produto=OBase.find('h2').html()
			foto=OBase.find('img').attr('alt')
			tamanho=$(this).find('input[name="tamanho"]').val()
			preco=$(this).find('.preco').html().replace('R$ ','')
			cor=null
			
			OBase.find('.load').html(carregando).fadeIn(0)
			
			$.post('classes/suporte.php', {addcar:codigo, tamanho:tamanho, produto:produto, descricao:'', foto:foto, tamanho:tamanho, cor:cor, preco:preco}, function(e){
				
				tcalc=$(document).width()>=1000 ? ($(document).width()-1000)/2 : 0

				img=OBase.find('img')				
				imgL=Number(img.offset().left)-tcalc
				imgT=img.offset().top
				
				sacola=$('#topo .icones .ic-sac')
				sacL=Number(sacola.offset().left)-tcalc
				sacT=sacola.offset().top-79			
				
				cloneIMG=img.clone()
				$('#addcar').append(cloneIMG)
				$('#addcar img').css({'left':imgL+'px', 'top':imgT+'px'})
				
				OBase.find('.load').fadeOut(0)
				$('#addcar img').animate({'left':sacL+'px', 'top':sacT+'px', 'width':'35px'}, 500).fadeOut(100, function(){
					
					dados=e.split('##')
					$('#topo .icones .ic-sac .numero').html(dados[0])
					$('#topo .icones .sac-pai .sacola .padding').html(dados[1])
					$('#topo .icones .sacola input[name="carcod"]').val(dados[2])
					//console.log(dados[2])					
					$(this).remove()
				})
				
				
			})
			
		})
}