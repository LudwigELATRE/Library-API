<template>
  <div id="app">
    <nav class="navbar">
      <div class="nav-brand">
        <h1>Library API</h1>
      </div>
      <div class="nav-links">
        <button v-if="!isAuthenticated" @click="showLogin = true" class="btn btn-primary">
          Se connecter
        </button>
        <div v-else class="user-info">
          <span>Bienvenue, {{ user.firstName }}</span>
          <button @click="logout" class="btn btn-outline">Déconnexion</button>
        </div>
      </div>
    </nav>

    <!-- Login Modal -->
    <div v-if="showLogin" class="modal-overlay" @click="showLogin = false">
      <div class="modal" @click.stop>
        <h2>Connexion</h2>
        <form @submit.prevent="login">
          <div class="form-group">
            <label>Email:</label>
            <input v-model="credentials.email" type="email" required class="form-control">
          </div>
          <div class="form-group">
            <label>Mot de passe:</label>
            <input v-model="credentials.password" type="password" required class="form-control">
          </div>
          <div class="form-actions">
            <button type="submit" class="btn btn-primary" :disabled="loading">
              {{ loading ? 'Connexion...' : 'Se connecter' }}
            </button>
            <button type="button" @click="showLogin = false" class="btn btn-outline">
              Annuler
            </button>
          </div>
        </form>
        <div v-if="error" class="error">{{ error }}</div>
      </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
      <BooksPage v-if="isAuthenticated" :token="token" />
      <div v-else class="welcome">
        <h2>Bienvenue dans la Library API</h2>
        <p>Connectez-vous pour parcourir notre collection de livres.</p>
        <p><strong>Comptes de test :</strong></p>
        <ul>
          <li>Admin: admin@example.com / admin123</li>
          <li>User: user1@example.com / password123</li>
        </ul>
      </div>
    </main>
  </div>
</template>

<script>
import BooksPage from './components/BooksPage.vue';
import AuthService from './services/AuthService.js';

export default {
  name: 'App',
  components: {
    BooksPage
  },
  data() {
    return {
      showLogin: false,
      loading: false,
      error: null,
      credentials: {
        email: '',
        password: ''
      },
      token: localStorage.getItem('token'),
      user: JSON.parse(localStorage.getItem('user') || 'null'),
      isAuthenticated: !!localStorage.getItem('token')
    }
  },
  methods: {
    async login() {
      this.loading = true;
      this.error = null;

      try {
        const response = await AuthService.login(this.credentials.email, this.credentials.password);
        this.token = response.token;
        this.user = response.user;
        this.isAuthenticated = true;

        localStorage.setItem('token', this.token);
        localStorage.setItem('user', JSON.stringify(this.user));

        this.showLogin = false;
        this.credentials = { email: '', password: '' };
      } catch (error) {
        this.error = error.message || 'Erreur de connexion';
      } finally {
        this.loading = false;
      }
    },
    logout() {
      this.token = null;
      this.user = null;
      this.isAuthenticated = false;

      localStorage.removeItem('token');
      localStorage.removeItem('user');
    }
  }
}
</script>