<template>
  <div class="bg-gray-50">
    <div class="sticky top-0 z-30 bg-white border-b border-gray-200 shadow-sm">
      <div class="flex items-center justify-between px-6 py-3">
        <div class="flex items-center gap-3">
          <Link href="/admin/prescription/prescriptions" class="btn-ghost p-1.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
          </Link>
          <h1 class="text-lg font-semibold text-gray-800">New Prescription</h1>
          <span v-if="form.prescription_date" class="text-sm text-gray-400">— {{ form.prescription_date }}</span>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" class="btn-ghost" @click="openAIPanel = !openAIPanel">
            <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
            </svg>
            AI Suggest
          </button>
          <button type="button" class="btn-ghost" @click="showSaveTemplateModal = true">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
            </svg>
            Save as Template
          </button>

          <button type="button" class="btn-secondary" @click="saveAndNew">
            Save & New
          </button>
          <button type="button" class="btn-primary" @click="saveAndComplete">
            Save & Complete
          </button>
        </div>
      </div>
    </div>

    <div class="flex gap-5 p-6">
      <div class="w-80 flex-shrink-0 space-y-5">
        <ClinicalNotesPanel
          v-model:complaints="form.complaints"
          v-model:on-examination="form.on_examination"
          v-model:provisional-diagnosis="form.provisional_diagnosis"
          v-model:differential-diagnosis="form.differential_diagnosis"
          v-model:investigation-workup="form.investigation_workup"
        />
      </div>

      <div class="flex-1 min-w-0 space-y-5">
        <TemplateSelector @template-selected="loadTemplate" />
        <RXBuilder ref="rxBuilderRef" :medicines="form.medicines" />
        <InvestigationsPanel v-model:investigations="form.investigations" />
        <ProceduresPanel v-model:procedures="form.procedures" />
        <AdvicePanel v-model:advices="form.advices" />
        <FollowUpPanel v-model:followup-date="form.followup_date" v-model:clinical-note="form.clinical_note" />
      </div>

      <div class="w-72 flex-shrink-0 space-y-5">
        <PatientInfoCard
          v-model:patient_name="form.patient_name"
          v-model:age="form.age"
          v-model:gender="form.gender"
          v-model:mobile="form.mobile"
          v-model:address="form.address"
        />
      </div>
    </div>

    <Teleport to="body">
      <div v-if="showSaveTemplateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40" @click.self="showSaveTemplateModal = false">
        <div class="bg-white rounded-xl shadow-xl border border-gray-200 w-full max-w-md mx-4">
          <div class="px-5 py-3 border-b border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700">Save as Template</h3>
          </div>
          <div class="p-5 space-y-4">
            <div>
              <label class="label-field">Template Name</label>
              <input type="text" v-model="templateForm.name" class="input-field" placeholder="e.g. Cataract Post-Op Protocol" />
            </div>
            <div>
              <label class="label-field">Category</label>
              <input type="text" v-model="templateForm.category" class="input-field" placeholder="e.g. Cataract, Glaucoma" />
            </div>
            <div>
              <label class="label-field">Description</label>
              <textarea v-model="templateForm.description" class="textarea-field" rows="3" placeholder="Brief description..."></textarea>
            </div>
          </div>
          <div class="px-5 py-3 border-t border-gray-100 flex justify-end gap-2">
            <button type="button" class="btn-secondary" @click="showSaveTemplateModal = false">Cancel</button>
            <button type="button" class="btn-primary" @click="saveCurrentAsTemplate">Save Template</button>
          </div>
        </div>
      </div>

      <div v-if="openAIPanel" class="fixed inset-0 z-50 flex justify-end bg-black/20" @click.self="openAIPanel = false">
        <div class="w-96 bg-white shadow-xl border-l border-gray-200 h-full overflow-y-auto">
          <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-700">AI Suggestions</h3>
            <button type="button" class="btn-ghost p-1" @click="openAIPanel = false">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div class="p-5 space-y-4">
            <button type="button" class="btn-primary w-full" @click="suggestMedicines">
              Suggest Medicines & Investigations
            </button>
            <button type="button" class="btn-secondary w-full" @click="suggestDiagnosis">
              Suggest Diagnosis
            </button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, watch } from 'vue'
