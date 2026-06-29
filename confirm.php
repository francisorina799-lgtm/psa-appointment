<?php
require_once __DIR__ . '/db.php';

// rest of your code

// 2. Saluhin ang AJAX/Fetch request kapag pinindot ang Confirm button
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) {
        echo json_encode(['status' => 'error', 'message' => 'No data received']);
        exit;
    }

    // Basic required-field validation
    $required = ['trn', 'hash', 'name', 'email', 'mobile', 'purpose', 'date', 'time', 'outlet'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            echo json_encode(['status' => 'error', 'message' => "Missing field: $field"]);
            exit;
        }
    }

    $trn              = $data['trn'];
    $hash_code        = $data['hash'];
    $full_name        = $data['name'];
    $email            = $data['email'];
    $mobile_number    = $data['mobile'];
    $purpose          = $data['purpose'];
    $appointment_date = $data['date'];
    $appointment_time = $data['time'];
    $outlet_name      = $data['outlet'];
    $outlet_address   = $data['address'] ?? null;
    $status           = 'Pending';

    $maxSlotsPerHour = 50; // must match appointment-date-time.php

    try {
        // ── Real, server-side capacity check ──────────────────────
        // Derive the hour-of-day from the "hh:mm AM/PM" time string the
        // same way check_slot.php / the DB query does, then count how
        // many non-cancelled appointments already exist in that hour
        // block for that date. This is the actual enforcement of the
        // 50-per-hour limit — the front-end picker is just a display,
        // it cannot be trusted to prevent overbooking on its own.
        $stmt = $conn->prepare("
            SELECT COUNT(*) AS total
            FROM appointments
            WHERE appointment_date = ?
              AND HOUR(STR_TO_DATE(appointment_time, '%h:%i %p')) =
                  HOUR(STR_TO_DATE(?, '%h:%i %p'))
              AND status != 'Cancelled'
        ");
        $stmt->bind_param("ss", $appointment_date, $appointment_time);
        $stmt->execute();
        $countRow = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ((int)$countRow['total'] >= $maxSlotsPerHour) {
            echo json_encode([
                'status'  => 'error',
                'message' => 'This time slot is fully booked. Please choose another hour.'
            ]);
            exit;
        }

        // ── Insert the appointment ─────────────────────────────────
        $stmt = $conn->prepare("
            INSERT INTO appointments
                (trn, hash_code, full_name, email, mobile_number, purpose,
                 appointment_date, appointment_time, outlet_name, outlet_address, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssssssssss",
            $trn, $hash_code, $full_name, $email, $mobile_number, $purpose,
            $appointment_date, $appointment_time, $outlet_name, $outlet_address, $status
        );

        $stmt->execute();

        echo json_encode([
            'status'  => 'success',
            'message' => 'Appointment saved successfully',
            'id'      => $stmt->insert_id
        ]);
        $stmt->close();

    } catch (mysqli_sql_exception $e) {
        // Duplicate hash_code (UNIQUE key in schema.sql) lands here too
        if ($conn->errno === 1062) {
            echo json_encode(['status' => 'error', 'message' => 'Duplicate reference number — please try again.']);
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    exit; // Itigil ang pag-render ng HTML kapag ito ay isang POST request
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Appointment — PSA National ID Appointment System</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 14px;
            background-color: #f4f6f9;
            color: #333;
            line-height: 1.5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
  /* ═══════════════════════════════════════
           HEADER
        ═══════════════════════════════════════ */
        .header {
            background-color: #1a65a4;
            color: #fff;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 100px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 50px;
            text-decoration: none;
        }

        .logo-img {
            height: 7rem;
            width: auto;
        }

        /* search bar — matches real site: white input + ghost icon button */
        .search-container {
            display: flex;
            align-items: center;
        }

        .search-input {
            padding: 15px 14px;
            border: none;
            border-radius: 3px 0 0 3px;
            width: 230px;
            font-size: 13px;
            font-family: Arial, Helvetica, sans-serif;
            outline: none;
            color: #333;
        }

        .search-btn {
            background-color: transparent;
            border: 1px solid rgba(255,255,255,0.45);
            border-left: none;
            padding: 15px 14px;
            color: #fff;
            cursor: pointer;
            border-radius: 0 3px 3px 0;
            font-size: 14px;
            line-height: 1;
        }
        /* ═══════════════════════════════════════
           MAIN
        ═══════════════════════════════════════ */
        .main-container {
            flex: 1;
            max-width: 860px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
        }

        .content-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            padding: 40px;
        }

        /* Step pills */
        .step-pills {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 28px;
            font-size: 13px;
            font-weight: bold;
        }

        .step-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #94a3b8;
        }

        .step-pill.active { color: #1a65a4; }

        .step-pill-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background-color: #e2e8f0;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .step-pill.active .step-pill-num {
            background-color: #1a65a4;
            color: #fff;
        }

        .step-pill.done .step-pill-num {
            background-color: #16a34a;
            color: #fff;
        }

        .step-pill-divider {
            flex: 1;
            height: 1px;
            background-color: #e2e8f0;
            max-width: 40px;
        }

        .page-title {
            font-size: 22px;
            font-weight: bold;
            color: #1a65a4;
            margin-bottom: 6px;
        }

        .page-subtitle {
            font-size: 14.5px;
            color: #64748b;
            margin-bottom: 28px;
        }

        /* ═══════════════════════════════════════
           SUMMARY SECTIONS
        ═══════════════════════════════════════ */
        .summary-section {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .summary-header {
            background-color: #eaf2fa;
            color: #1a65a4;
            font-size: 13px;
            font-weight: bold;
            padding: 11px 18px;
            border-bottom: 1px solid #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 13px 18px;
            border-bottom: 1px solid #eef2f5;
            gap: 16px;
        }

        .summary-row:last-child { border-bottom: none; }

        .summary-label {
            font-size: 14px;
            color: #64748b;
            font-weight: bold;
            flex-shrink: 0;
            min-width: 170px;
        }

        .summary-value {
            font-size: 14.5px;
            color: #1e293b;
            text-align: right;
            flex-grow: 1;
            word-break: break-word;
        }

        /* ═══════════════════════════════════════
           REMINDER BOX
        ═══════════════════════════════════════ */
        .reminder-box {
            background-color: #fff8e1;
            border-left: 4px solid #f0ad4e;
            border-radius: 0 4px 4px 0;
            padding: 14px 18px;
            font-size: 14px;
            color: #6b5400;
            line-height: 1.65;
            margin-bottom: 22px;
        }

        .reminder-box strong { color: #5c4400; }

        /* ═══════════════════════════════════════
           CONSENT CHECKBOX
        ═══════════════════════════════════════ */
        .checkbox-container {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 28px;
            cursor: pointer;
            font-size: 13.5px;
            color: #334155;
            line-height: 1.55;
        }

        .checkbox-container input[type="checkbox"] {
            margin-top: 2px;
            width: 17px;
            height: 17px;
            cursor: pointer;
            flex-shrink: 0;
            accent-color: #1a65a4;
        }

        /* ═══════════════════════════════════════
           BUTTONS
        ═══════════════════════════════════════ */
        .btn-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .nav-btn {
            padding: 11px 38px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            border: none;
            font-family: "Times New Roman", Times, serif;
            transition: background-color 0.18s, opacity 0.18s;
        }

        .back-btn {
            background-color: #e2e8f0;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .back-btn:hover { background-color: #cbd5e1; }

        .confirm-btn {
            background-color: #1a65a4;
            color: #fff;
        }

        .confirm-btn:hover { background-color: #144f82; }

        .confirm-btn:disabled {
            background-color: #cbd5e1;
            color: #94a3b8;
            cursor: not-allowed;
        }

        /* ═══════════════════════════════════════
           SUCCESS SECTION
        ═══════════════════════════════════════ */
        #successSection { display: none; }

        .success-icon {
            font-size: 56px;
            text-align: center;
            margin-bottom: 16px;
            animation: popIn 0.4s ease;
        }

        @keyframes popIn {
            0%   { transform: scale(0.5); opacity: 0; }
            80%  { transform: scale(1.1); }
            100% { transform: scale(1);   opacity: 1; }
        }

        .success-title {
            font-size: 24px;
            font-weight: bold;
            color: #16a34a;
            text-align: center;
            margin-bottom: 10px;
        }

        .success-text {
            font-size: 15.5px;
            color: #475569;
            text-align: center;
            margin-bottom: 28px;
            line-height: 1.65;
        }

        /* Appointment slip card */
        .slip-card {
            border: 1.5px solid #1a65a4;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .slip-header {
            background-color: #1a65a4;
            color: #fff;
            text-align: center;
            padding: 14px 18px;
        }

        .slip-header-title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .slip-header-sub {
            font-size: 12px;
            opacity: 0.85;
            margin-top: 3px;
        }

        .slip-body {
            padding: 22px 24px;
        }

        .slip-ref-row {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 18px;
            border-bottom: 1px dashed #cbd5e1;
        }

        .slip-ref-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            margin-bottom: 6px;
        }

        .slip-ref-number {
            font-size: 28px;
            font-weight: bold;
            color: #1a65a4;
            letter-spacing: 3px;
            font-family: "Courier New", monospace;
        }

        .slip-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px 20px;
        }

        .slip-detail-item {}

        .slip-detail-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            margin-bottom: 3px;
        }

        .slip-detail-value {
            font-size: 14.5px;
            font-weight: bold;
            color: #1e293b;
            word-break: break-word;
        }

        .slip-full-row {
            grid-column: 1 / -1;
        }

        .slip-highlight {
            background-color: #f0f8ff;
            border-radius: 5px;
            padding: 12px 14px;
            margin-top: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #1a65a4;
            border: 1px solid #bcdcf4;
        }

        .slip-highlight-icon { font-size: 18px; flex-shrink: 0; }

        /* Print / action buttons */
        .slip-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .slip-action-btn {
            padding: 9px 24px;
            border-radius: 4px;
            font-size: 13.5px;
            font-weight: bold;
            font-family: "Times New Roman", Times, serif;
            cursor: pointer;
            border: none;
            transition: background-color 0.15s;
        }

        .btn-download {
            background-color: #e2e8f0;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .btn-download:hover { background-color: #cbd5e1; }

        .btn-home {
            background-color: #1a65a4;
            color: #fff;
        }

        .btn-home:hover { background-color: #144f82; }

        .success-note {
            font-size: 12.5px;
            color: #94a3b8;
            text-align: center;
            font-style: italic;
            line-height: 1.55;
        }

     /* ═══════════════════════════════════════
           FOOTER — exact match to real PSA site
        ═══════════════════════════════════════ */
        .footer {
            background-color: #1a65a4;
            color: #fff;
            padding: 46px 5%;
            margin-top: auto;
            font-size: 13px;
        }

        .footer-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 44px;
        }

        /* Column 1: seal + republic text */
        .footer-brand {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .gov-seal {
            width: 250px;
            height: auto;
            opacity: 0.85;
        }

        .footer-republic {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.4;
        }

        .footer-brand p {
            font-size: 12px;
            opacity: 0.85;
            line-height: 1.5;
        }

        /* Columns 2-3: links */
        .footer-col h4 {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding-bottom: 6px;
        }

        .footer-col p {
            font-size: 12px;
            opacity: 0.85;
            line-height: 1.5;
            margin-bottom: 14px;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 10px;
        }

        .footer-col ul li a {
            color: #fff;
            text-decoration: none;
            opacity: 0.9;
            font-size: 13px;
        }

        .footer-col ul li a:hover {
            text-decoration: underline;
        }

        /* Bottom strip */
        .footer-bottom {
            text-align: center;
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px solid rgba(255,255,255,0.15);
            font-size: 12px;
            opacity: 0.8;
        }

        .footer-bottom a {
            color: #fff;
            text-decoration: underline;
        }

        /* Responsive stylings */
        @media (max-width: 800px) {
            .content-card { padding: 24px 18px 30px; }
            .footer-columns { grid-template-columns: 1fr; gap: 30px; }
            .main-container { margin: 24px auto; }
            .slip-detail-grid { grid-template-columns: 1fr; }
            .slip-full-row { grid-column: 1; }
        }

        @media (max-width: 600px) {
            .header { padding: 12px 4%; }
            .search-input { width: 150px; }
            .logo-img { height: 52px; }
            .btn-container { flex-direction: column-reverse; gap: 12px; }
            .nav-btn { width: 100%; }
            .step-pills { font-size: 11px; }
            .summary-row { flex-direction: column; gap: 4px; }
            .summary-value { text-align: left; }
            .slip-ref-number { font-size: 20px; letter-spacing: 2px; }
            .slip-actions { flex-direction: column; }
            .slip-action-btn { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>

    <!-- ═══════════════ HEADER ═══════════════ -->
<header class="header">
    <a href="national_id_appointment.php" class="logo-container">
        <img class="logo-img" src="psa-logo.png" alt="PSA Logo">
    </a>
    <div class="search-container">
        <input type="text" class="search-input" placeholder="Search Appointment by Hash">
        <button class="search-btn">🔍</button>
    </div>
</header>
    <main class="main-container">
        <div class="content-card">

            <div id="summarySection">
                <div class="step-pills">
                    <div class="step-pill done"><span class="step-pill-num">✓</span> Contact Info</div>
                    <div class="step-pill-divider"></div>
                    <div class="step-pill done"><span class="step-pill-num">✓</span> Date &amp; Time</div>
                    <div class="step-pill-divider"></div>
                    <div class="step-pill active"><span class="step-pill-num">3</span> Confirm</div>
                </div>

                <div class="page-title">Review Your Appointment</div>
                <p class="page-subtitle">Please check all details below. Once confirmed, your appointment will be sent to the guard dashboard for processing.</p>

                <div class="summary-section">
                    <div class="summary-header">Applicant Information</div>
                    <div class="summary-row">
                        <div class="summary-label">Full Name</div>
                        <div class="summary-value" id="reviewName">Loading...</div>
                    </div>
                    <div class="summary-row">
                        <div class="summary-label">Email Address</div>
                        <div class="summary-value" id="reviewEmail">Loading...</div>
                    </div>
                    <div class="summary-row">
                        <div class="summary-label">Mobile Number</div>
                        <div class="summary-value" id="reviewMobile">Loading...</div>
                    </div>
                </div>

                <div class="summary-section">
                    <div class="summary-header">Appointment Details</div>
                    <div class="summary-row">
                        <div class="summary-label">Purpose</div>
                        <div class="summary-value" id="reviewPurpose">Loading...</div>
                    </div>
                    <div class="summary-row">
                        <div class="summary-label">PSA Outlet</div>
                        <div class="summary-value" id="reviewOutlet">Loading...</div>
                    </div>
                    <div class="summary-row">
                        <div class="summary-label">Address</div>
                        <div class="summary-value" id="reviewAddress">Loading...</div>
                    </div>
                    <div class="summary-row">
                        <div class="summary-label">Date</div>
                        <div class="summary-value" id="reviewDate">Loading...</div>
                    </div>
                    <div class="summary-row">
                        <div class="summary-label">Time Slot</div>
                        <div class="summary-value" id="reviewTime">Loading...</div>
                    </div>
                </div>

                <div class="reminder-box">
                    <strong>Reminder:</strong> Please ensure all entered information is correct. Any mismatch with your official documents may cause delay or cancellation of your appointment at the outlet.
                </div>

                <label class="checkbox-container">
                    <input type="checkbox" id="consentCheckbox" onchange="toggleConfirmButton()">
                    <span>I hereby certify that all information provided is true and correct, and I agree to present the required documents on my scheduled appointment.</span>
                </label>

                <div class="btn-container">
                    <a href="contact-information.php" class="nav-btn back-btn">Back</a>
                    <button type="button" class="nav-btn confirm-btn" id="confirmBtn" onclick="processConfirmation()" disabled>Confirm Appointment</button>
                </div>
            </div>

            <div id="successSection">
                <div class="success-icon">✅</div>
                <h2 class="success-title">Appointment Confirmed!</h2>
                <p class="success-text">Your appointment has been successfully booked. Your record has been pushed to the guard dashboard.</p>

                <div class="slip-card">
                    <div class="slip-header">
                        <div class="slip-header-title">PhilSys National ID Appointment Slip</div>
                        <div class="slip-header-sub">Philippine Statistics Authority — Republic of the Philippines</div>
                    </div>
                    <div class="slip-body">
                        <div class="slip-ref-row">
                            <div class="slip-ref-label">Transaction Reference Number (TRN)</div>
                            <div class="slip-ref-number" id="slipTrn">0000-0000-0000</div>
                        </div>

                        <div class="slip-detail-grid">
                            <div class="slip-detail-item">
                                <div class="slip-detail-label">Applicant Name</div>
                                <div class="slip-detail-value" id="slipName">John Doe</div>
                            </div>
                            <div class="slip-detail-item">
                                <div class="slip-detail-label">Purpose</div>
                                <div class="slip-detail-value" id="slipPurpose">Registration</div>
                            </div>
                            <div class="slip-detail-item">
                                <div class="slip-detail-label">Appointment Date</div>
                                <div class="slip-detail-value" id="slipDate">June 24, 2026</div>
                            </div>
                            <div class="slip-detail-item">
                                <div class="slip-detail-label">Time Slot</div>
                                <div class="slip-detail-value" id="slipTime">09:00 AM</div>
                            </div>
                            <div class="slip-detail-item slip-full-row">
                                <div class="slip-detail-label">Assigned Outlet</div>
                                <div class="slip-detail-value" id="slipOutlet">Baguio City Outlet</div>
                            </div>
                            <div class="slip-detail-item slip-full-row">
                                <div class="slip-detail-label">Outlet Address</div>
                                <div class="slip-detail-value" id="slipAddress">Abanao Ext, Baguio City</div>
                            </div>
                            <div class="slip-detail-item slip-full-row">
                                <div class="slip-detail-label">Search Hash Code</div>
                                <div class="slip-detail-value" id="slipHash" style="font-family: monospace; font-size: 13px; color: #1a65a4;">HASH123</div>
                            </div>
                        </div>

                        <div class="slip-highlight">
                            <span class="slip-highlight-icon">ℹ️</span>
                            <span>Please present this slip (printed or screenshot) along with your valid IDs to the guard upon arrival at the outlet.</span>
                        </div>
                    </div>
                </div>

                <div class="slip-actions">
                    <button type="button" class="slip-action-btn btn-download" onclick="window.print()">🖨️ Print Slip</button>
                    <button type="button" class="slip-action-btn btn-home" onclick="redirectToHome()">Go to Home</button>
                </div>
                <p class="success-note">A confirmation copy has been linked to your browser's local application storage.</p>
            </div>

        </div>
    </main>

   <!-- ═══════════════════════════════════════
     FOOTER
════════════════════════════════════════ -->
<footer class="footer">
    <div class="footer-inner">

        <div class="footer-brand">
            <img class="gov-seal" src="seal.png" alt="Republic of the Philippines Seal">
</div>
<div class="footer-col">
            <p class="footer-republic">Republic of the Philippines</p>
            <p>All content is in the public domain unless otherwise stated.</p>
        </div>

        <div class="footer-col">
            <h4>About GOV.PH</h4>
            <p>Learn more about the Philippine government, its structure, how government works and the people behind it.</p>
            <ul>
                <li><a href="https://www.gov.ph/" target="_blank" rel="noopener">GOV.PH</a></li>
                <li><a href="https://data.gov.ph/" target="_blank" rel="noopener">Open Data Portal</a></li>
                <li><a href="https://www.officialgazette.gov.ph/" target="_blank" rel="noopener">Official Gazette</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Government Links</h4>
            <ul>
                <li><a href="https://op-proper.gov.ph/" target="_blank" rel="noopener">Office of the President</a></li>
                <li><a href="https://www.ovp.gov.ph/" target="_blank" rel="noopener">Office of the Vice President</a></li>
                <li><a href="http://legacy.senate.gov.ph/" target="_blank" rel="noopener">Senate of the Philippines</a></li>
                <li><a href="https://www.congress.gov.ph/" target="_blank" rel="noopener">House of Representatives</a></li>
                <li><a href="http://sc.judiciary.gov.ph/" target="_blank" rel="noopener">Supreme Court</a></li>
                <li><a href="http://ca.judiciary.gov.ph/" target="_blank" rel="noopener">Court of Appeals</a></li>
                <li><a href="http://sb.judiciary.gov.ph/" target="_blank" rel="noopener">Sandiganbayan</a></li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        Powered by <a href="https://psahelpline.ph" target="_blank" rel="noopener">PSAHelpline.ph</a>
    </div>
</footer>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const firstName = sessionStorage.getItem('firstName') || '';
            const lastName = sessionStorage.getItem('lastName') || '';
            const fullName = (firstName || lastName) ? `${firstName} ${lastName}`.trim() : "Not Provided";
            
            const email = sessionStorage.getItem('email') || 'Not Provided';
            // Itinama ang key mula mobile -> mobileNumber para mag-match sa contact-information.php
            const mobile = sessionStorage.getItem('mobileNumber') || sessionStorage.getItem('mobile') || 'Not Provided';

            const purposeCode = sessionStorage.getItem('appointmentPurpose') || '';
            const outlet = sessionStorage.getItem('appointmentOutlet') || 'Baguio City - PSA Cordillera (National ID Outlet)';
            const address = sessionStorage.getItem('appointmentAddress') || '2nd Floor & 3rd Floor CTLL Building, 141 Abanao Extension Road, Baguio City, 2600';
            const date = sessionStorage.getItem('appointmentDate') || 'Not Selected';
            const time = sessionStorage.getItem('appointmentTime') || 'Not Selected';

            let purposeLabel = "Not Selected";
            if(purposeCode === 'registration') purposeLabel = "Registration";
            else if(purposeCode === 'updating') purposeLabel = "Updating of Demographic Information";
            else if(purposeCode === 'request_id') purposeLabel = "Request for National ID in Paper Form";

            document.getElementById('reviewName').textContent = fullName;
            document.getElementById('reviewEmail').textContent = email;
            document.getElementById('reviewMobile').textContent = mobile;
            document.getElementById('reviewPurpose').textContent = purposeLabel;
            document.getElementById('reviewOutlet').textContent = outlet;
            document.getElementById('reviewAddress').textContent = address;
            document.getElementById('reviewDate').textContent = date;
            document.getElementById('reviewTime').textContent = time;
        });

        function toggleConfirmButton() {
            const checkbox = document.getElementById('consentCheckbox');
            document.getElementById('confirmBtn').disabled = !checkbox.checked;
        }

        function processConfirmation() {
            const firstName = sessionStorage.getItem('firstName') || '';
            const lastName = sessionStorage.getItem('lastName') || '';
            const fullName = (firstName || lastName) ? `${firstName} ${lastName}`.trim() : 'John Doe';

            const email  = sessionStorage.getItem('email') || '';
            const mobile = sessionStorage.getItem('mobileNumber') || sessionStorage.getItem('mobile') || '';

            const purposeCode = sessionStorage.getItem('appointmentPurpose') || 'registration';
            const date = sessionStorage.getItem('appointmentDate') || '';
            const time = sessionStorage.getItem('appointmentTime') || '';
            const outlet = sessionStorage.getItem('appointmentOutlet') || '';
            const address = sessionStorage.getItem('appointmentAddress') || '';

            let purposeLabel = "Registration";
            if(purposeCode === 'updating') purposeLabel = "Updating of Demographic Information";
            if(purposeCode === 'request_id') purposeLabel = "Request for National ID in Paper Form";

            const generatedTrn = Math.floor(1000 + Math.random() * 9000) + '-' + 
                                 Math.floor(1000 + Math.random() * 9000) + '-' + 
                                 Math.floor(1000 + Math.random() * 9000);
            const generatedHash = 'PSA-' + Math.random().toString(36).substring(2, 8).toUpperCase();

            const appointmentPayload = {
                trn: generatedTrn,
                hash: generatedHash,
                name: fullName,
                email: email,
                mobile: mobile,
                purpose: purposeLabel,
                date: date,
                time: time,
                outlet: outlet,
                address: address
            };

            const confirmBtn = document.getElementById('confirmBtn');
            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Saving...';

            // Ipadala ang data sa sariling confirm.php gamit ang POST para pumasok sa database
            fetch('confirm.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(appointmentPayload)
            })
            .then(res => res.json())
            .then(result => {
                if (result.status !== 'success') {
                    confirmBtn.disabled = false;
                    confirmBtn.textContent = 'Confirm Appointment';
                    alert('Could not save your appointment: ' + (result.message || 'Unknown error.'));
                    return;
                }

                // I-update ang UI ng Slip Card lang kapag matagumpay ang pag-save
                document.getElementById('slipTrn').textContent = generatedTrn;
                document.getElementById('slipName').textContent = fullName;
                document.getElementById('slipPurpose').textContent = purposeLabel;
                document.getElementById('slipDate').textContent = date;
                document.getElementById('slipTime').textContent = time;
                document.getElementById('slipOutlet').textContent = outlet;
                document.getElementById('slipAddress').textContent = address;
                document.getElementById('slipHash').textContent = generatedHash;

                document.getElementById('summarySection').style.display = 'none';
                document.getElementById('successSection').style.display = 'block';

                sessionStorage.setItem('lastGeneratedHash', generatedHash);
            })
            .catch(err => {
                confirmBtn.disabled = false;
                confirmBtn.textContent = 'Confirm Appointment';
                alert('Connection error. Please check your internet connection and try again.');
                console.error("Koneksyon Error: ", err);
            });
        }

        function redirectToHome() {
            window.location.href = "national_id_appointment.php";
        }
    </script>
</body>
</html>