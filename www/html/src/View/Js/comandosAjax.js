const HOME = '/';

function mostrarToast(titulo, mensagem, tipo = 'info') {
    const toastContainer = $('#toast-container');
    const toast = toastContainer.find('.toast');

    $('#toast-titulo').text(titulo);
    $('#toast-msg').text(mensagem);

    // Remove classes anteriores
    toast.removeClass('sucesso erro info');

    // Adiciona classe conforme tipo
    if (tipo === 'erro') toast.addClass('erro');
    else if (tipo === 'sucesso') toast.addClass('sucesso');
    else toast.addClass('info');

    // Garante que o container está visível
    toastContainer.removeClass('d-none');

    // Exibe o toast
    toast.toast('show');
}

$("#novaSenha, #confirmarSenha").on("input", function () {
    const senha = $("#novaSenha").val();
    const confirmar = $("#confirmarSenha").val();

    // Regras <p><i class="material-icons text-danger align-middle" id="reg-simbolos">close</i> Apenas caracteres comuns (sem acentos)</p>
    $("#reg-caracteres").text(senha.length >= 8 && senha.length <= 63 ? "check" : "close")
                        .toggleClass("text-success", senha.length >= 8 && senha.length <= 63)
                        .toggleClass("text-danger", senha.length < 8 || senha.length > 63);

    $("#reg-minuscula").text(/[a-z]/.test(senha) ? "check" : "close")
                       .toggleClass("text-success", /[a-z]/.test(senha))
                       .toggleClass("text-danger", !/[a-z]/.test(senha));

    $("#reg-maiuscula").text(/[A-Z]/.test(senha) ? "check" : "close")
                       .toggleClass("text-success", /[A-Z]/.test(senha))
                       .toggleClass("text-danger", !/[A-Z]/.test(senha));

    $("#reg-numero").text(/[0-9]/.test(senha) ? "check" : "close")
                    .toggleClass("text-success", /[0-9]/.test(senha))
                    .toggleClass("text-danger", !/[0-9]/.test(senha));

    $("#reg-simbolos").text(/^[\x20-\x7E]+$/.test(senha) ? "check" : "close")
                      .toggleClass("text-success", /^[\x20-\x7E]+$/.test(senha))
                      .toggleClass("text-danger", !/^[\x20-\x7E]+$/.test(senha));
    
    const iguais = senha === confirmar && senha.length > 0;
    $("#reg-iguais").text(iguais ? "check" : "close")
                    .toggleClass("text-success", iguais)
                    .toggleClass("text-danger", !iguais);
});

$("#formLogin").submit(function(e) {
    e.preventDefault();
    
    const login = $("#login").val().trim();
    const senha = $("#senha").val().trim();

    if (login === "" || senha === "") {
        mostrarToast('Preencha todos os campos.', 'Sem utilizar espaços.', 'erro');
        return;
    }

    $.ajax({
        url: HOME + 'controller/selectValidacaoLogin',
        method: 'post',
        data: { login, senha },
        success: function(response) {
            try {
                const parsed = JSON.parse(response);

                if (parsed === true || parsed === "true") {
                    window.location.href = HOME + 'Redefinir';
                } else {
                    mostrarToast('Erro de Login', 'Login ou senha incorretos.', 'erro');
                }
            } catch (e) {
                mostrarToast('Erro ao interpretar resposta', e.message, 'erro');
            }
        },
        error: function() {
            mostrarToast('Erro', 'Erro de comunicação com o servidor.', 'erro');
        }
    });
});

