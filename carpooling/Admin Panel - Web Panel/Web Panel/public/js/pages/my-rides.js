// Global variable to store distance unit preference
var distanceUnit = 'km';
var distanceLabel = 'km';

// Function to fetch distance settings from Firestore
async function fetchDistanceSettings() {
    try {
        const settingsDoc = await db.collection('settings').doc('globalKey').get();
        if (settingsDoc.exists) {
            const settings = settingsDoc.data();
         
            if (settings.distanceType === 'miles') {
                distanceUnit = 'miles';
                distanceLabel = 'miles';
            } else {
                distanceUnit = 'km';
                distanceLabel = 'km';
            }
        } else {
          
            distanceUnit = 'km';
            distanceLabel = 'km';
        }
      
    } catch (error) {
        console.error('Error fetching distance settings:', error);
        // Keep default km if error occurs
        distanceUnit = 'km';
        distanceLabel = 'km';
    }
}

// Function to convert km to miles if needed
function formatDistanceByAdminASettings(km) {
    if (!km && km !== 0) return 'N/A';
    
    if (distanceUnit === 'miles') {
        // Convert km to miles (1 km = 0.621371 miles)
        const miles = km * 0.621371;
        return `${Math.round(miles)} ${distanceLabel}`;
    } else {
        return `${Math.round(km)} ${distanceLabel}`;
    }
}
// State management
const state = {
  activeTab: 'booked',
  bookedStatusFilter: 'all',
  publishedStatusFilter: 'all',
  selectedRide: null,
  ridesData: {
    bookedRides: [],
    publishedRides: []
  }
};

// Map instances storage
let mapInstances = new Map();

// Utility functions
const utils = {
  getTimezoneFromCoordinates: (lat, lng) => {
    const timezoneMap = {
      atlantic: { minLat: 43, maxLat: 70, minLng: -70, maxLng: -52, timezone: 'America/Halifax' },
      eastern: { minLat: 24, maxLat: 60, minLng: -85, maxLng: -65, timezone: 'America/Toronto' },
      central: { minLat: 25, maxLat: 60, minLng: -106, maxLng: -85, timezone: 'America/Winnipeg' },
      mountain:{ minLat: 31, maxLat: 60, minLng: -125, maxLng: -106, timezone: 'America/Denver' },
      pacific: { minLat: 32, maxLat: 60, minLng: -140, maxLng: -114, timezone: 'America/Vancouver' },
      alaska:  { minLat: 54, maxLat: 72, minLng: -180, maxLng: -129, timezone: 'America/Anchorage' },
      hawaii:  { minLat: 18, maxLat: 23, minLng: -162, maxLng: -154, timezone: 'Pacific/Honolulu' }
    };
    for (const b of Object.values(timezoneMap)) {
      if (lat >= b.minLat && lat <= b.maxLat && lng >= b.minLng && lng <= b.maxLng) return b.timezone;
    }
    return 'America/Toronto';
  },
  formatDate: (date, options, pickupCoordinates = null) => {
    if (!date) return 'N/A';
    try {
      let timezone = 'America/Toronto';
      if (pickupCoordinates?.lat && pickupCoordinates?.lng) {
        timezone = utils.getTimezoneFromCoordinates(parseFloat(pickupCoordinates.lat), parseFloat(pickupCoordinates.lng));
      }
      return new Date(date).toLocaleString('fr-CA', { ...options, timeZone: timezone });
    } catch {
      return 'Invalid date';
    }
  },
  formatCurrency: (amount) =>
    new Intl.NumberFormat('fr-CA', { style: 'currency', currency: 'CAD' }).format(amount || 0),
  formatDuration: (minutes) => {
    if (!minutes) return 'N/A';
    const h = Math.floor(minutes / 60);
    const m = minutes % 60;
    return `${h > 0 ? `${h}h ` : ''}${m}m`;
  },  
  translateStatus: (status) => {
    if (!status) return 'Unknown';
    const statusMap = {
      placed:    (typeof lang !== 'undefined' && lang.placed)    || 'Placed',
      accepted:  (typeof lang !== 'undefined' && lang.accepted)  || 'Accepted',
      rejected:  (typeof lang !== 'undefined' && lang.rejected)  || 'Rejected',
      booked:    (typeof lang !== 'undefined' && lang.booked)    || 'Booked',
      cancelled: (typeof lang !== 'undefined' && lang.cancelled) || 'Cancelled',
      on_going:  (typeof lang !== 'undefined' && lang.on_going)  || 'Ongoing',
      ongoing:   (typeof lang !== 'undefined' && lang.on_going)  || 'Ongoing',
      completed: (typeof lang !== 'undefined' && lang.completed) || 'Completed'
    };
    return statusMap[status.toLowerCase()] || status.charAt(0).toUpperCase() + status.slice(1);
  }
};

