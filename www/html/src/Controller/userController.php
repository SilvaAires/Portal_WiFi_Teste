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

            if (empty($login) || empty($senha)) {
                echo json_encode(false);
                exit;
            }

            $pstmt = $this->conexao->prepare("SELECT * 
                                              FROM radcheck 
                                              WHERE username = ? AND value = ?");
            $pstmt->bindValue(1, $login);
            $pstmt->bindValue(2, $senha);
            $pstmt->execute();

            if ($pstmt->rowCount() > 0) {
                $lista = $pstmt->fetchAll(PDO::FETCH_CLASS, userModel::class);
                $user1 = new userModel($lista[0]);

                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION["usuario_id"] = $user1->getId();
                $_SESSION["login"] = $login;
                echo json_encode(true);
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
            $usuario = $_SESSION['login'];

            if (empty($novaSenha) || strlen($novaSenha) < 6) {
                echo json_encode(['sucesso' => false, 'mensagem' => 'A nova'.$novaSenha.' senha deve ter no'.strlen($novaSenha).' mínimo 6 caracteres.']);
                return;
            }
            try {
                //$senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
                $check = $this->conexao->prepare("SELECT id FROM radcheck WHERE id = ?");
                $check->bindValue(1, $idUsuario);
                $check->execute();

                if ($check->rowCount() == 0) {
                    echo json_encode(['sucesso' => false, 'mensagem' => 'Usuário não encontrado.']);
                    return;
                }

                $pstmt = $this->conexao->prepare("UPDATE radcheck SET value = ? WHERE id = ?");
                $pstmt->bindValue(1, $novaSenha);
                $pstmt->bindValue(2, $idUsuario);
                $pstmt->execute();

                $cmd = escapeshellcmd("python3 /var/usuarios_radius/ZEnvia_User_Email_Senha.py $usuario $idUsuario");
                $output = shell_exec($cmd);
                $resultado = json_decode($output, true);

                unset($_SESSION["usuario_id"]);
                unset($_SESSION["login"]);
                if ($pstmt->rowCount() > 0) {
                    //echo json_encode(['sucesso' => true, 'message' => 'Senha redefinida com sucesso.']);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        echo json_encode($resultado);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Erro ao interpretar resposta do script Python.']);
                    }
                } else {
                    echo json_encode(['success' => false, 'message' => 'Nenhuma alteração foi feita.']);
                }

            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'message' => 'Erro no banco: ' . $e->getMessage()]);
            }

        }

        public function enviaEmail(){
            $usuario = $_POST['usuario'] ?? '';
            $email = $_POST['email'] ?? '';

            if (empty($usuario) || empty($email)) {
                echo json_encode(['success' => false, 'message' => 'Usuário e email são obrigatórios.']);
                return;
            }

            try {
                $pstmt = $this->conexao->prepare("SELECT * FROM radcheck WHERE username = ? AND email = ?");
                $pstmt->bindValue(1, $usuario);
                $pstmt->bindValue(2, $email);
                $pstmt->execute();
                

                if ($pstmt->rowCount() == 0) {
                    echo json_encode(['success' => false, 'message' => 'Usuário ou email não encontrados.']);
                    return;
                }else{
                    $cmd = escapeshellcmd("python3 /var/usuarios_radius/RedefineSenhaPHP.py $usuario $email");
                
                    $output = shell_exec($cmd);
                    $resultado = json_decode($output, true);

                    if (json_last_error() === JSON_ERROR_NONE) {
                        echo json_encode($resultado);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Erro ao interpretar resposta do script Python.']);
                    }
                } 
            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'message' => 'Erro no banco.']);
            }
        }

        public function cadastroUser(): void {
            $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
            $senha = isset($_POST['senha']) ? trim($_POST['senha']) : '';
            $origem = isset($_POST['origem']) ? trim($_POST['origem']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';

            if (empty($nome) || empty($senha) || empty($origem) || empty($email)) {
                echo json_encode(['success' => false, 'message' => 'Todos os campos são obrigatórios.']);
                return;
            }

            try {
                $attributes = 'Cleartext-Password';
                $op = ':=';
                $pstmt = $this->conexao->prepare("INSERT INTO radcheck (username, attribute, op, value, origem, email) VALUES (?, ?, ?, ?, ?, ?)");
                $pstmt->bindValue(1, $nome);
                $pstmt->bindValue(2, $attributes);
                $pstmt->bindValue(3, $op);
                $pstmt->bindValue(4, $senha);
                $pstmt->bindValue(5, $origem);
                $pstmt->bindValue(6, $email);
                $pstmt->execute();

                if ($pstmt->rowCount() > 0) {
                    $pstmt = $this->conexao->prepare("SELECT * FROM radcheck WHERE username = ? AND email = ?");
                    $pstmt->bindValue(1, $nome);    
                    $pstmt->bindValue(2, $email);
                    $pstmt->execute();

                    if ($pstmt->rowCount() > 0) {
                        $lista = $pstmt->fetchAll(PDO::FETCH_CLASS, userModel::class);
                        $user1 = new userModel($lista[0]);
                        $response = '
                                    <div class="card-body">
                                        <h4 class="card-title mb-3">Dados Cadastrados '.htmlspecialchars($user1->getUsername()).'</h4>
                                        <div class="row search-inputs">
                                            <div class="col-md-3">
                                                <label for="Id">Id</label>
                                                <input type="text" id="Id" class="form-control" value="'.htmlspecialchars($user1->getId()).'">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="username1">Nome</label>
                                                <input type="text" id="username1" class="form-control" value="'.htmlspecialchars($user1->getUsername()).'">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="senha1">Senha</label>
                                                <input type="text" id="senha1" class="form-control" value="'.htmlspecialchars($user1->getValue()).'">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="origem1">Origem</label>
                                                <input type="number" id="origem1" class="form-control" value="'.htmlspecialchars($user1->getOrigem()).'">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="email1">Email</label>
                                                <input type="text" id="email1" class="form-control" value="'.htmlspecialchars($user1->getEmail()).'">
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
                                       
                                    ';
                        echo json_encode(['success' => true, 'message' => 'Usuário cadastrado com sucesso.', 'data' => $response]);
                    }else{
                        echo json_encode(['success' => false, 'message' => 'Erro ao recuperar dados do usuário cadastrado.']);
                    }
                } else {
                    echo json_encode(['success' => false, 'message' => 'Erro ao cadastrar usuário.']);
                }
            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'message' => 'Erro no banco: ' . $e->getMessage()]);
            }
        }

        public function selectTodosUsuarios(): void {
            try {
                $pstmt = $this->conexao->prepare("SELECT * FROM radcheck ORDER BY id DESC");
                $pstmt->execute();
                $lista = $pstmt->fetchAll(PDO::FETCH_CLASS, userModel::class);
                
                $response = '';
                
                foreach ($lista as $user) {
                    $user = new userModel($user);
                    $response .= '<tr>';
                    $response .= '<td>'.htmlspecialchars($user->getId()).'</td>';
                    $response .= '<td>'.htmlspecialchars($user->getUsername()).'</td>';
                    $response .= '<td>'.htmlspecialchars($user->getValue()).'</td>';
                    $response .= '<td>'.htmlspecialchars($user->getOrigem()).'</td>';
                    $response .= '<td>'.htmlspecialchars($user->getEmail()).'</td>';
                    $response .= '</tr>';
                }
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Dados carregados com sucesso',
                    'data' => $response,
                    'count' => count($lista)
                ]);
                
            } catch (PDOException $e) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Erro ao carregar dados: ' . $e->getMessage(),
                    'data' => '<tr><td colspan="5" class="text-center text-danger">Erro ao carregar dados</td></tr>'
                ]);
            }
        }

        public function editarDados(): void {
            $id = isset($_POST['id']) ? trim($_POST['id']) : '';
            $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
            $senha = isset($_POST['senha']) ? trim($_POST['senha']) : '';
            $origem = isset($_POST['origem']) ? trim($_POST['origem']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';

            if (empty($id) || empty($nome) || empty($senha) || empty($origem) || empty($email)) {
                echo json_encode(['success' => false, 'message' => 'Todos os campos são obrigatórios.']);
                return;
            }

            try {
                $pstmt = $this->conexao->prepare("UPDATE radcheck SET username = ?, value = ?, origem = ?, email = ? WHERE id = ?");
                $pstmt->bindValue(1, $nome);
                $pstmt->bindValue(2, $senha);
                $pstmt->bindValue(3, $origem);
                $pstmt->bindValue(4, $email);
                $pstmt->bindValue(5, $id);
                $pstmt->execute();

                if ($pstmt->rowCount() > 0) {
                    echo json_encode(['success' => true, 'message' => 'Dados atualizados com sucesso.']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Nenhum dado foi alterado.']);
                }
            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'message' => 'Erro no banco: ' . $e->getMessage()]);
            }
        }

        public function excluirDados(): void {
            $id = isset($_POST['id']) ? trim($_POST['id']) : '';

            if (empty($id)) {
                echo json_encode(['success' => false, 'message' => 'Id é obrigatório.']);
                return;
            }

            try {
                $pstmt = $this->conexao->prepare("DELETE FROM radcheck WHERE id = ?");
                $pstmt->bindValue(1, $id);
                $pstmt->execute();

                if ($pstmt->rowCount() > 0) {
                    echo json_encode(['success' => true, 'message' => 'Usuário excluído com sucesso.']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Usuário não encontrado ou já excluído.']);
                }
            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'message' => 'Erro no banco: ' . $e->getMessage()]);
            }
        }

        public function filtrarUsuarios() {
            try {
                $id = isset($_POST['id']) ? trim($_POST['id']) : '';
                $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
                $origem = isset($_POST['origem']) ? trim($_POST['origem']) : '';
                $email = isset($_POST['email']) ? trim($_POST['email']) : '';

                $sql = "SELECT * FROM radcheck WHERE 1=1";
                $params = [];

                if (!empty($id)) {
                    $sql .= " AND id = :id";
                    $params[':id'] = $id;
                }

                if (!empty($nome)) {
                    $sql .= " AND username LIKE :nome";
                    $params[':nome'] = '%' . $nome . '%';
                }

                if (!empty($origem)) {
                    $sql .= " AND origem = :origem";
                    $params[':origem'] = $origem;
                }

                if (!empty($email)) {
                    $sql .= " AND email LIKE :email";
                    $params[':email'] = '%' . $email . '%';
                }

                $sql .= " ORDER BY id DESC";

                $pstmt = $this->conexao->prepare($sql);
                
                foreach ($params as $key => $value) {
                    $pstmt->bindValue($key, $value);
                }

                $pstmt->execute();
                $lista = $pstmt->fetchAll(PDO::FETCH_CLASS, userModel::class);
                
                $response = '';
                
                foreach ($lista as $user) {
                    $user = new userModel($user);
                    $response .= '<tr>';
                    $response .= '<td>'.htmlspecialchars($user->getId()).'</td>';
                    $response .= '<td>'.htmlspecialchars($user->getUsername()).'</td>';
                    $response .= '<td>'.htmlspecialchars($user->getValue()).'</td>';
                    $response .= '<td>'.htmlspecialchars($user->getOrigem()).'</td>';
                    $response .= '<td>'.htmlspecialchars($user->getEmail()).'</td>';
                    $response .= '</tr>';
                }
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Dados filtrados com sucesso',
                    'data' => $response,
                    'count' => count($lista)
                ]);
                
            } catch (PDOException $e) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Erro ao filtrar dados: ' . $e->getMessage(),
                    'data' => '<tr><td colspan="5" class="text-center text-danger">Erro ao filtrar dados</td></tr>'
                ]);
            }
        }
        
    }

    /*
    $loginValido = true; // ou false, conforme sua lógica real    
            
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
                    
            echo json_encode($loginValido);
            return;
        }
                
        } else {
        $loginValido = false;
        echo json_encode($loginValido);
    }*/        
    /*
            public function selectValidacaoLogin() {
                $login = isset($_POST['login']) ? trim($_POST['login']) : '';
                $senha = isset($_POST['senha']) ? trim($_POST['senha']) : '';

                if (empty($login) || empty($senha)) {
                    echo json_encode(['success' => false, 'error' => 'Campos login e senha obrigatórios']);
                    exit;
                }

                try {
                    $pstmt = $this->conexao->prepare("SELECT * FROM radcheck WHERE username = ?");
                    $pstmt->bindValue(1, $login);

                    $executou = $pstmt->execute();

                    if (!$executou) {
                        $errorInfo = $pstmt->errorInfo();
                        echo json_encode(['success' => false, 'error' => 'Erro na execução da consulta: ' . $errorInfo[2]]);
                        exit;
                    }

                    if ($pstmt->rowCount() > 0) {
                        $lista = $pstmt->fetchAll(PDO::FETCH_CLASS, userModel::class);
                        $user1 = new userModel($lista[0]);
                        $senhaHash = $user1->getValue();

                        if (password_verify($senha, $senhaHash)) {
                            if (session_status() == PHP_SESSION_NONE) {
                                session_start();
                            }
                            $_SESSION["usuario_id"] = $user1->getId();
                            $_SESSION["login"] = $login;

                            echo json_encode(['success' => true]);
                            exit;
                        } else {
                            echo json_encode(['success' => false, 'error' => 'Senha incorreta']);
                            exit;
                        }
                    } else {
                        echo json_encode(['success' => false, 'error' => 'Usuário não encontrado']);
                        exit;
                    }
                } catch (PDOException $e) {
                    echo json_encode(['success' => false, 'error' => 'Erro no banco de dados: ' . $e->getMessage()]);
                    exit;
                }
            }
            */
            
        /*public function selectValidacaoLoginPosRedefinir() {
            $login = isset($_POST['login1']) ? trim($_POST['login1']) : '';
            $senha = isset($_POST['senha1']) ? trim($_POST['senha1']) : '';

            if (empty($login) || empty($senha)) {
                echo json_encode(['success' => false, 'error' => 'Campos login e '.$login.'senha obrigatórios'.$senha]);
                exit;
            }

            try {
                $pstmt = $this->conexao->prepare("SELECT * FROM radcheck WHERE username = ?");
                $pstmt->bindValue(1, $login);
                $executou = $pstmt->execute();

                if (!$executou) {
                    $errorInfo = $pstmt->errorInfo();
                    echo json_encode(['success' => false, 'error' => 'Erro na execução da consulta: ' . $errorInfo[2]]);
                    exit;
                }

                if ($pstmt->rowCount() > 0) {
                    $lista = $pstmt->fetchAll(PDO::FETCH_CLASS, userModel::class);

                    // Debug - enviando para os logs
                    error_log("Senha recebida: " . $senha);
                    error_log("Objeto retornado: " . print_r($lista[0], true));

                    $user1 = new userModel($lista[0]);
                    $senhaHash = $user1->getValue();

                    error_log("Hash armazenado: " . $senhaHash);
                    error_log(password_verify($senha, $senhaHash));

                    if (password_verify($senha, $senhaHash)) {
                        if (session_status() == PHP_SESSION_NONE) {
                            session_start();
                        }

                        $_SESSION["usuario_id"] = $user1->getId();
                        $_SESSION["login"] = $login;

                        echo json_encode(['success' => true]);
                        exit;
                    } else {
                        echo json_encode(['success' => false, 'error' => 'Senha incorreta']);
                        exit;
                    }
                } else {
                    echo json_encode(['success' => false, 'error' => 'Usuário não encontrado']);
                    exit;
                }

            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'error' => 'Erro no banco de dados: ' . $e->getMessage()]);
                exit;
            }
        }*/

        /*public function selectValidacaoLoginPosRedefinir() {
            $login = isset($_POST['login1']) ? trim($_POST['login1']) : '';
            $senha = isset($_POST['senha1']) ? trim($_POST['senha1']) : '';

            if (empty($login) || empty($senha)) {
                echo json_encode(['success' => false, 'error' => 'Campos login e senha obrigatórios']);
                exit;
            }

            try {
                $pstmt = $this->conexao->prepare("SELECT * FROM radcheck WHERE username = ?");
                $pstmt->bindValue(1, $login);

                $executou = $pstmt->execute();

                if (!$executou) {
                    $errorInfo = $pstmt->errorInfo();
                    echo json_encode(['success' => false, 'error' => 'Erro na execução da consulta: ' . $errorInfo[2]]);
                    exit;
                }

                if ($pstmt->rowCount() > 0) {
                    $lista = $pstmt->fetchAll(PDO::FETCH_CLASS, userModel::class);
                    $user1 = new userModel($lista[0]);
                    $senhaHash = $user1->getValue();

                    if (password_verify($senha, $senhaHash)) {
                        if (session_status() == PHP_SESSION_NONE) {
                            session_start();
                        }
                        $_SESSION["usuario_id"] = $user1->getId();
                        $_SESSION["login"] = $login;

                        echo json_encode(['success' => true]);
                        exit;
                    } else {
                        echo json_encode(['success' => false, 'error' => 'Senha incorreta']);
                        exit;
                    }
                } else {
                    echo json_encode(['success' => false, 'error' => 'Usuário não encontrado']);
                    exit;
                }
            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'error' => 'Erro no banco de dados: ' . $e->getMessage()]);
                exit;
            }        
        }*/
?>