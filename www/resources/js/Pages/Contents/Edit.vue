<template>
  <AppLayout>
    <div
      class="max-w-3xl lg:max-w-5xl xl:max-w-7xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden p-8">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">
        Add Meta Contents
      </h1>
      <div class="mb-4">
        <a :href="route('contents.index', { page: indexPage }) + '#content-' + content.id"
          class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
          ← Back to listing
        </a>
      </div>
      <form class="space-y-6">
        <AddingMetaDataInput
          ref="metaInput"
          v-model:metaName="localMetaName"
          v-model:metaValue="localMetaValue"
          v-model:longText="localLongText"
          v-model:fileObject="localFile"
          :relationMetaNames="relationMetaNames"
        />
        <button type="button"
          class="w-full sm:w-auto px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-gray-800 transition flex items-center justify-center gap-2"
          @click="addMetadata">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
              d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
              clip-rule="evenodd" />
          </svg>
          Add metadata
        </button>

        <div class="mt-8">
          <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-200 mb-4">
            Metadata summary
          </h2>
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
              <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                  <th scope="col"
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Meta Name
                  </th>
                  <th scope="col"
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Meta Value
                  </th>
                  <th scope="col"
                    class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Actions
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="(metadata, index) in metadataList" :key="metadata.id"
                  :class="[{ 'opacity-50': metadata.deleted }, rowErrors[index] ? 'bg-red-50 dark:bg-red-900/20' : '']">
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                    {{ metadata.name }}
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300 max-w-xs align-top">
                    <div class="max-h-24 overflow-y-auto break-words">
                      <span v-if="metadata.isFile" class="flex items-center gap-1 text-blue-600 dark:text-blue-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                          <path fill-rule="evenodd" d="M8 4a3 3 0 00-3 3v4a5 5 0 0010 0V7a1 1 0 112 0v4a7 7 0 11-14 0V7a5 5 0 0110 0v4a3 3 0 11-6 0V7a1 1 0 012 0v4a1 1 0 102 0V7a3 3 0 00-3-3z" clip-rule="evenodd" />
                        </svg>
                        {{ metadata.value }}
                      </span>
                      <span v-else>{{ metadata.value }}</span>
                    </div>
                    <p v-if="rowErrors[index]" class="mt-1 text-xs text-red-600 dark:text-red-400">{{ rowErrors[index] }}</p>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium align-top">
                    <button type="button" @click="toggleDelete(metadata.id)"
                      class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition">
                      {{ metadata.deleted ? 'Restore' : 'Remove' }}
                    </button>
                  </td>
                </tr>
                <tr v-if="!metadataList.length">
                  <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                    No metadata added
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="flex justify-end">
          <button type="submit"
            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-gray-800 transition"
            @click.prevent="submitForm">
            Save Content
          </button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script lang="ts">
import AppLayout from '../../Layouts/AppLayout.vue'
import AddingMetaDataInput from '../../components/AddingMetaDataInput.vue'
import { router, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import { computed } from 'vue'

export default {
  name: 'ContentsEdit',

  components: {
    AppLayout,
    AddingMetaDataInput,
  },

  props: {
    content: Object,
    csrfToken: String,
    relationMetaNames: {
      type: Array as () => string[],
      default: () => [],
    },
    indexPage: {
      type: Number,
      default: 1,
    },
  },

  setup() {
    const page = usePage()
    const errors = computed(() => page.props.errors as Record<string, string>)
    const rowErrors = computed(() => {
      const map: Record<number, string> = {}
      for (const key in errors.value) {
        const match = key.match(/^metadatas\.(\d+)\.value$/)
        if (match) map[Number(match[1])] = errors.value[key]
      }
      return map
    })
    return { errors, rowErrors }
  },

  data() {
    return {
      localMetaName: '' as string,
      localMetaValue: '' as string,
      localLongText: '' as string,
      localFile: null as File | null,
      nextId: 1 as number,
      metadataList: [] as Array<{
        id: number
        name: string
        value: string
        longText: boolean
        isFile: boolean
        file: File | null
        deleted: boolean
      }>,
    }
  },

  mounted() {
    if (this.content && this.content.metaDatas) {
      this.metadataList = this.content.metaDatas.map((meta: any, index: number) => ({
        id: index + 1,
        name: meta.metaName,
        value: meta.metaValue,
        longText: !!meta.isLongText,
        isFile: !!meta.isFile,
        file: null,
        deleted: false,
      }))
      this.nextId = this.metadataList.length > 0
        ? Math.max(...this.metadataList.map(m => m.id)) + 1
        : 1
    }
  },

  methods: {
    route,

    addMetadata() {
      const hasFile = this.localFile !== null
      const hasText = this.localMetaValue.trim() || this.localLongText.trim()

      if (!this.localMetaName.trim() || (!hasText && !hasFile)) {
        alert('Please fill in both the metadata name and value.')
        return
      }

      this.metadataList.push({
        id: this.nextId++,
        name: this.localMetaName.trim(),
        value: hasFile ? this.localFile!.name : (this.localMetaValue.trim() || this.localLongText.trim()),
        longText: !!this.localLongText.trim(),
        isFile: hasFile,
        file: hasFile ? this.localFile : null,
        deleted: false,
      })

      this.localMetaName = ''
      this.localMetaValue = ''
      this.localLongText = ''
      this.localFile = null
      ;(this.$refs.metaInput as InstanceType<typeof AddingMetaDataInput>).reset()
    },

    toggleDelete(id: number) {
      const metadata = this.metadataList.find(m => m.id === id)
      if (metadata) metadata.deleted = !metadata.deleted
    },

    submitForm() {
      const active = this.metadataList.filter(meta => !meta.deleted)

      if (!active.length) {
        alert('Please add at least one metadata.')
        return
      }

      const formData = new FormData()
      // Laravel's PUT via FormData requires a method spoofing field
      formData.append('_method', 'PUT')

      active.forEach((meta, index) => {
        formData.append(`metadatas[${index}][name]`, meta.name)
        formData.append(`metadatas[${index}][longText]`, meta.longText ? '1' : '0')
        formData.append(`metadatas[${index}][isFile]`, meta.isFile ? '1' : '0')

        if (meta.isFile && meta.file) {
          formData.append(`metadatas[${index}][file]`, meta.file)
        } else {
          formData.append(`metadatas[${index}][value]`, meta.value)
        }
      })

      router.post(`/contents/${this.content.id}`, formData, {})
    },
  },
}
</script>
