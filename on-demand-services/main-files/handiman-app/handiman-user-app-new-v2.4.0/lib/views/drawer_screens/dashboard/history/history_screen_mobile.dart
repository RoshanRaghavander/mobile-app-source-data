import 'package:handiman/language/language_controller.dart';

import '../../../../utils/basic_screen_imports.dart';
import '../../../../utils/responsive_layout.dart';
import '../../../../widgets/appbar/history_app_bar.dart';
import '/views/drawer_screens/dashboard/history/tab_bar_screen/delivery_history_screen.dart';
import '/views/drawer_screens/dashboard/history/tab_bar_screen/pickup_history_screen.dart';
import '/views/drawer_screens/dashboard/history/tab_bar_screen/service_screen.dart';


RxInt selectIndex = 0.obs;
class HistoryScreenMobile extends StatelessWidget {
   const HistoryScreenMobile({super.key});

  @override
  Widget build(BuildContext context) {
    return ResponsiveLayout(
      mobileScaffold: DefaultTabController(
        length: 3,
        child: Scaffold(
          appBar: TransactionAppBarWidget(
            text: Strings.history.tr,
            bottomBar: PreferredSize(
              preferredSize: _tabBarWidget.preferredSize,
              child: ColoredBox(
                color: Theme.of(context).scaffoldBackgroundColor,
                child: _tabBarWidget,
              ),
            ),
          ),
          body: _bodyWidget(context),
        ),
      ),
    );
  }

  // tab bar widget
  TabBar get _tabBarWidget => TabBar(
        padding: EdgeInsets.symmetric(horizontal: Dimensions.paddingSize * 0.4),
        isScrollable: true,
        labelColor: CustomColor.whiteColor,
        dividerColor: Colors.transparent,
        unselectedLabelColor: CustomColor.primaryLightTextColor,
        indicatorSize: TabBarIndicatorSize.tab,
        indicatorColor: CustomColor.yellowColor,
        labelStyle: CustomStyle.lightHeading4TextStyle.copyWith(
          color: CustomColor.whiteColor,
          fontSize: Dimensions.headingTextSize4,
        ),
        unselectedLabelStyle: CustomStyle.lightHeading4TextStyle.copyWith(
          color: CustomColor.whiteColor,
          fontSize: Dimensions.headingTextSize4,
        ),
        indicator: BoxDecoration(
          shape: BoxShape.rectangle,
          borderRadius: BorderRadius.circular(50),
          color: CustomColor.primaryLightColor,
        ),
        tabs:  [
          Tab(
            text: Get.find<LanguageController>().getTranslation(Strings.services),
            height: Dimensions.heightSize * 3,
          ),
          Tab(
            text: Get.find<LanguageController>().getTranslation(Strings.pickup),
            height: Dimensions.heightSize * 3,
          ),
          Tab(
            text: Get.find<LanguageController>().getTranslation(Strings.delivery),
            height: Dimensions.heightSize * 3,
          ),
        ],
      );

  Container _bodyWidget(BuildContext context) {
    return Container(
      height: MediaQuery.of(context).size.height,
      width: MediaQuery.of(context).size.width,
      margin: EdgeInsets.symmetric(
        horizontal: Dimensions.marginSizeHorizontal * 0.5,
      ),
      child: TabBarView(
        physics: const BouncingScrollPhysics(),
        children: [
          ServiceHistoryScreen(),
          PickupHistoryScreen(),
          DeliveryHistoryScreen(),
        ],
      ),
    );
  }

}
