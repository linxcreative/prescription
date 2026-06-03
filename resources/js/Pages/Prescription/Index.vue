<template>
  <div class="space-y-6">
      <!-- Filter Bar -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <form @submit.prevent="submitFilter" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <div>
            <label class="label-field">Doctor</label>
            <select v-model="filterForm.doctor_id" class="select-field">
              <option value="">All Doctors</option>
              <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">{{ doctor.name }}</option>
            </select>
          </div>
          <div>
            <label class="label-field">From Date</label>
            <input type="date" v-model="filterForm.date_from" class="input-field" />
          </div>
          <div>
            <label class="label-field">To Date</label>
            <input type="date" v-model="filterForm.date_to" class="input-field" />
          </div>
          <div>
            <label class="label-field">Search</label>
            <input type="text" v-model="filterForm.search" class="input-field" placeholder="Patient name, Prescription No..." />
          </div>
          <div class="sm:col-span-2 lg:col-span-4 flex items-center gap-2 pt-2">
            <button type="submit" class="btn-primary">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
              </svg>
              Filter
            </button>
            <button type="button" class="btn-secondary" @click="clearFilter">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              Clear
            </button>
            <div class="flex-1 text-right text-sm text-gray-400">
              Total: {{ prescriptions.meta?.total || 0 }}
            </div>
          </div>
        </form>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">SL#</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Prescription No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Patient Name</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Doctor</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Age/Gender</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="(prescription, index) in prescriptions.data" :key="prescription.id" class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 text-sm text-gray-500">{{ prescriptions.meta.from + index }}</td>
                <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">{{ prescription.prescription_date }}</td>
                <td class="px-4 py-3 text-sm font-medium text-gray-800 whitespace-nowrap">{{ prescription.prescription_no }}</td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ prescription.patient_name }}</td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ prescription.doctor?.name || '-' }}</td>
                <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">{{ prescription.age ? prescription.age + 'y' : '-' }} / {{ prescription.gender || '-' }}</td>
                <td class="px-4 py-3">
                  <span
                    :class="[
                      'inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium',
                      statusClass(prescription.status)
                    ]"
                  >{{ prescription.status }}</span>
                </td>
                <td class="px-4 py-3">
                  <div class="flex items-center gap-1.5">
                    <Link :href="`/admin/prescription/prescriptions/${prescription.id}`" class="btn-icon" title="View">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                    </Link>
                    <Link :href="`/admin/prescription/prescriptions/${prescription.id}/edit`" class="btn-icon" title="Edit">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                    </Link>
                    <Link :href="`/admin/prescription/prescriptions/${prescription.id}/print`" class="btn-icon" title="Print" target="_blank">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                      </svg>
                    </Link>
                  </div>
                </td>
              </tr>
              <tr v-if="!prescriptions.data?.length">
                <td colspan="8" class="px-4 py-12 text-center text-sm text-gray-400">No prescriptions found.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="prescriptions.links?.length" class="px-4 py-3 border-t border-gray-200 flex items-center justify-between">
          <div class="text-sm text-gray-500">
            Showing {{ prescriptions.meta.from }} to {{ prescriptions.meta.to }} of {{ prescriptions.meta.total }} entries
          </div>
          <div class="flex items-center gap-1">
            <component
              v-for="(link, i) in prescriptions.links"
              :key="i"
              :is="link.url ? Link : 'span'"
              :href="link.url || '#'"
              :class="[
                'px-3 py-1.5 text-sm rounded-lg transition-colors',
                link.active
                  ? 'bg-blue-600 text-white font-medium'
                  : link.url
                    ? 'text-gray-600 hover:bg-gray-100'
                    : 'text-gray-300 cursor-default',
              ]"
              v-html="link.label"
            />
          </div>
        </div>
      </div>
    </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  prescriptions: { type: Object, required: true },
  filters: { type: Object, default: () => ({}) },
  doctors: { type: Array, default: () => [] },
})

const filterForm = useForm({
  doctor_id: props.filters.doctor_id || '',
  date_from: props.filters.date_from || '',
  date_to: props.filters.date_to || '',
  search: props.filters.search || '',
})

function submitFilter() {
  filterForm.get('/admin/prescription/prescriptions', { preserveState: true })
}

function clearFilter() {
  filterForm.doctor_id = ''
  filterForm.date_from = ''
  filterForm.date_to = ''
  filterForm.search = ''
  filterForm.get('/admin/prescription/prescriptions', { preserveState: true })
}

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