// Google Maps
function initializeGoogleMaps() {
  if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
    setTimeout(initializeGoogleMaps, 500);
    return;
  }
  $('.ride-card[data-ride-type="published"]').each(function() {
    const rideId = $(this).data('ride-id');
    const rideType = $(this).data('ride-type');

    if ($(this).find(`#mapimg-${rideId}`).length > 0) {
        return;
    }

    if (mapInstances.has(rideId)) return;

    const ride = state.ridesData[`${rideType}Rides`].find(r => r.id === rideId);
    if (!ride?.pickupCoordinates?.lat) return;

    const mapContainer = $(`
      <div class="ride-map-container" id="mapimg-${rideId}" style="margin-top:15px;">
        <div class="map-header" style="padding:8px 12px;background:#f8f9fa;border-radius:8px 8px 0 0;font-size:14px;font-weight:500;color:#6b7280;display:flex;align-items:center;">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
               stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
               style="margin-right:6px">
            <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon>
            <line x1="8" y1="2" x2="8" y2="18"></line>
            <line x1="16" y1="6" x2="16" y2="22"></line>
          </svg>
          ${window.lang?.itinerary || 'Itinerary'}
        </div>
        <div class="ride-map" id="map-${rideId}" style="height:200px;border-radius:0 0 8px 8px;border:1px solid #e5e7eb;border-top:none;"></div>
      </div>
    `);    
    
    mapContainer.addClass('map-container');
    
    $(this).find('.ride-details').after(mapContainer);
    setTimeout(()=>initializeRideMap(rideId, ride),100);
  });
}

function initializeRideMap(rideId, ride){
  try{
    const el = document.getElementById(`map-${rideId}`);
    if(!el) return;
    const pickupLatLng = { lat: parseFloat(ride.pickupCoordinates.lat), lng: parseFloat(ride.pickupCoordinates.lng) };
    const map = new google.maps.Map(el,{
      zoom:12,
      center:pickupLatLng,
      mapTypeId:google.maps.MapTypeId.ROADMAP,
      disableDefaultUI:true,
      zoomControl:true,
      styles:[
        {featureType:'poi',elementType:'labels',stylers:[{visibility:'off'}]},
        {featureType:'transit',elementType:'labels',stylers:[{visibility:'off'}]}
      ]
    });
    const pickupMarker = new google.maps.Marker({
      position:pickupLatLng,
      map,
      title:ride.pickupAddress,
      icon:{
        url:'data:image/svg+xml;charset=UTF-8,'+encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#10B981" stroke="white" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"/></svg>`),
        scaledSize:new google.maps.Size(32,32),
        anchor:new google.maps.Point(16,32)
      }
    });
    if(ride.dropCoordinates?.lat && ride.dropCoordinates?.lng){
      const dropLatLng = { lat: parseFloat(ride.dropCoordinates.lat), lng: parseFloat(ride.dropCoordinates.lng) };
      const dropMarker = new google.maps.Marker({
        position:dropLatLng,
        map,
        title:ride.dropAddress,
        icon:{
          url:'data:image/svg+xml;charset=UTF-8,'+encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#EF4444" stroke="white" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"/></svg>`),
          scaledSize:new google.maps.Size(32,32),
          anchor:new google.maps.Point(16,32)
        }
      });
      const ds = new google.maps.DirectionsService();
      const dr = new google.maps.DirectionsRenderer({
        suppressMarkers:true,
        polylineOptions:{strokeColor:'#3B82F6',strokeWeight:4,strokeOpacity:0.8}
      });
      dr.setMap(map);
      ds.route({
        origin:pickupLatLng,
        destination:dropLatLng,
        travelMode:google.maps.TravelMode.DRIVING
      },(res,status)=>{
        if(status===google.maps.DirectionsStatus.OK) dr.setDirections(res);
      });
      const bounds = new google.maps.LatLngBounds();
      bounds.extend(pickupLatLng); bounds.extend(dropLatLng);
      map.fitBounds(bounds);
      google.maps.event.addListenerOnce(map,'bounds_changed',()=>{
        if(map.getZoom()>15) map.setZoom(15);
      });     
      dropMarker.addListener('click', ()=>{
        new google.maps.InfoWindow({
          content:`<div style="padding:8px;max-width:200px;font-family:system-ui,-apple-system,sans-serif;">
            <div style="display:flex;align-items:center;margin-bottom:6px;">
              <span style="color:#EF4444;font-size:16px;margin-right:4px;">🏁</span>
              <strong style="color:#EF4444;">${window.lang?.destination || 'Destination'}</strong>
            </div>
            <div style="margin:4px 0;font-size:14px;line-height:1.4;">${ride.dropAddress}</div>
            <small style="color:#6B7280;">${window.lang?.distance || 'Distance'}: ${formatDistanceByAdminASettings(ride.distance || 0)}</small>
          </div>`
        }).open(map, dropMarker);
      });
    }
    mapInstances.set(rideId,map);
    pickupMarker.addListener('click', ()=>{
      new google.maps.InfoWindow({
        content:`<div style="padding:8px;max-width:200px;font-family:system-ui,-apple-system,sans-serif;">
          <div style="display:flex;align-items:center;margin-bottom:6px;">
            <span style="color:#10B981;font-size:16px;margin-right:4px;">🚗</span>
            <strong style="color:#10B981;">${window.lang?.pickup || 'Pickup'}</strong>
          </div>
          <div style="margin:4px 0;font-size:14px;line-height:1.4;">${ride.pickupAddress}</div>
          <small style="color:#6B7280;">
            ${utils.formatDate(ride.pickupTime,{weekday:'short',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'},ride.pickupCoordinates)}
          </small>
        </div>`
      }).open(map, pickupMarker);
    });
  }catch(e){ console.error('Map error', e); }
}

