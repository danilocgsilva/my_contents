<template>
  <li class="py-4 px-6">
    <div class="flex flex-col justify-between items-start">
      <span class="text-xs text-gray-400 dark:text-gray-500">#{{ content.id }}</span>
      <div
        class="mt-1 flex flex-wrap gap-x-6 gap-y-1 text-sm text-gray-600 dark:text-gray-400"
      >
        <ul>
          <li v-for="metadata in sortedMetaDatas" v-bind:key="metadata.metaName">
            <span :class="prominentMetaNames?.includes(metadata.metaName) ? 'text-gray-600 dark:text-gray-300 font-bold' : 'text-gray-400'">{{ metadata.metaName }}</span>:
            <span v-if="metadata.isLongText" v-html="toHtmlNewlines(metadata.metaValue)" :class="{ 'font-bold text-gray-900 dark:text-gray-100': prominentMetaNames?.includes(metadata.metaName) }"></span>
            <span v-else :class="{ 'font-bold text-gray-900 dark:text-gray-100': prominentMetaNames?.includes(metadata.metaName) }">{{ metadata.metaValue }}</span>
          </li>
        </ul>
      </div>
      <slot name="actions"></slot>
    </div>
  </li>
</template>

<script setup lang="ts">

import { computed } from 'vue'
import { MetaData } from '../types/MetaData';
import { Content } from '../types/Content';

const props = defineProps<{
  metaDatas: MetaData[];
  content: Content;
  prominentMetaNames?: string[];
}>();

const sortedMetaDatas = computed(() => {
  if (!props.prominentMetaNames?.length) return props.metaDatas
  return [...props.metaDatas].sort((a, b) => {
    const aP = props.prominentMetaNames!.includes(a.metaName) ? 0 : 1
    const bP = props.prominentMetaNames!.includes(b.metaName) ? 0 : 1
    return aP - bP
  })
})

function toHtmlNewlines(value: string): string {
  return value.split('\n').join('<br>')
}

</script>
