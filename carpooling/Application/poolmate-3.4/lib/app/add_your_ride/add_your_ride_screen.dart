import 'dart:developer';

import 'package:bottom_picker/bottom_picker.dart';
import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:get/get.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:google_maps_place_picker_mb_v2/google_maps_place_picker.dart';
import 'package:intl/intl.dart';
import 'package:poolmate/app/add_vehicle/add_vehicle_screen.dart';
import 'package:poolmate/app/add_your_ride/step_one_routes_screen.dart';
import 'package:poolmate/constant/constant.dart';
import 'package:poolmate/constant/show_toast_dialog.dart';
import 'package:poolmate/controller/add_your_ride_controller.dart';
import 'package:poolmate/model/map/city_list_model.dart';
import 'package:poolmate/model/map/geometry.dart';
import 'package:poolmate/model/map/place_picker_model.dart';
import 'package:poolmate/model/vehicle_information_model.dart';
import 'package:poolmate/themes/app_them_data.dart';
import 'package:poolmate/themes/responsive.dart';
import 'package:poolmate/themes/round_button_fill.dart';
import 'package:poolmate/utils/dark_theme_provider.dart';
import 'package:poolmate/utils/dynamic_traslator.dart';
import 'package:poolmate/utils/network_image_widget.dart';
import 'package:poolmate/utils/translation_notifier.dart';
import 'package:poolmate/widgets/google_map_search_place.dart';
import 'package:poolmate/widgets/translated_text.dart';
import 'package:provider/provider.dart';

