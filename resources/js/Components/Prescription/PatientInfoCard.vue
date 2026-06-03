<template>
  <div class="rx-card">
    <div class="rx-card-header">
      <span class="font-semibold text-gray-800">Patient Information</span>
      <span v-if="appointmentId" class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-medium">From Appointment #{{ appointmentId }}</span>
    </div>
    <div class="rx-card-body space-y-4">
      <div class="relative">
        <div class="flex items-center gap-3 mb-3">
          <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 font-semibold text-sm flex-shrink-0">
            {{ initials }}
          </div>
          <div class="flex-1 relative">
            <input
              type="text"
              v-model="searchTerm"
              class="input-field w-full"
              placeholder="Search patient..."
              @input="onSearchInput"
              @blur="hideSearch"
            />
            <div
              v-if="showResults && searchResults.length > 0"
              class="absolute left-0 right-0 top-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-10 max-h-48 overflow-y-auto"
            >
              <div
                v-for="patient in searchResults"
                :key="patient.id"
                class="px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-b-0"
                @mousedown.prevent="selectPatient(patient)"
              >{{ patient.name }} <span class="text-gray-400 text-xs">({{ patient.age }}y, {{ patient.gender }})</span></div>
            </div>
          </div>
        </div>
        <div v-if="showResults && searchTerm && searchResults.length === 0" class="absolute left-14 right-0 top-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-10 p-3 text-sm text-gray-400">
          No patients found. Type manually below.
        </div>
      </div>
      <div>
        <label class="label-field">Patient Name</label>
        <input type="text" :value="patientName" class="input-field" placeholder="Enter patient name" @input="$emit('update:patientName', $event.target.value)" />
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="label-field">Age</label>
          <input type="number" :value="age" class="input-field" placeholder="Age" min="0" max="150" @input="$emit('update:age', Number($event.target.value))" />
        </div>
        <div>
          <label class="label-field">Gender</label>
          <select :value="gender" class="select-field" @change="$emit('update:gender', $event.target.value)">
            <option value="" disabled>Select</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
      </div>
      <div>
        <label class="label-field">Mobile</label>
        <input type="text" :value="mobile" class="input-field" placeholder="Enter mobile number" @input="$emit('update:mobile', $event.target.value)" />
      </div>
      <div>
        <label class="label-field">Address</label>
        <textarea :value="address" class="textarea-field" rows="2" placeholder="Enter address" @input="$emit('update:address', $event.target.value)"></textarea>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import axios from 'axios'

const props = defineProps({
  patientName: { type: String, default: '' },
  age: { type: Number, default: null },
  gender: { type: String, default: '' },
  mobile: { type: String, default: '' },
  address: { type: String, default: '' },
  appointmentId: { type: Number, default: null },
})

const emit = defineEmits(['update:patientName', 'update:age', 'update:gender', 'update:mobile', 'update:address', 'patient-selected'])

const searchTerm = ref('')
const searchResults = ref([])
const showResults = ref(false)
let searchTimeout = null

const initials = computed(() => {
  const name = props.patientName || searchTerm.value || '?'
  const parts = name.trim().split(/\s+/)
  if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase()
  return (name[0] || '?').toUpperCase()
})

function onSearchInput() {
  clearTimeout(searchTimeout)
  if (!searchTerm.value.trim()) {
    searchResults.value = []
    showResults.value = false
    return
  }
  searchTimeout = setTimeout(() => {
    axios.get(`/api/search-patients?q=${encodeURIComponent(searchTerm.value)}`)
      .then(({ data }) => {
        searchResults.value = Array.isArray(data) ? data : (data.data || [])
        showResults.value = true
      })
      .catch(() => {
        searchResults.value = []
        showResults.value = false
      })
  }, 300)
}

function selectPatient(patient) {
  searchTerm.value = patient.name
  showResults.value = false
  emit('update:patientName', patient.name)
  emit('update:age', patient.age)
  emit('update:gender', patient.gender || '')
  emit('update:mobile', patient.mobile || '')
  emit('update:address', patient.address || '')
  emit('patient-selected', patient)
}

function hideSearch() {
  setTimeout(() => { showResults.value = false }, 200)
}
</script>
