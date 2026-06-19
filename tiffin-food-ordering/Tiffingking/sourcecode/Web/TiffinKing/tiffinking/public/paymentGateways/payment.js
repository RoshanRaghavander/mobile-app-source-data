"use strict";

document.addEventListener('change', function (e) {
    if (e.target.classList.contains('paymentMethod')) {
        const paymentMethod = e.target.value;

        for (let item in gateway) {
            const div = document.getElementById(item + '_div');
            if (item === paymentMethod && gateway[item]) {
                div.style.display = "block";
            } else {
                if (div) div.style.display = 'none';
            }
        }
    }
});

document.addEventListener('click', function (e) {
    if (e.target.classList.contains('close-button')) {
        const parent = e.target.parentElement;
        if (parent) parent.style.display = 'none';
    }
});

const form = document.getElementById('paymentForm');
form.addEventListener('submit', function (event) {
    event.preventDefault();

    const checkedInput = form.querySelector('input[name="paymentMethod"]:checked');
    const paymentMethod = checkedInput ? checkedInput.value : null;

    let submit = false;
    for (let item in submitGateway) {
        if (item === paymentMethod) {
            submit = true;
            if (typeof window[paymentMethod + '_payment'] === 'function') {
                window[paymentMethod + '_payment']();
            }
            break;
        }
    }

    if (!submit) {
        form.submit();
    }
});
