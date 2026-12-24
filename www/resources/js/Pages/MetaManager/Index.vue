<template>
  <AppLayout>
    <div class="max-w-3xl lg:max-w-5xl xl:max-w-7xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden p-8">
      <h1 class="text-2xl font-bold mb-6">Meta Manager</h1>

      <table class="w-full text-left border-collapse table-fixed">
        <thead>
          <tr class="border-b border-gray-200 dark:border-gray-700">
            <th class="py-2 pr-8 text-sm font-semibold text-gray-600 dark:text-gray-300">Meta Name</th>
            <th class="py-2 pr-8 text-sm font-semibold text-gray-600 dark:text-gray-300">Occurrences</th>
            <th class="py-2 pr-8 text-sm font-semibold text-gray-600 dark:text-gray-300 w-40">Prominent</th>
            <th class="py-2 pr-8 text-sm font-semibold text-gray-600 dark:text-gray-300 w-36">Render Icon</th>
            <th class="py-2 text-sm font-semibold text-gray-600 dark:text-gray-300 w-36">Relation</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
          <tr v-for="meta in localMetas" :key="meta.meta_name" class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
            <td class="py-2 pr-8 text-gray-900 dark:text-gray-100">{{ meta.meta_name }}</td>
            <td class="py-2 pr-8 text-gray-500 dark:text-gray-400">{{ meta.occurrences }}</td>
            <td class="py-2 pr-8 w-40">
              <span v-if="meta.is_relation" class="text-xs text-gray-400 dark:text-gray-500 italic">not compatible with relation</span>
              <button
                v-else
                @click="toggleProminent(meta.meta_name)"
                :class="meta.is_prominent
                  ? 'bg-yellow-400 text-yellow-900 hover:bg-yellow-300'
                  : 'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-300 dark:hover:bg-gray-600'"
                class="px-3 py-1 rounded-full text-xs font-semibold transition-colors"
              >
                {{ meta.is_prominent ? '★ Prominent' : '☆ Set prominent' }}
              </button>
            </td>
            <td class="py-2 pr-8 w-36">
              <span v-if="meta.is_relation" class="text-xs text-gray-400 dark:text-gray-500 italic">not compatible with relation</span>
              <button
                v-else
                @click="toggleRenderIcon(meta.meta_name)"
                :class="meta.render_icon
                  ? 'bg-blue-500 text-white hover:bg-blue-400'
                  : 'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-300 dark:hover:bg-gray-600'"
                class="px-3 py-1 rounded-full text-xs font-semibold transition-colors"
              >
                {{ meta.render_icon ? '✓ On' : 'Off' }}
              </button>
            </td>
            <td class="py-2 w-36">
              <button
                @click="toggleRelation(meta.meta_name)"
                :class="meta.is_relation
                  ? 'bg-purple-500 text-white hover:bg-purple-400'
                  : 'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:bg-gray-300 dark:hover:bg-gray-600'"
                class="px-3 py-1 rounded-full text-xs font-semibold transition-colors"
              >
                {{ meta.is_relation ? '⇄ Relation' : '⇄ Set relation' }}
              </button>
            </td>
          </tr>
          <tr v-if="localMetas.length === 0">
            <td colspan="5" class="py-4 text-gray-500 dark:text-gray-400 text-sm">No metadata found.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppLayout>
</template>

<script lang="ts">
import { defineComponent, ref, type PropType } from 'vue'
import { router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import AppLayout from '../../Layouts/AppLayout.vue'

interface MetaSummary {
  meta_name: string
  occurrences: number
  is_prominent: boolean
  render_icon: boolean
  is_relation: boolean
}

export default defineComponent({
  name: 'MetaManagerIndex',
  components: { AppLayout },
  props: {
    metas: { type: Array as PropType<MetaSummary[]>, required: true },
  },
  setup(props) {
    const localMetas = ref<MetaSummary[]>(props.metas.map(m => ({ ...m })))

    function toggleRelation(metaName: string) {
      const meta = localMetas.value.find(m => m.meta_name === metaName)
      if (!meta) return
      meta.is_relation = !meta.is_relation
      router.post(route('meta-manager.toggle-relation'), { meta_name: metaName })
    }

    function toggleProminent(metaName: string) {
      const meta = localMetas.value.find(m => m.meta_name === metaName)
      if (!meta) return
      meta.is_prominent = !meta.is_prominent
      router.post(route('meta-manager.toggle-prominent'), { meta_name: metaName })
    }

    function toggleRenderIcon(metaName: string) {
      const meta = localMetas.value.find(m => m.meta_name === metaName)
      if (!meta) return
      meta.render_icon = !meta.render_icon
      router.post(route('meta-manager.toggle-render-icon'), { meta_name: metaName })
    }

    return { localMetas, toggleRelation, toggleProminent, toggleRenderIcon }
  },
})
</script>
