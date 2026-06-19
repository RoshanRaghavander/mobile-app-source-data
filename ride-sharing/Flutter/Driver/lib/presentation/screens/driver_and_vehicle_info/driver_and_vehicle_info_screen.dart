import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:ovoride_driver/core/utils/dimensions.dart';
import 'package:ovoride_driver/core/utils/my_color.dart';
import 'package:ovoride_driver/core/utils/my_images.dart';
import 'package:ovoride_driver/core/utils/my_strings.dart';
import 'package:ovoride_driver/core/utils/style.dart';
import 'package:ovoride_driver/data/controller/driver_and_vehicle_info/driver_and_vehicle_info_controller.dart';
import 'package:ovoride_driver/data/repo/driver_and_vehicle_info/driver_and_vehicle_info_repo.dart';
import 'package:ovoride_driver/presentation/components/app-bar/custom_appbar.dart';
import 'package:ovoride_driver/presentation/components/custom_loader/custom_loader.dart';
import 'package:ovoride_driver/presentation/components/image/custom_svg_picture.dart';
import 'package:ovoride_driver/presentation/screens/driver_and_vehicle_info/widget/current_zone_section.dart';
import 'package:ovoride_driver/presentation/screens/driver_and_vehicle_info/widget/driver_info_section.dart';
import 'package:ovoride_driver/presentation/screens/driver_and_vehicle_info/widget/vehicle_info_section.dart';

class DriverAndVehicleInfoScreen extends StatefulWidget {
  const DriverAndVehicleInfoScreen({super.key});

  @override
  State<DriverAndVehicleInfoScreen> createState() => _DriverAndVehicleInfoScreenState();
}

class _DriverAndVehicleInfoScreenState extends State<DriverAndVehicleInfoScreen> {
  @override
  void initState() {
    Get.put(DriverAndVehicleInfoRepo(apiClient: Get.find()));
    final controller = Get.put(DriverAndVehicleInfoController(repo: Get.find()));
    super.initState();

    WidgetsBinding.instance.addPostFrameCallback((_) {
      controller.loadDriverAndVehicleInfo();
    });
  }

