<template>
  <div class="flex flex-col sm:flex-row gap-4">
    <div class="w-full sm:w-1/3">
      <label for="meta-name" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
        Metadata Name
      </label>
      <input
        type="text"
        id="meta-name"
        :value="metaName"
        tabindex="1"
        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
        placeholder="Ex: name"
        @input="$emit('update:metaName', ($event.target as HTMLInputElement).value)"
      >
    </div>
    <div class="w-full sm:w-2/3">
      <div class="flex items-center justify-between mb-1">
        <label for="meta-value" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Metadata Value</label>
        <div class="flex items-center gap-4">
          <label class="flex items-center gap-1 text-sm text-gray-600 dark:text-gray-300">
            <input
              type="checkbox"
              v-model="isLongText"
              tabindex="4"
              :disabled="isRelation || isFileMode"
              @change="onLongTextToggle"
            >
            Long text
          </label>
          <label class="flex items-center gap-1 text-sm text-gray-600 dark:text-gray-300">
            <input
              type="checkbox"
              v-model="isFileMode"
              tabindex="5"
              :disabled="isRelation || isLongText"
              @change="onFileModeToggle"
            >
            File
          </label>
        </div>
      </div>

      <!-- Relation input -->
      <template v-if="isRelation">
        <input
          type="number"
          id="meta-value"
          :value="metaValue"
          tabindex="2"
          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
          placeholder="Content ID"
          min="1"
          step="1"
          @input="$emit('update:metaValue', ($event.target as HTMLInputElement).value)"
        >
        <p class="mt-1 text-xs text-purple-500 dark:text-purple-400">This meta is a relation — enter an existing content ID.</p>
      </template>

      <!-- File input -->
      <template v-else-if="isFileMode">
        <input
          ref="fileInputRef"
          type="file"
          tabindex="2"
          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 dark:file:bg-blue-900/30 dark:file:text-blue-300 hover:file:bg-blue-100 transition"
          @change="onFileChange"
        >
        <p v-if="selectedFileName" class="mt-1 text-xs text-green-600 dark:text-green-400">Selected: {{ selectedFileName }}</p>
      </template>

      <!-- Long text textarea -->
      <template v-else-if="isLongText">
        <textarea
          id="meta-value"
          rows="4"
          tabindex="3"
          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
          placeholder="Enter long text here..."
          :value="longText"
          @input="$emit('update:longText', ($event.target as HTMLTextAreaElement).value)"
        ></textarea>
      </template>

      <!-- Plain text input -->
      <template v-else>
        <input
          type="text"
          id="meta-value"
          :value="metaValue"
          tabindex="2"
          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
          placeholder="Value here"
          @input="$emit('update:metaValue', ($event.target as HTMLInputElement).value)"
        >
      </template>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent, ref, type PropType } from 'vue'

export default defineComponent({
  name: 'AddingMetaDataInput',

  data() {
    return {
      isLongText: false,
      isFileMode: false,
      selectedFileName: '' as string,
    }
  },

  props: {
    metaName: {
      type: String as PropType<string>,
      required: true,
    },
    metaValue: {
      type: String as PropType<string>,
      required: false,
      default: '',
    },
    longText: {
      type: String as PropType<string>,
      required: false,
      default: '',
    },
    fileObject: {
      type: Object as PropType<File | null>,
      required: false,
      default: null,
    },
    relationMetaNames: {
      type: Array as PropType<string[]>,
      default: () => [],
    },
  },

  emits: ['update:metaName', 'update:metaValue', 'update:longText', 'update:fileObject'],

  computed: {
    isRelation(): boolean {
      return this.relationMetaNames.includes(this.metaName.trim())
    },
  },

  methods: {
    onLongTextToggle() {
      if (this.isLongText) {
        this.$emit('update:longText', this.metaValue)
        this.$emit('update:metaValue', '')
      } else {
        this.$emit('update:metaValue', this.longText)
        this.$emit('update:longText', '')
      }
    },

    onFileModeToggle() {
      if (!this.isFileMode) {
        // Turned off — clear the file
        this.selectedFileName = ''
        this.$emit('update:fileObject', null)
      }
    },

    onFileChange(event: Event) {
      const input = event.target as HTMLInputElement
      const file = input.files?.[0] ?? null
      this.selectedFileName = file ? file.name : ''
      this.$emit('update:fileObject', file)
    },

    /** Called by parent to reset the component between entries */
    reset() {
      this.isLongText = false
      this.isFileMode = false
      this.selectedFileName = ''
      const fileInput = this.$refs.fileInputRef as HTMLInputElement | undefined
      if (fileInput) fileInput.value = ''
    },
  },
})
</script>
