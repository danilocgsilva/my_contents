<template>
  <ul class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4">
    <li
      v-for="icon in icons"
      :key="icon.id"
      class="flex flex-col items-center gap-2 p-3 border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-800"
    >
      <img :src="icon.url" :alt="icon.name" class="w-12 h-12 object-contain" />
      <span class="text-xs text-center text-gray-700 dark:text-gray-300 break-all">{{ icon.name }}</span>
      <button
        @click="remove(icon.id)"
        class="text-xs text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 transition"
      >
        Remove
      </button>
    </li>
    <li v-if="icons.length === 0" class="col-span-full text-gray-500 dark:text-gray-400 text-sm">
      No icons uploaded yet.
    </li>
  </ul>
</template>

<script lang="ts">
import { defineComponent, type PropType } from 'vue'
import { router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'

interface Icon {
  id: number
  name: string
  filename: string
  url: string
}

export default defineComponent({
  name: 'IconsList',
  props: {
    icons: {
      type: Array as PropType<Icon[]>,
      required: true
    }
  },
  methods: {
    remove(id: number) {
      if (confirm('Remove this icon?')) {
        router.delete(route('icons.destroy', { id }))
      }
    }
  }
})
</script>
