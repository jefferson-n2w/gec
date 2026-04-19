class f_basicas{
	
	static $hostname_cnnN2W;
	static $database_cnnN2W;
	static $username_cnnN2W;
	static $password_cnnN2W;
	
	static $cnnN2W;	
	static $Nsite;
	static $s;
	var $Ntipo;
	var $Ndir;
	var $Ncat1;
	static $siteURL;
 	var $URLfiltro;
	
	var $urlBase;
	
	static $erro;
	
	
	
	
	static $URLstr;
	static $endsite;
	
	static $scripts='<script language="javascript" type="text/javascript">
	//<![CDATA[';
	static $scripts_sc;
	
	static $versaoPadrao='5.0';
	
	static $PROTOCOLO='https://';

	const dominio='n2w.io';
	const fusohorario='-03:00';
	
	static $contextOptions = array("ssl" => array("verify_peer"=> false,"verify_peer_name" => false));
	static $boletimQTD=2;
	
	static $BD=array('');

static function conecta(){
				
		if(isset($_SERVER['SERVER_NAME']) && isset($_SERVER ['REQUEST_URI']) && (preg_match('/localhost/', (self::$siteURL = $_SERVER['SERVER_NAME'].$_SERVER ['REQUEST_URI']))==1)||(preg_match('/192\.168\.0\.100/',self::$siteURL)==1)){
				self::$hostname_cnnN2W = "localhost";
				self::$database_cnnN2W = "n2w";
				self::$username_cnnN2W = "root";
				self::$password_cnnN2W = "";
		}else{
				self::$hostname_cnnN2W = "localhost";
				self::$database_cnnN2W = "n2wco967_base";
				self::$username_cnnN2W = "n2wco967_user";
				self::$password_cnnN2W = "3i39znQaO1";
		}
		
		
		
		if(($v=f_basicas::versaoPHP())===true){
			
			self::$cnnN2W = new mysqli( self::$hostname_cnnN2W, self::$username_cnnN2W, self::$password_cnnN2W, self::$database_cnnN2W);
						
		}else if($v==8){
			
			$servername=self::$hostname_cnnN2W;
			$database=self::$database_cnnN2W;
			
			try {
				// Cria a conexão usando PDO
				self::$cnnN2W = new PDO("mysql:host=$servername;dbname=$database", self::$username_cnnN2W, self::$password_cnnN2W);
				// Configura o modo de erro para exceções
				self::$cnnN2W->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

			
							
			} catch (PDOException $e) {
				die("Falha na conexão: " . $e->getMessage());
			}
			
		}else{
			
			self::$cnnN2W = mysql_pconnect(self::$hostname_cnnN2W, self::$username_cnnN2W, self::$password_cnnN2W) or trigger_error(mysql_error(),E_USER_ERROR);
		mysql_select_db(self::$database_cnnN2W, self::$cnnN2W);	
			
		}
		
	}
    
    
static function Econsulta($bd, $campo, $where){


	if(isset(self::$BD[$bd])){
		$bd=self::$BD[$bd];
	}
	
	
	if(f_basicas::versaoPHP()===true){	
		
		
		$query_X = sprintf("SELECT %s FROM %s WHERE %s", $campo, $bd, $where);
		if(isset($_GET['debug'])){
			$backtrace = debug_backtrace();
	        $caller = $backtrace[0];
			echo "$query_X : ".print_r($caller).PHP_EOL;
		}
		if ($stmt = self::$cnnN2W->prepare($query_X)) {
            $stmt->execute();
            $result=$stmt->get_result();

            if($result->num_rows>0) {
                $a=array();
                while($q=$result->fetch_assoc()){
                    $a[]=$q;
                }
                $stmt->close();
                return $a;
            }else{
                $stmt->close();
                return 0;
            }
        }else{			
            die("{self::$cnnN2W->errno} - {self::$cnnN2W->error} : chamada em $caller");
            return 0;
        }
	
		/*$query_X = sprintf("SELECT %s FROM %s WHERE %s", $campo, $bd, $where);
		
		if(($query=self::$cnnN2W->query($query_X))==false){   
			die(self::$cnnN2W->errno . " - " . self::$cnnN2W->error);
			return 0;			
		}
		
		if($query->num_rows>0){			
			while ($q=$query->fetch_assoc()){
				$a[]=$q;
			}
			return $a;
		}
		
		return 0;*/
	
	}else{
		
		$query_X = sprintf("SELECT %s FROM %s WHERE %s", $campo, $bd, $where);
		$X = mysql_query($query_X) or die(mysql_error());
		$row_X = mysql_fetch_assoc($X);
		$r=mysql_num_rows($X);
			 
		if($r>0){		
			do{
				$a[]=$row_X;
			}while($row_X = mysql_fetch_assoc($X));
			return $a;		
		}else{
			return $r;
		}
		
	}
}


static function Esessao($c, $b, $foto=false){
		
		if(is_array($dados=self::Econsulta(self::$BD['cadastro'], '*', sprintf("status>0 AND codigo='%s'", $c)))!==true){return false;}
		
		
		if($foto!==false && $dados[0]['foto']!=$foto){
			self::update(self::$BD['cadastro'], sprintf("foto='%s', data_alt='%s'", self::encript($foto), self::agora()), $dados[0]['id']);
			$dados=self::Econsulta(self::$BD['cadastro'], '*', sprintf("status>0 AND codigo='%s'", $c));
		}
		
		$logDC=array('status', 'email', 'nome', 'sobrenome', 'nascimento', 'cidade', 'estado', 'foto', 'apelido', 'sexo', 'sobre');			
		foreach($logDC as $a){
			if($dados[0][$a]!=''){						
				$_SESSION['logDados'][$a]=self::decript($dados[0][$a]);
			}/*else if($dados[0][$a]!='' && $a=='foto'){
				$_SESSION['logDados'][$a]='padrao.gif';
			}*/
		}
		
		
		
		
		
		if($dados[0]['nascimento']!=''){
			$_SESSION['logDados']['idade']=self::calculadata(self::formatadata(self::decript($dados[0]['nascimento']), 'd/m/Y'));		
		}
		
		//$_SESSION['codigo']=$_COOKIE['acesso'];
		$_SESSION['logDados']['controle']=self::decript($dados[0]['codigo']);

		//$_SESSION['foto']=$dados[0]['foto'];
		
		
		///////////////////////////////////////////////// FOTO
		///////////////////////////////////////////////
		if(preg_match('/https/', $dados[0]['foto'])==0){
			
			if($dados[0]['foto']==''){
				if($dados[0]['sexo']!=''){
					$_SESSION['logDados']['pfoto']=self::decript($dados[0]['sexo'])=='masculino' ? 'padrao_m.gif' : 'padrao_f.gif';
				}else{
					$_SESSION['logDados']['pfoto']='padrao.gif';
				}
			}else{
				$_SESSION['logDados']['pfoto']=self::decript($dados[0]['foto']);		
			}
		
		}else{
			$_SESSION['logDados']['pfoto']=self::decript($dados[0]['foto']);
		}
		///////////////////////////////////////
		////////////////////////////////////////q
		
		$_SESSION['logDados']['data']=self::formatadata($dados[0]['data'], 'd/m/Y');
		
		$_SESSION['logDados']['site']=self::decript($dados[0]['sites']);
		//$_SESSION['sessao']['site']=$dados[0]['sites'];
		$_SESSION['logDados']['site'].=!empty($_SESSION['logDados']['site']) ? ','.self::$s : self::$s;
		
		if(!empty($dados[0]['css_fundo'])){
			$_SESSION['logDados']['background']=self::decript($dados[0]['css_fundo']);
		}
		
				
		/*$end=array('rua', 'num', 'comp', 'bairro', 'cidade', 'uf', 'cep'); **fora de uso, pois o endereço só é decidido nos proximos passos**
		foreach($end as $b){
			if($dados[0][$b]!=''){				
				$_SESSION['endereco'][$b]=$b=='cep' ? str_replace('-', '', $dados[0][$b]) : $dados[0][$b];
			}
		}*/
		
		
		//interações		
		$_SESSION['interacao']['positivo']=0;
		$_SESSION['interacao']['negativo']=0;
		$_SESSION['interacao']['comentarios']=0;
		
		if(($intera=self::Econsulta('gostei', 'gostei', sprintf("usuario='%s'", self::decript($dados[0]['codigo']))))!=0){			
			$coments=self::Econsulta('ncomentarios', 'COUNT(id) as ttl', sprintf("usuario='%s'", $dados[0]['codigo']));
			for($i=0; $i<count($intera);$i++){
				
				if($intera[$i]['gostei']==1){
					$_SESSION['interacao']['positivo']+=1;
				}else{
					$_SESSION['interacao']['negativo']+=1;
				}
				
			}
			
			$_SESSION['interacao']['comentarios']=$coments[0]['ttl'];
			
		}
		
		/*if(($coment=$this->Econsulta('comentarios', 'COUNT(id) as ttl', sprintf("email='%s'", $dados[0]['mail'])))!=0){
			$_SESSION['interacao']['comentarios']=$coment[0]['ttl'];
		}*/
		////////////////////////////////////
		
		
		
		//monta permissões///////////////////////////////////////////////////////////////////////////////////
		
//		$lPermissao=$senha==$base->e_senha ? 'adm' : $loginDados[0]['permissao'];
		$lPermissao=self::decript($dados[0]['permissao']);
		
		$perms=self::Econsulta('usuarios_permissoes', '*', sprintf("nome='%s'", $lPermissao));
		
		$_SESSION['permissoes']['nome']=$perms[0]['nome'];
		$_SESSION['permissoes']['pb']=$perms[0]['pb'];
		$_SESSION['permissoes']['p1']=$perms[0]['perm1'];
		$_SESSION['permissoes']['p2']=$perms[0]['perm2'];
		$_SESSION['permissoes']['p3']=$perms[0]['perm3'];
		$_SESSION['permissoes']['p4']=$perms[0]['perm4'];
		$_SESSION['permissoes']['p5']=$perms[0]['perm5'];
		$_SESSION['permissoes']['p6']=$perms[0]['perm6'];
		$_SESSION['permissoes']['p7']=$perms[0]['perm7'];
		$_SESSION['permissoes']['p8']=$perms[0]['perm8'];
		$_SESSION['permissoes']['p9']=$perms[0]['perm9'];
		$_SESSION['permissoes']['p10']=$perms[0]['perm10'];
		$_SESSION['permissoes']['p11']=$perms[0]['perm11'];
		$_SESSION['permissoes']['p12']=$perms[0]['perm12'];
		$_SESSION['permissoes']['p13']=$perms[0]['perm13'];
		$_SESSION['permissoes']['p14']=$perms[0]['perm14'];
		$_SESSION['permissoes']['p15']=$perms[0]['perm15'];
		$_SESSION['permissoes']['p16']=$perms[0]['perm16'];
		$_SESSION['permissoes']['p17']=$perms[0]['perm17'];
		$_SESSION['permissoes']['p18']=$perms[0]['perm18'];
		
		for($i=1;$i<(count($_SESSION['permissoes'])-2);$i++){
			if($_SESSION['permissoes']['p'.$i]=='sim'){
				$_SESSION['permissoes']['p'.$i]=1;
			}else if($_SESSION['permissoes']['p'.$i]=='nao'){
				$_SESSION['permissoes']['p'.$i]=0;	
			}
		}
		
		self::update(self::$BD['cadastro'], sprintf("acessos=acessos+1, acessos_ult='%s'", self::agora()), $dados[0]['id']);
		
		//if($b==1){
			$_SESSION['sessao']=1;
			setcookie('sessao', $_SESSION['logDados']['controle'], time()+((24*60*60)*30), "/");
		//}
		
		return true;
	}
    
    
    static function navegador($c){
		
		if(array_key_exists('HTTP_USER_AGENT', $_SERVER)==true){		
			$nav=$_SERVER['HTTP_USER_AGENT'];
			return preg_match('/'.$c.'/', $nav);
		}
		return false;
	}
    
    static function onde($url=false){
	
	if($url==false){
		$url=self::URLstr();
	}
	
	if(preg_match('/\?/', $url)==0){
		return false;
	}	
	$url=explode("?",$url);
	$url=$url[1];
	
	$gg[0]=strpos($url,"meus_pedidos");
	$gg[1]=strpos($url,"carrinho");
	$gg[2]=strpos($url,"entrega");
	$gg[3]=strpos($url,"pagamento");
	$gg[4]=strpos($url,"q=");
	
	$titulo='';
	if(($gg[0]==false)&&($gg[1]==false)&&($gg[2]==false)&&($gg[3]==false)&&($gg[4]==false)){
		
		
		if(strpos($url, "&")==true){
			
			$valores=explode("&",$url);

			for($i=0;$i<count($valores);$i++){
				
				if(strpos($valores[$i],"=")==true){
					$ttl=explode("=",$valores[$i]);
					
					if(($ttl[0]!="pg")&&($ttl[0]!="j")){
						
						if(strpos($ttl[1], '!!')==true){
							$a=explode('!!', $ttl[1]);
							for($x=0; $x<count($a); $x++){
								$tt.=' / '.ucfirst($a[$x]);
							}
						}else{
							if($i!=count($valores)-1){
								$bunda=explode($ttl[0],$url);
								$bunda=$bunda[0].$ttl[0]."=".$ttl[1];
								$tt=' - <a href="?'.urlencode($bunda).'" title="'.$ttl[1].'">'.ucfirst(($ttl[1])).'</a>';
							}else{
								$tt=' - '.ucfirst($ttl[1]);
							}
						}

					}

				}else{
					
						$tt=" - ".$valores[$i];
					
				}
		
				if(($tt!="home")&&($tt!="pg")&&($tt!="j")&&($ttl[0]!="pg")&&($ttl[0]!="j")){
				
					if(strpos($titulo,strip_tags(ucfirst($tt)))==false){
						$titulo.=strtr($tt,array("_"=>" "));
					}
				}

				
			}

		}else{
			
			if(strpos($url,"=")==true){
				$ttl=explode("=",$url);
				$tt=" - ".$ttl[1];
			}else{
				$tt=" - ".$url;
			}
	
			if(($tt!="home")&&($tt!="pdt")){	
				$titulo.=strtr($tt,array("_"=>" "));
			}

		}			
			
	
		
	}else{
		
		if(strpos($url,"q=")){
			$ff[0]="busca";
			$ff[1]="Busca";
			$oo=sprintf(' - '.$ff[1]);
		}else if(strpos($url,"carrinho")){
			$ff[0]="carrinho";
			$ff[1]="Carrinho";
			$oo=sprintf(' - <a href="?%s" title="'.$ff[1].'">'.$ff[1].'</a>', $ff[0]);
		}else if(strpos($url,"meus_pedidos")){
			$ff[0]="meus_pedidos";
			$ff[1]="Meus Pedidos";
			$oo=sprintf(' - <a href="?%s" title="'.$ff[1].'">'.$ff[1].'</a>', $ff[0]);
		}
		if(strpos($url,"entrega")){
			$ff[0].="&entrega";
			$ff[1]="Endere&ccedil;o de entrega";
			$oo.=sprintf(' - <a href="?%s" title="'.$ff[1].'">'.$ff[1].'</a>', $ff[0]);
		}
		if(strpos($url,"pagamento")){
			$ff[0].="&pagamento";
			$ff[1]="Formas de Pagamento";
			$oo.=sprintf(' - <a href="?%s" title="'.$ff[1].'">'.$ff[1].'</a>', $ff[0]);
		}
		$titulo=$oo;
	}
	
	
		$titulo=substr($titulo, 3, strlen($titulo));
				
		
		return (urldecode(str_replace("&","&amp;", $titulo)));
	
	
}




static function limita($texto, $chars) {  
	if((strlen($texto) > $chars)&&($chars>0)){
		return mb_substr($texto, 0, $chars) . '...';
	}else{return $texto;};
}

static function URLstr(){
		
		
		$URL=isset($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : ($_SERVER['PHP_SELF'] ?? __DIR__);
		
		/*$URLfiltro = array('%C7'=>'&ccedil;','%C3' =>'&atilde;','%E7' => '&ccedil;', '%E3' => '&atilde;', '%F5' => '&otilde;', '%E1' => '&aacute;', '%E9' => '&eacute;', '%ED' => '&iacute;', '%F3' => '&oacute;', '%FA' => '&uacute;', '%E2' => '&acirc;', '%EA' => '&ecirc;', '%EE' => '&icirc;', '%F4' => '&ocirc;', '%FB' => '&ucirc;', '%A3' => '', '%20' =>'', ' '=>'_', "&"=>"&amp;");
		
		$URLstr="?".strtolower(strtr($URL, $URLfiltro));*/
		
		
		$URLstr=$URL!='' ? "?".strtolower($URL) : '';
		
		return $URLstr=str_replace(array("---","--","----"),"-",$URLstr);
		
		$link=str_replace("-"," ",$_GET['link']);
	
	}
	
}