<?php
session_start();
require_once "db/conexao.php";
$ENV = parse_ini_file('.env', true);

if(isset($_SESSION["cod_id"])){ 
	header("location: admin/"); 
	exit;
}

function validateInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return $input;
}
if(isset($_POST["loginCPF"]))  {

  
	
	$login_cpf = validateInput($_POST['loginCPF']);
  $login_sn1 = validateInput($_POST['loginSENHA']);
    
  $login_snh 	= sha1($login_sn1);
  
  $query = "SELECT * FROM usuarios WHERE login = '$login_cpf' AND senha='$login_snh'";
  $query = mysqli_query($mysqli, $query);
  $count_user = mysqli_num_rows($query);
  $usuario = mysqli_fetch_array($query);
  //  $vencimento = $secret['vencimento'];
	//$buscauser       = mysqli_query($mysqli, "SELECT id FROM carteira WHERE login='$login_cpf' AND senha='$login_snh' AND status='1'");
	//$count_user      = $buscauser->rowCount();
	//$dadoscliente 	 = $buscauser->mysqli_fetch_array($);

  /********************** TRATAMENTO PARA FATURAS PENDENTES *************************/
  //$emprestimos	= mysqli_query($mysqli, "SELECT * FROM financeiro1 WHERE idc = '".$usuario['id']."'");
			  //while ($dadosemprestimos = mysqli_fetch_array($emprestimos)) {
//echo "1";
  //$buscafin2  = mysqli_query($mysqli, "SELECT * FROM financeiro2 WHERE chave='".$dadosemprestimos['chave']."' AND status='1' LIMIT 1");
/*$buscafin2  = mysqli_query($mysqli, "SELECT * FROM financeiro2 WHERE status= '1' AND idu='".$usuario['id']."'");
					while ($buscafin23 = mysqli_fetch_array($buscafin2)) {
            //echo "2";
					
					$data1 = date("d/m/Y");
					$data2 = $buscafin23['datapagamento'];
					// transforma a data do formato BR para o formato americano, ANO-MES-DIA
					$data1 = implode('-', array_reverse(explode('/', $data1)));
					$data2 = implode('-', array_reverse(explode('/', $data2)));

					// converte as datas para o formato timestamp
					$d1 = strtotime($data1);
					$d2 = strtotime($data2);

					if($d2 < $d1) {
            //echo "atrazado";
            header("location: login.php?erro=atrazado"); 
	          exit; 
          }
        }
      //}*/
  /**********************************************************************************/

 	if ($count_user 	>=1 ) {
  
  $_SESSION["cod_id"] = $usuario['id']; 
	header("location: admin/"); 
	exit;
	} else {
	header("location: login.php?erro=login"); 
	exit; 
	}
}
?> 

<!DOCTYPE html>
<html lang="pt-br" class="light-style layout-wide  customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title><?php echo $ENV['WEBSITE_NAME']; ?></title>

    
    <meta name="description" content="<?php echo $ENV['DESCRIPTION']; ?>" />
    <meta name="keywords" content="<?php echo $ENV['KEYWORDS']; ?>">
    <!-- Canonical SEO -->
    <link rel="canonical" href="<?php echo $ENV['WEBSITE']; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico" />
    <!-- Canonical SEO -->
    <link rel="canonical" href="https://themeselection.com/item/sneat-bootstrap-html-admin-template/">
    
    
    
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    
    <!-- Vendors CSS -->
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="assets/vendor/libs/typeahead-js/typeahead.css" /> 
    <!-- Vendor -->
<link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="assets/vendor/libs/typeahead-js/typeahead.css" /> 
    <link rel="stylesheet" href="assets/vendor/libs/select2/select2.css" />
<link rel="stylesheet" href="assets/vendor/libs/%40form-validation/umd/styles/index.min.css" />
<link rel="stylesheet" href="assets/vendor/libs/bs-stepper/bs-stepper.css" />
    <!-- Page CSS -->
    <!-- Page -->
<link rel="stylesheet" href="assets/vendor/css/pages/page-auth.css">

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="assets/vendor/js/template-customizer.js"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="assets/js/config.js"></script>
    
</head>

<body>

  <!-- Content -->

