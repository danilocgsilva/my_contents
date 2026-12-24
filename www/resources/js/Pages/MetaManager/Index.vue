<template>
  <AppLayout>
    <div class="max-w-3xl lg:max-w-5xl xl:max-w-7xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden p-8">
      <h1 class="text-2xl font-bold mb-6">Meta Manager</h1>

      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-gray-200 dark:border-gray-700">
            <th class="py-2 pr-8 text-sm font-semibold text-gray-600 dark:text-gray-300">Meta Name</th>
            <th class="py-2 pr-8 text-sm font-semibold text-gray-600 dark:text-gray-300">Occurrences</th>
            <th class="py-2 pr-8 text-sm font-semibold text-gray-600 dark:text-gray-300">Prominent</th>
            <th class="py-2 text-sm font-semibold text-gray-600 dark:text-gray-300">Render Icon</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
          <tr v-for="meta in metas" :key="meta.meta_name" class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
            <td class="py-2 pr-8 text-gray-900 dark:text-gray-100">{{ meta.meta_name }}</td>
            <td class="py-2 pr-8 text-gray-500 dark:text-gray-400">{{ meta.occurrences }}</td>
            <td class="py-2 pr-8">
              <button
                @click="toggleProminent(meta.meta_name)"
                :class="meta.is_prominent
                  ? 'bg-yellow-400 text-yellow-900 hover:bg-yellow-300'
                  : 'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-300 dark:hover:bg-gray-600'"
                class="px-3 py-1 rounded-full text-xs font-semibold transition-colors"
              >
                {{ meta.is_prominent ? '★ Prominent' : '☆ Set prominent' }}
              </button>
            </td>
            <td class="py-2">
              <button
                @click="toggleRenderIcon(meta.meta_name)"
                :class="meta.render_icon
                  ? 'bg-blue-500 text-white hover:bg-blue-400'
                  : 'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-300 dark:hover:bg-gray-600'"
                class="px-3 py-1 rounded-full text-xs font-semibold transition-colors"
              >
                {{ meta.render_icon ? '✓ On' : 'Off' }}
              </button>
            </td>
          </tr>
          <tr v-if="metas.length === 0">
            <td colspan="4" class="py-4 text-gray-500 dark:text-gray-400 text-sm">No metadata found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppLayout>
</template>

<script lang="ts">
import { defineComponent, type PropType } from 'vue'
import { router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import AppLayout from '../../Layouts/AppLayout.vue'

interface MetaSummary {
  meta_name: string
  occurrences: number
  is_prominent: boolean
  render_icon: boolean
}

export default defineComponent({
  name: 'MetaManagerIndex',
  components: { AppLayout },
  props: {
    metas: { type: Array as PropType<MetaSummary[]>, required: true },
  },
  methods: {
    toggleProminent(metaName: string) {
      router.post(route('meta-manager.toggle-prominent'), { meta_name: metaName })
    },
    toggleRenderIcon(metaName: string) {
      router.post(route('meta-manager.toggle-render-icon'), { meta_name: metaName })
    },
  }
})
</script>
