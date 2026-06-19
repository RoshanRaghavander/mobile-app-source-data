const admin = require ("firebase-admin");
const serviceAccount = require('./credentials.json'); // Adjust the path if needed
const projectId = serviceAccount.project_id;

admin.initializeApp({
    credential: admin.credential.cert(serviceAccount),
    databaseURL: "https://${projectId}-default-rtdb.firebaseio.com" // Replace with your database URL
});

const firestore = admin.firestore();
/*
** Auto cancel ride after 24 hours
*/
async function autoCancelOrder() {
    const dateToMilliSec = admin.firestore.Timestamp.now().toMillis();
    const yesterdayDate = admin.firestore.Timestamp.fromMillis(dateToMilliSec - (24 * 60 * 60 * 1000));

    const ordersSnapshot = await firestore.collection('booked_parking_order').where('status', '==', 'placed').where('bookingEndTime', '<', yesterdayDate).get();
    if(ordersSnapshot.size > 0) {
        ordersSnapshot.forEach(function(doc) {
            const orderData = doc.data();
            if (!orderData) {
                console.log("No order data");
                return;
            }
            firestore.collection('booked_parking_order').doc(orderData.id).update({
                status: "canceled"
            });
            console.log("order status changed successfully");
        });
    }else{
        console.log("No results found for orders");
    }
   
};
autoCancelOrder();

