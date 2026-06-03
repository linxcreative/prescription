<template>
  <div class="rx-card">
    <div class="rx-card-header">
      <span class="font-semibold text-gray-800">Clinical Notes</span>
      <button type="button" class="p-1.5 text-yellow-500 hover:text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors" title="AI Suggest" @click="$emit('ai-suggest')">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
          <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
        </svg>
      </button>
    </div>
    <div class="rx-card-body space-y-3">
      <div>
        <label class="label-field">Complaints</label>
        <div class="flex items-start gap-1">
          <textarea :value="complaints" class="textarea-field flex-1" rows="3" placeholder="e.g. Blurred vision left eye since 2 weeks" @input="$emit('update:complaints', $event.target.value)"></textarea>
          <button type="button" class="p-1 text-gray-400 hover:text-blue-600 mt-1 flex-shrink-0" title="Save in Template" @click="$emit('save-to-template', 'complaints', complaints)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
            </svg>
          </button>
        </div>
      </div>
      <div>
        <label class="label-field">On Examination</label>
        <div class="flex items-start gap-1">
          <textarea :value="onExamination" class="textarea-field flex-1" rows="4" placeholder="e.g. VA OD 6/12, VA OS 6/9, IOP Normal" @input="$emit('update:onExamination', $event.target.value)"></textarea>
          <button type="button" class="p-1 text-gray-400 hover:text-blue-600 mt-1 flex-shrink-0" title="Save in Template" @click="$emit('save-to-template', 'on_examination', onExamination)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
            </svg>
          </button>
        </div>
      </div>
      <div>
        <label class="label-field">Provisional Diagnosis</label>
        <div class="flex items-start gap-1">
          <textarea :value="provisionalDiagnosis" class="textarea-field flex-1" rows="3" placeholder="e.g. Immature Cataract Left Eye" @input="$emit('update:provisionalDiagnosis', $event.target.value)"></textarea>
          <button type="button" class="p-1 text-gray-400 hover:text-blue-600 mt-1 flex-shrink-0" title="Save in Template" @click="$emit('save-to-template', 'provisional_diagnosis', provisionalDiagnosis)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
            </svg>
          </button>
        </div>
      </div>
      <div>
        <label class="label-field">Differential Diagnosis</label>
        <div class="flex items-start gap-1">
          <textarea :value="differentialDiagnosis" class="textarea-field flex-1" rows="3" placeholder="e.g. Glaucoma suspect, Diabetic Retinopathy" @input="$emit('update:differentialDiagnosis', $event.target.value)"></textarea>
          <button type="button" class="p-1 text-gray-400 hover:text-blue-600 mt-1 flex-shrink-0" title="Save in Template" @click="$emit('save-to-template', 'differential_diagnosis', differentialDiagnosis)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
            </svg>
          </button>
        </div>
      </div>
      <div>
        <label class="label-field">Investigation Workup</label>
        <div class="flex items-start gap-1">
          <textarea :value="investigationWorkup" class="textarea-field flex-1" rows="3" placeholder="e.g. Fundus photo, OCT Macula, Visual Fields" @input="$emit('update:investigationWorkup', $event.target.value)"></textarea>
          <button type="button" class="p-1 text-gray-400 hover:text-blue-600 mt-1 flex-shrink-0" title="Save in Template" @click="$emit('save-to-template', 'investigation_workup', investigationWorkup)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  complaints: { type: String, default: '' },
  onExamination: { type: String, default: '' },
  provisionalDiagnosis: { type: String, default: '' },
  differentialDiagnosis: { type: String, default: '' },
  investigationWorkup: { type: String, default: '' },
})

defineEmits(['update:complaints', 'update:onExamination', 'update:provisionalDiagnosis', 'update:differentialDiagnosis', 'update:investigationWorkup', 'save-to-template', 'ai-suggest'])
</script>
