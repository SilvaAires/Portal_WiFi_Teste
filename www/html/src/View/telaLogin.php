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
    <title>Login</title>
    <link rel="icon" href="https://ravex.com.br/wp-content/uploads/2025/07/cropped-Pin-Ravex-150x150.png">

    <!-- Bootstrap + Material Icons -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="<?=HOME?>src/View/Css/estilo.css">
    <link rel="stylesheet" href="<?=HOME?>src/View/Css/estiloNav.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="custom-navbar">
        <div class="navbar-content">
            <!-- Link para tutorial à esquerda -->
            <div class="nav-left">
                <a href="<?=HOME?>Tutorial" class="nav-link">
                    <i class="material-icons">wifi</i>
                    Tutorial WiFi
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

    <!-- Conteúdo principal (seu formulário existente) -->
    <div class="container mt-5">
        <h1 class="text-center">Conectar-se</h1>
        <br>

        <form id="formLogin" method="post" action="#">
            <div class="form-group text-center">
                <div class="form-row justify-content-center">
                    <div class="col-md-6">
                        <label for="login">Usuário</label>
                        <input type="text" name="login" id="login" class="form-control" required>

                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="senha" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="form-group text-center">
                <button type="submit" class="btn btn-primary mt-2">Redefinir</button>
                <br>
                <a href="<?=HOME?>Recuperar" class="btn btn-link mt-3">Recuperar senha</a> 
            </div>

            <div id="mensagemErro" class="mt-4 text-danger"></div>
        </form>
        <div aria-live="polite" aria-atomic="true" style="position: relative;">
            <div id="toast-container" class="d-none" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
                <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-delay="5000">
                <div class="toast-header">
                    <strong class="mr-auto" id="toast-titulo">Aviso</strong>
                    <small class="text-muted">Agora</small>
                    <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="toast-body" id="toast-msg">
                    <!-- Mensagem vai aqui -->
                </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="<?=HOME?>src/View/Js/jquery-3.7.1.min.js"></script>
    <script src="<?=HOME?>src/View/Js/toast.js"></script>
    <script src="<?=HOME?>src/View/Js/comandosAjax.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>