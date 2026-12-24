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
        @input="$emit('update:metaName', $event.target.value)"
      >
    </div>

    <div class="w-full sm:w-2/3">

      <div class="flex items-center justify-between mb-1">
        <label for="meta-value" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Metadata
          Value</label>
        <div class="flex items-center">
          <input
            type="checkbox"
            id="long-text"
            v-model="isLongText"
            tabindex="4"
            class="mr-2"
            :disabled="isRelation"
            @change="onToggle"
          >
          <label for="long-text" class="text-sm text-gray-600 dark:text-gray-300">Long text</label>
        </div>
      </div>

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
          @input="$emit('update:metaValue', $event.target.value)"
        >
        <p class="mt-1 text-xs text-purple-500 dark:text-purple-400">This meta is a relation — enter an existing content ID.</p>
      </template>
      
      <template v-else>
      <input
        v-if="!isLongText" 
        type="text" 
        id="meta-value" 
        :value="metaValue"
        tabindex="2"
        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
        placeholder="Value here" 
        @input="$emit('update:metaValue', $event.target.value)"
      >

      <textarea
        v-else
        id="meta-value"
        rows="4"
        tabindex="3"
        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
        placeholder="Enter long text here..."
        @input="$emit('update:longText', $event.target.value)" :value="longText"
      ></textarea>
      </template>
    </div>

  </div>
</template>

<script lang="ts">

import { defineComponent, computed, type PropType } from 'vue'

export default defineComponent({
  name: 'AddingMetaDataInput',
  data() {
    return {
      isLongText: false
    }
  },
  props: {
    metaName: {
      type: String as PropType<string>,
      required: true
    },
    metaValue: {
      type: String as PropType<string>,
      required: false,
      default: ''
    },
    longText: {
      type: String as PropType<string>,
      required: false,
      default: ''
    },
    relationMetaNames: {
      type: Array as PropType<string[]>,
      default: () => []
    }
  },
  emits: ['update:metaName', 'update:metaValue', 'update:longText'],
  computed: {
    isRelation(): boolean {
      return this.relationMetaNames.includes(this.metaName.trim())
    }
  },
  methods: {
    onToggle() {
      if (this.isLongText) {
        this.$emit('update:longText', this.metaValue)
        this.$emit('update:metaValue', '')
      } else {
        this.$emit('update:metaValue', this.longText)
        this.$emit('update:longText', '')
      }
    }
  }
})

</script>
