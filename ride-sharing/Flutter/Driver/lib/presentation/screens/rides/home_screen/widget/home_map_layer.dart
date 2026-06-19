import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:ovoride_driver/data/controller/dashboard/dashboard_controller.dart';
import 'package:ovoride_driver/presentation/screens/rides/home_screen/widget/always_location_permission_checker.dart';
import 'package:ovoride_driver/presentation/screens/rides/home_screen/widget/online_status_widget.dart';
import '../../../dashboard/widgets/driver_kyc_warning_section.dart';
import '../../../dashboard/widgets/vahicle_kyc_warning_section.dart';

class HomeMapLayer extends StatelessWidget {
  final DashBoardController controller;
  final Map<String, Marker> markers;
  final Uint8List? currentLocationMarkerBytes;
  final ValueListenable<LatLng?> currentLocationLatLngListenable;
  final ValueListenable<double?> currentLocationHeadingListenable;
  final Function(GoogleMapController) onMapCreated;

  const HomeMapLayer({
    super.key,
    required this.controller,
    required this.markers,
    this.currentLocationMarkerBytes,
    required this.currentLocationLatLngListenable,
    required this.currentLocationHeadingListenable,
    required this.onMapCreated,
  });

  @override
  Widget build(BuildContext context) {
    return Stack(
      children: [
        // Layer 1: The Google Map
        Positioned.fill(
          child: AnimatedBuilder(
            animation: Listenable.merge([currentLocationLatLngListenable, currentLocationHeadingListenable]),
            builder: (context, _) {
              final currentLocationLatLng = currentLocationLatLngListenable.value;
              final currentLocationHeading = currentLocationHeadingListenable.value;

              return GoogleMap(
                zoomControlsEnabled: false,
                zoomGesturesEnabled: true,
                myLocationEnabled: true,
                myLocationButtonEnabled: false,
                minMaxZoomPreference: const MinMaxZoomPreference(0, 100),
                initialCameraPosition: CameraPosition(
                  target: LatLng(
                    controller.currentPosition?.latitude ?? 23.807526,
                    controller.currentPosition?.longitude ?? 90.400565,
                  ),
                  zoom: 14.4746,
                  tilt: 0,
                ),
                markers: {
                  ...markers.values,
                  // User's current location marker with custom icon
                  if (currentLocationLatLng != null)
                    Marker(
                      markerId: const MarkerId('current_location'),
                      position: currentLocationLatLng,
                      infoWindow: InfoWindow(
                        title: _currentLocationInfoTitle(controller.currentAddress),
                      ),
                      flat: true,
                      anchor: const Offset(0.5, 0.5),
                      rotation: (currentLocationHeading != null && currentLocationHeading.isFinite) ? currentLocationHeading : 0,
                      icon: currentLocationMarkerBytes == null
                          ? BitmapDescriptor.defaultMarker
                          : BitmapDescriptor.bytes(
                              currentLocationMarkerBytes!,
                              // Provide only one dimension to preserve the PNG aspect ratio (avoid stretching).
                              height: 45,
                              bitmapScaling: MapBitmapScaling.auto,
                            ),
                    ),
                },
                onMapCreated: onMapCreated,
              );
            },
          ),
        ),

        // Layer 2: Scrollable Header with Online Status and KYC Warnings
        Positioned(
          top: 45,
          left: 0,
          right: 0,
          child: RefreshIndicator(
            edgeOffset: 0,
            displacement: 18,
            onRefresh: () async {
              await controller.initialData(shouldLoad: true);
            },
            child: SingleChildScrollView(
              physics: const AlwaysScrollableScrollPhysics(),
              child: Column(
                children: [
                  const SizedBox(height: 28),
                  // Online/Offline status card
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 16),
                    child: OnlineStatusWidget(controller: controller),
                  ),
                  const SizedBox(height: 10),
                  // KYC status warnings (shown if verification is required)
                  const DriverKYCWarningSection(),
                  const SizedBox(height: 2),
                  const VehicleKYCWarningSection(),
                  const SizedBox(height: 2),
                  const AlwaysLocationPermissionChecker(),
                ],
              ),
            ),
          ),
        ),
      ],
    );
  }

  // Formats the address for the map marker info window
  String _currentLocationInfoTitle(String address) {
    final trimmed = address.trim();
    if (trimmed.isEmpty) return 'Current Location';

    final parts = trimmed.split(',').map((p) => p.trim()).where((p) => p.isNotEmpty).toList();
    final preferred = parts.isEmpty ? trimmed : parts.first;

    return _ellipsize(preferred, maxChars: 24);
  }

  // Shortens long address strings
  String _ellipsize(String text, {required int maxChars}) {
    final trimmed = text.trim();
    if (trimmed.length <= maxChars) return trimmed;
    if (maxChars <= 3) return '...';
    return '${trimmed.substring(0, maxChars - 3)}...';
  }
}
