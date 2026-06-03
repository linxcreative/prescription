<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription - {{ $prescription->prescription_no }}</title>
    <style>
        @page {
            size: A4;
            margin: 15mm 18mm 15mm 18mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #1e293b;
        }

        .header {
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 3px double #2563eb;
            margin-bottom: 15px;
        }

        .header .hospital-name {
            font-size: 22px;
            font-weight: 700;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header .hospital-info {
            font-size: 11px;
            color: #475569;
            margin-top: 4px;
        }

        .header .prescription-label {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-top: 8px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .top-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .top-section .ref-no {
            font-size: 12px;
            font-weight: 600;
        }

        .top-section .date {
            font-size: 12px;
        }

        .doctor-info {
            margin-bottom: 12px;
            padding: 10px 12px;
            background: #f8fafc;
            border-left: 4px solid #2563eb;
            border-radius: 0 4px 4px 0;
        }

        .doctor-info .doctor-name {
            font-size: 14px;
            font-weight: 700;
        }

        .doctor-info .doctor-detail {
            font-size: 11px;
            color: #475569;
        }

        .patient-info {
            margin-bottom: 12px;
            padding: 10px 12px;
            background: #f8fafc;
            border-radius: 4px;
        }

        .patient-info .row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 0;
        }

        .patient-info .field {
            flex: 1;
            min-width: 140px;
        }

        .patient-info .field-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .patient-info .field-value {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
        }

        .section {
            margin-bottom: 14px;
        }

        .section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #2563eb;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 4px;
            margin-bottom: 8px;
        }

        .exam-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 20px;
            margin-bottom: 8px;
        }

        .exam-grid .exam-item {
            display: flex;
            justify-content: space-between;
            padding: 3px 0;
            border-bottom: 1px dotted #e2e8f0;
        }

        .exam-grid .exam-item .label {
            font-size: 11px;
            color: #475569;
        }

        .exam-grid .exam-item .value {
            font-size: 11px;
            font-weight: 600;
        }

        .findings-text {
            font-size: 11px;
            color: #1e293b;
            padding: 4px 0;
        }

        .items-list {
            list-style: none;
            padding: 0;
        }

        .items-list li {
            font-size: 11px;
            padding: 3px 0 3px 16px;
            position: relative;
        }

        .items-list li::before {
            content: '\2022';
            position: absolute;
            left: 4px;
            color: #2563eb;
            font-weight: bold;
        }

        .medicine-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .medicine-table th {
            background: #2563eb;
            color: #fff;
            font-size: 10px;
            text-transform: uppercase;
            padding: 6px 8px;
            text-align: left;
            letter-spacing: 0.3px;
        }

        .medicine-table td {
            font-size: 11px;
            padding: 6px 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        .medicine-table tr:nth-child(even) td {
            background: #f8fafc;
        }

        .follow-up {
            margin-top: 10px;
            padding: 8px 12px;
            background: #f0f9ff;
            border-radius: 4px;
            border: 1px dashed #2563eb;
            display: inline-block;
        }

        .clinical-note {
            font-size: 11px;
            color: #1e293b;
            font-style: italic;
            padding: 6px 12px;
            background: #fef9c3;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .signature-area {
            display: flex;
            justify-content: flex-end;
            margin-top: 40px;
            padding-top: 10px;
        }

        .signature-area .sig-block {
            text-align: center;
        }

        .signature-area .sig-block .sig-line {
            width: 200px;
            border-bottom: 1px solid #1e293b;
            margin-bottom: 6px;
        }

        .signature-area .sig-block .sig-label {
            font-size: 11px;
            color: #475569;
        }

        .signature-area .sig-block .sig-name {
            font-size: 13px;
            font-weight: 600;
            margin-top: 4px;
        }

        .footer-text {
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            margin-top: 20px;
        }

        .no-print {
            display: none;
        }

        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .medicine-table th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .medicine-table tr:nth-child(even) td { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="hospital-name">{{ config('app.name', 'Eye Hospital') }}</div>
        <div class="hospital-info">
            123, Medicine Road, Dhaka, Bangladesh | Phone: +880-2-1234567<br>
            Email: info@eye-hospital.com | Website: www.eye-hospital.com
        </div>
        <div class="prescription-label">Prescription</div>
    </div>

    <div class="top-section">
        <div class="ref-no">Prescription No: <strong>{{ $prescription->prescription_no }}</strong></div>
        <div class="date">Date: <strong>{{ $prescription->prescription_date ? $prescription->prescription_date->format('d/m/Y') : '' }}</strong></div>
    </div>

    <div class="doctor-info">
        @if ($prescription->doctor)
        <div class="doctor-name">Dr. {{ $prescription->doctor->name }}</div>
        <div class="doctor-detail">{{ $prescription->doctor->qualification ?? '' }} | {{ $prescription->doctor->specialization ?? '' }}</div>
        @if ($prescription->doctor->bmdc_reg_no)
        <div class="doctor-detail">BMDC Reg No: {{ $prescription->doctor->bmdc_reg_no }}</div>
        @endif
        @endif
    </div>

    <div class="patient-info">
        <div class="row">
            <div class="field">
                <div class="field-label">Patient Name</div>
                <div class="field-value">{{ $prescription->patient_name }}</div>
            </div>
            <div class="field">
                <div class="field-label">Age</div>
                <div class="field-value">{{ $prescription->age }} yrs</div>
            </div>
            <div class="field">
                <div class="field-label">Gender</div>
                <div class="field-value">{{ $prescription->gender }}</div>
            </div>
            <div class="field">
                <div class="field-label">Mobile</div>
                <div class="field-value">{{ $prescription->mobile }}</div>
            </div>
        </div>
        @if ($prescription->address)
        <div class="row" style="margin-top:4px;">
            <div class="field" style="flex:2;">
                <div class="field-label">Address</div>
                <div class="field-value">{{ $prescription->address }}</div>
            </div>
        </div>
        @endif
    </div>

    @if ($prescription->va_od_unaided || $prescription->va_od_corrected || $prescription->va_os_unaided || $prescription->va_os_corrected ||
          $prescription->refraction_od_sph || $prescription->refraction_od_cyl || $prescription->refraction_od_axis || $prescription->refraction_od_add ||
          $prescription->refraction_os_sph || $prescription->refraction_os_cyl || $prescription->refraction_os_axis || $prescription->refraction_os_add ||
          $prescription->iop_right || $prescription->iop_left || $prescription->slit_lamp_findings || $prescription->fundus_findings)
    <div class="section">
        <div class="section-title">Eye Examination</div>

        @if ($prescription->va_od_unaided || $prescription->va_od_corrected || $prescription->va_os_unaided || $prescription->va_os_corrected)
        <div style="margin-bottom:6px;">
            <div style="font-weight:600;font-size:11px;margin-bottom:2px;">Visual Acuity</div>
            <div class="exam-grid">
                <div class="exam-item"><span class="label">VA OD Unaided</span><span class="value">{{ $prescription->va_od_unaided ?? '--' }}</span></div>
                <div class="exam-item"><span class="label">VA OD Corrected</span><span class="value">{{ $prescription->va_od_corrected ?? '--' }}</span></div>
                <div class="exam-item"><span class="label">VA OS Unaided</span><span class="value">{{ $prescription->va_os_unaided ?? '--' }}</span></div>
                <div class="exam-item"><span class="label">VA OS Corrected</span><span class="value">{{ $prescription->va_os_corrected ?? '--' }}</span></div>
            </div>
        </div>
        @endif

        @if ($prescription->refraction_od_sph || $prescription->refraction_od_cyl || $prescription->refraction_od_axis || $prescription->refraction_od_add)
        <div style="margin-bottom:6px;">
            <div style="font-weight:600;font-size:11px;margin-bottom:2px;">Refraction OD</div>
            <div class="exam-grid">
                <div class="exam-item"><span class="label">SPH</span><span class="value">{{ $prescription->refraction_od_sph ?? '--' }}</span></div>
                <div class="exam-item"><span class="label">CYL</span><span class="value">{{ $prescription->refraction_od_cyl ?? '--' }}</span></div>
                <div class="exam-item"><span class="label">AXIS</span><span class="value">{{ $prescription->refraction_od_axis ?? '--' }}</span></div>
                <div class="exam-item"><span class="label">ADD</span><span class="value">{{ $prescription->refraction_od_add ?? '--' }}</span></div>
            </div>
        </div>
        @endif

        @if ($prescription->refraction_os_sph || $prescription->refraction_os_cyl || $prescription->refraction_os_axis || $prescription->refraction_os_add)
        <div style="margin-bottom:6px;">
            <div style="font-weight:600;font-size:11px;margin-bottom:2px;">Refraction OS</div>
            <div class="exam-grid">
                <div class="exam-item"><span class="label">SPH</span><span class="value">{{ $prescription->refraction_os_sph ?? '--' }}</span></div>
                <div class="exam-item"><span class="label">CYL</span><span class="value">{{ $prescription->refraction_os_cyl ?? '--' }}</span></div>
                <div class="exam-item"><span class="label">AXIS</span><span class="value">{{ $prescription->refraction_os_axis ?? '--' }}</span></div>
                <div class="exam-item"><span class="label">ADD</span><span class="value">{{ $prescription->refraction_os_add ?? '--' }}</span></div>
            </div>
        </div>
        @endif

        @if ($prescription->iop_right || $prescription->iop_left)
        <div style="margin-bottom:6px;">
            <div style="font-weight:600;font-size:11px;margin-bottom:2px;">IOP</div>
            <div class="exam-grid">
                <div class="exam-item"><span class="label">Right Eye</span><span class="value">{{ $prescription->iop_right ?? '--' }}</span></div>
                <div class="exam-item"><span class="label">Left Eye</span><span class="value">{{ $prescription->iop_left ?? '--' }}</span></div>
            </div>
        </div>
        @endif

        @if ($prescription->slit_lamp_findings)
        <div style="margin-bottom:4px;">
            <div style="font-weight:600;font-size:11px;">Slit Lamp Findings:</div>
            <div class="findings-text">{{ $prescription->slit_lamp_findings }}</div>
        </div>
        @endif

        @if ($prescription->fundus_findings)
        <div>
            <div style="font-weight:600;font-size:11px;">Fundus Findings:</div>
            <div class="findings-text">{{ $prescription->fundus_findings }}</div>
        </div>
        @endif
    </div>
    @endif

    @if ($prescription->diagnoses->count() > 0)
    <div class="section">
        <div class="section-title">Diagnosis</div>
        <ul class="items-list">
            @foreach ($prescription->diagnoses as $diagnosis)
                <li>{{ $diagnosis->name }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if ($prescription->investigations->count() > 0)
    <div class="section">
        <div class="section-title">Investigation</div>
        <ul class="items-list">
            @foreach ($prescription->investigations as $investigation)
                <li>{{ $investigation->name }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if ($prescription->procedures->count() > 0)
    <div class="section">
        <div class="section-title">Procedure</div>
        <ul class="items-list">
            @foreach ($prescription->procedures as $procedure)
                <li>{{ $procedure->name }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if ($prescription->medicines->count() > 0)
    <div class="section">
        <div class="section-title">Medicine</div>
        <table class="medicine-table">
            <thead>
                <tr>
                    <th style="width:50px;">Eye</th>
                    <th>Medicine</th>
                    <th style="width:70px;">Dosage</th>
                    <th style="width:80px;">Frequency</th>
                    <th style="width:60px;">Duration</th>
                    <th>Instruction</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($prescription->medicines as $medicine)
                <tr>
                    <td>{{ $medicine->pivot->eye ?? '--' }}</td>
                    <td><strong>{{ $medicine->brand_name }}</strong> {{ $medicine->strength ? '(' . $medicine->strength . ')' : '' }}</td>
                    <td>{{ $medicine->pivot->dosage ?? '--' }}</td>
                    <td>{{ $medicine->pivot->frequency ?? '--' }}</td>
                    <td>{{ $medicine->pivot->duration ?? '--' }}</td>
                    <td>{{ $medicine->pivot->instruction ?? '--' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if ($prescription->advices->count() > 0)
    <div class="section">
        <div class="section-title">Advice</div>
        <ul class="items-list">
            @foreach ($prescription->advices as $advice)
                <li>{{ $advice->name }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if ($prescription->clinical_note)
    <div class="section">
        <div class="clinical-note">
            <strong>Clinical Note:</strong> {{ $prescription->clinical_note }}
        </div>
    </div>
    @endif

    @if ($prescription->followup_date)
    <div class="follow-up">
        <strong>Follow Up Date:</strong> {{ $prescription->followup_date->format('d/m/Y') }}
    </div>
    @endif

    <div class="signature-area">
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-label">Doctor's Signature</div>
            @if ($prescription->doctor)
            <div class="sig-name">Dr. {{ $prescription->doctor->name }}</div>
            @endif
        </div>
    </div>

    <div class="footer-text">
        This is a computer generated prescription
    </div>
</body>
</html>
