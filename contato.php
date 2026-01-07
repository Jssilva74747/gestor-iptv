<?php
session_start();
date_default_timezone_set('America/Sao_Paulo');

require_once "db/conexao.php"; 
$ENV = parse_ini_file('.env', true);
$API = $ENV['API_SERVER'];
$apikey = $ENV['API_KEY'];
$urlapi = $ENV['API_URL'];
$unique_validador = $ENV['API_UNIQUE']; 

if(isset($_POST['nome'])){
$celular = $_POST['whatsapp'];
$textomsg = $_POST['msg'];
$nome = $_POST['nome'];

$msgfinal = 'Obrigado por nos contatar *' . $nome . '*
em breve entraremos em contato.
Olá meu nome é *' . $nome . '* Segue minha mensagem.
*' . $textomsg .'*';

if($API == 'EVOLUTION'){

/***********VALIDA NÚMERO **********/
$curl = curl_init();
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt_array($curl, array(
  CURLOPT_URL => $urlapi . '/chat/whatsappNumbers/HostShopBR'.$unique_validador,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{
  "numbers": [
    "55'.$celular.'"
  ]
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'apikey: '.$apikey.''
  ),
));

$response = curl_exec($curl);

curl_close($curl);
//echo $response;
$json = json_decode($response, true);
//print_r($json);
if(isset($json['0']['exists']) && $json['0']['exists'] == true){
$number = $json['0']['jid'];
$number = explode('@', $number);
$number[0];

	$n_valido = $number[0];
	$whatsapp = str_replace("+55", "", $n_valido);
	$status = 200;

}
if($status == 200){

//TRATA MENSAGEM
$textomsg = str_replace("\r\n","\\n",$msgfinal);

$curl = curl_init();
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

curl_setopt_array($curl, array(
CURLOPT_URL => $urlapi."/message/sendText/HostShopBR".$unique_validador,
CURLOPT_RETURNTRANSFER => true,
CURLOPT_ENCODING => '',
CURLOPT_MAXREDIRS => 10,
CURLOPT_TIMEOUT => 0,
CURLOPT_FOLLOWLOCATION => true,
CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
CURLOPT_CUSTOMREQUEST => 'POST',
CURLOPT_POSTFIELDS =>'{
  "number": "55'.$whatsapp.'",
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
//echo $response;
curl_close($curl);
  
  $result = json_decode($response, true);


if($result['status'] == 'PENDING'){
  $_SESSION['sucesso'] = '<span class="text-success">Mensagem enviada!</span>';
  header("Location: contato-send.php");
  exit;
}else{
  $_SESSION['error'] = '<span class="text-danger">Não foi possível verificar esse número</span>';
  header("Location: ./#landingContact");
  exit;
}
}else{
  $_SESSION['error'] = '<span class="text-danger">Não foi possível verificar esse número</span>';
  header("Location: ./#landingContact");
  exit;
}
}

if($API == 'ZENDER'){
$curl = curl_init();
	
	curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
  	curl_setopt_array($curl, array(
	  CURLOPT_URL => $urlapi . 'validate/whatsapp?secret='.$apikey.'&unique='.$unique_validador.'&phone=55'.$celular,
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'GET',
	  CURLOPT_HTTPHEADER => array(
		'Cookie: PHPSESSID=c03a6ibluoccstii66j4mir1qo'
	  ),
	));
	
	$response = curl_exec($curl);
	
	curl_close($curl);
	//echo $response;
	//exit;
	$json = json_decode($response, true);
	$n_valido = $json['data']['phone'];
	$whatsapp = str_replace("+55", "", $n_valido);
	$status = $json['status'];


if($status == 200){
    $chat = [
      "secret" => $apikey, // your API secret from (Tools -> API Keys) page
      "account" => $unique_validador,
      "recipient" => '55' . $whatsapp,
      "type" => "text",
      "priority" => "1",
      "message" => $msgfinal
  ];

  $cURL = curl_init($urlapi . "send/whatsapp");
  curl_setopt($cURL, CURLOPT_SSL_VERIFYPEER, false);
  curl_setopt($cURL, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($cURL, CURLOPT_POSTFIELDS, $chat);
  $envio = curl_exec($cURL);
  curl_close($cURL);

  $result = json_decode($envio, true);
  echo $sent = $result['status'];
  //echo $envio;
  if($sent == 200){
    $_SESSION['sucesso'] = '<span class="text-success">Mensagem enviada!</span>';
    header("Location: contato-send.php");
    exit;
}else{
  $_SESSION['error'] = '<span class="text-danger">Não foi possível verificar esse número</span>';
  header("Location: ./#landingContact");
    exit;
}
}else{
  $_SESSION['error'] = '<span class="text-danger">Não foi possível verificar esse número</span>';
  header("Location: ./#landingContact");
    exit;
}
}
}