<div class="authentication-wrapper authentication-cover">
  <div class="authentication-inner row m-0">
    <!-- /Left Text -->
    <div class="d-none d-lg-flex col-lg-7 col-xl-8 align-items-center p-5">
      <div class="w-100 d-flex justify-content-center">
        <img src="assets/img/illustrations/boy-with-rocket-light.png" class="img-fluid" alt="Login image" width="700" data-app-dark-img="illustrations/boy-with-rocket-dark.png" data-app-light-img="illustrations/boy-with-rocket-light.png">
      </div>
    </div>
    <!-- /Left Text -->

    <!-- Login -->
    <div class="d-flex col-12 col-lg-5 col-xl-4 align-items-center authentication-bg p-sm-5 p-4">
      <div class="w-px-400 mx-auto">
        <!-- Logo -->
        <div class="app-brand mb-5">
          <a href="index.php" class="app-brand-link gap-2">
            <span class="app-brand-logo demo">
            <img width="180" src="assets/img/logo.png">
            </span>
          </a>
        </div>
        <!-- /Logo -->
        <h4 class="mb-2">Bem vindo ao <?php echo $ENV['WEBSITE_NAME']; ?>! 👋</h4>
        <p class="mb-4">Faça login em sua conta e comece a aventura</p>

        <form id="formAuthentication" class="mb-3" action="" method="POST">
          <div class="mb-3">
            <label for="login" class="form-label">Usuário</label>
            <input type="text" class="form-control" id="login" name="loginCPF" placeholder="Digite seu Usuário" autofocus>
          </div>
          <div class="mb-3 form-password-toggle">
            <div class="d-flex justify-content-between">
              <label class="form-label" for="password">Senha</label>
              <a type="button" data-bs-toggle="modal" data-bs-target="#enableOTP" href="#">
                <small>Esqueceu sua senha?</small>
  </a>
            </div>
            <div class="input-group input-group-merge">
              <input type="password" id="senha" class="form-control" name="loginSENHA" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
          </div>
          <?php if(isset($_GET["erro"]) && $_GET["erro"] == 'login')  { ?>
          <div class="form-group" style="color:#FF0000">
            <span class="text-danger">Login ou Senha incorreto</span>
          </div>
          
          <?php }elseif(isset($_GET["erro"]) && $_GET["erro"] == 'atrazado'){ ?>
            <div class="form-group" style="color:#FF0000">
            <span class="text-danger">Usuário possui fatura pendente.</span>
          </div>
          <?php } ?>
          
          <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember-me">
              <label class="form-check-label" for="remember-me">
                Lembre-me
              </label>
            </div>
          </div>
          <button class="btn btn-primary d-grid w-100">
            Entrar
          </button>
        </form>

        <p class="text-center">
          <span>Novo na plataforma?</span>
          <a href="#"  data-bs-toggle="modal" data-bs-target="#createApp">
            <span>Crie uma conta grátis</span>
          </a>
        </p>

        <!--div class="divider my-4">
          <div class="divider-text">or</div>
        </div>

        <div class="d-flex justify-content-center">
          <a href="javascript:;" class="btn btn-icon btn-label-facebook me-3">
            <i class="tf-icons bx bxl-facebook"></i>
          </a>

          <a href="javascript:;" class="btn btn-icon btn-label-google-plus me-3">
            <i class="tf-icons bx bxl-google-plus"></i>
          </a>

          <a href="javascript:;" class="btn btn-icon btn-label-twitter">
            <i class="tf-icons bx bxl-twitter"></i>
          </a>
        </div-->
      </div>
    </div>
    <!-- /Login -->
  </div>
</div>

<!-- / Content -->

