<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Information & Verification - PSA Appointment</title>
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
            max-width: 750px;
            width: 100%;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Card Layout */
        .content-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 40px;
        }

        /* Informational Alert Box */
        .info-alert {
            background-color: #f8fafc;
            border-left: 4px solid #1a65a4;
            padding: 15px;
            margin-bottom: 25px;
            font-size: 14.5px;
            color: #475569;
            line-height: 1.6;
        }

        .info-alert ul {
            margin-left: 20px;
            margin-top: 8px;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 14.5px;
            font-weight: bold;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-label span {
            color: #dc2626;
        }

        .form-input {
            width: 100%;
            padding: 10px 14px;
            font-size: 15.5px;
            font-family: "Times New Roman", Times, serif;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            border-color: #1a65a4;
            box-shadow: 0 0 0 3px rgba(26, 101, 164, 0.15);
        }

        .input-help-text {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
            font-style: italic;
        }

        /* Privacy Policy Checkbox */
        .checkbox-container {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin: 25px 0;
            cursor: pointer;
            font-size: 13.5px;
            color: #334155;
            line-height: 1.5;
        }

        .checkbox-container input {
            margin-top: 3px;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        /* Buttons Style */
        .btn-container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 30px;
        }

        .nav-btn {
            padding: 12px 40px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-family: "Times New Roman", Times, serif;
        }

        .back-btn {
            background-color: #e2e8f0;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .back-btn:hover {
            background-color: #cbd5e1;
        }

        .next-btn, .verify-btn {
            background-color: #1a65a4;
            color: white;
            border: none;
        }

        .next-btn:hover, .verify-btn:hover {
            background-color: #144f82;
        }

        /* ═══════════════════════════════════════
           STEP 5: OTP VERIFICATION SECTION
        ═══════════════════════════════════════ */
        #otpSection {
            display: none; /* Nakatago sa simula */
            text-align: center;
        }

        .otp-icon-badge {
            width: 64px;
            height: 64px;
            margin: 0 auto 18px auto;
            background-color: #eaf2fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .otp-title {
            font-size: 22px;
            font-weight: bold;
            color: #1a65a4;
            margin-bottom: 10px;
        }

        .otp-instruction {
            font-size: 15px;
            color: #475569;
            margin-bottom: 6px;
            line-height: 1.5;
            max-width: 420px;
            margin-left: auto;
            margin-right: auto;
        }

        .otp-email-highlight {
            font-weight: bold;
            color: #1a65a4;
            word-break: break-all;
        }

        /* Demo banner showing the "sent" code — stands in for an actual email,
           since this page has no backend mail server attached */
        .otp-demo-banner {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background-color: #f8fafc;
            border: 1px dashed #94a3b8;
            border-radius: 6px;
            padding: 10px 18px;
            margin: 18px auto 26px auto;
            font-size: 13px;
            color: #475569;
        }

        .otp-demo-banner strong {
            font-size: 18px;
            letter-spacing: 4px;
            color: #1a65a4;
            font-family: Arial, Helvetica, sans-serif;
        }

        .otp-input-wrapper {
            max-width: 320px;
            margin: 0 auto 8px auto;
        }

        .otp-input {
            text-align: center;
            letter-spacing: 10px;
            font-size: 26px;
            font-weight: bold;
            padding: 14px 12px 14px 22px;
            font-family: Arial, Helvetica, sans-serif;
            border-width: 2px;
        }

        .otp-input.is-invalid {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
        }

        .otp-error-msg {
            color: #dc2626;
            font-size: 13px;
            min-height: 18px;
            margin-bottom: 14px;
            font-weight: bold;
        }

        .otp-success-msg {
            color: #15803d;
            font-size: 13.5px;
            font-weight: bold;
            margin-bottom: 14px;
            min-height: 18px;
        }

        /* Resend code row */
        .otp-resend-row {
            font-size: 13.5px;
            color: #475569;
            margin: 6px 0 26px 0;
        }

        .resend-link {
            color: #1a65a4;
            font-weight: bold;
            text-decoration: underline;
            cursor: pointer;
            background: none;
            border: none;
            font-family: "Times New Roman", Times, serif;
            font-size: 13.5px;
            padding: 0;
        }

        .resend-link:disabled {
            color: #94a3b8;
            text-decoration: none;
            cursor: not-allowed;
        }

        #resendTimerText {
            color: #94a3b8;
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
        }

        @media (max-width: 520px) {
            .header { padding: 12px 4%; }
            .search-input { width: 160px; }
            .logo-img { height: 48px; }
            .btn-container { flex-direction: column; gap: 12px; }
            .nav-btn { width: 100%; }

            .form-label { font-size: 13.5px; }
            .form-input { font-size: 15px; padding: 9px 12px; }
            .input-help-text { font-size: 11.5px; }
            .checkbox-container { font-size: 13px; }

            .otp-title { font-size: 19px; }
            .otp-instruction { font-size: 14px; }
            .otp-input-wrapper { max-width: 100%; }
            .otp-input {
                font-size: 22px;
                letter-spacing: 6px;
                padding: 12px 8px 12px 16px;
            }
            .otp-demo-banner {
                flex-wrap: wrap;
                font-size: 12px;
                padding: 10px 14px;
            }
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
            
            <div id="contactSection">
                <div class="info-alert">
                    Please provide your contact information for the appointment. We will send you a copy of your appointment confirmation via email.
                    <ul>
                        <li>If you are making this appointment for someone else, please indicate their contact details and take note that all the information used to register must match their apply records.</li>
                        <li>If you are requesting for someone else's certificates, use your own personal details here.</li>
                    </ul>
                </div>

                <form id="contactForm" onsubmit="showOTPSection(event)">
                    <div class="form-group">
                        <label class="form-label" for="firstName">First Name <span>*</span></label>
                        <input type="text" id="firstName" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="middleName">Middle Name</label>
                        <input type="text" id="middleName" class="form-input">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="lastName">Last Name <span>*</span></label>
                        <input type="text" id="lastName" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address <span>*</span></label>
                        <input type="email" id="email" class="form-input" required>
                        <div class="input-help-text">Your One-Time-Pin (OTP) details will be sent to this email address.</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="mobileNumber">Mobile Number <span>*</span></label>
                        <input type="tel" id="mobileNumber" class="form-input" placeholder="09XXXXXXXXX" pattern="09[0-9]{9}" maxlength="11" required>
                    </div>

                    <label class="checkbox-container">
                        <input type="checkbox" id="privacyConsent" required>
                        <span>I agree to the collection and use of the data that I will provide through this portal, for the purpose of booking an appointment to secure civil registry documents from the PSA. I understand that my records and personal data processed system shall be in accordance with the Data Privacy Act of 2012.</span>
                    </label>

                    <div class="btn-container">
                        <a href="choose-outlet.php" class="nav-btn back-btn">Back</a>
                        <button type="submit" class="nav-btn next-btn">Next</button>
                    </div>
                </form>
            </div>

            <div id="otpSection">
                <div class="otp-icon-badge">✉️</div>
                <div class="otp-title">OTP Verification</div>
                <p class="otp-instruction">
                    We've sent a 6-digit verification code to the appointment owner's email address:
                </p>
                <p class="otp-instruction">
                    <span id="displayEmail" class="otp-email-highlight">user@email.com</span>
                </p>

                <div class="otp-demo-banner" id="otpDemoBanner">
                    📨 Demo mode — your code is: <strong id="otpDemoCode">000000</strong>
                </div>

                <form id="otpForm" onsubmit="handleOTPVerification(event)" novalidate>
                    <div class="form-group otp-input-wrapper">
                        <input type="text" id="otpCode" class="form-input otp-input" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" autocomplete="one-time-code" oninput="clearOtpError()" required>
                    </div>

                    <div class="otp-error-msg" id="otpErrorMsg"></div>
                    <div class="otp-success-msg" id="otpSuccessMsg"></div>

                    <div class="otp-resend-row">
                        Didn't receive the code?
                        <button type="button" class="resend-link" id="resendBtn" onclick="resendOTP()">Resend Code</button>
                        <span id="resendTimerText"></span>
                    </div>

                    <div class="btn-container">
                        <button type="button" class="nav-btn back-btn" onclick="showContactSection()">Back</button>
                        <button type="submit" class="nav-btn verify-btn">Verify &amp; Continue</button>
                    </div>
                </form>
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
        // ─────────────────────────────────────────────
        // OTP state
        // ─────────────────────────────────────────────
        let currentOTP = null;
        let resendTimerInterval = null;
        const RESEND_WAIT_SECONDS = 60;

        // Gumagawa ng random 6-digit na code
        function generateOTP() {
            return String(Math.floor(100000 + Math.random() * 900000));
        }

        // Tinatanggal ang invalid/error state habang nagta-type ulit ang user
        function clearOtpError() {
            document.getElementById('otpCode').classList.remove('is-invalid');
            document.getElementById('otpErrorMsg').innerText = '';
        }

        // Pagka-click ng Next sa contact form: i-validate, generate ang OTP,
        // "ipadala" ito sa email ng appointment owner, at ipakita ang Step 5
        function showOTPSection(event) {
            event.preventDefault();

            const emailInput = document.getElementById('email').value.trim();
            if (!emailInput) {
                document.getElementById('email').focus();
                return;
            }

            // I-generate ang bagong OTP at "ipadala" papunta sa email na ibinigay
            currentOTP = generateOTP();
            document.getElementById('displayEmail').innerText = emailInput;

            // Demo banner — dahil walang totoong mail server dito, ipinapakita lang
            // ang code na "naipadala" para ma-test agad ang verification flow.
            // Sa production, dito dapat tumawag ng backend/API na talagang
            // magpapadala ng email papunta sa emailInput.
            document.getElementById('otpDemoCode').innerText = currentOTP;

            // Linisin ang dati pang OTP input/messages bago ipakita ang section
            document.getElementById('otpCode').value = '';
            document.getElementById('otpCode').classList.remove('is-invalid');
            document.getElementById('otpErrorMsg').innerText = '';
            document.getElementById('otpSuccessMsg').innerText = '';

            document.getElementById('contactSection').style.display = 'none';
            document.getElementById('otpSection').style.display = 'block';

            document.getElementById('otpCode').focus();

            startResendTimer();
        }

        // Pagka-click ng Back habang nasa OTP, babalik sa Contact Information form
        function showContactSection() {
            stopResendTimer();
            document.getElementById('otpSection').style.display = 'none';
            document.getElementById('contactSection').style.display = 'block';
        }

        // Nagsisimula ng 60-second countdown bago puwedeng pindutin ulit ang Resend
        function startResendTimer() {
            const resendBtn = document.getElementById('resendBtn');
            const timerText = document.getElementById('resendTimerText');
            let secondsLeft = RESEND_WAIT_SECONDS;

            resendBtn.disabled = true;
            timerText.innerText = `(${secondsLeft}s)`;

            stopResendTimer(); // clear any existing interval muna

            resendTimerInterval = setInterval(function () {
                secondsLeft--;
                if (secondsLeft <= 0) {
                    stopResendTimer();
                    resendBtn.disabled = false;
                    timerText.innerText = '';
                } else {
                    timerText.innerText = `(${secondsLeft}s)`;
                }
            }, 1000);
        }

        function stopResendTimer() {
            if (resendTimerInterval) {
                clearInterval(resendTimerInterval);
                resendTimerInterval = null;
            }
        }

        // Pagka-click ng "Resend Code" — bagong OTP, bagong 60s countdown
        function resendOTP() {
            const resendBtn = document.getElementById('resendBtn');
            if (resendBtn.disabled) return;

            currentOTP = generateOTP();
            document.getElementById('otpDemoCode').innerText = currentOTP;

            document.getElementById('otpCode').value = '';
            document.getElementById('otpCode').classList.remove('is-invalid');
            document.getElementById('otpErrorMsg').innerText = '';
            document.getElementById('otpSuccessMsg').innerText = 'A new code has been sent.';
            document.getElementById('otpCode').focus();

            startResendTimer();
        }

        // Pagka-submit ng OTP form — kailangan tumugma ang inilagay na code
        // sa "naipadalang" OTP bago tumuloy sa susunod na page
        function handleOTPVerification(event) {
            event.preventDefault();

            const otpInput = document.getElementById('otpCode');
            const otpValue = otpInput.value.trim();
            const errorMsg = document.getElementById('otpErrorMsg');
            const successMsg = document.getElementById('otpSuccessMsg');

            successMsg.innerText = '';

            if (!/^[0-9]{6}$/.test(otpValue)) {
                otpInput.classList.add('is-invalid');
                errorMsg.innerText = 'Please enter the complete 6-digit code.';
                otpInput.focus();
                return;
            }

            if (otpValue !== currentOTP) {
                otpInput.classList.add('is-invalid');
                errorMsg.innerText = 'Incorrect code. Please check your email and try again.';
                otpInput.focus();
                return;
            }

            // Tama ang code — itigil ang timer at tumuloy sa susunod na homepage/step
            otpInput.classList.remove('is-invalid');
            errorMsg.innerText = '';
            successMsg.innerText = 'Verified! Redirecting...';
            stopResendTimer();

            // I-save ang lahat ng contact info sa sessionStorage
            // para mabasa ng confirm.php at guard-dashboard
            try {
                sessionStorage.setItem('firstName',    document.getElementById('firstName').value.trim());
                sessionStorage.setItem('middleName',   document.getElementById('middleName').value.trim());
                sessionStorage.setItem('lastName',     document.getElementById('lastName').value.trim());
                sessionStorage.setItem('email',        document.getElementById('email').value.trim());
                sessionStorage.setItem('mobileNumber', document.getElementById('mobileNumber').value.trim());
            } catch (err) {}

            setTimeout(function () {
                window.location.href = "appointment-date-time.php";
            }, 700);
        }
    </script>

</body>
</html>