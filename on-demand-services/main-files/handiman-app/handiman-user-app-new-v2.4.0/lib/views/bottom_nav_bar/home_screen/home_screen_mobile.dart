import 'package:cached_network_image/cached_network_image.dart';
import 'package:handiman/widgets/no_data_found/no_data_found_widget.dart';
import 'package:shimmer/shimmer.dart';

import '../../../controller/basic_settings/basic_settings_controller.dart';
import '/backend/utils/custom_loading_api.dart';
import '/controller/bottom_nav_bar/home_controller.dart';
import '/controller/bottom_nav_bar/services_controller.dart';
import '../../../controller/bottom_nav_bar/navigation_controller.dart';
import '../../../utils/basic_screen_imports.dart';
import '../../../widgets/dashboard/service_item_widget.dart';
import '../../../widgets/dashboard/team_mates_item_widget.dart';
import '../../../widgets/dashboard/trending_item_widget.dart';

class HomeScreenMobile extends StatelessWidget {
  HomeScreenMobile({super.key});

  final controller = Get.find<HomeController>();
  final serviceController = Get.find<ServicesController>();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Obx(
        () =>
            controller.isHomeLoading ||
                controller.isSearchLoading ||
                serviceController.isServiceLoading
            ? const CustomLoadingAPI()
            : _bodyWidget(context),
      ),
    );
  }

  RefreshIndicator _bodyWidget(BuildContext context) {
    return RefreshIndicator(
      onRefresh: () async {
        controller.homeGetProcess("en");
      },
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        child: Padding(
          padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
          child: Column(
            crossAxisAlignment: crossStart,
            children: [
              verticalSpace(Dimensions.heightSize * 1.33),
              _sliderWidget(context),
              verticalSpace(Dimensions.heightSize * 1.33),
              _servicesWidget(context),
              verticalSpace(Dimensions.heightSize * 1.33),
              _textWidget(context, Strings.trendingServices),
              verticalSpace(Dimensions.heightSize),
              _trendingServicesWidget(context),
              verticalSpace(Dimensions.heightSize * 1.33),
              _textWidget(context, Strings.ourTeammates),
              verticalSpace(Dimensions.heightSize),
              _teamMatesWidget(context),
              verticalSpace(Dimensions.heightSize * 5),
            ],
          ),
        ),
      ),
    );
  }

  //slider widget
  CachedNetworkImage _sliderWidget(BuildContext context) {
    var image = controller.homeModel.data.bannerSection.value.image;
    var imagePath =
        "${Get.find<BasicSettingsController>().baseUrl.value}${controller.homeModel.data.siteSection}";
    return CachedNetworkImage(
      imageUrl: "$imagePath/$image",
      width: MediaQuery.of(context).size.width,
      height: MediaQuery.sizeOf(context).height * 0.25,
      fit: BoxFit.cover,
      imageBuilder: (context, imageProvider) {
        return Container(
          height: 110.h,
          width: MediaQuery.sizeOf(context).width * 0.48,
          decoration: BoxDecoration(
            borderRadius: BorderRadius.all(Radius.circular(Dimensions.radius)),
            image: DecorationImage(image: imageProvider, fit: BoxFit.cover),
          ),
        );
      },
      placeholder: (context, url) {
        return Shimmer.fromColors(
          baseColor: CustomColor.primaryLightColor,
          highlightColor: CustomColor.primaryLightColor.withValues(alpha: 0.3),
          child: Container(
            height: 110.h,
            width: MediaQuery.sizeOf(context).width * 0.48,
            decoration: BoxDecoration(
              color: CustomColor.primaryLightColor,
              borderRadius: BorderRadius.all(
                Radius.circular(Dimensions.radius),
              ),
            ),
          ),
        );
      },
    );
  }

  Obx _servicesWidget(BuildContext context) {
    var data = controller.homeModel.data.categories;
    var imagePath =
        "${Get.find<BasicSettingsController>().baseUrl.value}${controller.homeModel.data.categoryImagePath}";

    return Obx(
      () => serviceController.isServiceLoading
          ? const CustomLoadingAPI()
          : SizedBox(
              height: 90.h,
              width: MediaQuery.sizeOf(context).width,
              child: data.isEmpty
                  ? const NoDataFoundWidget()
                  : ListView.builder(
                      itemCount: data.length,
                      shrinkWrap: true,
                      scrollDirection: Axis.horizontal,
                      itemBuilder: (context, index) => ServiceItemWidget(
                        imagePath: "$imagePath/${data[index].image}",
                        onTap: () {
                          serviceController.selectIndex.value = index;
                          Get.find<NavigationController>().selectedIndex.value =
                              1;
                        },
                        text: data[index].name,
                        color: CustomColor.primaryInputTextFieldColor,
                        color1: CustomColor.primaryLightTextColor,
                        color2: CustomColor.secondaryLightTextColor,
                      ),
                    ),
            ),
    );
  }

  TitleHeading3Widget _textWidget(BuildContext context, String text) {
    return TitleHeading3Widget(text: text);
  }

  SizedBox _trendingServicesWidget(BuildContext context) {
    bool isTablet() {
      return MediaQuery.sizeOf(context).shortestSide >= 650;
    }

    var data = controller.homeModel.data.trendingService;

    var currencyCode = controller.homeModel.data.currencyCode;
    var imagePath =
        "${Get.find<BasicSettingsController>().baseUrl.value}${controller.homeModel.data.serviceImagePath}";
    return SizedBox(
      height: isTablet()
          ? MediaQuery.sizeOf(context).height * 0.275
          : MediaQuery.sizeOf(context).height * 0.24,
      width: MediaQuery.sizeOf(context).width,
      child: data.isEmpty
          ? const NoDataFoundWidget()
          : ListView.builder(
              itemCount: data.length,
              shrinkWrap: true,
              scrollDirection: Axis.horizontal,
              itemBuilder: (context, index) {
                debugPrint(data[index].id.toString());
                int keyIndex = serviceController.serviceItemMap.indexWhere(
                  (map) => map.keys.first == data[index].id,
                );
                return TrendingItemWidget(
                  onTap: () {
                    serviceController.keyIndexServiceItem.value = keyIndex;
                    serviceController.serviceDetailsGetProcess(
                      data[index].id.toString(),
                    );
                  },
                  imagePath: "$imagePath/${data[index].thumbnail}",
                  title: data[index].serviceName,
                  subtitle: data[index].item,
                  price: "${data[index].price} $currencyCode ",
                );
              },
            ),
    );
  }

  Widget _teamMatesWidget(BuildContext context) {
    var data = controller.homeModel.data.itemsData;
    var imagePath =
        "${Get.find<BasicSettingsController>().baseUrl.value}${controller.homeModel.data.siteSection}";
    return data.isEmpty
        ? const NoDataFoundWidget()
        : SizedBox(
            height: MediaQuery.sizeOf(context).height * 0.25,
            width: MediaQuery.sizeOf(context).width,
            child: ListView.builder(
              itemCount: data.length,
              shrinkWrap: true,
              scrollDirection: Axis.horizontal,
              itemBuilder: (context, index) => TeamMatesItemWidget(
                image: "$imagePath/${data[index].image}",
                name: data[index].name,
                occupation: data[index].teamTitle,
              ),
            ),
          );
  }
}