<!-- Enable OTP Modal -->
<div class="modal fade" id="enableOTP" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-simple modal-enable-otp modal-dialog-centered">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-4">
          <h3 class="mb-5">Recuperar acesso a conta</h3>
          <div id="campo2"></div>

          <div id="alert2" style="display:none" class="alert alert-success mb-3" role="alert">
              <div class="d-flex">
                <span class="badge badge-center rounded-pill bg-success border-label-success p-3 me-2"><i class="bx bx-check fs-4"></i></span>
                <div class="flex-grow-1 ps-1">
                  <div class="fw-medium fs-5 mb-2">Sucesso!</div>
                  <ul class="list-unstyled mb-0">
                    <li id="msg2"></li>
                  </ul>
                </div>
              </div>
          </div>

          <div id="alert3" style="display:none" class="alert alert-danger mb-3" role="alert">
              <div class="d-flex">
                <span class="badge badge-center rounded-pill bg-danger border-label-danger p-3 me-2"><i class="bx bx-x fs-4"></i></span>
                <div class="flex-grow-1 ps-1">
                  <div class="fw-medium fs-5 mb-2">Erro!</div>
                  <ul class="list-unstyled mb-0">
                    <li id="msg3"></li>
                  </ul>
                </div>
              </div>
          </div>
        </div>
        <h6>Verifique o seu número de Whatsapp</h6>
        <p>Digite o login e o número do seu Whatsapp lhe enviaremos uma nova senha.</p>
        <form id="enableOTPForm" class="row g-3" onsubmit="return false">
        <!--form id="enableOTPForm" class="row g-3" action="admin/classes/assinante_exe.php" method="post"-->
        <div class="col-12">
            <label class="form-label" for="modalEnableOTPPhone">Login</label>
            <div class="input-group input-group-merge">
              <input type="text" id="login2" name="login2" class="form-control phone-number-otp-mask" placeholder="123456" />
            </div>
          </div>
          <div class="col-12">
            <label class="form-label" for="modalEnableOTPPhone">Whatsapp</label>
            <div class="input-group input-group-merge">
              <span class="input-group-text">+55</span>
              <input type="text" id="celular" maxlength="11" name="celular" class="form-control phone-number-otp-mask" placeholder="9292096875" />
            </div>
          </div>
          <div class="col-12">
            <button id="btsave2" onclick="recuperaConta()" type="button" class="btn btn-primary me-sm-3 me-1">Enviar</button>
            <button type="reset" class="btn btn-label-danger" data-bs-dismiss="modal" aria-label="Close">Fechar</button>
          
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!--/ Enable OTP Modal -->

