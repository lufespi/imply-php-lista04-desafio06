import { api } from '../api/api.js';
import { storage } from '../api/storage.js';

const postDetail = document.getElementById('postDetail');
const commentsList = document.getElementById('commentsList');
const emptyComments = document.getElementById('emptyComments');
const commentForm = document.getElementById('commentForm');

const urlParams = new URLSearchParams(window.location.search);
const postId = urlParams.get('id');
const currentUser = storage.getUser();

if (!postId) {
    window.location.href = 'posts.html';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const day = date.getDate().toString().padStart(2, '0');
    const month = (date.getMonth() + 1).toString().padStart(2, '0');
    const year = date.getFullYear();
    const hours = date.getHours().toString().padStart(2, '0');
    const minutes = date.getMinutes().toString().padStart(2, '0');
    return day + '/' + month + '/' + year + ' ' + hours + ':' + minutes;
}

function renderPost(post) {
    const isAuthor = currentUser && post.author_id === currentUser.id;
    const isArchived = post.status === 'ARCHIVED';

    const authorInitial = post.author_name.charAt(0).toUpperCase();

    let actionsHtml = '';
    if (isAuthor) {
        actionsHtml = '<div class="post-actions">';
        actionsHtml += '<button class="btn-icon" onclick="editPost(\'' + post.id + '\')" title="Editar">✏️ Editar</button>';

        if (!isArchived) {
            actionsHtml += '<button class="btn-icon" onclick="archivePost(\'' + post.id + '\')" title="Arquivar">📦 Arquivar</button>';
        } else {
            actionsHtml += '<span class="archived-badge" style="background: #666; color: white; padding: 0.5rem 1rem; border-radius: 8px;">📦 Arquivado</span>';
        }

        actionsHtml += '<button class="btn-icon btn-delete" onclick="deletePost(\'' + post.id + '\')" title="Excluir">🗑️ Excluir</button>';
        actionsHtml += '</div>';
    }

    postDetail.innerHTML =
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
        '<h1 class="post-title">' + post.title + '</h1>' +
        '<p class="post-text">' + post.content + '</p>' +
        '</div>';
}

function renderComments(comments) {
    if (comments.length === 0) {
        commentsList.style.display = 'none';
        emptyComments.style.display = 'block';
        return;
    }

    commentsList.style.display = 'block';
    emptyComments.style.display = 'none';
    commentsList.innerHTML = '';

    for (let i = 0; i < comments.length; i++) {
        const comment = comments[i];
        const isCommentAuthor = currentUser && comment.author_id === currentUser.id;
        const authorInitial = comment.author_name.charAt(0).toUpperCase();

        const commentDiv = document.createElement('div');
        commentDiv.className = 'comment-card';

        let deleteBtn = '';
        if (isCommentAuthor) {
            deleteBtn = '<button class="btn-icon btn-delete" onclick="deleteComment(\'' + comment.id + '\')" title="Excluir">🗑️</button>';
        }

        commentDiv.innerHTML =
            '<div class="comment-header">' +
            '<div class="comment-author">' +
            '<div class="author-avatar">' + authorInitial + '</div>' +
            '<div class="author-info">' +
            '<h4 class="author-name">' + comment.author_name + '</h4>' +
            '<span class="comment-date">' + formatDate(comment.created_at) + '</span>' +
            '</div>' +
            '</div>' +
            deleteBtn +
            '</div>' +
            '<p class="comment-text">' + comment.content + '</p>';

        commentsList.appendChild(commentDiv);
    }
}

function loadPost() {
    api.getPost(postId).then(function (post) {
        renderPost(post);
    }).catch(function (error) {
        postDetail.innerHTML =
            '<div class="error-message" style="text-align: center; padding: 2rem;">' +
            '<p style="color: #c33; font-size: 1.2rem;">Erro ao carregar post</p>' +
            '<p style="color: #666; margin-top: 1rem;">' + error.message + '</p>' +
            '<button class="btn-primary" onclick="location.href=\'posts.html\'" style="margin-top: 1rem;">Voltar para Timeline</button>' +
            '</div>';
    });
}

function loadComments() {
    api.getComments(postId).then(function (comments) {
        renderComments(comments);
    }).catch(function (error) {
        commentsList.innerHTML = '<p style="text-align: center; color: #c33;">Erro ao carregar comentários</p>';
    });
}

if (commentForm) {
    commentForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const content = document.getElementById('commentContent').value.trim();
        if (!content) {
            return;
        }

        const submitBtn = commentForm.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Enviando...';

        api.createComment(postId, content).then(function () {
            document.getElementById('commentContent').value = '';
            loadComments();
            submitBtn.disabled = false;
            submitBtn.textContent = 'Comentar';
        }).catch(function (error) {
            alert(error.message || 'Erro ao criar comentário');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Comentar';
        });
    });
}

function editPost(id) {
    window.location.href = 'editor.html?id=' + id;
}

function archivePost(id) {
    const confirmArchive = confirm('Deseja arquivar este post?');
    if (!confirmArchive) {
        return;
    }

    api.archivePost(id).then(function () {
        window.location.reload();
    }).catch(function (error) {
        alert(error.message || 'Erro ao arquivar post');
    });
}

function deletePost(id) {
    const confirmDelete = confirm('Deseja realmente excluir este post? Esta ação não pode ser desfeita.');
    if (!confirmDelete) {
        return;
    }

    api.deletePost(id).then(function () {
        window.location.href = 'posts.html';
    }).catch(function (error) {
        alert(error.message || 'Erro ao excluir post');
    });
}

function deleteComment(id) {
    const confirmDelete = confirm('Deseja realmente excluir este comentário?');
    if (!confirmDelete) {
        return;
    }

    api.deleteComment(id).then(function () {
        loadComments();
    }).catch(function (error) {
        alert(error.message || 'Erro ao excluir comentário');
    });
}

window.editPost = editPost;
window.archivePost = archivePost;
window.deletePost = deletePost;
window.deleteComment = deleteComment;

loadPost();
loadComments();
