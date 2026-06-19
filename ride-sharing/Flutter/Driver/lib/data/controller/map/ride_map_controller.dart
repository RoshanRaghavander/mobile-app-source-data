import 'dart:typed_data';

import 'package:ovoride_driver/presentation/packages/flutter_polyline_points/flutter_polyline_points.dart';

import 'package:get/get.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:ovoride_driver/core/utils/app_status.dart';
import 'package:ovoride_driver/core/utils/helper.dart';
import 'package:ovoride_driver/core/utils/my_color.dart';
import 'package:ovoride_driver/core/utils/my_icons.dart';
import 'package:ovoride_driver/data/controller/ride/ride_details/ride_details_controller.dart';
import 'package:ovoride_driver/environment.dart';
import 'package:ovoride_driver/presentation/packages/polyline_animation/polyline_animation_v1.dart';
import 'package:ovoride_driver/data/repo/polyline/polyline_repo.dart';

class RideMapController extends GetxController {
  final PolylineRepo polylineRepo;
  RideMapController({required this.polylineRepo});
  bool isLoading = false;
  LatLng pickupLatLng = const LatLng(0, 0);
  LatLng destinationLatLng = const LatLng(0, 0);
  Map<PolylineId, Polyline> polylines = {};
  final PolylineAnimator animator = PolylineAnimator();
  static const String _animatedPolylineId = 'polyline_id';
  bool _isPolylineAnimationActive = false;

  void loadMap({required LatLng pickup, required LatLng destination}) async {
    pickupLatLng = pickup;
    destinationLatLng = destination;
    update();

    getPolyLinePoints().then((data) {
      polylineCoordinates = data;
      generatePolyLineFromPoints(data);
      fitPolylineBounds(data);
      if (Get.isRegistered<RideDetailsController>()) {
        if (![
          AppStatus.RIDE_RUNNING,
          AppStatus.RIDE_ACTIVE,
          AppStatus.RIDE_COMPLETED,
        ].contains(Get.find<RideDetailsController>().ride.status)) {
          startPolylineAnimationIfNeeded(data);
        }
      }
    });
    await setCustomMarkerIcon();
  }

  void startPolylineAnimationIfNeeded([List<LatLng>? points]) {
    if (_isPolylineAnimationActive) return;
    if (!Get.isRegistered<RideDetailsController>()) return;

    final rideStatus = Get.find<RideDetailsController>().ride.status;
    if ([AppStatus.RIDE_RUNNING, AppStatus.RIDE_ACTIVE, AppStatus.RIDE_COMPLETED].contains(rideStatus)) {
      return;
    }

    final data = points ?? polylineCoordinates;
    if (data.isEmpty) return;

    _isPolylineAnimationActive = true;
    animator.animatePolyline(
      data,
      _animatedPolylineId,
      MyColor.colorOrange,
      MyColor.primaryColor,
      polylines,
      () {
        // Only repaint while visible/active; controller update is guarded by caller.
        if (_isPolylineAnimationActive) {
          update();
        }
      },
    );
  }

  void stopPolylineAnimation() {
    _isPolylineAnimationActive = false;
    animator.stop(_animatedPolylineId);
  }

  @override
  void onClose() {
    stopPolylineAnimation();
    animator.dispose();
    super.onClose();
  }

  GoogleMapController? mapController;
  void animateMapCameraPosition() {
    mapController?.animateCamera(
      CameraUpdate.newCameraPosition(
        CameraPosition(
          target: LatLng(pickupLatLng.latitude, pickupLatLng.longitude),
          zoom: Environment.mapDefaultZoom,
        ),
      ),
    );
  }

  void generatePolyLineFromPoints(List<LatLng> polylineCoordinates) async {
    isLoading = true;
    update();
    PolylineId id = const PolylineId("poly");
    Polyline polyline = Polyline(
      polylineId: id,
      color: MyColor.primaryColor,
      points: polylineCoordinates,
      width: 5,
    );
    polylines[id] = polyline;
    isLoading = false;
    update();
  }

