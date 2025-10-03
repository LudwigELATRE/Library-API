<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8 px-4">
    <div class="max-w-7xl mx-auto">
      <!-- Header -->
      <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex justify-between items-center">
          <div>
            <h2 class="text-3xl font-bold text-gray-800">📚 Book Catalog</h2>
            <p class="text-gray-600 mt-1">Discover our collection of {{ totalItems }} books</p>
          </div>
          <div class="text-right">
            <span class="text-4xl font-bold text-indigo-600">{{ totalItems }}</span>
            <p class="text-sm text-gray-500">Total Books</p>
          </div>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">🔍 Search & Filter</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
          <div class="relative">
            <input
              v-model="filters.title"
              @input="applyFilters"
              placeholder="Search by title..."
              class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
              list="titles-list"
            >
            <button
              v-if="filters.title"
              @click="clearFilter('title')"
              class="absolute right-2 top-1/2 -translate-y-1/2 w-6 h-6 bg-red-500 text-white rounded-full hover:bg-red-600 transition"
              type="button"
            >×</button>
            <datalist id="titles-list">
              <option v-for="title in titlesList" :key="title" :value="title">{{ title }}</option>
            </datalist>
          </div>

          <div class="relative">
            <input
              v-model="filters.author"
              @input="applyFilters"
              placeholder="Search by author..."
              class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
              list="authors-list"
            >
            <button
              v-if="filters.author"
              @click="clearFilter('author')"
              class="absolute right-2 top-1/2 -translate-y-1/2 w-6 h-6 bg-red-500 text-white rounded-full hover:bg-red-600 transition"
              type="button"
            >×</button>
            <datalist id="authors-list">
              <option v-for="author in authorsList" :key="author" :value="author">{{ author }}</option>
            </datalist>
          </div>

          <select v-model="filters.itemsPerPage" @change="applyFilters" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            <option value="10">10 per page</option>
            <option value="25">25 per page</option>
            <option value="50">50 per page</option>
            <option value="100">100 per page</option>
          </select>

          <select v-model="filters.sortBy" @change="applyFilters" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            <option value="">Sort by...</option>
            <option value="title">Title</option>
            <option value="publishedAt">Publication Date</option>
            <option value="price">Price</option>
          </select>

          <select v-model="filters.sortOrder" @change="applyFilters" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            <option value="asc">Ascending</option>
            <option value="desc">Descending</option>
          </select>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="text-center py-12">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
        <p class="text-indigo-600 mt-4 font-semibold">Loading books...</p>
      </div>

      <!-- Error -->
      <div v-if="error" class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-6">
        <p class="text-red-700">{{ error }}</p>
      </div>

      <!-- Books Grid -->
      <div v-if="!loading && !error" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="book in books" :key="book.id" class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 overflow-hidden">
          <div class="p-6">
            <div class="mb-4">
              <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-2">{{ book.title }}</h3>
              <p class="text-indigo-600 font-semibold">{{ book.author?.firstName }} {{ book.author?.lastName }}</p>
            </div>

            <div class="space-y-3 mb-4">
              <p v-if="book.publishedAt" class="text-sm text-gray-500">
                📅 {{ formatDate(book.publishedAt) }}
              </p>

              <p v-if="book.description" class="text-gray-600 text-sm line-clamp-3">
                {{ book.description }}
              </p>

              <div v-if="book.categories && book.categories.length" class="flex flex-wrap gap-2">
                <span
                  v-for="category in book.categories"
                  :key="category.id"
                  class="px-3 py-1 rounded-full text-xs font-semibold text-white"
                  :style="{ backgroundColor: category.color }"
                >
                  {{ category.name }}
                </span>
              </div>

              <p v-if="book.publisher" class="text-sm text-gray-500">
                🏢 {{ book.publisher.name }}
              </p>
            </div>

            <div class="pt-4 border-t border-gray-200 flex justify-between items-center">
              <span class="text-2xl font-bold text-green-600">{{ book.price }} €</span>
              <span
                class="px-3 py-1 rounded-full text-sm font-semibold"
                :class="{
                  'bg-green-100 text-green-700': book.stock > 10,
                  'bg-yellow-100 text-yellow-700': book.stock > 0 && book.stock <= 10,
                  'bg-red-100 text-red-700': book.stock === 0
                }"
              >
                {{ book.stock === 0 ? '❌ Out of stock' : `✅ ${book.stock} in stock` }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="!loading && !error && totalPages > 1" class="mt-8 flex justify-center items-center gap-4">
        <button
          @click="goToPage(currentPage - 1)"
          :disabled="currentPage <= 1"
          class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed transition"
        >
          ← Previous
        </button>

        <span class="text-gray-700 font-semibold">
          Page {{ currentPage }} of {{ totalPages }}
        </span>

        <button
          @click="goToPage(currentPage + 1)"
          :disabled="currentPage >= totalPages"
          class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed transition"
        >
          Next →
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import ApiService from '../services/ApiService.js';
import { defaultBooksState } from '../composables/useBooksData.js';

export default {
  name: 'BooksPage',
  props: ['token'],
  data() {
    return { ...defaultBooksState }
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
        this.error = 'Erreur lors du chargement des listes';
      }
    },

    clearFilter(filterName) {
      this.filters[filterName] = '';
      this.applyFilters();
    }
  }
}
</script>

