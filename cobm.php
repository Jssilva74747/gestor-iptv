<?php
//ob_start();
/*ini_set('display_errors',0);
ini_set('display_startup_erros',0);
error_reporting(E_ALL);*/
session_start();
$cod_id = $_SESSION['cod_id'];

require_once "db/conexao.php";
$ENV = parse_ini_file('.env', true);
$API = $ENV['API_SERVER'];
$apikey = $ENV['API_KEY'];
$urlapi = $ENV['API_URL'];
$unique_validador = $ENV['API_UNIQUE']; 

//INVERTE DATA
function inverteData($data){
  if(count(explode("/",$data)) > 1){
      return implode("-",array_reverse(explode("/",$data)));
  }elseif(count(explode("-",$data)) > 1){
      return implode("/",array_reverse(explode("-",$data)));
  }
}

$idfinan2 = $_POST["cob"];
$idcliente = $_POST["codclix"];
$tipocob = $_POST["tipom"];
$dcob = $_POST["dcob"];

if($API == 'EVOLUTION'){
function sendWaText($urlapi, $apikey, $tokenapi, $celular, $textomsg){

//TRATA MENSAGEM
    $textomsg = str_replace("\r\n","\\n",$textomsg);

	$curl = curl_init();
	
	curl_setopt_array($curl, array(
	CURLOPT_URL => $urlapi."/message/sendText/HostShopBR".$tokenapi,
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
    
    $result = json_decode($response, true);

//echo $response;
if($result['status'] == 'PENDING'){
  echo "Mensagem enviada!";
}else{
  echo "Erro ao enviar mensagem!";
}
}

function sendWaImg($urlapi, $tokenapi, $apikey, $qrcode_image, $celular){

	$curl = curl_init();
	
	curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt_array($curl, array(
	  CURLOPT_URL => $urlapi."/message/sendMedia/HostShopBR".$tokenapi,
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
			"presence": "composing"
		},
		"mediaMessage": {
			"mediatype": "image",
			"caption": "Pague agora via pix. Leia o QRCode",
			"media": "'.$qrcode_image.'"
		}
	}',
	  CURLOPT_HTTPHEADER => array(
		'Content-Type: application/json',
		'apikey: '.$apikey .''
	  ),
	));
	
	$response = curl_exec($curl);
	
	curl_close($curl);

  $result = json_decode($response, true);
echo $response;
if($result['status'] == 200){
  echo "Mensagem enviada!";
}else{
  echo "Erro ao enviar mensagem!";
}
	}
}

if($API == 'ZENDER'){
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
  echo "Mensagem enviada!";
}else{
  echo "Erro ao enviar mensagem!";
}
}
}

function sendWaImg($urlapi, $tokenapi, $apikey, $qrcode_image, $celular){
 
	$curl = curl_init();
	curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt_array($curl, array(
	  CURLOPT_URL => $urlapi .'send/whatsapp',
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'POST',
	  CURLOPT_POSTFIELDS => array('secret' => $apikey,'account' => $tokenapi,'priority' => '1','recipient' => '55' . $celular,'message' => 'Pague agora via pix. Leia o QRCode','media_url' => $qrcode_image,'media_type' => 'image','type' => 'media'),
	  CURLOPT_HTTPHEADER => array(
		'Cookie: PHPSESSID=9h4f5blq0shcusci4eu3mej162'
	  ),
	));
	
	$response = curl_exec($curl);
	
	curl_close($curl);

  $result = json_decode($response, true);
echo $response;
if($result['status'] == 200){
  echo "Mensagem enviada!";
}else{
  echo "Erro ao enviar mensagem!";
}
	}

$dataAtual = date("d/m/Y");
// Consulta SQL para buscar registros
if($_POST["tipoc"] == 'userc'){
  $sql = "SELECT * FROM financeiro2 WHERE Id = '".$idfinan2."' AND idc = '".$idcliente."'";
}else{
  $sql = "SELECT * FROM financeiro2 WHERE Id = '".$idfinan2."' AND idu = '".$idcliente."'";
}
$buscafin2 = mysqli_query($mysqli, $sql);
//$empativosx = mysqli_num_rows($buscafin2);