<!-- Create App Modal -->
<div class="modal fade" id="createApp" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-simple modal-upgrade-plan">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body p-2">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center">
          <h3 class="mb-2">Criar Conta</h3>
          <p>Siga as etapas abaixo para criar sua conta.</p>
          <div id="campo"></div>

          <div id="alert" style="display:none" class="alert alert-success mb-3" role="alert">
              <div class="d-flex">
                <span class="badge badge-center rounded-pill bg-success border-label-success p-3 me-2"><i class="bx bx-check fs-4"></i></span>
                <div class="flex-grow-1 ps-1">
                  <div class="fw-medium fs-5 mb-2">Sucesso!</div>
                  <ul class="list-unstyled mb-0">
                    <li id="msg"></li>
                  </ul>
                </div>
              </div>
          </div>

          <div id="alert1" style="display:none" class="alert alert-danger mb-3" role="alert">
              <div class="d-flex">
                <span class="badge badge-center rounded-pill bg-danger border-label-danger p-3 me-2"><i class="bx bx-x fs-4"></i></span>
                <div class="flex-grow-1 ps-1">
                  <div class="fw-medium fs-5 mb-2">Erro!</div>
                  <ul class="list-unstyled mb-0">
                    <li id="msg1"></li>
                  </ul>
                </div>
              </div>
          </div>

        </div>
        <!-- App Wizard -->
        <div id="wizard-create-app" class="bs-stepper vertical mt-2 shadow-none border-0">
          <div class="bs-stepper-header border-0 p-1">
            <div class="step" data-target="#details">
              <button type="button" class="step-trigger">
                <span class="bs-stepper-circle"><i class="bx bx-file fs-5"></i></span>
                <span class="bs-stepper-label">
                  <span class="bs-stepper-title text-uppercase">Empresa</span>
                  <span class="bs-stepper-subtitle">Detalhes da Empresa</span>
                </span>
              </button>
            </div>
            
            <div class="line"></div>
            <div class="step" data-target="#billing">
              <button type="button" class="step-trigger">
                <span class="bs-stepper-circle"><i class="bx bx-credit-card fs-5"></i></span>
                <span class="bs-stepper-label">
                  <span class="bs-stepper-title text-uppercase">Pagamento</span>
                  <span class="bs-stepper-subtitle">Detalhes do Gateway</span>
                </span>
              </button>
            </div>
            
            <div class="line"></div>
            <div class="step" data-target="#database">
              <button type="button" class="step-trigger">
                <span class="bs-stepper-circle"><i class="bx bx-data fs-5"></i></span>
                <span class="bs-stepper-label">
                  <span class="bs-stepper-title text-uppercase">Conexão</span>
                  <span class="bs-stepper-subtitle">API Whatsapp</span>
                </span>
              </button>
            </div>
            <div class="line"></div>
            <div class="step" data-target="#frameworks">
              <button type="button" class="step-trigger">
                <span class="bs-stepper-circle"><i class="bx bx-list-check fs-5"></i></span>
                <span class="bs-stepper-label">
                  <span class="bs-stepper-title text-uppercase">Planos</span>
                  <span class="bs-stepper-subtitle">Selecione um Plano</span>
                </span>
              </button>
            </div>
            <div class="line"></div>
            <div class="step" data-target="#submit">
              <button type="button" class="step-trigger">
                <span class="bs-stepper-circle"><i class="bx bx-check fs-5"></i></span>
                <span class="bs-stepper-label">
                  <span class="bs-stepper-title text-uppercase">Salvar</span>
                  <span class="bs-stepper-subtitle">Enviar dados</span>
                </span>
              </button>
            </div>
          </div>
          <div class="bs-stepper-content p-1">
            <!--form method="post" action="admin/classes/assinante_exe.php"-->
            <form onsubmit="return false">
              <!-- Empresa -->
              <?php if(isset($_GET['ref'])){ ?>
              <input type="hidden" name="ref" id="ref" value="<?php echo $_GET['ref']; ?>">
              <?php }else{ ?>
                <input type="hidden" name="ref" id="ref" value="1">
                <?php } ?>
                <div id="details" class="content pt-3 pt-lg-0">
                <div class="mb-3">
                  <input type="text" class="form-control form-control-lg" name="responsavel" id="responsavel" placeholder="Nome do responsável" required>
                </div>
                <div class="mb-3">
                  <input type="text" class="form-control form-control-lg" name="empresa" id="empresa" placeholder="Nome da empresa" required>
                </div>
                <div class="mb-3">
                  <input type="text" class="form-control form-control-lg" name="cnpj" id="cnpj" placeholder="CNPJ / CNPJ">
                </div>
                <div class="mb-3">
                <div class="input-group input-group-merge has-validation">
                <span class="input-group-text">+55</span>
                  <input type="text" maxlength="11" class="form-control form-control-lg" name="contato" id="contato" placeholder="Número comercial" required>
                  </div>
                </div>
                <div class="mb-3">
                  <input type="text" class="form-control form-control-lg" name="enderecom" id="enderecocom" placeholder="Endereço comercial: Opcional">
                </div>
                
                <h5>Categoria</h5>
                <ul class="p-0 m-0">
                  
                  <li class="d-flex align-items-start mb-3">
                    <div class="badge bg-label-success p-2 me-3 rounded"><i class="bx bx-cart bx-sm"></i></div>
                    <div class="d-flex justify-content-between w-100 flex-wrap gap-2">
                      <div class="me-2">
                        <h6 class="mb-0">eCommerce</h6>
                        <small class="text-muted">Woocommerce, Lojas virtuais.</small>
                      </div>
                      <div class="d-flex align-items-center">
                        <div class="form-check form-check-inline">
                          <input name="categoria" id="categoria" class="form-check-input" type="radio" value="ecommerce" />
                        </div>
                      </div>
                    </div>
                  </li>
                  <li class="d-flex align-items-start mb-3">
                    <div class="badge bg-label-danger p-2 me-3 rounded"><i class="bx bx-laptop bx-sm"></i></div>
                    <div class="d-flex justify-content-between w-100 flex-wrap gap-2">
                      <div class="me-2">
                        <h6 class="mb-0">Serviços de TV</h6>
                        <small class="text-muted">Stremme, Canais, Filmes.</small>
                      </div>
                      <div class="d-flex align-items-center">
                        <div class="form-check form-check-inline">
                          <input name="categoria" id="categoria" class="form-check-input" type="radio" value="iptv" checked />
                        </div>
                      </div>
                    </div>
                  </li>
                  <li class="d-flex align-items-start mb-3">
                    <div class="badge bg-label-info p-2 me-3 rounded"><i class="bx bx-file bx-sm"></i></div>
                    <div class="d-flex justify-content-between w-100 flex-wrap gap-2">
                      <div class="me-2">
                        <h6 class="mb-0">Outros</h6>
                        <small class="text-muted">CRM, outro serviços.</small>
                      </div>
                      <div class="d-flex align-items-center">
                        <div class="form-check form-check-inline">
                          <input name="categoria" id="categoria" class="form-check-input" type="radio" value="outros" />
                        </div>
                      </div>
                    </div>
                  </li>
                </ul>
                <div class="col-12 d-flex justify-content-between mt-4">
                  <button class="btn btn-label-secondary btn-prev" disabled> <i class="bx bx-left-arrow-alt bx-xs me-sm-1 me-0"></i>
                    <span class="align-middle d-sm-inline-block d-none">Voltar</span>
                  </button>
                  <button class="btn btn-primary btn-next" > <span class="align-middle d-sm-inline-block d-none me-sm-1">Avançar</span> <i class="bx bx-right-arrow-alt bx-xs"></i></button>
                </div>
              </div>

              <!-- Frameworks -->
              <div id="frameworks" class="content pt-3 pt-lg-0">
                <h5>Planos</h5>
                <ul class="p-0 m-0">

                  <?php
                  $clientes	= mysqli_query($mysqli, "SELECT * FROM categoria WHERE idu = '1' AND nome = 'Free' ORDER BY valor ASC");
                  while ($dadosclientes = mysqli_fetch_array($clientes)) {
                  ?>
                  <li class="d-flex align-items-start mb-3">
                    <div class="badge bg-label-success p-2 me-3 rounded"><i class="bx bx-cart bx-sm"></i></div>
                    <div class="d-flex justify-content-between w-100 flex-wrap gap-2">
                      <div class="me-2">
                        <h6 class="mb-0"><?php echo $dadosclientes['nome'];?></h6>
                        <small class="text-muted">Clientes: <?php echo $dadosclientes['clientes'];?></small>
                        <p class="text-muted">R$<?php echo number_format($dadosclientes['valor'], 2, ',', '.');?></p>
                      </div>
                      <div class="d-flex align-items-center">
                        <div class="form-check form-check-inline">
                          <input name="plano" id="plano" class="form-check-input" type="radio" value="<?php echo $dadosclientes['id'];?>" checked/>
                        </div>
                      </div>
                    </div>
                  </li>
                  <?php } ?>
                </ul>

                <div class="col-12 d-flex justify-content-between mt-4">
                  <button class="btn btn-label-secondary btn-prev"> <i class="bx bx-left-arrow-alt bx-xs me-sm-1 me-0"></i> <span class="align-middle d-sm-inline-block d-none">Voltar</span> </button>
                  <button class="btn btn-primary btn-next"> <span class="align-middle d-sm-inline-block d-none me-sm-1">Avançar</span> <i class="bx bx-right-arrow-alt bx-xs"></i></button>
                </div>
              </div>

              <!-- billing -->
              <div id="billing" class="content">
                <div id="AppNewCCForm" class="row g-3 pt-3 pt-lg-0 mb-5" onsubmit="return false">
                  <div class="col-12">
                    <div class="input-group input-group-merge">
                      <input name="tokenmp" id="tokenmp" class="form-control" type="text" placeholder="Token gateway (OPCIONAL)" aria-describedby="modalAppAddCard" />
                      <span class="input-group-text cursor-pointer p-1" id="modalAppAddCard"><span class="app-card-type"></span></span>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="input-group input-group-merge">
                      <select name="gateway" id="gateway" class="form-control">
                      <option value="mercadopago">Mercado Pago</option>
                      <option value="asaas">Asaas</option>
                      </select>
                      <span class="input-group-text cursor-pointer p-1" id="modalAppAddCard"><span class="app-card-type"></span></span>
                    </div>
                  </div>
                  <div class="col-12">
                    <label class="switch">
                      <input type="checkbox" name="qr" value="1" id="qr" class="switch-input" >
                      <span class="switch-toggle-slider">
                        <span class="switch-on"></span>
                        <span class="switch-off"></span>
                      </span>
                      <span class="switch-label">Ativar envio do QRCode?</span>
                    </label>
                  </div>
                </div>
                <div class="col-12 d-flex justify-content-between mt-4">
                  <button class="btn btn-label-secondary btn-prev"> <i class="bx bx-left-arrow-alt bx-xs me-sm-1 me-0"></i> <span class="align-middle d-sm-inline-block d-none">Voltar</span> </button>
                  <button class="btn btn-primary btn-next"> <span class="align-middle d-sm-inline-block d-none me-sm-1">Avançar</span> <i class="bx bx-right-arrow-alt bx-xs"></i></button>
                </div>
              </div>

              <!-- Database -->
              <div id="database" class="content pt-3 pt-lg-0">
                <div class="mb-3">
                  <div class="input-group input-group-merge has-validation">
                <span class="input-group-text">+55</span>
                  <input type="number" maxlength="11" class="form-control form-control-lg" name="whatsapp" id="whatsapp" placeholder="Whatsapp : Conectar a API Whatsapp" required>
                  </div>
                </div>
                <h5 id="valido"></h5>
                <div class="col-12 d-flex justify-content-between mt-4">
                  <button class="btn btn-label-secondary btn-prev"> <i class="bx bx-left-arrow-alt bx-xs me-sm-1 me-0"></i> <span class="align-middle d-sm-inline-block d-none">Voltar</span> </button>
                  <button class="btn btn-primary btn-next"> <span class="align-middle d-sm-inline-block d-none me-sm-1">Avançar</span> <i class="bx bx-right-arrow-alt bx-xs"></i></button>
                </div>
              </div>

              

              <!-- submit -->
              <div id="submit" class="content text-center pt-3 pt-lg-0">
                <h5 class="mb-2 mt-3">Finalizar</h5>
                <p>Salvar e que comece as cobranças.</p>
                <!-- image -->
                <img src="assets/img/illustrations/man-with-laptop-light.png" alt="Create App img" width="200" class="img-fluid" data-app-light-img="illustrations/man-with-laptop-light.png" data-app-dark-img="illustrations/man-with-laptop-dark.png">
                <div class="col-12 d-flex justify-content-between mt-4 pt-2">
                  <div id="btsave">
                  <button class="btn btn-label-secondary btn-prev"> <i class="bx bx-left-arrow-alt bx-xs me-sm-1 me-0"></i> <span class="align-middle d-sm-inline-block d-none">Voltar</span> </button>
                  <button onclick="salvaRegistro()" class="btn btn-success"> <span class="align-middle d-sm-inline-block d-none">Salvar</span> <i class="bx bx-check bx-xs ms-sm-1 ms-0"></i> </button>
                  </div>
                  <div style="display:none" id="btclose">
                  <button class="btn btn-label-success" data-bs-dismiss="modal" aria-label="Close"> <i class="bx bx-x bx-xs me-sm-1 me-0"></i> <span class="align-middle d-sm-inline-block d-none">Finalizar</span> </button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!--/ App Wizard -->
    </div>
  </div>
