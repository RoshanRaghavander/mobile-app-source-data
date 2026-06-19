/**
 * Common calculation logic for package/test prices
 * Used in create/edit test & package forms
 */
window.calculateAmounts = function (params) {
    let basePrice = parseFloat(params.basePrice) || 0;

    // Step 1: Inclusive Tax
    // Logic: Add inclusive tax to base price FIRST
    // Based on Modules/Appointment/Trait/AppointmentTrait.php logic
    let inclusiveTaxAmount = 0;
    if (params.isInclusive) {
        let inclusiveTaxes = [];
        try {
            if (params.inclusiveTaxJson && params.inclusiveTaxJson !== 'null' && params.inclusiveTaxJson !== '') {
                // Handle if it's already an object or needs parsing
                inclusiveTaxes = typeof params.inclusiveTaxJson === 'string'
                    ? JSON.parse(params.inclusiveTaxJson)
                    : params.inclusiveTaxJson;
            }
        } catch (e) {
            console.error("Invalid inclusive tax JSON", e);
        }

        if (Array.isArray(inclusiveTaxes)) {
            inclusiveTaxes.forEach(tax => {
                let amount = 0;
                if (tax.type === 'percent' || tax.type === 'percentage') {
                    amount = (parseFloat(tax.value) / 100) * basePrice;
                } else {
                    amount = parseFloat(tax.value);
                }
                inclusiveTaxAmount += amount;
            });
        }
    }

    // Current Subtotal (Base + Inclusive Tax)
    let currentAmount = basePrice + inclusiveTaxAmount;

    // Step 2: Discount
    // Logic: Apply discount on (base price + inclusive tax)
    if (params.isDiscount) {
        let discountVal = 0;
        if (params.discountType === 'percentage') {
            discountVal = (currentAmount * parseFloat(params.discountPrice || 0) / 100);
        } else {
            discountVal = parseFloat(params.discountPrice || 0);
        }
        currentAmount = Math.max(0, currentAmount - discountVal);
    }

    // Capture Price After Discount
    let priceAfterDiscount = currentAmount;

    // Step 3: Exclusive Tax
    // Logic: Calculate exclusive tax on subtotal (after discount)
    let exclusiveTaxAmount = 0;
    let exclusiveTaxes = [];
    try {
        if (params.exclusiveTaxJson && params.exclusiveTaxJson !== 'null' && params.exclusiveTaxJson !== '') {
            exclusiveTaxes = typeof params.exclusiveTaxJson === 'string'
                ? JSON.parse(params.exclusiveTaxJson)
                : params.exclusiveTaxJson;
        }
    } catch (e) {
        console.error("Invalid exclusive tax JSON", e);
    }

    if (Array.isArray(exclusiveTaxes)) {
        exclusiveTaxes.forEach(tax => {
            let amount = 0;
            if (tax.type === 'percent' || tax.type === 'percentage') {
                amount = (parseFloat(tax.value) / 100) * currentAmount;
            } else {
                amount = parseFloat(tax.value);
            }
            exclusiveTaxAmount += amount;
        });
    }

    let finalAmount = currentAmount + exclusiveTaxAmount;

    return {
        price_after_discount: priceAfterDiscount,
        amount_after_tax: finalAmount
    };
};
