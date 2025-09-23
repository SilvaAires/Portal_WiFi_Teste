<?php
    include_once __DIR__ . '/../Rotas/Constantes.php';
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutorial de Conexão WiFi</title>
    <link rel="icon" href="https://ravex.com.br/wp-content/uploads/2025/07/cropped-Pin-Ravex-150x150.png">

    <!-- Bootstrap + Material Icons -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="<?=HOME?>src/View/Css/estilo.css">
    <link rel="stylesheet" href="<?=HOME?>src/View/Css/estiloCard.css">
</head>
<body>
    <nav class="custom-navbar">
        <div class="navbar-content">
            <!-- Link para tutorial à esquerda -->
            <div class="nav-left">
                <a href="<?=HOME?>Home" class="nav-link">
                    <i class="material-icons">wifi</i>
                    Página Inicial
                </a>
            </div>
            
            <!-- Logo centralizado -->
            <div class="nav-center">
                <a href="https://ravex.com.br/" target="_blank" class="nav-link">
                    <img src="https://ravex.com.br/wp-content/uploads/2025/07/cropped-Pin-Ravex-150x150.png" alt="Logo" class="nav-logo">
                </a>
                
            </div>
            
        </div>
    </nav>

    <div class="tutorial-container">
        <button class="close-btn" onclick="window.location.href='<?=HOME?>Home'">
            <i class="material-icons">close</i>
        </button>
        <!-- Cabeçalho -->
        <div class="page-header">
            <h1>Tutorial de Conexão WiFi</h1>
            <p class="lead">Siga estes passos para conectar-se à rede Glok - Colaboradores</p>
        </div>

        <!-- Cards em linha -->
        <div class="row">
            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card card-tutorial h-100 position-relative">
                    <span class="step-badge">Motorola</span>
                    <div class="card-img-container">
                        <img src="<?=HOME?>src/View/Imagens/1.png" class="card-img-top" alt="Conectando no WiFi">
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Conectando no WiFi</h3>
                        <div class="card-text">
                            <p>1. Clique em certificado e selecione não validar o certificado</p>
                            <p>2. Preencha os campos:</p>
                            <ul>
                                <li>Identidade: <code>usuario.passado.no.e-mail</code></li>
                                <li>Identidade anônima: <code>usuario.passado.no.e-mail</code></li>
                                <li>Senha: <code>senha.passado.no.e-mail</code></li>
                            </ul>
                            <p>3. Clique em conectar</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card card-tutorial h-100 position-relative">
                    <span class="step-badge">Samsung</span>
                    <div class="card-img-container">
                        <img src="<?=HOME?>src/View/Imagens/2.png" class="card-img-top" alt="Conectando no WiFi">
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Conectando no WiFi</h3>
                        <div class="card-text">
                            <p>1. Preencha os campos:</p>
                            <ul>
                                <li>Identidade: <code>usuario.passado.no.e-mail</code></li>
                                <li>Senha: <code>senha.passado.no.e-mail</code></li>
                            </ul>
                            <p>2. Clique em certificado e selecione não validar o certificado</p>
                            <p>3. Marque <strong>Reconexão automática</strong></p>
                            <p>4. Clique em conectar</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card card-tutorial h-100 position-relative">
                    <span class="step-badge">Iphone</span>
                    <div class="card-img-container">
                        <img src="<?=HOME?>src/View/Imagens/3.png" class="card-img-top" alt="Conectando no WiFi">
                    </div>
                    <div class="card-body">
                        <h3 class="card-title">Conectando no WiFi</h3>
                        <div class="card-text">
                            <p>1. Clique em <strong>Confiar</strong> no certificado</p>
                            <p>2. Prossiga mesmo aparecendo <strong>Não Confiável</strong></p>
                            <p>3. Preencha os campos:</p>
                            <ul>
                                <li>Nome do usuário: <code>usuario.passado.no.e-mail</code></li>
                                <li>Senha: <code>senha.passado.no.e-mail</code></li>
                            </ul>
                            <p>4. Pra finalizar só clicar em conectar</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rodapé/Informações -->
        <div class="alert alert-info info-footer">
            <div class="text-center">
                <h4 class="mb-3">Informações importantes</h4>
                <div class="d-flex flex-wrap justify-content-center">
                    <div class="mx-3 mb-2"><i class="material-icons mr-1">email</i> Credenciais enviadas por e-mail</div>
                    <div class="mx-3 mb-2"><i class="material-icons mr-1">support_agent</i> Contato: helpdesk@ravex.com.br</div>
                    <div class="mx-3 mb-2"><i class="material-icons mr-1">schedule</i> Primeira conexão pode demorar</div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="<?=HOME?>src/View/Js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>