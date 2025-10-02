import axios from 'axios';

const API_BASE_URL = 'http://127.0.0.1:8000/api';

class ApiService {
  constructor() {
    this.axios = axios.create({
      baseURL: API_BASE_URL,
      headers: {
        'Content-Type': 'application/json',
      }
    });

    // Add auth token to requests
    this.axios.interceptors.request.use((config) => {
      const token = localStorage.getItem('token');
      if (token) {
        config.headers.Authorization = `Bearer ${token}`;
      }
      return config;
    });

    // Handle token expiration
    this.axios.interceptors.response.use(
      (response) => response,
      (error) => {
        if (error.response && error.response.status === 401) {
          localStorage.removeItem('token');
          localStorage.removeItem('user');
          window.location.reload();
        }
        return Promise.reject(error);
      }
    );
  }

  // Books API
  async getBooks(params = {}) {
    try {
      const response = await this.axios.get('/books', { params });
      return response.data;
    } catch (error) {
      throw new Error('Erreur lors du chargement des livres');
    }
  }

  async getBook(id) {
    try {
      const response = await this.axios.get(`/books/${id}`);
      return response.data;
    } catch (error) {
      throw new Error('Erreur lors du chargement du livre');
    }
  }

  async createBook(book) {
    try {
      const response = await this.axios.post('/books', book);
      return response.data;
    } catch (error) {
      throw new Error('Erreur lors de la création du livre');
    }
  }

  async updateBook(id, book) {
    try {
      const response = await this.axios.put(`/books/${id}`, book);
      return response.data;
    } catch (error) {
      throw new Error('Erreur lors de la mise à jour du livre');
    }
  }

  async deleteBook(id) {
    try {
      await this.axios.delete(`/books/${id}`);
    } catch (error) {
      throw new Error('Erreur lors de la suppression du livre');
    }
  }

  // Authors API
  async getAuthors() {
    try {
      const response = await this.axios.get('/authors');
      return response.data;
    } catch (error) {
      throw new Error('Erreur lors du chargement des auteurs');
    }
  }

  // Categories API
  async getCategories() {
    try {
      const response = await this.axios.get('/categories');
      return response.data;
    } catch (error) {
      throw new Error('Erreur lors du chargement des catégories');
    }
  }

  // Publishers API
  async getPublishers() {
    try {
      const response = await this.axios.get('/publishers');
      return response.data;
    } catch (error) {
      throw new Error('Erreur lors du chargement des éditeurs');
    }
  }

  // Reviews API
  async getReviews(bookId = null) {
    try {
      const params = bookId ? { book: bookId } : {};
      const response = await this.axios.get('/reviews', { params });
      return response.data;
    } catch (error) {
      throw new Error('Erreur lors du chargement des avis');
    }
  }

  async createReview(review) {
    try {
      const response = await this.axios.post('/reviews', review);
      return response.data;
    } catch (error) {
      throw new Error('Erreur lors de la création de l\'avis');
    }
  }
}

export default new ApiService();