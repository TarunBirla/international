<!-- Reusable IndiaMART-Style RFQ (Post Requirement) Modal Component -->
<!-- Fully Responsive across All Laptop Screens & All Mobile Devices -->
<div id="rfqModal" 
     class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/75 backdrop-blur-xs flex items-center justify-center p-2.5 sm:p-4 md:p-6 opacity-0 pointer-events-none transition-all duration-300 ease-out" 
     role="dialog" 
     aria-modal="true" 
     aria-labelledby="rfqModalTitle">

    <!-- Backdrop Click Area -->
    <div class="fixed inset-0 -z-10" onclick="window.closeRfqModal()" aria-hidden="true"></div>

    <!-- Modal Card (Width expanded to max-w-4xl for laptop screens, max-h-[92vh] with internal scrolling) -->
    <div id="rfqModalCard"
         class="relative w-full max-w-lg md:max-w-3xl lg:max-w-4xl xl:max-w-4xl bg-white rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-200/90 overflow-hidden transform scale-95 transition-all duration-300 ease-out my-auto flex flex-col max-h-[92vh] sm:max-h-[90vh]">
        
        <!-- Top Gradient Accent Bar -->
        <div class="h-2 w-full bg-gradient-to-r from-amber-500 via-orange-500 to-emerald-600 flex-shrink-0"></div>

        <!-- Sticky Modal Header (Never scrolls away on laptops or phones) -->
        <div class="px-4 sm:px-7 py-3.5 sm:py-4.5 bg-white border-b border-slate-100 flex items-center justify-between flex-shrink-0 z-10">
            <div class="space-y-0.5 sm:space-y-1 pr-3">
                <div class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                    <i class="fa-solid fa-bolt text-amber-500"></i>
                    <span>Free Sourcing • Quotes in 24h</span>
                </div>
                <h3 id="rfqModalTitle" class="text-lg sm:text-2xl font-black text-slate-900 tracking-tight leading-tight">
                    Tell us what you need
                </h3>
                <p class="text-[11px] sm:text-xs text-slate-500 leading-snug line-clamp-1 sm:line-clamp-none">
                    Submit your requirement and get competitive quotations directly from verified manufacturers.
                </p>
            </div>
            
            <!-- Close Button with ESC label for desktop -->
            <button type="button" 
                    onclick="window.closeRfqModal()" 
                    class="p-2 sm:p-2.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition focus:outline-none focus:ring-2 focus:ring-brand-500 flex-shrink-0 cursor-pointer" 
                    aria-label="Close modal">
                <i class="fa-solid fa-xmark text-lg sm:text-xl"></i>
            </button>
        </div>

        <!-- Scrollable Modal Body (Internal smooth scroll on short screens / laptops) -->
        <div id="rfqModalScrollBody" class="overflow-y-auto flex-1 p-4 sm:p-6 md:p-7 overscroll-contain">
            
            <!-- General Error Alert Box (if any) -->
            <div id="rfqGeneralError" class="hidden mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center space-x-2">
                <i class="fa-solid fa-triangle-exclamation text-rose-500 flex-shrink-0"></i>
                <span id="rfqGeneralErrorText">Please review the highlighted fields below.</span>
            </div>

            <!-- Form -->
            <form id="rfqForm" action="{{ route('rfqs.store') }}" method="POST">
                @csrf

                <!-- Laptop 2-Column Grid Layout (Single Column on Mobile) -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 sm:gap-6">
                    
                    <!-- Left Column (Product & Requirement Details) -->
                    <div class="md:col-span-7 space-y-3.5 sm:space-y-4">
                        
                        <!-- 1. Product Name -->
                        <div>
                            <label for="rfq_product_name" class="block text-xs font-bold text-slate-800 mb-1">
                                What product or machine do you want to buy? <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-box text-xs"></i>
                                </span>
                                <input type="text" 
                                       id="rfq_product_name" 
                                       name="product_name" 
                                       required 
                                       placeholder="e.g. CNC Lathe Machine, Solar Inverter, TMT Bars, Packaging Boxes..." 
                                       class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                            </div>
                            <p id="error-product_name" class="hidden text-[11px] font-semibold text-rose-600 mt-1"></p>
                        </div>

                        <!-- 2. Quantity & Unit -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="rfq_quantity" class="block text-xs font-bold text-slate-800 mb-1">
                                    Estimated Quantity <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <i class="fa-solid fa-arrow-up-1-9 text-xs"></i>
                                    </span>
                                    <input type="number" 
                                           id="rfq_quantity" 
                                           name="quantity" 
                                           min="1" 
                                           value="10" 
                                           required 
                                           placeholder="10" 
                                           class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                                </div>
                                <p id="error-quantity" class="hidden text-[11px] font-semibold text-rose-600 mt-1"></p>
                            </div>

                            <div>
                                <label for="rfq_unit" class="block text-xs font-bold text-slate-800 mb-1">
                                    Unit of Measure <span class="text-rose-500">*</span>
                                </label>
                                <select id="rfq_unit" 
                                        name="unit" 
                                        required 
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition cursor-pointer">
                                    <option value="Pieces">Pieces</option>
                                    <option value="Units">Units</option>
                                    <option value="Sets">Sets</option>
                                    <option value="Metric Tons">Metric Tons</option>
                                    <option value="Bundles">Bundles</option>
                                    <option value="Boxes">Boxes</option>
                                    <option value="Meters">Meters</option>
                                    <option value="Kilograms">Kilograms (Kg)</option>
                                </select>
                                <p id="error-unit" class="hidden text-[11px] font-semibold text-rose-600 mt-1"></p>
                            </div>
                        </div>

                        <!-- 3. Currency & Destination -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="rfq_currency" class="block text-xs font-bold text-slate-800 mb-1">
                                    Preferred Currency
                                </label>
                                <select id="rfq_currency" 
                                        name="currency" 
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition cursor-pointer">
                                    <option value="GBP">GBP (£ - British Pound)</option>
                                    <option value="USD">USD ($ - US Dollar)</option>
                                    <option value="EUR">EUR (€ - Euro)</option>
                                </select>
                                <p id="error-currency" class="hidden text-[11px] font-semibold text-rose-600 mt-1"></p>
                            </div>

                            <div>
                                <label for="rfq_destination" class="block text-xs font-bold text-slate-800 mb-1">
                                    Destination Country / Port
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <i class="fa-solid fa-location-dot text-xs"></i>
                                    </span>
                                    <input type="text" 
                                           id="rfq_destination" 
                                           name="destination_country" 
                                           value="United Kingdom" 
                                           placeholder="e.g. United Kingdom, London, Felixstowe..." 
                                           class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                                </div>
                                <p id="error-destination_country" class="hidden text-[11px] font-semibold text-rose-600 mt-1"></p>
                            </div>
                        </div>

                        <!-- 4. Buyer Contact Details (Guest vs Auth) -->
                        @guest
                            <div class="p-3.5 sm:p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-slate-900 flex items-center space-x-1.5">
                                        <i class="fa-solid fa-address-card text-brand-600"></i>
                                        <span>Your Contact Details</span>
                                    </span>
                                    <span class="text-[10px] text-slate-500 flex items-center">
                                        <i class="fa-solid fa-lock mr-1 text-slate-400"></i> Verified Suppliers Only
                                    </span>
                                </div>

                                <div>
                                    <label for="rfq_name" class="block text-[11px] font-bold text-slate-700 mb-1">
                                        Your Full Name <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="rfq_name" 
                                           name="name" 
                                           required 
                                           placeholder="e.g. John Smith" 
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-base sm:text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                                    <p id="error-name" class="hidden text-[11px] font-semibold text-rose-600 mt-1"></p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label for="rfq_email" class="block text-[11px] font-bold text-slate-700 mb-1">
                                            Email Address <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="email" 
                                               id="rfq_email" 
                                               name="email" 
                                               required 
                                               placeholder="john@example.com" 
                                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-base sm:text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                                        <p id="error-email" class="hidden text-[11px] font-semibold text-rose-600 mt-1"></p>
                                    </div>
                                    <div>
                                        <label for="rfq_phone" class="block text-[11px] font-bold text-slate-700 mb-1">
                                            Phone Number <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="tel" 
                                               id="rfq_phone" 
                                               name="phone" 
                                               required 
                                               placeholder="+44 7911 123456" 
                                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-base sm:text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                                        <p id="error-phone" class="hidden text-[11px] font-semibold text-rose-600 mt-1"></p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="p-3 rounded-xl bg-brand-50/70 border border-brand-100 flex items-center justify-between text-xs text-brand-900">
                                <div class="flex items-center space-x-2">
                                    <div class="w-7 h-7 rounded-full bg-brand-700 text-white font-bold flex items-center justify-center text-[11px]">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="font-bold">{{ Auth::user()->name }}</span>
                                        <span class="text-brand-700 text-[11px] block">{{ Auth::user()->email }}</span>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-brand-200 text-brand-800 uppercase">
                                    Verified Buyer
                                </span>
                            </div>
                        @endguest

                    </div>

                    <!-- Right Column (Specifications + Trust Card + Submit) -->
                    <div class="md:col-span-5 flex flex-col justify-between space-y-3.5 sm:space-y-4">
                        
                        <!-- 5. Requirement Details / Technical Specifications -->
                        <div>
                            <label for="rfq_details" class="block text-xs font-bold text-slate-800 mb-1 flex justify-between items-center">
                                <span>Details & Specifications</span>
                                <span id="rfqCharCounter" class="text-[10px] text-slate-400 font-normal">0/500</span>
                            </label>
                            <textarea id="rfq_details" 
                                      name="technical_specifications" 
                                      rows="5" 
                                      maxlength="500" 
                                      placeholder="Provide details like material grade, dimensions, voltage, packing requirements, delivery deadline or any custom branding..." 
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition resize-y"></textarea>
                            <p id="error-technical_specifications" class="hidden text-[11px] font-semibold text-rose-600 mt-1"></p>
                        </div>

                        <!-- 6. Trust & Benefits Strip (IndiaMART Style) -->
                        <div class="p-3.5 rounded-2xl bg-gradient-to-br from-amber-50/80 to-orange-50/50 border border-amber-200/60 space-y-2">
                            <span class="text-[11px] font-extrabold text-amber-900 uppercase tracking-wider block">
                                <i class="fa-solid fa-shield-check text-emerald-600 mr-1"></i> Why Post on Mart?
                            </span>
                            <ul class="text-[11px] text-slate-600 space-y-1.5 font-medium">
                                <li class="flex items-center space-x-1.5">
                                    <i class="fa-solid fa-circle-check text-emerald-500 text-[10px]"></i>
                                    <span>Direct quotes from verified factories</span>
                                </li>
                                <li class="flex items-center space-x-1.5">
                                    <i class="fa-solid fa-circle-check text-emerald-500 text-[10px]"></i>
                                    <span>Compare prices with zero middlemen</span>
                                </li>
                                <li class="flex items-center space-x-1.5">
                                    <i class="fa-solid fa-circle-check text-emerald-500 text-[10px]"></i>
                                    <span>Free requirement posting with escrow support</span>
                                </li>
                            </ul>
                        </div>

                        <!-- 7. Terms Checkbox -->
                        <div class="flex items-start space-x-2 pt-1">
                            <input type="checkbox" 
                                   id="rfq_terms" 
                                   name="terms" 
                                   required 
                                   checked 
                                   class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500 cursor-pointer">
                            <label for="rfq_terms" class="text-[11px] text-slate-500 leading-tight cursor-pointer">
                                I agree to the <a href="#" class="text-brand-700 hover:underline">Terms of Service</a> & <a href="#" class="text-brand-700 hover:underline">Privacy Policy</a> and allow verified suppliers to contact me.
                            </label>
                        </div>

                        <!-- 8. Submit Button -->
                        <div>
                            <button type="submit" 
                                    id="rfqSubmitBtn" 
                                    class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 hover:from-amber-600 hover:to-orange-600 text-white font-black text-sm sm:text-base shadow-xl shadow-orange-500/30 hover:shadow-orange-500/50 transition transform hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center space-x-2 cursor-pointer">
                                <span id="rfqBtnIcon"><i class="fa-solid fa-paper-plane"></i></span>
                                <span id="rfqBtnText">Submit Requirement & Get Quotes</span>
                                <span id="rfqBtnSpinner" class="hidden animate-spin"><i class="fa-solid fa-circle-notch"></i></span>
                            </button>
                        </div>

                        <!-- Micro trust badges -->
                        <div class="flex items-center justify-center space-x-3 text-[10px] text-slate-400 pt-0.5">
                            <span class="flex items-center"><i class="fa-solid fa-circle-check text-emerald-500 mr-1"></i> No Fees</span>
                            <span class="flex items-center"><i class="fa-solid fa-shield-halved text-blue-500 mr-1"></i> Safe Trade</span>
                            <span class="flex items-center"><i class="fa-solid fa-clock text-amber-500 mr-1"></i> Fast Quotes</span>
                        </div>

                    </div>

                </div>
            </form>

        </div>
    </div>
