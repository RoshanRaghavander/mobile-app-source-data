"use strict";

//Header fixed onscroll part start
window.addEventListener('scroll', function () {
    const headernav = document.querySelector('.header')

    if (window.pageYOffset >= 40) {
        headernav?.classList.add('bg-white', "shadowheader")
    }
    else {
        headernav?.classList.remove('bg-white', "shadowheader")
    }
});

// /* Installer menu active code start */
const handleLinkForInstaller = (param) => {
    window.location.replace(param);
};

document.querySelectorAll('.close-alert-button').forEach(function (button) {
    button.addEventListener('click', function () {
        this.parentElement.remove();
    });
});

// /* Installer menu active code close */



function singleActive(parent, child, active) {
    const sizetab = document.querySelector(parent)
    const sizes = sizetab?.querySelectorAll(child)
    sizes?.forEach(size => {
        size.addEventListener('click', function () {
            sizes.forEach(item => item.classList.remove(active))
            size.classList.add(active)
        })
    })
}
singleActive('.size-tabs', 'label', 'active')
singleActive('.day-tabs', 'label', 'active')
singleActive('.payment-fieldset', 'label', 'active')

function groupCheck(targetElement, toggleClass) {
    let toggleElement = document?.querySelectorAll(targetElement);
    toggleElement?.forEach((itemElement) => {
        itemElement?.addEventListener("click", function () {
            let checkInput = itemElement?.querySelector("input");
            itemElement?.classList?.toggle(toggleClass);
            if (!checkInput.checked) checkInput.checked = true
            else checkInput.checked = false
        })
    })
}
groupCheck(".extra", "active");
groupCheck(".addon", "active");

//modal functionality
const modaldivs = document.querySelectorAll('.modal')
const modalSets = document?.querySelectorAll("[data-modal]");
const closemodal = document.querySelectorAll('.close-modal')
modalSets.forEach((modalSet) => {
    modalSet.addEventListener('click', function () {
        const target = document.querySelector(modalSet.dataset.modal)
        target.classList.add('active')
        document.body.classList.add('overflow-hidden')
    })
})
closemodal.forEach(closedrawer => {
    closedrawer.addEventListener('click', function (event) {
        modaldivs.forEach(drawerdiv => {
            drawerdiv.classList.remove('active')
            document.body.classList.remove('overflow-hidden')
        })
    })
});



//Cookie paper open close
window.addEventListener("DOMContentLoaded", function () {
    const cookieAlert = document.getElementById("cookie");
    const closebtn = document.querySelectorAll(".close-cookie");
    cookieAlert?.classList.remove("close", "sm:bottom-6");
    setTimeout(() => {
        cookieAlert?.classList.add("open");
    }, 1000);
    closebtn.forEach((btn) => {
        btn.addEventListener('click', function () {
            cookieAlert?.classList.remove("open", "sm:bottom-6");
        })
    });
});

// /* Other button tab stat */
document.querySelectorAll('.other-tabBtn').forEach(function (tabBtn) {
    tabBtn.addEventListener('click', function () {
        document.querySelectorAll('.other-tabBtn').forEach(function (btn) {
            btn.classList.remove('active');
            const tab = btn.getAttribute('data-tab');
            if (tab) {
                const tabElement = document.querySelector(tab);
                if (tabElement) {
                    tabElement.classList.remove('active');
                }
            }
        });

        this.classList.add('active');
        const dataTab = this.getAttribute('data-tab');
        if (dataTab) {
            const tabElement = document.querySelector(dataTab);
            if (tabElement) {
                tabElement.classList.add('active');
            }
        }
    });
});
// /* Other button tab end */

// /* Message code start */
document.addEventListener('click', function (event) {
    if (event.target.classList.contains('close-the-image-file')) {
        event.target.parentElement.remove();
        document.querySelector('.chat-footer-data-list')?.classList.add('hidden');
    }
});

// /* Message code end */

// /* Pos Calculator Part  start */
function solve(val, id) {
    var v = document.getElementById(id);
    v.value += val;
}
function Clear(id) {
    var inp = document.getElementById(id);
    inp.value = '';
}
function Back(id) {
    var ev = document.getElementById(id);
    ev.value = ev.value.slice(0, -1);
}

// /* Pos Calculator Part  End */

// /* Pos Keyboard Part  start */
let changesht = [1, 2, 3, 4, 5, 6, 7, 8, 9, 0, "q", "w", "e", "r", "t", "y", "u", "i", "o", "p", '⇧', "a", "s", "d", "f", "g", "h", "j", "k", '←', "l", "z", "x", "c", "v", "b", "n", "m"]
let originalsht = [1, 2, 3, 4, 5, 6, 7, 8, 9, 0, "Q", "W", "E", "R", "T", "Y", "U", "I", "O", "P", '⇧', "A", "S", "D", "F", "G", "H", "J", "K", '←', "L", "Z", "X", "C", "V", "B", "N", "M"]
function backspace(id) {
    let textBoard = document.getElementById(id)
    textBoard.value = textBoard.value.slice(0, textBoard.value.length - 1)
}

const evaluateClick = (e) => {
    let btnclicked = e.target.classList[0]
    if (btnclicked != "board" && btnclicked != "rows") {
        let btnText = e.target.innerText
        let btnId = e.target.parentElement.parentElement.querySelector('input').getAttribute('id')
        action(btnText, btnId)
    }
}

function shift(btnId) {
    let btn = document.getElementById(btnId).parentElement.parentElement.querySelector('.shifter')
    if (btn?.classList.contains("noshift")) {
        shifton(changesht, btnId)
    } else {
        shifton(originalsht, btnId)
    }
}


function shifton(change, btnId) {
    let shift = document.getElementById(btnId).parentElement.parentElement.querySelector('.shifter');
    shift?.classList.toggle("noshift");
    let btnchng = document.getElementById(btnId).parentElement.parentElement.querySelectorAll(".cng");
    Array.from(btnchng).forEach((value, index) => {
        value.innerText = change[index]
    });
}

const action = (btnText, btnId) => {
    switch (btnText) {
        case '←':
            backspace(btnId)
            break
        case "⇧":
            shift(btnId)
            break
        default:
            setText(btnText, btnId)
    }
}

const setText = (text, id) => {
    const element = document.getElementById(id);
    const cursorPosition = element.selectionStart;
    const currentText = element.value;
    element.value = currentText.substring(0, cursorPosition) + text + currentText.substring(cursorPosition);
    element.selectionStart = element.selectionEnd = cursorPosition + text.length;
    element.focus();
};

let boards = document.querySelectorAll(".board");
const createkeyboard = (mfs) => {
    const mfsdiv = document.getElementById(mfs)
    const divboard = mfsdiv.lastElementChild
    divboard.addEventListener("click", evaluateClick)
    if (divboard.childElementCount == 0) {
        originalsht.map(sht => {
            const div = document.createElement('div')
            div.classList.add('btnr', 'cng')
            if (sht == '⇧') {
                div.classList.add('noshift', 'row-span-2', 'col-span-1', 'shifter')
                div.textContent = sht
            }
            else if (sht == '←') {
                div.classList.add('row-span-2', 'col-span-1')
                div.textContent = sht
            }
            else {
                div.textContent = sht
            }
            divboard.appendChild(div)
        })
    }

}

// /* Pos Keyboard Part  End */
