import 'package:carousel_slider/carousel_controller.dart';
import '/utils/basic_screen_imports.dart';

class OnBoardScreenController extends GetxController {
  @override
  void onClose() {
    Get.delete<OnBoardScreenController>();
    super.onClose();
  }

  var selectedPageIndex = 0.obs;
  var pageController = CarouselSliderController();

  // bool get isLastPage => selectedPageIndex.value == onBoardModePages.length - 1;
  //
  // bool get isFirstPage => selectedPageIndex.value == 0;
  //
  // bool get isSecondPage => selectedPageIndex.value == 1;
  //
  // bool get isThirdPage => selectedPageIndex.value == 2;

  // //if it's not last page then go to next page
  // void nextPage() {
  //   if (isLastPage) {
  //   } else {
  //     pageController.nextPage(
  //       duration: 300.milliseconds,
  //       curve: Curves.ease,
  //     );
  //   }
  // }

  // void backPage() {
  //   pageController.previousPage(
  //     duration: 300.milliseconds,
  //     curve: Curves.ease,
  //   );
  // }
  //
  // // navigate to the welcome screen
  // pageNavigate() {}
  //
  // //depend on screen show skip button
  // Widget skipButtonWidget() {
  //   return GestureDetector(
  //     onTap: () {},
  //     child: Obx(
  //       () => CustomTitleHeadingWidget(
  //         text: isLastPage ? "" : Strings.skip,
  //         style: Get.isDarkMode
  //             ? CustomStyle.darkHeading4TextStyle
  //                 .copyWith(fontWeight: FontWeight.bold)
  //             : CustomStyle.lightHeading4TextStyle
  //                 .copyWith(fontWeight: FontWeight.bold),
  //       ),
  //     ),
  //   );
  // }
  //
  // buttonWidget(BuildContext context, controller) {
  //   return InkWell(
  //     onTap: () {
  //       isFirstPage || isSecondPage || isThirdPage
  //           ? nextPage()
  //           : pageNavigate();
  //       if (isThirdPage) {}
  //     },
  //     child: Container(
  //       color: CustomColor.primaryLightColor,
  //       height: MediaQuery.of(context).size.height * .06,
  //       width: MediaQuery.of(context).size.width * .12,
  //     ),
  //   );
  // }
}