class AddYourRideScreen extends StatelessWidget {
  const AddYourRideScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final themeChange = Provider.of<DarkThemeProvider>(context);
    return GetX(
        init: AddYourRideController(),
        builder: (controller) {
          return Scaffold(
            backgroundColor: themeChange.getThem() ? AppThemeData.grey800 : AppThemeData.grey50,
            body: SingleChildScrollView(
              child: Column(
                children: [
                  Stack(
                    children: [
                      NetworkImageWidget(
                        imageUrl: themeChange.getThem() ? Constant.appBannerImageDark : Constant.appBannerImageLight,
                        fit: BoxFit.cover,
                        width: Responsive.width(100, context),
                        height: Responsive.height(50, context),
                      ),
                      Padding(
                        padding: EdgeInsets.only(top: MediaQuery.of(context).viewPadding.top + 10, left: 12),
                        child: Row(
                          children: [
                            InkWell(
                              onTap: () {
                                Get.back();
                              },
                              child: Icon(
                                Icons.close,
                                color: themeChange.getThem() ? AppThemeData.primary300 : AppThemeData.primary300,
                              ),
                            ),
                            const SizedBox(
                              width: 10,
                            ),
                          ],
                        ),
                      ),
                      Padding(
                        padding: EdgeInsets.only(
                          top: MediaQuery.of(context).size.height * .32,
                          left: 16,
                          right: 16,
                        ),
                        child: Container(
                          width: Responsive.width(100, context),
                          decoration: BoxDecoration(
                            color: themeChange.getThem() ? AppThemeData.grey900 : AppThemeData.grey50,
                            borderRadius: const BorderRadius.all(Radius.circular(10)),
                            border: Border.all(
                              color: themeChange.getThem() ? AppThemeData.grey700 : AppThemeData.grey200,
                            ),
                          ),
                          child: Column(
                            children: [
                              InkWell(
                                onTap: () async {
                                  Get.to(const GoogleMapSearchPlacesApi())!.then((value) async {
                                    if (value != null) {
                                      PlaceDetailsModel placeDetailsModel = value;
                                      await Navigator.push(
                                        context,
                                        MaterialPageRoute(
                                          builder: (context) => Theme(
                                            data: Theme.of(context).brightness == Brightness.dark
                                                ? ThemeData.dark().copyWith(
                                                    primaryColor: AppThemeData.primary300,
                                                    scaffoldBackgroundColor: AppThemeData.grey900,
                                                  )
                                                : ThemeData.light().copyWith(
                                                    primaryColor: AppThemeData.primary300,
                                                    scaffoldBackgroundColor: AppThemeData.grey50,
                                                  ),
                                            child: PlacePicker(
                                              selectedPlaceWidgetBuilder: (
                                                BuildContext context,
                                                PickResult? result,
                                                SearchingState state,
                                                bool isSearchBarFocused,
                                              ) {
                                                return Align(
                                                  alignment: Alignment.bottomCenter,
                                                  child: Container(
                                                    padding: const EdgeInsets.all(16),
                                                    decoration: BoxDecoration(
                                                      color: themeChange.getThem() ? AppThemeData.grey900 : AppThemeData.grey50,
                                                      boxShadow: [
                                                        BoxShadow(
                                                          blurRadius: 10,
                                                          color: Colors.black12,
                                                        ),
                                                      ],
                                                      borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
                                                    ),
                                                    child: Column(
                                                      mainAxisSize: MainAxisSize.min,
                                                      crossAxisAlignment: CrossAxisAlignment.start,
                                                      children: [
                                                        /// 📍 Selected Address
                                                        if (result != null && result.formattedAddress != null)
                                                          TranslatedText(
                                                            result.formattedAddress!,
                                                            maxLines: 2,
                                                            overflow: TextOverflow.ellipsis,
                                                            style: TextStyle(
                                                              fontSize: 15,
                                                              fontWeight: FontWeight.w500,
                                                              color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900,
                                                            ),
                                                          )
                                                        else
                                                          TranslatedText(
                                                            "Move map to select location",
                                                            style: TextStyle(
                                                              fontSize: 15,
                                                              color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900,
                                                            ),
                                                          ),

                                                        const SizedBox(height: 20),

                                                        /// 🔘 Confirm Button
                                                        ElevatedButton(
                                                          style: ElevatedButton.styleFrom(
                                                            backgroundColor: AppThemeData.primary300,
                                                            foregroundColor: AppThemeData.success50,
                                                            minimumSize: const Size(double.infinity, 50),
                                                            shape: RoundedRectangleBorder(
                                                              borderRadius: BorderRadius.circular(12),
                                                            ),
                                                          ),
                                                          onPressed: result == null
                                                              ? null // disable if no location
                                                              : () {
                                                                  Navigator.pop(context, result);
                                                                  controller.pickUpLocationController.value.text = result.formattedAddress.toString();
                                                                  controller.pickUpLocation.value = CityModel(
                                                                    name: result.formattedAddress.toString(),
                                                                    placeId: result.placeId.toString(),
                                                                    geometry: Geometry(location: Location.fromJson(result.geometry!.location.toJson())),
                                                                  );
                                                                },
                                                          child: const TranslatedText(
                                                            "Confirm Location",
                                                            style: TextStyle(
                                                              fontSize: 16,
                                                              fontWeight: FontWeight.w600,
                                                            ),
                                                          ),
                                                        ),
                                                        const SizedBox(height: 20),
                                                      ],
                                                    ),
                                                  ),
                                                );
                                              },
                                              selectText: "Confirm Location",
                                              apiKey: Constant.mapAPIKey,
                                              initialPosition: LatLng(placeDetailsModel.result!.geometry!.location!.lat!, placeDetailsModel.result!.geometry!.location!.lng!),
                                              useCurrentLocation: false,
                                              selectInitialPosition: true,
                                              usePinPointingSearch: true,
                                              usePlaceDetailSearch: true,
                                              zoomGesturesEnabled: true,
                                              zoomControlsEnabled: false,
                                              resizeToAvoidBottomInset: false, // only works in page mode, less flickery, remove if wrong offsets
                                            ),
                                          ),
                                        ),
                                      );
                                    }
                                  });
                                },
                                child: ValueListenableBuilder(
                                    valueListenable: TranslationNotifier.refresh,
                                    builder: (_, __, ___) {
                                      return TextFormField(
                                        controller: controller.pickUpLocationController.value,
                                        style: TextStyle(fontSize: 16, color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900, fontFamily: AppThemeData.medium),
                                        decoration: InputDecoration(
                                          border: InputBorder.none,
                                          hintText: 'Enter Pickup Location'.tryTr,
                                          enabled: false,
                                          prefixIcon: Padding(
                                            padding: const EdgeInsets.all(12),
                                            child: SvgPicture.asset(
                                              "assets/icons/ic_source.svg",
                                              color: themeChange.getThem() ? AppThemeData.grey600 : AppThemeData.grey700,
                                            ),
                                          ),
                                          hintStyle: TextStyle(
                                            fontSize: 16,
                                            color: themeChange.getThem() ? AppThemeData.grey600 : AppThemeData.grey700,
                                            fontFamily: AppThemeData.medium,
                                          ),
                                        ),
                                      );
                                    }),
                              ),
                              const Divider(
                                height: 1,
                              ),
                              InkWell(
                                onTap: () {
                                  Get.to(const GoogleMapSearchPlacesApi())!.then((value) async {
                                    print("======>$value");

                                    if (value != null) {
                                      PlaceDetailsModel placeDetailsModel = value;
                                      await Navigator.push(
                                        context,
                                        MaterialPageRoute(
                                          builder: (context) => PlacePicker(
                                            selectedPlaceWidgetBuilder: (
                                              BuildContext context,
                                              PickResult? result,
                                              SearchingState state,
                                              bool isSearchBarFocused,
                                            ) {
                                              return Align(
                                                alignment: Alignment.bottomCenter,
                                                child: Container(
                                                  padding: const EdgeInsets.all(16),
                                                  decoration: BoxDecoration(
                                                    color: themeChange.getThem() ? AppThemeData.grey900 : AppThemeData.grey50,
                                                    boxShadow: [
                                                      BoxShadow(
                                                        blurRadius: 10,
                                                        color: Colors.black12,
                                                      ),
                                                    ],
                                                    borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
                                                  ),
                                                  child: Column(
                                                    mainAxisSize: MainAxisSize.min,
                                                    crossAxisAlignment: CrossAxisAlignment.start,
                                                    children: [
                                                      /// 📍 Selected Address
                                                      if (result != null && result.formattedAddress != null)
                                                        TranslatedText(
                                                          result.formattedAddress!,
                                                          maxLines: 2,
                                                          overflow: TextOverflow.ellipsis,
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            fontWeight: FontWeight.w500,
                                                            color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900,
                                                          ),
                                                        )
                                                      else
                                                        TranslatedText(
                                                          "Move map to select location",
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900,
                                                          ),
                                                        ),

                                                      const SizedBox(height: 20),

                                                      /// 🔘 Confirm Button
                                                      ElevatedButton(
                                                        style: ElevatedButton.styleFrom(
                                                          backgroundColor: AppThemeData.primary300,
                                                          foregroundColor: AppThemeData.success50,
                                                          minimumSize: const Size(double.infinity, 50),
                                                          shape: RoundedRectangleBorder(
                                                            borderRadius: BorderRadius.circular(12),
                                                          ),
                                                        ),
                                                        onPressed: result == null
                                                            ? null // disable if no location
                                                            : () {
                                                                Navigator.pop(context, result);
                                                                controller.dropLocationController.value.text = result.formattedAddress.toString();
                                                                controller.dropLocation.value = CityModel(
                                                                  name: result.formattedAddress.toString(),
                                                                  placeId: result.placeId.toString(),
                                                                  geometry: Geometry(location: Location.fromJson(result.geometry!.location.toJson())),
                                                                );
                                                              },
                                                        child: const TranslatedText(
                                                          "Confirm Location",
                                                          style: TextStyle(
                                                            fontSize: 16,
                                                            fontWeight: FontWeight.w600,
                                                          ),
                                                        ),
                                                      ),
                                                      const SizedBox(height: 20),
                                                    ],
                                                  ),
                                                ),
                                              );
                                            },
                                            selectText: "Confirm Location",
                                            apiKey: Constant.mapAPIKey,
                                            initialPosition: LatLng(placeDetailsModel.result!.geometry!.location!.lat!, placeDetailsModel.result!.geometry!.location!.lng!),
                                            useCurrentLocation: false,
                                            selectInitialPosition: true,
                                            usePinPointingSearch: true,
                                            usePlaceDetailSearch: true,
                                            zoomGesturesEnabled: true,
                                            zoomControlsEnabled: false,
                                            resizeToAvoidBottomInset: false, // only works in page mode, less flickery, remove if wrong offsets
                                          ),
                                        ),
                                      );
                                    }
                                  });
                                },
                                child: ValueListenableBuilder(
                                    valueListenable: TranslationNotifier.refresh,
                                    builder: (_, __, ___) {
                                      return TextFormField(
                                        controller: controller.dropLocationController.value,
                                        style: TextStyle(fontSize: 16, color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900, fontFamily: AppThemeData.medium),
                                        decoration: InputDecoration(
                                          border: InputBorder.none,
                                          hintText: 'Enter Drop-off Location'.tryTr,
                                          enabled: false,
                                          prefixIcon: Padding(
                                            padding: const EdgeInsets.all(12),
                                            child: SvgPicture.asset(
                                              "assets/icons/ic_destination.svg",
                                              color: themeChange.getThem() ? AppThemeData.grey600 : AppThemeData.grey700,
                                            ),
                                          ),
                                          hintStyle: TextStyle(
                                            fontSize: 16,
                                            color: themeChange.getThem() ? AppThemeData.grey600 : AppThemeData.grey700,
                                            fontFamily: AppThemeData.medium,
                                          ),
                                        ),
                                      );
                                    }),
                              ),
                              const Divider(
                                height: 1,
                              ),
                              InkWell(
                                onTap: () async {
                                  BottomPicker.dateTime(
                                    backgroundColor: themeChange.getThem() ? AppThemeData.grey900 : AppThemeData.grey100,
                                    onSubmit: (index) async {
                                      if (controller.pickUpLocationController.value.text.isEmpty) {
                                        ShowToastDialog.showToast("Please First Select Pickup Location");
                                      } else if (controller.dropLocationController.value.text.isEmpty) {
                                        ShowToastDialog.showToast("Please First Select Drop Location");
                                      } else {
                                        ShowToastDialog.showLoader("Please wait");
                                        controller.selectedDate.value = index;
                                        DateFormat dateFormat = DateFormat("EEE dd MMMM , hh:mm aa");
                                        String string = dateFormat.format(index);
                                        controller.dateController.value.text = string;
                                        Duration searchRideDuration = await controller.getDuration(
                                            startLocation: controller.pickUpLocation.value.geometry!.location!, endLocation: controller.dropLocation.value.geometry!.location!);
                                        var listOfRide = await controller.checkPublishRideBetweenIntervalTime();
                                        controller.newPublishRideActive.value = listOfRide.where((ride) {
                                          DateTime intervalDepartureTime = controller.selectedDate.value.add(Duration(hours: int.parse(Constant.intervalHoursForPublishNewRide)));
                                          DateTime intervalDurationTime = intervalDepartureTime.add(searchRideDuration);
                                          DateTime selectedDate = controller.selectedDate.value;
                                          log("listOfRide :: Selected Date: ${Constant.dateToString(selectedDate)} selectedDate :: Interval Duration Time: ${Constant.dateToString(intervalDurationTime)}");
                                          DateTime rideDepartureTime = ride.departureDateTime!.toDate();
                                          return rideDepartureTime.isAfter(selectedDate) && rideDepartureTime.isBefore(intervalDurationTime);
                                        }).toList();
                                        if (controller.newPublishRideActive.isEmpty) {
                                          controller.OldPublishRideActive.value = listOfRide.where((ride) {
                                            DateTime pickUpTime = ride.departureDateTime!.toDate();
                                            DateTime intervalDepartureTime = pickUpTime.add(Duration(hours: int.parse(Constant.intervalHoursForPublishNewRide)));
                                            DateTime droffTime = intervalDepartureTime.add(Constant().stringConvertIntoDuration(ride.estimatedTime ?? ''));
                                            log("listOfRide :: Start Date: ${Constant.dateToString(pickUpTime)} selectedDate :: End Time: ${Constant.dateToString(droffTime)} :: Selected Date :: ${Constant.dateToString(controller.selectedDate.value)}");
                                            return controller.selectedDate.value.isAfter(pickUpTime) && controller.selectedDate.value.isBefore(droffTime);
                                          }).toList();
                                        }
                                        ShowToastDialog.closeLoader();
                                      }
                                    },
                                    minDateTime: DateTime.now(),
                                    buttonAlignment: MainAxisAlignment.center,
                                    displaySubmitButton: true,
                                    pickerTitle: const TranslatedText(''),
                                    pickerTextStyle: TextStyle(
                                      fontSize: 16,
                                      fontFamily: AppThemeData.regular,
                                      color: themeChange.getThem() ? AppThemeData.grey100 : AppThemeData.grey900,
                                    ),
                                    buttonSingleColor: AppThemeData.primary300,
                                  ).show(context);
                                },
                                child: ValueListenableBuilder(
                                    valueListenable: TranslationNotifier.refresh,
                                    builder: (_, __, ___) {
                                      return TextFormField(
                                        controller: controller.dateController.value,
                                        style: TextStyle(fontSize: 16, color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900, fontFamily: AppThemeData.medium),
                                        decoration: InputDecoration(
                                          border: InputBorder.none,
                                          enabled: false,
                                          hintText: 'Date and time (departure)'.tryTr,
                                          prefixIcon: Padding(
                                            padding: const EdgeInsets.all(12),
                                            child: SvgPicture.asset(
                                              "assets/icons/ic_calender.svg",
                                              color: themeChange.getThem() ? AppThemeData.grey600 : AppThemeData.grey700,
                                            ),
                                          ),
                                          hintStyle: TextStyle(
                                            fontSize: 16,
                                            color: themeChange.getThem() ? AppThemeData.grey600 : AppThemeData.grey700,
                                            fontFamily: AppThemeData.medium,
                                          ),
                                        ),
                                      );
                                    }),
                              ),
                              const Divider(
                                height: 1,
                              ),
                              InkWell(
                                onTap: () async {
                                  if (controller.newPublishRideActive.isEmpty && controller.OldPublishRideActive.isEmpty) {
                                    await addVehicleBuildBottomSheet(context, themeChange.getThem());
                                  }
                                },
                                child: ValueListenableBuilder(
                                    valueListenable: TranslationNotifier.refresh,
                                    builder: (_, __, ___) {
                                      return TextFormField(
                                        controller: controller.selectedVehicleController.value,
                                        style: TextStyle(fontSize: 16, color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900, fontFamily: AppThemeData.medium),
                                        decoration: InputDecoration(
                                          border: InputBorder.none,
                                          hintText: 'Select Vehicle'.tryTr,
                                          enabled: false,
                                          prefixIcon: Padding(
                                            padding: const EdgeInsets.all(12),
                                            child: SvgPicture.asset(
                                              "assets/icons/ic_car.svg",
                                              color: themeChange.getThem() ? AppThemeData.grey600 : AppThemeData.grey700,
                                            ),
                                          ),
                                          suffixIcon: const Icon(Icons.arrow_drop_down),
                                          hintStyle: TextStyle(
                                            fontSize: 16,
                                            color: themeChange.getThem() ? AppThemeData.grey600 : AppThemeData.grey700,
                                            fontFamily: AppThemeData.medium,
                                          ),
                                        ),
                                      );
                                    }),
                              ),
                              const SizedBox(
                                height: 5,
                              ),
                              if (controller.OldPublishRideActive.isNotEmpty || controller.newPublishRideActive.isNotEmpty)
                                TranslatedText(
                                  "You cannot create a new ride at the selected time of the periods because a previous ride is active at that time.",
                                  textAlign: TextAlign.center,
                                  style: TextStyle(
                                    fontSize: 14,
                                    color: AppThemeData.warning400,
                                  ),
                                ),
                            ],
                          ),
                        ),
                      )
                    ],
                  ),
                ],
              ),
            ),
            bottomNavigationBar: Padding(
              padding: const EdgeInsets.only(left: 16, right: 16, top: 10, bottom: 40),
              child: RoundedButtonFill(
                title: "Next",
                color: AppThemeData.primary300,
                textColor: AppThemeData.grey50,
                onPress: () {
                  if (controller.pickUpLocationController.value.text.isEmpty) {
                    ShowToastDialog.showToast("Please select pickup location");
                  } else if (controller.pickUpLocationController.value.text.isEmpty) {
                    ShowToastDialog.showToast("Please select drop location");
                  } else if (controller.dateController.value.text.isEmpty) {
                    ShowToastDialog.showToast("Please select departure date");
                  } else if (controller.selectedVehicleController.value.text.isEmpty) {
                    ShowToastDialog.showToast("Please select vehicle");
                  } else {
                    if (controller.OldPublishRideActive.isEmpty && controller.newPublishRideActive.isEmpty) {
                      Get.to(const StepOneRoutesScreen());
                    }
                  }
                },
              ),
            ),
          );
        });
  }

  Future addVehicleBuildBottomSheet(BuildContext context, bool isdarkmode) {
    return showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      isDismissible: true,
      backgroundColor: isdarkmode ? AppThemeData.grey800 : AppThemeData.grey100,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(
          top: Radius.circular(30),
        ),
      ),
      clipBehavior: Clip.antiAliasWithSaveLayer,
      builder: (context) => DraggableScrollableSheet(
        initialChildSize: 0.50,
        minChildSize: 0.50,
        maxChildSize: 0.92,
        expand: false,
        builder: (context, scrollController) {
          final themeChange = Provider.of<DarkThemeProvider>(context);
          return GetX<AddYourRideController>(
              init: AddYourRideController(),
              builder: (controller) {
                return Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 5),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.center,
                    children: [
                      Row(
                        children: [
                          Expanded(
                            child: Padding(
                              padding: const EdgeInsets.only(top: 15),
                              child: TranslatedText(
                                "Select a vehicle",
                                textAlign: TextAlign.center,
                                style: TextStyle(
                                  fontSize: 16,
                                  fontFamily: AppThemeData.bold,
                                  color: isdarkmode ? AppThemeData.grey50 : AppThemeData.grey900,
                                ),
                              ),
                            ),
                          ),
                          InkWell(
                              onTap: () {
                                Get.back();
                              },
                              child: const Icon(Icons.close))
                        ],
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                      Flexible(
                        child: ListView.builder(
                          controller: scrollController,
                          itemCount: controller.userVehicleList.length,
                          shrinkWrap: true,
                          itemBuilder: (context, index) {
                            VehicleInformationModel vehicleInformationModel = controller.userVehicleList[index];
                            return Obx(
                              () => InkWell(
                                onTap: () {
                                  controller.selectedUserVehicle.value = vehicleInformationModel;
                                },
                                child: Column(
                                  children: [
                                    Row(
                                      children: [
                                        Expanded(
                                          child: TranslatedText(
                                            "${vehicleInformationModel.vehicleBrand!.name} ${vehicleInformationModel.vehicleModel!.name} (${vehicleInformationModel.licensePlatNumber})",
                                            textAlign: TextAlign.start,
                                            style: TextStyle(fontSize: 16, color: themeChange.getThem() ? AppThemeData.grey100 : AppThemeData.grey800, fontFamily: AppThemeData.medium),
                                          ),
                                        ),
                                        Radio(
                                          value: vehicleInformationModel,
                                          groupValue: controller.selectedUserVehicle.value,
                                          activeColor: AppThemeData.primary300,
                                          onChanged: (value) {
                                            controller.selectedUserVehicle.value = value!;
                                          },
                                        ),
                                      ],
                                    ),
                                    const Divider(),
                                  ],
                                ),
                              ),
                            );
                          },
                        ),
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                      InkWell(
                        onTap: () async {
                          String? id = await Get.to(AddVehicleScreen());
                          if (id != null) {
                            await controller.getVehicleInformation(selectedId: id);
                            Get.back(result: true);
                          }
                        },
                        child: Row(
                          children: [
                            Icon(
                              Icons.add,
                              color: AppThemeData.primary300,
                            ),
                            const SizedBox(
                              width: 10,
                            ),
                            TranslatedText(
                              "Add new vehicle",
                              textAlign: TextAlign.center,
                              style: TextStyle(
                                fontSize: 16,
                                color: AppThemeData.primary300,
                              ),
                            )
                          ],
                        ),
                      ),
                      const SizedBox(
                        height: 30,
                      ),
                      RoundedButtonFill(
                        title: "Select",
                        color: AppThemeData.primary300,
                        textColor: AppThemeData.grey50,
                        onPress: () {
                          controller.selectedVehicleController.value.text =
                              "${controller.selectedUserVehicle.value.vehicleBrand!.name} ${controller.selectedUserVehicle.value.vehicleModel!.name} (${controller.selectedUserVehicle.value.licensePlatNumber})";
                          Get.back();
                        },
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                    ],
                  ),
                );
              });
        },
      ),
    );
  }
}