$("#formCadastro").submit(function(e) {
    e.preventDefault();
    
    const nome = $("#nome").val().trim();
    const senha = $("#senha").val().trim();
    const origem = $("#origem").val().trim();
    const email = $("#email").val().trim();

    if (nome === "" || senha === "" || origem === "" || email === "") {
        mostrarToast('Preencha todos os campos.', 'Sem utilizar espaços.', 'erro');
        return;
    }

    // Limpa e mostra a div de resposta
    const $responseDiv = $('#responseMessage');
    $responseDiv.html('').removeClass('border-danger border-success').addClass('border-primary');

    $.ajax({
        url: HOME + 'controller/cadastroUser',
        method: 'post',
        data: { nome, senha, origem, email },
        dataType: 'json',
        success: function(response) {
            try {
                if (response.success) {
                    // Mantemos a mesma lógica, só mudamos as classes
                    $responseDiv.removeClass('border-primary border-danger').addClass('border-success');
                    $responseDiv.html(response.data);
                    mostrarToast('Sucesso', response.message, 'success');
                    
                    $("#formCadastro")[0].reset();
                    carregarUsuarios(); // Recarrega a lista de usuários
                } else {
                    $responseDiv.removeClass('border-primary border-success').addClass('border-danger');
                    $responseDiv.html(response.message);
                    mostrarToast('Erro', response.message, 'erro');
                }
            } catch (e) {
                $responseDiv.removeClass('border-primary border-success').addClass('border-danger');
                $responseDiv.html('Erro ao processar resposta do servidor.');
                mostrarToast('Erro', 'Erro ao interpretar resposta', 'erro');
            }
        },
        error: function(xhr, status, error) {
            $responseDiv.removeClass('border-primary border-success').addClass('border-danger');
            $responseDiv.html('Erro de comunicação com o servidor.');
            mostrarToast('Erro', 'Erro de comunicação com o servidor.', 'erro');
            console.error("Erro AJAX:", status, error);
        }
    });
});

function carregarUsuarios(){
    $.ajax({
        url: HOME + 'controller/selectTodosUsuarios',
        method: 'GET',
        dataType: 'json',
        beforeSend: function() {
            $('#responseMessagetable').html('<tr><td colspan="5" class="text-center">Carregando dados...</td></tr>');
        },
        success: function(response) {
            if(response.success) {
                $('#responseMessagetable').html(response.data);
                // Opcional: mostrar mensagem de sucesso
                mostrarToast('Sucesso', `Carregados ${response.count} registros`, 'sucesso');
            } else {
                $('#responseMessagetable').html(response.data);
                mostrarToast('Erro', response.message, 'erro');
            }
        },
        error: function(xhr, status, error) {
            const errorMsg = '<tr><td colspan="5" class="text-center text-danger">Erro na requisição</td></tr>';
            $('#responseMessagetable').html(errorMsg);
            mostrarToast('Erro', 'Falha na comunicação com o servidor', 'erro');
            console.error("Erro AJAX:", status, error);
        }
    });
}

// Chamar ao carregar a página
$(document).ready(function() {
    const page = $('body').data('page');
    
    if (page === 'usuarios') {
        carregarUsuarios();
    }
});

function editarDados(){
    const id = $("#Id1").val();
    const nome = $("#username1").val().trim();
    const senha = $("#senha1").val().trim();
    const origem = $("#origem1").val().trim();
    const email = $("#email1").val().trim();

    if (nome === "" || senha === "" || origem === "" || email === "") {
        mostrarToast('Preencha todos os campos.', 'Sem utilizar espaços.', 'erro');
        return;
    }

    $.ajax({
        url: HOME + 'controller/editarDados',
        method: 'POST',
        data: { id, nome, senha, origem, email },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                mostrarToast('Sucesso', response.message, 'success');
                carregarUsuarios(); // Recarrega a lista de usuários
            } else {
                mostrarToast('Erro', response.message, 'error');
            }
        },
        error: function() {
            mostrarToast('Erro', 'Erro de comunicação com o servidor.', 'error');
        }
    });
}

function excluirDados(){
    const id = $("#Id1").val();

    if (!confirm('Tem certeza que deseja excluir este usuário?')) {
        return;
    }

    $.ajax({
        url: HOME + 'controller/excluirDados',
        method: 'POST',
        data: { id },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                mostrarToast('Sucesso', response.message, 'success');
                carregarUsuarios(); // Recarrega a lista de usuários
            } else {
                mostrarToast('Erro', response.message, 'error');
            }
        },
        error: function() {
            mostrarToast('Erro', 'Erro de comunicação com o servidor.', 'error');
        }
    });
}

