<template>
  <div class="print-wrapper">
    <div class="print-page">
      <!-- Hospital Header -->
      <div class="print-header">
        <div class="flex items-center gap-4">
          <div class="logo-placeholder">
            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
            </svg>
          </div>
          <div>
            <h1 class="hospital-name">Eye Hospital</h1>
            <p class="hospital-address">123 Vision Street, Eye City, 123456</p>
            <p class="hospital-contact">Phone: +91-1234567890 | Email: contact@eyehospital.com</p>
          </div>
        </div>
        <div class="print-title">Prescription</div>
      </div>

      <!-- Doctor & Patient Info -->
      <div class="info-grid">
        <div class="info-section">
          <h3 class="section-title">Doctor</h3>
          <p class="info-line"><span class="info-label">Name:</span> {{ prescription.doctor?.name || 'Dr. N/A' }}</p>
          <p class="info-line"><span class="info-label">Qualification:</span> {{ prescription.doctor?.qualification || '-' }}</p>
          <p class="info-line"><span class="info-label">Reg. No:</span> {{ prescription.doctor?.registration_no || '-' }}</p>
        </div>
        <div class="info-section">
          <h3 class="section-title">Patient</h3>
          <p class="info-line"><span class="info-label">ID:</span> {{ prescription.patient_id || prescription.id }}</p>
          <p class="info-line"><span class="info-label">Name:</span> {{ prescription.patient_name }}</p>
          <p class="info-line"><span class="info-label">Age/Gender:</span> {{ prescription.age ? prescription.age + ' years' : '-' }} / {{ prescription.gender || '-' }}</p>
          <p class="info-line"><span class="info-label">Date:</span> {{ prescription.prescription_date }}</p>
        </div>
      </div>

      <!-- Prescription No -->
      <div class="prescription-ref">
        Prescription No: <strong>{{ prescription.prescription_no || 'N/A' }}</strong>
      </div>

      <!-- Clinical Notes -->
      <div class="print-section">
        <h3 class="section-title">Clinical Notes</h3>
        <div class="field-block">
          <div class="field-label">Complaints:</div>
          <div class="field-value">{{ prescription.complaints || '-' }}</div>
        </div>
        <div class="field-block">
          <div class="field-label">On Examination:</div>
          <div class="field-value">{{ prescription.on_examination || '-' }}</div>
        </div>
        <div class="field-block">
          <div class="field-label">Diagnosis:</div>
          <div class="field-value">{{ prescription.provisional_diagnosis || '-' }}</div>
        </div>
      </div>

      <!-- Medicines Table -->
      <div class="print-section">
        <h3 class="section-title">Medicines</h3>
        <table v-if="prescription.medicines?.length" class="print-table">
          <thead>
            <tr>
              <th class="text-center" style="width: 30px;">#</th>
              <th>Medicine</th>
              <th>Strength</th>
              <th>Dose</th>
              <th>Duration</th>
              <th>Advice</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(med, i) in prescription.medicines" :key="med.id || i">
              <td class="text-center">{{ i + 1 }}</td>
              <td>{{ med.medicine_name || med.medicine?.brand_name || '-' }}</td>
              <td>{{ med.strength || '-' }}</td>
              <td>{{ med.dose_pattern || med.dosage || '' }}{{ (med.dose_pattern || med.dosage) && med.frequency ? ' - ' : '' }}{{ med.frequency || '' }}</td>
              <td>{{ med.duration || '-' }}</td>
              <td>{{ med.instruction || med.advice || '-' }}</td>
            </tr>
          </tbody>
        </table>
        <p v-else class="text-gray-500 text-sm">No medicines prescribed.</p>
      </div>

      <!-- Investigations -->
      <div class="print-section">
        <h3 class="section-title">Investigations</h3>
        <div v-if="prescription.investigations?.length" class="chip-list">
          <span v-for="inv in prescription.investigations" :key="inv.id" class="chip">{{ inv.name || inv }}</span>
        </div>
        <p v-else class="text-gray-500 text-sm">None ordered.</p>
      </div>

      <!-- Procedures -->
      <div class="print-section">
        <h3 class="section-title">Procedures</h3>
        <div v-if="prescription.procedures?.length" class="chip-list">
          <span v-for="proc in prescription.procedures" :key="proc.id" class="chip">{{ proc.name || proc }}</span>
        </div>
        <p v-else class="text-gray-500 text-sm">None planned.</p>
      </div>

      <!-- Advice -->
      <div class="print-section">
        <h3 class="section-title">Advice to Patient</h3>
        <div v-if="prescription.advices?.length" class="chip-list">
          <span v-for="adv in prescription.advices" :key="adv.id" class="chip">{{ adv.name || adv }}</span>
        </div>
        <p v-else class="text-gray-500 text-sm">No advice given.</p>
      </div>

      <!-- Follow Up -->
      <div v-if="prescription.followup_date || prescription.clinical_note" class="print-section">
        <h3 class="section-title">Follow Up</h3>
        <div v-if="prescription.followup_date" class="field-block">
          <div class="field-label">Follow-up Date:</div>
          <div class="field-value">{{ prescription.followup_date }}</div>
        </div>
        <div v-if="prescription.clinical_note" class="field-block">
          <div class="field-label">Clinical Note:</div>
          <div class="field-value">{{ prescription.clinical_note }}</div>
        </div>
      </div>

      <!-- Signature & Footer -->
      <div class="print-footer-section">
        <div class="qr-placeholder">
          <div class="qr-box">
            <svg class="w-8 h-8 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
              <path d="M3 3h7v7H3V3zm2 2v3h3V5H5zm0 11h3v3H5v-3zm11-11h3v3h-3V5zm0 11h3v3h-3v-3zm-4-8h2v2h-2v-2zm0 4h2v2h-2v-2zm0 4h2v2h-2v-2zM3 13h7v7H3v-7zm2 2v3h3v-3H5zm11-8h3v3h-3V7zm0 4h2v2h-2v-2zm0 4h2v2h-2v-2zm0 4h2v2h-2v-2zm-4-8h2v2h-2v-2z" />
            </svg>
          </div>
          <p class="qr-label">QR Code</p>
        </div>
        <div class="signature-area">
          <div class="signature-line"></div>
          <p class="signature-label">{{ prescription.doctor?.name || 'Doctor' }}</p>
          <p class="signature-sub">Doctor's Signature</p>
        </div>
      </div>

      <div class="print-footer">
        This is a computer generated prescription
      </div>
    </div>
  </div>
