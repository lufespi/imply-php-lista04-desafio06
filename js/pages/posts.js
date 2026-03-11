import { api } from '../api/api.js';
import { storage } from '../api/storage.js';

const postsTimeline = document.getElementById('postsTimeline');
const emptyState = document.getElementById('emptyState');
const createPostForm = document.getElementById('createPostForm');

const currentUser = storage.getUser();

function formatDate(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now - date) / 1000);

    if (diffInSeconds < 60) {
        return 'Agora mesmo';
    }
    if (diffInSeconds < 3600) {
        const minutes = Math.floor(diffInSeconds / 60);
        return minutes + ' minutos atrás';
    }
    if (diffInSeconds < 86400) {
        const hours = Math.floor(diffInSeconds / 3600);
        return hours + ' horas atrás';
    }
    if (diffInSeconds < 604800) {
        const days = Math.floor(diffInSeconds / 86400);
        return days + ' dias atrás';
    }

    return date.toLocaleDateString('pt-BR');
}

function createPostCard(post) {
    const isAuthor = currentUser && post.author_id === currentUser.id;
    const isArchived = post.status === 'ARCHIVED';

    const card = document.createElement('article');
    card.className = 'post-card';

    if (isArchived) {
        card.style.opacity = '0.6';
        card.style.backgroundColor = '#f5f5f5';
    }

    const authorInitial = post.author_name.charAt(0).toUpperCase();

    let actionsHtml = '';
    if (isAuthor) {
        actionsHtml = '<div class="post-actions">';
        actionsHtml += '<button class="btn-icon" onclick="editPost(\'' + post.id + '\')" title="Editar">✏️</button>';

        if (!isArchived) {
            actionsHtml += '<button class="btn-icon" onclick="archivePost(\'' + post.id + '\')" title="Arquivar">📦</button>';
        } else {
            actionsHtml += '<span class="archived-badge">📦 Arquivado</span>';
        }

        actionsHtml += '<button class="btn-icon btn-delete" onclick="deletePost(\'' + post.id + '\')" title="Excluir">🗑️</button>';
        actionsHtml += '</div>';
    }

    card.innerHTML =
        '<div class="post-header">' +
        '<div class="post-author">' +
        '<div class="author-avatar">' + authorInitial + '</div>' +
        '<div class="author-info">' +
        '<h3 class="author-name">' + post.author_name + '</h3>' +
        '<span class="post-date">' + formatDate(post.created_at) + '</span>' +
        '</div>' +
        '</div>' +
        actionsHtml +
        '</div>' +
        '<div class="post-content">' +
        '<h2 class="post-title">' + post.title + '</h2>' +
        '<p class="post-text">' + post.content + '</p>' +
        '</div>' +
        '<div class="post-footer">' +
        '<button class="btn-secondary" onclick="location.href=\'post.html?id=' + post.id + '\'">Ver comentários</button>' +
        '</div>';

    return card;
}

function loadPosts() {
    api.getPosts().then(function (posts) {
        if (posts.length === 0) {
            postsTimeline.style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }

        postsTimeline.style.display = 'block';
        emptyState.style.display = 'none';
        postsTimeline.innerHTML = '';

        for (let i = 0; i < posts.length; i++) {
            const postCard = createPostCard(posts[i]);
            postsTimeline.appendChild(postCard);
        }
    }).catch(function (error) {
        console.error('Erro ao carregar posts:', error);
        postsTimeline.innerHTML = '<p style="text-align: center; color: #666;">Erro ao carregar posts. Tente novamente.</p>';
    });
}

if (createPostForm) {
    createPostForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const title = document.getElementById('postTitle').value.trim();
        const content = document.getElementById('postContent').value.trim();
        
        if (!title || !content) {
            return;
        }

        const submitBtn = createPostForm.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Publicando...';

        api.createPost(title, content).then(function () {
            document.getElementById('postTitle').value = '';
            document.getElementById('postContent').value = '';
            loadPosts();
            submitBtn.disabled = false;
            submitBtn.textContent = 'Publicar';
        }).catch(function (error) {
            alert(error.message || 'Erro ao criar post');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Publicar';
        });
    });
}

function editPost(postId) {
    window.location.href = 'editor.html?id=' + postId;
}

function archivePost(postId) {
    const confirmArchive = confirm('Deseja arquivar este post? Ele não será mais exibido na timeline.');
    if (!confirmArchive) {
        return;
    }

    api.archivePost(postId).then(function () {
        loadPosts();
    }).catch(function (error) {
        alert(error.message || 'Erro ao arquivar post');
    });
}

function deletePost(postId) {
    const confirmDelete = confirm('Deseja realmente excluir este post? Esta ação não pode ser desfeita.');
    if (!confirmDelete) {
        return;
    }

    api.deletePost(postId).then(function () {
        loadPosts();
    }).catch(function (error) {
        alert(error.message || 'Erro ao excluir post');
    });
}

window.editPost = editPost;
window.archivePost = archivePost;
window.deletePost = deletePost;

loadPosts();
