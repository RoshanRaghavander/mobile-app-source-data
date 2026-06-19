   <div class="profile-tab-content" id="paymentContent">
  <h2 class="section-title" id="withdrawalMethod">{{ __('lang.withdrawal_methods') }}</h2>
  <div class="payment-methods-section">
    <div class="saved-methods" id="paymentMethodsContainer">
      <!-- Saved payment methods appear here -->
    </div>
  </div>
</div>

<!-- Stripe Modal -->
<div class="modal" id="StripepaymenttypeModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 id="paymentModalTitle">{{trans('lang.stripe')}}</h3>
      <button class="modal-close-btn">&times;</button>
    </div>
    <div class="modal-body">
        <div class="mb-3">
            <label class="form-label mb-1">{{ __('lang.stripe_account_id') }}</label>
            <input type="text" id="stripeAccountId" />
            <p>
                {{ __('lang.stripe_instructions') }}
            </p>
        </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary modal-close-btn">{{ __('lang.cancel') }}</button>
      <button class="btn btn-primary save-stripe">{{ __('lang.save') }}</button>
    </div>
  </div>
</div>
<!-- RazorPay Modal -->
<div class="modal" id="RazorPaypaymenttypeModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 id="paymentModalTitle">{{trans('lang.razorpay')}}</h3>
        <button class="modal-close-btn">&times;</button>
    </div>
    <div class="modal-body">
        <div class="mb-3">
            <label class="form-label mb-1">{{ __('lang.razorpay_account_id') }}</label>
            <input type="text" id="razorpayAccountId" />
            <p>
                {{ __('lang.razorpay_instructions') }}
            </p>
        </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary modal-close-btn">{{ __('lang.cancel') }}</button>
      <button class="btn btn-primary save-razorpay">{{ __('lang.save') }}</button>
    </div>
  </div>
</div>

<!-- FlutterWave Modal -->
<div class="modal" id="FlutterWavepaymenttypeModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 id="paymentModalTitle">{{trans('lang.FlutterWave')}}</h3>
      <button class="modal-close-btn">&times;</button>
    </div>
    <div class="modal-body">
        <div class="mb-3">
            <label class="form-label mb-1">{{ __('lang.account_number') }}</label>
            <input type="text" id="flutterAccountNumber" />
        </div>
        <div class="mb-3">
            <label class="form-label mb-1">{{ __('lang.bank_code') }}</label>
            <input type="text" id="flutterBankCode" />
        </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary modal-close-btn">{{ __('lang.cancel') }}</button>
      <button class="btn btn-primary save-flutterwave">{{ __('lang.save') }}</button>
    </div>
  </div>
</div>

<!-- PayPal Modal -->
<div class="modal" id="PaypalpaymenttypeModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 id="paymentModalTitle">{{trans('lang.PayPal')}}</h3>
      <button class="modal-close-btn">&times;</button>
    </div>
    <div class="modal-body">
        <div class="mb-3">
            <label class="form-label mb-1">{{ __('lang.paypal_email') }}</label>
            <input type="text" id="paypalEmail" />
            <p>{{ __('lang.paypal_instruction') }}</p>
        </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary modal-close-btn">{{ __('lang.cancel') }}</button>
      <button class="btn btn-primary save-paypal">{{ __('lang.save') }}</button>
    </div>
  </div>
</div>

<!-- Bank Transfer Modal -->
<div class="modal" id="BankTransferpaymenttypeModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 id="paymentModalTitle">{{ __('lang.bank_details') }}</h3>
      <button class="modal-close-btn">&times;</button>
    </div>
    <div class="modal-body">
        <div class="mb-3">
            <label class="form-label mb-1">{{ __('lang.bank_name') }}</label>
            <input type="text" id="bankName" />
        </div>
        <div class="mb-3">
            <label class="form-label mb-1">{{ __('lang.branch_name') }}</label>
            <input type="text" id="branchName" />
        </div>
        <div class="mb-3">
            <label class="form-label mb-1">{{ __('lang.account_holder_name') }}</label>
            <input type="text" id="accountHolder" />
        </div>
        <div class="mb-3">
            <label class="form-label mb-1">{{ __('lang.bank_account_number') }}</label>
            <input type="text" id="bankAccountNumber" />
        </div>
        <div class="mb-3">
            <label class="form-label mb-1">{{ __('lang.other_details') }}</label>
            <input type="text" id="otherDetails" />
        </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary modal-close-btn">{{ __('lang.cancel') }}</button>
      <button class="btn btn-primary save-bank">{{ __('lang.save') }}</button>
    </div>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>  

