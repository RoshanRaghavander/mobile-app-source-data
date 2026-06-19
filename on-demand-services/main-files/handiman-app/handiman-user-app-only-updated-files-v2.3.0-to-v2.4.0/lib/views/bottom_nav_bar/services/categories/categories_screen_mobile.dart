import '../../../../routes/routes.dart';
import '../../../../utils/basic_screen_imports.dart';
import '../../../../widgets/cart/cart_item_widget.dart';
import '/widgets/text_labels/title_heading5_widget.dart';

class CategoriesScreenMobile extends StatelessWidget {
  CategoriesScreenMobile({super.key});

  final RxBool isPrimaryShow = false.obs;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.categories,
        onTap: () {
          Get.close(1);
        },
      ),
      body: _bodyWidget(context),
    );
  }

  SingleChildScrollView _bodyWidget(BuildContext context) {
    RxBool isShow = true.obs;
    RxList<dynamic> selectedItem = [].obs;
    RxInt selectInt = 150.obs;
    RxList<dynamic> amount = [
      0,
      0,
      0,
      0,
      0,
      0,
      0,
      0,
      0,
      0,
      0,
    ].obs;

    return SingleChildScrollView(
      physics: const AlwaysScrollableScrollPhysics(),
      child: Column(
        crossAxisAlignment: crossStart,
        children: [
          TitleHeading5Widget(
            padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
            text: Strings.selectHomeCleaningCategories,
            fontWeight: FontWeight.w500,
            color: CustomColor.secondaryLightTextColor,
          ),
          verticalSpace(Dimensions.heightSize * 1.33),
          SizedBox(
            height: MediaQuery.sizeOf(context).height * 0.7,
            child: ListView.builder(
              physics: const BouncingScrollPhysics(),
              padding:
                  EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
              itemCount: 10,
              shrinkWrap: true,
              itemBuilder: (context, index) => Obx(() => CartItemWidget(
                    onTap: () {
                      selectInt.value = index;
                      selectedItem.add(index);
                      isPrimaryShow.value = true;

                      amount[index] = 1;
                    },
                    onTapMinus: () {
                      amount[selectInt.value]--;
                    },
                    onTapPlus: () {
                      amount[selectInt.value]++;
                    },
                    isShowingButton: selectedItem.contains(index)
                        ? amount[index] == 0
                            ? !isShow.value
                            : isShow.value
                        : !isShow.value,
                    number: amount[index],
                    service: '',
                    serviceTitle: '',
                    price: '',
                  )),
            ),
          ),
          verticalSpace(Dimensions.heightSize * 2.33),
          _buttonWidget(context)
        ],
      ),
    );
  }

  Obx _buttonWidget(BuildContext context) {
    return Obx(() => Visibility(
          visible: isPrimaryShow.value,
          child: Column(
            children: [
              GestureDetector(
                onTap: () {
                  Get.toNamed(Routes.scheduleScreen);
                },
                child: Container(
                  width: MediaQuery.sizeOf(context).width,
                  height: Dimensions.heightSize * 4.333,
                  margin: EdgeInsets.symmetric(
                      horizontal: Dimensions.widthSize * 2),
                  padding: EdgeInsets.symmetric(
                      horizontal: Dimensions.widthSize * 2),
                  decoration: BoxDecoration(
                    color: Theme.of(context).primaryColor,
                    borderRadius: BorderRadius.all(
                      Radius.circular(Dimensions.radius * 0.33),
                    ),
                  ),
                  child: Row(
                    mainAxisAlignment: mainSpaceBet,
                    children: [
                      Container(
                        width: Dimensions.widthSize * 6.1,
                        height: Dimensions.heightSize * 1.9,
                        decoration: BoxDecoration(
                          border: Border.all(
                            color: CustomColor.whiteColor,
                          ),
                          borderRadius: BorderRadius.all(
                            Radius.circular(Dimensions.radius),
                          ),
                        ),
                        child: Center(
                          child: TitleHeading5Widget(
                            text: "1 Service",
                            color: CustomColor.whiteColor,
                            fontSize: Dimensions.headingTextSize6,
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                      ),
                      const TitleHeading3Widget(
                        text: Strings.checkout,
                        color: CustomColor.whiteColor,
                      ),
                      TitleHeading5Widget(
                        text: "10.00 USD",
                        color: CustomColor.whiteColor,
                        fontSize: Dimensions.headingTextSize6,
                        fontWeight: FontWeight.w600,
                      ),
                    ],
                  ),
                ),
              ),
              verticalSpace(Dimensions.heightSize),
              Container(
                width: MediaQuery.sizeOf(context).width,
                height: Dimensions.heightSize * 4.333,
                margin:
                    EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
                padding:
                    EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
                decoration: BoxDecoration(
                  border: Border.all(color: Theme.of(context).primaryColor),
                  borderRadius: BorderRadius.all(
                    Radius.circular(Dimensions.radius),
                  ),
                ),
                child: Center(
                  child: TitleHeading3Widget(
                    text: Strings.addMoreServices,
                    color: Theme.of(context).primaryColor,
                  ),
                ),
              ),
              verticalSpace(Dimensions.heightSize),
            ],
          ),
        ));
  }
}
