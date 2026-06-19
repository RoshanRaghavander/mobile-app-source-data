import 'dart:async';
import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:geolocator/geolocator.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:http/http.dart' as http;
import 'package:poolmate/constant/constant.dart';
import 'package:poolmate/model/ev_station_model.dart';

class EVChargingTrackingController extends GetxController {
  Rx<EVStationModel> station = EVStationModel().obs;

  GoogleMapController? mapController;

  Rx<LatLng> userLocation = const LatLng(0, 0).obs;
  Rx<Position> postion = Position(
    latitude: 0,
    longitude: 0,
    timestamp: DateTime.now(),
    accuracy: 0,
    altitude: 0,
    heading: 0,
    speed: 0,
    speedAccuracy: 0,
    altitudeAccuracy: 0,
    headingAccuracy: 0,
  ).obs;
  RxSet<Marker> markers = <Marker>{}.obs;
  RxSet<Polyline> polylines = <Polyline>{}.obs;

  StreamSubscription<Position>? positionStream;

  RxBool isLoading = true.obs;

  @override
  void onInit() {
    getArguments();

    super.onInit();
  }

  BitmapDescriptor? evIcon;
  BitmapDescriptor? cureentIcon;

  Future<void> loadEvIcon() async {
    evIcon = await Constant.getResizedMarker('assets/icons/ev_pin_bolt.png', 100);
    cureentIcon = await Constant.getResizedMarker('assets/images/ic_taxi.png', 100);
  }

  @override
  void onClose() {
    positionStream?.cancel();
    super.onClose();
  }

  Future<void> getArguments() async {
    dynamic arg = Get.arguments;
    if (arg != null) {
      station.value = arg['station'];
    }
    await loadEvIcon();
    _startLiveLocation();
    isLoading.value = false;
  }

  /// Start listening to live location
  void _startLiveLocation() async {
    await Geolocator.requestPermission();

    positionStream = Geolocator.getPositionStream(
      locationSettings: const LocationSettings(
        accuracy: LocationAccuracy.high,
        distanceFilter: 10,
      ),
    ).listen((Position pos) {
      postion.value = pos;
      userLocation.value = LatLng(pos.latitude, pos.longitude);

      _updateMarkers();
      _moveCamera();
      fetchRoute();
    });
  }

  void _updateMarkers() {
    // ignore: invalid_use_of_protected_member
    markers.value = {
      Marker(
        markerId: const MarkerId("me"),
        position: userLocation.value,
        rotation: postion.value.heading,
        icon: cureentIcon ?? BitmapDescriptor.defaultMarker,
        infoWindow: const InfoWindow(title: "You"),
      ),
      Marker(
        markerId: MarkerId(station.value.placeId.toString()),
        icon: evIcon ?? BitmapDescriptor.defaultMarker,
        position: LatLng(station.value.lat!, station.value.lng!),
        infoWindow: InfoWindow(
          title: station.value.name,
        ),
      )
    };
  }

  void _moveCamera() {
    if (mapController != null) {
      mapController!.animateCamera(
        CameraUpdate.newLatLng(userLocation.value),
      );
    }
  }

  /// Fetch route polyline from Google Directions API
  Future<void> fetchRoute() async {
    final origin = "${userLocation.value.latitude},${userLocation.value.longitude}";
    final dest = "${station.value.lat},${station.value.lng}";

    final url = "https://maps.googleapis.com/maps/api/directions/json?origin=$origin&destination=$dest&key=${Constant.mapAPIKey}";

    final response = await http.get(Uri.parse(url));
    final json = jsonDecode(response.body);

    if (json["routes"].isEmpty) return;

    final points = _decodePolyline(json["routes"][0]["overview_polyline"]["points"]);

    // ignore: invalid_use_of_protected_member
    polylines.value = {
      Polyline(
        polylineId: const PolylineId("route"),
        points: points,
        width: 6,
        color: Colors.blue,
      )
    };
  }

  /// Polyline decode helper
  List<LatLng> _decodePolyline(String encoded) {
    List<LatLng> poly = [];
    int index = 0, len = encoded.length;
    int lat = 0, lng = 0;

    while (index < len) {
      int b, shift = 0, result = 0;
      do {
        b = encoded.codeUnitAt(index++) - 63;
        result |= (b & 0x1f) << shift;
        shift += 5;
      } while (b >= 0x20);
      int dlat = ((result & 1) != 0 ? ~(result >> 1) : (result >> 1));
      lat += dlat;

      shift = 0;
      result = 0;
      do {
        b = encoded.codeUnitAt(index++) - 63;
        result |= (b & 0x1f) << shift;
        shift += 5;
      } while (b >= 0x20);
      int dlng = ((result & 1) != 0 ? ~(result >> 1) : (result >> 1));
      lng += dlng;

      poly.add(LatLng(lat / 1E5, lng / 1E5));
    }
    return poly;
  }
}