  List<LatLng> polylineCoordinates = [];
  Future<List<LatLng>> getPolyLinePoints() async {
    List<LatLng> polyLinePoints = [];

    PolylinePoints polylinePoints = PolylinePoints(
      networkClient: polylineRepo,
    );

    // Create Routes API request
    RoutesApiRequest request = RoutesApiRequest(
      origin: PointLatLng(pickupLatLng.latitude, pickupLatLng.longitude),
      destination: PointLatLng(
        destinationLatLng.latitude,
        destinationLatLng.longitude,
      ),
      travelMode: TravelMode.driving,
      routingPreference: RoutingPreference.trafficAware,
    );

    // Get route using Routes API (via our PolylineRepo proxy)
    RoutesApiResponse response = await polylinePoints.getRouteBetweenCoordinatesV2(request: request);

    if (response.primaryRoute?.polylinePoints case List<PointLatLng> points) {
      for (var point in points) {
        polyLinePoints.add(LatLng(point.latitude, point.longitude));
      }
    }

    return polyLinePoints;
  }

  Uint8List? pickupIcon;
  Uint8List? destinationIcon;

  Set<Marker> getMarkers({
    required LatLng pickup,
    required LatLng destination,
  }) {
    return {
      Marker(
        markerId: MarkerId('markerId${pickup.latitude}'),
        position: LatLng(pickup.latitude, pickup.longitude),
        icon: pickupIcon == null
            ? BitmapDescriptor.defaultMarker
            : BitmapDescriptor.bytes(
                pickupIcon!,
                height: 40,
                width: 40,
                bitmapScaling: MapBitmapScaling.auto,
              ),
        onTap: () {
          mapController?.animateCamera(
            CameraUpdate.newCameraPosition(
              CameraPosition(
                target: LatLng(pickup.latitude, pickup.longitude),
                zoom: 20,
              ),
            ),
          );
        },
      ),
      Marker(
        markerId: MarkerId('markerId${destination.latitude}'),
        position: LatLng(destination.latitude, destination.longitude),
        icon: destinationIcon == null
            ? BitmapDescriptor.defaultMarker
            : BitmapDescriptor.bytes(
                destinationIcon!,
                height: 45,
                width: 45,
                bitmapScaling: MapBitmapScaling.auto,
              ),
        onTap: () {
          mapController?.animateCamera(
            CameraUpdate.newCameraPosition(
              CameraPosition(
                target: LatLng(destination.latitude, destination.longitude),
                zoom: 20,
              ),
            ),
          );
        },
      ),
    };
  }

  Future<void> setCustomMarkerIcon({bool? isRunning}) async {
    pickupIcon = await Helper.getBytesFromAsset(
      MyIcons.mapMarkerPickUpIcon,
      150,
    );
    destinationIcon = await Helper.getBytesFromAsset(
      MyIcons.mapMarkerIcon,
      150,
    );
    update();
  }

  void fitPolylineBounds(List<LatLng> coords) {
    if (coords.isEmpty) return;

    setMapFitToTour(Set<Polyline>.of(polylines.values));
  }

  void setMapFitToTour(Set<Polyline> p) {
    double minLat = p.first.points.first.latitude;
    double minLong = p.first.points.first.longitude;
    double maxLat = p.first.points.first.latitude;
    double maxLong = p.first.points.first.longitude;
    for (var poly in p) {
      for (var point in poly.points) {
        if (point.latitude < minLat) minLat = point.latitude;
        if (point.latitude > maxLat) maxLat = point.latitude;
        if (point.longitude < minLong) minLong = point.longitude;
        if (point.longitude > maxLong) maxLong = point.longitude;
      }
    }
    mapController?.animateCamera(
      CameraUpdate.newLatLngBounds(
        LatLngBounds(
          southwest: LatLng(minLat, minLong),
          northeast: LatLng(maxLat, maxLong),
        ),
        30,
      ),
    );
    // mapController?.moveCamera(CameraUpdate.newLatLngBounds(LatLngBounds(southwest: LatLng(minLat, minLong), northeast: LatLng(maxLat, maxLong)), 30));
  }
}
