<?php
    include_once __DIR__ .'/Rotas.php';

    Rotas::add('/', 'View/telaLogin.php');
    Rotas::add('/imagens', 'View/telaImagem.php');
    Rotas::add('/Home', 'View/telaLogin.php');
    Rotas::add('/Redefinir', 'View/telaRedefineSenha.php');
    Rotas::add('/Tutorial', 'View/telaWiFiTutoria.php');
    Rotas::add('/Recuperar', 'View/telaRecuperaSenha.php');
    Rotas::add('/Cadastro', 'View/TelasAdmin/telaCadastroUser.php');
    
    Rotas::addGet('/controller', 'Controller/FunctionController.php', 'function');

    Rotas::erro('View/404.php');
    Rotas::exec();
?>

