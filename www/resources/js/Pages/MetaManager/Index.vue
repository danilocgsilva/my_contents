<template>
  <AppLayout>
    <div class="max-w-3xl lg:max-w-5xl xl:max-w-7xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden p-8">
      <h1 class="text-2xl font-bold mb-6">Meta Manager</h1>

      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-gray-200 dark:border-gray-700">
            <th class="py-2 pr-8 text-sm font-semibold text-gray-600 dark:text-gray-300">Meta Name</th>
            <th class="py-2 text-sm font-semibold text-gray-600 dark:text-gray-300">Occurrences</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
          <tr v-for="meta in metas" :key="meta.meta_name" class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
            <td class="py-2 pr-8 text-gray-900 dark:text-gray-100">{{ meta.meta_name }}</td>
            <td class="py-2 text-gray-500 dark:text-gray-400">{{ meta.occurrences }}</td>
          </tr>
          <tr v-if="metas.length === 0">
            <td colspan="2" class="py-4 text-gray-500 dark:text-gray-400 text-sm">No metadata found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppLayout>
</template>

<script lang="ts">
import { defineComponent, type PropType } from 'vue'
import AppLayout from '../../Layouts/AppLayout.vue'

interface MetaSummary {
  meta_name: string
  occurrences: number
}

export default defineComponent({
  name: 'MetaManagerIndex',
  components: { AppLayout },
  props: {
    metas: {
      type: Array as PropType<MetaSummary[]>,
      required: true
    }
  }
})
</script>
