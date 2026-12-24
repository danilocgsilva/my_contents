<template>
  <span class="inline-flex items-center gap-1">
    <!-- Image preview -->
    <a v-if="isImage" :href="url" target="_blank" rel="noopener">
      <img
        :src="url"
        :alt="fileName"
        :class="prominent
          ? 'h-24 max-w-xs object-contain rounded border border-gray-200 dark:border-gray-700'
          : 'h-16 max-w-[8rem] object-contain rounded border border-gray-200 dark:border-gray-700'"
      />
    </a>

    <!-- Generic download link -->
    <a
      v-else
      :href="url"
      target="_blank"
      rel="noopener"
      :class="prominent
        ? 'flex items-center gap-1 text-base font-semibold text-blue-600 dark:text-blue-400 hover:underline'
        : 'flex items-center gap-1 text-sm text-blue-600 dark:text-blue-400 hover:underline'"
      :download="fileName"
    >
      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd"
          d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586L7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z"
          clip-rule="evenodd" />
      </svg>
      {{ fileName }}
    </a>
  </span>
</template>

<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
  url: string
  prominent?: boolean
}>()

const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'avif']

const fileName = computed(() => {
  try {
    const decoded = decodeURIComponent(props.url.split('/').pop() ?? props.url)
    // Strip UUID prefix added during upload (uuid.ext → keep ext part)
    return decoded
  } catch {
    return props.url.split('/').pop() ?? props.url
  }
})

const isImage = computed(() => {
  const ext = fileName.value.split('.').pop()?.toLowerCase() ?? ''
  return IMAGE_EXTENSIONS.includes(ext)
})
</script>
