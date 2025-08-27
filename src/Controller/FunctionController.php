<?php
    include_once __DIR__ .'/userController.php';

    $permitidos = ['selectValidacaoLogin', 'redefinirSenha'];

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