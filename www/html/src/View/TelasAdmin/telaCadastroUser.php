<?php
    include_once __DIR__ . '/../Rotas/Constantes.php';
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if((!isset($_SESSION["login"]) && !isset($_SESSION["usuario_id"])) && 
        ($_SESSION["login"] != "edervan.kunz" && $_SESSION["login"] != "thiago.aires")){
        header("Location: ".HOME."Home");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Usuários</title>
    <link rel="icon" href="https://ravex.com.br/wp-content/uploads/2025/07/cropped-Pin-Ravex-150x150.png">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <link rel="stylesheet" href="<?=HOME?>src/View/Css/estiloTelaCadastroUser.css">
</head>

<body data-page="usuarios">
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <h5>Menu</h5>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="<?=HOME?>Home" class="nav-link">Login</a></li>
                <li class="nav-item"><a href="<?=HOME?>Redefinir" class="nav-link">Redefinir Senha</a></li>
                <li class="nav-item"><a href="<?=HOME?>Recuperar" class="nav-link">Recuperar Senha</a></li>
                <li class="nav-item"><a href="<?=HOME?>Tutorial" class="nav-link">Tutorial WiFi</a></li>
            </ul>
        </div>

        <!-- Conteúdo principal -->
        <div class="main-content container-fluid">
            <div class="row">
                <!-- Formulário de Novo Usuário -->
                <div class="col-md-4">
                    <div class="form-section">
                        <h4 class="text-center mb-4">Novo Usuário</h4>
                        <form id="formCadastro" method="post" action="#">
                            <div class="form-group mb-3">
                                <label class="form-label" for="nome">Nome</label>
                                <input type="text" id="nome" class="form-control">
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label" for="senha">Senha</label>
                                <input type="password" id="senha" class="form-control">
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label" for="origem">Origem</label>
                                <input type="number" id="origem" class="form-control">
                            </div>
                            <div class="form-group mb-4">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" id="email" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Cadastrar</button>
                        </form>
                    </div>
                    
                    <div class="form-section mt-4">
                        <div id="responseMessage" class="card border-primary">
                            <div class="card-body">
                                <h4 class="card-title mb-3">Dados Cadastrados</h4>
                                <div class="row search-inputs">
                                    <div class="col-md-3">
                                        <label for="Id1">Id</label>
                                        <input type="text" id="Id1" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="username1">Nome</label>
                                        <input type="text" id="username1" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="senha1">Senha</label>
                                        <input type="text" id="senha1" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="origem1">Origem</label>
                                        <input type="number" id="origem1" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="email1">Email</label>
                                        <input type="text" id="email1" class="form-control">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <button type="button" class="btn btn-warning w-100" onclick="editarDados()">Editar Dados</button>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="button" class="btn btn-danger w-100" onclick="excluirDados()">Excluir Dados</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabela de Usuários -->
                <div class="col-md-8">
                    <div class="table-section">
                        <!-- Card de Filtros -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="material-icons">filter_list</i> Filtros de Pesquisa
                                </h5>
                            </div>
                            <div class="card-body">
                                <form id="formFiltroUsuarios">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="filtroId">ID</label>
                                                <input type="number" id="filtroId" class="form-control" placeholder="Filtrar por ID">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="filtroNome">Nome</label>
                                                <input type="text" id="filtroNome" class="form-control" placeholder="Filtrar por nome">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="filtroOrigem">Origem</label>
                                                <input type="number" id="filtroOrigem" class="form-control" placeholder="Filtrar por origem">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-8">
                                            <div class="form-group mb-0">  <!-- mb-0 remove a margem inferior -->
                                                <label for="filtroEmail">Email</label>
                                                <input type="email" id="filtroEmail" class="form-control" placeholder="Filtrar por email">
                                            </div>
                                        </div>
                                        <div class="col-md-4 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary w-100" style="margin-top: 8px;">
                                                Pesquisar
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="table-title d-flex justify-content-between align-items-center">
                            <span>Dados do banco de geral</span>
                            <button class="btn btn-sm btn-outline-primary" onclick="carregarUsuarios()">
                                Atualizar
                            </button>
                        </div>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Senha</th>
                                    <th>Origem</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody id="responseMessagetable">
                                <!-- Dados inseridos dinamicamente -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <div aria-live="polite" aria-atomic="true" style="position: relative;">
                    <div id="toast-container" class="d-none"
                        style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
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
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?=HOME?>src/View/Js/jquery-3.7.1.min.js"></script>
    <script src="<?=HOME?>src/View/Js/toast.js"></script>
    <script src="<?=HOME?>src/View/Js/comandosAjax.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>