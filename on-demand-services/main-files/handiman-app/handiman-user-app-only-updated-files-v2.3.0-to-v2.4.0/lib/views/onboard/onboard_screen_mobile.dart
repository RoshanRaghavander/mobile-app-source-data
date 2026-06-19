import 'package:carousel_slider/carousel_slider.dart';
import '../../backend/local_storage/local_storage.dart';
import '/backend/utils/custom_loading_api.dart';
import '/controller/basic_settings/basic_settings_controller.dart';

import '../../controller/onboard/onboard_controller.dart';

import '../../routes/routes.dart';
import '../../utils/basic_screen_imports.dart';
import '../../widgets/logo/logo_widget.dart';
import '/widgets/text_labels/title_heading5_widget.dart';

class OnBoardScreenMobile extends StatelessWidget {
  OnBoardScreenMobile({super.key});

  final controller = Get.put(OnBoardScreenController());
  final basicSettingsController = Get.find<BasicSettingsController>();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Obx(() => basicSettingsController.isLoading
          ? const CustomLoadingAPI()
          : _bodyWidget(context)),
    );
  }

  SafeArea _bodyWidget(BuildContext context) {
    var data = basicSettingsController.appSettingsModel.data.appSettings.user.onboardScreen;
    var imagePath =
        "${Get.find<BasicSettingsController>().baseUrl.value}${basicSettingsController.appSettingsModel.data.imagePath}";
    return SafeArea(
      child: SingleChildScrollView(
        child: Stack(
          children: [
            CarouselSlider.builder(
              itemCount: data.length,
              options: CarouselOptions(
                height: MediaQuery.of(context).size.height,
                viewportFraction: 1.0,
                enableInfiniteScroll: false,
                enlargeFactor: 0.0,
                onPageChanged: (index, _) {
                  controller.selectedPageIndex.value = index;
                },
              ),
              carouselController: controller.pageController,
              itemBuilder: (context, index, i) {
                var data = basicSettingsController.appSettingsModel.data
                    .appSettings.user.onboardScreen[controller.selectedPageIndex.value];
                return Container(
                  width: MediaQuery.sizeOf(context).width,
                  height: MediaQuery.sizeOf(context).height,
                  decoration: BoxDecoration(
                    image: DecorationImage(
                      fit: BoxFit.fitHeight,
                      image: NetworkImage(
                        "$imagePath/${data.image}",
                      ),
                    ),
                  ),
                );
              },
            ),
            Column(
              children: [
                verticalSpace(Dimensions.heightSize * 6.5),
                const LogoWidget(
                  scale: 5,
                ),
                verticalSpace(Dimensions.heightSize * 3.33),
                verticalSpace(Dimensions.heightSize * 22.5),
                _dotContainerWidget(context),
                verticalSpace(Dimensions.heightSize * 2.33),
                Obx(
                  () => TitleHeading1Widget(
                    padding: EdgeInsets.symmetric(
                        horizontal: Dimensions.paddingSize * 2.1),
                    text: data[controller.selectedPageIndex.value].title,
                    textAlign: TextAlign.center,
                    fontSize: Dimensions.headingTextSize2 + 2,
                    fontWeight: FontWeight.bold,
                  ),
                ),
                verticalSpace(Dimensions.heightSize * 0.33),
                Obx(
                  () => TitleHeading4Widget(
                    padding: EdgeInsets.symmetric(
                        horizontal: Dimensions.paddingSize * 1.4),
                    text: data[controller.selectedPageIndex.value].subTitle,
                    opacity: .70,
                    textAlign: TextAlign.center,
                    fontSize: Dimensions.headingTextSize5,
                    fontWeight: FontWeight.normal,
                  ),
                ),
                verticalSpace(Dimensions.heightSize * 2.33),
                Padding(
                  padding: EdgeInsets.symmetric(
                      horizontal: Dimensions.widthSize * 2),
                  child: PrimaryButton(
                    title: controller.selectedPageIndex.value == 2
                        ? Strings.getStarted
                        : Strings.next,
                    onPressed: () {
                      if (controller.selectedPageIndex.value < 2) {
                        controller.selectedPageIndex.value++;
                      } else {
                        LocalStorage.saveOnboardDoneOrNot(isOnBoardDone: true);
                        Get.offAllNamed(Routes.bottomNavBarScreen);
                      }
                    },
                    borderColor: Theme.of(context).primaryColor,
                    buttonColor: Theme.of(context).primaryColor,
                  ),
                ),
                verticalSpace(Dimensions.heightSize * 2),
                if (controller.selectedPageIndex.value == 2)
                  Container()
                else
                  GestureDetector(
                    onTap: () {
                      LocalStorage.saveOnboardDoneOrNot(isOnBoardDone: true);
                      Get.offAllNamed(Routes.bottomNavBarScreen);
                    },
                    child: const TitleHeading5Widget(
                      text: Strings.skip,
                      fontWeight: FontWeight.w500,
                      color: CustomColor.secondaryLightTextColor,
                    ),
                  )
              ],
            ),
          ],
        ),
      ),
    );
  }

  Row _dotContainerWidget(BuildContext context) {
    var data = basicSettingsController.appSettingsModel.data.appSettings.user.onboardScreen;
    return Row(
      mainAxisAlignment: mainCenter,
      children: [
        Obx(
          () => Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: List.generate(
              data.length,
              (index) => AnimatedContainer(
                duration: const Duration(milliseconds: 200),
                margin: EdgeInsets.only(
                    right: Dimensions.marginSizeHorizontal * 0.2),
                height: Dimensions.heightSize * .3,
                width: index == controller.selectedPageIndex.value
                    ? Dimensions.widthSize
                    : Dimensions.widthSize * .7,
                decoration: BoxDecoration(
                  color: index == controller.selectedPageIndex.value
                      ? CustomColor.primaryLightColor
                      : CustomColor.primaryLightColor.withValues(alpha:0.5),
                  borderRadius: BorderRadius.circular(Dimensions.radius),
                ),
              ),
            ),
          ),
        ),
      ],
    );
  }
}
