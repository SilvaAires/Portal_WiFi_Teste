<?php
    include_once __DIR__ .'/../Conexao/Conexao.php';
    include_once __DIR__ .'/../Model/userModel.php';
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    class userController{
        private $conexao;
        public function __construct(){
            $this->conexao = Conexao::getConexao();
        }

        public function selectValidacaoLogin() {
            $login = isset($_POST['login']) ? trim($_POST['login']) : '';
            $senha = isset($_POST['senha']) ? trim($_POST['senha']) : '';

            // Fazer validações básicas
            if (empty($login) || empty($senha)) {
                echo json_encode(false);
                exit;
            }

            $pstmt = $this->conexao->prepare("SELECT * 
                                              FROM radcheck 
                                              WHERE username = ?");
            $pstmt->bindValue(1, $login);
            $pstmt->execute();

            if ($pstmt->rowCount() > 0) {
                $lista = $pstmt->fetchAll(PDO::FETCH_CLASS, userModel::class);
                $user1 = new userModel($lista[0]);
                $senhaHash = $user1->getValue();

                if(password_verify($senha, $senhaHash)){
                    if (session_status() == PHP_SESSION_NONE) {
                        session_start();
                    }
                    $_SESSION["usuario_id"] = $user1->getId();
                    $_SESSION["login"] = $login;
                    echo json_encode(true);
                    return;
                }
                
            } else {
                echo json_encode(false);
            }
        }

        public function redefinirSenha() {
            if (!isset($_SESSION['usuario_id'])) {
                echo json_encode(['sucesso' => false, 'mensagem' => 'Sessão expirada. Faça login novamente.']);
                return;
            }

            $novaSenha = $_POST['novaSenha1'];
            $idUsuario = $_SESSION['usuario_id'];

            if (empty($novaSenha) || strlen($novaSenha) < 6) {
                echo json_encode(['sucesso' => false, 'mensagem' => 'A nova'.$novaSenha.' senha deve ter no'.strlen($novaSenha).' mínimo 6 caracteres.']);
                return;
            }
            try {
                // IMPORTANTE: Criptografar a senha antes de salvar
                $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);

                // Verificar se existe o usuário no banco (opcional)
                $check = $this->conexao->prepare("SELECT id FROM radcheck WHERE id = ?");
                $check->bindValue(1, $idUsuario);
                $check->execute();

                if ($check->rowCount() == 0) {
                    echo json_encode(['sucesso' => false, 'mensagem' => 'Usuário não encontrado.']);
                    return;
                }

                $pstmt = $this->conexao->prepare("UPDATE radcheck SET value = ? WHERE id = ?");
                $pstmt->bindValue(1, $senhaHash);
                $pstmt->bindValue(2, $idUsuario);
                $pstmt->execute();

                if ($pstmt->rowCount() > 0) {
                    echo json_encode(['sucesso' => true, 'mensagem' => 'Senha redefinida com sucesso.']);
                } else {
                    echo json_encode(['sucesso' => false, 'mensagem' => 'Nenhuma alteração foi feita.']);
                }

            } catch (PDOException $e) {
                echo json_encode(['sucesso' => false, 'mensagem' => 'Erro no banco: ' . $e->getMessage()]);
            }

        }
    }

?>