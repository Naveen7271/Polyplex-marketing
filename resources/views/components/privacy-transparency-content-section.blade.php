{{--
Privacy & Transparency Content Section
Displays Sections 1 through 13 matching the uploaded screenshots.
--}}
<section id="privacy-transparency-content" class="w-full bg-white py-14 sm:py-20 lg:py-24 selection:bg-blue-100">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-12 sm:space-y-14 text-slate-800 font-sans">

            {{-- 1. Information we collect --}}
            <article class="space-y-5">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    1. Information we collect
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    We may collect the following categories of information when you visit or interact with our website:
                </p>

                <div class="pt-1 space-y-3">
                    <h3 class="font-heading font-semibold text-base sm:text-[17px] text-[#0E4174]">
                        Personal information provided by you
                    </h3>
                    <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        When you fill out an enquiry form, contact us or request information about our services, we may collect:
                    </p>
                    <ul class="space-y-2 pl-1">
                        @foreach ([
                            'Name',
                            'Email address',
                            'Phone number',
                            'Office or business address',
                            'Other contact details and information voluntarily shared with us',
                        ] as $item)
                            <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed text-[#0E4174]">
                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="pt-1 space-y-3">
                    <h3 class="font-heading font-semibold text-base sm:text-[17px] text-[#0E4174]">
                        Automatically collected information
                    </h3>
                    <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        When you visit our website, certain technical information may be collected automatically through our web servers, cookies and similar technologies, including:
                    </p>
                    <ul class="space-y-2 pl-1">
                        @foreach ([
                            'IP address and network location',
                            'Browser type and version',
                            'Operating system and device information',
                            'Date and time of website visits',
                            'Pages visited and browsing activity',
                            'Referring website or URL',
                            'Screen resolution and browser capabilities',
                            'JavaScript support and other technical information',
                        ] as $item)
                            <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed text-[#0E4174]">
                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed pt-1">
                        Where applicable, IP addresses may be anonymised for website analytics and performance measurement.
                    </p>
                </div>

                <div class="pt-1 space-y-3">
                    <h3 class="font-heading font-semibold text-base sm:text-[17px] text-[#0E4174]">
                        Information from third parties
                    </h3>
                    <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        We may receive relevant information from marketing partners, service providers or publicly available sources to support our business activities and improve our services.
                    </p>
                </div>
            </article>

            {{-- 2. How we use your information --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    2. How we use your information
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    We may use the information collected for the following purposes:
                </p>
                <ul class="space-y-2 pl-1">
                    @foreach ([
                        'To respond to enquiries and provide customer support.',
                        'To process requests and deliver services.',
                        'To communicate relevant product information, updates and announcements.',
                        'To send promotional communications and newsletters, where permitted and with your consent where required.',
                        'To monitor website performance and improve user experience.',
                        'To analyse website usage and understand visitor preferences.',
                        'To maintain website security and prevent misuse.',
                        'To comply with applicable legal and regulatory obligations.',
                    ] as $item)
                        <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed text-[#0E4174]">
                            <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>

            {{-- 3. Legal basis for processing --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    3. Legal basis for processing
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    Where required under applicable data protection laws, we process personal information on one or more of the following legal bases:
                </p>
                <ul class="space-y-2 pl-1">
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Consent:</strong> Where you have provided consent for a specific purpose.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Legitimate Interests:</strong> Where processing is necessary for our legitimate business interests, provided these do not override your rights and freedoms.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Contractual Necessity:</strong> Where processing is necessary to respond to your requests or fulfil contractual obligations.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Legal Obligations:</strong> Where processing is required to comply with applicable laws and regulations.</span>
                    </li>
                </ul>
            </article>

            {{-- 4. Sharing of information --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    4. Sharing of information
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    We do not sell your personal information to third parties.<br>
                    However, we may share information with the following categories of recipients where necessary:
                </p>
                <ul class="space-y-2 pl-1">
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Service Providers:</strong> Third-party providers supporting website analytics, marketing, logistics, information technology and customer support.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Business Partners:</strong> Relevant partners involved in providing services or supporting business activities, including co-branded initiatives where applicable.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Legal and Regulatory Authorities:</strong> Where disclosure is required by law, regulation or a valid legal process, or to protect our legal rights.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Business Transfers:</strong> In connection with a merger, acquisition, restructuring or sale of business assets.</span>
                    </li>
                </ul>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed pt-1">
                    Where third-party service providers process personal information on our behalf, we take appropriate steps to ensure that they handle the information in accordance with our instructions and applicable data protection requirements.
                </p>
            </article>

            {{-- 5. Cookies and website tracking --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    5. Cookies and website tracking
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    Our website uses cookies and similar technologies to improve browsing experience, understand website usage and support website functionality. We may also use web analytics services, including Google Analytics, to understand visitor behaviour and improve website performance. Where enabled, these services may collect technical information such as browser details, device information and anonymised IP addresses.<br>
                    You can manage or disable cookies through your browser settings. Please note that disabling certain cookies may affect the functionality and performance of some website features.
                </p>
            </article>

            {{-- 6. Data security --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    6. Data security
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    We implement appropriate technical and organisational measures to protect personal information against unauthorised access, disclosure, alteration, misuse or loss.<br>
                    Access to personal information is restricted to authorised personnel and service providers who require it for legitimate business purposes.<br>
                    Our website may use SSL or TLS encryption to protect information transmitted through the website. You can identify an encrypted connection through the HTTPS prefix and the lock symbol displayed in your browser.<br>
                    Although we take reasonable measures to safeguard information, no method of transmission or electronic storage can be guaranteed to be completely secure.
                </p>
            </article>

            {{-- 7. Data retention --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    7. Data retention
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    We retain personal information only for as long as necessary to fulfil the purposes for which it was collected, including responding to enquiries, providing services, meeting business requirements and complying with applicable legal obligations.<br>
                    Once the information is no longer required, it will be securely deleted, anonymised or otherwise handled in accordance with applicable requirements.
                </p>
            </article>

            {{-- 8. External links --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    8. External links
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    Our website may contain links to third-party websites or external platforms. These websites operate independently and may have their own privacy policies and practices.<br>
                    We do not control or take responsibility for the privacy practices of third-party websites. We encourage you to review their privacy policies before sharing any personal information.
                </p>
            </article>

            {{-- 9. Your privacy rights --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    9. Your privacy rights
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    Subject to applicable data protection laws, you may have the right to:
                </p>
                <ul class="space-y-2 pl-1">
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Right to Access:</strong> Request access to the personal information we hold about you.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Right to Rectification:</strong> Request correction of inaccurate or incomplete personal information.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Right to Erasure:</strong> Request deletion of your personal information where legally applicable.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Right to Withdraw Consent:</strong> Withdraw consent for processing activities based on your consent.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Right to Restrict Processing:</strong> Request restrictions on certain processing activities where applicable.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Right to Data Portability:</strong> Request a copy of your personal information in a suitable format, where applicable.</span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span><strong class="font-semibold text-[#0E4174]">Right to Object:</strong> Object to certain processing activities, including processing based on legitimate interests, where permitted by law.</span>
                    </li>
                </ul>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed pt-1">
                    To exercise these rights, you may contact us using the details provided below. We may need to verify your identity before processing your request.
                </p>
            </article>

            {{-- 10. Personal data breaches --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    10. Personal data breaches
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    In the event of a personal data breach, we will take appropriate steps to investigate, contain and address the incident in accordance with applicable data protection laws.<br>
                    Where required, affected individuals and relevant authorities will be notified within the timelines prescribed by applicable law.
                </p>
            </article>

            {{-- 11. Changes to this privacy policy --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    11. Changes to this privacy policy
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    We may update this Privacy Policy periodically to reflect changes in our business practices, website functionality or applicable legal requirements.<br>
                    Any material changes will be communicated through a prominent notice on our website or other appropriate communication channels.<br>
                    We encourage you to review this page periodically to stay informed about how we protect your personal information.
                </p>
            </article>

            {{-- 12. Contact us --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    12. Contact us
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    If you have any questions about this Privacy Policy, our data processing practices or wish to exercise your privacy rights, please contact us:
                </p>
                <ul class="space-y-2.5 pl-1">
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span>
                            <span class="font-medium text-[#0E4174]">Email:</span>
                            <a href="mailto:corp@technovaprintrite.com" class="text-slate-900 hover:text-[#0E4174] hover:underline transition-colors ml-1">corp@technovaprintrite.com</a>
                        </span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span>
                            <span class="font-medium text-[#0E4174]">For EU Residents:</span> For privacy-related queries concerning the relevant European entity, you may contact:
                        </span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span>
                            <span class="font-medium text-[#0E4174]">Data Protection Officer</span> - Polyplex Europa Polyester Film Sanayi Ve Ticaret Anonim Sirketi Karamehmet Mh. Avrupa Serbest Bölgesi 3. Sokak No: 4 Ergene/Tekirdag, Turkey
                        </span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span>
                            <span class="font-medium text-[#0E4174]">Effective Date:</span> 5th Nov 2026
                        </span>
                    </li>
                    <li class="flex items-start gap-3 text-[14.5px] sm:text-[15.5px] leading-relaxed">
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-700 shrink-0 mt-2.5" aria-hidden="true"></span>
                        <span>
                            <span class="font-medium text-[#0E4174]">Last Updated:</span> 5th Nov 2026
                        </span>
                    </li>
                </ul>
            </article>

            {{-- 13. Product-page Qualification note --}}
            <article class="space-y-4">
                <h2 class="font-heading font-semibold text-2xl sm:text-[26px] md:text-[28px] text-[#0E4174] tracking-tight leading-snug">
                    13. Product-page Qualification note
                </h2>
                <p class="text-[14.5px] sm:text-[15.5px] leading-relaxed">
                    Product selection, availability and suitability may vary by grade and application. For current technical data and printing compatibility, consult the relevant product document or contact our team.
                </p>
            </article>

        </div>
    </div>
</section>
