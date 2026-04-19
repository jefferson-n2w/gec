<div class="painel">
    <div class="inline nome"><?php echo ucfirst($_SESSION['logDados']['nome']);?></div>
    <div class="inline opt">
        <div class="icone"><img src="images/ic_opcoes.png" alt="opt"/></div>
        <div class="itens">
            <ul>
                <li><a href="<?php echo $base->URLstr().'&logout=true';?>">Trocar de usu&aacute;rio</a></li>
            </ul>
        </div>
     </div>
</div>