</div>
<!--/ Create App Modal -->
  
  <div class="buy-now">
    <a href="#" data-bs-toggle="modal" data-bs-target="#createApp" class="btn btn-danger btn-buy-now">Assine Agora!</a>
  </div>
  

  

  <!-- Core JS -->
  <!-- build:js assets/vendor/js/core.js -->
  
  <script src="assets/vendor/libs/jquery/jquery.js"></script>
  <script src="assets/vendor/libs/popper/popper.js"></script>
  <script src="assets/vendor/js/bootstrap.js"></script>
  <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
  <script src="assets/vendor/libs/hammer/hammer.js"></script>
  <script src="assets/vendor/libs/i18n/i18n.js"></script>
  <script src="assets/vendor/libs/typeahead-js/typeahead.js"></script>
  <script src="assets/vendor/js/menu.js"></script>
  
  <!-- endbuild -->

  <!-- Vendors JS -->
  <script src="assets/vendor/libs/cleavejs/cleave.js"></script>
<script src="assets/vendor/libs/cleavejs/cleave-phone.js"></script>
<script src="assets/vendor/libs/select2/select2.js"></script>
<script src="assets/vendor/libs/%40form-validation/umd/bundle/popular.min.js"></script>
<script src="assets/vendor/libs/%40form-validation/umd/plugin-bootstrap5/index.min.js"></script>
<script src="assets/vendor/libs/%40form-validation/umd/plugin-auto-focus/index.min.js"></script>
<script src="assets/vendor/libs/bs-stepper/bs-stepper.js"></script>
  <!-- Main JS -->
  <script src="assets/js/main.js"></script>
  

  <!-- Page JS -->
  <script src="assets/js/pages-auth.js"></script>
