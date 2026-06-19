import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:get/get.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:poolmate/constant/constant.dart';
import 'package:poolmate/controller/ev_charging_controller.dart';
import 'package:poolmate/themes/app_them_data.dart';
import 'package:poolmate/themes/responsive.dart';
import 'package:poolmate/themes/round_button_fill.dart';
import 'package:poolmate/themes/text_field_widget.dart';
import 'package:poolmate/utils/dark_theme_provider.dart';
import 'package:poolmate/widgets/map_launcher_service.dart';
import 'package:poolmate/widgets/translated_text.dart';
import 'package:provider/provider.dart';

class EVChargingScreen extends StatelessWidget {
  const EVChargingScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final themeChange = Provider.of<DarkThemeProvider>(context);

    return GetX<EVChargingController>(
      init: EVChargingController(),
      builder: (controller) {
        return Scaffold(
          body: controller.isLoading.value
              ? Constant.loader()
              : Stack(
                  children: [
                    GoogleMap(
                      myLocationButtonEnabled: false,
                      initialCameraPosition: controller.googleInitialPos,
                      myLocationEnabled: true,
                      markers: controller.buildMarkersGoogle(),
                      onMapCreated: controller.onGoogleMapCreated,
                      onTap: (_) => controller.hideSearch(),
                    ),
                    Column(
                      children: [
                        Padding(
                          padding: EdgeInsets.only(
                            top: MediaQuery.of(context).padding.top,
                            left: 12,
                            right: 12,
                          ),
                          child: Row(
                            children: [
                              Container(
                                decoration: BoxDecoration(
                                  color: themeChange.getThem() ? AppThemeData.grey800 : AppThemeData.grey100,
                                  borderRadius: BorderRadius.circular(10),
                                ),
                                child: IconButton(
                                  padding: EdgeInsets.symmetric(vertical: 14, horizontal: 10),
                                  icon: Icon(Icons.arrow_back, color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900),
                                  onPressed: () => Get.back(),
                                ),
                              ),
                              const SizedBox(width: 10),
                              Expanded(
                                child: Padding(
                                  padding: const EdgeInsets.only(top: 12),
                                  child: TextFieldWidget(
                                    hintText: 'Search location...'.tr,
                                    controller: controller.searchController.value,
                                    onChanged: controller.onSearchChanged,
                                  ),
                                ),
                              ),
                            ],
                          ),
                        ),
                        Obx(() {
                          if (!controller.showSearchList.value || controller.searchResults.isEmpty) {
                            return const SizedBox();
                          }

                          return Container(
                            height: Responsive.height(50, context),
                            margin: const EdgeInsets.symmetric(horizontal: 12),
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(12),
                            ),
                            child: ListView.builder(
                              shrinkWrap: true,
                              itemCount: controller.searchResults.length,
                              itemBuilder: (_, i) {
                                Map<String, dynamic> place = controller.searchResults[i];
                                EVPlace eVPlace = EVPlace.fromJson(place);
                                return ListTile(
                                  leading: const Icon(Icons.ev_station),
                                  title: TranslatedText(place['formattedAddress']),
                                  onTap: () => controller.onPlaceSelectedGoogle(eVPlace), //controller.loadGoogleNearbyStations(place['location']['latitude'], place['location']['longitude'])
                                );
                              },
                            ),
                          );
                        }),
                      ],
                    ),
                    DraggableScrollableSheet(
                      controller: controller.draggableController.value,
                      initialChildSize: 0.30,
                      minChildSize: 0.20,
                      maxChildSize: 0.90,
                      builder: (context, scrollController) {
                        return Container(
                          decoration: BoxDecoration(
                            color: themeChange.getThem() ? AppThemeData.grey800 : AppThemeData.grey100,
                            borderRadius: const BorderRadius.vertical(
                              top: Radius.circular(22),
                            ),
                            boxShadow: [
                              BoxShadow(
                                color: Colors.black.withOpacity(0.2),
                                blurRadius: 6,
                              )
                            ],
                          ),
                          child: ListView(
                            controller: scrollController,
                            padding: EdgeInsets.zero,
                            children: [
                              // TITLE
                              Container(
                                width: double.infinity,
                                padding: const EdgeInsets.symmetric(vertical: 14, horizontal: 16),
                                decoration: BoxDecoration(
                                  color: themeChange.getThem() ? AppThemeData.primary300 : AppThemeData.primary300,
                                  borderRadius: BorderRadius.only(
                                    topLeft: Radius.circular(22),
                                    topRight: Radius.circular(22),
                                  ),
                                ),
                                child: Center(
                                  child: TranslatedText(
                                    "Nearby EV Charging Stations".tr,
                                    style: TextStyle(
                                      fontSize: 17,
                                      fontWeight: FontWeight.bold,
                                      color: Colors.white,
                                    ),
                                  ),
                                ),
                              ),
                              const SizedBox(height: 10),
                              // MAIN SCROLL LIST
                              Obx(() {
                                if (controller.googleStations.isEmpty) {
                                  return SizedBox(
                                    height: 150,
                                    child: Center(
                                      child: TranslatedText("No stations found".tr),
                                    ),
                                  );
                                }

                                return ListView.builder(
                                  shrinkWrap: true,
                                  physics: const NeverScrollableScrollPhysics(),
                                  padding: const EdgeInsets.all(12),
                                  itemCount: controller.googleStations.length,
                                  itemBuilder: (_, i) {
                                    dynamic s = controller.googleStations[i];

                                    // TODAY HOURS
                                    String todayHours = "";

                                    if (s.weekdayText != null && s.weekdayText?.isNotEmpty == true) {
                                      int weekday = DateTime.now().weekday;
                                      todayHours = s.weekdayText![weekday % 7];
                                    }

                                    return InkWell(
                                      onTap: () {
                                        controller.animateGoogleTo(LatLng(s.lat!, s.lng!));

                                        controller.draggableController.value.animateTo(
                                          0.1, // target height (60%)
                                          duration: const Duration(milliseconds: 300),
                                          curve: Curves.easeInOut,
                                        );
                                        scrollController.animateTo(
                                          0.1,
                                          duration: const Duration(milliseconds: 300),
                                          curve: Curves.easeInOut,
                                        );
                                      },
                                      child: Padding(
                                        padding: const EdgeInsets.only(bottom: 12),
                                        child: Container(
                                          padding: const EdgeInsets.all(14),
                                          decoration: BoxDecoration(
                                            color: themeChange.getThem() ? AppThemeData.grey700 : AppThemeData.grey200,
                                            borderRadius: BorderRadius.circular(10),
                                          ),
                                          child: Column(
                                            crossAxisAlignment: CrossAxisAlignment.start,
                                            children: [
                                              // NAME + DISTANCE
                                              Row(
                                                mainAxisAlignment: MainAxisAlignment.start,
                                                crossAxisAlignment: CrossAxisAlignment.start,
                                                children: [
                                                  Expanded(
                                                    child: TranslatedText(
                                                      s.name ?? '',
                                                      style: TextStyle(
                                                        fontSize: 14,
                                                        fontFamily: AppThemeData.extraBold,
                                                        color: themeChange.getThem() ? AppThemeData.grey200 : AppThemeData.grey700,
                                                      ),
                                                    ),
                                                  ),
                                                  SizedBox(
                                                    width: 10,
                                                  ),
                                                  RoundedButtonFill(
                                                    title: s.openNow == true ? "Open" : "Closed".tr,
                                                    color: s.openNow == true ? AppThemeData.success400 : AppThemeData.warning400,
                                                    height: 3,
                                                    width: 15,
                                                    onPress: () {},
                                                  )
                                                ],
                                              ),

                                              const SizedBox(height: 6),

                                              // ADDRESS

                                              Row(
                                                crossAxisAlignment: CrossAxisAlignment.start,
                                                children: [
                                                  SvgPicture.asset(
                                                    "assets/icons/ic_location.svg",
                                                    height: 18,
                                                    width: 18,
                                                  ),
                                                  const SizedBox(width: 5),
                                                  Expanded(
                                                    child: TranslatedText(
                                                      s.address.toString(),
                                                      style: TextStyle(color: themeChange.getThem() ? AppThemeData.grey200 : AppThemeData.grey700, fontFamily: AppThemeData.medium),
                                                    ),
                                                  ),
                                                ],
                                              ),
                                              const SizedBox(height: 5),
                                              Row(
                                                crossAxisAlignment: CrossAxisAlignment.start,
                                                children: [
                                                  SvgPicture.asset(
                                                    "assets/icons/ic_timer.svg",
                                                    height: 18,
                                                    width: 18,
                                                  ),
                                                  const SizedBox(width: 5),
                                                  Expanded(
                                                    child: TranslatedText(
                                                      todayHours == '' || todayHours.isEmpty ? Constant.estimateTimeText(s.distanceKm) : todayHours,
                                                      style: TextStyle(color: themeChange.getThem() ? AppThemeData.grey200 : AppThemeData.grey700, fontFamily: AppThemeData.medium),
                                                    ),
                                                  ),
                                                ],
                                              ),

                                              Padding(
                                                padding: const EdgeInsets.symmetric(vertical: 10),
                                                child: Divider(),
                                              ),

                                              Row(
                                                children: [
                                                  Expanded(
                                                    flex: 3,
                                                    child: Row(
                                                      children: [
                                                        Icon(
                                                          Icons.star,
                                                          size: 18,
                                                          color: AppThemeData.secondary300,
                                                        ),
                                                        const SizedBox(width: 6),
                                                        TranslatedText(
                                                          "${s.rating ?? 0} (${s.totalRatings ?? 0})",
                                                          style: TextStyle(
                                                            fontSize: 14,
                                                            fontFamily: AppThemeData.semiBold,
                                                            color: themeChange.getThem() ? AppThemeData.grey200 : AppThemeData.grey700,
                                                          ),
                                                        )
                                                      ],
                                                    ),
                                                  ),
                                                  SizedBox(width: 5),
                                                  Expanded(
                                                    flex: 3,
                                                    child: Row(
                                                      children: [
                                                        SvgPicture.asset(
                                                          "assets/icons/ic_direction.svg",
                                                          color: themeChange.getThem() ? AppThemeData.grey200 : AppThemeData.grey700,
                                                        ),
                                                        const SizedBox(width: 6),
                                                        TranslatedText(
                                                          Constant.kmMilesEveCharging(distance: s.distanceKm.toString(), type: Constant.distanceType),
                                                          style: TextStyle(
                                                            fontSize: 14,
                                                            fontFamily: AppThemeData.semiBold,
                                                            color: AppThemeData.primary300,
                                                          ),
                                                        )
                                                      ],
                                                    ),
                                                  ),
                                                  SizedBox(width: 5),
                                                  Expanded(
                                                    flex: 2,
                                                    child: RoundedButtonFill(
                                                      title: "Direction".tr,
                                                      color: AppThemeData.primary300,
                                                      height: 4,
                                                      width: 30,
                                                      onPress: () {
                                                        MapLauncherService.openMap(
                                                          lat: s.lat!,
                                                          lng: s.lng!,
                                                          title: s.name!,
                                                        );
                                                      },
                                                    ),
                                                  )
                                                ],
                                              ),
                                            ],
                                          ),
                                        ),
                                      ),
                                    );
                                  },
                                );
                              }),
                            ],
                          ),
                        );
                      },
                    ),
                  ],
                ),
        );
      },
    );
  }
}

class EVPlace {
  final String id;
  final String displayName;
  final String address;
  final double lat;
  final double lng;

  EVPlace({
    required this.id,
    required this.displayName,
    required this.address,
    required this.lat,
    required this.lng,
  });

  factory EVPlace.fromJson(Map<String, dynamic> json) {
    return EVPlace(
      id: json["id"],
      displayName: json["displayName"]?["text"] ?? "Unknown",
      address: json["formattedAddress"] ?? "",
      lat: json["location"]?["latitude"],
      lng: json["location"]?["longitude"],
    );
  }
}
