import 'dart:convert';
import 'package:cloud_firestore/cloud_firestore.dart' hide Constant;
import 'package:flutter/material.dart';
import 'package:geocoding/geocoding.dart' as geocoding;
import 'package:get/get.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:poolmate/app/home_screen/search_screen.dart';
import 'package:poolmate/constant/collection_name.dart';
import 'package:poolmate/constant/constant.dart';
import 'package:poolmate/constant/show_toast_dialog.dart';
import 'package:poolmate/model/booking_model.dart';
import 'package:poolmate/model/map/direction_api_model.dart';
import 'package:poolmate/model/map/geometry.dart';
import 'package:poolmate/model/recent_search_model.dart';
import 'package:poolmate/model/stop_over_model.dart';
import 'package:poolmate/model/user_model.dart';
import 'package:poolmate/utils/fire_store_utils.dart';
import 'package:http/http.dart' as http;

class HomeController extends GetxController {
  Rx<TextEditingController> pickUpLocationController = TextEditingController().obs;
  Rx<TextEditingController> dropLocationController = TextEditingController().obs;
  Rx<TextEditingController> personController = TextEditingController(text: "1").obs;
  Rx<TextEditingController> dateController = TextEditingController().obs;

  RxInt numberOfSheet = 1.obs;

  Rx<DateTime> selectedDate = DateTime.now().obs;

  Rx<Location> pickUpLocation = Location().obs;
  Rx<Location> dropLocation = Location().obs;

  RxList<RecentSearchModel> recentSearch = <RecentSearchModel>[].obs;

  RxBool isLoading = true.obs;
  Rx<UserModel> userModel = UserModel().obs;

  @override
  void onInit() {
    // TODO: implement onInit
    dateController.value.text = Constant.dateCustomizationShow(selectedDate.value).toString();
    getAdvertisement();
    getSearchHistory();
    addDepartureTime();
    super.onInit();
  }

  Future<void> getSearchHistory() async {
    await FireStoreUtils.getSearchHistory().then((value) {
      if (value != null) {
        recentSearch.value = value;
      }
    });
    isLoading.value = false;
  }

  RxList<BookingModel> searchedBookingList = <BookingModel>[].obs;

