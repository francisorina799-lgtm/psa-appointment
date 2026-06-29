<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSA National ID Appointment System - Choose Slot</title>
    <style>
        /* Base Styles matching the portal layout */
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


        /* Main Form Area Wrapper */
        .main-container {
            flex: 1;
            max-width: 900px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
        }

        .content-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 40px;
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
            margin-bottom: 22px;
        }

        /* Top Alert Notice Box */
        .info-alert {
            border: 1px solid #bcdcf4;
            border-left: 4px solid #1a65a4;
            border-radius: 4px;
            padding: 14px 18px;
            margin-bottom: 28px;
            font-size: 14.5px;
            font-weight: bold;
            color: #1a65a4;
            background-color: #f0f8ff;
        }

        /* Step indicator pills */
        .step-pills {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 26px;
            font-size: 13px;
            font-weight: bold;
        }

        .step-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #94a3b8;
        }

        .step-pill.active {
            color: #1a65a4;
        }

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

        /* --- Calendar Component Area --- */
        .calendar-section {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 28px;
            background-color: #fff;
        }

        .calendar-section-title {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            margin-bottom: 14px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 17px;
            font-weight: bold;
            color: #222;
            margin-bottom: 18px;
            padding: 0 6px;
        }

        .calendar-arrow {
            cursor: pointer;
            color: #1a65a4;
            font-weight: bold;
            font-size: 20px;
            user-select: none;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background-color 0.15s;
        }

        .calendar-arrow:hover {
            background-color: #eaf2fa;
        }

        .calendar-arrow.disabled {
            color: #cbd5e1;
            cursor: not-allowed;
        }

        .calendar-arrow.disabled:hover {
            background-color: transparent;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            text-align: center;
        }

        .day-name {
            font-size: 12px;
            font-weight: bold;
            color: #64748b;
            padding-bottom: 8px;
            text-transform: uppercase;
        }

        .day-cell {
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 12px 0;
            font-size: 14px;
            color: #cbd5e1;
            background-color: #fff;
            cursor: not-allowed;
            position: relative;
        }

        .day-cell.blank {
            border-color: transparent;
            background-color: transparent;
        }

        .day-cell.past {
            color: #e2e8f0;
        }

        /* Active Selectable Days */
        .day-cell.available {
            color: #334155;
            cursor: pointer;
            background-color: #e0f2fe;
            border-color: #bae6fd;
            font-weight: bold;
            transition: background-color 0.15s, transform 0.1s;
        }

        .day-cell.available:hover {
            background-color: #bae6fd;
        }

        .day-cell.full {
            color: #94a3b8;
            background-color: #f1f5f9;
            cursor: not-allowed;
            text-decoration: line-through;
        }

        /* Today marker */
        .day-cell.today:not(.selected)::after {
            content: "";
            position: absolute;
            bottom: 5px;
            left: 50%;
            transform: translateX(-50%);
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background-color: #1a65a4;
        }

        /* Currently Selected Date Box */
        .day-cell.selected {
            background-color: #1a65a4;
            color: white !important;
            font-weight: bold;
            border-color: #1a65a4;
            box-shadow: 0 2px 6px rgba(26, 101, 164, 0.35);
        }

        .calendar-legend {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            font-size: 12px;
            color: #64748b;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .legend-swatch {
            width: 12px;
            height: 12px;
            border-radius: 3px;
            display: inline-block;
        }

        .legend-swatch.available { background-color: #e0f2fe; border: 1px solid #bae6fd; }
        .legend-swatch.full { background-color: #f1f5f9; border: 1px solid #e2e8f0; }
        .legend-swatch.selected { background-color: #1a65a4; }
        .legend-swatch.holiday { background-color: #fef9c3; border: 1px solid #fde047; }

        /* Holiday badge inside calendar cell */
        .day-cell {
            position: relative;
        }

        .holiday-badge {
            position: absolute;
            top: 3px;
            right: 4px;
            font-size: 8px;
            font-weight: bold;
            color: #92400e;
            background-color: #fde68a;
            border-radius: 3px;
            padding: 1px 3px;
            line-height: 1.2;
            letter-spacing: 0;
        }

        .day-cell.holiday {
            background-color: #fef9c3;
            border-color: #fde047;
        }

        .day-cell.holiday:hover {
            background-color: #fef08a;
        }

        .day-cell.holiday.selected {
            background-color: #1a65a4;
            border-color: #1a65a4;
        }

        .day-cell.holiday.selected .holiday-badge {
            background-color: rgba(255,255,255,0.25);
            color: #fff;
        }

        /* --- Outlet and Time Slot Table Section --- */
        .outlet-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #cbd5e1;
            border-bottom: none;
            border-radius: 6px 6px 0 0;
            padding: 14px 18px;
            background-color: #f8fafc;
            font-size: 15.5px;
            font-weight: bold;
            color: #334155;
            flex-wrap: wrap;
            gap: 10px;
        }

        .change-outlet-btn {
            background-color: #1a65a4;
            color: white;
            border: none;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
        }

        .change-outlet-btn:hover {
            background-color: #144f82;
        }

        .slots-section-title {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            margin-bottom: 14px;
        }

        /* Locked placeholder shown until a date is selected */
        .slots-locked {
            border: 1px dashed #cbd5e1;
            border-radius: 0 0 6px 6px;
            padding: 40px 20px;
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
            background-color: #fbfcfd;
        }

        .slots-locked-icon {
            font-size: 28px;
            margin-bottom: 10px;
            display: block;
        }

        /* Time Slots Table */
        .slots-table-wrap {
            border: 1px solid #cbd5e1;
            border-top: none;
            border-radius: 0 0 6px 6px;
            overflow: hidden;
        }

        .slots-table {
            width: 100%;
            border-collapse: collapse;
        }

        .slots-table th {
            background-color: #eaf2fa;
            color: #1a65a4;
            font-weight: bold;
            padding: 12px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid #cbd5e1;
            text-align: center;
        }

        .slots-table td {
            border-bottom: 1px solid #eef2f6;
            padding: 13px 10px;
            text-align: center;
            font-size: 15px;
            font-weight: bold;
        }

        .slots-table tbody tr:last-child td {
            border-bottom: none;
        }

        .slot-date-header td {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 13px;
            padding: 9px;
            border-bottom: 1px solid #cbd5e1;
        }

        /* Gray Full Rows */
        .row-full {
            background-color: #f8fafc;
            color: #94a3b8;
        }

        /* Available Selectable Row */
        .row-available {
            background-color: #fff;
            color: #334155;
            cursor: pointer;
            transition: background-color 0.12s;
        }

        .row-available:hover {
            background-color: #f0fdf4;
        }

        .row-available.row-selected {
            background-color: #dbeafe !important;
            box-shadow: inset 3px 0 0 #1a65a4;
        }

        .status-full {
            font-style: italic;
        }

        .status-open {
            color: #16a34a;
        }

        .slot-progress-track {
            width: 100%;
            max-width: 110px;
            height: 6px;
            background-color: #e2e8f0;
            border-radius: 3px;
            margin: 6px auto 0 auto;
            overflow: hidden;
        }

        .slot-progress-fill {
            height: 100%;
            background-color: #1a65a4;
            border-radius: 3px;
        }

        .row-full .slot-progress-fill {
            background-color: #94a3b8;
        }

        .no-slots-msg {
            text-align: center;
            padding: 30px 20px;
            color: #64748b;
            font-style: italic;
            font-size: 14.5px;
        }

        /* Selected schedule summary */
        .schedule-summary {
            display: none;
            align-items: center;
            gap: 12px;
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 6px;
            padding: 14px 18px;
            margin-top: 22px;
            font-size: 14.5px;
            color: #166534;
        }

        .schedule-summary.active {
            display: flex;
        }

        .schedule-summary-icon {
            font-size: 20px;
        }

        /* Form Actions Navigation Panel */
        .btn-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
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

        .back-btn:hover {
            background-color: #cbd5e1;
        }

        .next-btn {
            background-color: #1a65a4;
            color: white;
        }

        .next-btn:hover {
            background-color: #144f82;
        }

        .next-btn:disabled,
        .next-btn.is-disabled {
            background-color: #cbd5e1;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .next-btn:disabled:hover,
        .next-btn.is-disabled:hover {
            background-color: #cbd5e1;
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

        /* ═══════════════════════════════════════
           RESPONSIVE
        ═══════════════════════════════════════ */
        @media (max-width: 800px) {
            .content-card { padding: 24px 20px 28px; }
            .footer-columns { grid-template-columns: 1fr; gap: 30px; }
            .main-container { margin: 24px auto; }
            .calendar-section { padding: 14px; }
            .day-cell { padding: 9px 0; font-size: 13px; }
            .slots-table th, .slots-table td { padding: 9px 6px; font-size: 13px; }
            .outlet-bar { font-size: 14px; }
        }

        @media (max-width: 520px) {
            .header { padding: 12px 4%; }
            .search-input { width: 160px; }
            .logo-img { height: 48px; }
            .btn-container { flex-direction: column-reverse; gap: 12px; }
            .nav-btn { width: 100%; }
            .calendar-grid { gap: 4px; }
            .day-cell { padding: 7px 0; font-size: 12px; border-radius: 3px; }
            .calendar-legend { gap: 10px; font-size: 11px; }
            .slots-table th:nth-child(3), .slots-table td:nth-child(3) { display: none; }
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

            <h1 class="page-title">Choose Your Appointment Slot</h1>
            <p class="page-subtitle">Select an available date, then pick an open time slot at your chosen outlet.</p>

            <div class="step-pills">
                <div class="step-pill done"><span class="step-pill-num">✓</span> Contact Info</div>
                <div class="step-pill-divider"></div>
                <div class="step-pill active"><span class="step-pill-num">2</span> Date &amp; Time</div>
                <div class="step-pill-divider"></div>
                <div class="step-pill"><span class="step-pill-num">3</span> Confirm</div>
            </div>

            <div class="info-alert" id="infoAlert">
                Please select your preferred date first, then choose an available time slot below.
                <span id="hoursNote" style="display:none;"> — <span id="hoursNoteText"></span></span>
            </div>

            <div class="calendar-section">
                <div class="calendar-section-title">Step A — Select a Date</div>
                <div class="calendar-header">
                    <span class="calendar-arrow" id="prevMonthBtn">‹</span>
                    <span id="calendarMonthLabel">June 2026</span>
                    <span class="calendar-arrow" id="nextMonthBtn">›</span>
                </div>

                <div class="calendar-grid" id="calendarGrid">
                    <div class="day-name">Sun</div>
                    <div class="day-name">Mon</div>
                    <div class="day-name">Tue</div>
                    <div class="day-name">Wed</div>
                    <div class="day-name">Thu</div>
                    <div class="day-name">Fri</div>
                    <div class="day-name">Sat</div>
                    <!-- Ang mga day-cell ay i-generate ng JavaScript -->
                </div>

                <div class="calendar-legend">
                    <div class="legend-item"><span class="legend-swatch available"></span> Available</div>
                    <div class="legend-item"><span class="legend-swatch holiday"></span> Holiday (8AM–5PM)</div>
                    <div class="legend-item"><span class="legend-swatch full"></span> Fully booked</div>
                    <div class="legend-item"><span class="legend-swatch selected"></span> Selected</div>
                </div>
            </div>

            <div class="outlet-bar">
                <span id="outletNameLabel">Baguio City - PSA Cordillera (National ID Outlet)</span>
                <button type="button" class="change-outlet-btn" onclick="window.location.href='choose-outlet.php'">Change Outlet</button>
            </div>

            <div id="slotsLocked" class="slots-locked">
                <span class="slots-locked-icon">🗓️</span>
                Please select a date above to view available time slots.
            </div>

            <div id="slotsTableWrap" class="slots-table-wrap" style="display: none;">
                <table class="slots-table">
                    <thead>
                        <tr>
                            <th style="width: 34%;">Time</th>
                            <th style="width: 33%;">Available Slots</th>
                            <th style="width: 33%;">In Percentage</th>
                        </tr>
                    </thead>
                    <tbody id="slotsTableBody">
                        <!-- Ang mga row ay i-generate ng JavaScript base sa napiling date -->
                    </tbody>
                </table>
            </div>

            <div class="schedule-summary" id="scheduleSummary">
                <span class="schedule-summary-icon">✅</span>
                <span id="scheduleSummaryText">Selected schedule appears here.</span>
            </div>

            <div class="btn-container">
                <a href="contact-information.php" class="nav-btn back-btn">Back</a>
                <button type="button" class="nav-btn next-btn is-disabled" id="nextBtn" onclick="handleFormNext()" disabled>Next</button>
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
        /* =====================================================
           CONFIGURATION
           Walang hardcoded specific dates — palaging kinukuha
           ang totoong "ngayon" (real device/server date), kaya
           gumagana ito magpakailanman, anumang araw mo ito buksan.
           ===================================================== */
        const MONTH_NAMES = ["January", "February", "March", "April", "May", "June",
                              "July", "August", "September", "October", "November", "December"];
        const DAYS_AHEAD_BOOKABLE = 60;     // gaano karaming araw pasulong ang maaaring i-book
        const MAX_SLOTS_PER_HOUR = 50;      // limit: 50 katao kada 1-oras na slot (max appointments per hour)
        const OUTLET_NAME = "Baguio City - PSA Cordillera (National ID Outlet)";

        /* =====================================================
           PHILIPPINE HOLIDAYS (Regular + Special Non-Working)
           Format: "MM-DD" para gumagana sa kahit anong taon.
           Dagdagan o baguhin ang listahan ayon sa opisyal na
           proklamasyon ng gobyerno bawat taon.
           ===================================================== */
        const PH_HOLIDAYS = new Set([
            "01-01", // New Year's Day
            "02-25", // EDSA People Power Revolution Anniversary (Special)
            "04-09", // Araw ng Kagitingan (Bataan Day)
            // Maundy Thursday & Good Friday — nag-iiba taon-taon; idagdag manually
            "05-01", // Labor Day
            "06-12", // Independence Day
            "08-25", // National Heroes Day (last Mon of Aug — approx)
            "10-31", // Additional Special Non-Working Day (Halloween eve)
            "11-01", // All Saints' Day
            "11-02", // All Souls' Day (Special)
            "11-30", // Bonifacio Day
            "12-08", // Feast of the Immaculate Conception (Special)
            "12-24", // Christmas Eve (Special Non-Working)
            "12-25", // Christmas Day
            "12-30", // Rizal Day
            "12-31", // New Year's Eve (Special Non-Working)
        ]);

        /* Suriin kung holiday ang isang petsa */
        function isHoliday(dateObj) {
            const mm = String(dateObj.getMonth() + 1).padStart(2, "0");
            const dd = String(dateObj.getDate()).padStart(2, "0");
            return PH_HOLIDAYS.has(`${mm}-${dd}`);
        }

        /* Ibalik ang tamang oras ng operasyon:
           - Holiday → 8:00 AM to 5:00 PM (CLOSING last slot starts at 4PM, office closes 5PM)
           - Regular  → 7:00 AM to 6:00 PM (last slot starts at 5PM, office closes 6PM)
           Returns { openHour, closeHour } where closeHour is EXCLUSIVE (last slot = closeHour - 1) */
        function getOfficeHours(dateObj) {
            if (isHoliday(dateObj)) {
                // Holiday: 8AM–5PM → slots: 8AM, 9AM, 10AM, 11AM, 12PM, 1PM, 2PM, 3PM, 4PM
                return { openHour: 8, closeHour: 17 };
            } else {
                // Regular: 7AM–6PM → slots: 7AM, 8AM, ..., 5PM
                return { openHour: 7, closeHour: 18 };
            }
        }

        const TODAY = new Date();
        TODAY.setHours(0, 0, 0, 0);

        // Calendar palaging nagsisimula sa buwan ng "ngayon"
        let CALENDAR_YEAR = TODAY.getFullYear();
        let CALENDAR_MONTH = TODAY.getMonth();

        let selectedDateKey = null;
        let selectedTime = null;

        /* Helper: gumawa ng "YYYY-MM-DD" key galing sa year/month/day */
        function buildDateKey(year, monthIndex, day) {
            const mm = String(monthIndex + 1).padStart(2, "0");
            const dd = String(day).padStart(2, "0");
            return `${year}-${mm}-${dd}`;
        }

        function parseDateKey(dateKey) {
            const [y, m, d] = dateKey.split("-").map(Number);
            return new Date(y, m - 1, d);
        }

        /* Helper: human-readable na petsa, hal. "Tuesday, Jun 23, 2026" */
        function formatDateDisplay(dateObj) {
            return dateObj.toLocaleDateString("en-US", {
                weekday: "long", month: "short", day: "numeric", year: "numeric"
            });
        }

        /* Kunin ang bilang ng totoong naka-book na appointments para sa
           partikular na date+hour mula sa DATABASE (via get_booked_counts.php),
           hindi mula sa localStorage. Ito ang TOTOONG source of truth na
           ginagamit din ng confirm.php (server-side 50-slot check) at ng
           guard-dashboard.php — kaya tumutugma ang availability na ipinapakita
           dito sa totoong sine-check ng confirm.php bago payagan ang pag-book.

           BOOKED_COUNTS ay pinupuno ng loadBookedCounts() bago tumawag sa
           renderCalendar()/renderTimeSlots(); kung wala pang data (hindi pa
           na-load, o nabigo ang request), default sa 0 — ipapakita ng
           confirm.php pa rin ang totoong error kung puno na pala ang slot. */
        let BOOKED_COUNTS = {};

        async function loadBookedCounts() {
            try {
                const res = await fetch('get_booked_counts.php');
                const json = await res.json();
                if (json.status === 'success' && json.counts) {
                    BOOKED_COUNTS = json.counts;
                }
            } catch (err) {
                console.error('Failed to load booked counts:', err);
                // Keep whatever was already cached; slots will just show
                // optimistic availability until the next successful refresh.
            }
        }

        function getBookedCount(dateKey, timeLabel) {
            const match = (timeLabel || '').match(/^(\d{1,2}):(\d{2})\s*(AM|PM)$/i);
            if (!match) return 0;
            let h = +match[1];
            const ap = match[3].toUpperCase();
            if (ap === 'PM' && h !== 12) h += 12;
            if (ap === 'AM' && h === 12) h = 0;
            const hourKey = String(h).padStart(2, '0');
            return BOOKED_COUNTS[`${dateKey}|${hourKey}`] || 0;
        }

        /* Buuin ang listahan ng time slots base sa petsa at uri ng araw.
           - Holiday → 8AM–5PM (9 slots)
           - Regular  → 7AM–6PM (11 slots)
           Max 50 appointments bawat oras — binibilang base sa ACTUAL na
           naka-book na sa DATABASE (BOOKED_COUNTS, mula sa
           get_booked_counts.php), para tumugma ang ipinapakitang
           availability sa totoong sine-check ng confirm.php bago
           payagan ang pag-book. */
        function getTimeSlotsForDate(dateKey) {
            const dateObj = parseDateKey(dateKey);
            const dayOfWeek = dateObj.getDay(); // 0 = Sunday, 6 = Saturday

            // Walang appointment sa Linggo
            if (dayOfWeek === 0) {
                return [];
            }

            const { openHour, closeHour } = getOfficeHours(dateObj);
            const slots = [];

            for (let hour = openHour; hour < closeHour; hour++) {
                const label = formatHourLabel(hour);
                const occupied = getBookedCount(dateKey, label);
                const available = Math.max(0, MAX_SLOTS_PER_HOUR - occupied);

                slots.push({
                    time: label,
                    slots: available,
                    maxSlots: MAX_SLOTS_PER_HOUR
                });
            }
            return slots;
        }

        function formatHourLabel(hour24) {
            const period = hour24 < 12 ? "AM" : "PM";
            let hour12 = hour24 % 12;
            if (hour12 === 0) hour12 = 12;
            return `${String(hour12).padStart(2, "0")}:00 ${period}`;
        }

        /* Isang petsa ay "available" lang kung: hindi nakaraan, sa loob ng
           DAYS_AHEAD_BOOKABLE na bintana, at may kahit isang open slot. */
        function isDateBookable(dateObj) {
            if (dateObj < TODAY) return false;

            const maxDate = new Date(TODAY);
            maxDate.setDate(maxDate.getDate() + DAYS_AHEAD_BOOKABLE);
            if (dateObj > maxDate) return false;

            const dateKey = buildDateKey(dateObj.getFullYear(), dateObj.getMonth(), dateObj.getDate());
            const slots = getTimeSlotsForDate(dateKey);
            if (slots.length === 0) return false;

            return slots.some(s => s.slots > 0);
        }

        function isDateFullyBooked(dateObj) {
            const dateKey = buildDateKey(dateObj.getFullYear(), dateObj.getMonth(), dateObj.getDate());
            const slots = getTimeSlotsForDate(dateKey);
            return slots.length > 0 && slots.every(s => s.slots <= 0);
        }

        /* I-render ang buong calendar grid base sa CALENDAR_YEAR / CALENDAR_MONTH */
        function renderCalendar() {
            const grid = document.getElementById("calendarGrid");

            const dayNameEls = grid.querySelectorAll(".day-name");
            grid.innerHTML = "";
            dayNameEls.forEach(el => grid.appendChild(el));

            document.getElementById("calendarMonthLabel").textContent =
                `${MONTH_NAMES[CALENDAR_MONTH]} ${CALENDAR_YEAR}`;

            const firstDayOfMonth = new Date(CALENDAR_YEAR, CALENDAR_MONTH, 1).getDay();
            const totalDaysInMonth = new Date(CALENDAR_YEAR, CALENDAR_MONTH + 1, 0).getDate();

            for (let i = 0; i < firstDayOfMonth; i++) {
                const blank = document.createElement("div");
                blank.className = "day-cell blank";
                grid.appendChild(blank);
            }

            for (let day = 1; day <= totalDaysInMonth; day++) {
                const dateObj = new Date(CALENDAR_YEAR, CALENDAR_MONTH, day);
                const dateKey = buildDateKey(CALENDAR_YEAR, CALENDAR_MONTH, day);
                const cell = document.createElement("div");
                cell.className = "day-cell";

                // Numero ng araw
                const dayNum = document.createElement("span");
                dayNum.textContent = day;
                cell.appendChild(dayNum);

                const isPast = dateObj < TODAY;
                const isToday = dateObj.getTime() === TODAY.getTime();
                const bookable = isDateBookable(dateObj);
                const fullyBooked = !bookable && !isPast && isDateFullyBooked(dateObj);
                const holiday = !isPast && isHoliday(dateObj);

                // Lagyan ng "H" badge kung holiday at hindi nakaraan
                if (holiday) {
                    const badge = document.createElement("span");
                    badge.className = "holiday-badge";
                    badge.title = "Holiday — 8AM to 5PM";
                    badge.textContent = "H";
                    cell.appendChild(badge);
                }

                if (isPast) {
                    cell.classList.add("past");
                } else if (bookable) {
                    cell.classList.add("available");
                    if (holiday) cell.classList.add("holiday");
                    cell.addEventListener("click", function () {
                        selectDate(dateKey);
                    });
                } else if (fullyBooked) {
                    cell.classList.add("full");
                    cell.title = "Fully booked";
                }

                if (isToday) {
                    cell.classList.add("today");
                }

                if (dateKey === selectedDateKey) {
                    cell.classList.add("selected");
                }

                grid.appendChild(cell);
            }

            updateMonthArrowsState();
        }

        /* Hindi puwedeng bumalik sa buwan bago ang kasalukuyang buwan */
        function updateMonthArrowsState() {
            const prevBtn = document.getElementById("prevMonthBtn");
            const isAtCurrentMonth = (CALENDAR_YEAR === TODAY.getFullYear() && CALENDAR_MONTH === TODAY.getMonth());
            prevBtn.classList.toggle("disabled", isAtCurrentMonth);
        }

        function goToPrevMonth() {
            if (CALENDAR_YEAR === TODAY.getFullYear() && CALENDAR_MONTH === TODAY.getMonth()) {
                return; // hindi puwedeng lumagpas sa kasalukuyang buwan pabalik
            }
            CALENDAR_MONTH--;
            if (CALENDAR_MONTH < 0) {
                CALENDAR_MONTH = 11;
                CALENDAR_YEAR--;
            }
            renderCalendar();
            loadBookedCounts().then(renderCalendar);
        }

        function goToNextMonth() {
            CALENDAR_MONTH++;
            if (CALENDAR_MONTH > 11) {
                CALENDAR_MONTH = 0;
                CALENDAR_YEAR++;
            }
            renderCalendar();
            loadBookedCounts().then(renderCalendar);
        }

        /* Tatawagin kapag may na-click na available date sa calendar */
        function selectDate(dateKey) {
            selectedDateKey = dateKey;
            selectedTime = null; // i-reset ang napiling oras dahil bagong petsa na
            renderCalendar();
            renderTimeSlots();
            updateNextButtonState();
            updateScheduleSummary();

            // Ipakita ang office hours para sa napiling petsa
            const dateObj = parseDateKey(dateKey);
            const { openHour, closeHour } = getOfficeHours(dateObj);
            const openLabel = formatHourLabel(openHour);
            const closeLabel = formatHourLabel(closeHour);
            const hoursNote = document.getElementById("hoursNote");
            const hoursNoteText = document.getElementById("hoursNoteText");
            const isHol = isHoliday(dateObj);
            hoursNoteText.textContent = isHol
                ? `Holiday schedule: ${openLabel} – ${closeLabel}`
                : `Regular schedule: ${openLabel} – ${closeLabel}`;
            hoursNote.style.display = "inline";
        }

        /* I-render ang time slots table o ang locked placeholder */
        function renderTimeSlots() {
            const lockedEl = document.getElementById("slotsLocked");
            const tableWrapEl = document.getElementById("slotsTableWrap");
            const tbody = document.getElementById("slotsTableBody");

            if (!selectedDateKey) {
                lockedEl.style.display = "block";
                tableWrapEl.style.display = "none";
                return;
            }

            lockedEl.style.display = "none";
            tableWrapEl.style.display = "block";
            tbody.innerHTML = "";

            const dateObj = parseDateKey(selectedDateKey);
            const displayDate = formatDateDisplay(dateObj);

            const headerRow = document.createElement("tr");
            headerRow.className = "slot-date-header";
            const headerCell = document.createElement("td");
            headerCell.colSpan = 3;
            headerCell.textContent = displayDate;
            headerRow.appendChild(headerCell);
            tbody.appendChild(headerRow);

            const slots = getTimeSlotsForDate(selectedDateKey);

            if (slots.length === 0) {
                const emptyRow = document.createElement("tr");
                const emptyCell = document.createElement("td");
                emptyCell.colSpan = 3;
                emptyCell.className = "no-slots-msg";
                emptyCell.textContent = "No time slots available for this date.";
                emptyRow.appendChild(emptyCell);
                tbody.appendChild(emptyRow);
                return;
            }

            slots.forEach(function (slot) {
                const row = document.createElement("tr");
                const percentAvailable = Math.round((slot.slots / slot.maxSlots) * 100);
                const isFull = slot.slots <= 0;

                row.className = isFull ? "row-full" : "row-available";

                const timeCell = document.createElement("td");
                timeCell.textContent = slot.time;

                const slotsCell = document.createElement("td");
                if (isFull) {
                    slotsCell.className = "status-full";
                    slotsCell.textContent = "Full (0 / " + slot.maxSlots + ")";
                } else {
                    slotsCell.className = "status-open";
                    slotsCell.textContent = `${slot.slots} / ${slot.maxSlots} Slots Available`;
                }

                const percentCell = document.createElement("td");
                const percentText = document.createElement("div");
                percentText.textContent = `${percentAvailable}% Available`;
                const progressTrack = document.createElement("div");
                progressTrack.className = "slot-progress-track";
                const progressFill = document.createElement("div");
                progressFill.className = "slot-progress-fill";
                progressFill.style.width = percentAvailable + "%";
                progressTrack.appendChild(progressFill);
                percentCell.appendChild(percentText);
                percentCell.appendChild(progressTrack);

                row.appendChild(timeCell);
                row.appendChild(slotsCell);
                row.appendChild(percentCell);

                if (!isFull) {
                    row.addEventListener("click", function () {
                        selectTableRow(row, slot.time);
                    });

                    if (selectedTime === slot.time) {
                        row.classList.add("row-selected");
                    }
                }

                tbody.appendChild(row);
            });
        }

        /* Tatawagin kapag may na-click na available time slot row */
        function selectTableRow(rowElement, timeValue) {
            const items = document.querySelectorAll(".row-available");
            items.forEach(el => el.classList.remove("row-selected"));

            rowElement.classList.add("row-selected");
            selectedTime = timeValue;
            updateNextButtonState();
            updateScheduleSummary();
        }

        /* I-enable ang Next button lang kung kompleto na ang date AT time */
        function updateNextButtonState() {
            const nextBtn = document.getElementById("nextBtn");
            const canProceed = Boolean(selectedDateKey) && Boolean(selectedTime);
            nextBtn.disabled = !canProceed;
            nextBtn.classList.toggle("is-disabled", !canProceed);
        }

        /* I-update ang green summary box pagkapili ng date+time */
        function updateScheduleSummary() {
            const summaryEl = document.getElementById("scheduleSummary");
            const textEl = document.getElementById("scheduleSummaryText");

            if (selectedDateKey && selectedTime) {
                const displayDate = formatDateDisplay(parseDateKey(selectedDateKey));
                textEl.textContent = `Selected schedule: ${displayDate} at ${selectedTime}`;
                summaryEl.classList.add("active");
            } else {
                summaryEl.classList.remove("active");
            }
        }

        /* Validation bago tumuloy sa susunod na page */
        function handleFormNext() {
            if (!selectedDateKey) {
                alert("Please select a date to proceed.");
                return;
            }
            if (!selectedTime) {
                alert("Please select an available time slot to proceed.");
                return;
            }

            try {
                sessionStorage.setItem("appointmentDate", selectedDateKey);
                sessionStorage.setItem("appointmentTime", selectedTime);
                sessionStorage.setItem("appointmentOutlet", OUTLET_NAME);
            } catch (err) {
                // Ignore kung hindi available ang sessionStorage
            }

            window.location.href = "confirm.php";
        }

        document.getElementById("prevMonthBtn").addEventListener("click", goToPrevMonth);
        document.getElementById("nextMonthBtn").addEventListener("click", goToNextMonth);
        document.getElementById("outletNameLabel").textContent = OUTLET_NAME;

        // Unang pag-render kapag na-load ang page: kunin muna ang totoong
        // booked counts mula sa database bago i-render ang calendar/slots,
        // para tama agad ang availability sa unang tingin (hindi laging "50/50").
        loadBookedCounts().then(function () {
            renderCalendar();
            renderTimeSlots();
            updateNextButtonState();
        });

        // I-refresh ang counts paminsan-minsan habang nasa page ang user,
        // para hindi laon ang ipinapakitang availability kung may ibang
        // applicant na nag-book habang bukas ang page na ito.
        setInterval(function () {
            loadBookedCounts().then(function () {
                renderCalendar();
                renderTimeSlots();
            });
        }, 15000);
    </script>