import 'dart:async';
import 'dart:convert';
import 'dart:developer' as dev;
import 'dart:math';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:http/http.dart' as http;
import 'package:geolocator/geolocator.dart';
import 'package:poolmate/app/home_screen/ev_charging_screen.dart';
import 'package:poolmate/constant/constant.dart';
import 'package:poolmate/widgets/map_launcher_service.dart';
import '../model/ev_station_model.dart';

class EVChargingController extends GetxController {
  RxBool isLoading = true.obs;
  Timer? _debounce;

  GoogleMapController? googleMapCtrl;
  BitmapDescriptor? evIcon;

  Rx<LatLng> googleCurrentLocation = const LatLng(21.1702, 72.8311).obs;

  RxList<EVStationModel> googleStations = <EVStationModel>[].obs;

  RxSet<Marker> googleMarkers = <Marker>{}.obs;

  CameraPosition get googleInitialPos => CameraPosition(target: googleCurrentLocation.value, zoom: 14);

  Rx<TextEditingController> searchController = TextEditingController().obs;

  RxBool showSearchList = false.obs;

  RxList<dynamic> searchResults = <dynamic>[].obs;

  Rx<DraggableScrollableController> draggableController = DraggableScrollableController().obs;

  @override
  void onInit() {
    super.onInit();
    getData();
  }

  Future<void> getData() async {
    await loadEvIcon();
    await getGoogleCurrentLocation();
    isLoading.value = false;
  }

  void onGoogleMapCreated(GoogleMapController controller) {
    googleMapCtrl = controller;
  }

  Future<void> loadEvIcon() async {
    evIcon = await Constant.getResizedMarker('assets/icons/ev_pin_bolt.png', 100);
  }

  Future<void> getGoogleCurrentLocation() async {
    final pos = await _getPosition();
    if (pos == null) return;

    googleCurrentLocation.value = LatLng(pos.latitude, pos.longitude);

    animateGoogleTo(googleCurrentLocation.value);
    loadGoogleNearbyStations(pos.latitude, pos.longitude);
  }

  void animateGoogleTo(LatLng pos) {
    googleMapCtrl?.animateCamera(
      CameraUpdate.newLatLngZoom(pos, 16),
    );
  }

  void hideSearch() {
    showSearchList.value = false;
  }

  Future<void> loadGoogleNearbyStations(double lat, double lng) async {
    dev.log("Constant.nearByEVChargingStation :: ${Constant.nearByEVChargingStation}");
    final url = Uri.parse(
      "https://places.googleapis.com/v1/places:searchNearby",
    );

    final body = {
      "includedTypes": ["electric_vehicle_charging_station"],
      "maxResultCount": 20,
      "locationRestriction": {
        "circle": {
          "center": {"latitude": lat, "longitude": lng},
          "radius": Constant.nearByEVChargingStation
        }
      }
    };

    final headers = {
      "Content-Type": "application/json",
      "X-Goog-Api-Key": Constant.mapAPIKey,
      "X-Goog-FieldMask": "places.id,places.displayName,places.formattedAddress,places.location,places.rating,places.userRatingCount,places.regularOpeningHours,places.evChargeOptions"
    };

    final res = await http.post(
      url,
      headers: headers,
      body: jsonEncode(body),
    );

    if (res.statusCode != 200) return;

    final data = jsonDecode(res.body);
    final items = data["places"] ?? [];

    googleStations.clear();

    for (var item in items) {
      final station = EVStationModel.fromNearbyJson(item);
      station.distanceKm = _distance(
        googleCurrentLocation.value.latitude,
        googleCurrentLocation.value.longitude,
        station.lat ?? 0,
        station.lng ?? 0,
      );
      googleStations.add(station);
    }

    googleStations.sort((a, b) => a.distanceKm.compareTo(b.distanceKm));
  }

  Set<Marker> buildMarkersGoogle() {
    return googleStations
        .map<Marker>((s) => Marker(
              markerId: MarkerId(s.placeId!),
              icon: evIcon ?? BitmapDescriptor.defaultMarker,
              position: LatLng(s.lat!, s.lng!),
              onTap: () => animateGoogleTo(LatLng(s.lat!, s.lng!)),
              infoWindow: InfoWindow(
                title: s.name,
                snippet: Constant.kmMilesEveCharging(distance: s.distanceKm.toString(), type: 'Km'),
                onTap: () {
                  MapLauncherService.openMap(
                    lat: s.lat!,
                    lng: s.lng!,
                    title: s.name!,
                  );
                },
              ),
            ))
        .toSet();
  }

  void onPlaceSelectedGoogle(EVPlace place) {
    showSearchList.value = false;
    searchController.value.clear();
    googleCurrentLocation.value = LatLng(place.lat, place.lng);
    animateGoogleTo(googleCurrentLocation.value);
    loadGoogleNearbyStations(place.lat, place.lng);
  }

  void onSearchChanged(String value) {
    if (value.isEmpty) {
      showSearchList.value = false;
      searchResults.clear();
      return;
    }

    _debounce?.cancel();

    _debounce = Timer(const Duration(milliseconds: 600), () {
      fetchGoogleSearch(value);
    });
  }

  Future<void> fetchGoogleSearch(String query) async {
    final url = Uri.parse("https://places.googleapis.com/v1/places:searchText");

    final res = await http.post(
      url,
      headers: {"Content-Type": "application/json", "X-Goog-Api-Key": Constant.mapAPIKey, "X-Goog-FieldMask": "places.id,places.displayName,places.formattedAddress,places.location"},
      body: jsonEncode({"textQuery": query}),
    );

    final data = jsonDecode(res.body);
    searchResults.value = data['places'] ?? [];
    showSearchList.value = true;
  }

  Future<Position?> _getPosition() async {
    if (!await Geolocator.isLocationServiceEnabled()) {
      Get.snackbar("Location".tr, "Enable location services".tr);
      return null;
    }

    LocationPermission permission = await Geolocator.checkPermission();

    if (permission == LocationPermission.denied) {
      permission = await Geolocator.requestPermission();
    }

    if (permission == LocationPermission.denied || permission == LocationPermission.deniedForever) {
      return null;
    }

    return Geolocator.getCurrentPosition(desiredAccuracy: LocationAccuracy.high);
  }

  double _distance(double lat1, double lon1, double lat2, double lon2) {
    const p = 0.017453292519943295;
    final a = 0.5 - cos((lat2 - lat1) * p) / 2 + cos(lat1 * p) * cos(lat2 * p) * (1 - cos((lon2 - lon1) * p)) / 2;
    return 12742 * asin(sqrt(a));
  }
}