$("#formRedefinirSenha").on("submit", function(e) {
    e.preventDefault();

    var novaSenha1 = $("#novaSenha").val();
    var confirmarSenha = $("#confirmarSenha").val();

    var erro = "";

    // Regras WPA2-Personal com obrigatoriedade de letras maiúsculas, minúsculas e número
    if (novaSenha1.length < 8 || novaSenha1.length > 63) {
        erro = "A senha deve ter entre 8 e 63 caracteres.";
    } else if (!/^[\x20-\x7E]+$/.test(novaSenha1)) {
        erro = "A senha contém caracteres inválidos. Use apenas letras, números e símbolos comuns.";
    } else if (!/[a-z]/.test(novaSenha1)) {
        erro = "A senha deve conter pelo menos uma letra minúscula.";
    } else if (!/[A-Z]/.test(novaSenha1)) {
        erro = "A senha deve conter pelo menos uma letra maiúscula.";
    } else if (!/[0-9]/.test(novaSenha1)) {
        erro = "A senha deve conter pelo menos um número.";
    } else if (novaSenha1 !== confirmarSenha) {
        erro = "As senhas não coincidem.";
    }

    if (erro) {
        mostrarToast('Não cumpre os requisitos mínimos.', erro, 'erro');
        //$("#mensagemErro").text(erro);
        //$("#mensagemSucesso").text("");
        return;
    }

    $.ajax({
        url: 'controller/redefinirSenha',
        method: 'POST',
        data: { novaSenha1 },
        dataType: 'json',
        success: function(response) {
            console.log(response);
            if (response.success) {
                mostrarToast('Sucesso', response.message, 'success');
                setTimeout(function() {
                    window.location.href = HOME + 'Tutorial';
                }, 5000);
            } else {
                mostrarToast('Erro', response.mensagem, 'error');
            }
        },
        error: function() {
            mostrarToast('Erro', 'Erro de conexão.', 'error');
        }
    });
});

$("#formRecuperar").submit(function(e) {
    e.preventDefault();

    const dados = {
        usuario: $("#user").val(),
        email: $("#email").val()
    };
    $.ajax({
        url: HOME + 'controller/enviaEmail',
        method: 'post',
        data: dados,
        dataType: 'json', // <- ESSENCIAL!
        success: function(response) {
            console.log(response); // Veja o que está vindo
            if (response.success) {
                mostrarToast('Sucesso', response.message, 'success');
                setTimeout(function() {
                    window.location.href = HOME + 'Home';
                }, 5000);
            } else {
                mostrarToast('Erro', response.message || 'Erro ao enviar o email.', 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error("Erro AJAX:", error);
            mostrarToast('Erro', 'Erro de comunicação com o servidor.', 'error');
        }
    });
});

// Evento do formulário de filtro
$("#formFiltroUsuarios").submit(function(e) {
    e.preventDefault();
    const filtroId = $("#filtroId").val();
    const filtroNome = $("#filtroNome").val();
    const filtroOrigem = $("#filtroOrigem").val();
    const filtroEmail = $("#filtroEmail").val();

    $.ajax({
        url: HOME + 'controller/filtrarUsuarios',
        method: 'POST',
        data: {
            id: filtroId,
            nome: filtroNome,
            origem: filtroOrigem,
            email: filtroEmail
        },
        dataType: 'json',
        beforeSend: function() {
            $('#responseMessagetable').html('<tr><td colspan="5" class="text-center">Filtrando dados...</td></tr>');
        },
        success: function(response) {
            if(response.success) {
                $('#responseMessagetable').html(response.data);
                mostrarToast('Sucesso', `Encontrados ${response.count} registros`, 'sucesso');
            } else {
                $('#responseMessagetable').html(response.data);
                mostrarToast('Erro', response.message, 'erro');
            }
        },
        error: function() {
            mostrarToast('Erro', 'Erro ao filtrar usuários', 'erro');
        }
    });
});

/*$("#formLoginPosRedefinir").submit(function(e) {  
    e.preventDefault();
    
    const login1 = $("#login1").val().trim();
    const senha1 = $("#senha1").val().trim();

    if (login1 === "" || senha1 === "") {
        $("#mensagemErro").text('Preencha todos os campos.');
        return;
    }

    $.ajax({
        url: HOME + 'controller/selectValidacaoLoginPosRedefinir',
        method: 'post',
        data: { login1, senha1 },
        success: function(response) {
            try {
                const boolean = JSON.parse(response);
                if (boolean === true || (boolean.success && boolean.success === true)) {
                    window.location.href = HOME + 'Redefinir';
                } else {
                    $("#mensagemErro").text('Login ou senha incorretos.');
                }
            } catch (e) {
                $("#mensagemErro").text('Erro ao processar resposta do servidor.');
            }
        },
        error: function() {
            $("#mensagemErro").text('Erro de comunicação com o servidor.');
        }
    });
});*/