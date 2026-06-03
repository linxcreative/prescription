<template>
  <div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200">
      <div class="flex items-center gap-2">
        <h3 class="text-sm font-semibold text-gray-800">Advice to Patient</h3>
        <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
          {{ selectedIds.size }}
        </span>
      </div>
    </div>

    <div class="p-4 space-y-3">
      <div class="flex flex-wrap gap-2">
        <button
          v-for="item in allAdvices"
          :key="item.id"
          type="button"
          @click="toggle(item.id)"
          :class="[
            'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border text-xs font-medium transition-colors',
            selectedIds.has(item.id)
              ? 'bg-green-50 border-green-300 text-green-700'
              : 'bg-white border-gray-200 text-gray-600 hover:border-gray-300',
          ]"
        >
          <svg
            v-if="selectedIds.has(item.id)"
            class="w-3 h-3 text-green-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
          </svg>
          {{ item.name }}
        </button>
      </div>

      <div class="flex gap-2">
        <input
          type="text"
          v-model="customAdvice"
          placeholder="Add custom advice..."
          @keydown.enter="addCustomAdvice"
          class="flex-1 text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
        />
        <button
          type="button"
          @click="addCustomAdvice"
          class="px-3 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition-colors"
        >
          Add
        </button>
      </div>

      <div v-if="customAdvices.length" class="flex flex-wrap gap-2">
        <span
          v-for="(advice, index) in customAdvices"
          :key="advice.id"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-purple-50 border border-purple-200 text-purple-700"
        >
          {{ advice.name }}
          <button
            type="button"
            @click="removeCustomAdvice(index)"
            class="text-purple-400 hover:text-purple-600"
          >
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const props = defineProps({
  advices: {
    type: Array,
    default: () => [],
  },
})

const emit = defineEmits(['update:advices'])

const allAdvices = ref([])
const selectedIds = ref(new Set())
const customAdvices = ref([])
const customAdvice = ref('')

onMounted(async () => {
  try {
    const { data } = await axios.get('/api/prescription/masters/advices')
    allAdvices.value = data.data ?? data
  } catch {
    allAdvices.value = []
  }
  selectedIds.value = new Set(props.advices)
})

function toggle(id) {
  const set = new Set(selectedIds.value)
  if (set.has(id)) {
    set.delete(id)
  } else {
    set.add(id)
  }
  selectedIds.value = set
  emitSelected()
}

function addCustomAdvice() {
  const text = customAdvice.value.trim()
  if (!text) return
  const id = `custom_${Date.now()}`
  customAdvices.value.push({ id, name: text })
  customAdvice.value = ''
  selectedIds.value = new Set([...selectedIds.value, id])
  emitSelected()
}

function removeCustomAdvice(index) {
  const removed = customAdvices.value[index]
  customAdvices.value.splice(index, 1)
  const set = new Set(selectedIds.value)
  set.delete(removed.id)
  selectedIds.value = set
  emitSelected()
}

function emitSelected() {
  const masterIds = allAdvices.value
    .filter((a) => selectedIds.value.has(a.id))
    .map((a) => a.id)
  const customIds = customAdvices.value.map((a) => a.id)
  emit('update:advices', [...masterIds, ...customIds])
}
</script>
