<template>
  <div class="min-h-screen bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors">
    <header class="border-b border-gray-200 dark:border-gray-700">
      <div class="w-full max-w-3xl lg:max-w-5xl xl:max-w-7xl mx-auto px-4 py-3 flex items-center gap-6">
        <div class="flex items-center space-x-2">
          <h1 class="text-xl font-semibold">My Contents</h1>
          <button 
            @click="toggleMenu"
            class="lg:hidden p-2 rounded-md text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none"
            aria-label="Toggle menu"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
        
        <div class="hidden lg:flex items-center gap-6 flex-1">
          <a :href="route('contents.index')" class="font-medium hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Home</a>
          <a :href="route('contents.create')" class="font-medium hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Create</a>
          <a :href="route('icons.index')" class="font-medium hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Icons</a>
          <a :href="route('meta-manager.index')" class="font-medium hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Meta Manager</a>
          <a :href="route('terms.index')" class="font-medium hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Terms</a>
          <form :action="route('contents.search')" method="GET" class="flex items-center gap-1">
            <input
              type="text"
              name="q"
              placeholder="Search..."
              class="px-2 py-1 text-sm border rounded-lg bg-white dark:bg-gray-700 border-gray-300 dark:border-gray-600 focus:outline-none focus:ring focus:ring-blue-200 dark:focus:ring-blue-400"
            />
            <button type="submit" class="px-3 py-1 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Search</button>
          </form>
        </div>
        
        <div class="ml-auto"><ThemeToggle /></div>
      </div>
      
      <!-- Mobile menu -->
      <div v-show="isMenuOpen" class="lg:hidden border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
        <div class="px-4 py-3 space-y-2">
          <a :href="route('contents.index')" class="block py-2 font-medium hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Home</a>
          <a :href="route('contents.create')" class="block py-2 font-medium hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Create</a>
          <a :href="route('icons.index')" class="block py-2 font-medium hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Icons</a>
          <a :href="route('meta-manager.index')" class="block py-2 font-medium hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Meta Manager</a>
          <a :href="route('terms.index')" class="block py-2 font-medium hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Terms</a>
          <form :action="route('contents.search')" method="GET" class="flex items-center gap-1 py-2">
            <input
              type="text"
              name="q"
              placeholder="Search..."
              class="flex-1 px-2 py-1 text-sm border rounded-lg bg-white dark:bg-gray-700 border-gray-300 dark:border-gray-600 focus:outline-none focus:ring focus:ring-blue-200 dark:focus:ring-blue-400"
            />
            <button type="submit" class="px-3 py-1 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Search</button>
          </form>
        </div>
      </div>
    </header>
    
    <main class="p-4">
      <slot />
    </main>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { route } from 'ziggy-js'
import ThemeToggle from '../components/ThemeToggle.vue'

const isMenuOpen = ref(false)

const toggleMenu = () => {
  isMenuOpen.value = !isMenuOpen.value
}
</script>
