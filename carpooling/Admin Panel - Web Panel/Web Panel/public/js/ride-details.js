$(document).ready(function() {
    // Initialize elements
    const $tripInfoToggle = $('#tripInfoToggle');
    const $tripInfoDetails = $('#tripInfoDetails');
    const $tripInfoChevron = $('#tripInfoChevron');
    const $viewRouteBtns = $('.view-route-btn');
    const $routeModal = $('#routeModal');
    const $routeDetails = $('#routeDetails');
    const $confirmRideBtn = $('#confirmRideBtn');
    
    // Add class to view route buttons for easy selection
    $('#viewRouteBtn, #viewRouteBtn2').addClass('view-route-btn');

    // Toggle trip info
    $tripInfoToggle.on('click', () => {
        $tripInfoDetails.toggleClass('hidden');
        $tripInfoChevron.toggleClass('rotate-90');
    });

    // View route modal
    $viewRouteBtns.on('click', showRouteModal);
    $('[data-modal-close]').on('click', () => $routeModal.addClass('hidden'));

    // Fetch booking data from Firestore
    const bookingId = window.location.pathname.split('/').pop();
    fetchBookingData(bookingId);

    async function fetchBookingData(id) {
        try {
            const doc = await db.collection('booking').doc(id).get();
            if (!doc.exists) throw new Error('Booking not found');
            
            const data = doc.data();
            displayBookingData(data);
        } catch (error) {
            console.error("Error loading booking:", error);
            alert("Error loading booking details");
        }
    }

    function displayBookingData(data) {
        // Basic info
        $('#availableSeats').text(parseInt(data.totalSeat) - parseInt(data.bookedSeat));
        $('#pricePerSeat').text(formatPrice(data.pricePerSeat));
        
        // Trip info
        $('#departureDateTime').text(formatDate(data.departureDateTime));
        $('#estimatedTime, #distance').text(data.estimatedTime, formatDistance(data.distance));
        $('#luggageAllowed').text(`${data.luggageAllowed} ${data.luggageAllowed === "1" ? "luggage" : "luggages"}`);
        $('#passengerSeating').text(data.twoPassengerMaxInBack ? "2 Passengers Max in Back" : "Standard seating");
        $('#womenOnly').text(data.womenOnly ? "Women only ride" : "Open to all");
        
        // Locations
        $('#pickupCity, #dropCity').text(extractCity(data.pickUpAddress), extractCity(data.dropAddress));
        $('#pickupAddress, #dropAddress').text(data.pickUpAddress, data.dropAddress);
        
        // Stopovers
        const $stopoversContainer = $('#stopoversContainer').empty();
        if (data.stopOver?.length) {
            data.stopOver.forEach((stop, i) => {
                const stopInfo = data.stopOverList[i] || {};
                $stopoversContainer.append(`
                    <div class="ml-1.5 border-l-2 border-dashed border-gray-300 dark:border-gray-600 h-8"></div>
                    <div class="flex items-start">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mt-2 flex-shrink-0"></div>
                        <div class="ml-4 flex-1">
                            <div class="text-blue-600 dark:text-blue-400 font-medium text-lg mb-1">${stop.name}</div>
                            ${stopInfo.distance ? `
                            <div class="text-gray-600 dark:text-gray-400 text-sm">
                                ${stopInfo.distance.text}, ${stopInfo.duration.text}
                            </div>` : ''}
                        </div>
                    </div>
                `);
            });
        }
        
        // Driver & Vehicle
        $('#driverName').text("Priyank Vyas"); // Replace with actual driver data
        data.driverVerify && $('#driverVerifyBadge').removeClass('hidden');
        
        const vehicle = data.vehicleInformation;
        $('#vehicleInfo').text(`${vehicle.vehicleBrand.name} ${vehicle.vehicleModel.name} (${vehicle.vehicleRegistrationYear})`);
        $('#vehicleImage').attr('src', vehicle.vehicleImages?.[0] || 'https://via.placeholder.com/300?text=No+Vehicle+Image');
        
        // Preferences
        const prefs = data.travelPreference || {};
        $('#chattinessValue').text(prefs.chattiness || '-');
        $('#musicValue').text(prefs.music || '-');
        $('#petsValue').text(prefs.pets || '-');
        $('#smokingValue').text(prefs.smoking || '-');
        
        // Distance indicators
        const firstStop = data.stopOverList?.[0];
        const lastStop = data.stopOverList?.[data.stopOverList?.length - 1];
        $('#distanceFromPickup').text(firstStop ? `${firstStop.distance.text} from pickup` : "Calculating...");
        $('#distanceFromDrop').text(lastStop ? `${lastStop.distance.text} from drop` : "Calculating...");
    }

    function showRouteModal() {
        $routeDetails.html(generateRouteDetails());
        $routeModal.removeClass('hidden');
    }

    function generateRouteDetails() {
        if (!window.bookingData) return '<p>Route details not available</p>';
        
        const data = window.bookingData;
        let stopsHTML = '';
        
        if (data.stopOver?.length) {
            data.stopOver.forEach((stop, i) => {
                const stopInfo = data.stopOverList[i] || {};
                stopsHTML += `
                    <div class="ml-1.5 border-l-2 border-dashed border-gray-300 dark:border-gray-600 h-4"></div>
                    <div class="flex items-start">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mt-1 flex-shrink-0"></div>
                        <div class="ml-2">
                            <div class="text-sm">${stop.name}</div>
                            ${stopInfo.distance ? `
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                ${stopInfo.distance.text} • ${stopInfo.duration.text} • ${formatPrice(stopInfo.price)}
                            </div>` : ''}
                        </div>
                    </div>
                `;
            });
        }
        
        return `
            <div class="border-b border-gray-200 dark:border-gray-700 pb-3">
                <h4 class="font-medium">Main Route</h4>
                <div class="flex items-start mt-2">
                    <div class="w-3 h-3 bg-red-500 rounded-full mt-1 flex-shrink-0"></div>
                    <div class="ml-2">
                        <div class="text-sm">${data.pickUpAddress}</div>
                    </div>
                </div>
                ${stopsHTML}
                <div class="ml-1.5 border-l-2 border-dashed border-gray-300 dark:border-gray-600 h-4"></div>
                <div class="flex items-start">
                    <div class="w-3 h-3 bg-green-500 rounded-full mt-1 flex-shrink-0"></div>
                    <div class="ml-2">
                        <div class="text-sm">${data.dropAddress}</div>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <h4 class="font-medium">Trip Summary</h4>
                <div class="grid grid-cols-2 gap-2 mt-2 text-sm">
                    <div class="text-gray-600 dark:text-gray-400">Distance:</div>
                    <div class="text-right">${formatDistance(data.distance)}</div>
                    <div class="text-gray-600 dark:text-gray-400">Time:</div>
                    <div class="text-right">${data.estimatedTime}</div>
                    <div class="text-gray-600 dark:text-gray-400">Departure:</div>
                    <div class="text-right">${formatDate(data.departureDateTime)}</div>
                    <div class="text-gray-600 dark:text-gray-400">Price:</div>
                    <div class="text-right">${formatPrice(data.pricePerSeat)}/seat</div>
                </div>
            </div>
        `;
    }

    // Helper functions
    const formatDate = (dateStr) => dateStr ? new Date(dateStr).toLocaleString('en-US', {
        month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit', hour12: true
    }) : 'Not specified';

    const formatDistance = (meters) => meters ? `${(meters/1000).toFixed(1)} km` : '0 km';
    const formatPrice = (price) => `$${parseFloat(price || 0).toFixed(2)}`;
    const extractCity = (address) => address?.split(',')[0]?.trim() || '';

    // After driverData is fetched (set verify flag) before badge logic
    bookingData.driverVerify = !!driverData.isVerify;
    // Existing logic can stay; ensure showing/hiding uses bookingData.driverVerify
    if (bookingData.driverVerify) {
      $('#driverVerifyBadge').removeClass('hidden').text(typeof lang!=='undefined' && lang.verified ? lang.verified : 'Vérifié');
    } else {
      $('#driverVerifyBadge').removeClass('hidden').text(typeof lang!=='undefined' && lang.unverified ? lang.unverified : 'Non vérifié');
    }
});