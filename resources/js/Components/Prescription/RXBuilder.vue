<template>
  <div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200">
      <div class="flex items-center gap-2">
        <h3 class="text-sm font-semibold text-gray-800">RX - Medicines</h3>
        <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
          {{ rows.length }}
        </span>
      </div>
      <button
        type="button"
        class="text-xs text-blue-600 hover:text-blue-800 font-medium"
        @click="saveAsTemplate"
      >
        Save as Template
      </button>
    </div>

    <div class="p-4 space-y-3">
      <div
        v-for="(row, index) in rows"
        :key="row._uid"
        class="flex items-start gap-2 p-3 bg-gray-50 rounded-lg border border-gray-200"
      >
        <div class="mt-2 cursor-grab text-gray-400 hover:text-gray-600">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
            <path d="M7 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM7 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM7 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4z" />
          </svg>
        </div>

        <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-2">
          <select
            v-model="row.drug_type"
            class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
          >
            <option value="">Drug Type</option>
            <option>Tablet</option>
            <option>Capsule</option>
            <option>Syrup</option>
            <option>Eye Drop</option>
            <option>Eye Ointment</option>
            <option>Injection</option>
          </select>

          <div class="relative">
            <input
              type="text"
              v-model="row.searchQuery"
              @input="onSearchInput(index)"
              placeholder="Medicine Name"
              class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
            <ul
              v-if="searchResults[index]?.length"
              class="absolute z-10 mt-1 w-full bg-white border border-gray-200 rounded-md shadow-lg max-h-40 overflow-y-auto"
            >
              <li
                v-for="item in searchResults[index]"
                :key="item.id"
                @click="selectMedicine(index, item)"
                class="px-3 py-1.5 text-xs cursor-pointer hover:bg-blue-50"
              >
                {{ item.brand_name || item.name }}
              </li>
            </ul>
          </div>

          <input
            type="text"
            v-model="row.strength"
            placeholder="Strength"
            class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />

          <select
            v-model="row.dose_pattern"
            class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
          >
            <option value="">Dose Pattern</option>
            <option>QID</option>
            <option>TID</option>
            <option>BID</option>
            <option>OD</option>
            <option>PRN</option>
            <option>STAT</option>
            <option>HS</option>
          </select>

          <input
            type="text"
            v-model="row.frequency"
            placeholder="Frequency"
            class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />

          <input
            type="text"
            v-model="row.duration"
            placeholder="Duration"
            class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />

          <select
            v-model="row.eye"
            class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
          >
            <option value="">Eye Side</option>
            <option>OD</option>
            <option>OS</option>
            <option>OU</option>
            <option>Both</option>
          </select>

          <input
            type="text"
            v-model="row.advice"
            placeholder="Advice"
            class="w-full text-xs border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
          />
        </div>

        <button
          type="button"
          @click="removeRow(index)"
          class="mt-2 text-red-400 hover:text-red-600 flex-shrink-0"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
        </button>
      </div>
    </div>

    <div class="px-4 pb-4">
      <button
        type="button"
        @click="addRow"
        class="w-full py-2 text-sm font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg border border-dashed border-blue-300 transition-colors"
      >
        + Add Medicine
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import axios from 'axios'

const props = defineProps({
  medicines: {
    type: Array,
    default: () => [],
  },
})

let uidCounter = 0
function nextUid() {
  return ++uidCounter
}

const rows = ref([])
const searchResults = reactive({})
const debounceTimers = reactive({})

function makeRow(data = {}) {
  return {
    _uid: nextUid(),
    drug_type: data.drug_type || '',
    medicine_id: data.medicine_id || '',
    medicine_name: data.medicine_name || '',
    strength: data.strength || '',
    dose_pattern: data.dose_pattern || '',
    frequency: data.frequency || '',
    duration: data.duration || '',
    eye: data.eye || '',
    advice: data.advice || '',
    searchQuery: data.medicine_name || data.searchQuery || '',
  }
}

onMounted(() => {
  rows.value = props.medicines.map(m => makeRow(m))
})

function setMedicines(data) {
  rows.value = data.map(m => makeRow(m))
}

function getMedicines() {
  return rows.value.map(({ _uid, searchQuery, ...rest }) => ({ ...rest }))
}

defineExpose({ setMedicines, getMedicines })

function addRow() {
  rows.value.push(makeRow())
}

function removeRow(index) {
  rows.value.splice(index, 1)
}

function onSearchInput(index) {
  if (debounceTimers[index]) clearTimeout(debounceTimers[index])
  debounceTimers[index] = setTimeout(async () => {
    const q = rows.value[index]?.searchQuery
    if (!q || q.length < 2) {
      searchResults[index] = []
      return
    }
    try {
      const { data } = await axios.get('/api/prescription/medicines/search', {
        params: { q },
      })
      searchResults[index] = data.data ?? data
    } catch {
      searchResults[index] = []
    }
  }, 300)
}

function selectMedicine(index, item) {
  const row = rows.value[index]
  row.medicine_id = item.id
  row.medicine_name = item.brand_name || item.name
  row.searchQuery = item.brand_name || item.name
  if (item.strength) {
    row.strength = item.strength
  }
  searchResults[index] = []
}
</script>