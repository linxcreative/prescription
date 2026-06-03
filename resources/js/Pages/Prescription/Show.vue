<template>
  <div class="space-y-6">
      <!-- Header -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-4">
          <Link href="/admin/prescription/prescriptions" class="btn-ghost p-1.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
          </Link>
          <div>
            <h1 class="text-lg font-semibold text-gray-800">Prescription #{{ prescription.prescription_no || prescription.id }}</h1>
            <p class="text-sm text-gray-400">{{ prescription.prescription_date }}</p>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <span
            :class="[
              'inline-flex px-3 py-1 rounded-full text-xs font-medium',
              statusClass(prescription.status)
            ]"
          >{{ prescription.status }}</span>
          <Link :href="`/admin/prescription/prescriptions/${prescription.id}/edit`" class="btn-primary text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            Edit
          </Link>
          <Link :href="`/admin/prescription/prescriptions/${prescription.id}/print`" class="btn-secondary text-sm" target="_blank">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Print
          </Link>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Patient Info Card -->
        <div class="lg:col-span-1 space-y-6">
          <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-5 py-3 border-b border-gray-100">
              <h3 class="text-sm font-semibold text-gray-800">Patient Information</h3>
            </div>
            <div class="p-5 space-y-3">
              <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-semibold text-sm">
                  {{ patientInitials }}
                </div>
                <div>
                  <p class="text-sm font-semibold text-gray-800">{{ prescription.patient_name }}</p>
                  <p class="text-xs text-gray-400">ID: {{ prescription.patient_id || '-' }}</p>
                </div>
              </div>
              <div class="flex items-center justify-between py-1.5">
                <span class="text-xs text-gray-400">Age</span>
                <span class="text-sm text-gray-700">{{ prescription.age ? prescription.age + ' years' : '-' }}</span>
              </div>
              <div class="flex items-center justify-between py-1.5">
                <span class="text-xs text-gray-400">Gender</span>
                <span class="text-sm text-gray-700">{{ prescription.gender || '-' }}</span>
              </div>
              <div class="flex items-center justify-between py-1.5">
                <span class="text-xs text-gray-400">Mobile</span>
                <span class="text-sm text-gray-700">{{ prescription.mobile || '-' }}</span>
              </div>
              <div class="flex items-center justify-between py-1.5">
                <span class="text-xs text-gray-400">Address</span>
                <span class="text-sm text-gray-700">{{ prescription.address || '-' }}</span>
              </div>
            </div>
          </div>

          <!-- Doctor Info -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-5 py-3 border-b border-gray-100">
              <h3 class="text-sm font-semibold text-gray-800">Doctor Information</h3>
            </div>
            <div class="p-5 space-y-3">
              <div class="flex items-center justify-between py-1.5">
                <span class="text-xs text-gray-400">Name</span>
                <span class="text-sm text-gray-700">{{ prescription.doctor?.name || '-' }}</span>
              </div>
              <div class="flex items-center justify-between py-1.5">
                <span class="text-xs text-gray-400">Qualification</span>
                <span class="text-sm text-gray-700">{{ prescription.doctor?.qualification || '-' }}</span>
              </div>
              <div class="flex items-center justify-between py-1.5">
                <span class="text-xs text-gray-400">Reg. No</span>
                <span class="text-sm text-gray-700">{{ prescription.doctor?.registration_no || '-' }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Clinical & Medicines -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Clinical Notes -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-5 py-3 border-b border-gray-100">
              <h3 class="text-sm font-semibold text-gray-800">Clinical Notes</h3>
            </div>
            <div class="p-5 space-y-4">
              <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Complaints</p>
                <p class="text-sm text-gray-700">{{ prescription.complaints || '-' }}</p>
              </div>
              <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">On Examination</p>
                <p class="text-sm text-gray-700">{{ prescription.on_examination || '-' }}</p>
              </div>
              <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Provisional Diagnosis</p>
                <p class="text-sm text-gray-700">{{ prescription.provisional_diagnosis || '-' }}</p>
              </div>
              <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Differential Diagnosis</p>
                <p class="text-sm text-gray-700">{{ prescription.differential_diagnosis || '-' }}</p>
              </div>
              <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Investigation Workup</p>
                <p class="text-sm text-gray-700">{{ prescription.investigation_workup || '-' }}</p>
              </div>
            </div>
          </div>

          <!-- Medicines Table -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-5 py-3 border-b border-gray-100">
              <h3 class="text-sm font-semibold text-gray-800">Medicines</h3>
            </div>
            <div class="overflow-x-auto">
              <table v-if="prescription.medicines?.length" class="w-full">
                <thead>
                  <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Medicine</th>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Strength</th>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Dose</th>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Duration</th>
                    <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-500 uppercase">Advice</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-for="(med, i) in prescription.medicines" :key="med.id || i" class="hover:bg-gray-50">
                    <td class="px-4 py-2.5 text-sm text-gray-500">{{ i + 1 }}</td>
                    <td class="px-4 py-2.5 text-sm text-gray-800 font-medium">{{ med.medicine_name || med.medicine?.brand_name || '-' }}</td>
                    <td class="px-4 py-2.5 text-sm text-gray-600">{{ med.strength || '-' }}</td>
                    <td class="px-4 py-2.5 text-sm text-gray-600">{{ med.dose_pattern || med.dosage || '' }}{{ med.dose_pattern && med.frequency ? ' - ' : '' }}{{ med.frequency || '' }}</td>
                    <td class="px-4 py-2.5 text-sm text-gray-600">{{ med.duration || '-' }}</td>
                    <td class="px-4 py-2.5 text-sm text-gray-600">{{ med.instruction || med.advice || '-' }}</td>
                  </tr>
                </tbody>
              </table>
              <p v-else class="p-5 text-sm text-gray-400 text-center">No medicines prescribed.</p>
            </div>
          </div>

          <!-- Investigations -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-5 py-3 border-b border-gray-100">
              <h3 class="text-sm font-semibold text-gray-800">Investigations</h3>
            </div>
            <div class="p-5">
              <div v-if="prescription.investigations?.length" class="flex flex-wrap gap-2">
                <span
                  v-for="inv in prescription.investigations"
                  :key="inv.id"
                  class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700"
                >{{ inv.name || inv }}</span>
              </div>
              <p v-else class="text-sm text-gray-400">No investigations ordered.</p>
            </div>
          </div>

          <!-- Procedures -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-5 py-3 border-b border-gray-100">
              <h3 class="text-sm font-semibold text-gray-800">Procedures</h3>
            </div>
            <div class="p-5">
              <div v-if="prescription.procedures?.length" class="flex flex-wrap gap-2">
                <span
                  v-for="proc in prescription.procedures"
                  :key="proc.id"
                  class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-700"
                >{{ proc.name || proc }}</span>
              </div>
              <p v-else class="text-sm text-gray-400">No procedures planned.</p>
            </div>
          </div>

          <!-- Advice -->
          <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-5 py-3 border-b border-gray-100">
              <h3 class="text-sm font-semibold text-gray-800">Advice to Patient</h3>
            </div>
            <div class="p-5">
              <div v-if="prescription.advices?.length" class="flex flex-wrap gap-2">
                <span
                  v-for="adv in prescription.advices"
                  :key="adv.id"
                  class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700"
                >{{ adv.name || adv }}</span>
              </div>
              <p v-else class="text-sm text-gray-400">No advice given.</p>
            </div>
          </div>

          <!-- Follow Up -->
          <div v-if="prescription.followup_date || prescription.clinical_note" class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-5 py-3 border-b border-gray-100">
              <h3 class="text-sm font-semibold text-gray-800">Follow Up</h3>
            </div>
            <div class="p-5 space-y-3">
              <div v-if="prescription.followup_date">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Follow-up Date</p>
                <p class="text-sm text-gray-700">{{ prescription.followup_date }}</p>
              </div>
              <div v-if="prescription.clinical_note">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Clinical Note</p>
                <p class="text-sm text-gray-700">{{ prescription.clinical_note }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  prescription: { type: Object, required: true },
})

const patientInitials = computed(() => {
  const name = props.prescription.patient_name || ''
  const parts = name.trim().split(/\s+/)
  if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase()
  return (name[0] || '?').toUpperCase()
})

const statusMap = {
  Completed: 'bg-green-100 text-green-700',
  Draft: 'bg-yellow-100 text-yellow-700',
  Cancelled: 'bg-red-100 text-red-700',
  Pending: 'bg-blue-100 text-blue-700',
}

function statusClass(status) {
  return statusMap[status] || 'bg-gray-100 text-gray-700'
}
</script>
