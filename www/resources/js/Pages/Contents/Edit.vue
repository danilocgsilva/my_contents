<template>
  <AppLayout>
    <div
      class="max-w-3xl lg:max-w-5xl xl:max-w-7xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden p-8">

      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">
        Add Meta Contents
      </h1>

      <div class="mb-4">
        <a :href="route('contents.index', { page: indexPage }) + '#content-' + content.id" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
          ← Back to listing
        </a>
      </div>

      <form class="space-y-6">
        <AddingMetaDataInput v-model:metaName="localMetaName" v-model:metaValue="localMetaValue"
          v-model:longText="localLongText" :relationMetaNames="relationMetaNames" />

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

          <!-- Table implementation -->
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
                    <div class="max-h-24 overflow-y-auto break-words">{{ metadata.value }}</div>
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
import AddingMetaDataInput from '../../components/AddingMetaDataInput.vue';
import { router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { computed } from 'vue';

export default {
  name: 'ContentsCreate',
  components: {
    AppLayout,
    AddingMetaDataInput
  },
  props: {
    content: Object,
    csrfToken: String,
    relationMetaNames: {
      type: Array as () => string[],
      default: () => []
    },
    indexPage: {
      type: Number,
      default: 1
    }
  },
  setup() {
    const page = usePage();
    const errors = computed(() => page.props.errors as Record<string, string>);
    const rowErrors = computed(() => {
      const map: Record<number, string> = {};
      for (const key in errors.value) {
        const match = key.match(/^metadatas\.(\d+)\.value$/);
        if (match) map[Number(match[1])] = errors.value[key];
      }
      return map;
    });
    return { errors, rowErrors };
  },
  data() {
    return {
      localMetaName: '',
      localMetaValue: '',
      localLongText: '',
      nextId: 1,
      metadataList: []
    }
  },
  mounted() {
    if (this.content && this.content.metaDatas) {
      this.metadataList = this.content.metaDatas.map((meta, index) => ({
        id: index + 1, // or use a unique ID if available
        name: meta.metaName,
        value: meta.metaValue,
        longText: !!meta.isLongText,
        deleted: false
      }));
      this.nextId = this.metadataList.length > 0 ? Math.max(...this.metadataList.map(m => m.id)) + 1 : 1;
    }
  },
  methods: {
    route,
    addMetadata() {
      if (!this.localMetaName.trim() || (!this.localMetaValue.trim() && !this.localLongText.trim())) {
        alert('Please fill in both the metadata name and value.');
        return;
      }

      this.metadataList.push({
        id: this.nextId++,
        name: this.localMetaName.trim(),
        value: this.localMetaValue.trim() || this.localLongText.trim(),
        longText: !!this.localLongText.trim(),
        deleted: false
      });

      this.localMetaName = '';
      if (this.localMetaValue.trim()) {
        this.localMetaValue = '';
      }
      if (this.localLongText.trim()) {
        this.localLongText = '';
      }
    },
    toggleDelete(id) {
      const metadata = this.metadataList.find(m => m.id === id);
      if (metadata) {
        metadata.deleted = !metadata.deleted;
      }
    },
    submitForm() {
      const metadatas = this.metadataList
        .filter(meta => !meta.deleted)
        .map(meta => ({ name: meta.name, value: meta.value, longText: meta.longText ?? false }));

      if (!metadatas.length) {
        alert('Please add at least one metadata.');
        return;
      }

      router.put(`/contents/${this.content.id}`, { metadatas }, {});
    }
  }
}

</script>
