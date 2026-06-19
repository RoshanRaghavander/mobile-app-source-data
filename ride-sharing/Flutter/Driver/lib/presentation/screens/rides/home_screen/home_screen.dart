import 'dart:async';
import 'dart:typed_data';

import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:get/get.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:ovoride_driver/core/utils/helper.dart';
import 'package:ovoride_driver/core/utils/app_route_observer.dart';
import 'package:ovoride_driver/core/utils/my_color.dart';
import 'package:ovoride_driver/core/utils/my_icons.dart';
import 'package:ovoride_driver/presentation/screens/rides/home_screen/widget/home_map_layer.dart';
import 'package:ovoride_driver/presentation/screens/rides/home_screen/widget/home_mode_toggle.dart';

import '../../../../data/controller/dashboard/dashboard_controller.dart';
import 'widget/home_ride_list_body.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> with WidgetsBindingObserver, RouteAware {
  // State variables for map and list view
  final Map<String, Marker> _markers = {};
  final ScrollController _scrollController = ScrollController();
  bool _didSetInitialCamera = false;
  bool showRideList = false;
  StreamSubscription<Position>? _positionStreamSubscription;
  Uint8List? _currentLocationMarkerBytes;
  Timer? _resumeDebounce;
  Timer? _markerAnimationTimer;
  Timer? _cameraFollowDebounce;
  final ValueNotifier<LatLng?> _animatedCurrentLatLng = ValueNotifier<LatLng?>(null);
  final ValueNotifier<double?> _animatedHeading = ValueNotifier<double?>(null);
  bool _followUserOnMap = true;
  bool _routeObserverSubscribed = false;
  bool _isVisibleRoute = true;

  // Listener for pagination in the ride list
  void _scrollListener() {
    if (_scrollController.position.pixels == _scrollController.position.maxScrollExtent) {
      if (Get.find<DashBoardController>().hasNext()) {
        Get.find<DashBoardController>().loadData();
      }
    }
  }

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    final route = ModalRoute.of(context);
    if (!_routeObserverSubscribed && route is PageRoute) {
      appRouteObserver.subscribe(this, route);
      _routeObserverSubscribed = true;
    }
  }

  @override
  void initState() {
    super.initState();
    _loadCurrentLocationMarker();
    WidgetsBinding.instance.addObserver(this);
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (mounted) {
        final controller = Get.find<DashBoardController>();
        // Initialize dashboard data and start location tracking
        controller.initialData(shouldLoad: true);
        _scrollController.addListener(_scrollListener);
        _startLiveLocationTracking(controller);
      }
    });
  }

  @override
  void dispose() {
    _positionStreamSubscription?.cancel();
    _resumeDebounce?.cancel();
    _markerAnimationTimer?.cancel();
    _cameraFollowDebounce?.cancel();
    _animatedCurrentLatLng.dispose();
    _animatedHeading.dispose();
    if (_routeObserverSubscribed) {
      appRouteObserver.unsubscribe(this);
    }
    WidgetsBinding.instance.removeObserver(this);
    _scrollController.removeListener(_scrollListener);
    _scrollController.dispose();
    super.dispose();
  }

  @override
  void didPushNext() {
    // Another route is covering HomeScreen; stop background work.
    _isVisibleRoute = false;
    _pauseLiveLocationTracking();
  }

  @override
  void didPopNext() {
    // Returned back to HomeScreen; resume tracking.
    _isVisibleRoute = true;
    _resumeLiveLocationTracking();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    if (state == AppLifecycleState.resumed) {
      _handleAppResumed();
    } else if (state == AppLifecycleState.paused || state == AppLifecycleState.inactive) {
      _pauseLiveLocationTracking();
    }
  }

  @override
  Widget build(BuildContext context) {
    return GetBuilder<DashBoardController>(
      builder: (controller) {
        _moveCameraToCurrentLocationOnFirstLoad(controller);
        return Scaffold(
          extendBody: true,
          extendBodyBehindAppBar: true,
          resizeToAvoidBottomInset: true,
          body: Stack(
            children: [
              // Main content area: Map or Ride List
              IndexedStack(
                index: showRideList ? 1 : 0,
                children: [
                  HomeMapLayer(
                    controller: controller,
                    markers: _markers,
                    currentLocationMarkerBytes: _currentLocationMarkerBytes,
                    currentLocationLatLngListenable: _animatedCurrentLatLng,
                    currentLocationHeadingListenable: _animatedHeading,
                    onMapCreated: (mapController) {
                      controller.mapController = mapController;
                      _moveCameraToCurrentLocationOnFirstLoad(controller);
                    },
                  ),
                  HomeRideListBody(
                    controller: controller,
                    scrollController: _scrollController,
                    refreshEdgeOffset: 0,
                  ),
                ],
              ),

              // Bottom floating toggle for Map/Rides mode
              Positioned(
                bottom: MediaQuery.of(context).padding.bottom + 20,
                left: 0,
                right: 0,
                child: Center(
                  child: HomeModeToggle(
                    showRideList: showRideList,
                    onToggle: (val) => setState(() => showRideList = val),
                  ),
                ),
              ),

              // Floating Action Button to center map on current location
              if (!showRideList)
                Positioned(
                  right: 16,
                  bottom: 24,
                  child: SafeArea(
                    child: FloatingActionButton(
                      heroTag: 'current_location_btn',
                      backgroundColor: MyColor.colorWhite,
                      onPressed: () => _goToCurrentLocation(controller),
                      child: Icon(Icons.my_location, color: MyColor.primaryColor),
                    ),
                  ),
                ),
            ],
          ),
        );
      },
    );
  }

  // Helper to load custom map marker asset
  Future<void> _loadCurrentLocationMarker() async {
    try {
      final bytes = await Helper.getBytesFromAsset(MyIcons.markerCar, 110);
      if (!mounted) return;
      setState(() {
        _currentLocationMarkerBytes = bytes is Uint8List ? bytes : null;
      });
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _currentLocationMarkerBytes = null;
      });
    }
  }

  // Handles initial camera animation to driver's location
  void _moveCameraToCurrentLocationOnFirstLoad(DashBoardController controller) {
    if (_didSetInitialCamera || controller.mapController == null || controller.currentPosition == null) return;
    _didSetInitialCamera = true;
    controller.mapController!.animateCamera(
      CameraUpdate.newCameraPosition(
        CameraPosition(
          target: LatLng(
            controller.currentPosition!.latitude,
            controller.currentPosition!.longitude,
          ),
          zoom: 16,
        ),
      ),
    );
  }

  // Manually centers map on current location
  Future<void> _goToCurrentLocation(DashBoardController controller) async {
    _followUserOnMap = true;
    final canUseLocation = await _ensureLocationPermission();
    if (!canUseLocation) return;

    final position = await Geolocator.getCurrentPosition(
      locationSettings: const LocationSettings(accuracy: LocationAccuracy.best),
    );

    controller.currentPosition = position;
    controller.update();

    await controller.mapController?.animateCamera(
      CameraUpdate.newCameraPosition(
        CameraPosition(
          target: LatLng(position.latitude, position.longitude),
          zoom: 16,
        ),
      ),
    );
  }

  // Location permission handler
  Future<bool> _ensureLocationPermission() async {
    final serviceEnabled = await Geolocator.isLocationServiceEnabled();
    if (!serviceEnabled) return false;

    LocationPermission permission = await Geolocator.checkPermission();
    if (permission == LocationPermission.denied) {
      permission = await Geolocator.requestPermission();
    }

    if (permission == LocationPermission.denied || permission == LocationPermission.deniedForever) {
      return false;
    }
    return true;
  }

  void _handleAppResumed() {
    // On iOS the user often grants "Always" permission via Settings, then
    // returns to the app. Restart tracking to pick up the new permission.
    if (!_isVisibleRoute) return;
    _resumeDebounce?.cancel();
    _resumeDebounce = Timer(const Duration(milliseconds: 350), () {
      if (!mounted) return;
      final controller = Get.find<DashBoardController>();
      _startLiveLocationTracking(controller);
    });
  }

  void _pauseLiveLocationTracking() {
    _resumeDebounce?.cancel();
    _markerAnimationTimer?.cancel();
    _cameraFollowDebounce?.cancel();
    _positionStreamSubscription?.cancel();
    _positionStreamSubscription = null;
  }

  void _resumeLiveLocationTracking() {
    if (!mounted) return;
    if (_positionStreamSubscription != null) return;
    final controller = Get.find<DashBoardController>();
    _startLiveLocationTracking(controller);
  }

  void _setAnimatedLocation(LatLng value, {double? heading}) {
    _markerAnimationTimer?.cancel();
    if (!mounted) return;
    _animatedCurrentLatLng.value = value;
    if (heading != null && heading.isFinite) {
      _animatedHeading.value = heading % 360;
    }
  }

  void _scheduleCameraFollow(LatLng target) {
    if (!_followUserOnMap || showRideList) return;
    final controller = Get.find<DashBoardController>();
    if (controller.mapController == null) return;

    _cameraFollowDebounce?.cancel();
    _cameraFollowDebounce = Timer(const Duration(milliseconds: 200), () async {
      if (!mounted) return;
      final mapController = controller.mapController;
      if (mapController == null) return;
      await mapController.moveCamera(CameraUpdate.newLatLng(target));
    });
  }

  void _animateMarkerTo(LatLng target, {double? heading, Duration duration = const Duration(milliseconds: 650)}) {
    final start = _animatedCurrentLatLng.value;
    if (start == null) {
      _setAnimatedLocation(target, heading: heading);
      _scheduleCameraFollow(target);
      return;
    }

    final startHeading = _animatedHeading.value;
    final endHeading = (heading != null && heading.isFinite) ? (heading % 360) : startHeading;

    _markerAnimationTimer?.cancel();
    final steps = (duration.inMilliseconds / 16).round().clamp(8, 60); // ~60fps
    var currentStep = 0;

    _markerAnimationTimer = Timer.periodic(Duration(milliseconds: (duration.inMilliseconds / steps).round()), (timer) {
      currentStep++;
      final t = (currentStep / steps).clamp(0.0, 1.0);
      final lat = start.latitude + (target.latitude - start.latitude) * t;
      final lng = start.longitude + (target.longitude - start.longitude) * t;
      final nextLatLng = LatLng(lat, lng);

      double? nextHeading;
      if (startHeading != null && endHeading != null) {
        // Shortest-path angle interpolation.
        final delta = ((endHeading - startHeading + 540) % 360) - 180;
        nextHeading = (startHeading + delta * t) % 360;
      } else {
        nextHeading = endHeading;
      }

      if (!mounted) {
        timer.cancel();
        return;
      }

      _animatedCurrentLatLng.value = nextLatLng;
      if (nextHeading != null && nextHeading.isFinite) {
        _animatedHeading.value = nextHeading;
      }
      _scheduleCameraFollow(nextLatLng);

      if (t >= 1.0) {
        timer.cancel();
      }
    });
  }

  // Continuous background location tracking
  Future<void> _startLiveLocationTracking(DashBoardController controller) async {
    final canUseLocation = await _ensureLocationPermission();
    if (!canUseLocation) return;

    _positionStreamSubscription?.cancel();

    // Seed with a current fix so UI updates immediately (iOS streams can take a
    // moment to emit after permissions are granted/resumed).
    try {
      final position = await Geolocator.getCurrentPosition(
        locationSettings: const LocationSettings(accuracy: LocationAccuracy.best),
      );
      controller.currentPosition = position;
      controller.update();
      _setAnimatedLocation(LatLng(position.latitude, position.longitude), heading: position.heading);
    } catch (_) {
      // Ignore and rely on the stream.
    }

    _positionStreamSubscription = Geolocator.getPositionStream(
      locationSettings: const LocationSettings(
        accuracy: LocationAccuracy.bestForNavigation,
        distanceFilter: 5,
      ),
    ).listen((position) async {
      if (!mounted) return;
      controller.currentPosition = position;
      _animateMarkerTo(LatLng(position.latitude, position.longitude), heading: position.heading);
      controller.refreshAddressIfNeeded(position: position);
    });
  }
}
