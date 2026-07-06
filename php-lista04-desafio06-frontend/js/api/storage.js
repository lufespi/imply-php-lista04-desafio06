const TOKEN_KEY = 'authToken';
const USER_KEY = 'authUser';

export const storage = {
  setToken: function(token) {
    localStorage.setItem(TOKEN_KEY, token);
  },

  getToken: function() {
    return localStorage.getItem(TOKEN_KEY);
  },

  removeToken: function() {
    localStorage.removeItem(TOKEN_KEY);
  },

  setUser: function(user) {
    localStorage.setItem(USER_KEY, JSON.stringify(user));
  },

  getUser: function() {
    const user = localStorage.getItem(USER_KEY);
    if (user) {
      return JSON.parse(user);
    }
    return null;
  },

  removeUser: function() {
    localStorage.removeItem(USER_KEY);
  },

  isAuthenticated: function() {
    const token = this.getToken();
    return token !== null && token !== '';
  },

  clear: function() {
    this.removeToken();
    this.removeUser();
  }
};
