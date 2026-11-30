<!-- Shared Post Requirement Modal (IndiaMART Style) -->
<div id="requirementModal" 
     class="fixed inset-0 z-50 overflow-y-auto hidden" 
     aria-labelledby="modal-title" 
     role="dialog" 
     aria-modal="true">
    
    <!-- Dark Backdrop Overlay -->
    <div id="modalBackdrop" 
         class="fixed inset-0 bg-slate-900/70 backdrop-blur-sm transition-opacity opacity-0 duration-300"></div>

    <div class="flex min-h-full items-center justify-center p-3 sm:p-4 text-center">
        <!-- Modal Card Container -->
        <div id="modalBox" 
             class="relative transform overflow-hidden rounded-2xl sm:rounded-3xl bg-white text-left shadow-2xl transition-all opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95 duration-300 w-full max-w-xl border border-slate-100">
            
            <!-- Top Gradient Accent Strip -->
            <div class="h-2 bg-gradient-to-r from-blue-700 via-indigo-600 to-amber-500"></div>

            <!-- Modal Header -->
            <div class="p-5 sm:p-6 pb-3 sm:pb-4 border-b border-slate-100 flex items-start justify-between">
                <div class="pr-6">
                    <span class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200 mb-1.5">
                        <i class="fa-solid fa-bolt text-amber-500"></i>
                        <span>Instant Sourcing Service</span>
                    </span>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight" id="modal-title">
                        Tell us what you need
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Receive instant customized quotes directly from verified manufacturers.
                    </p>
                </div>
                <!-- Close Button -->
                <button type="button" 
                        onclick="closeRequirementModal()" 
                        class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition focus:outline-none flex-shrink-0"
                        aria-label="Close modal">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Form Body -->
            <div id="modalFormContainer" class="p-5 sm:p-6 space-y-4">
                <form id="quickRequirementForm" onsubmit="handleRequirementSubmit(event)" novalidate class="space-y-4">
                    <!-- Hidden Honeypot Field for Spam Protection -->
                    <input type="text" name="website_url" id="req_website_url" style="display:none !important;" tabindex="-1" autocomplete="off">

                    <!-- Product / Service Name -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            What product or service do you want to buy? <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-box text-slate-400 absolute left-3.5 top-3 text-xs"></i>
                            <input type="text" 
                                   id="req_product_name" 
                                   name="product_name" 
                                   placeholder="e.g. CNC Lathe Machine, TMT Steel Bars, Solar Inverter..." 
                                   class="w-full pl-9 pr-3.5 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:outline-none transition font-medium">
                        </div>
                        <p id="err_product_name" class="hidden text-rose-500 text-[11px] font-semibold mt-1 flex items-center">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i> <span>Please enter what product or service you need.</span>
                        </p>
                    </div>

                    <!-- Quantity + Unit -->
                    <div class="grid grid-cols-12 gap-3">
                        <div class="col-span-7">
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                Quantity <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" 
                                   id="req_quantity" 
                                   name="quantity" 
                                   min="1" 
                                   placeholder="e.g. 50" 
                                   class="w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:outline-none transition font-medium">
                            <p id="err_quantity" class="hidden text-rose-500 text-[11px] font-semibold mt-1">
                                Please specify a valid quantity (min 1).
                            </p>
                        </div>
                        <div class="col-span-5">
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                Unit
                            </label>
                            <select id="req_unit" 
                                    name="unit" 
                                    class="w-full px-3 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white font-medium cursor-pointer">
                                <option value="Pieces">Pieces</option>
                                <option value="Units">Units</option>
                                <option value="Kg">Kg (Kilograms)</option>
                                <option value="Metric Tons">Metric Tons</option>
                                <option value="Meters">Meters</option>
                                <option value="Sets">Sets</option>
                                <option value="Boxes">Boxes</option>
                                <option value="Liters">Liters</option>
                            </select>
                        </div>
                    </div>

                    <!-- Name + Mobile Number -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                Your Full Name <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="fa-solid fa-user text-slate-400 absolute left-3.5 top-3 text-xs"></i>
                                <input type="text" 
                                       id="req_name" 
                                       name="name" 
                                       placeholder="e.g. Rahul Sharma" 
                                       class="w-full pl-9 pr-3 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:outline-none transition font-medium">
                            </div>
                            <p id="err_name" class="hidden text-rose-500 text-[11px] font-semibold mt-1">
                                Please enter your name.
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                Mobile Number <span class="text-rose-500">*</span>
                            </label>
                            <div class="flex rounded-xl border border-slate-300 overflow-hidden focus-within:border-blue-600 focus-within:ring-2 focus-within:ring-blue-100 transition">
                                <span class="bg-slate-100 text-slate-700 text-xs font-bold px-2.5 py-2.5 border-r border-slate-300 flex items-center">
                                    +91
                                </span>
                                <input type="tel" 
                                       id="req_mobile" 
                                       name="mobile" 
                                       maxlength="10" 
                                       placeholder="10-digit mobile" 
                                       class="w-full px-3 py-2.5 text-xs sm:text-sm focus:outline-none font-medium">
                            </div>
                            <p id="err_mobile" class="hidden text-rose-500 text-[11px] font-semibold mt-1">
                                Enter a valid 10-digit mobile number.
                            </p>
                        </div>
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Email Address <span class="text-slate-400 font-normal">(for quote receipts)</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-envelope text-slate-400 absolute left-3.5 top-3 text-xs"></i>
                            <input type="email" 
                                   id="req_email" 
                                   name="email" 
                                   placeholder="name@company.com" 
                                   class="w-full pl-9 pr-3.5 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:outline-none transition font-medium">
                        </div>
                        <p id="err_email" class="hidden text-rose-500 text-[11px] font-semibold mt-1">
                            Please enter a valid email address.
                        </p>
                    </div>

                    <!-- Additional Details / Specifications -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Additional Details / Specifications <span class="text-slate-400 font-normal">(Optional)</span>
                            </label>
                            <span id="charCount" class="text-[10px] text-slate-400 font-medium">0 / 500</span>
                        </div>
                        <textarea id="req_details" 
                                  name="details" 
                                  rows="2" 
                                  maxlength="500"
                                  oninput="document.getElementById('charCount').textContent = this.value.length + ' / 500'"
                                  placeholder="Mention preferred material grade, brand, delivery city, or custom technical specifications..." 
                                  class="w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:outline-none transition"></textarea>
                    </div>

                    <!-- Terms agreement checkbox -->
                    <div class="flex items-start space-x-2 pt-1">
                        <input type="checkbox" id="req_terms" checked class="mt-0.5 rounded text-blue-600 focus:ring-blue-500">
                        <label for="req_terms" class="text-[11px] text-slate-500 leading-tight">
                            I agree to receive quotations from verified suppliers via phone, SMS, and email under the <a href="#" class="text-blue-600 underline">Terms of Trade</a>.
                        </label>
                    </div>

                    <!-- General Form Error Notice -->
                    <div id="generalFormError" class="hidden p-3 rounded-xl bg-rose-50 text-rose-700 text-xs font-semibold border border-rose-200"></div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" 
                                id="btnSubmitRequirement" 
                                class="w-full py-3 px-6 bg-gradient-to-r from-amber-500 via-amber-600 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white font-extrabold text-sm sm:text-base rounded-xl shadow-lg shadow-amber-500/25 transition transform active:scale-[0.99] flex items-center justify-center space-x-2 cursor-pointer">
                            <span id="btnSubmitText">
                                <i class="fa-solid fa-paper-plane mr-1.5"></i> Submit Requirement & Get Quotes
                            </span>
                            <span id="btnSubmitSpinner" class="hidden items-center space-x-2">
                                <i class="fa-solid fa-circle-notch fa-spin"></i>
                                <span>Submitting...</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Success State Container (Hidden initially) -->
            <div id="modalSuccessContainer" class="p-8 text-center hidden space-y-4">
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 text-3xl flex items-center justify-center mx-auto shadow-inner animate-bounce">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-slate-900 tracking-tight">Requirement Posted!</h3>
                    <p class="text-sm text-slate-600 mt-1 max-w-sm mx-auto">
                        Thank you! We have matched your requirement with top verified manufacturers. You will receive quotes shortly.
                    </p>
                    <p class="text-xs font-bold text-blue-700 bg-blue-50 inline-block px-3 py-1 rounded-full mt-3 border border-blue-200">
                        Reference ID: <span id="successRfqNumber">REQ-SUCCESS</span>
                    </p>
                </div>
                <div class="pt-2">
                    <button type="button" 
                            onclick="closeRequirementModal()" 
                            class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition">
                        Done & Close
                    </button>
                </div>
            </div>

            <!-- Footer Trust Strip -->
            <div class="bg-slate-50 px-6 py-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <div class="flex items-center space-x-1.5">
                    <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                    <span>100% Free & Verified Sourcing</span>
                </div>
                <div class="flex items-center space-x-1.5">
                    <i class="fa-solid fa-lock text-slate-400"></i>
                    <span>Privacy Protected</span>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Global Modal Functions
    function openRequirementModal(prefillProduct = '') {
        const modal = document.getElementById('requirementModal');
        const backdrop = document.getElementById('modalBackdrop');
        const box = document.getElementById('modalBox');
        const formContainer = document.getElementById('modalFormContainer');
        const successContainer = document.getElementById('modalSuccessContainer');
        
        // Reset state
        formContainer.classList.remove('hidden');
        successContainer.classList.add('hidden');
        clearModalErrors();

        if (prefillProduct) {
            document.getElementById('req_product_name').value = prefillProduct;
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // Trigger animations
        setTimeout(() => {
            backdrop.classList.remove('opacity-0');
            backdrop.classList.add('opacity-100');
            box.classList.remove('opacity-0', 'translate-y-4', 'sm:scale-95');
            box.classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
            document.getElementById('req_product_name').focus();
        }, 10);
    }

    function closeRequirementModal() {
        const modal = document.getElementById('requirementModal');
        const backdrop = document.getElementById('modalBackdrop');
        const box = document.getElementById('modalBox');

        backdrop.classList.remove('opacity-100');
        backdrop.classList.add('opacity-0');
        box.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
        box.classList.add('opacity-0', 'translate-y-4', 'sm:scale-95');

        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 250);
    }

    // Close on outside click
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('requirementModal');
        if (!modal || modal.classList.contains('hidden')) return;
        const box = document.getElementById('modalBox');
        if (e.target.id === 'requirementModal' || e.target.id === 'modalBackdrop') {
            closeRequirementModal();
        }
    });

    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('requirementModal');
            if (modal && !modal.classList.contains('hidden')) {
                closeRequirementModal();
            }
        }
    });

    function clearModalErrors() {
        document.querySelectorAll('[id^="err_"]').forEach(el => el.classList.add('hidden'));
        const genErr = document.getElementById('generalFormError');
        if (genErr) {
            genErr.classList.add('hidden');
            genErr.textContent = '';
        }
    }

    async function handleRequirementSubmit(e) {
        e.preventDefault();
        clearModalErrors();

        const productName = document.getElementById('req_product_name').value.trim();
        const quantity = document.getElementById('req_quantity').value.trim();
        const unit = document.getElementById('req_unit').value;
        const name = document.getElementById('req_name').value.trim();
        const mobile = document.getElementById('req_mobile').value.trim();
        const email = document.getElementById('req_email').value.trim();
        const details = document.getElementById('req_details').value.trim();
        const honeypot = document.getElementById('req_website_url').value;

        let hasError = false;

        if (!productName) {
            document.getElementById('err_product_name').classList.remove('hidden');
            hasError = true;
        }
        if (!quantity || isNaN(quantity) || Number(quantity) <= 0) {
            document.getElementById('err_quantity').classList.remove('hidden');
            hasError = true;
        }
        if (!name) {
            document.getElementById('err_name').classList.remove('hidden');
            hasError = true;
        }
        const mobileRegex = /^[0-9]{10}$/;
        if (!mobile || !mobileRegex.test(mobile)) {
            document.getElementById('err_mobile').classList.remove('hidden');
            hasError = true;
        }
        if (email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                document.getElementById('err_email').classList.remove('hidden');
                hasError = true;
            }
        }

        if (hasError) return;

        // Toggle button spinner
        const btn = document.getElementById('btnSubmitRequirement');
        const textSpan = document.getElementById('btnSubmitText');
        const spinnerSpan = document.getElementById('btnSubmitSpinner');
        btn.disabled = true;
        textSpan.classList.add('hidden');
        spinnerSpan.classList.remove('hidden');

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]') 
                              ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
                              : '';

            const response = await fetch('/quick-requirement', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    product_name: productName,
                    quantity: quantity,
                    unit: unit,
                    name: name,
                    mobile: mobile,
                    email: email,
                    details: details,
                    website_url: honeypot
                })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                document.getElementById('modalFormContainer').classList.add('hidden');
                document.getElementById('modalSuccessContainer').classList.remove('hidden');
                document.getElementById('successRfqNumber').textContent = data.rfq_number || 'REQ-CONFIRMED';
                document.getElementById('quickRequirementForm').reset();
                
                // Auto close after 3 seconds
                setTimeout(() => {
                    closeRequirementModal();
                }, 3000);
            } else {
                const genErr = document.getElementById('generalFormError');
                genErr.textContent = data.message || 'Something went wrong. Please check your information and try again.';
                genErr.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Submission error:', error);
            const genErr = document.getElementById('generalFormError');
            genErr.textContent = 'Network or server error. Please try again.';
            genErr.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            textSpan.classList.remove('hidden');
            spinnerSpan.classList.add('hidden');
        }
    }
</script>