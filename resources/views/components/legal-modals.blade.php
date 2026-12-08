
<div
    x-data="{ activeModal: null }"
    @open-privacy.window="activeModal = 'privacy'"
    @open-terms.window="activeModal = 'terms'"
    @keydown.escape.window="activeModal = null"
>
    <style>
        [x-cloak] { display: none !important; }

        .legal-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .legal-scroll::-webkit-scrollbar-track {
            background: #111815;
        }

        .legal-scroll::-webkit-scrollbar-thumb {
            background: #0FA968;
            border-radius: 10px;
        }

        .legal-heading {
            color: #0FA968;
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .legal-paragraph {
            color: #A7B2AC;
            font-size: 13px;
            line-height: 1.8;
        }
    </style>

    <!-- Privacy Policy Modal -->
    <div
        x-cloak
        x-show="activeModal === 'privacy'"
        x-transition.opacity.duration.200ms
        class="fixed inset-0 z-[9999] flex items-center justify-center p-3 sm:p-6"
        style="background: rgba(0,0,0,0.82); backdrop-filter: blur(9px);"
        @click.self="activeModal = null"
    >
        <div
            x-show="activeModal === 'privacy'"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-5 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            class="w-full max-w-2xl max-h-[88vh] flex flex-col overflow-hidden rounded-2xl border border-white/10 shadow-2xl"
            style="background: #0A0E0C;"
        >
            <!-- Header -->
            <div class="relative p-6 sm:p-8 border-b border-white/10"
                 style="background: linear-gradient(135deg, #101D16, #0A0E0C);">

                <button
                    @click="activeModal = null"
                    class="absolute top-5 right-5 text-gray-400 hover:text-white transition"
                    aria-label="Close privacy policy"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center"
                         style="background: rgba(15,169,104,.15);">
                        <svg class="w-6 h-6" style="color:#0FA968"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8" d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>
                    <span class="text-xs font-bold tracking-[.2em]"
                          style="color:#0FA968;">FITELITE</span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-bold text-white">
                    Privacy Policy
                </h2>
                <p class="text-sm text-gray-400 mt-2">
                    Your privacy matters. Here's how we handle your information.
                </p>
            </div>

            <!-- Scrollable Content -->
            <div class="legal-scroll overflow-y-auto flex-1 p-6 sm:p-8 space-y-6">

                <section>
                    <h3 class="legal-heading">01. Information We Collect</h3>
                    <p class="legal-paragraph">
                        When you use FitElite, we may collect personal information
                        including your name, email address, phone number, shipping
                        address, account details, and order history.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">02. How We Use Your Information</h3>
                    <p class="legal-paragraph">
                        We use your information to manage your account, process
                        purchases, arrange deliveries, provide customer support,
                        improve our services, and personalize your shopping
                        experience.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">03. Payment Information</h3>
                    <p class="legal-paragraph">
                        Payments may be processed through third-party payment
                        providers such as Stripe. Payment processing is subject
                        to the provider's privacy and security policies. FitElite
                        does not intentionally store complete payment card details
                        on its own servers.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">04. Cookies and Website Data</h3>
                    <p class="legal-paragraph">
                        FitElite may use cookies and session technologies to
                        maintain login sessions, remember preferences, support
                        shopping cart functionality, and improve website
                        performance.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">05. AI and Recommendation Features</h3>
                    <p class="legal-paragraph">
                        FitElite may use AI-powered features and recommendation
                        systems to provide product suggestions and improve your
                        shopping experience. Information submitted to AI features
                        may be processed by the relevant service providers
                        according to their policies.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">06. Data Security</h3>
                    <p class="legal-paragraph">
                        We take reasonable technical and organizational measures
                        to protect your personal information against unauthorized
                        access, alteration, disclosure, or destruction.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">07. Third-Party Services</h3>
                    <p class="legal-paragraph">
                        We may use third-party services for payment processing,
                        email communication, hosting, and AI functionality.
                        These services may process information necessary to
                        provide their respective services.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">08. Your Privacy Rights</h3>
                    <p class="legal-paragraph">
                        You may contact us to request access to, correction of,
                        or deletion of your personal information, subject to
                        applicable legal requirements and legitimate business
                        record-retention obligations.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">09. Policy Updates</h3>
                    <p class="legal-paragraph">
                        We may update this Privacy Policy when our services or
                        legal requirements change. Updated versions will be
                        published on this website.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">10. Contact Us</h3>
                    <p class="legal-paragraph">
                        If you have questions about this Privacy Policy or
                        how your information is handled, please contact the
                        FitElite support team through our website.
                    </p>
                </section>

                <p class="text-xs text-gray-500 pt-3 border-t border-white/10">
                    Last updated: December 2026
                </p>
            </div>

            <!-- Footer -->
            <div class="p-5 sm:px-8 border-t border-white/10 flex items-center justify-between gap-3">
                <span class="text-xs text-gray-500">FITELITE © 2026</span>
                <button
                    @click="activeModal = null"
                    class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white transition hover:brightness-110"
                    style="background:#0FA968;"
                >
                    I Understand
                </button>
            </div>
        </div>
    </div>


    <!-- Terms of Service Modal -->
    <div
        x-cloak
        x-show="activeModal === 'terms'"
        x-transition.opacity.duration.200ms
        class="fixed inset-0 z-[9999] flex items-center justify-center p-3 sm:p-6"
        style="background: rgba(0,0,0,0.82); backdrop-filter: blur(9px);"
        @click.self="activeModal = null"
    >
        <div
            x-show="activeModal === 'terms'"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-5 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            class="w-full max-w-2xl max-h-[88vh] flex flex-col overflow-hidden rounded-2xl border border-white/10 shadow-2xl"
            style="background:#0A0E0C;"
        >
            <!-- Header -->
            <div class="relative p-6 sm:p-8 border-b border-white/10"
                 style="background:linear-gradient(135deg,#101D16,#0A0E0C);">

                <button
                    @click="activeModal = null"
                    class="absolute top-5 right-5 text-gray-400 hover:text-white transition"
                    aria-label="Close terms of service"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <div class="flex items-center gap-3 mb-4">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center"
                         style="background:rgba(15,169,104,.15);">
                        <svg class="w-6 h-6" style="color:#0FA968"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M8 4h8l4 4v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8" d="M8 12h8M8 16h8M14 4v4h4"/>
                        </svg>
                    </div>
                    <span class="text-xs font-bold tracking-[.2em]"
                          style="color:#0FA968;">FITELITE</span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-bold text-white">
                    Terms of Service
                </h2>
                <p class="text-sm text-gray-400 mt-2">
                    The guidelines for using the FitElite platform.
                </p>
            </div>

            <!-- Scrollable Content -->
            <div class="legal-scroll overflow-y-auto flex-1 p-6 sm:p-8 space-y-6">

                <section>
                    <h3 class="legal-heading">01. Acceptance of Terms</h3>
                    <p class="legal-paragraph">
                        By accessing or using FitElite, you agree to these
                        Terms of Service. If you do not agree, please
                        discontinue using the platform.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">02. User Accounts</h3>
                    <p class="legal-paragraph">
                        Users must provide accurate information when creating
                        an account. You are responsible for maintaining the
                        confidentiality of your login credentials and for
                        activities conducted through your account.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">03. Products and Availability</h3>
                    <p class="legal-paragraph">
                        FitElite offers fitness equipment, supplements,
                        sportswear, and related products. Product availability,
                        descriptions, images, and prices may change. Orders
                        remain subject to stock availability.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">04. Orders and Payments</h3>
                    <p class="legal-paragraph">
                        Customers must provide accurate order and delivery
                        information. Orders may be cancelled where necessary
                        due to payment issues, suspected fraudulent activity,
                        pricing errors, or unavailable stock, subject to
                        applicable consumer laws.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">05. Shipping and Delivery</h3>
                    <p class="legal-paragraph">
                        Shipping fees and delivery information are displayed
                        during checkout. Delivery estimates are not guaranteed
                        and may be affected by courier delays or other
                        circumstances beyond our control.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">06. Returns and Refunds</h3>
                    <p class="legal-paragraph">
                        Returns, exchanges, and refunds are subject to the
                        FitElite return and refund policy. Customers should
                        contact support for assistance with damaged, incorrect,
                        or defective orders.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">07. Acceptable Website Use</h3>
                    <p class="legal-paragraph">
                        Users must not attempt unauthorized access, interfere
                        with website functionality, introduce malicious code,
                        misuse other accounts, or engage in fraudulent
                        activities.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">08. AI and Fitness Information</h3>
                    <p class="legal-paragraph">
                        AI-powered recommendations, fitness suggestions, and
                        product matching features are provided for general
                        informational purposes. They are not a substitute for
                        professional medical advice, diagnosis, or treatment.
                        Users should consult qualified professionals before
                        making health or exercise decisions.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">09. Intellectual Property</h3>
                    <p class="legal-paragraph">
                        Website content, branding, graphics, designs, and
                        original materials belong to FitElite or their
                        respective owners and may not be reproduced or
                        distributed without permission.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">10. Limitation of Liability</h3>
                    <p class="legal-paragraph">
                        To the extent permitted by applicable law, FitElite
                        is not liable for indirect losses arising from website
                        interruptions, unauthorized misuse, or circumstances
                        beyond its reasonable control. Nothing in these terms
                        excludes liability that cannot legally be excluded.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">11. Changes to These Terms</h3>
                    <p class="legal-paragraph">
                        FitElite may update these Terms of Service from time
                        to time. Changes will be published on the website.
                        Where required by law, users will be notified of
                        material changes.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">12. Governing Law</h3>
                    <p class="legal-paragraph">
                        These terms are subject to applicable laws of Pakistan
                        and the jurisdiction of competent courts, subject to
                        applicable consumer protection requirements.
                    </p>
                </section>

                <section>
                    <h3 class="legal-heading">13. Contact Us</h3>
                    <p class="legal-paragraph">
                        For questions regarding these Terms of Service,
                        please contact the FitElite support team through
                        our website.
                    </p>
                </section>

                <p class="text-xs text-gray-500 pt-3 border-t border-white/10">
                    Last updated: December 2026
                </p>
            </div>

            <!-- Footer -->
            <div class="p-5 sm:px-8 border-t border-white/10 flex items-center justify-between gap-3">
                <span class="text-xs text-gray-500">FITELITE © 2026</span>
                <button
                    @click="activeModal = null"
                    class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white transition hover:brightness-110"
                    style="background:#0FA968;"
                >
                    I Agree
                </button>
            </div>
        </div>
    </div>
</div>
