importScripts('https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.10.1/firebase-messaging.js');
let config = {
        apiKey: "AIzaSyBXCMHPTYkbjU1m3-DdHoBUto0uuwgzxP4",
        authDomain: "tiffinking-1e561.firebaseapp.com",
        projectId: "tiffinking-1e561",
        storageBucket: "tiffinking-1e561.firebasestorage.app",
        messagingSenderId: "260991804052",
        appId: "1:260991804052:web:14ad8bba6a48168f5fca81",
        measurementId: "G-TPMN439PME",
 };
firebase.initializeApp(config);
const messaging = firebase.messaging();
messaging.onBackgroundMessage((payload) => {
    const notificationTitle = payload.notification.title;
    const notificationOptions = {
        body: payload.notification.body,
        icon: '/images/default/firebase-logo.png'
    };
    self.registration.showNotification(notificationTitle, notificationOptions);
});