<script src="assets/js/modal-create-app.js"></script>
  <script>
    function salvaRegistro() {
    // Obter os valores dos campos do formulário
    var responsavel = $("#responsavel").val();
    var empresa = $("#empresa").val();
    var contato = $("#contato").val();
    var whatsapp = $("#whatsapp").val();
    var tokenmp = $("#tokenmp").val();
    var qr = $("#qr").val();
    var cnpj = $("#cnpj").val();
    var nomecom = $("#nomecom").val();
    var enderecom = $("#enderecom").val();
    var categoria = $("#categoria").val();
    var plano = $("#plano").val();
    var gateway = $("#gateway").val();
    var ref = $("#ref").val();

    var params = { ref: ref, gateway: gateway, responsavel: responsavel, plano: plano, tokenmp: tokenmp, empresa: empresa, contato: contato, whatsapp: whatsapp, cnpj: cnpj, nomecom: nomecom, enderecom: enderecom, categoria: categoria, qr: qr };
    
    /*if(cnpj == ''){
      document.getElementById("campo").innerHTML = '<span class="text-danger">Campo CPF/CNPJ obrigatório</span>';
      var element = document.getElementById("cnpj");
      element.classList.add("is-invalid");
      return document.getElementById("cnpj").focus(); // default:
    }*/
    if(responsavel == ''){
      document.getElementById("campo").innerHTML = '<span class="text-danger">Campo responsavel obrigatório</span>';
      var element = document.getElementById("responsavel");
      element.classList.add("is-invalid");
      return document.getElementById("responsavel").focus(); // default:
    }
    if(empresa == ''){
      document.getElementById("campo").innerHTML = '<span class="text-danger">Campo empresa obrigatório</span>';
      var element = document.getElementById("empresa");
      element.classList.add("is-invalid");
      return document.getElementById("empresa").focus(); // default:
    }
    if(cnpj == ''){
      document.getElementById("campo").innerHTML = '<span class="text-danger">Campo cpf/cnpj obrigatório</span>';
      var element = document.getElementById("cnpj");
      element.classList.add("is-invalid");
      return document.getElementById("cnpj").focus(); // default:
    }
    if(contato == ''){
      document.getElementById("campo").innerHTML = '<span class="text-danger">Campo contato obrigatório</span>';
      var element = document.getElementById("contato");
      element.classList.add("is-invalid");
      return document.getElementById("contato").focus(); // default:
    }
    /* if(tokenmp == ''){
      document.getElementById("campo").innerHTML = '<span class="text-danger">Campo Token Mercado Pago obrigatório</span>';
      var element = document.getElementById("tokenmp");
      element.classList.add("is-invalid");
      return document.getElementById("tokenmp").focus(); // default:
    }*/
    if(whatsapp == ''){
      document.getElementById("campo").innerHTML = '<span class="text-danger">Campo whatsapp obrigatório</span>';
      var element = document.getElementById("whatsapp");
      element.classList.add("is-invalid");
      return document.getElementById("whatsapp").focus(); // default:
    }
   
    // Enviar os dados para o arquivo PHP usando AJAX
    $.ajax({
        type: "POST",
        url: "admin/classes/assinante_exe.php", // Substitua pelo nome do seu arquivo PHP
        data: params,
        success: function (response) {
          //alert(response)
            // Exibir a mensagem de sucesso ou erro
            //var status = $("#mensagem").html(response);
			//console.log(response);
    	//window.location.href='./categorias';
      //alert(response);
      if(response == 200){
      document.getElementById("msg").innerHTML = 'Conta criada com sucesso!<br> Verifique seu Whatsapp: <a href="whatsapp://'+whatsapp+'">'+whatsapp+'</a>';
      document.getElementById("alert").style = 'display:block';
      document.getElementById("btsave").style = 'display:none';
      document.getElementById("btclose").style = 'display:block';
      setTimeout(function(){
          location.reload();
      }, 2000); // 3000 milliseconds = 3 seconds
      }
      
      if(response == 201){
      document.getElementById("msg1").innerHTML = 'Não foi possível validar seu cadastro, contate seu revendedor!';
      document.getElementById("alert1").style = 'display:block';
      }

      if(response == 202){
      document.getElementById("msg1").innerHTML = 'Não foi possível validar seu cadastro!';
      document.getElementById("alert1").style = 'display:block';
      }
      
      if(response == 203){
      document.getElementById("msg1").innerHTML = 'Não foi possível validar seu cadastro. Erro na comunicação com o asaas, contate seu revendedo!';
      document.getElementById("alert1").style = 'display:block';
      }
      
      if(response == 204){
      document.getElementById("msg1").innerHTML = 'CPF/CNPJ informádo não é válido!';
      document.getElementById("alert1").style = 'display:block';
      }
      if(response == 205){
      document.getElementById("msg1").innerHTML = 'CPF/CNPJ já cadastrado!';
      document.getElementById("alert1").style = 'display:block';
      }
      if(response == 206){
      document.getElementById("msg1").innerHTML = 'Númedo de telefone já cadastrado!';
      document.getElementById("alert1").style = 'display:block';
      }
      if(response == 207){
      document.getElementById("msg1").innerHTML = 'Númedo de whatsapp já cadastrado!';
      document.getElementById("alert1").style = 'display:block';
      }

      if(response != 200 && response != 201 && response != 202 && response != 203 && response != 204 && response != 205 && response != 206 && response != 207){
      document.getElementById("msg1").innerHTML = 'Não foi possível validar seu cadastro';
      document.getElementById("alert1").style = 'display:block';
      }
      }
    });
  }
  </script>

