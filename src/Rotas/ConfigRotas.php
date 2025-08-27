<?php
    include_once __DIR__ .'/Rotas.php';

    Rotas::add('/', 'View/telaLogin.php');
    Rotas::add('/Redefinir', 'View/telaRedefineSenha.php');
    
    Rotas::addGet('/controller', 'Controller/FunctionController.php', 'function');

    Rotas::erro('View/404.php');
    Rotas::exec();
?>