$(document).ready(function() {
    // Traductions JavaScript
    const translations = {
        setup_is_done: "{{ __('lang.setup_is_done') }}",
        setup_is_pending: "{{ __('lang.setup_is_pending') }}",
        credit_card_stripe: "{{ __('lang.credit_card_stripe') }}",
        bank_transfer: "{{ __('lang.bank_transfer') }}",
        stripe_saved_success: "{{ __('lang.stripe_details_saved_successfully') }}",
        flutterwave_saved_success: "{{ __('lang.flutterwave_details_saved_successfully') }}",
        paypal_saved_success: "{{ __('lang.paypal_details_saved_successfully') }}",
        bank_saved_success: "{{ __('lang.bank_details_saved_successfully') }}",
        enter_stripe_account_id: "{{ __('lang.please_enter_stripe_account_id') }}",
        enter_flutterwave_account: "{{ __('lang.enter_flutterwave_account_number') }}",
        enter_flutterwave_bank_code: "{{ __('lang.enter_flutterwave_bank_code') }}",
        enter_paypal_email: "{{ __('lang.enter_your_paypal_email') }}",
        enter_bank_name: "{{ __('lang.enter_bank_name') }}",
        enter_branch_name: "{{ __('lang.enter_branch_name') }}",
        enter_account_holder: "{{ __('lang.enter_account_holder_name') }}",
        enter_account_number: "{{ __('lang.enter_bank_account_number') }}",
        enter_additional_details: "{{ __('lang.enter_additional_details') }}",
        razorpay_saved_success: "{{ __('lang.razorpay_details_saved_successfully') }}"
    };
    
    const withdrawRef = db.collection('withdraw_method').doc(firebaseUid);
    let withdrawData = {};
    
    // Load withdrawal methods data
    function loadWithdrawalMethods() {
        Promise.all([
            db.collection('settings').doc('payment').get(),
            withdrawRef.get()
        ]).then(([settingsDoc, withdrawDoc]) => {
            if (!settingsDoc.exists) return;

            const data = settingsDoc.data();
            withdrawData = withdrawDoc.exists ? withdrawDoc.data() : {};
            const $container = $('#paymentMethodsContainer');
            $container.html(''); // Clear existing content

            let cardHTML = '';

            // Add Bank Transfer (manual entry) - TRADUCTION APPLIQUÉE
            const bankStatus = withdrawData.bank ? `<span style="color:#28a745; font-weight:600">${translations.setup_is_done}</span>` : translations.setup_is_pending;
            cardHTML += `
                <div class="payment-method-card active">
                    <div class="method-left"> 
                        <div class="method-icon-box flex">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <h3 class="method-title">${translations.bank_transfer}</h3>
                        </div>
                        <div class="method-details">
                            <p class="method-description">${bankStatus}</p>
                        </div>
                    </div>
                    <div class="method-actions">
                        <button class="btn btn-icon method-edit open-modal" data-target="#BankTransferpaymenttypeModal" data-method="bank">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" 
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                        </button>                    
                    </div>
                </div>
            `;

            // Loop each payment method
            Object.keys(data).forEach(key => {
                const method = data[key];
                if (method.isWithdrawEnabled === true) {
                    const methodName = method.name || key;

                    // Setup icon
                    let methodIcon = "{{ asset('images/default-payment.png') }}";
                    if (methodName === "Stripe") {
                        methodIcon = "{{ asset('images/stripe.png') }}";
                    } else if (methodName === "FlutterWave") {
                        methodIcon = "{{ asset('images/flutterwave.png') }}";
                    } else if (methodName === "Paypal") {
                        methodIcon = "{{ asset('images/paypal.png') }}";
                    }else if (methodName === "RazorPay") {
                        methodIcon = "{{ asset('images/payment_method/razorpay.png') }}";
                    }

                    // ✅ Check if user has method saved - TRADUCTION APPLIQUÉE
                    const methodKey = methodName.toLowerCase();
                    const setupStatus = withdrawData[methodKey] ? `<span style="color:#28a745; font-weight:600">${translations.setup_is_done}</span>` : translations.setup_is_pending;

                    cardHTML += `
                        <div class="payment-method-card active">
                            <div class="method-left"> 
                                <div class="method-icon">
                                    <img src="${methodIcon}" alt="${methodName}" class="payment-img">
                                </div>
                                <div class="method-details">
                                    <p class="method-description">${setupStatus}</p>
                                </div>
                            </div>
                            <div class="method-actions">
                                <button class="btn btn-icon method-edit open-modal" data-target="#${methodName}paymenttypeModal" data-method="${methodKey}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" 
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>                    
                            </div>
                        </div>
                    `;
                }
            });

            $container.append(cardHTML);
        });
    }
    
    // Initial load
    loadWithdrawalMethods();
    
    // Open modal handler - Pre-fill data
    $(document).on('click', '.open-modal', function() {
        const modalId = $(this).data('target');
        const methodType = $(this).data('method');
        
        // Get the modal element
        const modal = $(modalId);
        
        // Clear all fields first
        modal.find('input').val('');
        
        // Pre-fill data if it exists
        if (withdrawData[methodType]) {
            const methodData = withdrawData[methodType];
            
            switch(methodType) {
                case 'stripe':
                    $('#stripeAccountId').val(methodData.accountId || '');
                    break;
                case 'flutterwave':
                    $('#flutterAccountNumber').val(methodData.accountNumber || '');
                    $('#flutterBankCode').val(methodData.bankCode || '');
                    break;
                case 'paypal':
                    $('#paypalEmail').val(methodData.email || '');
                    break;
                case 'razorpay':
                    $('#razorpayAccountId').val(methodData.accountId || '');
                    break;
                case 'bank':
                    $('#bankName').val(methodData.bankName || '');
                    $('#branchName').val(methodData.branchName || '');
                    $('#accountHolder').val(methodData.holderName || '');
                    $('#bankAccountNumber').val(methodData.accountNumber || '');
                    $('#otherDetails').val(methodData.otherDetails || '');
                    break;
            }
        }
        
        // Show the modal (assuming you have modal show logic)
        modal.css('display', 'flex'); // Or however you show your modals
    });
    
    // Close modal handlers
    $(document).on('click', '.modal-close-btn', function() {
        $(this).closest('.modal').css('display', 'none');
    });
    
    // Stripe save handler
    $(document).on('click', '.save-stripe', function () {
        const isValid = validateFields([
            { selector: '#stripeAccountId', message: translations.enter_stripe_account_id }
        ]);
        if (!isValid) return;
        
        const stripeData = {
            name: translations.credit_card_stripe,
            accountId: $('#stripeAccountId').val().trim()
        };

        withdrawRef.set({ stripe: stripeData, userId: firebaseUid }, { merge: true }).then(() => {
            $('#StripepaymenttypeModal').css('display', 'none');
            loadWithdrawalMethods(); // Refresh the display
        }).catch(console.error);
    });
    $(document).on('click', '.save-razorpay', function () {
        const isValid = validateFields([
            { selector: '#razorpayAccountId', message: translations.enter_stripe_account_id }
        ]);
        if (!isValid) return;
        
        const razorpayData = {
            name: "RazorPay",
            accountId: $('#razorpayAccountId').val().trim()
        };

        withdrawRef.set({ razorpay: razorpayData, userId: firebaseUid }, { merge: true }).then(() => {
          
            $('#RazorPaypaymenttypeModal').css('display', 'none');
            loadWithdrawalMethods(); // Refresh the display
        }).catch(console.error);
    });

    // FlutterWave save handler
    $(document).on('click', '.save-flutterwave', function () {
        const isValid = validateFields([
            { selector: '#flutterAccountNumber', message: translations.enter_flutterwave_account },
            { selector: '#flutterBankCode', message: translations.enter_flutterwave_bank_code }
        ]);
        if (!isValid) return;
        
        const flutterData = {
            name: "FlutterWave",
            accountNumber: $('#flutterAccountNumber').val().trim(),
            bankCode: $('#flutterBankCode').val().trim(),
            id: crypto.randomUUID()
        };

        withdrawRef.set({ flutterwave: flutterData, userId: firebaseUid }, { merge: true }).then(() => {
           
            $('#FlutterWavepaymenttypeModal').css('display', 'none');
            loadWithdrawalMethods(); // Refresh the display
        }).catch(console.error);
    });

    // PayPal save handler
    $(document).on('click', '.save-paypal', function () {
        const isValid = validateFields([
            { selector: '#paypalEmail', message: translations.enter_paypal_email }
        ]);
        if (!isValid) return;
        
        const paypalData = {
            name: "PayPal",
            email: $('#paypalEmail').val().trim()
        };

        withdrawRef.set({ paypal: paypalData, userId: firebaseUid }, { merge: true }).then(() => {
          
            $('#PaypalpaymenttypeModal').css('display', 'none');
            loadWithdrawalMethods(); // Refresh the display
        }).catch(console.error);
    });

    // Bank save handler
    $(document).on('click', '.save-bank', function () {
        const isValid = validateFields([
            { selector: '#bankName', message: translations.enter_bank_name },
            { selector: '#branchName', message: translations.enter_branch_name },
            { selector: '#accountHolder', message: translations.enter_account_holder },
            { selector: '#bankAccountNumber', message: translations.enter_account_number },
            { selector: '#otherDetails', message: translations.enter_additional_details }
        ]);
        if (!isValid) return;
        
        const bankData = {
            name: translations.bank_transfer,
            bankName: $('#bankName').val().trim(),
            branchName: $('#branchName').val().trim(),
            holderName: $('#accountHolder').val().trim(),
            accountNumber: $('#bankAccountNumber').val().trim(),
            otherDetails: $('#otherDetails').val().trim()
        };

        withdrawRef.set({ bank: bankData, userId: firebaseUid }, { merge: true }).then(() => {
          
            $('#BankTransferpaymenttypeModal').css('display', 'none');
            loadWithdrawalMethods(); // Refresh the display
        }).catch(console.error);
    });
});

function validateFields(fields) {
    for (const field of fields) {
        if (!$(field.selector).val().trim()) {
          
            $(field.selector).focus();
            return false;
        }
    }
    return true;
}
   
</script>