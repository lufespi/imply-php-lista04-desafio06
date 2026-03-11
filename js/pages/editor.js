import { api } from '../api/api.js';

const editorForm = document.getElementById('editorForm');
const editorTitle = document.getElementById('editorTitle');
const submitBtn = document.getElementById('submitBtn');
const postTitleInput = document.getElementById('postTitle');
const postContentInput = document.getElementById('postContent');

const urlParams = new URLSearchParams(window.location.search);
const postId = urlParams.get('id');
const isEditing = postId !== null;

if (isEditing) {
    editorTitle.textContent = 'Editar Post';
    submitBtn.textContent = 'Atualizar';
    loadPostData();
}

function loadPostData() {
    api.getPost(postId).then(function(post) {
        postTitleInput.value = post.title;
        postContentInput.value = post.content;
    }).catch(function(error) {
        alert('Erro ao carregar post: ' + error.message);
        window.location.href = 'posts.html';
    });
}

editorForm.addEventListener('submit', function(e) {
    e.preventDefault();

    const title = postTitleInput.value.trim();
    const content = postContentInput.value.trim();

    if (!title || !content) {
        alert('Preencha todos os campos!');
        return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = isEditing ? 'Atualizando...' : 'Publicando...';

    if (isEditing) {
        api.updatePost(postId, title, content).then(function() {
            window.location.href = 'posts.html';
        }).catch(function(error) {
            alert(error.message || 'Erro ao salvar post');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Atualizar';
        });
    } else {
        api.createPost(title, content).then(function() {
            window.location.href = 'posts.html';
        }).catch(function(error) {
            alert(error.message || 'Erro ao salvar post');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Publicar';
        });
    }
});
