<?php
    include_once __DIR__ . '/../Rotas/Constantes.php';
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if(!isset($_SESSION["login"]) && !isset($_SESSION["usuario_id"])){
        header("Location: ".HOME."Home");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir Senha</title>
    <link rel="icon" href="https://ravex.com.br/wp-content/uploads/2025/07/cropped-Pin-Ravex-150x150.png">

    <!-- Bootstrap + Material Icons -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- CSS personalizado -->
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
                <?php
                    if(isset($_SESSION["login"]) && ($_SESSION["login"] == "edervan.kunz" || $_SESSION["login"] == "thiago.aires" || $_SESSION["login"] == "victor.silva")):
                ?>
                <a href="<?=HOME?>Cadastro" class="nav-link">
                    <i class="material-icons">person_add</i>
                    Cadastro de Usuários
                </a>
                <?php endif; ?>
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
        <h1 class="text-center">Redefinir Senha</h1>
        <br>

        <form id="formRedefinirSenha" method="post" action="#">
            <div class="form-group text-center">
                <div class="form-row justify-content-center">
                    <div class="col-md-6">
                        <label for="novaSenha">Nova Senha</label>
                        <input type="password" name="novaSenha" id="novaSenha" class="form-control" required>

                        <label for="confirmarSenha">Confirmar Nova Senha</label>
                        <input type="password" name="confirmarSenha" id="confirmarSenha" class="form-control" required>

                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary mt-2">Salvar Nova Senha</button>
                        </div>

                        <div id="requisitosSenha" class="text-center small mt-3">
                            <div class="requisito-linha">
                                <i class="material-icons text-danger icone-validacao" id="reg-caracteres">close</i>
                                <span class="texto-requisito">8 a 63 caracteres</span>
                            </div>
                            <div class="requisito-linha">
                                <i class="material-icons text-danger icone-validacao" id="reg-minuscula">close</i>
                                <span class="texto-requisito">Pelo menos uma letra minúscula</span>
                            </div>
                            <div class="requisito-linha">
                                <i class="material-icons text-danger icone-validacao" id="reg-maiuscula">close</i>
                                <span class="texto-requisito">Pelo menos uma letra maiúscula</span>
                            </div>
                            <div class="requisito-linha">
                                <i class="material-icons text-danger icone-validacao" id="reg-numero">close</i>
                                <span class="texto-requisito">Pelo menos um número</span>
                            </div>
                            <div class="requisito-linha">
                                <i class="material-icons text-danger icone-validacao" id="reg-iguais">close</i>
                                <span class="texto-requisito">Senhas iguais</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
