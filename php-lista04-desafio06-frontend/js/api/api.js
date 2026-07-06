import { storage } from './storage.js';

const API_URL = 'http://localhost:8080/api';

async function request(endpoint, options) {
    if (!options) {
        options = {};
    }

    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    };

    const token = storage.getToken();
    if (token) {
        headers['Authorization'] = 'Bearer ' + token;
    }

    const config = {
        method: options.method || 'GET',
        headers: headers
    };

    if (options.body) {
        config.body = options.body;
    }

    try {
        const response = await fetch(API_URL + endpoint, config);

        if (response.status === 204) {
            return { success: true };
        }

        const data = await response.json();

        if (!response.ok) {
            const error = new Error(data.message || 'Erro na requisição');
            error.status = response.status;
            throw error;
        }

        return data;
    } catch (error) {
        if (!error.status) {
            const newError = new Error('Erro de conexão com o servidor');
            newError.status = 0;
            throw newError;
        }
        throw error;
    }
}

export const api = {
    async register(name, email, password) {
        return request('/auth/register', {
            method: 'POST',
            body: JSON.stringify({ name, email, password }),
        });
    },

    async login(email, password) {
        return request('/auth/login', {
            method: 'POST',
            body: JSON.stringify({ email, password }),
        });
    },

    async logout() {
        return request('/auth/logout', {
            method: 'POST',
        });
    },

    async getMe() {
        return request('/me');
    },

    async getPosts() {
        return request('/posts');
    },

    async getPost(id) {
        return request(`/posts/${id}`);
    },

    async createPost(title, content) {
        return request('/posts', {
            method: 'POST',
            body: JSON.stringify({ title, content, status: 'PUBLISHED' }),
        });
    },

    async updatePost(id, title, content) {
        return request(`/posts/${id}`, {
            method: 'PUT',
            body: JSON.stringify({ title, content, status: 'PUBLISHED' }),
        });
    },

    async deletePost(id) {
        return request(`/posts/${id}`, {
            method: 'DELETE',
        });
    },

    async archivePost(id) {
        return request(`/posts/${id}/archive`, {
            method: 'PATCH',
        });
    },

    async getComments(postId) {
        return request(`/posts/${postId}/comments`);
    },

    async createComment(postId, content) {
        return request(`/posts/${postId}/comments`, {
            method: 'POST',
            body: JSON.stringify({ content }),
        });
    },

    async deleteComment(id) {
        return request(`/comments/${id}`, {
            method: 'DELETE',
        });
    },
};