async function fetchUserRides() {
  try {
    const userId = firebaseUid;
    const bookedRides = [];
    const publishedRides = [];
    
    
    
    // Create two separate queries to optimize data retrieval
    // Query 1: Rides where user is the driver (published rides)
    const driverQuery = await db.collection('booking')
      .where('createdBy', '==', userId)
      .orderBy('departureDateTime', 'desc')
      .get();
    
    // Query 2: Rides where user is a passenger (booked rides)
    const passengerQuery = await db.collection('booking')
      .where('bookedUserId', 'array-contains', userId)
      .orderBy('departureDateTime', 'desc')
      .get();
    
    // Combine all relevant rides (avoid duplicates if user is both driver and passenger)
    const allDocsMap = new Map();
    
    // Add driver rides
    driverQuery.docs.forEach(doc => {
      allDocsMap.set(doc.id, { doc, type: 'driver' });
    });
    
    // Add passenger rides
    passengerQuery.docs.forEach(doc => {
      if (!allDocsMap.has(doc.id)) {
        allDocsMap.set(doc.id, { doc, type: 'passenger' });
      }
    });
    
    if (allDocsMap.size === 0) {
     
      return { bookedRides: [], publishedRides: [] };
    }
    
   
    
    // Collect all user IDs and vehicle IDs for batch fetching
    const userIds = new Set();
    const vehicleIds = new Set();
    const bookingIdsForPassenger = []; // For bookedUser subcollection checks
    
    for (const [bookingId, { doc, type }] of allDocsMap) {
      const data = doc.data();
      
      // Collect user IDs
      if (data.createdBy) userIds.add(data.createdBy);
      if (data.bookedUserId) data.bookedUserId.forEach(id => userIds.add(id));
      if (data.cancelledUserId) data.cancelledUserId.forEach(id => userIds.add(id));
      
      // Collect vehicle IDs
      if (data.vehicleInformation?.vehicleId) vehicleIds.add(data.vehicleInformation.vehicleId);
      
      // For passenger rides, we need the bookedUser subcollection data
      if (type === 'passenger') {
        bookingIdsForPassenger.push(bookingId);
      }
    }
    
   
    
    // Fetch all data in parallel
    const [userDocs, vehicleDocs, bookedUserDocs] = await Promise.all([
      Promise.all([...userIds].map(id => db.collection('users').doc(id).get())),
      Promise.all([...vehicleIds].map(id => db.collection('vehicles').doc(id).get())),
      // Fetch bookedUser subcollections for passenger rides only
      Promise.all(bookingIdsForPassenger.map(bookingId => 
        db.collection('booking').doc(bookingId).collection('bookedUser').doc(userId).get()
      ))
    ]);
    
    // Create lookup maps
    const usersMap = new Map(userDocs.map(d => [d.id, { id: d.id, ...d.data() }]));
    const vehiclesMap = new Map(vehicleDocs.map(d => [d.id, { id: d.id, ...d.data() }]));
    
    // Create map for booked user data
    const bookedUserMap = new Map();
    bookingIdsForPassenger.forEach((bookingId, index) => {
      const doc = bookedUserDocs[index];
      if (doc.exists) {
        bookedUserMap.set(bookingId, doc.data());
      } else {
        console.warn(`No bookedUser data found for booking ${bookingId}`);
      }
    });
    
    
    
    // Process each ride
    for (const [bookingId, { doc, type }] of allDocsMap) {
      const data = doc.data();
      
      const vehicleData = data.vehicleInformation?.vehicleId ? vehiclesMap.get(data.vehicleInformation.vehicleId) : null;
      
      const pickupTime = data.departureDateTime?.toDate();
      const duration = parseInt(data.estimatedTime) || 0;
      const dropTime = pickupTime ? new Date(pickupTime.getTime() + duration * 60000) : null;
      
      const pickupCoordinates = {
        lat: data.pickupLocation?.lat || data.pickupLatitude,
        lng: data.pickupLocation?.lng || data.pickupLongitude
      };
      const dropCoordinates = {
        lat: data.dropLocation?.lat || data.dropLatitude,
        lng: data.dropLocation?.lng || data.dropLongitude
      };
      
      // Handle passenger rides (booked rides)
      if (type === 'passenger') {
        const userBooking = bookedUserMap.get(bookingId);
        
        if (!userBooking) {
          console.warn(`No booking data for passenger ride ${bookingId}, skipping`);
          continue;
        }
        
        // Get driver data
        const driverId = data.createdBy;
        const driverData = usersMap.get(driverId);
        
        if (!driverData) {
          console.warn(`Driver not found for booking ${bookingId}`);
          continue;
        }
        
        const stopOver = userBooking.stopOver || [];
        const startAddress = stopOver.start_address || userBooking.pickupAddress;
        const endAddress = stopOver.end_address || userBooking.dropAddress;
        
        const bookedPickupCoords = stopOver.start_location ? 
          { lat: stopOver.start_location.lat, lng: stopOver.start_location.lng } : pickupCoordinates;
        const bookedDropCoords = stopOver.end_location ? 
          { lat: stopOver.end_location.lat, lng: stopOver.end_location.lng } : dropCoordinates;
        
        const reviewCount = parseFloat(driverData.reviewCount) || 0;
        const reviewSum = parseFloat(driverData.reviewSum) || 0;
        
        // Handle driver name
        let driverName = (window.lang?.driver || 'Driver');
        if (driverData.firstName && driverData.lastName) {
          driverName = driverData.firstName + ' ' + driverData.lastName;
        } else if (driverData.name) {
          driverName = driverData.name;
        }
       
        // Determine status
        let status;
        let originalStatus = data.status?.toLowerCase();
        const userBookingStatus = userBooking?.status ? userBooking.status.toString().toLowerCase() : null;
        const isRejected = userBookingStatus === 'rejected';

        if (isRejected) {
          status = 'rejected';
        } 
        else if (originalStatus === 'completed') {
          status = 'completed';
        } 
        else if (originalStatus === 'ongoing') {
          status = 'ongoing';
        } 
        else if (originalStatus === 'placed') {       
          status = userBookingStatus || 'placed';
        } 
        else {
          status = originalStatus || 'booked';
        }

        
        bookedRides.push({
          id: bookingId,
          pickupLocation: startAddress || (window.lang?.pickup_location || 'Pickup Location'),
          pickupAddress: startAddress || (lang?.address_not_specified || 'Adresse non specifiee'),
          pickupTime: pickupTime?.toISOString() || '',
          pickupCoordinates: bookedPickupCoords,
          dropLocation: endAddress || (window.lang?.drop_location || 'Drop Location'),
          dropAddress: endAddress || (lang?.address_not_specified || 'Adresse non specifiee'),
          dropTime: dropTime?.toISOString() || '',
          dropCoordinates: bookedDropCoords,
          status: status,
          price: parseFloat(userBooking?.subTotal || 0),
          distance: (userBooking?.stopOver?.distance?.value || data.distance || 0) / 1000,
          duration: parseInt(userBooking?.stopOver?.duration?.value || data.estimatedTime || 0),
          driver: {
            id: driverData.id,
            name: driverName,
            isVerify: !!driverData.isVerify,
            rating: reviewCount > 0 ? (reviewSum / reviewCount).toFixed(1) : '0.0',
            avatar: driverData.profilePic || `https://i.pravatar.cc/150?img=${Math.floor(Math.random() * 70)}`
          },
          car: {
            model: vehicleData?.model || data.vehicleInformation?.vehicleModel?.name || (lang?.car_model || 'Modèle'),
            color: vehicleData?.color || data.vehicleInformation?.vehicleColor || (lang?.color_not_specified || 'Couleur non spécifiée'),
            plate: vehicleData?.plateNumber || data.vehicleInformation?.licensePlatNumber || (lang?.not_available || 'N/A'),
            image: vehicleData?.photoURL || 'https://images.pexels.com/photos/170811/pexels-photo-170811.jpeg?auto=compress&cs=tinysrgb&w=800'
          }
        });
      } 
      // Handle driver rides (published rides)
      else if (type === 'driver') {
        // Get passenger details from already fetched users
        const passengerDetails = (data.bookedUserId || []).map(pid => {
          const p = usersMap.get(pid) || {};
          return {
            id: pid,
            name: p.firstName && p.lastName ? `${p.firstName} ${p.lastName}` : (p.name || `${lang?.passenger || 'Passager'}`),
            rating: parseFloat(p.rating || '4.5').toFixed(1),
            avatar: p.profilePic || p.photoURL || `https://i.pravatar.cc/150?img=${Math.floor(Math.random() * 70)}`
          };
        });
        
        const driverGlobal = usersMap.get(userId) || {};
        
        publishedRides.push({
          id: bookingId,
          pickupLocation: data.pickupLocation?.name || (lang?.pickup_location || 'Lieu de départ'),
          pickupAddress: data.pickUpAddress || (lang?.address_not_specified || 'Adresse non spécifiée'),
          pickupTime: pickupTime?.toISOString() || '',
          pickupCoordinates,
          dropLocation: data.dropLocation?.name || (lang?.drop_location || "Lieu d'arrivée"),
          dropAddress: data.dropAddress || (lang?.address_not_specified || 'Adresse non spécifiée'),
          dropTime: dropTime?.toISOString() || '',
          dropCoordinates,
          status: data.status?.toLowerCase() || 'unknown',
          publish: data.publish || "unknown",
          price: parseFloat(data.pricePerSeat || 0),
          seatsOffered: parseInt(data.totalSeat || 0),
          seatsBooked: parseInt(data.bookedSeat || 0),
          distance: parseFloat(data.distance || 0) / 1000,
          duration: parseInt(data.estimatedTime) || 0,
          passengers: passengerDetails,
          car: {
            model: vehicleData?.model || data.vehicleInformation?.vehicleModel?.name || (lang?.car_model || 'Modèle'),
            color: vehicleData?.color || data.vehicleInformation?.vehicleColor || (lang?.color_not_specified || 'Couleur non spécifiée'),
            plate: vehicleData?.plateNumber || data.vehicleInformation?.licensePlatNumber || (lang?.not_available || 'N/A'),
            image: vehicleData?.photoURL || 'https://images.pexels.com/photos/170811/pexels-photo-170811.jpeg?auto=compress&cs=tinysrgb&w=800'
          },
          driver: {
            id: driverGlobal.id,
            name: (driverGlobal.firstName && driverGlobal.lastName) ? (driverGlobal.firstName + ' ' + driverGlobal.lastName) : (driverGlobal.name || (lang?.driver || 'Conducteur')),
            isVerify: !!driverGlobal.isVerify
          }
        });
      }
    }
    

    
    return { bookedRides, publishedRides };
    
  } catch (e) {
    console.error('Error fetching rides:', e);
    return { bookedRides: [], publishedRides: [] };
  }
}

