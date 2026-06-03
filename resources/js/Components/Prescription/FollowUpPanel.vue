<template>
  <div class="rx-card">
    <div class="rx-card-header">
      <span class="font-semibold text-gray-800">Follow Up & Notes</span>
    </div>
    <div class="rx-card-body space-y-3">
      <div>
        <label class="label-field">Follow-up Date</label>
        <input type="date" :value="followupDate" class="input-field" @input="$emit('update:followupDate', ($event.target).value)" />
      </div>
      <div class="flex flex-wrap gap-1.5">
        <button
          v-for="quick in quickOptions"
          :key="quick.label"
          type="button"
          class="px-2.5 py-1 text-xs rounded-full border border-gray-300 bg-white text-gray-600 hover:bg-gray-50 transition-colors"
          @click="setQuickDate(quick.days)"
        >{{ quick.label }}</button>
      </div>
      <div>
        <label class="label-field">Clinical Note</label>
        <textarea :value="clinicalNote" class="textarea-field" rows="3" placeholder="e.g. Review in 1 week, continue current medications" @input="$emit('update:clinicalNote', ($event.target).value)"></textarea>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  followupDate: { type: String, default: '' },
  clinicalNote: { type: String, default: '' },
})

const emit = defineEmits(['update:followupDate', 'update:clinicalNote'])

const quickOptions = [
  { label: '3 Days', days: 3 },
  { label: '7 Days', days: 7 },
  { label: '15 Days', days: 15 },
  { label: '1 Month', days: 30 },
  { label: '3 Months', days: 90 },
]

function setQuickDate(days) {
  const d = new Date()
  d.setDate(d.getDate() + days)
  emit('update:followupDate', d.toISOString().split('T')[0])
}
</script>
