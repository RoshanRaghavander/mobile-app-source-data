import 'package:flutter/material.dart';
import 'package:flutter_animate/flutter_animate.dart';
import 'package:get/get.dart';
import 'package:ovoride_driver/core/helper/string_format_helper.dart';
import 'package:ovoride_driver/core/route/route.dart';
import 'package:ovoride_driver/core/utils/dimensions.dart';
import 'package:ovoride_driver/core/utils/my_color.dart';
import 'package:ovoride_driver/core/utils/my_strings.dart';
import 'package:ovoride_driver/core/utils/style.dart';
import 'package:ovoride_driver/data/controller/dashboard/dashboard_controller.dart';
import 'package:ovoride_driver/presentation/components/bottom-sheet/custom_bottom_sheet.dart';
import 'package:ovoride_driver/presentation/components/divider/custom_spacer.dart';
import 'package:ovoride_driver/presentation/components/no_data.dart';
import 'package:ovoride_driver/presentation/components/shimmer/ride_shimmer.dart';
import 'package:ovoride_driver/presentation/screens/dashboard/widgets/driver_kyc_warning_section.dart';
import 'package:ovoride_driver/presentation/screens/dashboard/widgets/vahicle_kyc_warning_section.dart';
import 'package:ovoride_driver/presentation/screens/rides/home_screen/widget/always_location_permission_checker.dart';
import 'package:ovoride_driver/presentation/screens/rides/home_screen/widget/new_ride_card.dart';
import 'package:ovoride_driver/presentation/screens/rides/home_screen/widget/offer_bid_bottom_sheet.dart';
import 'online_status_widget.dart';

class HomeRideListBody extends StatelessWidget {
  final DashBoardController controller;
  final ScrollController scrollController;
  final double refreshEdgeOffset;

  const HomeRideListBody({
    super.key,
    required this.controller,
    required this.scrollController,
    this.refreshEdgeOffset = 80,
  });

  @override
  Widget build(BuildContext context) {
    return RefreshIndicator(
      edgeOffset: refreshEdgeOffset,
      backgroundColor: MyColor.colorWhite,
      color: MyColor.primaryColor,
      triggerMode: RefreshIndicatorTriggerMode.onEdge,
      onRefresh: () async {
        controller.initialData(shouldLoad: true);
      },
      child: CustomScrollView(
        physics: const ClampingScrollPhysics(
          parent: AlwaysScrollableScrollPhysics(),
        ),
        controller: scrollController,
        slivers: <Widget>[
          SliverToBoxAdapter(
            child: Padding(
              padding: const EdgeInsets.only(top: 45, left: Dimensions.space16, right: Dimensions.space16),
              child: OnlineStatusWidget(controller: controller),
            ),
          ),
          SliverToBoxAdapter(
            child: Column(
              children: [
                SizedBox(height: 10),
                DriverKYCWarningSection(),
                SizedBox(height: 2),
                VehicleKYCWarningSection(),
                SizedBox(height: 2),
                AlwaysLocationPermissionChecker(),
              ],
            ),
          ),
          if (controller.isLoading == false) ...[
            if (controller.runningRide != null) ...[
              SliverToBoxAdapter(
                child: Container(
                  margin: const EdgeInsets.symmetric(
                    horizontal: Dimensions.space10,
                  ),
                  padding: const EdgeInsets.only(bottom: 5),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const SizedBox(height: 10),
                      Text(
                        MyStrings.runningRide.tr,
                        style: semiBoldLarge.copyWith(
                          color: MyColor.primaryColor,
                          fontSize: 16,
                        ),
                      ),
                      const SizedBox(height: 10),
                      NewRideCardWidget(
                        isActive: true,
                        ride: controller.runningRide!,
                        currency: controller.currencySym,
                        driverImagePath: '${controller.userImagePath}/${controller.runningRide?.user?.avatar}',
                        press: () {
                          final ride = controller.runningRide!;
                          Get.toNamed(
                            RouteHelper.rideDetailsScreen,
                            arguments: ride.id,
                          );
                        },
                      )
                          .animate(
                            onPlay: (controller) => controller.repeat(),
                          )
                          .shakeX(
                            duration: 1000.ms,
                            delay: 4000.ms,
                            curve: Curves.easeInOut,
                            hz: 4,
                          ),
                      spaceDown(Dimensions.space10),
                      if (controller.rideList.isNotEmpty) ...[
                        Text(
                          MyStrings.newRide.tr,
                          style: regularDefault.copyWith(
                            color: MyColor.colorBlack,
                            fontSize: 18,
                          ),
                        ),
                        spaceDown(Dimensions.space10),
                      ],
                    ],
                  ),
                ),
              ),
            ],
          ],
          if (controller.isLoading) ...[
            SliverToBoxAdapter(
              child: Padding(
                padding: const EdgeInsets.symmetric(
                  horizontal: Dimensions.space16,
                ),
                child: Column(
                  children: List.generate(
                    10,
                    (index) => const Padding(
                      padding: EdgeInsets.only(
                        bottom: Dimensions.space10,
                      ),
                      child: RideShimmer(),
                    ),
                  ),
                ),
              ),
            ),
          ] else if (controller.isLoading == false && controller.rideList.isEmpty && controller.runningRide == null) ...[
            SliverToBoxAdapter(
              child: NoDataWidget(
                text: MyStrings.noRideFoundInYourArea.tr,
                isRide: true,
                margin: controller.runningRide?.id != "-1" ? 5 : 8,
              ),
            ),
          ] else ...[
            SliverList.separated(
              itemCount: controller.rideList.length + 1,
              itemBuilder: (context, index) {
                if (controller.rideList.length == index) {
                  return controller.hasNext()
                      ? SizedBox(
                          width: MediaQuery.of(context).size.width,
                          child: const Padding(
                            padding: EdgeInsets.symmetric(
                              horizontal: Dimensions.space16,
                            ),
                            child: RideShimmer(),
                          ),
                        )
                      : const SizedBox.shrink();
                }
                return Padding(
                  padding: const EdgeInsets.symmetric(
                    horizontal: Dimensions.space16,
                  ),
                  child: NewRideCardWidget(
                    isActive: true,
                    ride: controller.rideList[index],
                    currency: controller.currencySym,
                    driverImagePath: '${controller.userImagePath}/${controller.rideList[index].user?.avatar}',
                    press: () {
                      final ride = controller.rideList[index];
                      printE(ride.amount);
                      controller.updateMainAmount(
                        StringConverter.formatDouble(
                          ride.amount.toString(),
                        ),
                      );
                      CustomBottomSheet(
                        child: OfferBidBottomSheet(ride: ride),
                      ).customBottomSheet(context);
                    },
                  ),
                );
              },
              separatorBuilder: (BuildContext context, int index) {
                return spaceDown(Dimensions.space10);
              },
            ),
            SliverToBoxAdapter(child: spaceDown(Dimensions.space100)),
          ],
        ],
      ),
    );
  }
}
