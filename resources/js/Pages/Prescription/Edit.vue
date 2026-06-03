<template>
  <div class="bg-gray-50">
    <div class="sticky top-0 z-30 bg-white border-b border-gray-200 shadow-sm">
      <div class="flex items-center justify-between px-6 py-3">
        <div class="flex items-center gap-3">
          <Link :href="`/admin/prescription/prescriptions/${prescription.id}`" class="btn-ghost p-1.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
          </Link>
          <h1 class="text-lg font-semibold text-gray-800">Edit Prescription #{{ prescription.prescription_no || prescription.id }}</h1>
          <span class="text-sm text-gray-400">— {{ form.prescription_date }}</span>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" class="btn-secondary" @click="saveDraft">
            Update Draft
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
          :diagnoses="diagnoses"
          v-model:diagnosis-ids="form.diagnosis_ids"
          @ai-diagnosis="handleAIDiagnosis"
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
          v-model:patient-name="form.patient_name"
          v-model:age="form.age"
          v-model:gender="form.gender"
          v-model:mobile="form.mobile"
          v-model:address="form.address"
        />
        </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import { Link, useForm, router } from '@inertiajs/vue3'
import axios from 'axios'

import ClinicalNotesPanel from '../../Components/Prescription/ClinicalNotesPanel.vue'
import RXBuilder from '../../Components/Prescription/RXBuilder.vue'
import InvestigationsPanel from '../../Components/Prescription/InvestigationsPanel.vue'
import ProceduresPanel from '../../Components/Prescription/ProceduresPanel.vue'
import AdvicePanel from '../../Components/Prescription/AdvicePanel.vue'
import FollowUpPanel from '../../Components/Prescription/FollowUpPanel.vue'
import PatientInfoCard from '../../Components/Prescription/PatientInfoCard.vue'
import TemplateSelector from '../../Components/Prescription/TemplateSelector.vue'

const props = defineProps({
  prescription: { type: Object, required: true },
  diagnoses: { type: Array, default: () => [] },
  investigations: { type: Array, default: () => [] },
  procedures: { type: Array, default: () => [] },
  medicines: { type: Array, default: () => [] },
  advices: { type: Array, default: () => [] },
  followUps: { type: Array, default: () => [] },
  doctors: { type: Array, default: () => [] },
})

const rxBuilderRef = ref(null)
const p = props.prescription

const form = reactive({
  prescription_date: p.prescription_date || new Date().toISOString().split('T')[0],
  doctor_id: p.doctor_id || null,
  patient_name: p.patient_name || '',
  age: p.age || null,
  gender: p.gender || '',
  mobile: p.mobile || '',
  address: p.address || '',
  complaints: p.complaints || '',
  on_examination: p.on_examination || '',
  provisional_diagnosis: p.provisional_diagnosis || '',
  differential_diagnosis: p.differential_diagnosis || '',
  investigation_workup: p.investigation_workup || '',
  clinical_note: p.clinical_note || '',
  followup_date: p.followup_date || '',
  medicines: p.medicines?.map(m => ({
    id: m.id,
    drug_type: m.drug_type || '',
    medicine_id: m.medicine_id || '',
    medicine_name: m.medicine_name || m.medicine?.brand_name || '',
    strength: m.strength || '',
    dose_pattern: m.dose_pattern || m.dosage || '',
    frequency: m.frequency || '',
    duration: m.duration || '',
    eye: m.eye || '',
    advice: m.instruction || m.advice || '',
    searchQuery: m.medicine_name || m.medicine?.brand_name || '',
  })) || [],
  investigations: p.investigations?.map(i => i.id || i) || [],
  procedures: p.procedures?.map(i => i.id || i) || [],
  advices: p.advices?.map(i => i.id || i) || [],
  diagnosis_ids: p.diagnoses?.map(d => d.id || d) || [],
  template_id: p.template_id || null,
  appointment_id: p.appointment_id || null,
})

const inertiaForm = useForm({
  _method: 'PUT',
  patient_name: form.patient_name,
  age: form.age,
  gender: form.gender,
  mobile: form.mobile,
  address: form.address,
  clinical_note: form.clinical_note,
  followup_date: form.followup_date,
  doctor_id: form.doctor_id,
  prescription_date: form.prescription_date,
  appointment_id: form.appointment_id,
  complaints: form.complaints,
  on_examination: form.on_examination,
  provisional_diagnosis: form.provisional_diagnosis,
  differential_diagnosis: form.differential_diagnosis,
  investigation_workup: form.investigation_workup,
  diagnoses: form.diagnosis_ids,
  investigations: form.investigations,
  procedures: form.procedures,
  advices: form.advices,
  medicines: form.medicines,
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

function saveDraft() {
  syncFormToInertia()
  inertiaForm.post(`/admin/prescription/prescriptions/${props.prescription.id}`, {
    preserveState: true,
  })
}

function saveAndComplete() {
  syncFormToInertia()
  inertiaForm.post(`/admin/prescription/prescriptions/${props.prescription.id}`, {
    preserveState: false,
    onSuccess: () => {
      router.get(`/admin/prescription/prescriptions/${props.prescription.id}`)
    },
  })
}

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

function handleAIDiagnosis(data) {
  if (data.suggestions && data.suggestions.length > 0) {
    form.provisional_diagnosis = data.suggestions
      .filter(s => s.confidence === 'High' || s.confidence === 'Medium')
      .map(s => s.diagnosis_name)
      .join(', ')
  }
}
</script>
