<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Outlet - National ID Appointment System</title>
    <style>
        /* CSS Reset at Base Styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", Times, serif;
        }

        body {
            background-color: #f4f6f9;
            color: #333;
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

        .input-label {
            display: block;
            font-size: 16.5px;
            font-weight: bold;
            color: #222;
            margin-bottom: 12px;
        }

        /* ===================================================== */
        /* Fixed Outlet Display (replaces dropdown) - NEW         */
        /* ===================================================== */
        .outlet-display {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            padding: 14px 18px;
            font-size: 16px;
            color: #1a3a5c;
            border: 1px solid #1a65a4;
            border-radius: 4px;
            background-color: #eef4fa;
            margin-bottom: 10px;
        }

        .outlet-display .outlet-icon {
            font-size: 20px;
            line-height: 1;
            flex-shrink: 0;
        }

        .outlet-display .outlet-name {
            font-weight: bold;
        }

        .address-text {
            font-size: 14.5px;
            color: #555;
            margin-bottom: 25px;
            font-style: italic;
        }

        /* Map Container Wrapper */
        .map-title {
            font-size: 16px;
            font-weight: bold;
            color: #1a65a4;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .map-wrapper {
            width: 100%;
            height: 480px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
            background-color: #e5e7eb;
            margin-bottom: 30px;
        }

        .map-wrapper iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* ===================================================== */
        /* Added Styles for PSA Reminders & Fees                 */
        /* ===================================================== */
        .section-title {
            font-size: 19px;
            font-weight: bold;
            color: #1a65a4;
            border-bottom: 2px solid #1a65a4;
            padding-bottom: 6px;
            margin-top: 35px;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .lang-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 20px;
        }

        .lang-column h4 {
            font-size: 16px;
            color: #144f82;
            margin-bottom: 10px;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 4px;
        }

        .info-list {
            list-style-type: disc;
            padding-left: 20px;
            font-size: 14.5px;
            line-height: 1.6;
            color: #444;
        }

        .info-list li {
            margin-bottom: 8px;
        }

        .link-text {
            color: #1a65a4;
            text-decoration: none;
            font-weight: bold;
        }

        .link-text:hover {
            text-decoration: underline;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            margin-top: 15px;
            margin-bottom: 15px;
        }

        .fees-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            text-align: left;
        }

        .fees-table th, .fees-table td {
            border: 1px solid #cbd5e1;
            padding: 12px;
            vertical-align: top;
        }

        .fees-table th {
            background-color: #1a65a4;
            color: white;
            font-weight: bold;
        }

        .fees-table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 15px;
            margin-bottom: 40px;
        }

        .contact-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 15px;
            font-size: 13px;
            line-height: 1.5;
        }

        .contact-box h5 {
            font-size: 14px;
            color: #1a65a4;
            margin-bottom: 8px;
            font-weight: bold;
        }

        /* Navigation Buttons Grid */
        .btn-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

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

        .nav-btn.back-btn {
            background-color: #fff;
            color: #1a65a4;
            border: 1px solid #1a65a4;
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

        .nav-btn.back-btn:hover {
            background-color: #f0f5fa;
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

        @media (max-width: 768px) {
            .header, .footer-columns, .btn-container, .lang-grid {
                flex-direction: column;
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .nav-btn, .book-btn {
                width: 100%;
                text-align: center;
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

            <label class="input-label">Your appointment will be secured at the following PSA Civil Registry System Outlet:</label>

            <!-- Fixed outlet display (hindi na dropdown, di na pwedeng baguhin) -->
            <div class="outlet-display">
                <span class="outlet-icon">🏢</span>
                <span class="outlet-name">Baguio City - PSA Benguet (CRS Outlet)</span>
            </div>
            <!-- Hidden field para pumasa pa rin ang value sa susunod na step kung kinakailangan ng backend -->
            <input type="hidden" id="outletValue" value="baguio">

            <div class="address-text">📍 2nd Floor & 3rd Floor CTLL Building, 141 Abanao Extension Road, Baguio City, 2600</div>

            <div class="map-title">
                🗺️ Google Maps Street View (PSA Baguio - CTLL Building Entrance)
            </div>

            <div class="map-wrapper">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m0!4m2!3m1!1s0x33d91968cecedb4b:0x10f76180b4342692!6m8!1m7!1sgpY9wT4z4W0p7936_T8vEQ!2m2!1d16.4114486!2d120.5916053!3f136.21!4f5.42!5f0.7820865974627469"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <!-- ===================================================== */
            /* PSA Reminders, Guidelines & Fees - ADDED BELOW MAP     */
            /* ===================================================== -->
            <h3 class="section-title">Important Instructions / Mahahalagang Paalala</h3>
            <div class="lang-grid">
                <div class="lang-column">
                    <h4>English</h4>
                    <ul class="info-list">
                        <li>Securing an appointment is <strong>FREE OF CHARGE</strong> and Civil Registration Service Appointment Slip is <strong>NON-TRANSFERABLE</strong>.</li>
                        <li><strong>MINORS</strong> are not allowed to book an appointment.</li>
                        <li>The appointment must be named after the requester who will personally apply at the PSA Civil Registry System Outlet.</li>
                        <li>Be at the PSA Civil Registry System Outlet at least <strong>30 minutes BEFORE</strong> the appointment schedule.</li>
                        <li>Monitor the encoded e-mail account regularly for any announcements regarding the appointment schedule.</li>
                        <li>The document owner, who is also the requester, is required to present a copy of his/her valid ID.</li>
                        <li>An authorized representative is required to present the original and submit a photocopy of the valid ID of the document owner. Moreover, the authorized representative must show the original and shall provide a photocopy of his/her valid ID (front and back) to the PSA. A copy of the Authorization Letter/Special Power of Attorney/Affidavit must also be presented and submitted.</li>
                        <li>An authorized representative is only allowed to request for 2 unrelated individuals.</li>
                        <li>An authorized representative is not allowed to delegate to another person his/her authority to request for civil registry documents.</li>
                    </ul>
                </div>
                <div class="lang-column">
                    <h4>Tagalog</h4>
                    <ul class="info-list">
                        <li><strong>LIBRE</strong> ang pag-book ng appointment at ang Civil Registration Service Appointment Slip ay <strong>hindi puwedeng ipagamit sa iba</strong>.</li>
                        <li>Ang mga <strong>batang wala pa sa hustong gulang</strong> ay hindi maaaring mag-book ng appointment.</li>
                        <li>Ang appointment ay dapat na nakapangalan sa taong personal na mag-aapply sa PSA Civil Registry System Outlet.</li>
                        <li>Magtungo sa PSA Civil Registry System Outlet <strong>tatlumpong minuto bago</strong> ang nakatakdang appointment.</li>
                        <li>Regular na subaybayan ang na-encode na e-mail account para sa anumang mga anunsyo ukol sa schedule ng appointment.</li>
                        <li>Ang may-ari ng dokumento ay kinakailangang magpakita ng kopya ng kanyang valid ID.</li>
                        <li>Ang isang authorized representative ay kinakailangang magpakita at mag-submit ng kopya ng valid ID ng may ari ng dokumento. Dagdag pa dito, ang authorized representative ay dapat magpakita at mag-submit ng kopya ng kanyang valid ID (na ipinapakita ang likod at harap na imahe) sa PSA. Ang kopya ng Authorization Letter/Special Power of Attorney/Affidavit ay dapat din maipakita at maipasa.</li>
                        <li>Ang Authorized Representative ay maaari lamang kumuha ng hanggang dalawang (2) dokumento ng magkaibang tao.</li>
                        <li>Ang Authorized Representative ay hindi maaring magtalaga ng ibang tao sa pagkuha ng mga civil registry documents.</li>
                    </ul>
                </div>
            </div>

            <p style="font-size: 14px; margin-bottom: 10px;">
                <strong>Guidelines on the Issuance of the Civil Registry Documents (CRDs)/Certifications including Authentication:</strong> 
                <a href="https://psa.gov.ph/system/files/nccrvs/MC%20NO.%202019-15A.pdf" target="_blank" class="link-text">MC NO. 2019-15A.pdf</a>
            </p>
            <p style="font-size: 14px; margin-bottom: 25px;">
                <strong>List of Valid IDs (Must match the names encoded in the system):</strong> 
                <a href="https://psa.gov.ph/system/files/nccrvs/MC%2520NO.%25202019-16A_0.pdf" target="_blank" class="link-text">MC NO. 2019-16A_0.pdf</a>
            </p>

            <h3 class="section-title">Fees and Processing Time / Halagang Babayaran</h3>
            <div class="table-responsive">
                <table class="fees-table">
                    <thead>
                        <tr>
                            <th>Services / Mga Serbisyo</th>
                            <th>Fees / Bayad</th>
                            <th>Processing Time / Oras ng Pagproseso</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1. Copy Issuance of Birth, Marriage, and Death Certificates (Available in Database) / Pag-request ng mayroon na sa Database</td>
                            <td>PhP 155.00 per copy</td>
                            <td>One (1) hour upon receipt of request / Isang (1) oras</td>
                        </tr>
                        <tr>
                            <td>2. Copy Issuance of Birth, Marriage, and Death Certificates (Not yet available in Database) / Pag-request ng wala pa sa Database</td>
                            <td>PhP 155.00 per copy</td>
                            <td>Seven (7) working days upon receipt of request / Pitong (7) araw</td>
                        </tr>
                        <tr>
                            <td>3. Authentication of Birth, Marriage, and Death Certificates certified by LCRO / Authentication ng na-certify ng Local Civil Registry Office</td>
                            <td>PhP 155.00 per copy</td>
                            <td>One (1) hour upon receipt of request / Isang (1) oras</td>
                        </tr>
                        <tr>
                            <td>4. Certificate of No Marriage (CENOMAR) / Advisory on Marriages</td>
                            <td>PhP 210.00 per copy</td>
                            <td>One (1) working day / 8 working hours (Isang araw / walong oras)</td>
                        </tr>
                        <tr>
                            <td>5. Certificate of No Death (CENODEATH) / Advisory on Deaths</td>
                            <td>PhP 210.00 per copy</td>
                            <td>One (1) working day / 8 working hours (Isang araw / walong oras)</td>
                        </tr>
                        <tr>
                            <td>6. a) Viewable Online request for Birth, Marriage, and Death Certificates</td>
                            <td>PhP 130.00 per copy</td>
                            <td>One (1) working day / 8 working hours (Isang oras matapos matanggap ang request)</td>
                        </tr>
                        <tr>
                            <td>6. b) Viewable Online request for CENOMAR/Advisory on Marriages, or CENODEATH/Advisory on Deaths</td>
                            <td>PhP 185.00 per copy</td>
                            <td>Within one (1) working day / 8 working hours (Isang araw / walong oras)</td>
                        </tr>
                        <tr>
                            <td>7. DocPrint of Viewable Online request for Birth, Marriage, and Death Certificates</td>
                            <td>PhP 80.00 per copy</td>
                            <td>Within 15 minutes upon receipt of request / Labinlimang minuto</td>
                        </tr>
                        <tr>
                            <td>8. DocPrint of Viewable Online request for CENOMAR/Advisory on Marriages, or CENODEATH/Advisory on Deaths</td>
                            <td>PhP 80.00 per copy</td>
                            <td>Within 15 minutes upon receipt of request / Labinlimang minuto</td>
                        </tr>
                        <tr>
                            <td>9. Premium Annotation</td>
                            <td>PhP 255.00 per copy</td>
                            <td>Within five (5) working days / Limang (5) araw</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p style="font-size: 13px; color: #555; margin-bottom: 20px; font-style: italic;">
                * An additional fee is charged in Caloocan City, Muntinlupa City, Pasig City, and Valenzuela City, pursuant to their respective Local Revenue Code.<br>
                * PSA Civil Registry System Outlets accepts payment through <strong>Maya</strong> and <strong>GCash</strong>.<br>
                * Requests can also be made online via <strong>psaserbilis.com.ph</strong>, <strong>psahelpline.ph</strong>, or BREQS at SM Business Centers and LGUs.<br>
                * For more information on the Citizen’s Charter, proceed to <a href="https://psa.gov.ph/citizens-charter" target="_blank" class="link-text">https://psa.gov.ph/citizens-charter</a>.
            </p>

            <h3 class="section-title">Anti-Fixer Campaign & Policies</h3>
            <p style="font-size: 14px; margin-bottom: 15px;">
                The PSA strictly implements the <strong>“NO GIFT POLICY”</strong> pursuant to RA No. 6713, RA No. 3019, and PSA MC No. 04. Transact with authorized PSA personnel only. Report fixers to:
            </p>
            <div class="contact-grid">
                <div class="contact-box">
                    <h5>ANTI RED TAPE AUTHORITY (ARTA)</h5>
                    Website: arta.gov.ph<br>
                    Email: complaints@arta.gov.ph<br>
                    Call: 1-ARTA (12782) / 8246-7940<br>
                    Text: 0928-6904080 / 0969-2577242
                </div>
                <div class="contact-box">
                    <h5>CONTACT CENTER NG BAYAN (CCB)</h5>
                    Website: contactcenterngbayan.gov.ph<br>
                    Email: email@contactcenterngbayan.gov.ph<br>
                    Text: 0908-8816565
                </div>
                <div class="contact-box">
                    <h5>OFFICE OF THE OMBUDSMAN</h5>
                    Website: ombudsman.gov.ph<br>
                    Email: pab@ombudsman.gov.ph<br>
                    Call: 8926-2662 / 5317-8300<br>
                    Text: 0926-6994703
                </div>
                <div class="contact-box">
                    <h5>PRESIDENTIAL ACTION CENTER / 8888</h5>
                    Email: pace@op.gov.ph<br>
                    Call/Text: 8888 Citizens’ Complaint Center
                </div>
            </div>

            <div class="btn-container">
                <a href="choose-purpose.php" class="nav-btn back-btn">Back</a>
                <button type="button" class="book-btn" onclick="goToNextStep()">Next</button>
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
        function goToNextStep() {
            // I-save ang outlet name at address sa sessionStorage
            // para mabasa ng confirm.php at guard-dashboard
            try {
                var outletName    = document.querySelector(".outlet-name")    ? document.querySelector(".outlet-name").textContent.trim()    : "Baguio City - PSA Benguet (CRS Outlet)";
                var outletAddress = document.querySelector(".address-text")   ? document.querySelector(".address-text").textContent.replace("📍", "").trim() : "2nd Floor & 3rd Floor CTLL Building, 141 Abanao Extension Road, Baguio City, 2600";
                sessionStorage.setItem("appointmentOutlet",  outletName);
                sessionStorage.setItem("appointmentAddress", outletAddress);
            } catch (err) {}

            window.location.href = "contact-information.php";
        }
    </script>

</body>
</html>