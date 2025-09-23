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
    <title>Recuperar Senha</title>
    <link rel="icon" href="https://ravex.com.br/wp-content/uploads/2025/07/cropped-Pin-Ravex-150x150.png">

    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="<?=HOME?>src/View/Css/estilo.css">
    <link rel="stylesheet" href="<?=HOME?>src/View/Css/estiloNav.css">
</head>
<body>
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
    <div class="container mt-5">
        <h1 class="text-center">Recuperar Senha</h1>
        <br>

        <form id="formRecuperar" method="post" action="processar_recuperacao.php">
            <div class="form-group text-center">
                <div class="form-row justify-content-center">
                    <div class="col-md-6">
                        <label for="user">Usuário</label>
                        <input type="text" name="user" id="user" class="form-control" required>

                        <label for="email" class="mt-3">E-mail</label>
                        <input type="text" name="email" id="email" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="form-group text-center">
                <button type="submit" class="btn btn-success mt-2">Recuperar Senha</button>
                <br>
                <a href="<?=HOME?>" class="btn btn-link mt-3">Voltar ao Login</a>
            </div>

            <div id="mensagemErro" class="mt-4 text-danger"></div>
        </form>

        <!-- Toast -->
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