import { Link, useForm, router, usePage } from '@inertiajs/vue3'
import axios from 'axios'

import ClinicalNotesPanel from '../../Components/Prescription/ClinicalNotesPanel.vue'
import RXBuilder from '../../Components/Prescription/RXBuilder.vue'
import InvestigationsPanel from '../../Components/Prescription/InvestigationsPanel.vue'
import ProceduresPanel from '../../Components/Prescription/ProceduresPanel.vue'
import AdvicePanel from '../../Components/Prescription/AdvicePanel.vue'
import FollowUpPanel from '../../Components/Prescription/FollowUpPanel.vue'
import PatientInfoCard from '../../Components/Prescription/PatientInfoCard.vue'
import TemplateSelector from '../../Components/Prescription/TemplateSelector.vue'

const page = usePage()
const rxBuilderRef = ref(null)

const form = reactive({
  prescription_date: new Date().toISOString().split('T')[0],
  doctor_id: page.props.defaultDoctorId || null,
  patient_name: page.props.appointment?.patient?.name || '',
  age: page.props.appointment?.patient?.age || null,
  gender: page.props.appointment?.patient?.gender || '',
  mobile: page.props.appointment?.patient?.mobile || '',
  address: page.props.appointment?.patient?.address || '',
  complaints: '',
  on_examination: '',
  provisional_diagnosis: '',
  differential_diagnosis: '',
  investigation_workup: '',
  clinical_note: '',
  followup_date: '',
  medicines: [],
  investigations: [],
  procedures: [],
  advices: [],
  diagnosis_ids: [],
  template_id: null,
  appointment_id: page.props.appointment?.id || null,
})

const showSaveTemplateModal = ref(false)
const openAIPanel = ref(false)

const templateForm = reactive({
  name: '',
  category: '',
  description: '',
})

const inertiaForm = useForm({
  patient_name: '',
  age: null,
  gender: '',
  mobile: '',
  address: '',
  clinical_note: '',
  followup_date: '',
  doctor_id: null,
  prescription_date: '',
  appointment_id: null,
  complaints: '',
  on_examination: '',
  provisional_diagnosis: '',
  differential_diagnosis: '',
  investigation_workup: '',
  diagnoses: [],
  investigations: [],
  procedures: [],
  advices: [],
  medicines: [],
})

function syncFormToInertia() {
  inertiaForm.patient_name = form.patient_name
  inertiaForm.age = form.age
  inertiaForm.gender = form.gender
  inertiaForm.mobile = form.mobile
  inertiaForm.address = form.address
  inertiaForm.clinical_note = form.clinical_note
  inertiaForm.followup_date = form.followup_date
  inertiaForm.doctor_id = form.doctor_id
  inertiaForm.prescription_date = form.prescription_date
  inertiaForm.appointment_id = form.appointment_id
  inertiaForm.complaints = form.complaints
  inertiaForm.on_examination = form.on_examination
  inertiaForm.provisional_diagnosis = form.provisional_diagnosis
  inertiaForm.differential_diagnosis = form.differential_diagnosis
  inertiaForm.investigation_workup = form.investigation_workup
  inertiaForm.diagnoses = form.diagnosis_ids
  inertiaForm.investigations = form.investigations
  inertiaForm.procedures = form.procedures
  inertiaForm.advices = form.advices
  const currentMedicines = rxBuilderRef.value?.getMedicines() || form.medicines
  inertiaForm.medicines = currentMedicines.map(m => ({
    medicine_id: m.medicine_id,
    eye: m.eye || null,
    dosage: m.dose_pattern || null,
    frequency: m.frequency || null,
    duration: m.duration || null,
    instruction: m.advice || null,
  }))
}

watch(form, syncFormToInertia, { deep: true })

