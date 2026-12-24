<template>
  <form @submit.prevent="submit" class="flex flex-col sm:flex-row gap-3 items-end">
    <div class="flex-1">
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Icon Name</label>
      <input
        v-model="name"
        type="text"
        required
        placeholder="e.g. star"
        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
      />
      <p v-if="errors.name" class="mt-1 text-xs text-red-500">{{ errors.name }}</p>
    </div>
    <div class="flex-1">
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Image File</label>
      <input
        type="file"
        accept="image/*,.svg"
        required
        @change="onFile"
        class="w-full text-sm text-gray-700 dark:text-gray-200 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer"
      />
      <p v-if="errors.file" class="mt-1 text-xs text-red-500">{{ errors.file }}</p>
    </div>
    <Button type="submit" variant="primary">Upload</Button>
  </form>
</template>

<script lang="ts">
import { defineComponent, ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import Button from './Button.vue'

export default defineComponent({
  name: 'UploadIcon',
  components: { Button },
  setup() {
    const name = ref('')
    const file = ref<File | null>(null)
    const page = usePage()
    const errors = ref<Record<string, string>>({})

    const onFile = (e: Event) => {
      file.value = (e.target as HTMLInputElement).files?.[0] ?? null
    }

    const submit = () => {
      if (!file.value) return
      errors.value = {}
      router.post(route('icons.store'), { name: name.value, file: file.value }, {
        onError: (e) => { errors.value = e }
      })
    }

    return { name, onFile, submit, errors }
  }
})
</script>
