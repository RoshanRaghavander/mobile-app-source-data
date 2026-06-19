import 'dart:ui';

import 'package:flutter_animate/flutter_animate.dart';
import 'package:material_symbols_icons/symbols.dart';

import '../../controller/basic_settings/basic_settings_controller.dart';
import '/backend/services/api_endpoint.dart';
import '/controller/auth/edit_profile/edit_profile_controller.dart';
import '/views/web_payment/webpreview.dart';
import '../../backend/local_storage/local_storage.dart';
import '../../backend/utils/custom_loading_api.dart';
import '../../controller/bottom_nav_bar/navigation_controller.dart';
import '../../custom_assets/assets.gen.dart';
import '../../language/language_drop_down.dart';
import '../../routes/routes.dart';
import '../../utils/basic_widget_imports.dart';
import '../common/custom_container.dart';
import '../logo/logo_widget.dart';

class DrawerWidget extends StatelessWidget {
  DrawerWidget({super.key});

  final controller = Get.find<NavigationController>();
  final profileController = Get.find<EditProfileController>();

  @override
  Widget build(BuildContext context) {
    return Drawer(
      width: MediaQuery.sizeOf(context).width * 0.9,
      child: Container(
        decoration: BoxDecoration(
          color:
              Get.isDarkMode ? CustomColor.blackColor : CustomColor.whiteColor,
          image: DecorationImage(
            image: AssetImage(Assets.background.drawerBg.path),
            fit: BoxFit.contain,
            filterQuality: FilterQuality.high,
          ),
        ),
        child: _allItemListView(context),
      ),
    );
  }

  Widget _appLogoWidget(BuildContext context) {
    return Row(
      children: [
        InkWell(
          onTap: () {
            Get.close(1);
          },
          child: Icon(
            Icons.arrow_back,
            color: Get.isDarkMode
                ? CustomColor.whiteColor
                : CustomColor.blackColor,
          ),
        ),
        horizontalSpace(Dimensions.widthSize * 3),
        const LogoWidget(
          scale: 5,
        ),
      ],
    ).paddingOnly(
      top: Dimensions.heightSize * 0.5,
    );
  }

  Widget buildMenuItem(
    BuildContext context, {
    bool show = true,
    required String title,
    required IconData imagePath,
    required VoidCallback onTap,
    double scaleImage = 1,
  }) {
    return show
        ? Column(
            children: [
              Padding(
                padding: EdgeInsets.symmetric(
                  horizontal: Dimensions.paddingSize,
                ),
                child: ListTile(
                  dense: true,
                  leading: Container(
                    width: 31.w,
                    height: 31.h,
                    decoration: BoxDecoration(
                      color: Theme.of(context).primaryColor,
                      borderRadius:
                          BorderRadius.circular(Dimensions.radius * 0.6),
                    ),
                    child: Icon(
                      imagePath,
                      size: Dimensions.heightSize * 1.5,
                      color: CustomColor.whiteColor,
                    ),
                  ),
                  title: TitleHeading3Widget(
                    text: title,
                  ),
                  onTap: onTap,
                ),
              ),
            ],
          )
            .animate()
            .fadeIn(duration: 900.ms, delay: 300.ms)
            .shimmer(blendMode: BlendMode.srcOver, color: Colors.white12)
            .move(begin: const Offset(-16, 0), curve: Curves.easeOutQuad)
        : const SizedBox.shrink();
  }