</template>

<script>
export default { layout: null }
</script>

<script setup>
defineProps({
  prescription: { type: Object, required: true },
})
</script>

<style scoped>
.print-wrapper {
  display: flex;
  justify-content: center;
  padding: 20px;
  background: #f3f4f6;
  min-height: 100vh;
}

.print-page {
  width: 210mm;
  min-height: 297mm;
  background: #ffffff;
  padding: 20mm 15mm;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
  color: #1f2937;
  font-size: 11pt;
  line-height: 1.5;
}

.print-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  padding-bottom: 12px;
  border-bottom: 2px solid #2563eb;
  margin-bottom: 16px;
}

.logo-placeholder {
  width: 48px;
  height: 48px;
  background: #eff6ff;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.hospital-name {
  font-size: 18pt;
  font-weight: 700;
  color: #1e3a5f;
  margin: 0;
  line-height: 1.2;
}

.hospital-address {
  font-size: 9pt;
  color: #6b7280;
  margin: 2px 0 0;
}

.hospital-contact {
  font-size: 8pt;
  color: #9ca3af;
  margin: 0;
}

.print-title {
  font-size: 16pt;
  font-weight: 700;
  color: #2563eb;
  letter-spacing: 1px;
  text-transform: uppercase;
}

.info-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-bottom: 14px;
}

.info-section {
  background: #f9fafb;
  border-radius: 6px;
  padding: 10px 12px;
}

.section-title {
  font-size: 10pt;
  font-weight: 700;
  color: #374151;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  border-bottom: 1px solid #e5e7eb;
  padding-bottom: 4px;
  margin: 0 0 6px;
}

.info-line {
  font-size: 10pt;
  margin: 2px 0;
  color: #4b5563;
}

.info-label {
  font-weight: 600;
  color: #6b7280;
}

.prescription-ref {
  text-align: right;
  font-size: 10pt;
  color: #6b7280;
  margin-bottom: 14px;
}

.print-section {
  margin-bottom: 14px;
}

.field-block {
  margin-bottom: 6px;
}

.field-label {
  font-size: 9pt;
  font-weight: 600;
  color: #6b7280;
  margin-bottom: 1px;
}

.field-value {
  font-size: 10pt;
  color: #1f2937;
  padding-left: 4px;
}

.print-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 9.5pt;
}

.print-table th {
  background: #f3f4f6;
  padding: 6px 8px;
  text-align: left;
  font-weight: 600;
  color: #374151;
  border: 1px solid #d1d5db;
  font-size: 8.5pt;
  text-transform: uppercase;
  letter-spacing: 0.3px;
}

.print-table td {
  padding: 5px 8px;
  border: 1px solid #d1d5db;
  color: #1f2937;
}

.print-table tbody tr:nth-child(even) {
  background: #f9fafb;
}

.chip-list {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.chip {
  display: inline-block;
  padding: 2px 10px;
  font-size: 9pt;
  background: #f3f4f6;
  border-radius: 12px;
  color: #374151;
  border: 1px solid #e5e7eb;
}

.print-footer-section {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-top: 30px;
  padding-top: 16px;
  border-top: 1px solid #e5e7eb;
}

.qr-placeholder {
  text-align: center;
}

.qr-box {
  width: 64px;
  height: 64px;
  border: 2px dashed #d1d5db;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 2px;
}

.qr-label {
  font-size: 7pt;
  color: #9ca3af;
  margin: 0;
}

.signature-area {
  text-align: center;
}

.signature-line {
  width: 180px;
  height: 1px;
  background: #374151;
  margin-bottom: 4px;
}

.signature-label {
  font-size: 10pt;
  font-weight: 600;
  color: #1f2937;
  margin: 0;
}

.signature-sub {
  font-size: 8pt;
  color: #9ca3af;
  margin: 0;
}

.print-footer {
  text-align: center;
  font-size: 8pt;
  color: #9ca3af;
  margin-top: 20px;
  padding-top: 8px;
  border-top: 1px solid #e5e7eb;
}

@media print {
  .print-wrapper {
    padding: 0;
    background: none;
    min-height: auto;
  }

  .print-page {
    width: 100%;
    min-height: auto;
    padding: 15mm 12mm;
    box-shadow: none;
    page-break-after: avoid;
  }

  @page {
    size: A4;
    margin: 0;
  }

  .no-print {
    display: none !important;
  }
}
</style>