  @override
  Widget build(BuildContext context) {
    return GetBuilder<DriverAndVehicleInfoController>(
      builder: (controller) {
        final bool hasDriverData = controller.driverInfoList.any(
          (item) => item.value != null && item.value!.isNotEmpty,
        );
        final bool hasVehicleData = controller.pendingVehicleData != null ||
            controller.vehicleInfoList.any(
              (item) => item.value != null && item.value!.isNotEmpty,
            );
        final bool hasZoneData = controller.zone.trim().isNotEmpty;
        final bool hasAnyData = hasDriverData || hasVehicleData || hasZoneData;

        return DefaultTabController(
          length: 3,
          child: Scaffold(
            appBar: CustomAppBar(
              isShowBackBtn: true,
              title: MyStrings.driverAndVehicleInfo.tr,
            ),
            body: controller.isLoading
                ? const Padding(
                    padding: EdgeInsets.all(Dimensions.space16),
                    child: CustomLoader(isFullScreen: true),
                  )
                : !hasAnyData
                    ? const _EmptyTabSection()
                    : Column(
                        children: [
                          Container(
                            margin: const EdgeInsets.fromLTRB(
                              Dimensions.space16,
                              Dimensions.space16,
                              Dimensions.space16,
                              0,
                            ),
                            padding: const EdgeInsets.all(Dimensions.space4),
                            decoration: BoxDecoration(
                              color: MyColor.colorWhite,
                              borderRadius: BorderRadius.circular(
                                Dimensions.space12,
                              ),
                              boxShadow: [
                                BoxShadow(
                                  color: MyColor.colorBlack.withValues(
                                    alpha: 0.08,
                                  ),
                                  blurRadius: 12,
                                  offset: const Offset(0, 6),
                                ),
                              ],
                            ),
                            child: ClipRRect(
                              borderRadius: BorderRadius.circular(
                                Dimensions.space10,
                              ),
                              child: TabBar(
                                dividerColor: Colors.transparent,
                                indicatorSize: TabBarIndicatorSize.tab,
                                indicator: BoxDecoration(
                                  color: MyColor.primaryColor,
                                  borderRadius: BorderRadius.circular(
                                    Dimensions.space15,
                                  ),
                                ),
                                labelPadding: EdgeInsets.zero,
                                labelColor: MyColor.colorWhite,
                                unselectedLabelColor: MyColor.getHeadingTextColor(),
                                labelStyle: semiBoldDefault.copyWith(
                                  fontSize: 13,
                                ),
                                unselectedLabelStyle: semiBoldDefault.copyWith(
                                  fontSize: 13,
                                ),
                                tabs: [
                                  Tab(
                                    child: Padding(
                                      padding: const EdgeInsets.symmetric(
                                        horizontal: Dimensions.space6,
                                      ),
                                      child: Center(
                                        child: Text(
                                          MyStrings.driverInfo.tr,
                                          maxLines: 1,
                                          textAlign: TextAlign.center,
                                        ),
                                      ),
                                    ),
                                  ),
                                  Tab(
                                    child: Padding(
                                      padding: const EdgeInsets.symmetric(
                                        horizontal: Dimensions.space6,
                                      ),
                                      child: Center(
                                        child: Text(
                                          MyStrings.vehicleInfo.tr,
                                          maxLines: 1,
                                          textAlign: TextAlign.center,
                                        ),
                                      ),
                                    ),
                                  ),
                                  Tab(
                                    child: Padding(
                                      padding: const EdgeInsets.symmetric(
                                        horizontal: Dimensions.space6,
                                      ),
                                      child: Center(
                                        child: Text(
                                          MyStrings.currentZone.tr,
                                          maxLines: 1,
                                          textAlign: TextAlign.center,
                                        ),
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                          Expanded(
                            child: TabBarView(
                              children: [
                                RefreshIndicator(
                                  onRefresh: controller.loadDriverAndVehicleInfo,
                                  child: SingleChildScrollView(
                                    physics: const BouncingScrollPhysics(),
                                    padding: Dimensions.screenPaddingHV,
                                    child: Column(
                                      children: [
                                        if (hasDriverData)
                                          DriverInfoSection(
                                            sectionTitle: MyStrings.driverDocumentVerification,
                                            items: controller.driverInfoList,
                                            filePath: controller.driverFilePath,
                                          )
                                        else
                                          const _EmptyTabSection(isInner: true),
                                        const SizedBox(
                                          height: Dimensions.space20,
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                                RefreshIndicator(
                                  onRefresh: controller.loadDriverAndVehicleInfo,
                                  child: SingleChildScrollView(
                                    physics: const BouncingScrollPhysics(),
                                    padding: Dimensions.screenPaddingHV,
                                    child: Column(
                                      children: [
                                        if (hasVehicleData) const VehicleInfoSection() else const _EmptyTabSection(isInner: true),
                                        const SizedBox(
                                          height: Dimensions.space20,
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                                RefreshIndicator(
                                  onRefresh: controller.loadDriverAndVehicleInfo,
                                  child: SingleChildScrollView(
                                    physics: const BouncingScrollPhysics(),
                                    padding: Dimensions.screenPaddingHV,
                                    child: Column(
                                      children: [
                                        if (hasZoneData)
                                          CurrentZoneSection(
                                            zoneName: controller.zone,
                                          )
                                        else
                                          const _EmptyTabSection(isInner: true),
                                        const SizedBox(
                                          height: Dimensions.space20,
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
          ),
        );
      },
    );
  }
}

class _EmptyTabSection extends StatelessWidget {
  const _EmptyTabSection({this.isInner = false});

  final bool isInner;

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: isInner ? const EdgeInsets.only(top: Dimensions.space40) : Dimensions.screenPaddingHV,
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const CustomSvgPicture(
              image: MyImages.noDataImage,
              height: 120,
              width: 120,
            ),
            const SizedBox(height: Dimensions.space16),
            Text(
              MyStrings.noData.tr,
              style: regularLarge,
              textAlign: TextAlign.center,
            ),
          ],
        ),
      ),
    );
  }
}