function renderRideList(type){
  const $container = $(`#${type}RidesList`);
  
  // Simple filtering - cancelled rides are already excluded from bookedRides array
  let filtered = state.ridesData[`${type}Rides`];
  
  // if (state[`${type}StatusFilter`] !== 'all') {
  //   // For booked tab, filter by status (placed, ongoing, completed, etc.)
  //   filtered = filtered.filter(r => r.status === state[`${type}StatusFilter`]);
  // }
  if (state[`${type}StatusFilter`] !== 'all') {
    // For booked tab, filter by status (placed, ongoing, completed, rejected, etc.)
    filtered = filtered.filter(r => r.status === state[`${type}StatusFilter`]);
  }

  // For booked tab, ensure rejected rides ALWAYS show even if main ride status is placed/ongoing/completed
  if (type === 'booked' && state[`${type}StatusFilter`] === 'all') {
    // Rejected rides are already included because they have status 'rejected'
    // No additional filtering needed
  }

  const html = filtered.length ? filtered.map(ride=>{
  
    // Badge vérification (uniquement si driver présent)
    let driverLine = '';
    if(type==='booked' && ride.driver){
    const badge = ride.driver.isVerify
        ? `<span class="ride-verify-badge verified">${(typeof lang!=='undefined' && lang.verified)?lang.verified:'Verified'}</span>`
        : `<span class="ride-verify-badge unverified">${(typeof lang!=='undefined' && lang.unverified)?lang.unverified:'Unverified'}</span>`;

      driverLine = `
        <div class="ride-driver-line">
          <span class="ride-driver-name">${ride.driver.name}</span>
          ${badge}
        </div>
      `;
    }
    let deleteButton = '';
    if (type === 'published' && ride.status === 'placed') {
      deleteButton = `
        <button class="delete-ride-btn" 
                data-ride-id="${ride.id}"
                title="${(typeof lang !== 'undefined' && lang.delete_this_ride) ? lang.delete_this_ride : 'Delete this ride'}"
                aria-label="Delete ride" style="border:none;background:none;cursor:pointer;">
          <i class="fa fa-trash" style="color: #ef4444; font-size: 18px;"></i>
        </button>
      `;
    }   
    return `
      <div class="ride-card ride-redirection" data-ride-id="${ride.id}" data-ride-type="${type}" data-ride-status="${ride.status}">
      <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px;">
        ${
        type === 'published' && ride.publish != null
          ? ride.publish === true
            ? `<div class="ride-status booked">Published</div>`
            : `<div class="ride-status cancelled">Unpublished</div>`
          : ''
      }
      <div class="ride-status ${ride.status}">${utils.translateStatus(ride.status)}</div>
   </div>
        <div class="ride-header">
          <div class="ride-date">
            ${formatDate(ride.pickupTime,{weekday:'short',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit'},ride.pickupCoordinates)}
          </div>
          ${deleteButton}
        </div>
        <div class="ride-route">
          <div class="ride-locations">
            <div class="ride-location">
              <div class="location-time">${(typeof lang!=='undefined' && lang.departure)?lang.departure:'Pickup'}</div>
              <div class="location-subtext">${ride.pickupAddress}</div>
            </div>
            <div class="ride-location">
              <div class="location-time">${(typeof lang!=='undefined' && lang.arrival)?lang.arrival:'Destination :'}</div>
              <div class="location-subtext">${ride.dropAddress}</div>
            </div>
          </div>
        </div>
        ${driverLine}
        <div class="ride-details">
          <div class="ride-info">
            <div class="ride-info-item">
              ${
                type==='booked'
                  ? (ride.driver ? `${ride.driver.rating || ''}★` : '')
                  : `${ride.seatsBooked}/${ride.seatsOffered} ${(typeof lang!=='undefined' && lang.seats)?lang.seats:'places'}`
              }
            </div>
            <div class="ride-info-item">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                   stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="1" y="3" width="15" height="13"></rect>
                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                <circle cx="5.5" cy="18.5" r="2.5"></circle>
                <circle cx="18.5" cy="18.5" r="2.5"></circle>
              </svg>
              ${ride.car.model}
            </div>
            <div class="ride-info-item">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                   stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"/>
              </svg>
              ${formatDistanceByAdminASettings(ride.distance || 0)} 
            </div>
          </div>
          <div class="ride-price">${formatCurrency(ride.price)}</div>
        </div>
      </div>
      <hr>
    `;
  }).join('') : `
    <div class="empty-state">
      <div class="empty-state-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <line x1="8" y1="12" x2="16" y2="12"></line>
        </svg>
      </div>
      <h3 class="empty-state-title">${
        type==='booked'
          ? (typeof lang!=='undefined' && lang.no_booked_rides?lang.no_booked_rides:'Aucun trajet réservé')
          : (typeof lang!=='undefined' && lang.no_published_rides?lang.no_published_rides:'Aucun trajet publié')
      }</h3>
      <p class="empty-state-description">${
        type==='booked'
          ? (typeof lang!=='undefined' && lang.no_booked_rides_message?lang.no_booked_rides_message:"Vous n'avez réservé aucun trajet")
          : (typeof lang!=='undefined' && lang.no_published_rides_message?lang.no_published_rides_message:"Vous n'avez publié aucun trajet")
      }</p>
    </div>
    <hr>
  `;
  $container.html(html);
  setTimeout(()=>initializeGoogleMaps(),200);
}
function renderRides(){
  mapInstances.forEach(map=>{
    if(map && typeof google!=='undefined') google.maps.event.clearInstanceListeners(map);
  });
  mapInstances.clear();
  renderRideList('booked');
  renderRideList('published');
}

