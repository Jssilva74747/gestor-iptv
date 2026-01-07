<?php
ini_set('display_errors',1);
ini_set('display_startup_erros',1);
error_reporting(E_ALL);

date_default_timezone_set('America/Sao_Paulo');

require_once "db/conexao.php";
$ENV = parse_ini_file('.env', true);
$API = $ENV['API_SERVER'];
$apikey = $ENV['API_KEY'];
$urlapi = $ENV['API_URL'];
$unique_validador = $ENV['API_UNIQUE']; 

$idfinan2 = $_POST["cob"];
$idcliente = $_POST["codclix"];
$tipocob = $_POST["tipom"];
$dcob = $_POST["dcob"];

function sendWaText($urlapi, $apikey, $tokenapi, $celular, $textomsg){
    $chat = [
      "secret" => $apikey, // your API secret from (Tools -> API Keys) page
      "account" => $tokenapi,
      "recipient" => '55' . $celular,
      "type" => "text",
      "priority" => "1",
      "message" => $textomsg
  ];

  $cURL = curl_init($urlapi . "send/whatsapp");
  curl_setopt($cURL, CURLOPT_SSL_VERIFYPEER, false);
  curl_setopt($cURL, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($cURL, CURLOPT_POSTFIELDS, $chat);
  $response = curl_exec($cURL);
  curl_close($cURL);

  $result = json_decode($response, true);

  //echo $response;
  if($result['status'] == 200){
    echo "Comprovante enviado!";
  }else{
    echo "Erro ao enviar comprovante!";
  }
}

// Consulta SQL para buscar registros
if($_POST["tipoc"] == 'userc'){
  $sql = "SELECT * FROM financeiro2 WHERE Id = '".$idfinan2."' AND idc = '".$idcliente."'";
}else{
  $sql = "SELECT * FROM financeiro2 WHERE Id = '".$idfinan2."' AND idu = '".$idcliente."'";
}
//$buscafin2  = $connect->query($sql);
//$empativosx = $buscafin2->rowCount();
//$buscafin2 = mysqli_fetch_array($mysqli, $sql);
$buscafin2 = mysqli_query($mysqli,$sql);
$empativosx = mysqli_num_rows($buscafin2);

$val = mysqli_fetch_array($buscafin2);
  
        // PEGA DADOS DO MASTER
    
        $pegamaster  = mysqli_query($mysqli, "SELECT * FROM usuarios WHERE id='".$val['idm']."'");
        $pegamastern = mysqli_fetch_array($pegamaster);
        					
        $pegaplan  = mysqli_query($mysqli, "SELECT * FROM categoria WHERE id='".$pegamastern['idc']."' AND conexoes = '0'");
		$pegaplann = mysqli_num_rows($pegaplan);

        $pegacon  = mysqli_query($mysqli, "SELECT * FROM conexoes WHERE idu='".$val['idm']."' AND notifica = '1'");
        $pegaconn = mysqli_fetch_array($pegacon);
                  
        if($pegaplann == 1){
          $tokenapi = $unique_validador;
        }else{
          $tokenapi = $pegaconn['tokenid'];
        }
			
							//$token = $pegamastern->vjurus;
							$tokenmp = $pegamastern['gateway_token'];
							$empnome = $pegamastern['empresa'];
							$empcnpj = $pegamastern['cpf'];
							$empende = $pegamastern['endcom'];
							$empcomt = $pegamastern['celular'];
							//MENSAGENS VERIFICAR HABILITA 
							//$msg1 = $pegamastern->msg;
							$msg2 = $pegamastern['qr'];
							$msg3 = $pegamastern['pix'];
							
        					
        //$monta = $urlapi."/message/text?key=".$token;
    
    // FIM PEGA DADOS DO MASTER
    
    // FIM PEGA DADOS DO CLIENTE
    if($_POST["tipoc"] == 'userc'){
      $buscacli  = mysqli_query($mysqli, "SELECT id, nome, celular FROM clientes WHERE id='".$val['idc']."'");
    }else{
      $buscacli  = mysqli_query($mysqli, "SELECT id, nome, celular FROM usuarios WHERE id='".$idcliente."'");
    }
        $buscacli = mysqli_fetch_array($buscacli);
        
        $partesNome = explode(" ", $buscacli['nome']);
        $primeiroNome = $partesNome[0];
        $ultimoNome = end($partesNome);
        $celular = $buscacli['celular'];
        $idcli = $buscacli['id'];
    
    // FIM PEGA DADOS DO CLIENTE
    
    // DADOS DA COBRANCA
    
        $parcela = $val['parcela'];
        $idcob 	 = $val['Id'];
        $data2x	 = $val['datapagamento'];
        $data3x	 = $val['pagoem'];
    
    // FIM DADOS DA COBRANCA
    
    
    // MENSAGEM DE COBRANCA
    
        $linkcob = $url_servidor."/pagamento/?cob=".$idcob."";
    
        $buscamsg  = mysqli_query($mysqli, "SELECT msg FROM mensagens WHERE tipo='5' AND idu = '".$val['idm']."'");
        
        $buscamsg = mysqli_fetch_array($buscamsg);
        														
        $search  = array('#NOME#', '#VENCIMENTO#', '#DATAPAGAMENTO#', '#VALOR#', '#LINK#', '#EMPRESA#', '#CNPJ#', '#ENDERECO#', '#CONTATO#');
        $replace = array($primeiroNome." ".$ultimoNome, $data2x, $data3x, $parcela, $linkcob, $empnome, $empcnpj, $empende, $empcomt);
        $textomsg = str_replace($search, $replace, $buscamsg['msg']);
        									
        //$textomsg = str_replace("\r\n","\\n",$textomsg);
    
    // FIM MENSAGEM DE COBRANCA
    
    // MSG1
     
    sendWaText($urlapi, $apikey, $tokenapi, $celular, $textomsg);
           /* $curl = curl_init();
            
            curl_setopt_array($curl, array(
            CURLOPT_URL => $urlapi."/message/sendText/AbC123".$tokenapi,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS =>'{
				"number": "55'.$celular.'",
				"options": {
					"delay": 1200,
					"presence": "composing",
					"linkPreview": false
				},
				"textMessage": {
					"text": "'.$textomsg.'"
				}
			}',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json',
				'apikey: '.$apikey .''
			  ),
            ));
            								
            $response = curl_exec($curl);
            curl_close($curl);
        
                */
    
    // FIM MSG1

    
    //header("location: ./admin/ver_financeiro&vercli=".$dcob."");

?>