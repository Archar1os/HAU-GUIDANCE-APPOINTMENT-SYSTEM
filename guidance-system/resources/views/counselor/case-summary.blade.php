<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Case Summary — {{ $appointment->student->name }}</title>
    <style>
        @page { margin: 40px 50px; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #222; line-height: 1.5; }
        .header { border-bottom: 3px solid #800000; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { color: #800000; margin: 0 0 4px 0; font-size: 20px; }
        .header p { margin: 0; color: #666; font-size: 10px; }
        .confidential {
            background: #fff3cd; border: 1px solid #ffc107; padding: 8px 12px;
            text-align: center; font-weight: bold; color: #856404; margin-bottom: 20px;
            font-size: 10px; letter-spacing: 1px;
        }
        h2 { color: #800000; font-size: 13px; border-bottom: 1px solid #e0e0e0; padding-bottom: 4px; margin: 20px 0 10px 0; }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.info td { padding: 5px 8px; vertical-align: top; border-bottom: 1px solid #f0f0f0; }
        table.info td.label { width: 30%; font-weight: bold; color: #555; }
        .notes-box { background: #f8f9fa; border-left: 4px solid #800000; padding: 12px 15px; font-family: 'Courier New', monospace; font-size: 10px; white-space: pre-wrap; margin-top: 5px; }
        .footer { margin-top: 40px; padding-top: 15px; border-top: 1px solid #ddd; font-size: 9px; color: #777; }
        .signature { margin-top: 40px; }
        .signature .line { border-top: 1px solid #333; width: 250px; padding-top: 4px; text-align: center; margin-top: 40px; }
        .signature .label { font-weight: bold; }
        .meta { font-size: 9px; color: #999; text-align: right; margin-top: 5px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Holy Angel University</h1>
        <p>Guidance and Counseling Office — Case Summary</p>
    </div>

    <div class="confidential">
        CONFIDENTIAL — This document contains protected student information. Handle in accordance with RA 10173 (Data Privacy Act of 2012).
    </div>

    <h2>Student Information</h2>
    <table class="info">
        <tr><td class="label">Student Name:</td><td>{{ $appointment->student->name }}</td></tr>
        <tr><td class="label">Student ID:</td><td>{{ $appointment->student->student_identifier ?? 'N/A' }}</td></tr>
        <tr><td class="label">Email:</td><td>{{ $appointment->student->email }}</td></tr>
    </table>

    <h2>Session Details</h2>
    <table class="info">
        <tr><td class="label">Session Date &amp; Time:</td><td>{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('F d, Y — h:i A') }}</td></tr>
        <tr><td class="label">Consultation Mode:</td><td>{{ $appointment->consultation_type }}</td></tr>
        <tr><td class="label">Counselor:</td><td>{{ $appointment->counselor->name ?? 'N/A' }}</td></tr>
        <tr><td class="label">Concern Category:</td><td>{{ $appointment->concern_type }}</td></tr>
        <tr><td class="label">Status:</td><td>{{ $appointment->status }}</td></tr>
    </table>

    <h2>Reason for Consultation</h2>
    <p>{{ $appointment->reason_for_consultation }}</p>

    <h2>Session Summary</h2>
    <div class="notes-box">{{ $appointment->caseRecord->session_notes }}</div>

    <div class="signature">
        <div class="line">
            <span class="label">{{ $appointment->counselor->name ?? 'Counselor' }}</span><br>
            <span style="font-size: 10px;">Department Counselor</span>
        </div>
    </div>

    <div class="footer">
        <div class="meta">
            Generated on {{ now()->format('F d, Y h:i A') }}<br>
            Document ID: CS-{{ str_pad($appointment->id, 6, '0', STR_PAD_LEFT) }}<br>
            This is a system-generated document. Unauthorized reproduction or distribution is prohibited.
        </div>
    </div>

</body>
</html>