  Animate buildLanguageItem(
    BuildContext context, {
    required String title,
    required IconData? imagePath,
    required VoidCallback onTap,
    double scaleImage = 1,
  }) {
    return Column(
      children: [
        Padding(
          padding: EdgeInsets.symmetric(
            horizontal: Dimensions.paddingSize,
          ),
          child: ListTile(
            dense: true,
            leading: Container(
              width: 31.w,
              height: 31.h,
              decoration: BoxDecoration(
                color: Theme.of(context).primaryColor,
                borderRadius: BorderRadius.circular(Dimensions.radius * 0.6),
              ),
              child: Icon(
                imagePath,
                size: Dimensions.heightSize * 1.5,
                color: CustomColor.whiteColor,
              ),
            ),
            title: Row(
              children: [
                TitleHeading3Widget(
                  text: title,
                ),
                const Spacer(),
                SizedBox(
                  height: 31.h,
                  child: ChangeLanguageWidget(
                    isHome: true,
                  ),
                ),
              ],
            ),
          ),
        ),
      ],
    )
        .animate()
        .fadeIn(duration: 900.ms, delay: 300.ms)
        .shimmer(blendMode: BlendMode.srcOver, color: Colors.white12)
        .move(begin: const Offset(-16, 0), curve: Curves.easeOutQuad);
  }

  Column _drawerItems(BuildContext context) {
    return Column(
      children: [
        buildMenuItem(
          context,
          show: LocalStorage.isLoggedIn(),
          imagePath: Symbols.dashboard_customize,
          title: Strings.dashboard,
          onTap: () {
            Get.toNamed(Routes.dashboardScreen);
          },
        ),
        buildMenuItem(
          context,
          imagePath: Symbols.book_4,
          title: Strings.blog,
          onTap: () {
            Get.to(WebViewScreen(
                text: Strings.blog, url: "${ApiEndpoint.mainDomain}/blog"));
          },
        ),
        buildMenuItem(
          context,
          imagePath: Symbols.contact_page,
          title: Strings.contact,
          onTap: () {
            Get.to(WebViewScreen(
                text: Strings.contact,
                url: "${ApiEndpoint.mainDomain}/contact"));
          },
        ),
        buildLanguageItem(
          context,
          title: Strings.language,
          imagePath: Symbols.g_translate,
          onTap: () {},
        ),
        buildMenuItem(
          context,
          imagePath: Symbols.encrypted,
          title: Strings.privacyAndPolicy,
          onTap: () {
            Get.to(
              WebViewScreen(
                text: Strings.privacyPolicy,
                url: "${ApiEndpoint.mainDomain}/useful-link/privacy-policy",
              ),
            );
          },
        ),
        buildMenuItem(
          context,
          imagePath: Symbols.info,
          title: Strings.aboutUs,
          onTap: () {
            Get.to(
              WebViewScreen(
                text: Strings.aboutUs,
                url: "${ApiEndpoint.mainDomain}/about",
              ),
            );
          },
        ),
        buildMenuItem(
          context,
          show: LocalStorage.isLoggedIn(),
          imagePath: Symbols.power_settings_new,
          title: Strings.signOut,
          onTap: () {
            signOutDialog(context, controller);
          },
        ),
        LocalStorage.isLoggedIn()
            ? const SizedBox.shrink()
            : buildMenuItem(
                context,
                imagePath: Symbols.login,
                title: Strings.signIn,
                onTap: () {
                  Get.toNamed(Routes.signInScreen);
                },
              ),
      ],
    );
  }

  ListView _allItemListView(BuildContext context) {
    return ListView(
      physics: const BouncingScrollPhysics(),
      children: [
        _appLogoWidget(context),
        LocalStorage.isLoggedIn()
            ? Builder(builder: (context) {
                var data = profileController.profileInfoModel.data;
                return Padding(
                  padding: EdgeInsets.only(
                    left: Dimensions.paddingSize,
                  ),
                  child: Obx(() => profileController.isLoading
                      ? const CustomLoadingAPI()
                      : Column(
                          crossAxisAlignment: CrossAxisAlignment.center,
                          children: [
                            SizedBox(
                              height: Dimensions.heightSize * 3,
                            ),
                            _userImage(context),
                            SizedBox(
                              height: Dimensions.heightSize,
                            ),
                            TitleHeading2Widget(
                                text:
                                    "${data.user.firstName} ${data.user.lastName}"),
                            SizedBox(
                              height: Dimensions.heightSize * 0.2,
                            ),
                            TitleHeading4Widget(
                              text: data.user.email,
                              opacity: 0.5,
                            ),
                            SizedBox(
                              height: Dimensions.heightSize,
                            ),
                          ],
                        )),
                );
              })
            : SizedBox(height: Dimensions.buttonHeight * .5),
        _drawerItems(context),
      ],
    );
  }

