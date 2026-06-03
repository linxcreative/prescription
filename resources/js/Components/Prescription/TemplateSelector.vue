<template>
  <div class="rx-card">
    <div class="rx-card-header">
      <span class="font-semibold text-gray-800">Load Template</span>
    </div>
    <div class="rx-card-body space-y-3">
      <input
        type="text"
        v-model="searchQuery"
        class="input-field"
        placeholder="Search templates..."
      />
      <div class="flex flex-wrap gap-1.5">
        <button
          type="button"
          class="px-2.5 py-1 text-xs rounded-full border transition-colors"
          :class="selectedCategory === null ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50'"
          @click="selectedCategory = null"
        >All</button>
        <button
          v-for="cat in categories"
          :key="cat"
          type="button"
          class="px-2.5 py-1 text-xs rounded-full border transition-colors"
          :class="selectedCategory === cat ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50'"
          @click="selectedCategory = cat"
        >{{ cat }}</button>
      </div>
      <div class="max-h-64 overflow-y-auto space-y-2">
        <div v-if="loading" class="text-center text-sm text-gray-400 py-4">
          <svg class="animate-spin h-5 w-5 mx-auto text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          Loading templates...
        </div>
        <template v-else>
          <div
            v-for="tpl in filteredTemplates"
            :key="tpl.id"
            class="p-3 border border-gray-200 rounded-lg cursor-pointer hover:border-blue-300 hover:bg-blue-50 transition-colors"
            @click="$emit('template-selected', tpl.id)"
          >
            <div class="flex items-center justify-between">
              <span class="text-sm font-medium text-gray-800">{{ tpl.name || tpl.template_name }}</span>
              <span v-if="tpl.is_global" class="text-xs bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full font-medium">Global</span>
              <span v-else class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">Mine</span>
            </div>
            <p class="text-xs text-gray-500 mt-0.5">{{ tpl.category || tpl.template_category }}</p>
          </div>
          <div v-if="!loading && filteredTemplates.length === 0" class="text-center text-sm text-gray-400 py-4">
            No templates found
          </div>
        </template>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

defineEmits(['template-selected'])

const templates = ref([])
const searchQuery = ref('')
const selectedCategory = ref(null)
const loading = ref(true)

const categories = computed(() => {
  const cats = [...new Set(templates.value.map(t => t.category || t.template_category).filter(Boolean))]
  return cats.sort()
})

const filteredTemplates = computed(() => {
  let list = templates.value
  if (selectedCategory.value) {
    list = list.filter(t => (t.category || t.template_category) === selectedCategory.value)
  }
  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase()
    list = list.filter(t => {
      const name = (t.name || t.template_name || '').toLowerCase()
      const cat = (t.category || t.template_category || '').toLowerCase()
      return name.includes(q) || cat.includes(q)
    })
  }
  return list
})

onMounted(() => {
  loading.value = true
  axios.get('/api/prescription/templates')
    .then(({ data }) => {
      templates.value = Array.isArray(data) ? data : (data.data || [])
    })
    .catch(() => {
      templates.value = []
    })
    .finally(() => {
      loading.value = false
    })
})
</script>