async function initMyRidesPage() {
  try {
    await fetchDistanceSettings();
    // First, determine which tab should be active BEFORE loading any data
    const activeTabFromStorage = localStorage.getItem('activeRideTab');
    if (activeTabFromStorage === 'published') {
      state.activeTab = 'published';
      localStorage.removeItem('activeRideTab');
    } else {
      state.activeTab = 'booked';
    }
    
    // Show loading state ONLY for the active tab initially
    $(`#${state.activeTab}RidesList`).html(`
      <div class="loading-state">
        <div class="loading-spinner"></div>
        <p>${(typeof lang !== 'undefined' && lang.loading_your_rides) ? lang.loading_your_rides : 'Loading your rides...'}</p>
      </div>
    `);
    
    // Show a minimal loading indicator for the inactive tab (optional)
    const inactiveTab = state.activeTab === 'booked' ? 'published' : 'booked';
    $(`#${inactiveTab}RidesList`).html(`
      <div class="loading-state loading-mini">
        <div class="loading-spinner" style="width: 30px; height: 30px;"></div>
        <p style="font-size: 14px;">Loading...</p>
      </div>
    `);
    
    // Set up the UI to show the correct tab immediately
    $('.ride-tab').removeClass('active');
    $(`.ride-tab[data-tab="${state.activeTab}"]`).addClass('active');
    $('#bookedRides,#publishedRides').addClass('hidden');
    $(`#${state.activeTab}Rides`).removeClass('hidden');
    
    // Load all rides data
    state.ridesData = await fetchUserRides();
    
    // Set up event handlers
    $(document)
      .on('click', '.ride-tab', function() {
        const newTab = $(this).data('tab');
        if (state.activeTab === newTab) return; // Don't switch if already active
        
        state.activeTab = newTab;
        $('.ride-tab').removeClass('active');
        $(this).addClass('active');
        $('#bookedRides,#publishedRides').addClass('hidden');
        $(`#${state.activeTab}Rides`).removeClass('hidden');
        
        // Render the tab content (now instant since data is already loaded)
        renderRideList(state.activeTab);
      })
      .on('click', '.status-btn', function() {
        const tabType = $(this).closest('.rides-content').is('#bookedRides') ? 'booked' : 'published';
        state[`${tabType}StatusFilter`] = $(this).data('status');
        $(this).addClass('active').siblings().removeClass('active');
        renderRideList(tabType);
      });
    
    // Set up ride redirection handler (only once)
    if (!window.rideRedirectionHandlerSet) {
      $(document).on('click', '.ride-card.ride-redirection', function(e) {
        const id = $(this).data('ride-id');
        const rideType = $(this).data('ride-type');
        
        if (!$(e.target).closest('.ride-map-container').length && !$(e.target).closest('.delete-ride-btn').length) {
          window.location.href = `/ride-details/${rideType}/${id}`;
        }
      });
      window.rideRedirectionHandlerSet = true;
    }
    
    // Reset filters
    state.bookedStatusFilter = 'all';
    state.publishedStatusFilter = 'all';
    
    // Set active filter buttons
    $('#bookedRides .status-btn[data-status="all"]').addClass('active').siblings().removeClass('active');
    $('#publishedRides .status-btn[data-status="all"]').addClass('active').siblings().removeClass('active');
    
    // Render BOTH tabs so switching is instant
    // The active tab will be rendered first, then the inactive tab in background
    renderRideList(state.activeTab);
    
    // Small delay to ensure active tab renders first for better UX
    setTimeout(() => {
      renderRideList(inactiveTab);
    }, 100);
    
  } catch (e) {
    console.error('Error initializing rides page:', e);
    
    // Show error message for both tabs
    const errorHtml = `
      <div class="empty-state error">
        <div class="empty-state-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none"
               stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
          </svg>
        </div>
        <h3>${(typeof lang !== 'undefined' && lang.error_loading_rides) ? lang.error_loading_rides : 'Error loading rides'}</h3>
        <p>${(typeof lang !== 'undefined' && lang.please_try_again_later) ? lang.please_try_again_later : 'Please try again later'}</p>
        <button class="btn btn-primary" id="retryButton">${(typeof lang !== 'undefined' && lang.retry) ? lang.retry : 'Retry'}</button>
      </div>
    `;
    
    $('#bookedRidesList, #publishedRidesList').html(errorHtml);
    $('#retryButton').on('click', function() {
      // Clean up before retrying
      state.ridesData = { bookedRides: [], publishedRides: [] };
      initMyRidesPage();
    });
  }
}

