const HOME = '/WiFi/';

$("#formLogin").submit(function(e) {
    e.preventDefault();
    
    const login = $("#login").val().trim();
    const senha = $("#senha").val().trim();

    if (login === "" || senha === "") {
        $("#mensagemErro").text('Preencha todos os campos.');
        return;
    }

    $.ajax({
        url: HOME + 'controller/selectValidacaoLogin',
        method: 'post',
        data: { login, senha },
        success: function(response) {
            try {
                const boolean = JSON.parse(response);
                if (boolean === true) {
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
});

$("#formRedefinirSenha").on("submit", function(e) {
    e.preventDefault();

    var novaSenha1 = $("#novaSenha").val();
    var confirmarSenha = $("#confirmarSenha").val();

    if (novaSenha1 !== confirmarSenha) {
        $("#mensagemErro").text("As senhas não coincidem.");
        return;
    }

    $.ajax({
        url: 'controller/redefinirSenha',
        method: 'POST',
        data: { novaSenha1 },
        success: function(response) {
            var res = JSON.parse(response);
            if (res.sucesso) {
                alert(res.mensagem);
            } else {
                alert("Erro: " + res.mensagem);
            }
        },
        error: function() {
            alert("Erro de conexão.");
        }
    });
});