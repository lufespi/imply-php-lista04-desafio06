import { api } from './api.js';
import { storage } from './storage.js';

function showError(message, formId) {
    const existingError = document.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }

    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    errorDiv.style.backgroundColor = '#feeeee';
    errorDiv.style.color = '#c33333';
    errorDiv.style.padding = '1rem';
    errorDiv.style.borderRadius = '8px';
    errorDiv.style.marginBottom = '1rem';

    const form = document.getElementById(formId);
    form.insertBefore(errorDiv, form.firstChild);

    setTimeout(function() {
        errorDiv.remove();
    }, 5000);
}

function showSuccess(message, formId) {
    const existingMessage = document.querySelector('.success-message');
    if (existingMessage) {
        existingMessage.remove();
    }

    const successDiv = document.createElement('div');
    successDiv.className = 'success-message';
    successDiv.textContent = message;
    successDiv.style.backgroundColor = '#d4edda';
    successDiv.style.color = '#155724';
    successDiv.style.padding = '1rem';
    successDiv.style.borderRadius = '8px';
    successDiv.style.marginBottom = '1rem';
    successDiv.style.fontWeight = '600';

    const form = document.getElementById(formId);
    form.insertBefore(successDiv, form.firstChild);
}

function setButtonLoading(buttonId, loading) {
    const button = document.getElementById(buttonId);
    if (loading) {
        button.disabled = true;
        button.setAttribute('data-original-text', button.textContent);
        button.textContent = 'Carregando...';
    } else {
        button.disabled = false;
        const originalText = button.getAttribute('data-original-text');
        if (originalText) {
            button.textContent = originalText;
        }
    }
}

function checkAuthAndRedirect() {
    if (storage.isAuthenticated()) {
        window.location.href = 'posts.html';
    }
}

const loginForm = document.getElementById('loginForm');
if (loginForm) {
    checkAuthAndRedirect();

    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        setButtonLoading('loginBtn', true);

        api.login(email, password).then(function(response) {
            storage.setToken(response.token);
            storage.setUser(response.user);
            window.location.href = 'posts.html';
        }).catch(function(error) {
            showError(error.message || 'Erro ao fazer login. Verifique suas credenciais.', 'loginForm');
            setButtonLoading('loginBtn', false);
        });
    });
}

const registerForm = document.getElementById('registerForm');
if (registerForm) {
    checkAuthAndRedirect();

    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        if (password !== confirmPassword) {
            showError('As senhas não coincidem!', 'registerForm');
            return;
        }

        if (password.length < 6) {
            showError('A senha deve ter no mínimo 6 caracteres!', 'registerForm');
            return;
        }

        setButtonLoading('registerBtn', true);

        api.register(name, email, password).then(function() {
            showSuccess('Cadastro realizado com sucesso!', 'registerForm');

            const inputs = registerForm.querySelectorAll('input, button');
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].disabled = true;
            }

            setTimeout(function() {
                window.location.href = 'index.html';
            }, 2000);
        }).catch(function(error) {
            showError(error.message || 'Erro ao criar conta. Tente novamente.', 'registerForm');
            setButtonLoading('registerBtn', false);
        });
    });
}

const logoutBtn = document.getElementById('logoutBtn');
if (logoutBtn) {
    logoutBtn.addEventListener('click', function() {
        api.logout().then(function() {
            storage.clear();
            window.location.href = 'index.html';
        }).catch(function(error) {
            console.error('Erro ao fazer logout:', error);
            storage.clear();
            window.location.href = 'index.html';
        });
    });
}

const protectedPages = ['posts.html', 'post.html', 'editor.html'];
const currentPage = window.location.pathname.split('/').pop();

if (protectedPages.indexOf(currentPage) !== -1 && !storage.isAuthenticated()) {
    window.location.href = 'index.html';
}
