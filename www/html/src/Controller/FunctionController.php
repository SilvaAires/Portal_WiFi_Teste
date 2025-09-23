<?php
    include_once 'userController.php';
  
    $permitidos = ['selectValidacaoLogin', 'redefinirSenha', 'selectValidacaoLoginPosRedefinir', 'enviaEmail', 'cadastroUser', 'selectTodosUsuarios', 'editarDados', 'excluirDados', 'filtrarUsuarios'];

    $classe1 = new userController();

    if (isset($_GET['function'])) {
        $metodo = $_GET['function'];
        if (in_array($metodo, $permitidos)) {
            if(method_exists($classe1, $metodo)){
                $classe1->$metodo();
            }else{
                die("Método $metodo não existe.");
            }
        }
    }
?>