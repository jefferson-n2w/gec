<nav class="menu-h">
    <ul>
        <li class="lista<?php echo (!isset($_GET['sc1']))&&(!isset($_GET['camp'])) ? ' a1' : '';?>">
            <div class="cor">
            <a href="?link=campeonatos" title="Listar campeonatos"><img src="images/bt_lista.png" alt="listaCamps"/></a>
            </div>
        </li>
        
        <?php
           /* if(($dados=$base->Econsulta('campeonatos', 'id, nome', sprintf("usuario='%s' AND status!=1", $_SESSION['controle'])))!=0){
                for($i=0; $i<count($dados); $i++){
                    
                    $classe=$_GET['camp']==$dados[$i]['id'] ? ' a1' : '';
                    
                    printf('<li class="camp%s">
                        <div class="cor">
                            <div class="pad-10">
                               <a href="?link=campeonatos&camp=%s" title="Continuar campeonato">%s</a>
                            </div>
                        </div>
                    </li>', $classe, $dados[$i]['id'], ucwords($dados[$i]['nome']));
                }
                
            }*/
        ?>
        
        <li class="mais<?php echo isset($_GET['sc1']) && $_GET['sc1']=='novo' ? ' a1' : '';?>">
            <div class="cor">
            <a href="?link=campeonatos&sc1=novo" title="Novo campeonato"><img src="images/bt_mais.png" alt="novoCamp"/></a>
            </div>
        </li>
    </ul>
</nav>