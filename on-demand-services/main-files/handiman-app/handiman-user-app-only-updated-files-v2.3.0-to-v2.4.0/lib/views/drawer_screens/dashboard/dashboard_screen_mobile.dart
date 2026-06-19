import 'package:dotted_line/dotted_line.dart';
import 'package:material_symbols_icons/symbols.dart';

import '/backend/utils/custom_loading_api.dart';
import '/controller/bottom_nav_bar/home_controller.dart';
import '/widgets/text_labels/title_heading5_widget.dart';
import '../../../controller/drawer/dashboard/dashboard_controller.dart';
import '../../../routes/routes.dart';
import '../../../utils/basic_screen_imports.dart';

class DashboardScreenMobile extends StatelessWidget {
  DashboardScreenMobile({super.key});

  final controller = Get.put(DashboardController());

  @override
  Widget build(BuildContext context) {
    return PopScope(
      canPop: true,
      onPopInvokedWithResult: (onPop, value) async {
        Get.offAllNamed(Routes.bottomNavBarScreen);
      },
      child: Scaffold(
        appBar: PrimaryAppBar(
          Strings.dashboard,
          onTap: () {
            Get.close(1);
          },
        ),
        body: Obx(() => controller.isAddressLoading
            ? const CustomLoadingAPI()
            : _bodyWidget(context)),
      ),
    );
  }

  RefreshIndicator _bodyWidget(BuildContext context) {
    var data = controller.dashboardModel.data;
    return RefreshIndicator(
      onRefresh: () async {
        controller.dashboardGetProcess();
      },
      child: SingleChildScrollView(
        physics: const BouncingScrollPhysics(),
        child: Padding(
          padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 1.7),
          child: SizedBox(
            height: MediaQuery.sizeOf(context).height,
            child: Column(
              crossAxisAlignment: crossCenter,
              children: [
                Row(
                  children: [
                    _containerWidget(
                        context,
                        "${double.parse(data.userWallet.balance.toString()).toStringAsFixed(2)} ${Get.find<HomeController>().homeModel.data.currencyCode} ",
                        "",
                        Strings.availableBalance),
                    horizontalSpace(Dimensions.widthSize),
                    _containerWidget(context, data.pendingTicket.toString(), "",
                        Strings.pendingTickets),
                  ],
                ),
                verticalSpace(Dimensions.heightSize),
                Row(
                  children: [
                    _containerWidget(context, data.completeOrder.toString(), "",
                        Strings.completeOrder),
                    horizontalSpace(Dimensions.widthSize),
                    _containerWidget(context, data.activeTicket.toString(), "",
                        Strings.activeTickets),
                  ],
                ),
                verticalSpace(Dimensions.heightSize * 3),
                _optionWidget(
                    context, Symbols.account_circle, Strings.editProfile, () {
                  Get.toNamed(Routes.editProfileScreen);
                }),
                _dottedLineWidget(context),
                verticalSpace(Dimensions.heightSize),
                _optionWidget(context, Symbols.contract, Strings.history, () {
                  Get.toNamed(Routes.historyScreen);
                }),
                _dottedLineWidget(context),
                verticalSpace(Dimensions.heightSize),
                _optionWidget(context, Symbols.distance, Strings.myAddress, () {
                  Get.toNamed(Routes.savedAddressScreen);
                }),
                _dottedLineWidget(context),
                verticalSpace(Dimensions.heightSize),
                _optionWidget(
                    context, Symbols.shield_lock, Strings.twoFASecurity, () {
                  Get.toNamed(Routes.twoFaSecurityScreen);
                }),
                _dottedLineWidget(context),
                verticalSpace(Dimensions.heightSize),
                _optionWidget(context, Symbols.key, Strings.changePassword, () {
                  Get.toNamed(Routes.changePasswordScreen);
                }),

                // const CopyableText(textAlign: TextAlign.center, textDirection: TextDirection.ltr, softWrap: true, overflow: TextOverflow.ellipsis, textScaleFactor: 1, maxLines: 2,),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Container _containerWidget(BuildContext context, String amount, text, text2) {
    return Container(
      height: MediaQuery.sizeOf(context).height * 0.1116,
      width: MediaQuery.sizeOf(context).width * 0.423,
      decoration: BoxDecoration(
        color: CustomColor.primaryInputTextFieldColor,
        borderRadius: BorderRadius.all(
          Radius.circular(Dimensions.radius),
        ),
      ),
      child: Column(
        crossAxisAlignment: crossCenter,
        mainAxisAlignment: mainCenter,
        children: [
          Row(
            mainAxisAlignment: mainCenter,
            children: [
              TitleHeading3Widget(text: amount),
              TitleHeading3Widget(
                text: text,
                color: Theme.of(context).primaryColor,
              ),
            ],
          ),
          TitleHeading5Widget(
            text: text2,
            fontWeight: FontWeight.w500,
            color: CustomColor.secondaryLightTextColor,
          )
        ],
      ),
    );
  }

  GestureDetector _optionWidget(BuildContext context, IconData icon, String text,
      void Function()? onTap) {
    return GestureDetector(
      onTap: onTap,
      child: Column(
        children: [
          Row(
            children: [
              Container(
                height: 31.h,
                width: 31.w,
                decoration: BoxDecoration(
                  color: Theme.of(context).primaryColor,
                  borderRadius: BorderRadius.all(
                    Radius.circular(Dimensions.radius * 0.7),
                  ),
                ),
                child: Icon(
                  icon,
                  color: CustomColor.whiteColor,
                ),
              ),
              horizontalSpace(Dimensions.widthSize),
              TitleHeading3Widget(
                text: text,
                fontWeight: FontWeight.w600,
              )
            ],
          ),
          verticalSpace(Dimensions.heightSize * 0.85),
        ],
      ),
    );
  }

  Widget _dottedLineWidget(BuildContext context) {
    return const DottedLine(
      dashColor: CustomColor.hintTextColor,
    ).paddingOnly(left: Dimensions.widthSize * 4.2);
  }
}