  Future<void> searchRide() async {
    ShowToastDialog.showLoader("Please wait");
    searchedBookingList.clear();

    if (pickUpLocation.value.lat != null) {
      List<geocoding.Placemark> placeMarks = await geocoding.placemarkFromCoordinates(pickUpLocation.value.lat!, pickUpLocation.value.lng!);
      Constant.country = placeMarks.first.country;
    }

    await FireStoreUtils.getTaxList().then((value) {
      if (value != null) {
        Constant.taxList = value;
      }
    });
    Timestamp startTime;
    if (Constant.dateCustomizationShow(selectedDate.value) == "Today") {
      startTime = Timestamp.fromDate(DateTime.now());
    } else {
      startTime = Timestamp.fromDate(DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 0, 0, 0));
    }
    Timestamp endTime = Timestamp.fromDate(DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 23, 59, 0));
    await FireStoreUtils.fireStore
        .collection(CollectionName.booking)
        .where('departureDateTime', isGreaterThanOrEqualTo: startTime)
        .where('departureDateTime', isLessThanOrEqualTo: endTime)
        .where('status', isEqualTo: Constant.placed)
        .where('publish', isEqualTo: true)
        .where('createdBy', isNotEqualTo: FireStoreUtils.getCurrentUid())
        .get()
        .then((value) {
      for (var element in value.docs) {
        BookingModel bookingModel = BookingModel.fromJson(element.data());
        if (bookingModel.bookedUserId?.contains(FireStoreUtils.getCurrentUid()) == false) {
          bool isPickupSame = pickupIsSame(bookingModel);

          if (isPickupSame) {
            int bookedSeat = (bookingModel.bookedSeat == '' || bookingModel.bookedSeat == null) ? 0 : int.parse(bookingModel.bookedSeat!);
            int totalSeat = (bookingModel.totalSeat == '' || bookingModel.totalSeat == null) ? 0 : int.parse(bookingModel.totalSeat!);
            if (bookedSeat < totalSeat) {
              searchedBookingList.add(bookingModel);
            }
          }
        }
      }
    });

    ShowToastDialog.closeLoader();
    Get.to(const SearchScreen())?.then((v) async {
      await getSearchHistory();
    });
  }

  bool pickupIsSame(BookingModel bookingModel) {
    bool isPickUp = false;
    bool isDropOff = false;

    for (var element in bookingModel.stopOverList!) {
      double distanceBothLocation = Constant.calculateDistance(pickUpLocation.value, dropLocation.value);
      double distancePickup = Constant.calculateDistance(Location(lat: element.startLocation!.lat, lng: element.startLocation!.lng), pickUpLocation.value);
      double distanceDrop = Constant.calculateDistance(Location(lat: element.endLocation!.lat, lng: element.endLocation!.lng), dropLocation.value);

      if (distanceBothLocation <= int.parse(Constant.radius)) {
        return false;
      }

      if (distancePickup <= int.parse(Constant.radius)) {
        isPickUp = true;
      }
      if (distanceDrop <= int.parse(Constant.radius)) {
        isDropOff = true;
      }

      if (isPickUp) {
        if (isDropOff) {
          return true;
        }
      }

      if (isDropOff) {
        if (!isPickUp) {
          return false;
        }
      }
    }

    return false;
  }

  Future<StopOverModel?> getPrice(BookingModel bookingModel) async {
    if (bookingModel.stopOverList == null || bookingModel.stopOverList!.isEmpty) {
      return null;
    }

    final legs = bookingModel.stopOverList!;
    final List<StopOverModel> allRoutes = [];

    /// 🔥 STEP 1: Generate all combinations with cumulative sum
    for (int i = 0; i < legs.length; i++) {
      double totalPrice = 0;
      double totalRecommendedPrice = 0;

      for (int j = i; j < legs.length; j++) {
        final leg = legs[j];

        totalPrice += double.tryParse(leg.price ?? '0') ?? 0;
        totalRecommendedPrice += double.tryParse(leg.recommendedPrice ?? '0') ?? 0;

        allRoutes.add(StopOverModel(
          startAddress: legs[i].startAddress,
          endAddress: leg.endAddress,
          startLocation: legs[i].startLocation,
          endLocation: leg.endLocation,
          price: totalPrice.toString(),
          recommendedPrice: totalRecommendedPrice.toString(),
          distance: leg.distance,
          duration: leg.duration,
        ));
      }
    }

    /// 🔥 STEP 2: Find best matching route
    StopOverModel? bestRoute;
    double bestScore = double.infinity;

    for (var route in allRoutes) {
      final startLoc = route.startLocation!;
      final endLoc = route.endLocation!;

      final pickupDistance = Constant.calculateDistance(
        Location(lat: startLoc.lat, lng: startLoc.lng),
        pickUpLocation.value,
      );

      final dropDistance = Constant.calculateDistance(
        Location(lat: endLoc.lat, lng: endLoc.lng),
        dropLocation.value,
      );

      /// Combine both distances (you can weight if needed)
      final score = pickupDistance + dropDistance;

      if (score < bestScore) {
        bestScore = score;
        bestRoute = route;
      }
    }

    if (bestRoute == null) return null;

    /// 🔥 STEP 3: Assign result
    StopOverModel stopOverModel = StopOverModel();

    stopOverModel.startLocation = Northeast(
      lat: bestRoute.startLocation!.lat,
      lng: bestRoute.startLocation!.lng,
    );

    stopOverModel.endLocation = Northeast(
      lat: bestRoute.endLocation!.lat,
      lng: bestRoute.endLocation!.lng,
    );

    stopOverModel.startAddress = bestRoute.startAddress;
    stopOverModel.endAddress = bestRoute.endAddress;

    /// 🔥 STEP 4: Pricing
    final isFullRoute = bestRoute.startAddress == legs.first.startAddress && bestRoute.endAddress == legs.last.endAddress;

    if (isFullRoute) {
      stopOverModel.price = bookingModel.pricePerSeat;
      stopOverModel.recommendedPrice = bookingModel.pricePerSeat;
    } else {
      stopOverModel.price = bestRoute.price;
      stopOverModel.recommendedPrice = bestRoute.recommendedPrice;
    }

    return await getStopOverData(
      bookingModel: bookingModel,
      stopOverModel: stopOverModel,
    );
  }

  Future<void> setSearchHistory({String? serachHistoryId}) async {
    RecentSearchModel recentSearchModel = RecentSearchModel();
    recentSearchModel.pickUpAddress = pickUpLocationController.value.text;
    recentSearchModel.dropAddress = dropLocationController.value.text;
    recentSearchModel.pickUpLocation = pickUpLocation.value;
    recentSearchModel.dropLocation = dropLocation.value;
    recentSearchModel.person = personController.value.text;
    recentSearchModel.bookedDate = Timestamp.fromDate(selectedDate.value);
    recentSearchModel.userId = FireStoreUtils.getCurrentUid();
    recentSearchModel.createdAt = Timestamp.now();
    if (serachHistoryId != null) {
      recentSearchModel.id = serachHistoryId;
    } else {
      recentSearchModel.id = Constant.getUuid();
    }
    await FireStoreUtils.setSearchHistory(recentSearchModel);
  }

  Future<void> setSearchDatatoFields({required RecentSearchModel recentSearchModel, required DateTime? date}) async {
    pickUpLocationController.value.text = recentSearchModel.pickUpAddress ?? '';
    dropLocationController.value.text = recentSearchModel.dropAddress ?? '';
    pickUpLocation.value = recentSearchModel.pickUpLocation ?? Location(lat: 0.0, lng: 0.0);
    dropLocation.value = recentSearchModel.dropLocation ?? Location(lat: 0.0, lng: 0.0);
    personController.value.text = recentSearchModel.person ?? '0';
    if (date != null) {
      selectedDate.value = date;
      dateController.value.text = Constant.dateCustomizationShow(date);
    } else {
      dateController.value.text = recentSearchModel.bookedDate != null ? Constant.dateCustomizationShow(recentSearchModel.bookedDate!.toDate()) : Constant.dateCustomizationShow(DateTime.now());
    }
    setSearchHistory(serachHistoryId: recentSearchModel.id);
    await searchRide();
  }

  RxList<TimeSlot> departureTime = <TimeSlot>[].obs;
  RxList<TimeSlot> selectedDepartureTime = <TimeSlot>[].obs;
  RxBool verifyDriver = false.obs;
  RxBool isWoman = false.obs;

  Rx<RangeValues> currentRangeValues = const RangeValues(1, 10000).obs;
  Rx<TextEditingController> minPriceController = TextEditingController(text: "1").obs;
  Rx<TextEditingController> maxPriceController = TextEditingController(text: "10000").obs;

  void addDepartureTime() {
    departureTime.add(TimeSlot(
        title: "Select All",
        start: DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 0, 0, 0),
        end: DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 23, 59, 0)));
    departureTime.add(TimeSlot(
        title: "${"Before"} 6:00 AM",
        start: DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 0, 0, 0),
        end: DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 06, 00, 0)));
    departureTime.add(TimeSlot(
        title: "06:00 AM - 12:00 ${"noon"}",
        start: DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 06, 00, 00),
        end: DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 11, 59, 00)));
    departureTime.add(TimeSlot(
        title: "12:00 ${"noon"} - 06:00 PM",
        start: DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 12, 01, 00),
        end: DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 18, 00, 00)));
    departureTime.add(TimeSlot(
        title: "${"after"} 06:00 PM",
        start: DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 18, 00, 00),
        end: DateTime(selectedDate.value.year, selectedDate.value.month, selectedDate.value.day, 23, 59, 00)));
  }

  Future<void> filterBookings({
    List<TimeSlot>? timeSlots,
    bool? verifyDrivers,
    bool? womenOnly,
    double? minPrice,
    double? maxPrice,
  }) async {
    print("===> ${searchedBookingList.length}");
    await searchRide();
    List<BookingModel> filterList = searchedBookingList.where((booking) {
      bool matches = true;

      // Filter by multiple time slots
      if (timeSlots != null && timeSlots.isNotEmpty) {
        bool withinTimeSlot = false;
        for (var slot in timeSlots) {
          if (booking.departureDateTime != null && booking.departureDateTime!.toDate().isAfter(slot.start) && booking.departureDateTime!.toDate().isBefore(slot.end)) {
            withinTimeSlot = true;
            break;
          }
        }
        if (!withinTimeSlot) {
          matches = false;
        }
      }

      // Verify drivers (assuming createdBy is not null or meets some criteria)
      if (verifyDrivers != null && verifyDrivers) {
        if (booking.driverVerify != true) {
          matches = false;
        }
      }

      // Filter by women only
      if (womenOnly != null && womenOnly) {
        if (booking.womenOnly != true) {
          matches = false;
        }
      }

      // Filter by price range
      if (minPrice != null || maxPrice != null) {
        double price = double.tryParse(booking.pricePerSeat ?? '0') ?? 0;
        if ((minPrice != null && price < minPrice) || (maxPrice != null && price > maxPrice)) {
          matches = false;
        }
      }
      return matches;
    }).toList();
    searchedBookingList.value = filterList;
    Get.back();
  }

  RxList<String> bannerList = <String>[].obs;

  Future<void> getAdvertisement() async {
    await FireStoreUtils.getUserProfile(FireStoreUtils.getCurrentUid()).then((value) {
      userModel.value = value!;
    });

    await FireStoreUtils.getAdvertiseBannersData().then((modelList) {
      bannerList.value = modelList;
    });
  }

  Future<StopOverModel?> getStopOverData({required BookingModel bookingModel, required StopOverModel stopOverModel}) async {
    final response = await http.get(Uri.parse(
        'https://maps.googleapis.com/maps/api/directions/json?origin=${stopOverModel.startLocation?.lat},${stopOverModel.startLocation?.lng}&destination=${stopOverModel.endLocation?.lat},${stopOverModel.endLocation?.lng}&alternatives=true&key=${Constant.mapAPIKey}'));
    if (response.statusCode == 200) {
      final data = json.decode(response.body);
      DirectionAPIModel directionAPIModel = DirectionAPIModel.fromJson(data);
      Routes route = directionAPIModel.routes!.first;
      stopOverModel.distance = route.legs!.first.distance;
      stopOverModel.duration = route.legs!.first.duration;
      return stopOverModel;
    } else {
      return null;
    }
  }
}

class TimeSlot {
  String title;
  DateTime start;
  DateTime end;

  TimeSlot({
    required this.title,
    required this.start,
    required this.end,
  });
}

class LocationDistance {
  double radius;
  LatLng location;
  String address;
  String price;
  String recommendedPrice;

  LocationDistance({required this.radius, required this.location, required this.address, required this.price, required this.recommendedPrice});
}
