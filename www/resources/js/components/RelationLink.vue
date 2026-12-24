<template>
  <span class="relative inline-block" @mouseenter="onEnter" @mouseleave="onLeave">
    <a
      :href="route('contents.show', { content: contentId })"
      :class="prominent
        ? 'text-base font-bold text-blue-600 dark:text-blue-400 hover:underline'
        : 'text-sm text-blue-600 dark:text-blue-400 hover:underline'"
    >
      #{{ contentId }}
    </a>

    <Transition
      enter-active-class="transition ease-out duration-150"
      enter-from-class="opacity-0 translate-y-1"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-100"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 translate-y-1"
    >
      <div
        v-if="showTooltip"
        class="absolute z-50 left-0 top-full mt-2 w-80 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4"
      >
        <div v-if="loading" class="text-xs text-gray-400 dark:text-gray-500">Loading…</div>
        <div v-else-if="error" class="text-xs text-red-500">Could not load content.</div>
        <template v-else-if="relatedContent">
          <span class="text-xs text-gray-400 dark:text-gray-500 mb-2 block">#{{ relatedContent.id }}</span>
          <ul class="space-y-1">
            <li
              v-for="metadata in sortedMetaDatas"
              :key="metadata.metaName"
              :title="metadata.metaDate ?? undefined"
              :class="['flex gap-2', metadata.isLongText ? 'items-start' : 'items-center']"
            >
              <template v-if="prominentMetaNames?.includes(metadata.metaName)">
                <span class="text-base font-bold text-gray-700 dark:text-gray-200">{{ metadata.metaName }}:</span>
                <span class="text-base font-bold text-gray-900 dark:text-gray-100">{{ metadata.metaValue }}</span>
              </template>
              <template v-else>
                <span class="text-sm text-gray-400">{{ metadata.metaName }}:</span>
                <span v-if="metadata.isLongText" class="text-sm text-gray-600 dark:text-gray-400 max-h-24 overflow-y-auto block" v-html="toHtmlNewlines(String(metadata.metaValue))"></span>
                <span v-else class="text-sm text-gray-600 dark:text-gray-400">{{ metadata.metaValue }}</span>
              </template>
              <img
                v-if="iconForMeta(metadata.metaName, String(metadata.metaValue))"
                :src="iconForMeta(metadata.metaName, String(metadata.metaValue))"
                class="w-8 h-8 object-contain"
              />
            </li>
          </ul>
        </template>
      </div>
    </Transition>
  </span>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import { Content } from '../types/Content'
import { MetaData } from '../types/MetaData'

const props = defineProps<{
  contentId: number | string
  prominent?: boolean
  prominentMetaNames?: string[]
  iconRenderMetaNames?: string[]
  metaTermsMap?: Record<string, string>
}>()

const showTooltip = ref(false)
const loading = ref(false)
const error = ref(false)
const relatedContent = ref<Content | null>(null)
let leaveTimer: ReturnType<typeof setTimeout> | null = null

const page = usePage()

const sortedMetaDatas = computed(() => {
  if (!relatedContent.value) return []
  return [...relatedContent.value.metaDatas].sort((a, b) => {
    const aProminent = props.prominentMetaNames?.includes(a.metaName) ? 0 : 1
    const bProminent = props.prominentMetaNames?.includes(b.metaName) ? 0 : 1
    if (aProminent !== bProminent) return aProminent - bProminent
    const aIcon = iconForMeta(a.metaName, String(a.metaValue)) ? 0 : 1
    const bIcon = iconForMeta(b.metaName, String(b.metaValue)) ? 0 : 1
    return aIcon - bIcon
  })
})

async function onEnter() {
  if (leaveTimer) clearTimeout(leaveTimer)
  showTooltip.value = true

  if (relatedContent.value || loading.value) return
  loading.value = true
  error.value = false

  try {
    relatedContent.value = await fetchRelatedContent()
  } catch {
    error.value = true
  } finally {
    loading.value = false
  }
}

/**
 * Fetches the related content props as an Inertia JSON request.
 * A 409 means the browser is holding a stale asset version; reload the
 * current page once so Inertia refreshes it, then retry.
 */
async function fetchRelatedContent(): Promise<Content> {
  const url = route('contents.show', { content: props.contentId })

  for (let attempt = 0; attempt < 2; attempt++) {
    const headers: Record<string, string> = { 'X-Inertia': 'true', Accept: 'application/json' }
    if (page.version) headers['X-Inertia-Version'] = page.version

    const res = await fetch(url, { headers })
    if (res.ok) return (await res.json()).props.content as Content
    if (res.status !== 409) throw new Error(`Request failed with status ${res.status}`)

    await router.reload()
  }

  throw new Error('Stale Inertia version persisted after reload')
}

function onLeave() {
  leaveTimer = setTimeout(() => { showTooltip.value = false }, 120)
}

function iconForMeta(metaName: string, value: string): string | null {
  if (!props.iconRenderMetaNames?.includes(metaName)) return null
  return props.metaTermsMap?.[value] ?? null
}

function toHtmlNewlines(value: string): string {
  return value.split('\n').join('<br>')
}
</script>
