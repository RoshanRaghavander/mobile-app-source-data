import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'package:google_maps_place_picker_mb_v2/google_maps_place_picker.dart';
import 'package:poolmate/app/add_your_ride/step_three_stop_over_details_screen.dart';
import 'package:poolmate/constant/constant.dart';
import 'package:poolmate/controller/add_your_ride_controller.dart';
import 'package:poolmate/model/map/city_list_model.dart';
import 'package:poolmate/model/map/geometry.dart';
import 'package:poolmate/model/map/place_picker_model.dart';
import 'package:poolmate/themes/app_them_data.dart';
import 'package:poolmate/themes/round_button_fill.dart';
import 'package:poolmate/utils/dark_theme_provider.dart';
import 'package:poolmate/widgets/google_map_search_place.dart';
import 'package:provider/provider.dart';
import 'package:poolmate/widgets/translated_text.dart';

class StepTwoStopOverScreen extends StatelessWidget {
  const StepTwoStopOverScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final themeChange = Provider.of<DarkThemeProvider>(context);
    return GetX(
      init: AddYourRideController(),
      builder: (controller) {
        return Scaffold(
            backgroundColor: themeChange.getThem() ? AppThemeData.grey800 : AppThemeData.grey50,
            appBar: AppBar(
              backgroundColor: themeChange.getThem() ? AppThemeData.grey900 : AppThemeData.grey100,
              centerTitle: false,
              titleSpacing: 0,
              leading: InkWell(
                onTap: () {
                  Get.back();
                },
                child: Icon(
                  Icons.chevron_left_outlined,
                  color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900,
                ),
              ),
              elevation: 0,
              bottom: PreferredSize(
                preferredSize: const Size.fromHeight(4.0),
                child: Container(
                  color: themeChange.getThem() ? AppThemeData.grey700 : AppThemeData.grey200,
                  height: 4.0,
                ),
              ),
            ),
            body: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 16),
              child: Column(
                children: [
                  Padding(
                    padding: const EdgeInsets.symmetric(vertical: 10),
                    child: TranslatedText(
                      "Add a stopover and find extra passengers on the way",
                      style: TextStyle(color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900, fontFamily: AppThemeData.bold, fontSize: 20),
                    ),
                  ),
                  const SizedBox(
                    height: 30,
                  ),
                  Expanded(
                    child: SingleChildScrollView(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          ListView.builder(
                            shrinkWrap: true,
                            itemCount: controller.cityList.length,
                            itemBuilder: (context, index) {
                              CityModel cityModel = controller.cityList[index];
                              return Obx(
                                () => GestureDetector(
                                  onTap: () {
                                    if (controller.selectedCityList.where((p0) => p0.name == cityModel.name).isNotEmpty) {
                                      controller.selectedCityList.remove(cityModel);
                                    } else {
                                      controller.selectedCityList.add(cityModel);
                                    }
                                  },
                                  child: Column(
                                    children: [
                                      Row(
                                        children: [
                                          Expanded(
                                            child: TranslatedText(
                                              cityModel.name.toString(),
                                              style: TextStyle(color: themeChange.getThem() ? AppThemeData.grey100 : AppThemeData.grey800, fontFamily: AppThemeData.bold, fontSize: 14),
                                            ),
                                          ),
                                          Checkbox(
                                            activeColor: AppThemeData.primary300,
                                            value: controller.selectedCityList.where((p0) => p0.name == cityModel.name).isNotEmpty,
                                            onChanged: (val) {
                                              if (controller.selectedCityList.where((p0) => p0.name == cityModel.name).isNotEmpty) {
                                                controller.selectedCityList.remove(cityModel);
                                              } else {
                                                controller.selectedCityList.add(cityModel);
                                              }
                                            },
                                          )
                                        ],
                                      ),
                                      const Divider(),
                                    ],
                                  ),
                                ),
                              );
                            },
                          ),
                          InkWell(
                            onTap: () {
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
                                                              CityModel cityModel = CityModel();
                                                              cityModel.name = placeDetailsModel.result!.formattedAddress;
                                                              cityModel.geometry = Geometry(location: Location.fromJson(result.geometry!.location.toJson()));
                                                              cityModel.placeId = result.placeId;
                                                              controller.cityList.add(cityModel);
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
                            child: Padding(
                              padding: const EdgeInsets.symmetric(vertical: 10),
                              child: TranslatedText(
                                "Add City",
                                textAlign: TextAlign.start,
                                style: TextStyle(color: themeChange.getThem() ? AppThemeData.primary300 : AppThemeData.primary300, fontFamily: AppThemeData.bold, fontSize: 14),
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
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
                  controller.wayPointFilter();
                  Get.to(const StepThreeStopOverDetailsScreen());
                },
              ),
            ));
      },
    );
  }
}
