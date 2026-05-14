// ================================================
// script.js - Funções JavaScript do CRUD de Usuários
// ================================================

/**
 * Exibe uma caixa de confirmação antes de excluir um usuário.
 * Retorna true para prosseguir ou false para cancelar.
 */
function confirmarExclusao() {
    return confirm('Tem certeza que deseja excluir este usuário?\nEssa ação não pode ser desfeita.');
}

/**
 * Valida o formulário de cadastro/edição antes do envio.
 * Verifica campos obrigatórios e força de senha.
 */
function validarFormulario(idFormulario, senhaObrigatoria) {
    var form  = document.getElementById(idFormulario);
    var nome  = form.querySelector('#nome').value.trim();
    var email = form.querySelector('#email').value.trim();
    var senha = form.querySelector('#senha').value;

    // Verifica se nome e e-mail estão preenchidos
    if (nome === '') {
        alert('Por favor, informe o nome do usuário.');
        form.querySelector('#nome').focus();
        return false;
    }

    if (email === '') {
        alert('Por favor, informe o e-mail.');
        form.querySelector('#email').focus();
        return false;
    }

    // Valida o formato do e-mail com uma expressão regular simples
    var regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!regexEmail.test(email)) {
        alert('Por favor, informe um e-mail válido.');
        form.querySelector('#email').focus();
        return false;
    }

    // Se a senha for obrigatória (formulário de cadastro), verifica o tamanho
    if (senhaObrigatoria && senha.length < 6) {
        alert('A senha deve ter no mínimo 6 caracteres.');
        form.querySelector('#senha').focus();
        return false;
    }

    // Se a senha for opcional (edição) mas foi preenchida, valida o tamanho
    if (!senhaObrigatoria && senha !== '' && senha.length < 6) {
        alert('Se informar uma nova senha, ela deve ter no mínimo 6 caracteres.');
        form.querySelector('#senha').focus();
        return false;
    }

    return true; // Tudo válido, permite o envio
}

// ================================================
// Inicialização ao carregar a página
// ================================================
document.addEventListener('DOMContentLoaded', function () {

    // Aplica validação no formulário de cadastro (senha obrigatória)
    var formCadastro = document.getElementById('formCadastro');
    if (formCadastro) {
        formCadastro.addEventListener('submit', function (e) {
            if (!validarFormulario('formCadastro', true)) {
                e.preventDefault(); // Bloqueia o envio se inválido
            }
        });
    }

    // Aplica validação no formulário de edição (senha opcional)
    var formEdicao = document.getElementById('formEdicao');
    if (formEdicao) {
        formEdicao.addEventListener('submit', function (e) {
            if (!validarFormulario('formEdicao', false)) {
                e.preventDefault(); // Bloqueia o envio se inválido
            }
        });
    }

    // Oculta alertas automaticamente após 5 segundos
    var alerta = document.querySelector('.alerta');
    if (alerta) {
        setTimeout(function () {
            alerta.style.transition = 'opacity 0.5s';
            alerta.style.opacity    = '0';
            setTimeout(function () { alerta.remove(); }, 500);
        }, 5000);
    }
});
