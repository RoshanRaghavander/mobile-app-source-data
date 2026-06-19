
const script1 = document.createElement('script');
script1.src = '/js/pages/wallet.js';
document.body.appendChild(script1);

// Repeat for each page:
['search', 'profile', 'my-rides', 'inbox'].forEach(name => {
    const script = document.createElement('script');
    script.src = `/js/pages/${name}.js`;
    document.body.appendChild(script);
});


// You can also add common UI code here if needed
console.log('UI.js loaded');