</div>

<!-- Floating "Post Requirement" Button (IndiaMART Style) -->
<div id="floatingRfqContainer" class="fixed bottom-5 right-5 sm:bottom-8 sm:right-8 z-40">
    <button type="button" 
            onclick="window.openRfqModal()" 
            class="group relative flex items-center space-x-2.5 px-4 sm:px-5 py-3 sm:py-3.5 bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 hover:from-amber-600 hover:to-orange-600 text-white font-extrabold text-xs sm:text-sm rounded-full shadow-2xl shadow-orange-500/40 hover:shadow-orange-500/60 transition transform hover:-translate-y-1 active:scale-95 cursor-pointer">
        
        <!-- Pulsing Ring -->
        <span class="absolute -inset-1 rounded-full bg-gradient-to-r from-amber-400 to-orange-500 opacity-40 blur-xs group-hover:opacity-75 animate-pulse"></span>
        
        <span class="relative w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/20 flex items-center justify-center text-white text-xs sm:text-sm">
            <i class="fa-solid fa-file-pen"></i>
        </span>
        <span class="relative font-black tracking-tight">Post Requirement</span>
    </button>
</div>

<!-- JavaScript Engine for Modal (AJAX, Focus Trap, Auto-fill, Inline Validation) -->
<script>
(function() {
    const modal = document.getElementById('rfqModal');
    const modalCard = document.getElementById('rfqModalCard');
    const scrollBody = document.getElementById('rfqModalScrollBody');
    const form = document.getElementById('rfqForm');
    const productNameInput = document.getElementById('rfq_product_name');
    const quantityInput = document.getElementById('rfq_quantity');
    const detailsInput = document.getElementById('rfq_details');
    const charCounter = document.getElementById('rfqCharCounter');
    const submitBtn = document.getElementById('rfqSubmitBtn');
    const btnIcon = document.getElementById('rfqBtnIcon');
    const btnText = document.getElementById('rfqBtnText');
    const btnSpinner = document.getElementById('rfqBtnSpinner');
    const generalError = document.getElementById('rfqGeneralError');
    const generalErrorText = document.getElementById('rfqGeneralErrorText');

    // Live character counter for details
    if (detailsInput && charCounter) {
        detailsInput.addEventListener('input', function() {
            charCounter.textContent = this.value.length + '/500';
        });
    }

    // Helper: Clear validation errors
    function clearErrors() {
        if (generalError) generalError.classList.add('hidden');
        document.querySelectorAll('#rfqForm p[id^="error-"]').forEach(el => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        document.querySelectorAll('#rfqForm input, #rfqForm select, #rfqForm textarea').forEach(el => {
            el.classList.remove('border-rose-500', 'focus:ring-rose-500', 'bg-rose-50/20');
        });
    }

    // Open Modal Function
    window.openRfqModal = function(productName = '') {
        if (!modal) return;
        clearErrors();

        if (productName && typeof productName === 'string') {
            productNameInput.value = productName.trim();
            setTimeout(() => quantityInput.focus(), 150);
        } else {
            productNameInput.value = '';
            setTimeout(() => productNameInput.focus(), 150);
        }

        // Reset scroll position of modal body to top
        if (scrollBody) scrollBody.scrollTop = 0;

        // Show Modal with Animation
        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100', 'pointer-events-auto');
        modalCard.classList.remove('scale-95');
        modalCard.classList.add('scale-100');
        document.body.style.overflow = 'hidden';
    };

    // Close Modal Function
    window.closeRfqModal = function() {
        if (!modal) return;
        modal.classList.remove('opacity-100', 'pointer-events-auto');
        modal.classList.add('opacity-0', 'pointer-events-none');
        modalCard.classList.remove('scale-100');
        modalCard.classList.add('scale-95');
        document.body.style.overflow = '';
    };

    // Close on Backdrop Click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            window.closeRfqModal();
        }
    });

    // Close on ESC Key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('pointer-events-none')) {
            window.closeRfqModal();
        }
    });

    // Global Event Listener for open-rfq-modal
    window.addEventListener('open-rfq-modal', function(e) {
        const prod = e.detail && e.detail.productName ? e.detail.productName : '';
        window.openRfqModal(prod);
    });

    // Auto bind any element with [data-rfq-product] or .btn-post-rfq
    document.addEventListener('click', function(e) {
        const trigger = e.target.closest('[data-open-rfq-modal], .btn-post-rfq, [data-rfq-trigger]');
        if (trigger) {
            e.preventDefault();
            const prod = trigger.getAttribute('data-rfq-product') || trigger.dataset.productName || '';
            window.openRfqModal(prod);
        }
    });

    // Form Submission via AJAX (fetch)
    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            clearErrors();

            // Set loading state
            submitBtn.disabled = true;
            btnIcon.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            btnText.textContent = 'Submitting Requirement...';

            const formData = new FormData(form);
            const token = document.querySelector('input[name="_token"]') ? document.querySelector('input[name="_token"]').value : '';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.status === 422) {
                    // Validation errors from Laravel
                    if (data.errors) {
                        for (const [field, messages] of Object.entries(data.errors)) {
                            const errEl = document.getElementById('error-' + field);
                            const inputEl = form.querySelector('[name="' + field + '"]');
                            if (errEl) {
                                errEl.textContent = messages[0];
                                errEl.classList.remove('hidden');
                            }
                            if (inputEl) {
                                inputEl.classList.add('border-rose-500', 'focus:ring-rose-500', 'bg-rose-50/20');
                            }
                        }
                    }
                    if (generalError) {
                        generalErrorText.textContent = data.message || 'Please correct the highlighted errors.';
                        generalError.classList.remove('hidden');
                    }
                    // Scroll to top of modal body to show errors
                    if (scrollBody) scrollBody.scrollTo({ top: 0, behavior: 'smooth' });
                } else if (response.ok && data.success) {
                    // Success!
                    window.closeRfqModal();
                    form.reset();
                    if (charCounter) charCounter.textContent = '0/500';

                    // Trigger Global Toast notification
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: {
                            message: data.message || 'Your requirement has been posted successfully! Suppliers will contact you shortly.',
                            type: 'success',
                            title: 'Requirement Published'
                        }
                    }));
                } else {
                    // General server issue
                    if (generalError) {
                        generalErrorText.textContent = data.message || 'Something went wrong. Please try again.';
                        generalError.classList.remove('hidden');
                    }
                }
            } catch (err) {
                console.error('RFQ Submission error:', err);
                if (generalError) {
                    generalErrorText.textContent = 'Connection error. Please check your internet or try again.';
                    generalError.classList.remove('hidden');
                }
            } finally {
                submitBtn.disabled = false;
                btnIcon.classList.remove('hidden');
                btnSpinner.classList.add('hidden');
                btnText.textContent = 'Submit Requirement & Get Quotes';
            }
        });
    }
})();
</script>
