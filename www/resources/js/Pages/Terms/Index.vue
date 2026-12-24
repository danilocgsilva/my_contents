<template>
  <AppLayout>
    <div class="max-w-3xl lg:max-w-5xl xl:max-w-7xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden p-8 space-y-8">
      <h1 class="text-2xl font-bold">Term Management</h1>

      <form @submit.prevent="submit" class="flex flex-wrap gap-3 items-end">
        <div>
          <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">Value</label>
          <input
            v-model="form.value"
            type="text"
            required
            placeholder="e.g. active"
            class="px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500"
          />
        </div>
        <div>
          <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">Icon</label>
          <select
            v-model="form.icon_id"
            required
            class="px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500"
          >
            <option value="">— select icon —</option>
            <option v-for="icon in icons" :key="icon.id" :value="icon.id">{{ icon.name }}</option>
          </select>
        </div>
        <div v-if="selectedIcon" class="flex items-center">
          <img :src="selectedIcon.url" :alt="selectedIcon.name" class="w-8 h-8 object-contain" />
        </div>
        <button type="submit" class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
          Save Term
        </button>
      </form>

      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-gray-200 dark:border-gray-700">
            <th class="py-2 pr-8 text-sm font-semibold text-gray-600 dark:text-gray-300">Value</th>
            <th class="py-2 pr-8 text-sm font-semibold text-gray-600 dark:text-gray-300">Icon</th>
            <th class="py-2 text-sm font-semibold text-gray-600 dark:text-gray-300"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
          <tr v-for="term in terms" :key="term.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
            <td class="py-2 pr-8 text-gray-900 dark:text-gray-100">{{ term.value }}</td>
            <td class="py-2 pr-8">
              <div class="flex items-center gap-2">
                <img v-if="term.icon_url" :src="term.icon_url" class="w-5 h-5 object-contain" />
                <span class="text-sm text-gray-600 dark:text-gray-300">{{ term.icon_name }}</span>
              </div>
            </td>
            <td class="py-2">
              <button
                @click="remove(term.id)"
                class="text-xs text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 transition"
              >Remove</button>
            </td>
          </tr>
          <tr v-if="terms.length === 0">
            <td colspan="3" class="py-4 text-gray-500 dark:text-gray-400 text-sm">No terms defined yet.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppLayout>
</template>

<script lang="ts">
import { defineComponent, type PropType, reactive, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import AppLayout from '../../Layouts/AppLayout.vue'

interface Term {
  id: number
  value: string
  icon_id: number
  icon_url: string | null
  icon_name: string | null
}

interface Icon {
  id: number
  name: string
  url: string
}

export default defineComponent({
  name: 'TermsIndex',
  components: { AppLayout },
  props: {
    terms: { type: Array as PropType<Term[]>, required: true },
    icons: { type: Array as PropType<Icon[]>, required: true },
  },
  setup(props) {
    const form = reactive({ value: '', icon_id: '' })
    const selectedIcon = computed(() =>
      form.icon_id ? props.icons.find(i => i.id === Number(form.icon_id)) ?? null : null
    )
    return { form, selectedIcon }
  },
  methods: {
    submit() {
      router.post(route('terms.store'), { ...this.form }, {
        onSuccess: () => { this.form.value = ''; this.form.icon_id = '' }
      })
    },
    remove(id: number) {
      if (confirm('Remove this term?')) {
        router.delete(route('terms.destroy', { id }))
      }
    }
  }
})
</script>
