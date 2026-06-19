// ignore_for_file: unused_element, deprecated_member_use

import '../../backend/local_storage/local_storage.dart';
import '/widgets/logo/logo_widget.dart';

import '/widgets/drawer/drawer_widget.dart';
import 'package:material_symbols_icons/symbols.dart';

import '../../controller/bottom_nav_bar/navigation_controller.dart';
import '../../routes/routes.dart';
import '../../utils/basic_screen_imports.dart';
import 'login_required_dialog.dart';

class NavigationMobileScreenLayout extends StatelessWidget {
  NavigationMobileScreenLayout({
    super.key,
    required this.controller,
  });

  final NavigationController controller;
  final GlobalKey<ScaffoldState> _key = GlobalKey();
  final Color primaryColor = Get.isDarkMode
      ? CustomColor.primaryDarkColor
      : CustomColor.primaryLightColor;

  @override
  Widget build(BuildContext context) {
    return Obx(
      () => Scaffold(
        extendBody: true,
        key: _key,
        drawer: DrawerWidget(),
        appBar: _appBarWidget(context),
        bottomNavigationBar: buildBottomNavigationMenu(context),
        body: _bodyWidget(context),
      ),
    );
  }

  Obx _bodyWidget(BuildContext context) {
    return Obx(() => controller.page[controller.selectedIndex.value]);
  }

