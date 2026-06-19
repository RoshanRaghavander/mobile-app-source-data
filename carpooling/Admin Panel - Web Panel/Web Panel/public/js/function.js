// Publish ride step 3 page js

document.addEventListener("DOMContentLoaded", function () {

    let count = 3;              
    const min = 1;              
    const max = 10;             

    const minusBtn = document.getElementById("minusBtn");
    const plusBtn = document.getElementById("plusBtn");
    const display = document.getElementById("passengerCount");

    function updateDisplay() {
        display.innerText = String(count).padStart(2, "0");
    }

    minusBtn.addEventListener("click", function () {
        if (count > min) {
            count--;
            updateDisplay();
        }
    });

    plusBtn.addEventListener("click", function () {
        if (count < max) {
            count++;
            updateDisplay();
        }
    });

});

// Publish ride step 4 page js

document.addEventListener("DOMContentLoaded", function () {

    let count = 1;              
    const min = 1;              
    const max = 100;            

    const minusBtn = document.getElementById("minusBtn1");
    const plusBtn = document.getElementById("plusBtn1");
    const display = document.getElementById("passengerCount1");

    function updateDisplay() {
        // Format: 01–09, 10–99, 100
        if (count < 10) {
            display.innerText = "0" + count;
        } else {
            display.innerText = count;
        }
    }

    minusBtn.addEventListener("click", function () {
        if (count > min) {
            count--;
            updateDisplay();
        }
    });

    plusBtn.addEventListener("click", function () {
        if (count < max) {
            count++;
            updateDisplay();
        }
    });

    updateDisplay();
});