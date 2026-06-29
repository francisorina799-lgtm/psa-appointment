<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>National ID Appointment System</title>
    <style>
        /* ── Reset ── */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* ── Base ──
           Real site uses Arial/Helvetica, ~14px base, #333 text */
        body {
            font-family: time new roman, serif;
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
           MAIN CONTENT AREA
        ═══════════════════════════════════════ */
        .main-wrapper {
            flex: 1;
            max-width: 980px;
            width: 100%;
            margin: 30px auto;
            padding: 0 16px;
        }

        .content-card {
            background-color: #fff;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 36px 40px 40px;
        }

        /* ── Intro text ── */
        .welcome-label {
            font-size: 20px;
            color: #555;
            margin-bottom: 4px;
        }

        .page-title {
            font-size: 40px;
            font-weight: bold;
            color: #1a65a4;
            margin-bottom: 14px;
            line-height: 1.25;
        }

        .page-subtitle {
            font-size: 16px;
            color: #555;
            margin-bottom: 28px;
        }

        /* ═══════════════════════════════════════
           STEP ROWS
           Real site: image ~280px wide on left,
           text on right; thin bottom border per row
        ═══════════════════════════════════════ */
        .step-row {
            display: flex;
            gap: 30px;
            padding: 22px 0;
            border-bottom: 1px solid #e8edf2;
            align-items: flex-start;
        }

        .step-row:last-of-type {
            border-bottom: none;
        }

        /* Image wrapper — fixed width, thin border like real site */
        .step-img-wrap {
            flex: 0 0 260px;
            width: 260px;
            border: 1px solid #dde3ea;
            border-radius: 3px;
            overflow: hidden;
            background: #fafbfc;
        }

        .step-img-wrap img {
            width: 100%;
            height: fit-content;
            display: block;
        }

        /* Step text column */
        .step-body {
            flex: 1;
            min-width: 0;
            padding-top: 4px;
        }

        .step-num {
            font-size: 14px;
            font-weight: bold;
            color: #1a65a4;
            margin-bottom: 8px;
        }

        /* English instruction — slightly larger, normal weight */
        .step-en {
            font-size: 14px;
            color: #222;
            margin-bottom: 10px;
            line-height: 1.55;
        }

        /* Filipino translation — italic, muted */
        .step-tl {
            font-size: 13px;
            font-style: italic;
            color: #666;
            line-height: 1.55;
        }

        /* ═══════════════════════════════════════
           BOOK APPOINTMENT BUTTON
        ═══════════════════════════════════════ */
        .btn-wrap {
            text-align: center;
            margin-top: 32px;
        }

        .book-btn {
            display: inline-block;
            background-color: #1a65a4;
            color: #fff;
            font-family: "Times New Roman", serif;
            font-size: 15px;
            font-weight: bold;
            padding: 11px 44px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.18s;
            letter-spacing: 0.2px;
        }

        .book-btn:hover {
            background-color: #144f82;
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
            .step-row { flex-direction: column; gap: 16px; }
            .step-img-wrap { flex: none; width: 100%; max-width: 100%; }
            .footer-inner { grid-template-columns: 1fr; gap: 30px; }
            .page-title { font-size: 22px; }
        }

        @media (max-width: 520px) {
            .header { padding: 12px 4%; }
            .search-input { width: 160px; }
            .logo-img { height: 48px; }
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

<!-- ═══════════════ MAIN ═══════════════ -->
<main class="main-wrapper">
    <div class="content-card">

        <p class="welcome-label">Welcome to the</p>
        <h1 class="page-title">National ID Registration &amp; Management<br>Appointment System</h1>
        <p class="page-subtitle">Here are the steps in setting an appointment with PSA National ID Registration Centers.</p>

        <!-- Step 1 -->
        <div class="step-row">
            <div class="step-img-wrap">
                <img src="privacy notice.png" alt="Step 1 – Privacy Notice">
            </div>
            <div class="step-body">
                <div class="step-num">Step 1:</div>
                <p class="step-en">Read and understand the Steps, Privacy Notice, and Important Reminders.</p>
                <p class="step-tl">Basahin at unawain ang mga Hakbang, Privacy Notice, at Mahahalagang Paalala.</p>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="step-row">
            <div class="step-img-wrap">
                <img src="select purpose.png" alt="Step 2 – Select Purpose">
            </div>
            <div class="step-body">
                <div class="step-num">Step 2:</div>
                <p class="step-en">Select the type of National ID transaction (First-time registration, Updating of Demographic Information, or Request for National ID in paper form).</p>
                <p class="step-tl">Piliin ang uri ng transaksyon para sa National ID (Unang rehistro, Pagbabago ng Demographic Information, o Paghiling para sa National ID sa paper form).</p>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="step-row">
            <div class="step-img-wrap">
                <img src="outlet.png" alt="Step 3 – Select Outlet">
            </div>
            <div class="step-body">
                <div class="step-num">Step 3:</div>
                <p class="step-en">Select the PSA National ID Registration Center for your appointment. Read and understand the Important Reminders.</p>
                <p class="step-tl">Piliin ang PSA National ID Registration Center para sa iyong appointment. Basahin at unawain ang mga Mahahalagang Paalala.</p>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="step-row">
            <div class="step-img-wrap">
                <img src="step4.png" alt="Step 4 – Applicant Information">
            </div>
            <div class="step-body">
                <div class="step-num">Step 4:</div>
                <p class="step-en">For Registrant/Applicant Information, provide the complete name, active email address, and mobile number. The system will send a One-Time-Pin at the indicated email address.</p>
                <p class="step-tl">Para sa impormasyon ng Magpaparehistro/Aplikante, ibigay ang kumpletong pangalan, active na email address, at mobile number. Ang system ay magpapadala ng One-Time-Pin sa ibinigay na email address.</p>
            </div>
        </div>

        <!-- Step 5 -->
        <div class="step-row">
            <div class="step-img-wrap">
                <img src="otp.png" alt="Step 5 – Verify OTP">
            </div>
            <div class="step-body">
                <div class="step-num">Step 5:</div>
                <p class="step-en">Verify the One-Time-Pin.</p>
                <p class="step-tl">I-verify ang One-Time-Pin.</p>
            </div>
        </div>

        <!-- Step 6 -->
        <div class="step-row">
            <div class="step-img-wrap">
                <img src="step7.png" alt="Step 6 – Select Date and Time">
            </div>
            <div class="step-body">
                <div class="step-num">Step 6:</div>
                <p class="step-en">Select the date and time of the appointment.</p>
                <p class="step-tl">Piliin ang araw at oras ng appointment.</p>
            </div>
        </div>

        <!-- Step 7 -->
        <div class="step-row">
            <div class="step-img-wrap">
                <img src="step8.png" alt="Step 7 – Review and Confirm">
            </div>
            <div class="step-body">
                <div class="step-num">Step 7:</div>
                <p class="step-en">Review and confirm the details of the appointment. A copy of the appointment slip will be sent to the registrant's email address.</p>
                <p class="step-tl">Suriin at kumpirmahin ang mga detalye ng appointment. Ang kopya ng appointment slip ay ipapadala sa email address ng aplikante.</p>
            </div>
        </div>

        <!-- Step 8 -->
        <div class="step-row">
            <div class="step-img-wrap">
                <img src="step9.png" alt="Step 8 – Visit Registration Center">
            </div>
            <div class="step-body">
                <div class="step-num">Step 8:</div>
                <p class="step-en">Be at the Registration Center a few minutes earlier. Ensure the completeness of requirements such as supporting valid IDs or alternative documents.</p>
                <p class="step-tl">Pumunta sa Registration Center ng mas maaga ng ilang minuto. Tiyaking kumpleto ang mga requirements tulad ng mga valid ID o iba pang dokumento.</p>
            </div>
        </div>

        <!-- CTA Button -->
        <div class="btn-wrap">
            <a href="privacy-notice.php" class="book-btn">Book Appointment</a>
        </div>

    </div>
</main>

<!-- ═══════════════ FOOTER ═══════════════ -->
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

</body>
</html>