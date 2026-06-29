<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Notice - National ID Appointment System</title>
    <style>

        /* ── Reset ── */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* ── Base — Arial like real PSA site ── */
        body {
            font-family: ui-serif,Georgia,Cambria,Times New Roman,Times,serif;
            font-size: 14px;
            background-color: #f4f6f9;
            color: #333;
            line-height: 1.8;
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
           MAIN LAYOUT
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

        /* ── Page heading ── */
        .page-title {
            font-size: 22px;
            text-align: center;
            font-weight: bold;
            color: #000000;
            margin-bottom: 14px;
        }

        /* ── Lead paragraph ── */
        .lead-text {
            font-size: 13px;
            color: #000000;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        /* ═══════════════════════════════════════
           PRIVACY SECTIONS
           Each section: bold blue heading + body text
           Thin divider between sections
        ═══════════════════════════════════════ */
        .privacy-section {
            padding: 20px 0;
            border-bottom: 1px solid #e8edf2;
        }

        .privacy-section:last-of-type {
            border-bottom: none;
        }

        .section-title {
            font-size: 15px;
            font-weight: bold;
            color: #1a65a4;
            margin-bottom: 10px;
        }

        .section-body {
            font-size: 14px;
            color: #333;
            line-height: 1.65;
            margin-bottom: 8px;
        }

        .section-body:last-child {
            margin-bottom: 0;
        }

        /* Numbered / bulleted lists inside sections */
        .section-list {
            margin: 8px 0 8px 22px;
            font-size: 14px;
            color: #333;
            line-height: 1.7;
        }

        .section-list li {
            margin-bottom: 4px;
        }

        /* Link style inside content */
        .section-body a,
        .section-list a {
            color: #1a65a4;
            text-decoration: underline;
        }

        /* ── Important Reminders box ── */
        .reminders-box {
            background-color: #f8fafc;
            border-left: 4px solid #1a65a4;
            border-radius: 0 4px 4px 0;
            padding: 16px 20px;
            margin-top: 6px;
        }

        .reminders-box .section-list {
            margin-left: 18px;
        }

        /* ── Document links area ── */
        .doc-links {
            margin-top: 16px;
            font-size: 13px;
            line-height: 1.8;
        }

        .doc-links a {
            color: #1a65a4;
            text-decoration: underline;
            word-break: break-all;
        }

        /* ═══════════════════════════════════════
           AGREEMENT CHECKBOX BOX
        ═══════════════════════════════════════ */
        .agreement-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 18px 20px;
            margin-top: 28px;
        }

        .checkbox-label {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            cursor: pointer;
        }

        .checkbox-label input[type="checkbox"] {
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            margin-top: 2px;
            cursor: pointer;
            accent-color: #1a65a4;
        }

        .checkbox-text-en {
            font-size: 14px;
            font-weight: bold;
            color: #1e293b;
            line-height: 1.5;
            margin-bottom: 4px;
        }

        .checkbox-text-tl {
            font-size: 13px;
            font-style: italic;
            color: #555;
            line-height: 1.5;
        }

        /* ═══════════════════════════════════════
           NAVIGATION BUTTONS
        ═══════════════════════════════════════ */
        .btn-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .nav-btn {
            display: inline-block;
            padding: 10px 40px;
            font-size: 14px;
            font-weight: bold;
            font-family: Arial, Helvetica, sans-serif;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.18s, opacity 0.18s;
            line-height: 1.4;
        }

        /* Back button */
        .btn-back {
            background-color: #e2e8f0;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .btn-back:hover {
            background-color: #cbd5e1;
        }

        /* Next button — disabled by default until checkbox checked */
        .btn-next {
            background-color: #1a65a4;
            color: #fff;
        }

        .btn-next:hover:not(:disabled) {
            background-color: #144f82;
        }

        .btn-next:disabled {
            background-color: #94a3b8;
            cursor: not-allowed;
            opacity: 0.75;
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

    @media (min-width: 640px) {
    .sm\:pt-16 {
        padding-top: 4rem;
    }
}
@media (min-width: 640px) {
    .sm\:px-10 {
        padding-left: 2.5rem;
        padding-right: 2.5rem;
    }
}
.p-5 {
    padding: 1.25rem;
}
.flex-col {
    flex-direction: column;
}
.flex {
    display: flex;
}
.rounded-lg {
    border-radius: .5rem;
}
.bg-white {
    --tw-bg-opacity: 1;
    background-color: rgba(255, 255, 255, var(--tw-bg-opacity));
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

<!-- ═══════════════════════════════════════
     MAIN CONTENT
════════════════════════════════════════ -->
<main class="main-wrapper">
    <div class="content-card">

        <h1 class="page-title">Privacy Notice</h1>
        <p class="lead-text">
            The Privacy Policy describes the manner PSA process (collect, use, share, retain, and dispose)
            and protect the Personal Data when booking for an appointment through the PSA Appointment System.
        </p>

        <!-- 1. Rights of the Data Subject -->
        <div class="privacy-section">
            <div class="section-title">Rights of the Data Subject</div>
            <p class="section-body">As a Data Subject, the applicant has the right under the Data Privacy Act of 2012.</p>
            <ol class="section-list">
                <li>To be informed about the processing of the supplied data.</li>
                <li>To have the Personal Data corrected if it is inaccurate and to have incomplete Personal Data be completed.</li>
                <li>If the applicant wants to edit the personal information, just use the link in the email to cancel the appointment and book for another one.</li>
                <li>To object the processing of Personal Data.</li>
                <li>To restrict the processing of Personal Data.</li>
                <li>To erase the Personal Data (the "right to be forgotten")</li>
                <li>If the applicant wants to revoke permission, use the cancel link in the email to cancel the appointment.</li>
                <li>To request access to Personal Data and information about how PSA process it.</li>
                <li>To move, copy or transfer the Personal Data ("data portability").</li>
                <li>In relation to automated decision-making, including profiling.</li>
                <li>To understand the period for which the data will be stored.</li>
            </ol>
        </div>

        <!-- 2. Personal Information Collected -->
        <div class="privacy-section">
            <div class="section-title">Personal Information that are Collected</div>
            <p class="section-body">
                The following Personal Data will be collected prior to the scheduling of appointment at the
                preferred Civil Registry System Outlet:
            </p>
            <ol class="section-list">
                <li>Name</li>
                <li>Email Address</li>
                <li>Mobile Number</li>
            </ol>
            <p class="section-body" style="margin-top:10px;">
                Complete name is collected to provide identity in relation to the request to book an appointment.
            </p>
            <p class="section-body">
                The PSA will send an e-mail confirmation of the appointment booking through the e-mail address provided.
            </p>
            <p class="section-body">
                Mobile number is optionally collected and is used for urgent communication or as an alternative contact method.
            </p>
        </div>

        <!-- 3. Collection Method -->
        <div class="privacy-section">
            <div class="section-title">Collection Method</div>
            <p class="section-body">
                The collection of Personal Data begins after the appointee indicated the preferred outlet,
                which then continues to the selection of the date and time of appointment, and concludes at
                the review page before the appointee agrees to the confirmation of the appointment.
            </p>
        </div>

        <!-- 4. Timing of Collection -->
        <div class="privacy-section">
            <div class="section-title">Timing of Collection</div>
            <p class="section-body">
                Client's Personal Data is collected real-time upon accomplishment of the Civil Registration
                Appointment System.
            </p>
        </div>

        <!-- 5. Purposes -->
        <div class="privacy-section">
            <div class="section-title">Purposes of Collected Personal Information</div>
            <p class="section-body">
                All Personal Data collected is necessary to be able to process an application for appointment.
                If any of the above Personal Data is not available, the application will not be processed.
                Any willful misrepresentation of information to be able to secure an appointment will be
                subject to the policies of the Terms and Conditions.
            </p>
            <p class="section-body">
                PSA reserves the right to store the Personal Data if required by the applicable law to which
                we are subject. In such case, PSA will delete your Personal Data once the requirements cease
                to apply.
            </p>
        </div>

        <!-- 6. Storage and Transmission -->
        <div class="privacy-section">
            <div class="section-title">Storage and Transmission of Personal Information</div>
            <p class="section-body">
                The PSA follows best practices on security using the Payment Card Industry Data Security
                Standard ("PCI-DSS") as a baseline but with higher internal standards. Details are further
                outlined below.
            </p>
        </div>

        <!-- 7. Method of Use -->
        <div class="privacy-section">
            <div class="section-title">Method of Use</div>
            <p class="section-body">
                Personal Data will only be used for the application of an appointment schedule at the PSA
                Civil Registry System Outlet. Your Personal Data will not be used for any other purpose than
                what it is intended for. The processing of Personal Data will be done through the Civil
                Registration Appointment System website following information security and data processing
                procedures approved by the PSA.
            </p>
        </div>

        <!-- 8. Location -->
        <div class="privacy-section">
            <div class="section-title">Location of Personal Information</div>
            <p class="section-body">
                Personal Data is stored in a secured database inside of the PSA Complex that is
                password-protected and secured by behind a firewall.
            </p>
            <p class="section-body">
                An external service provider is contracted to maintain and update the appointment system.
                The supplied data is also accessible to this service provider but only for the purposes of
                operating the appointment system.
            </p>
            <p class="section-body">The collected data will not be used nor disclosed to any other party.</p>
        </div>

        <!-- 9. Third Party Transfer -->
        <div class="privacy-section">
            <div class="section-title">Third Party Transfer</div>
            <p class="section-body">No Personal Data gets transmitted to third parties.</p>
        </div>

        <!-- 10. Retention Period -->
        <div class="privacy-section">
            <div class="section-title">Retention Period</div>
            <p class="section-body">
                The PSA will retain the Personal Data for the length of time necessary to fulfill the purposes
                defined in the Privacy Policy, unless a longer retention period is required under the
                applicable law or regulations. Once the Personal Data has served its purpose, data will be
                anonymized and will be used only for the purpose of reports and analytics.
            </p>
        </div>

        <!-- 11. Participation of Data Subject -->
        <div class="privacy-section">
            <div class="section-title">Participation of Data Subject</div>
            <p class="section-body">
                If the appointee wishes to access, limit or update the supplied Personal Data or reasonably
                believe that PSA have committed any violation of the rights as a data subject under the DPA,
                the appointee may contact the concerned office of the PSA by sending an email to this email
                address:
            </p>
            <ul class="section-list">
                <li><a href="mailto:crs.qvu@psa.gov.ph">crs.qvu@psa.gov.ph</a></li>
            </ul>
            <p class="section-body" style="margin-top:10px;">
                The PSA will provide the appointee an access and correct to the appropriate Personal Data
                under applicable data privacy and protection laws.
            </p>
            <p class="section-body">
                The appointees may also lodge a complaint before the National Privacy Commission (NPC) should
                PSA fail to respond to appointee in a timely and/or acceptable manner. For further details,
                please refer to NPC's website:
                <a href="https://privacy.gov.ph/mechanics-for-complaints/" target="_blank" rel="noopener">
                    https://privacy.gov.ph/mechanics-for-complaints/
                </a>.
            </p>
        </div>

        <!-- Important Reminders -->
        <div class="privacy-section">
            <div class="section-title">Important Reminders:</div>
            <div class="reminders-box">
                <ol class="section-list" style="margin-left:18px;">
                    <li>Minors are not allowed to book an appointment.</li>
                    <li>If the requesting party is a duly authorized representative, the copy of the
                        Authorization Letter/Special Power of Attorney/Affidavit and copies of the valid ID
                        must be presented and submitted.</li>
                    <li>Provide complete and correct details for applicant/authorized representative.</li>
                    <li>This appointment and scheduling system allocate slots on a first come, first served basis.</li>
                </ol>
            </div>

            <div class="doc-links">
                <div>Guidelines on the Issuance of the Civil Registry Documents (CRDs)/Certifications including Authentication</div>
                <div>
                    <a href="https://psa.gov.ph/system/files/nccrvs/MC%20NO.%202019-15A.pdf"
                       target="_blank" rel="noopener">
                        https://psa.gov.ph/system/files/nccrvs/MC%20NO.%202019-15A.pdf
                    </a>
                </div>
                <div style="margin-top:8px;">List of Valid IDs</div>
                <div>
                    <a href="https://psa.gov.ph/system/files/nccrvs/MC%2520NO.%25202019-16A_0.pdf"
                       target="_blank" rel="noopener">
                        https://psa.gov.ph/system/files/nccrvs/MC%2520NO.%25202019-16A_0.pdf
                    </a>
                </div>
            </div>
        </div>

        <!-- ── Agreement checkbox ── -->
        <div class="agreement-box">
            <label class="checkbox-label" for="privacyCheck">
                <input type="checkbox" id="privacyCheck" onchange="toggleNext()">
                <div>
                    <div class="checkbox-text-en">
                        I have read and fully understood the Data Privacy Notice. I freely give my consent
                        to the PSA to process my information.
                    </div>
                    <div class="checkbox-text-tl">
                        Nabasa ko at lubos kong nauunawaan ang Data Privacy Notice. Kusang-loob kong
                        ibinibigay ang aking pahintulot sa PSA na iproseso ang aking impormasyon.
                    </div>
                </div>
            </label>
        </div>

        <!-- ── Navigation buttons ── -->
        <div class="btn-group">
            <a href="national id appointment.php" class="nav-btn btn-back">Back</a>
            <button type="button"
                    id="nextBtn"
                    class="nav-btn btn-next"
                    disabled
                    onclick="window.location.href='choose-purpose.php'">
                Next
            </button>
        </div>

    </div><!-- /content-card -->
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
    function toggleNext() {
        var cb  = document.getElementById('privacyCheck');
        var btn = document.getElementById('nextBtn');
        btn.disabled = !cb.checked;
    }

    // Extra safety: block keyboard/programmatic navigation if somehow clicked while disabled
    document.getElementById('nextBtn').addEventListener('click', function(e) {
        if (this.disabled) { e.preventDefault(); e.stopPropagation(); }
    });
</script>

</body>
</html>