function showToast(message,type='success'){
  const t=document.createElement('div');
  t.className=`toast ${type}`;
  t.textContent=message;
  t.style.cssText=`position:fixed;top:20px;right:20px;background:${type==='success'?'#10B981':type==='error'?'#EF4444':'#F59E0B'};color:#fff;padding:12px 20px;border-radius:8px;font-weight:500;box-shadow:0 4px 12px rgba(0,0,0,.15);z-index:10000;transform:translateX(100%);transition:transform .3s ease;`;
  document.body.appendChild(t);
  setTimeout(()=>{t.style.transform='translateX(0)';setTimeout(()=>{t.style.transform='translateX(100%)';setTimeout(()=>{t.remove();},300);},3000);},100);
}

window.addEventListener('beforeunload',()=>{
  mapInstances.forEach(map=>{
    if(map && typeof google!=='undefined') google.maps.event.clearInstanceListeners(map);
  });
  mapInstances.clear();
});

$(document).ready(()=>{  
  if(typeof google==='undefined'){
    console.warn('Google Maps API not loaded yet. Maps will be loaded when API is ready.');
  }
  initMyRidesPage();
});

(function injectBadgeStyles(){
  if(document.getElementById('ride-badge-style')) return;
  const style = document.createElement('style');
  style.id='ride-badge-style';
  style.textContent = `
    .ride-driver-line{display:flex;align-items:center;gap:8px;padding:6px 14px 0 14px;font-size:14px;font-weight:500;color:#374151}
    .ride-driver-name{color:#111827}
    .ride-verify-badge{display:inline-flex;align-items:center;padding:2px 8px;border-radius:12px;font-size:11px;font-weight:600;line-height:1;background:#6b7280;color:#fff;white-space:nowrap}
    .ride-verify-badge.verified{background:#059669}
    .ride-verify-badge.unverified{background:#6b7280}
    
    /* Status badge styles - more specific */
    .rides-list .ride-status, 
    .ride-status {
      display: inline-block !important;
      padding: 4px 12px !important;
      border-radius: 20px !important;
      font-size: 12px !important;
      font-weight: 600 !important;
      text-transform: capitalize !important;
      line-height: 1.2 !important;
      min-width: 80px !important;
      text-align: center !important;
    }
    
    .rides-list .ride-status.placed, 
    .ride-status.placed { 
      background-color: #f59e0b !important; 
      color: #fff !important; 
    }
    
    .rides-list .ride-status.accepted, 
    .ride-status.accepted { 
      background-color: #3b82f6 !important; 
      color: #fff !important; 
    }
    
    .rides-list .ride-status.rejected, 
    .ride-status.rejected { 
      background-color: #ef4444 !important; 
      color: #fff !important; 
    }
    
    .rides-list .ride-status.booked, 
    .ride-status.booked { 
      background-color: #8b5cf6 !important; 
      color: #fff !important; 
    }
    
    .rides-list .ride-status.ongoing, 
    .ride-status.ongoing { 
      background-color: #f59e0b !important; 
      color: #fff !important; 
    }
    
    .rides-list .ride-status.completed, 
    .ride-status.completed { 
      background-color: #10b981 !important; 
      color: #fff !important; 
    }
    
    .rides-list .ride-status.cancelled, 
    .ride-status.cancelled { 
      background-color: #6b7280 !important; 
      color: #fff !important; 
    }
    
    /* Style for the wrapper div */
    .w-25.flex {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 10px;
    }
  `;
  document.head.appendChild(style);
})();