function loadTemplate(templateId) {
  axios.get(`/api/prescription/templates/${templateId}`)
    .then(({ data }) => {
      const tpl = data.data
      form.template_id = tpl.id
      form.complaints = tpl.complaints || ''
      form.on_examination = tpl.on_examination || ''
      form.provisional_diagnosis = tpl.provisional_diagnosis || ''
      form.differential_diagnosis = tpl.differential_diagnosis || ''
      form.investigation_workup = tpl.investigation_workup || ''
      form.clinical_note = tpl.clinical_note || ''
      form.followup_date = tpl.followup_date || ''

      if (tpl.diagnoses) {
        form.diagnosis_ids = tpl.diagnoses.map(d => d.id)
      }

      if (tpl.medicines && rxBuilderRef.value) {
        rxBuilderRef.value.setMedicines(tpl.medicines.map(m => ({
          medicine_id: m.medicine_id,
          medicine_name: m.medicine?.brand_name || '',
          drug_type: m.drug_type || '',
          strength: m.strength || '',
          dose_pattern: m.dosage || '',
          frequency: m.frequency || '',
          duration: m.duration || '',
          eye: m.eye || 'OU',
          advice: m.instruction || '',
        })))
      }

      if (tpl.investigations) {
        form.investigations = tpl.investigations.map(i => i.id)
      }

      if (tpl.procedures) {
        form.procedures = tpl.procedures.map(p => p.id)
      }

      if (tpl.advices) {
        form.advices = tpl.advices.map(a => a.id)
      }
    })
    .catch(() => {
      //
    })
}

function saveAndNew() {
  syncFormToInertia()
  inertiaForm.post('/admin/prescription/prescriptions', {
    preserveState: false,
    onSuccess: () => {
      router.get('/admin/prescription/prescriptions/create')
    },
  })
}

function saveAndComplete() {
  syncFormToInertia()
  inertiaForm.post('/admin/prescription/prescriptions', {
    preserveState: false,
    onSuccess: ({ props }) => {
      const id = props?.prescription?.id
      if (id) {
        router.get(`/admin/prescription/prescriptions/${id}`)
      }
    },
  })
}

function handleAISuggestion(data) {
  if (data.medicines) {
    form.medicines = data.medicines
  }
  if (data.investigations) {
    form.investigations = data.investigations
  }
  if (data.procedures) {
    form.procedures = data.procedures
  }
  if (data.advices) {
    form.advices = data.advices
  }
  if (data.advice) {
    form.clinical_note = data.advice
  }
  if (data.follow_up) {
    form.followup_date = data.follow_up
  }
}

function handleAIDiagnosis(data) {
  if (data.suggestions && data.suggestions.length > 0) {
    form.provisional_diagnosis = data.suggestions
      .filter(s => s.confidence === 'High' || s.confidence === 'Medium')
      .map(s => s.diagnosis_name)
      .join(', ')
  }
}

function saveCurrentAsTemplate() {
  axios.post('/api/prescription/ai/create-template', {
    prescription_data: {
      complaints: form.complaints,
      on_examination: form.on_examination,
      provisional_diagnosis: form.provisional_diagnosis,
      differential_diagnosis: form.differential_diagnosis,
      investigation_workup: form.investigation_workup,
      medicines: form.medicines,
      investigations: form.investigations,
      procedures: form.procedures,
      advices: form.advices,
      clinical_note: form.clinical_note,
      followup_date: form.followup_date,
    },
  })
    .then(() => {
      showSaveTemplateModal.value = false
      templateForm.name = ''
      templateForm.category = ''
      templateForm.description = ''
    })
    .catch(() => {
      //
    })
}

function suggestMedicines() {
  axios.post('/api/prescription/ai/suggest-medicines', {
    symptoms: form.complaints,
    findings: form.on_examination,
    diagnosis: form.provisional_diagnosis,
  })
    .then(({ data }) => {
      handleAISuggestion(data.data)
      openAIPanel.value = false
    })
    .catch(() => {
      //
    })
}

function suggestDiagnosis() {
  axios.post('/api/prescription/ai/suggest-diagnosis', {
    symptoms: form.complaints,
    complaints: form.complaints,
    findings: form.on_examination,
  })
    .then(({ data }) => {
      handleAIDiagnosis(data.data)
      openAIPanel.value = false
    })
    .catch(() => {
      //
    })
}
</script>