<script>
    function recuperaConta() {
    // Obter os valores dos campos do formulário
    var celular = $("#celular").val();
    var login2 = $("#login2").val();
    var recupera = "ok";
    
    var params = { celular: celular, login2: login2, recupera: recupera };

    if(celular == ''){
      document.getElementById("campo2").innerHTML = '<span class="text-danger">Campo whatsapp obrigatório</span>';
      var element = document.getElementById("celular");
      element.classList.add("is-invalid");
      return document.getElementById("celular").focus(); // default:
    }
    if(login2 == ''){
      document.getElementById("campo2").innerHTML = '<span class="text-danger">Campo login obrigatório</span>';
      var element = document.getElementById("login2");
      element.classList.add("is-invalid");
      return document.getElementById("login2").focus(); // default:
    }
   
    // Enviar os dados para o arquivo PHP usando AJAX
    $.ajax({
        type: "POST",
        url: "admin/classes/assinante_exe.php", // Substitua pelo nome do seu arquivo PHP
        data: params,
        success: function (response) {
            // Exibir a mensagem de sucesso ou erro
            //var status = $("#mensagem").html(response);
			//console.log(response);
    	//window.location.href='./categorias';
      //alert(response)
      if(response == 200){
      document.getElementById("msg2").innerHTML = 'Conta recuperada com sucesso!<br> Verifique seu Whatsapp: <a href="whatsapp://'+celular+'">'+celular+'</a>';
      document.getElementById("alert2").style = 'display:block';
      document.getElementById("btsave2").style = 'display:none';
      /*setTimeout(function(){
          location.reload();
      }, 2000); // 3000 milliseconds = 3 seconds*/
      }else{
      document.getElementById("msg3").innerHTML = 'Os dados não coincidem com os registros!';
      document.getElementById("alert3").style = 'display:block';
      }
      }
    });
  }
  </script>
  <?php if(isset($_GET['ref'])){ ?>
  <script>
    $(document).ready(function() {
    $('#createApp').modal('show');
    })
  </script>
  <?php } ?>
</body>


<!-- Mirrored from demos.themeselection.com/sneat-bootstrap-html-admin-template/html/vertical-menu-template/auth-login-cover.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Dec 2023 21:42:53 GMT -->
</html>

<!-- beautify ignore:end -->

