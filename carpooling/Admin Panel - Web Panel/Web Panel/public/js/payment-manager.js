window.PaymentManager = {
    config: {},
    currentPayment: null,

    init: function (options = {}) {
        this.config = {
            type: 'wallet-topup',
            title: 'Top Up Wallet',
            amountFieldSelector: '#paymentAmount',
            modalSelector: '#paymentModal',
            confirmBtnSelector: '#confirmPayment',
            userId: null,
            userEmail: null,
            userName: null,
            userPhone: null,
            firebaseUid: null,
            amount: null, 
            csrfToken: null,
            onSuccess: () => location.reload(),
            onError: (error) => alert(error),
            ...options
        };

         if (typeof this.config.amount === 'string') {
            this.config.amount = parseFloat(this.config.amount);
        }

        // Hide amount field if amount is predefined and valid
        if (this.config.amount && !isNaN(this.config.amount)) {
            $(this.config.amountFieldSelector).closest('.form-group').addClass('d-none');
            $(this.config.modalSelector + ' .totalAmount').text(
                typeof this.config.amount.toFixed === 'function' 
                    ? this.config.amount.toFixed(2)
                    : parseFloat(this.config.amount).toFixed(2)
            );
        } else {
            $(this.config.amountFieldSelector).closest('.form-group').removeClass('d-none');
            this.config.amount = null; // Ensure we don't use invalid amount
        }

        $(this.config.modalSelector + ' .modal-close-btn').on('click', () => this.close());
        $(this.config.confirmBtnSelector).off('click').on('click', () => this.handlePayment());
        $(this.config.modalSelector + ' #paymentModalTitle').text(this.config.title);

        this.loadPaymentGateways();
    },

    open: function () {
        $(this.config.modalSelector).addClass('active');
        $('body').css('overflow', 'hidden');
        $(this.config.amountFieldSelector).val('');
    },

    close: function () {
        $(this.config.modalSelector).removeClass('active');
        $('body').css('overflow', '');
    },

    loadPaymentGateways: async function () {
    const container = $(this.config.modalSelector + ' #paymentMethods');
    const loadingText = typeof lang !== 'undefined' && lang.loading_payment_methods 
        ? lang.loading_payment_methods 
        : 'Loading payment methods...';
    container.html(`<div class="text-center py-3">${loadingText}</div>`);

        try {
            // Fetch payment gateways configuration from Firebase
            const doc = await db.collection('settings').doc('payment').get();
            const paymentGateways = doc.data();
            
            container.empty();
            let hasEnabled = false;

            for (const [key, value] of Object.entries(paymentGateways)) {
                if (value.enable) {
                    hasEnabled = true;
                    const gatewayOptions = JSON.stringify(value);
                    
                    if(this.config.type === 'wallet-topup' && (key === 'wallet' || key === 'cash')) {
                        continue;
                    }
                    container.append(`
                        <div class="payment-method" data-gateway="${key}" data-options='${gatewayOptions}'>
                            <label for="${key}">
                                <input type="radio" name="paymentMethod" id="${key}" value="${key}">
                                <img src="${value.image || this.getDefaultImage(key)}" alt="${value.name}">
                                <span>${value.name}</span>
                            </label>
                        </div>
                    `);
                }
            }

             if (!hasEnabled) {
            const noMethodsText = typeof lang !== 'undefined' && lang.no_payment_methods_enabled 
                ? lang.no_payment_methods_enabled 
                : 'No payment methods are currently enabled.';
            container.html(`<p class="text-muted text-center">${noMethodsText}</p>`);
        } else {
            container.find('input[type="radio"]').first().prop('checked', true);
        }
    } catch (error) {
        console.error("Error loading payment methods:", error);
        const errorText = typeof lang !== 'undefined' && lang.error_loading_payment_methods 
            ? lang.error_loading_payment_methods 
            : 'Error loading payment methods. Please try again.';
        container.html(`<p class="text-error">${errorText}</p>`);
    }
    },

    getDefaultImage: function (key) {
        const defaults = {
            paystack: 'https://assets.paystack.com/assets/website/paystack-gradient.png',
            midtrans: 'https://midtrans.com/assets/img/logo-midtrans.png',
            strip: 'https://stripe.com/img/v3/home/twitter.png',
            paypal: 'https://www.paypalobjects.com/webstatic/mktg/logo/pp_cc_mark_111x69.jpg',
            flutterwave: 'https://flutterwave.com/images/logo/full.svg',
            mercadopago: 'https://http2.mlstatic.com/frontend-assets/ui-navigation/5.18.9/mercadopago/logo__small@2x.png',
            orangepay: 'https://www.orange-money.com/images/logo-orange-money.png',
            payfast: 'https://www.payfast.co.za/assets/images/logos/payfast-logo-blue.svg',
            paytm: 'https://pwebassets.paytm.com/commonwebassets/paytmweb/header/images/logo.svg',
            razorpay: 'https://razorpay.com/assets/razorpay-glyph.svg',
            xendit: 'https://xendit.co/wp-content/themes/xendit/images/xendit-logo.svg',
            wallet: 'https://cdn-icons-png.flaticon.com/512/2583/2583344.png',
            cash: 'https://cdn-icons-png.flaticon.com/512/2703/2703984.png'
        };
        return defaults[key.toLowerCase()] || '';
    },

    handlePayment: async function () {
    const amount = this.config.amount || parseFloat($(this.config.amountFieldSelector).val());
    const gatewayKey = $('input[name="paymentMethod"]:checked').val();
    const gatewayOptions = $('div[data-gateway="' + gatewayKey + '"]').data('options');

    if (!this.config.amount && (!amount || amount <= 0)) {
        const amountError = typeof lang !== 'undefined' && lang.enter_valid_amount 
            ? lang.enter_valid_amount 
            : 'Please enter a valid amount.';
        return this.config.onError(amountError);
    }
    if (!gatewayKey) {
        const methodError = typeof lang !== 'undefined' && lang.select_payment_method 
            ? lang.select_payment_method 
            : 'Please select a payment method.';
        return this.config.onError(methodError);
    }

    const processingText = typeof lang !== 'undefined' && lang.processing 
        ? lang.processing 
        : 'Processing...';
    $(this.config.confirmBtnSelector).prop('disabled', true).text(processingText);

    try {
            // For wallet and cash, handle directly without payment gateway
            if (gatewayKey === 'wallet' || gatewayKey === 'cash') {
                const result = await this.processDirectPayment(amount, gatewayKey);
                await this.verifyPayment(result);
                return;
            }

            // For other gateways, create a payment record first
            const paymentRef = await this.createPaymentRecord(amount, gatewayKey);
            
            // Process payment with the selected gateway
            const result = await this.processPayment(amount, gatewayKey, gatewayOptions, paymentRef.id);
            
            // Verify payment after completion
            await this.verifyPayment(result);
            } catch (error) {
                console.error('Payment error:', error);
                const errorText = typeof lang !== 'undefined' && lang.payment_failed_try_again 
                    ? lang.payment_failed_try_again 
                    : 'Payment failed. Please try again.';
                this.config.onError(error.message || errorText);
            } finally {
                const proceedText = typeof lang !== 'undefined' && lang.proceed_to_payment 
                    ? lang.proceed_to_payment 
                    : 'Proceed to Payment';
                $(this.config.confirmBtnSelector).prop('disabled', false).text(proceedText);
            }
        },

    createPaymentRecord: async function (amount, gateway) {
        const paymentData = {
            userId: this.config.firebaseUid,
            amount: amount,
            gateway: gateway,
            status: 'pending',
            type: this.config.type,
            createdAt: firebase.firestore.FieldValue.serverTimestamp(),
            updatedAt: firebase.firestore.FieldValue.serverTimestamp()
        };

        return await db.collection('wallet_transaction').add(paymentData);
    },

    processPayment: async function (amount, gateway, options, paymentId) {
        return new Promise((resolve, reject) => {
            switch (gateway) {
                case 'paystack': return this.paystack(amount, options, paymentId, resolve, reject);
                case 'flutterWave': return this.flutterwave(amount, options, paymentId, resolve, reject);
                case 'strip': return this.stripe(amount, options, paymentId, resolve, reject);
                case 'razorpay': return this.razorpay(amount, options, paymentId, resolve, reject);
                case 'midtrans': return this.midtrans(amount, options, paymentId, resolve, reject);
                case 'paypal': return this.paypal(amount, options, paymentId, resolve, reject);
                case 'payfast': return this.payfast(amount, options, paymentId, resolve, reject);
                case 'paytm': return this.paytm(amount, options, paymentId, resolve, reject);
                case 'xendit': return this.xendit(amount, options, paymentId, resolve, reject);
                case 'mercadoPago': return this.mercadopago(amount, options, paymentId, resolve, reject);
                case 'orangePay': return this.orangepay(amount, options, paymentId, resolve, reject);
                case 'payStack': return this.paystack(amount, options, paymentId, resolve, reject);
                default: 
                const errorText = typeof lang !== 'undefined' && lang.unsupported_payment_gateway 
                    ? lang.unsupported_payment_gateway 
                    : 'Unsupported payment gateway';
                reject(new Error(errorText));
        }
    });
},

    processDirectPayment: async function (amount, gateway) {
        return {
            reference: `${gateway.toUpperCase()}-${Date.now()}`,
            gateway: gateway,
            amount: amount,
            status: gateway === 'wallet' || gateway === 'cash'  ? 'completed' : 'pending',
            paymentId: null
        };
    },

    // Paystack Payment Gateway
    paystack: function (amount, options, paymentId, resolve, reject) {
        const handler = PaystackPop.setup({
            key: options.publicKey,
            email: this.config.userEmail,
            amount: amount * 100,
            currency: 'NGN',
            ref: 'PSK-' + paymentId,
            metadata: {
                custom_fields: [
                    {
                        display_name: "Payment ID",
                        variable_name: "payment_id",
                        value: paymentId
                    }
                ]
            },
            onClose: () => reject(new Error('Payment window closed')),
            callback: (response) => {
                if (response.reference) {
                    resolve({
                        reference: response.reference,
                        gateway: 'paystack',
                        amount: amount,
                        status: 'completed',
                        paymentId: paymentId
                    });
                } else {
                    reject(new Error('Payment verification failed'));
                }
            }
        });
        handler.openIframe();
    },

    // Flutterwave Payment Gateway
    flutterwave: function (amount, options, paymentId, resolve, reject) {
        FlutterwaveCheckout({
            public_key: options.publicKey,
            tx_ref: 'FLW-' + paymentId,
            amount: amount,
            currency: 'NGN',
            payment_options: 'card,account,ussd',
            customer: {
                email: this.config.userEmail,
                phone_number: this.config.userPhone,
                name: this.config.userName
            },
            callback: (response) => {
                if (response.status === 'successful') {
                    resolve({
                        reference: response.transaction_id,
                        gateway: 'flutterwave',
                        amount: amount,
                        status: 'completed',
                        paymentId: paymentId
                    });
                } else {
                    reject(new Error(response.message || 'Payment failed'));
                }
            },
            onclose: () => reject(new Error('Payment window closed')),
            customizations: {
                title: this.config.title,
                description: 'Wallet Top-up',
                logo: 'https://your-logo-url.com/logo.png'
            }
        });
    },

    // Stripe Payment Gateway
   stripe: async function (amount, options, paymentId, resolve, reject) {
    try {
        const response = await fetch('/api/stripe/create-payment-intent', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': this.config.csrfToken
            },
            body: JSON.stringify({
                stripeSecret: options.stripeSecret,
                amount: amount * 100,
                currency: 'usd',
                paymentId: paymentId,
                userId: this.config.userId
            })
        });

        const data = await response.json();
        if (!response.ok) {
            const errorText = typeof lang !== 'undefined' && lang.failed_to_create_payment_intent 
                ? lang.failed_to_create_payment_intent 
                : 'Failed to create payment intent';
            throw new Error(data.error || errorText);
        }

        // Init Stripe
        const stripe = Stripe(options.clientpublishableKey);

        // --- Create Popup ---
        const cardElementDiv = document.createElement("div");
        cardElementDiv.id = "card-element-popup";
        cardElementDiv.style.position = "fixed";
        cardElementDiv.style.top = "50%";
        cardElementDiv.style.left = "50%";
        cardElementDiv.style.height = "70%";
        cardElementDiv.style.width = "70%";
        cardElementDiv.style.transform = "translate(-50%, -50%)";
        cardElementDiv.style.background = "#fff";
        cardElementDiv.style.padding = "20px";
        cardElementDiv.style.zIndex = "9999";
        cardElementDiv.style.borderRadius = "10px";
        cardElementDiv.style.boxShadow = "0 5px 20px rgba(0,0,0,0.3)";
        document.body.appendChild(cardElementDiv);

        // --- Close button ---
        const closeBtn = document.createElement("span");
        closeBtn.innerHTML = "&times;";
        closeBtn.style.position = "absolute";
        closeBtn.style.top = "10px";
        closeBtn.style.right = "20px";
        closeBtn.style.fontSize = "24px";
        closeBtn.style.cursor = "pointer";
        closeBtn.style.color = "black";
        closeBtn.onclick = () => {
            document.body.removeChild(cardElementDiv);
            const errorText = typeof lang !== 'undefined' && lang.payment_cancelled_by_user 
                ? lang.payment_cancelled_by_user 
                : 'Payment cancelled by user';
            reject(new Error(errorText));
        };
        cardElementDiv.appendChild(closeBtn);

        // --- Stripe Card Element ---
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        const cardContainer = document.createElement("div");
        cardContainer.id = "stripe-card-container";
        cardContainer.style.marginTop = "40px";
        cardElementDiv.appendChild(cardContainer);
        cardElement.mount(cardContainer);

        // --- Pay button ---
        const payBtn = document.createElement("button");
        const payButtonText = typeof lang !== 'undefined' && lang.pay_now 
            ? lang.pay_now 
            : 'Pay Now';
        payBtn.innerText = payButtonText;
        payBtn.style.marginTop = "20px";
        payBtn.style.padding = "10px 20px";
        payBtn.style.fontSize = "16px";
        payBtn.style.borderRadius = "6px";
        payBtn.style.border = "none";
        payBtn.style.background = "#6772e5";
        payBtn.style.color = "#fff";
        payBtn.style.cursor = "pointer";
        cardElementDiv.appendChild(payBtn);

        payBtn.onclick = async () => {
            try {
                const {paymentIntent, error} = await stripe.confirmCardPayment(data.clientSecret, {
                    payment_method: { card: cardElement }
                });

                if (error) {
                    document.body.removeChild(cardElementDiv);
                    const errorMsg = error.message || (typeof lang !== 'undefined' && lang.payment_failed_try_again 
                        ? lang.payment_failed_try_again 
                        : 'Payment failed. Please try again.');
                    alert(errorMsg);
                    reject(error);
                } else if (paymentIntent.status === "succeeded") {
                    document.body.removeChild(cardElementDiv);
                    resolve({
                        reference: paymentIntent.id,
                        gateway: 'stripe',
                        amount: amount,
                        status: 'completed',
                        paymentId: paymentId
                    });
                } else {
                    document.body.removeChild(cardElementDiv);
                    const errorText = typeof lang !== 'undefined' && lang.payment_not_completed 
                        ? lang.payment_not_completed 
                        : 'Payment not completed';
                    alert(errorText);
                    reject(new Error(errorText));
                }
            } catch (err) {
                document.body.removeChild(cardElementDiv);
                const errorText = err.message || (typeof lang !== 'undefined' && lang.unexpected_error_occurred 
                    ? lang.unexpected_error_occurred 
                    : 'Unexpected error occurred');
                alert(errorText);
                reject(err);
            }
        };

        } catch (error) {
            const errorText = error.message || (typeof lang !== 'undefined' && lang.unexpected_error_occurred 
                ? lang.unexpected_error_occurred 
                : 'Unexpected error occurred');
            alert(errorText);
            reject(error);
        }
    },

    // Razorpay Payment Gateway
    razorpay: function (amount, options, paymentId, resolve, reject) {
        const rzpOptions = {
            key: options.razorpayKey,
            amount: amount * 100,
            currency: 'INR',
            name: this.config.title,
            description: 'Wallet Top-up',
            image: 'https://your-logo-url.com/logo.png',
            order_id: 'RZP-' + paymentId,
            handler: (response) => {
                resolve({
                    reference: response.razorpay_payment_id,
                    gateway: 'razorpay',
                    amount: amount,
                    status: 'completed',
                    paymentId: paymentId
                });
            },
            prefill: {
                name: this.config.userName,
                email: this.config.userEmail,
                contact: this.config.userPhone
            },
            theme: {
                color: '#3399cc'
            }
        };
        
        const rzp = new Razorpay(rzpOptions);
        rzp.on('payment.failed', (response) => {
            reject(new Error(response.error.description || 'Payment failed'));
        });
        rzp.open();
    },

    // Midtrans Payment Gateway
    midtrans: function (amount, options, paymentId, resolve, reject) {
        snap.pay('', {
            transaction_details: {
                order_id: 'MID-' + paymentId,
                gross_amount: amount
            },
            customer_details: {
                first_name: this.config.userName.split(' ')[0],
                last_name: this.config.userName.split(' ')[1] || '',
                email: this.config.userEmail,
                phone: this.config.userPhone
            },
            onSuccess: (result) => {
                resolve({
                    reference: result.order_id,
                    gateway: 'midtrans',
                    amount: amount,
                    status: 'completed',
                    paymentId: paymentId
                });
            },
            onPending: (result) => {
                resolve({
                    reference: result.order_id,
                    gateway: 'midtrans',
                    amount: amount,
                    status: 'pending',
                    paymentId: paymentId
                });
            },
            onError: (error) => {
                reject(new Error(error.status_message || 'Payment failed'));
            }
        });
    },

    // PayPal Payment Gateway
    paypal: async function (amount, options, paymentId, resolve, reject) {
    try {
        const response = await fetch('/api/paypal/create-order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': this.config.csrfToken
            },
            body: JSON.stringify({
                amount: amount,
                currency: 'USD',
                paymentId: paymentId,
                userId: this.config.userId
            })
        });
        
        const data = await response.json();
        
        if (!data.id) {
            const errorText = typeof lang !== 'undefined' && lang.could_not_create_paypal_order 
                ? lang.could_not_create_paypal_order 
                : 'Could not create PayPal order';
            throw new Error(errorText);
        }
        
            // Store resolve/reject in window to access after redirect
            window.paypalPaymentResolve = resolve;
            window.paypalPaymentReject = reject;
            window.paypalPaymentData = {
                gateway: 'paypal',
                amount: amount,
                paymentId: paymentId
            };
            
            // Redirect to PayPal approval URL
            window.location.href = data.links.find(link => link.rel === 'approve').href;
        } catch (error) {
            reject(error);
        }
    },

    // PayFast Payment Gateway
    payfast: function (amount, options, paymentId, resolve, reject) {
        // Store resolve/reject in window to access after redirect
        window.payfastPaymentResolve = resolve;
        window.payfastPaymentReject = reject;
        window.payfastPaymentData = {
            gateway: 'payfast',
            amount: amount,
            paymentId: paymentId
        };
        
        // Create form dynamically
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = options.isSandbox ? 
            'https://sandbox.payfast.co.za/eng/process' : 
            'https://www.payfast.co.za/eng/process';
        
        const params = {
            merchant_id: options.merchantId,
            merchant_key: options.merchantKey,
            return_url: `${window.location.origin}/wallet?payment=success&gateway=payfast&paymentId=${paymentId}`,
            cancel_url: `${window.location.origin}/wallet?payment=cancelled&gateway=payfast&paymentId=${paymentId}`,
            notify_url: `${window.location.origin}/api/payfast/notify`,
            name_first: this.config.userName.split(' ')[0],
            name_last: this.config.userName.split(' ')[1] || '',
            email_address: this.config.userEmail,
            m_payment_id: paymentId,
            amount: amount.toFixed(2),
            item_name: 'Wallet Top-up',
            item_description: 'Adding funds to wallet'
        };
        
        for (const key in params) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = params[key];
            form.appendChild(input);
        }
        
        document.body.appendChild(form);
        form.submit();
    },

    // PayTM Payment Gateway
    paytm: async function (amount, options, paymentId, resolve, reject) {
        try {
            const response = await fetch('/api/paytm/create-order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.config.csrfToken
                },
                body: JSON.stringify({
                    amount: amount,
                    paymentId: paymentId,
                    userId: this.config.userId
                })
            });
            
            const data = await response.json();
            
            if (!data.txnToken) {
                throw new Error('Could not create PayTM order');
            }
            
            const paytmConfig = {
                root: "",
                flow: "DEFAULT",
                data: {
                    orderId: data.orderId,
                    token: data.txnToken,
                    tokenType: "TXN_TOKEN",
                    amount: amount.toString()
                },
                handler: {
                    notifyMerchant: (eventName, data) => {
                        if (eventName === 'APP_CLOSED') {
                            reject(new Error('Payment window closed'));
                        } else if (eventName === 'SUCCESS') {
                            resolve({
                                reference: data.TXNID,
                                gateway: 'paytm',
                                amount: amount,
                                status: 'completed',
                                paymentId: paymentId
                            });
                        }
                    }
                }
            };
            
            if (window.Paytm && window.Paytm.CheckoutJS) {
                window.Paytm.CheckoutJS.init(paytmConfig).then(() => {
                    window.Paytm.CheckoutJS.invoke();
                });
            } else {
                throw new Error('PayTM SDK not loaded');
            }
        } catch (error) {
            reject(error);
        }
    },

    // Xendit Payment Gateway
    xendit: async function (amount, options, paymentId, resolve, reject) {
        try {
            const response = await fetch('/api/xendit/create-invoice', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.config.csrfToken
                },
                body: JSON.stringify({
                    amount: amount,
                    paymentId: paymentId,
                    userId: this.config.userId,
                    email: this.config.userEmail
                })
            });
            
            const data = await response.json();
            
            if (!data.invoice_url) {
                throw new Error('Could not create Xendit invoice');
            }
            
            // Store resolve/reject in window to access after redirect
            window.xenditPaymentResolve = resolve;
            window.xenditPaymentReject = reject;
            window.xenditPaymentData = {
                gateway: 'xendit',
                amount: amount,
                paymentId: paymentId
            };
            
            window.location.href = data.invoice_url;
        } catch (error) {
            reject(error);
        }
    },

    // MercadoPago Payment Gateway
    mercadopago: async function (amount, options, paymentId, resolve, reject) {
        try {
            const response = await fetch('/api/mercadopago/create-preference', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.config.csrfToken
                },
                body: JSON.stringify({
                    amount: amount,
                    paymentId: paymentId,
                    userId: this.config.userId,
                    description: 'Wallet Top-up'
                })
            });
            
            const data = await response.json();
            
            if (!data.init_point) {
                throw new Error('Could not create MercadoPago preference');
            }
            
            // Store resolve/reject in window to access after redirect
            window.mercadopagoPaymentResolve = resolve;
            window.mercadopagoPaymentReject = reject;
            window.mercadopagoPaymentData = {
                gateway: 'mercadoPago',
                amount: amount,
                paymentId: paymentId
            };
            
            window.location.href = data.init_point;
        } catch (error) {
            reject(error);
        }
    },

    // OrangePay Payment Gateway
    orangepay: async function (amount, options, paymentId, resolve, reject) {
        try {
            const response = await fetch('/api/orangepay/create-order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.config.csrfToken
                },
                body: JSON.stringify({
                    amount: amount,
                    paymentId: paymentId,
                    userId: this.config.userId,
                    merchantCode: options.merchantKey
                })
            });
            
            const data = await response.json();
            
            if (!data.payment_url) {
                throw new Error('Could not create OrangePay order');
            }
            
            // Store resolve/reject in window to access after redirect
            window.orangepayPaymentResolve = resolve;
            window.orangepayPaymentReject = reject;
            window.orangepayPaymentData = {
                gateway: 'orangePay',
                amount: amount,
                paymentId: paymentId
            };
            
            window.location.href = data.payment_url;
        } catch (error) {
            reject(error);
        }
    },

    verifyPayment: async function (result) {
        try {            
            // Call success callback
            this.config.onSuccess({
                ...result,
                firebaseUid: this.config.firebaseUid
            });
            
            return true;
        } catch (error) {
            console.error('Payment verification failed:', error);
            throw new Error('Payment verification failed');
        }
    }
};