  Container buildBottomNavigationMenu(BuildContext context) {
    return Container(
      height: Dimensions.heightSize * 5.2,
      width: MediaQuery.of(context).size.width,
      decoration: ShapeDecoration(
        color: primaryColor,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.only(
            topLeft: Radius.circular(Dimensions.radius * 2),
            topRight: Radius.circular(Dimensions.radius * 2),
          ),
        ),
        shadows: [
          BoxShadow(
            color: const Color(0x19000000), // fixed color
            blurRadius: Dimensions.radius,
            offset: const Offset(0, -4),
            spreadRadius: 0,
          )
        ],
      ),
      child: BottomAppBar(
        elevation: 0,
        notchMargin: 7,
        color: Colors.transparent,
        child: Container(
          margin: const EdgeInsets.symmetric(horizontal: 5),
          child: Padding(
            padding: EdgeInsets.symmetric(
              horizontal: Dimensions.widthSize * 0.25,
            ),
            child: Row(
              mainAxisSize: MainAxisSize.max,
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: <Widget>[
                bottomItemWidget(context,
                    icon: Symbols.other_houses, label: Strings.home, page: 0),
                bottomItemWidget(context,
                    icon: Symbols.settings, label: Strings.services, page: 1),
                bottomItemWidget(context,
                    icon: Symbols.package_2,
                    label: Strings.pickup,
                    showDialog: !LocalStorage.isLoggedIn(),
                    page: 2),
                bottomItemWidget(context,
                    icon: Symbols.local_shipping,
                    label: Strings.delivery,
                    showDialog: !LocalStorage.isLoggedIn(),
                    page: 3),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Obx bottomItemWidget(BuildContext context,
      {required IconData icon,
      required String label,
      required int page,
      bool showDialog = false}) {
    return Obx(
      () => InkWell(
        splashColor: Colors.transparent,
        hoverColor: Colors.transparent,
        highlightColor: Colors.transparent,
        onTap: () {
          if(showDialog){
            loginRequiredDialog(context);
          }
          else {
            controller.selectedIndex.value = page;
          }
        },
        child: Container(
          alignment: Alignment.center,
          height: Dimensions.heightSize * 3,
          width: controller.selectedIndex.value == page
              ? Dimensions.heightSize * 8
              : Dimensions.heightSize * 3.5,
          child: _buildRow(context, icon, label, page),
        ),
      ),
    );
  }

  Container _buildRow(BuildContext context, var icon, label, page) {
    bool isTablet() {
      return MediaQuery.sizeOf(context).shortestSide >= 650;
    }

    return Container(
      height: 40.h,
      decoration: BoxDecoration(
        color: controller.selectedIndex.value == page
            ? CustomColor.whiteColor
            : Colors.transparent,
        borderRadius: BorderRadius.all(
          Radius.circular(Dimensions.radius * 2),
        ),
      ),
      child: Row(
        mainAxisAlignment: mainCenter,
        children: [
          Icon(
            icon,
            color: controller.selectedIndex.value == page
                ? CustomColor.primaryLightColor
                : CustomColor.whiteColor,
            size: controller.selectedIndex.value == page
                ? Dimensions.heightSize * 1.66
                : Dimensions.heightSize * 1.66,
          ),
          horizontalSpace(Dimensions.widthSize * 0.5),
          Visibility(
            visible: controller.selectedIndex.value == page,
            child: TitleHeading4Widget(
              text: label,
              fontSize: isTablet() ? Dimensions.headingTextSize6 : null,
              fontWeight: FontWeight.w500,
              color: Theme.of(context).primaryColor,
            ),
          )
        ],
      ),
    );
  }

  dynamic _appBarWidget(BuildContext context) {
    return controller.selectedIndex.value == 0
        ? _homeAppBarWidget(context)
        : _marketplaceAppBarWidget(context);
  }

  AppBar _homeAppBarWidget(BuildContext context) {
    bool isTablet() {
      return MediaQuery.sizeOf(context).shortestSide >= 650;
    }

    return AppBar(
      elevation: 0,
      scrolledUnderElevation: 0,
      automaticallyImplyLeading: false,
      leading: GestureDetector(
        onTap: () {
          _key.currentState!.openDrawer(); // <-- Opens drawer
        },
        child: Icon(
          Symbols.widgets,
          size: isTablet() ? Dimensions.heightSize * 1.75 : null,
        ),
      ),
      title: LogoWidget(
        scale: isTablet() ? 4 : 5,
      ),
      centerTitle: true,
      actions: [
        GestureDetector(
          onTap: () {
            if(LocalStorage.isLoggedIn()) {
              Get.toNamed(Routes.cartScreen);
            }else{
              loginRequiredDialog(context);
            }
          },
          child: Padding(
            padding: EdgeInsets.symmetric(
              horizontal: Dimensions.marginSizeHorizontal * 0.5,
            ),
            child: Icon(
              Symbols.shopping_cart,
              size: isTablet() ? Dimensions.heightSize * 1.75 : null,
            ),
          ),
        ),
      ],
    );
  }

  AppBar _marketplaceAppBarWidget(BuildContext context) {
    bool isTablet() {
      return MediaQuery.sizeOf(context).shortestSide >= 650;
    }

    return AppBar(
      elevation: 0,
      scrolledUnderElevation: 0,
      automaticallyImplyLeading: false,
      title: TitleHeading2Widget(
        text: _titleWidget(
          controller.selectedIndex.value,
        ),
        fontSize: isTablet()
            ? Dimensions.headingTextSize3
            : Dimensions.headingTextSize2,
      ),
      centerTitle: true,
    );
  }

  String _titleWidget(int index) {
    switch (index) {
      case 0:
        return Strings.profile;
      case 1:
        return Strings.services;
      case 2:
        return Strings.pickup;
      case 3:
        return Strings.delivery;
      default:
      return '';
    }
  }

}

// class CustomTrackShape extends RoundedRectSliderTrackShape {
//   @override
//   Rect getPreferredRect({
//     required RenderBox parentBox,
//     Offset offset = Offset.zero,
//     required SliderThemeData sliderTheme,
//     bool isEnabled = false,
//     bool isDiscrete = false,
//   }) {
//     final trackHeight = sliderTheme.trackHeight;
//     final trackLeft = offset.dx + 5;
//     final trackTop = offset.dy + (parentBox.size.height - trackHeight!) / 2;
//     final trackWidth = parentBox.size.width;
//     return Rect.fromLTWH(trackLeft, trackTop, trackWidth, trackHeight);
//   }
// }
//
// _filterProcessWidget(BuildContext context) {
//   return Visibility(
//     visible: controller.selectedIndex.value == 1,
//     child: InkWell(
//       highlightColor: Colors.transparent,
//       splashColor: Colors.transparent,
//       onTap: () {
//         _showFilterDialog(context);
//       },
//       child: Container(
//         margin:
//         EdgeInsets.symmetric(horizontal: Dimensions.marginSizeHorizontal),
//         padding: EdgeInsets.symmetric(
//           vertical: Dimensions.paddingSize * 0.3,
//           horizontal: Dimensions.paddingSize * 0.25,
//         ),
//         decoration: ShapeDecoration(
//           color: Theme.of(context).primaryColor,
//           shape: RoundedRectangleBorder(
//             borderRadius: BorderRadius.circular(Dimensions.radius * 0.5),
//           ),
//         ),
//         child: CustomImageWidget(
//           path: "Assets.icon.menu",
//           height: Dimensions.heightSize * 0.6,
//         ),
//       ),
//     ),
//   );
// }
//
// _showFilterDialog(BuildContext context) {
//   Get.dialog(
//     BackdropFilter(
//       filter: ImageFilter.blur(
//         sigmaX: 6,
//         sigmaY: 6,
//       ),
//       child: Dialog(
//         insetPadding: EdgeInsets.symmetric(
//           horizontal: Dimensions.marginSizeHorizontal * 2.5,
//           vertical: Dimensions.marginSizeVertical * 0.6,
//         ),
//         alignment: Alignment.topRight,
//         surfaceTintColor: Theme.of(context).colorScheme.background,
//         backgroundColor: Theme.of(context).colorScheme.background,
//         shape: RoundedRectangleBorder(
//           borderRadius: BorderRadius.circular(Dimensions.radius),
//         ),
//         child: Padding(
//           padding: EdgeInsets.all(Dimensions.paddingSize),
//           child: Column(
//             mainAxisSize: mainMin,
//             crossAxisAlignment: crossStart,
//             children: [
//               Row(
//                 mainAxisAlignment: mainSpaceBet,
//                 children: [
//                   Row(
//                     children: [
//                       InkWell(
//                         onTap: () {
//                           // Get.back();
//                           Get.close(1);
//                         },
//                         child:
//                         const CustomImageWidget(path: "Assets.icon.back"),
//                       ),
//                       horizontalSpace(Dimensions.widthSize),
//                       const TitleHeading4Widget(
//                         text: "Strings.filters",
//                         fontWeight: FontWeight.w500,
//                         opacity: 0.30,
//                       ),
//                     ],
//                   ),
//                   InkWell(
//                     onTap: () {
//                       // marketplaceController.onResetFilterValue();
//                     },
//                     child: TitleHeading4Widget(
//                       text: "Strings.reset",
//                       fontSize: Dimensions.headingTextSize6,
//                       opacity: 0.30,
//                       fontWeight: FontWeight.w500,
//                     ),
//                   ),
//                 ],
//               ),
//               Divider(
//                 thickness: 2,
//                 color: Get.isDarkMode
//                     ? CustomColor.whiteColor.withValues(alpha:0.10)
//                     : CustomColor.blackColor.withValues(alpha:0.10),
//               ),
//               // CurrencyDropDown(isDialogField: true),
//               verticalSpace(Dimensions.heightSize * 0.5),
//               const TitleHeading4Widget(
//                 text: "Strings.selectAmount",
//                 fontWeight: FontWeight.w500,
//                 opacity: 0.30,
//               ),
//               Obx(
//                     () => SizedBox(
//                   height: Dimensions.heightSize * 1.7,
//                   child: SliderTheme(
//                     data: SliderThemeData(
//                       thumbShape: RoundSliderThumbShape(
//                           enabledThumbRadius: Dimensions.radius * 0.8),
//                       trackShape: CustomTrackShape(),
//                     ),
//                     child: Slider(
//                       value: 0.4,
//                       // value: marketplaceController.amount.value,
//                       onChanged: (newValue) {
//                         // marketplaceController.amount.value = newValue;
//                       },
//                       min: 0,
//                       max: 100,
//                       thumbColor: Theme.of(context).primaryColor,
//                       activeColor: Theme.of(context).primaryColor,
//                       inactiveColor:
//                       Theme.of(context).scaffoldBackgroundColor,
//                     ),
//                   ),
//                 ),
//               ),
//               Obx(
//                     () => TitleHeading4Widget(
//                   text:
//                   "marketplaceController.amount.value.toStringAsFixed(2)",
//                   fontSize: Dimensions.headingTextSize6,
//                   opacity: 0.30,
//                   fontWeight: FontWeight.w500,
//                 ),
//               ),
//               verticalSpace(Dimensions.heightSize),
//               const TitleHeading4Widget(
//                 text: "Strings.selectRate",
//                 fontWeight: FontWeight.w500,
//                 opacity: 0.30,
//               ),
//               Obx(
//                     () => SizedBox(
//                   height: Dimensions.heightSize * 1.7,
//                   width: double.infinity,
//                   child: SliderTheme(
//                     data: SliderThemeData(
//                       thumbShape: RoundSliderThumbShape(
//                           enabledThumbRadius: Dimensions.radius * 0.8),
//                       trackShape: CustomTrackShape(),
//                     ),
//                     child: Slider(
//                       value: 0.33,
//                       onChanged: (newValue) {
//                         // marketplaceController.rate.value = newValue;
//                       },
//                       min: 0,
//                       max: 100,
//                       thumbColor: Theme.of(context).primaryColor,
//                       activeColor: Theme.of(context).primaryColor,
//                       inactiveColor:
//                       Theme.of(context).scaffoldBackgroundColor,
//                     ),
//                   ),
//                 ),
//               ),
//               Obx(
//                     () => TitleHeading4Widget(
//                   text: "marketplaceController.rate.value.toStringAsFixed(2)",
//                   fontSize: Dimensions.headingTextSize6,
//                   opacity: 0.30,
//                   fontWeight: FontWeight.w500,
//                 ),
//               ),
//               verticalSpace(Dimensions.heightSize * 1.4),
//               PrimaryButton(
//                 height: Dimensions.buttonHeight * 0.6,
//                 title: "Strings.search",
//                 onPressed: () {
//                   Get.close(1);
//                   // marketplaceController.isFilter.value = true;
//                   // marketplaceController.marketplaceInfoGetProcessApi();
//                 },
//                 borderColor: CustomColor.primaryLightColor,
//                 buttonColor: CustomColor.primaryLightColor,
//               )
//             ],
//           ),
//         ),
//       ),
//     ),
//   );
// }
