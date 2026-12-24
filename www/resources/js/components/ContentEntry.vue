<template>
  <li :id="`content-${content.id}`" class="py-4 px-6">
    <div class="flex flex-col items-start gap-2">
      <span class="text-xs text-gray-400 dark:text-gray-500">#{{ content.id }}</span>
      <ul class="space-y-1">
        <li v-for="metadata in sortedMetaDatas" v-bind:key="metadata.metaName" :class="['flex gap-2', metadata.isLongText ? 'items-start' : 'items-center']">
          <template v-if="prominentMetaNames?.includes(metadata.metaName)">
            <span :title="metadata.metaDate ?? undefined" class="text-base font-bold text-gray-700 dark:text-gray-200 cursor-help">{{ metadata.metaName }}:</span>
            <RelationLink
              v-if="relationMetaNames?.includes(metadata.metaName)"
              :contentId="metadata.metaValue"
              :prominent="true"
              :prominentMetaNames="prominentMetaNames"
              :iconRenderMetaNames="iconRenderMetaNames"
              :metaTermsMap="metaTermsMap"
            />
            <FilePreview v-else-if="metadata.isFile" :url="String(metadata.metaValue)" :title="metadata.metaDate ?? undefined" prominent />
            <span v-else :title="metadata.metaDate ?? undefined" class="text-base font-bold text-gray-900 dark:text-gray-100 cursor-help">{{ metadata.metaValue }}</span>
          </template>
          <template v-else>
            <span :title="metadata.metaDate ?? undefined" class="text-sm text-gray-400 cursor-help">{{ metadata.metaName }}:</span>
            <span v-if="metadata.isLongText" :title="metadata.metaDate ?? undefined" class="text-sm text-gray-600 dark:text-gray-400 cursor-help" v-html="toHtmlNewlines(metadata.metaValue)"></span>
            <RelationLink
              v-else-if="relationMetaNames?.includes(metadata.metaName)"
              :contentId="metadata.metaValue"
              :prominent="false"
              :prominentMetaNames="prominentMetaNames"
              :iconRenderMetaNames="iconRenderMetaNames"
              :metaTermsMap="metaTermsMap"
            />
            <FilePreview v-else-if="metadata.isFile" :url="String(metadata.metaValue)" :title="metadata.metaDate ?? undefined" />
            <span v-else :title="metadata.metaDate ?? undefined" class="text-sm text-gray-600 dark:text-gray-400 cursor-help">{{ metadata.metaValue }}</span>
          </template>
          <img v-if="iconForMeta(metadata.metaName, String(metadata.metaValue))" :src="iconForMeta(metadata.metaName, String(metadata.metaValue))" class="w-8 h-8 object-contain" />
        </li>
      </ul>
      <div class="mt-2">
        <slot name="actions"></slot>
      </div>
    </div>
  </li>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { MetaData } from '../types/MetaData'
import { Content } from '../types/Content'
import RelationLink from './RelationLink.vue'
import FilePreview from './FilePreview.vue'

const props = defineProps<{
  metaDatas: MetaData[]
  content: Content
  prominentMetaNames?: string[]
  iconRenderMetaNames?: string[]
  metaTermsMap?: Record<string, string>
  relationMetaNames?: string[]
}>()

const sortedMetaDatas = computed(() => {
  return [...props.metaDatas].sort((a, b) => {
    const aProminent = props.prominentMetaNames?.includes(a.metaName) ? 0 : 1
    const bProminent = props.prominentMetaNames?.includes(b.metaName) ? 0 : 1
    if (aProminent !== bProminent) return aProminent - bProminent
    const aIcon = iconForMeta(a.metaName, String(a.metaValue)) ? 0 : 1
    const bIcon = iconForMeta(b.metaName, String(b.metaValue)) ? 0 : 1
    return aIcon - bIcon
  })
})

function iconForMeta(metaName: string, value: string): string | null {
  if (!props.iconRenderMetaNames?.includes(metaName)) return null
  return props.metaTermsMap?.[value] ?? null
}

function toHtmlNewlines(value: string): string {
  return value.split('\n').join('<br>')
}
</script>
