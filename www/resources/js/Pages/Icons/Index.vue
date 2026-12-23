<template>
  <AppLayout>
    <div class="max-w-3xl lg:max-w-5xl xl:max-w-7xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden p-8">
      <h1 class="text-2xl font-bold mb-6">Icons</h1>

      <div class="mb-8">
        <h2 class="text-lg font-semibold mb-3 text-gray-700 dark:text-gray-200">Upload New Icon</h2>
        <UploadIcon />
      </div>

      <div>
        <h2 class="text-lg font-semibold mb-3 text-gray-700 dark:text-gray-200">Saved Icons</h2>
        <IconsList :icons="icons" />
      </div>
    </div>
  </AppLayout>
</template>

<script lang="ts">
import { defineComponent, type PropType } from 'vue'
import AppLayout from '../../Layouts/AppLayout.vue'
import UploadIcon from '../../components/UploadIcon.vue'
import IconsList from '../../components/IconsList.vue'

interface Icon {
  id: number
  name: string
  filename: string
  url: string
}

export default defineComponent({
  name: 'IconsIndex',
  components: { AppLayout, UploadIcon, IconsList },
  props: {
    icons: {
      type: Array as PropType<Icon[]>,
      required: true
    }
  }
})
</script>
