<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Purpose - National ID Appointment System</title>
    <style>
        /* CSS Reset at Base Styles */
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

        /* Main Content Container Area */
        .main-container {
            flex: 1;
            max-width: 1000px;
            width: 100%;
            margin: 60px auto;
            padding: 0 20px;
        }

        /* Card Setup base sa Screenshot */
        .content-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 40px;
        }

        .input-label {
            display: block;
            font-size: 16px;
            font-weight: bold;
            color: #222;
            margin-bottom: 12px;
        }

        /* Styled Dropdown Select Layout */
        .purpose-select {
            width: 100%;
            padding: 12px 15px;
            font-size: 16px;
            font-family: "Times New Roman", Times, serif;
            color: #333;
            border: 1px solid #1a65a4;
            border-radius: 4px;
            background-color: #fff;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%231a65a4' viewBox='0 0 16 16'><path d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/></svg>");
            background-repeat: no-repeat;
            background-position: calc(100% - 15px) center;
            margin-bottom: 25px;
        }

        .purpose-select:focus {
            box-shadow: 0 0 0 3px rgba(26, 101, 164, 0.2);
        }

        /* ===================================================== */
        /* Dynamic Info Panel - Steps & Requirements (NEW)        */
        /* ===================================================== */
        .info-panel {
            display: none;
            background-color: #f8fafc;
            border: 1px solid #d8e3f0;
            border-left: 4px solid #1a65a4;
            border-radius: 6px;
            padding: 25px 30px;
            margin-bottom: 30px;
            animation: fadeIn 0.25s ease-in;
        }

        .info-panel.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .info-panel h2 {
            font-size: 18px;
            color: #1a65a4;
            margin-bottom: 6px;
            border-bottom: 2px solid #d8e3f0;
            padding-bottom: 10px;
        }

        .info-panel .panel-subtitle {
            font-size: 13px;
            color: #666;
            font-style: italic;
            margin-bottom: 20px;
            margin-top: -4px;
        }

        .info-section {
            margin-bottom: 20px;
        }

        .info-section:last-child {
            margin-bottom: 0;
        }

        .info-section h3 {
            font-size: 15px;
            font-weight: bold;
            color: #222;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-section h3::before {
            content: "";
            display: inline-block;
            width: 8px;
            height: 8px;
            background-color: #1a65a4;
            border-radius: 50%;
        }

        .steps-list {
            list-style: none;
            counter-reset: step-counter;
            padding-left: 0;
        }

        .steps-list li {
            counter-increment: step-counter;
            position: relative;
            padding-left: 38px;
            margin-bottom: 12px;
            font-size: 14.5px;
            line-height: 1.5;
        }

        .steps-list li::before {
            content: counter(step-counter);
            position: absolute;
            left: 0;
            top: -1px;
            background-color: #1a65a4;
            color: white;
            font-weight: bold;
            font-size: 13px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .requirements-list {
            list-style: none;
            padding-left: 0;
        }

        .requirements-list li {
            position: relative;
            padding-left: 22px;
            margin-bottom: 9px;
            font-size: 14.5px;
            line-height: 1.5;
        }

        .requirements-list li::before {
            content: "•";
            position: absolute;
            left: 4px;
            color: #1a65a4;
            font-weight: bold;
            font-size: 18px;
            line-height: 1.1;
        }

        .requirements-note {
            font-size: 13px;
            color: #555;
            background-color: #eef4fa;
            border-radius: 4px;
            padding: 10px 14px;
            margin-top: 12px;
        }

        .requirements-note strong {
            color: #1a65a4;
        }

        /* Next Action Button Layout (Nasa kanang ibaba ng card) */
        .book-btn {
            background-color: #1a65a4;
            color: white;
            border: none;
            padding: 12px 40px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
            display: inline-block;
            font-family: "Times New Roman", Times, serif;
        }

        .book-btn:hover {
            background-color: #144f82;
        }

        /* Back button — same shape as book-btn, neutral colors */
        .back-btn {
            background-color: #e2e8f0;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 12px 40px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
            display: inline-block;
            font-family: "Times New Roman", Times, serif;
            text-align: center;
        }

        .back-btn:hover {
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
            .main-container { margin: 30px auto; }
            .info-panel { padding: 20px 18px; }
            .input-label { font-size: 15px; }
        }

        @media (max-width: 520px) {
            .header { padding: 12px 4%; }
            .search-input { width: 160px; }
            .logo-img { height: 48px; }
            .btn-container { flex-direction: column; }
            .book-btn, .back-btn { width: 100%; text-align: center; }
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
            <label class="input-label" for="appointmentPurpose">What is the purpose of your appointment?</label>

            <select id="appointmentPurpose" class="purpose-select" onchange="updateInfoPanel()">
                <option value="" selected>-- Select a Purpose --</option>
                <option value="registration">Registration</option>
                <option value="updating">Updating of Demographic Information</option>
                <option value="request_id">Request for National ID in Paper Form</option>
            </select>

            <!-- ============================================= -->
            <!-- DYNAMIC PANEL: Registration                     -->
            <!-- ============================================= -->
            <div id="panel-registration" class="info-panel">
                <h2>Registration — Steps &amp; Requirements</h2>
                <p class="panel-subtitle">For first-time applicants of the PhilSys National ID</p>

                <div class="info-section">
                    <h3>Steps</h3>
                    <ol class="steps-list">
                        <li>Go to any PhilSys Registration Center (PSA office, mall registration booth, or mobile registration unit) with your original supporting document/s.</li>
                        <li>Present your supporting documents to the Registration Officer (RKO) at the counter for verification.</li>
                        <li>Have your demographic data encoded and validated (full name, date of birth, address, civil status, contact details). Check every field on screen before confirming.</li>
                        <li>Undergo biometric capture — fingerprints (all 10 fingers), iris scan, and a front-facing photograph.</li>
                        <li>Review and confirm your demographic and biometric information on screen.</li>
                        <li>Receive your transaction slip with your Transaction Reference Number (TRN) — keep this for tracking your ID delivery.</li>
                    </ol>
                </div>

                <div class="info-section">
                    <h3>Requirements</h3>
                    <p style="font-size: 14.5px; margin-bottom: 10px;"><strong>Bring ONE (1) of the following primary documents:</strong></p>
                    <ul class="requirements-list">
                        <li>PSA-issued Birth Certificate + one (1) government-issued ID with photo and signature/thumbmark</li>
                        <li>Valid Philippine Passport or ePassport (DFA-issued)</li>
                        <li>Valid UMID Card (SSS or GSIS-issued)</li>
                        <li>Valid LTO Driver's License (Professional/Non-Professional) or Student Permit</li>
                    </ul>
                    <div class="requirements-note">
                        <strong>No primary document?</strong> Present at least two (2) secondary documents with photo, full name, address, and date of birth — e.g., Voter's ID/Certification, PhilHealth ID, Postal ID, TIN ID, NBI Clearance, Police Clearance, Barangay ID/Certificate, Senior Citizen ID, PWD ID, Solo Parent ID, or valid Employee ID.
                        <br><br>
                        <strong>For students:</strong> a valid School ID (signed by the school head) or School Form 10 (SF10) may be presented.
                        <br><br>
                        <strong>For minors aged 1–4:</strong> only basic demographic info and a photo are taken, linked to the parent/guardian's record. A parent or legal guardian must be present and provide consent.
                    </div>
                </div>
            </div>

            <!-- ============================================= -->
            <!-- DYNAMIC PANEL: Updating of Demographic Info     -->
            <!-- ============================================= -->
            <div id="panel-updating" class="info-panel">
                <h2>Updating of Demographic Information — Steps &amp; Requirements</h2>
                <p class="panel-subtitle">For correcting or updating details already on your PhilSys record</p>

                <div class="info-section">
                    <h3>Steps</h3>
                    <ol class="steps-list">
                        <li>Go to your nearest PSA office or PhilSys Registration Center.</li>
                        <li>Inform the Registration Officer that you are requesting an update/correction of demographic information.</li>
                        <li>Present your supporting document/s proving the correct or updated information (e.g., marriage certificate for civil status, proof of billing for address change).</li>
                        <li>Fill out the PhilSys Data Update/Correction Form provided at the office.</li>
                        <li>Have your identity re-verified (this may include a biometric re-check).</li>
                        <li>Review the corrected details on screen before confirming.</li>
                        <li>Receive an updated transaction slip/reference number confirming your request was submitted.</li>
                    </ol>
                </div>

                <div class="info-section">
                    <h3>Requirements</h3>
                    <ul class="requirements-list">
                        <li>Original PhilSys/National ID (physical card, ePhilID, or proof of registration), if already issued</li>
                        <li>Valid government-issued ID for identity verification</li>
                        <li>Supporting document proving the change, depending on what is being updated:</li>
                    </ul>
                    <div class="requirements-note">
                        <strong>Examples of supporting documents per update type:</strong><br>
                        • Civil status change (e.g., marriage) — PSA Marriage Certificate<br>
                        • Address change — Barangay Certificate, utility bill, or proof of billing<br>
                        • Name correction — PSA Birth Certificate or court order, as applicable<br>
                        • Other demographic corrections — relevant PSA civil registry document
                        <br><br>
                        Bring the <strong>original and a photocopy</strong> of each supporting document. Requirements may vary slightly depending on the registration center, so it's best to confirm with the local PSA office beforehand.
                    </div>
                </div>
            </div>

            <!-- ============================================= -->
            <!-- DYNAMIC PANEL: Request for National ID (Paper) -->
            <!-- ============================================= -->
            <div id="panel-request_id" class="info-panel">
                <h2>Request for National ID in Paper Form (ePhilID) — Steps &amp; Requirements</h2>
                <p class="panel-subtitle">For applicants who completed registration and need a paper copy while waiting for the physical card</p>

                <div class="info-section">
                    <h3>Steps</h3>
                    <ol class="steps-list">
                        <li>Go to the PhilSys Registration Center where you originally registered, or any PSA office that issues the ePhilID.</li>
                        <li>Inform the officer that you are requesting an ePhilID (National ID in paper form).</li>
                        <li>Present your Transaction Slip / Transaction Reference Number (TRN) issued during your registration.</li>
                        <li>Verify your identity (this may include a quick biometric check, such as a fingerprint scan).</li>
                        <li>Wait for the ePhilID to be printed and validated by the registration officer on-site.</li>
                        <li>Receive and review your ePhilID — check that all details printed are correct before leaving.</li>
                    </ol>
                </div>

                <div class="info-section">
                    <h3>Requirements</h3>
                    <ul class="requirements-list">
                        <li>Transaction Slip or Transaction Reference Number (TRN) from your PhilSys registration</li>
                        <li>Any valid government-issued ID (if available) for additional identity verification</li>
                    </ul>
                    <div class="requirements-note">
                        <strong>Note:</strong> The ePhilID is a printed document (on bond paper) containing the same demographic data and QR code as the physical card, and carries the same legal validity under RA 11055. It is typically available the same day at the registration center, while the physical polycarbonate card is delivered later by PHLPost.
                    </div>
                </div>
            </div>

            <div class="btn-container">
                <a href="national_id_appointment.php" class="back-btn" id="backBtn" onclick="return goToPrevStep(event)">Back</a>
                <a href="choose-outlet.php" class="book-btn" id="nextBtn" onclick="return goToNextStep(event)">Next</a>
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
        // Pinapakita ang tamang info panel batay sa napiling purpose, walang reload
        function updateInfoPanel() {
            var selectBox = document.getElementById("appointmentPurpose");
            var selectedValue = selectBox.value;

            // Itago muna lahat ng panels
            var allPanels = document.querySelectorAll(".info-panel");
            allPanels.forEach(function (panel) {
                panel.classList.remove("active");
            });

            // Ipakita lang ang panel na tumutugma sa napiling value
            if (selectedValue) {
                var targetPanel = document.getElementById("panel-" + selectedValue);
                if (targetPanel) {
                    targetPanel.classList.add("active");
                }
            }
        }

        function goToNextStep(e) {
            e.preventDefault();
            var selectBox = document.getElementById("appointmentPurpose");
            var selectedValue = selectBox.value;

            if (selectedValue === "") {
                alert("Please select a purpose before proceeding.");
                return false;
            }

            // I-save sa sessionStorage para mabasa ng confirm.php at lahat ng susunod na page
            try {
                sessionStorage.setItem("appointmentPurpose", selectedValue);
            } catch (err) {}

            window.location.href = "choose-outlet.php";
            return false;
        }

        function goToPrevStep(e) {
            e.preventDefault();

            // I-save muna ang kasalukuyang piniling purpose (kung meron) bago bumalik,
            // para hindi mawala ang progress kapag bumalik ulit pasulong
            var selectBox = document.getElementById("appointmentPurpose");
            var selectedValue = selectBox ? selectBox.value : "";

            try {
                if (selectedValue) {
                    sessionStorage.setItem("appointmentPurpose", selectedValue);
                } else {
                    sessionStorage.removeItem("appointmentPurpose");
                }
            } catch (err) {}

            window.location.href = "privacy-notice.php";
            return false;
        }
    </script>

</body>
</html>