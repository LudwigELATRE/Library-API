<template>
  <div class="books-page">
    <div class="page-header">
      <h2>Catalogue des livres</h2>
      <div class="stats">
        <span>{{ totalItems }} livre(s) trouvé(s)</span>
      </div>
    </div>

    <!-- Filters -->
    <div class="filters">
      <div class="filter-group filter-with-clear">
        <input
          v-model="filters.title"
          @input="applyFilters"
          placeholder="Rechercher par titre..."
          class="form-control"
          list="titles-list"
        >
        <button
          v-if="filters.title"
          @click="clearFilter('title')"
          class="clear-btn"
          type="button"
        >×</button>
        <datalist id="titles-list">
          <option v-for="title in titlesList" :key="title" :value="title">{{ title }}</option>
        </datalist>
      </div>
      <div class="filter-group filter-with-clear">
        <input
          v-model="filters.author"
          @input="applyFilters"
          placeholder="Rechercher par auteur..."
          class="form-control"
          list="authors-list"
        >
        <button
          v-if="filters.author"
          @click="clearFilter('author')"
          class="clear-btn"
          type="button"
        >×</button>
        <datalist id="authors-list">
          <option v-for="author in authorsList" :key="author" :value="author">{{ author }}</option>
        </datalist>
      </div>
      <div class="filter-group">
        <select v-model="filters.itemsPerPage" @change="applyFilters" class="form-control">
          <option value="10">10 par page</option>
          <option value="25">25 par page</option>
          <option value="50">50 par page</option>
          <option value="100">100 par page</option>
        </select>
      </div>
      <div class="filter-group">
        <select v-model="filters.sortBy" @change="applyFilters" class="form-control">
          <option value="">Trier par...</option>
          <option value="title">Titre</option>
          <option value="publishedAt">Date de publication</option>
          <option value="price">Prix</option>
        </select>
      </div>
      <div class="filter-group">
        <select v-model="filters.sortOrder" @change="applyFilters" class="form-control">
          <option value="asc">Croissant</option>
          <option value="desc">Décroissant</option>
        </select>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="loading">
      Chargement des livres...
    </div>

    <!-- Error -->
    <div v-if="error" class="error">
      {{ error }}
    </div>

    <!-- Books Grid -->
    <div v-if="!loading && !error" class="books-grid">
      <div v-for="book in books" :key="book.id" class="book-card">
        <div class="book-header">
          <h3 class="book-title">{{ book.title }}</h3>
          <div class="book-author">
            <strong>{{ book.author?.firstName }} {{ book.author?.lastName }}</strong>
          </div>
        </div>

        <div class="book-details">
          <div class="book-meta">
            <span v-if="book.publishedAt" class="published-date">
              Publié: {{ formatDate(book.publishedAt) }}
            </span>
          </div>

          <div v-if="book.description" class="book-description">
            {{ truncateText(book.description, 150) }}
          </div>

          <div class="book-categories" v-if="book.categories && book.categories.length">
            <span
              v-for="category in book.categories"
              :key="category.id"
              class="category-tag"
              :style="{ backgroundColor: category.color }"
            >
              {{ category.name }}
            </span>
          </div>

          <div class="book-publisher" v-if="book.publisher">
            <strong>Éditeur:</strong> {{ book.publisher.name }}
          </div>
        </div>

        <div class="book-footer">
          <div class="book-price">
            <strong>{{ book.price }} €</strong>
          </div>
          <div class="book-stock" :class="{ 'low-stock': book.stock < 10, 'out-of-stock': book.stock === 0 }">
            {{ book.stock === 0 ? 'Rupture de stock' : `${book.stock} en stock` }}
          </div>
        </div>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="!loading && !error && totalPages > 1" class="pagination">
      <button
        @click="goToPage(currentPage - 1)"
        :disabled="currentPage <= 1"
        class="btn btn-outline"
      >
        Précédent
      </button>

      <span class="page-info">
        Page {{ currentPage }} sur {{ totalPages }}
      </span>

      <button
        @click="goToPage(currentPage + 1)"
        :disabled="currentPage >= totalPages"
        class="btn btn-outline"
      >
        Suivant
      </button>
    </div>
  </div>
</template>

<script>
import ApiService from '../services/ApiService.js';

export default {
  name: 'BooksPage',
  props: ['token'],
  data() {
    return {
      books: [],
      loading: false,
      error: null,
      currentPage: 1,
      totalPages: 1,
      totalItems: 0,
      filters: {
        title: '',
        author: '',
        isbn: '',
        itemsPerPage: 10,
        sortBy: '',
        sortOrder: 'asc'
      },
      debounceTimer: null,
      titlesList: [],
      authorsList: []
    }
  },
  async mounted() {
    await this.loadBooks();
    await this.loadTitlesAndAuthors();
  },
  methods: {
    async loadBooks() {
      this.loading = true;
      this.error = null;

      try {
        const params = {
          page: this.currentPage,
          itemsPerPage: this.filters.itemsPerPage
        };

        // Add filters
        if (this.filters.title) params.title = this.filters.title;
        if (this.filters.author) params.authorSearch = this.filters.author;
        if (this.filters.isbn) params.isbn = this.filters.isbn;

        // Add sorting
        if (this.filters.sortBy) {
          params[`order[${this.filters.sortBy}]`] = this.filters.sortOrder;
        }

        const response = await ApiService.getBooks(params);

        this.books = response.member || response['hydra:member'] || [];
        this.totalItems = response.totalItems || response['hydra:totalItems'] || 0;
        this.totalPages = Math.ceil(this.totalItems / this.filters.itemsPerPage);

      } catch (error) {
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },

    applyFilters() {
      // Debounce the filter application
      clearTimeout(this.debounceTimer);
      this.debounceTimer = setTimeout(() => {
        this.currentPage = 1;
        this.loadBooks();
      }, 300);
    },

    async goToPage(page) {
      if (page >= 1 && page <= this.totalPages) {
        this.currentPage = page;
        await this.loadBooks();
      }
    },

    formatDate(dateString) {
      return new Date(dateString).toLocaleDateString('fr-FR');
    },

    truncateText(text, maxLength) {
      if (text.length <= maxLength) return text;
      return text.substring(0, maxLength) + '...';
    },

    async loadTitlesAndAuthors() {
      try {
        // Load all books to get unique titles and authors
        const response = await ApiService.getBooks({ itemsPerPage: 1000 });
        const allBooks = response.member || response['hydra:member'] || [];

        // Extract unique titles
        this.titlesList = [...new Set(allBooks.map(book => book.title))].sort();

        // Extract unique authors (firstName + lastName)
        this.authorsList = [...new Set(
          allBooks
            .filter(book => book.author)
            .map(book => `${book.author.firstName} ${book.author.lastName}`)
        )].sort();
      } catch (error) {
        console.error('Erreur lors du chargement des listes:', error);
      }
    },

    clearFilter(filterName) {
      this.filters[filterName] = '';
      this.applyFilters();
    }
  }
}
</script>

<style scoped>
.filter-with-clear {
  position: relative;
}

.filter-with-clear .clear-btn {
  position: absolute;
  right: 8px;
  top: 50%;
  transform: translateY(-50%);
  background: #dc3545;
  color: white;
  border: none;
  border-radius: 50%;
  width: 24px;
  height: 24px;
  font-size: 20px;
  line-height: 1;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0;
  transition: background-color 0.2s;
}

.filter-with-clear .clear-btn:hover {
  background: #c82333;
}

.filter-with-clear input.form-control {
  padding-right: 36px;
}
</style>