while ($val = mysqli_fetch_array($buscafin2)) {
  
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
		
		$pagamentos = $pegamastern['gateway'];
		
		//$monta = $urlapi."/message/sendText/text?key=".$token;
      //  $monta2 = $urlapi."/message/sendText/pix?key=".$token;
    
    // FIM PEGA DADOS DO MASTER
    
    // FIM PEGA DADOS DO CLIENTE
        if($_POST["tipoc"] == 'userc'){
          $buscacli  = mysqli_query($mysqli, "SELECT * FROM clientes WHERE id='".$val['idc']."'");
        }else{
          $buscacli  = mysqli_query($mysqli, "SELECT * FROM usuarios WHERE id='".$idcliente."'");
        }
        $buscacli = mysqli_fetch_array($buscacli);
        $buscacli['nome'];
        
        if($pegamastern['tipo'] == 3 && $pagamentos == "asaas"){
	        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://www.asaas.com/api/v3/customers?cpfCnpj=' . $idcliente,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
          CURLOPT_HTTPHEADER => array(
            'access_token: ' . $tokenmp
          ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        
        //echo $response;
        
        $client = json_decode($response, true);
        //print_r($client);
        
        $anome = $client['data'][0]['name'];
        //$idacli = $client['data'][0]['id'];
        $cpf_cnpj = $client['data'][0]['cpfCnpj'];
        $partesNome = explode(" ", $anome);
        $primeiroNome = $partesNome[0];
        $ultimoNome = end($partesNome);
        $celular = $client['data'][0]['mobilePhone'];
        
	    }else{
        $partesNome = explode(" ", $buscacli['nome']);
        $primeiroNome = $partesNome[0];
        $ultimoNome = end($partesNome);
        $celular = $buscacli['celular'];
        $idcli = $buscacli['id'];
        $cpf_cnpj = $buscacli['cpf'];
	    }
    
    // FIM PEGA DADOS DO CLIENTE
    
    // DADOS DA COBRANCA
    
        $parcela = $val['parcela'];
        $idcob 	 = $val['Id'];
        $data2x	 = $val['datapagamento'];
    
    // FIM DADOS DA COBRANCA
    
    
	$bytes = random_bytes(16);
    $idempotency = bin2hex($bytes);
	
	if($pagamentos == "asaas") {
	    
	    if($pegamastern['tipo'] == 3){
        $idacli = $client['data'][0]['id'];
        }else{
	    $idacli = $buscacli['ida'];
	    }
	    echo $data2x = inverteData($data2x);
	    
	    if($pegamastern['tipo'] == 2 && $pegamastern['porcentagem'] != 0){
							$body = '{
                            "billingType":"BOLETO",
                            "customer":'.$idacli.',
                            "cpfCnpj":'.$cpf_cnpj.',
                            "value":'.$parcela.',
                            "dueDate":'.$data2x.',
                            "externalReference":'.$idempotency.',
                            split":[{
								"walletId": '.$walletId.',
								"percentualValue": '.$pegamastern['porcentagem'].'
							}]
                            }';
	                        }else{
							$body = '{
                            "billingType":"BOLETO",
                            "customer":'.$idacli.',
                            "cpfCnpj":'.$cpf_cnpj.',
                            "value":'.$parcela.',
                            "dueDate":'.$data2x.',
                            "externalReference":'.$idempotency.'
                            }';
							}
							
					
							
							$curl = curl_init();
							curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
							curl_setopt_array($curl, array(
							CURLOPT_URL => 'https://asaas.com/api/v3/payments',
							CURLOPT_RETURNTRANSFER => true,
							CURLOPT_ENCODING => '',
							CURLOPT_MAXREDIRS => 10,
							CURLOPT_TIMEOUT => 0,
							CURLOPT_FOLLOWLOCATION => true,
							CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
							CURLOPT_CUSTOMREQUEST => 'POST',
							CURLOPT_POSTFIELDS => $body,
							CURLOPT_HTTPHEADER => array(
								'Content-Type: application/json',
								'access_token: ' . $tokenmp
							),
							));

							$response = curl_exec($curl);

							curl_close($curl);
							echo $response;

							$response = json_decode($response, true);
												
							$result         = $response["status"];
							$transaction_id = $response["id"];
							$created_date   = date("Y-m-d H:i:s");
							$status         = $response["status"];
							$value_cents    = $response['value'];
							
							//VERIFICAR SE CRIOU A FATURA
							if(isset($response['object'])){
							/** PARA O PIX **/
							$curl = curl_init();
							curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
							curl_setopt_array($curl, array(
							CURLOPT_URL => 'https://www.asaas.com/api/v3/payments/'.$transaction_id.'/pixQrCode',
							CURLOPT_RETURNTRANSFER => true,
							CURLOPT_ENCODING => '',
							CURLOPT_MAXREDIRS => 10,
							CURLOPT_TIMEOUT => 0,
							CURLOPT_FOLLOWLOCATION => true,
							CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
							CURLOPT_CUSTOMREQUEST => 'GET',
							CURLOPT_HTTPHEADER => array(
								'Accept: application/json',
								'access_token: ' . $tokenmp
							),
							));

							$responsep = curl_exec($curl);

							curl_close($curl);
							//echo $responsep;
							$gerapix = json_decode($responsep, true);

							$emv            = $gerapix["payload"];
							$qrcode_base64  = $gerapix["encodedImage"];
							
							$emv1 = str_replace(" ", "%20", $emv);
						    $qrcode_image = 'https://chart.googleapis.com/chart?cht=qr&chs=500x500&chld=L|0&chl=' . $emv1;

							if($result == "PENDING") {
							
							$add = mysqli_query($mysqli, "INSERT INTO asaas (idc, status, instancia, data, valor, idp, qrcode, linhad) VALUES ('$idacli', '$status', '$idcob', '$created_date', '$value_cents', '$transaction_id', '$qrcode_base64', '$emv')");
							
							}
				}
	}
	
	if($pagamentos == "mercadopago") {
	
	
		// GERA COBRANCA NO MP
		
			/*$curl = curl_init();
		
			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://api.mercadopago.com/v1/payments',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
				  "transaction_amount": '.$parcela.',
				  "description": "PAGAMENTO MENSALIDADE '.$primeiroNome.'",
				  "payment_method_id": "pix",
				  "payer": {
					"email": "mxdinelly@gmail.com",
					"first_name": "'.$primeiroNome.'",
					"last_name": "'.$ultimoNome.'",
					"identification": {
						"type": "CPF",
						"number": ""
					},
				  }
				}',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json',
				'Authorization: Bearer '.$tokenmp.'',
				'X-Idempotency-Key: '.$idempotency.'',
			  ),
			));
			
			$response = curl_exec($curl);
			  
			$response = json_decode($response, true);
		
			curl_close($curl);*/
			
			$curl = curl_init();
						
							curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                            curl_setopt_array($curl, array(
                              CURLOPT_URL => 'https://api.mercadopago.com/v1/payments',
                              CURLOPT_RETURNTRANSFER => true,
                              CURLOPT_ENCODING => '',
                              CURLOPT_MAXREDIRS => 10,
                              CURLOPT_TIMEOUT => 0,
                              CURLOPT_FOLLOWLOCATION => true,
                              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                              CURLOPT_CUSTOMREQUEST => 'POST',
                              CURLOPT_POSTFIELDS =>'{
								  "transaction_amount": '.$parcela.',
								  "description": "PAGAMENTO MENSALIDADE '.$primeiroNome.'",
								  "payment_method_id": "pix",
								  "payer": {
									"email": "mxdinelly@gmail.com",
									"first_name": "'.$primeiroNome.'",
									"last_name": "'.$ultimoNome.'",
									"identification": {
										"type": "CPF",
										"number": ""
									}
								  }
								}',
                              CURLOPT_HTTPHEADER => array(
                                'Content-Type: application/json',
                                'X-Idempotency-Key: '. $idempotency,
                                'Authorization: Bearer '. $tokenmp
                              ),
                            ));
                            
                            $response = curl_exec($curl);
							  
							$response = json_decode($response, true);
						    //echo $response;
							curl_close($curl);
			  
			$result         = $response["status"];
			$transaction_id = $response["id"];
			$created_date   = date("Y-m-d H:i:s");
			$status         = $response["status"];
			$value_cents    = $response["transaction_details"]["total_paid_amount"];
			$emv            = $response["point_of_interaction"]["transaction_data"]["qr_code"];
			
			$qrcode_base64  = $response["point_of_interaction"]["transaction_data"]["qr_code_base64"];
			
      $emv1 = str_replace(" ", "%20", $emv);
	    $qrcode_image = 'https://chart.googleapis.com/chart?cht=qr&chs=500x500&chld=L|0&chl=' . $emv1;

			if($result == "pending") {
			
			$add = mysqli_query($mysqli, "INSERT INTO mercadopago (idc, status, instancia, data, valor, idp, qrcode, linhad) VALUES ('$idcli', '$status', '$idcob', '$created_date', '$value_cents', '$transaction_id', '$qrcode_base64', '$emv')");
			
			} 
		
		}
		
		
		// MENSAGEM DE COBRANCA
    
        $linkcob = $url_servidor."/pagamento/?cob=".$idcob."";							
    
        $buscamsg  = mysqli_query($mysqli, "SELECT msg FROM mensagens WHERE tipo='".$tipocob."' AND idu = '".$val['idm']."'");
        
        $buscamsg = mysqli_fetch_array($buscamsg);
        														
        $search  = array('#NOME#', '#VENCIMENTO#', '#VALOR#', '#LINK#', '#EMPRESA#', '#CNPJ#', '#ENDERECO#', '#CONTATO#');
        $replace = array($primeiroNome." ".$ultimoNome, $data2x, $parcela, $linkcob, $empnome, $empcnpj, $empende, $empcomt);
        $textomsg = str_replace($search, $replace, $buscamsg['msg']);
        									
        //$textomsg = str_replace("\r\n","\\n",$textomsg);
    
    // FIM MENSAGEM DE COBRANCA
    
    // MSG1
    
        //if($msg1 == "1") {
        
            /*$curl = curl_init();
            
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
            curl_close($curl);*/

            sendWaText($urlapi, $apikey, $tokenapi, $celular, $textomsg);
        
        //}
    
    // FIM MSG1
	
	//if($pagamentos == "1") {
	
	// MSG2
    
        if($msg2 == "1") {
        
        /*$curl = curl_init();
        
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
					"text": "'.$emv.'"
				}
			}',
			  CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json',
				'apikey: '.$apikey .''
			  ),
        ));
        								
        $response = curl_exec($curl);
        curl_close($curl);*/
        $textomsg = $emv;

        sendWaText($urlapi, $apikey, $tokenapi, $celular, $textomsg);
        
        }
    
    // FIM MSG2
	
	// MSG3
    
        if($msg3 == "1") {
        
        /*$curl = curl_init();
        
    
        curl_setopt_array($curl, array(
          CURLOPT_URL => $urlapi."/message/sendMedia/AbC123".$tokenapi,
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
        "presence": "composing"
    },
    "mediaMessage": {
        "mediatype": "image",
        "caption": "Pague agora via pix. Leia o QRCode",
        "media": "'.$qrcode_base64.'"
    }
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'apikey: '.$apikey .''
  ),
          
		  
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);*/
        sendWaImg($urlapi, $tokenapi, $apikey, $qrcode_image, $celular);
        
        }
    
    // FIM MSG3
	
	
	//}
	
	
	// MSG4
        
            $textomsg = $msfg = "*ATENÇÃO* Esta é uma mensagem automática e não precisa ser respondida.
    
*Caso já tenha efetuado o pagamento por favor desconsidere esta cobrança.*";
            
            //$msfg = str_replace("\r\n","\\n",$msfg);
            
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
					"text": "'.$msfg.'"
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
  sendWaText($urlapi, $apikey, $tokenapi, $celular, $textomsg);
  if($_POST["tipoc"] == 'userc'){
    header("location: ./admin/ver_financeiro?financeiro=active&sucesso=ok&vercli=".$dcob."");
    exit;
  }else{
    header("location: ./admin/ver_financeiro?financeiro=active&sucesso=ok&veruse=".$dcob."");
    exit;
  } 
header("location: ./admin/contas_receber");
exit;
}
?>