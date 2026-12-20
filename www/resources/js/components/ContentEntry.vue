<template>
  <li class="py-4 px-6">
    <div class="flex flex-col justify-between items-start">
      <span class="text-xs text-gray-400 dark:text-gray-500">#{{ content.id }}</span>
      <div
        class="mt-1 flex flex-wrap gap-x-6 gap-y-1 text-sm text-gray-600 dark:text-gray-400"
      >
        <ul>
          <li v-for="metadata in metaDatas" v-bind:key="metadata.metaName">
            <span class="text-gray-400">{{ metadata.metaName }}</span>:
            <span v-if="metadata.isLongText" v-html="toHtmlNewlines(metadata.metaValue)"></span>
            <span v-else>{{ metadata.metaValue }}</span>
          </li>
        </ul>
      </div>
      <slot name="actions"></slot>
    </div>
  </li>
</template>

<script setup lang="ts">

import { MetaData } from '../types/MetaData';
import { Content } from '../types/Content';

defineProps<{
  metaDatas: MetaData[];
  content: Content;
}>();

function toHtmlNewlines(value: string): string {
  return value.split('\n').join('<br>');
}

</script>