  Obx _userImage(BuildContext context) {
    var data = profileController.profileInfoModel.data;
    var imagePath =
        "${Get.find<BasicSettingsController>().baseUrl.value}${profileController.profileInfoModel.data.imagePath}";
    return Obx(() => profileController.isLoading
        ? const CustomLoadingAPI()
        : Container(
            width: MediaQuery.of(context).size.width * 0.3,
            decoration: BoxDecoration(
                shape: BoxShape.circle,
                border: Border.all(
                    color: Theme.of(context).primaryColor, width: 4)),
            child: Center(
              child: CircleAvatar(
                radius: Dimensions.radius * 5,
                backgroundColor: Colors.transparent,
                child: CircleAvatar(
                  backgroundColor: Colors.transparent,
                  radius: Dimensions.radius * 4.75,
                  child: ClipOval(
                    child: FadeInImage(
                      height: double.infinity,
                      width: double.infinity,
                      fit: BoxFit.cover,
                      image: NetworkImage(data.user.image == ""
                          ? "${Get.find<BasicSettingsController>().baseUrl.value}${data.defaultImage}"
                          : "$imagePath/${data.user.image}"),
                      placeholder: NetworkImage(
                          "${Get.find<BasicSettingsController>().baseUrl.value}${data.defaultImage}"),
                    ),
                  ),
                ),
              ),
            ),
          ));
  }

  void signOutDialog(BuildContext context, NavigationController controller) {
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (BuildContext context) {
        return BackdropFilter(
          filter: ImageFilter.blur(
            sigmaX: 5,
            sigmaY: 5,
          ),
          child: Dialog(
            backgroundColor: Theme.of(context).colorScheme.surface,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(Dimensions.radius),
            ),
            child: Padding(
              padding: EdgeInsets.all(Dimensions.paddingSize),
              child: Column(
                crossAxisAlignment: crossStart,
                mainAxisSize: mainMin,
                children: [
                  const TitleHeading2Widget(
                    text: Strings.signOutAlert,
                    textAlign: TextAlign.start,
                  ),
                  verticalSpace(Dimensions.heightSize),
                  const TitleHeading4Widget(
                    text: Strings.areYouSure,
                    textAlign: TextAlign.start,
                    opacity: 0.80,
                  ),
                  verticalSpace(Dimensions.heightSize),
                  Row(
                    children: [
                      Expanded(
                        child: InkWell(
                          onTap: () {
                            Get.back();
                          },
                          child: CustomContainer(
                            height: Dimensions.buttonHeight * 0.7,
                            borderRadius: Dimensions.radius * 0.8,
                            color: Get.isDarkMode
                                ? CustomColor.primaryBGLightColor
                                    .withValues(alpha:0.15)
                                : CustomColor.primaryBGDarkColor
                                    .withValues(alpha:0.15),
                            child: const TitleHeading4Widget(
                              text: Strings.cancel,
                              fontWeight: FontWeight.w500,
                            ),
                          ),
                        ),
                      ),
                      horizontalSpace(Dimensions.widthSize),
                      Expanded(
                        child: InkWell(
                          onTap: () {
                            controller.signOutProcess();
                          },
                          child: Obx(
                            () => controller.isLoading
                                ? const CustomLoadingAPI()
                                : CustomContainer(
                                    height: Dimensions.buttonHeight * 0.7,
                                    borderRadius: Dimensions.radius * 0.8,
                                    color: Theme.of(context).primaryColor,
                                    child: const TitleHeading4Widget(
                                      text: Strings.okay,
                                      color: CustomColor.whiteColor,
                                      fontWeight: FontWeight.w500,
                                    ),
                                  ),
                          ),
                        ),
                      ),
                    ],
                  ).paddingAll(Dimensions.paddingSize * 0.5),
                ],
              ),
            ),
          ),
        );
      },
    );
  }
}
