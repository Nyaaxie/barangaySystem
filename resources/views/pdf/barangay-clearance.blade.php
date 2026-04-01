<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; font-size: 13px; color: #1a1a1a; }
        .page { width: 100%; padding: 40px 60px; border: 8px double #1a3a6b; position: relative; min-height: 100vh; }
        .header { text-align: center; border-bottom: 2px solid #1a3a6b; padding-bottom: 15px; margin-bottom: 20px; }
        .header .republic { font-size: 11px; letter-spacing: 1px; text-transform: uppercase; }
        .header .lgu { font-size: 16px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; color: #1a3a6b; }
        .header .barangay { font-size: 13px; text-transform: uppercase; }
        .header .address { font-size: 11px; color: #555; }
        .cert-title { text-align: center; margin: 25px 0 20px; }
        .cert-title h2 { font-size: 22px; font-weight: bold; text-transform: uppercase; letter-spacing: 3px; color: #1a3a6b; text-decoration: underline; }
        .cert-title .cert-no { font-size: 11px; color: #555; margin-top: 5px; }
        .body-text { text-align: justify; line-height: 2; margin: 20px 0; font-size: 13px; }
        .body-text .name { font-weight: bold; text-transform: uppercase; font-size: 15px; text-decoration: underline; }
        .info-table { width: 100%; margin: 15px 0; border-collapse: collapse; }
        .info-table td { padding: 4px 8px; font-size: 12px; }
        .info-table td:first-child { font-weight: bold; width: 35%; color: #333; }
        .purpose-box { background: #f5f5f5; border-left: 4px solid #1a3a6b; padding: 10px 15px; margin: 15px 0; font-size: 12px; }
        .signature-section { margin-top: 50px; }
        .signature-block { text-align: center; width: 45%; display: inline-block; }
        .signature-line { border-top: 1px solid #1a1a1a; margin-top: 50px; padding-top: 5px; font-weight: bold; text-transform: uppercase; font-size: 12px; }
        .signature-title { font-size: 11px; color: #555; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #888; border-top: 1px solid #ddd; padding-top: 8px; }
        .watermark { position: fixed; top: 40%; left: 20%; transform: rotate(-45deg); font-size: 80px; color: rgba(26,58,107,0.05); font-weight: bold; text-transform: uppercase; white-space: nowrap; z-index: -1; }
    </style>
</head>
<body>
<div class="page">
    <div class="watermark">Official Document</div>

    <div class="header">
        <p class="republic">Republic of the Philippines</p>
        <p class="lgu">Barangay Management System</p>
        <p class="barangay">Office of the Punong Barangay</p>
        <p class="address">Barangay Hall, Your City, Philippines</p>
    </div>

    <div class="cert-title">
        <h2>Barangay Clearance</h2>
        <p class="cert-no">Certificate No: {{ str_pad($certificate->id, 6, '0', STR_PAD_LEFT) }}</p>
    </div>

    <div class="body-text">
        <p>TO WHOM IT MAY CONCERN:</p><br>
        <p>
            This is to certify that
            <span class="name">{{ $certificate->resident->first_name }} {{ $certificate->resident->last_name }}</span>,
            of legal age, <strong>{{ ucfirst($certificate->resident->civil_status) }}</strong>,
            and a bonafide resident of this barangay with address at
            <strong>{{ $certificate->resident->address }}</strong>,
            is personally known to me and in my community.
        </p><br>
        <p>
            This further certifies that the above-named person has <strong>no derogatory record</strong>
            filed in this office and is of good moral character and conduct in the community.
        </p>
    </div>

    <table class="info-table">
        <tr><td>Date of Birth:</td><td>{{ $certificate->resident->birthdate->format('F d, Y') }}</td></tr>
        <tr><td>Civil Status:</td><td>{{ ucfirst($certificate->resident->civil_status) }}</td></tr>
        <tr><td>Voter Status:</td><td>{{ ucfirst(str_replace('_', ' ', $certificate->resident->voter_status)) }}</td></tr>
        <tr><td>Contact Number:</td><td>{{ $certificate->resident->contact_number }}</td></tr>
    </table>

    <div class="purpose-box">
        <strong>Purpose:</strong> {{ $certificate->purpose }}
    </div>

    <div class="body-text">
        <p>This certification is issued upon the request of the above-named person for whatever legal purpose it may serve.</p><br>
        <p>Issued this <strong>{{ \Carbon\Carbon::parse($certificate->date_issued)->format('d') }} day of {{ \Carbon\Carbon::parse($certificate->date_issued)->format('F Y') }}</strong> at the Barangay Hall.</p>
    </div>

    <div class="signature-section">
        <div class="signature-block" style="float:left;">
            <div class="signature-line">{{ $certificate->issued_by }}</div>
            <div class="signature-title">Punong Barangay</div>
        </div>
        <div class="signature-block" style="float:right;">
            <div class="signature-line">{{ $certificate->resident->first_name }} {{ $certificate->resident->last_name }}</div>
            <div class="signature-title">Requesting Party</div>
        </div>
    </div>

    <div class="footer" style="clear:both; margin-top: 80px;">
        Date Issued: {{ \Carbon\Carbon::parse($certificate->date_issued)->format('F d, Y') }} &nbsp;|&nbsp;
        Issued By: {{ $certificate->issued_by }} &nbsp;|&nbsp;
        Valid for <strong>30 days</strong> from date of issue.
    </div>
</div>
</body>
</html>