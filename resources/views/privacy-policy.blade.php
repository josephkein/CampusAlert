<x-legal-layout title="Privacy Policy" description="How CampusAlert collects and uses information for incident reporting, tracking, account access, and responder notifications.">
    <section aria-labelledby="privacy-overview" class="rounded-2xl border border-[#dce0ee] bg-[#eef0f8] p-5 sm:p-6">
        <h2 id="privacy-overview" class="text-lg font-extrabold text-[#252a3d]">Before you share a report</h2>
        <p class="mt-2">Share only the details needed to explain the incident and help responders locate it. Names, contact numbers, and photos are optional. Reports may contain information about other people, including children or people needing medical help, so avoid unnecessary identifying or sensitive details.</p>
        <p class="mt-3">Anyone with a reference code can access its public tracking information. Uploaded photo links may also be accessible without signing in. Please read the access and sharing section below before uploading confidential material.</p>
    </section>

    <section aria-labelledby="privacy-scope">
        <h2 id="privacy-scope" class="text-xl font-extrabold text-[#252a3d]">1. What this notice covers</h2>
        <p class="mt-3">CampusAlert supports public campus incident reporting and reference-code tracking, with accounts for responders and administrators. This notice describes the current application and its integrations. It is informed by Republic Act No. 10173, the Philippine Data Privacy Act of 2012, and its Implementing Rules and Regulations, particularly transparency, a defined lawful purpose, and collecting only what is necessary.</p>
        <p class="mt-3">The responsible operator is the person or campus office that determines how this deployment uses personal information. A verified operator name, Data Protection Officer, and dedicated privacy contact have not been provided for publication here. See section 9 for how to raise a request. This page does not claim institutional approval or National Privacy Commission certification.</p>
    </section>

    <section aria-labelledby="privacy-collection">
        <h2 id="privacy-collection" class="text-xl font-extrabold text-[#252a3d]">2. Information processed</h2>
        <ul class="mt-3 list-disc space-y-3 pl-5">
            <li><strong class="font-bold text-[#252a3d]">Incident reports:</strong> incident category, reporter type (student, employee, or visitor), description, selected campus location, map-pin latitude and longitude when supplied, an optional photo, reference code, and submission time.</li>
            <li><strong class="font-bold text-[#252a3d]">Reporter details:</strong> first name, last name, and contact number if you choose to provide them. Leaving these fields blank does not guarantee anonymity because the report, photo, location, or technical records may identify a person.</li>
            <li><strong class="font-bold text-[#252a3d]">Staff accounts and response records:</strong> first and last name, email, account role, a password stored as a hash, profile changes, and incident status entries linked to the responding account and time.</li>
            <li><strong class="font-bold text-[#252a3d]">Notifications:</strong> incident and recipient identifiers, read/unread state, timestamps, and a Firebase browser installation identifier associated with the signed-in responder.</li>
            <li><strong class="font-bold text-[#252a3d]">Technical information:</strong> session identifiers, IP address, browser information, request activity, and security or error records used to operate the service and limit abusive sign-in attempts.</li>
        </ul>
        <p class="mt-3">The current reporting map uses a selected location or map pin; it does not continuously track your movements. Descriptions and images may reveal health information, allegations, or other sensitive personal information. Do not include passwords, identification documents, or unrelated private information.</p>
    </section>

    <section aria-labelledby="privacy-purposes">
        <h2 id="privacy-purposes" class="text-xl font-extrabold text-[#252a3d]">3. Purposes and lawful processing</h2>
        <p class="mt-3">Information is used to review reports, locate incidents, contact a reporter when details are supplied, coordinate and record responses, provide tracking updates, maintain accounts, deliver alerts, and protect the service.</p>
        <p class="mt-3">Processing needs an applicable basis under section 12 of RA 10173. Depending on the situation, this may be specific consent, a legal duty, or protection of vital interests. Sensitive information needs a separate applicable condition under section 13. Its life-and-health exception applies when the person cannot legally or physically express consent; it is not a general exemption for every report.</p>
        <p class="mt-3">Where consent is required, it must be obtained for the particular purpose and may be withdrawn. Submitting a report, reading this notice, or granting browser notification permission is not blanket consent for unrelated processing or a waiver of privacy rights.</p>
        <p class="mt-3"><a href="https://privacy.gov.ph/data-privacy-act/" class="font-bold text-[#606993] underline underline-offset-4">Read RA 10173 on the National Privacy Commission website</a>.</p>
    </section>

    <section aria-labelledby="privacy-access">
        <h2 id="privacy-access" class="text-xl font-extrabold text-[#252a3d]">4. Access, disclosure, and public tracking</h2>
        <p class="mt-3">Authenticated responders can review incident and reporter details, photos, and response history. Administrators and authorized technical personnel may need access for account administration, operation, or support. Any disclosure beyond the service must have an appropriate purpose and legal basis; a report is not permission for unrestricted sharing.</p>
        <div class="mt-4 rounded-2xl border border-[#e9dfc8] bg-[#fff6e3] p-5 text-[#876a31]">
            <p><strong class="font-bold text-[#252a3d]">Public tracking:</strong> signing in is not required to view a report using its reference code. The tracking page shows the incident category, location and any displayed map pin, reference code, time, and status progress. A reference code is not identity verification. Keep it private and do not post it publicly.</p>
            <p class="mt-3"><strong class="font-bold text-[#252a3d]">Photo access:</strong> uploads use public file storage. A person who obtains a working photo URL may be able to open it without an account. Avoid uploading confidential documents or images that expose unnecessary personal details.</p>
        </div>
    </section>

    <section aria-labelledby="privacy-providers">
        <h2 id="privacy-providers" class="text-xl font-extrabold text-[#252a3d]">5. Third-party services</h2>
        <div class="mt-4 space-y-4">
            <div class="rounded-2xl border border-[#e8e4d7] p-5">
                <h3 class="font-bold text-[#252a3d]">Google Firebase Cloud Messaging</h3>
                <p class="mt-2">Optional responder push notifications use Firebase installation identifiers, browser push subscriptions, and delivery information. Alert payloads include the incident category, location, reference code, internal incident and recipient identifiers, and an incident link. The sending code does not include the report photo, reporter contact number, or full description in the alert.</p>
                <p class="mt-2">Alerts may appear in the device notification center or on a lock screen, depending on device settings. Enable them only on a device you trust. Browser permission can be revoked; logging out removes that browser's account association, while other registered devices remain. Already delivered alerts are not recalled.</p>
                <a href="https://firebase.google.com/support/privacy" class="mt-2 inline-block font-bold text-[#606993] underline underline-offset-4">Firebase privacy information</a>
            </div>
            <div class="rounded-2xl border border-[#e8e4d7] p-5">
                <h3 class="font-bold text-[#252a3d]">OpenStreetMap and Leaflet maps</h3>
                <p class="mt-2">Maps use Leaflet and map tiles requested from OpenStreetMap. The tile provider receives network information such as your IP address and requested map areas, which can indicate the area being viewed. Opening an external map link can include coordinates. The application does not deliberately send reporter names or report descriptions in tile requests.</p>
                <a href="https://osmfoundation.org/wiki/Privacy_Policy" class="mt-2 inline-block font-bold text-[#606993] underline underline-offset-4">OpenStreetMap Foundation Privacy Policy</a>
            </div>
            <div class="rounded-2xl border border-[#e8e4d7] p-5">
                <h3 class="font-bold text-[#252a3d]">Fonts, icons, and browser libraries</h3>
                <p class="mt-2">Pages load fonts from Google Fonts and browser resources from providers including Google, unpkg, jsDelivr, and cdnjs (for maps, icons, and interface alerts). These requests expose network and browser details, and may include referrer information, under the provider's own practices.</p>
                <p class="mt-2">External providers may process information outside the Philippines. No particular hosting country or provider agreement is represented by this notice. Responsibility for lawful transfers and appropriate safeguards remains with the responsible operator.</p>
            </div>
        </div>
    </section>

    <section id="cookies" aria-labelledby="privacy-cookies">
        <h2 id="privacy-cookies" class="text-xl font-extrabold text-[#252a3d]">6. Essential cookies and browser storage</h2>
        <p class="mt-3">CampusAlert uses Laravel session and request-security cookies to maintain sign-in and session state and help protect form requests against forgery. Session and rate-limit information may also be held on the server. Cookie duration depends on the configured session settings; this notice does not promise a fixed expiry period.</p>
        <p class="mt-3">Firebase uses browser storage, including IndexedDB, and a service worker to maintain installation and push-subscription information. Browsers also cache fonts, scripts, and map tiles. These are distinct from advertising cookies. The current application does not initialize Google Analytics or an advertising tracker.</p>
        <p class="mt-3">You can manage cookies, site storage, and notification permission in your browser settings. Blocking essential cookies can prevent sign-in or report submission. Clearing notification storage may require enabling alerts again. Disabling alerts does not prevent you from using the saved notification inbox when signed in. Essential-cookie information is included here; there is no separate Cookie Policy.</p>
    </section>

    <section aria-labelledby="privacy-retention">
        <h2 id="privacy-retention" class="text-xl font-extrabold text-[#252a3d]">7. Retention and deletion</h2>
        <p class="mt-3">Personal information should be kept only while necessary for the stated purpose, applicable legal duties, or lawful claims, and then securely deleted or anonymized as appropriate. A verified institutional retention schedule has not been provided, and incident records do not currently have automatic expiry. No fixed number of days or years is promised here.</p>
        <p class="mt-3">Deleting an inbox notification does not delete its incident, photo, reporter details, or status history. Logout removes the current browser's saved push association. Browser or provider-held information follows the relevant browser controls and provider practices.</p>
        <p class="mt-3"><a href="https://privacy.gov.ph/implementing-rules-regulations-data-privacy-act-%202012/" class="font-bold text-[#606993] underline underline-offset-4">Read the Data Privacy Act Implementing Rules and Regulations</a>.</p>
    </section>

    <section aria-labelledby="privacy-security">
        <h2 id="privacy-security" class="text-xl font-extrabold text-[#252a3d]">8. Security and your choices</h2>
        <p class="mt-3">The application uses password hashing, authenticated role checks for staff features, request validation, and form-request protection. These controls do not make every report or attachment private: the public tracking and photo-link limits described above still apply. No online service can promise complete security.</p>
        <p class="mt-3">Keep your account password and reference codes private, sign out on shared devices, and review notification previews before enabling alerts. Providing optional contact details may help responders follow up; choosing not to provide them can limit that follow-up.</p>
    </section>

    <section aria-labelledby="privacy-rights">
        <h2 id="privacy-rights" class="text-xl font-extrabold text-[#252a3d]">9. Your rights and privacy requests</h2>
        <p class="mt-3">Subject to the Act's conditions and exceptions, you may ask about processing, access or correct your information, object, withdraw consent where it is the basis, seek erasure or blocking, and request portability where applicable. You may also pursue compensation where legally available or complain to the National Privacy Commission.</p>
        <p class="mt-3">No verified privacy representative or dedicated privacy contact is currently published on this site. Ask the campus office or staff member that directed you to CampusAlert to identify the responsible operator and its official privacy-request channel. Avoid sending identification documents or sensitive report details to an unverified contact.</p>
        <p class="mt-3">A request may require proportionate identity checks and review of legal retention duties and other people's rights. This notice does not promise automatic deletion or an unverified response deadline. For independent guidance and complaint information, use the <a href="https://privacy.gov.ph/data-subject-rights/" class="font-bold text-[#606993] underline underline-offset-4">National Privacy Commission's data-subject rights page</a>.</p>
    </section>

    <section aria-labelledby="privacy-updates">
        <h2 id="privacy-updates" class="text-xl font-extrabold text-[#252a3d]">10. Updates to this notice</h2>
        <p class="mt-3">The date above identifies this version. The notice should be updated when collection, recipients, integrations, or processing purposes change. A revised notice does not itself authorize new processing or replace consent where consent is legally required.</p>
        <p class="mt-3">For responsible reporting and account use, also read the <a href="{{ route('terms-of-use') }}" class="font-bold text-[#606993] underline underline-offset-4">Terms of Use</a>.</p>
    </section>
</x-legal-layout>
