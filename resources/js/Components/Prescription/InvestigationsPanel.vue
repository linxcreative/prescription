<template>
  <div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200">
      <div class="flex items-center gap-2">
        <h3 class="text-sm font-semibold text-gray-800">Investigations</h3>
        <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
          {{ selectedIds.size }}
        </span>
      </div>
    </div>

    <div class="p-4">
      <input
        type="text"
        v-model="searchQuery"
        placeholder="Search investigations..."
        class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 mb-3"
      />

      <div class="grid grid-cols-2 gap-2">
        <button
          v-for="item in filteredInvestigations"
          :key="item.id"
          type="button"
          @click="toggle(item.id)"
          :class="[
            'flex items-center gap-2 px-3 py-2 rounded-lg border text-xs transition-colors text-left',
            selectedIds.has(item.id)
              ? 'bg-blue-50 border-blue-300 text-blue-700'
              : 'bg-white border-gray-200 text-gray-700 hover:border-gray-300',
          ]"
        >
          <span
            :class="[
              'w-3.5 h-3.5 rounded border flex items-center justify-center flex-shrink-0',
              selectedIds.has(item.id)
                ? 'bg-blue-600 border-blue-600'
                : 'border-gray-300',
            ]"
          >
            <svg v-if="selectedIds.has(item.id)" class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
            </svg>
          </span>
          <span class="truncate">{{ item.name }}</span>
        </button>
      </div>

      <p v-if="!filteredInvestigations.length" class="text-xs text-gray-400 text-center py-4">
        No investigations found.
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

const props = defineProps({
  investigations: {
    type: Array,
    default: () => [],
  },
})

const emit = defineEmits(['update:investigations'])

const allInvestigations = ref([])
const searchQuery = ref('')
const selectedIds = ref(new Set())

onMounted(async () => {
  try {
    const { data } = await axios.get('/api/prescription/masters/investigations')
    allInvestigations.value = data.data ?? data
  } catch {
    allInvestigations.value = []
  }
  selectedIds.value = new Set(props.investigations)
})

const filteredInvestigations = computed(() => {
  const q = searchQuery.value.toLowerCase()
  if (!q) return allInvestigations.value
  return allInvestigations.value.filter((item) =>
    item.name.toLowerCase().includes(q),
  )
})

function toggle(id) {
  const set = new Set(selectedIds.value)
  if (set.has(id)) {
    set.delete(id)
  } else {
    set.add(id)
  }
  selectedIds.value = set
  emit('update:investigations', Array.from(set))
}
</script>
