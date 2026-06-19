import '../../../controller/basic_settings/basic_settings_controller.dart';
import '../login_required_dialog.dart';
import '/backend/utils/custom_snackbar.dart';

import '/language/language_controller.dart';
import '/backend/local_storage/local_storage.dart';
import '../../../widgets/no_data_found/no_data_found_widget.dart';
import '/backend/utils/custom_loading_api.dart';

import '../../../routes/routes.dart';
import '../../../utils/basic_screen_imports.dart';
import '../../../widgets/dashboard/service_item_widget.dart';
import '../../../widgets/drop_down/custom_drop_down_button.dart';
import '../../../widgets/inputs/search_input_widget.dart';
import '../../../widgets/services/service_list_widget.dart';
import '../../../widgets/text_labels/title_heading5_widget.dart';
import '/controller/bottom_nav_bar/services_controller.dart';
import '/extensions/custom_extensions.dart';

class ServicesScreenMobile extends StatelessWidget {
  ServicesScreenMobile({super.key});

  final controller = Get.find<ServicesController>();
  final RxBool isPrimaryShow = false.obs;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Obx(() => controller.isServiceLoading || controller.isSearchLoading
          ? const CustomLoadingAPI()
          : _bodyWidget(context)),
    );
  }

  Padding _bodyWidget(BuildContext context) {
    return Padding(
      padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 1.5),
      child: RefreshIndicator(
        onRefresh: () async {
          controller.isSearch.value = false;
        },
        child: SingleChildScrollView(
          physics: const AlwaysScrollableScrollPhysics(),
          child: Column(
            children: [
              _searchWidget(context),
              controller.serviceModel.data.categories.isEmpty
                  ? SizedBox(
                      height: MediaQuery.sizeOf(context).height * 0.5,
                      child: const NoDataFoundWidget())
                  : Obx(
                      () => controller.isSearch.value == false
                          ? Row(
                              crossAxisAlignment: crossStart,
                              mainAxisAlignment: mainStart,
                              children: [
                                _servicesWidget(context),
                                horizontalSpace(Dimensions.widthSize * 0.5),
                                _servicesListWidget(context),
                              ],
                            )
                          : controller.isSearchSubmitLoading
                              ? SizedBox(
                                  height:
                                      MediaQuery.sizeOf(context).height * 0.5,
                                  child: const CustomLoadingAPI(),
                                )
                              : _searchResultWidget(context),
                    ),
              verticalSpace(Dimensions.heightSize * 2),
              _checkoutButtonWidget(context),
              verticalSpace(Dimensions.heightSize * 7)
            ],
          ),
        ),
      ),
    );
  }

  SizedBox _servicesWidget(BuildContext context) {
    var data = controller.serviceModel.data.categories;
    var imagePath =
        "${Get.find<BasicSettingsController>().baseUrl.value}${controller.serviceModel.data.categoryImagePath}";
    return SizedBox(
      height: MediaQuery.sizeOf(context).height * 0.64,
      width: MediaQuery.sizeOf(context).width * 0.25,
      child: ListView.builder(
        itemCount: data.length,
        physics: const AlwaysScrollableScrollPhysics(),
        shrinkWrap: true,
        itemBuilder: (context, index) => Obx(
          () => Semantics(
            hint: "List View",
            label: "Service categories",
            child: data.isEmpty
                ? const NoDataFoundWidget()
                : ServiceItemWidget(
                    imagePath: "$imagePath/${data[index].image}",
                    text: data[index].name,
                    onTap: () {
                      controller.selectIndex.value = index;
                    },
                    color: controller.selectIndex.value == index
                        ? CustomColor.primaryLightColor
                        : CustomColor.primaryInputTextFieldColor,
                    color1: controller.selectIndex.value == index
                        ? CustomColor.whiteColor
                        : CustomColor.primaryLightTextColor,
                    color2: controller.selectIndex.value == index
                        ? CustomColor.whiteColor
                        : CustomColor.secondaryLightTextColor,
                  ).paddingOnly(
                    top: Dimensions.heightSize,
                  ),
          ),
        ),
      ),
    );
  }

  Row _searchWidget(BuildContext context) {
    return Row(
      children: [
        Expanded(
          flex: 5,
          child: SearchInputWidget(
            hintText: Strings.searchHere,
            controller: controller.searchController,
          ),
        ),
        horizontalSpace(Dimensions.widthSize),
        Expanded(
          flex: 1,
          child: GestureDetector(
            onTap: () {
              _showFilterWidget(context);
            },
            child: Container(
              width: Dimensions.widthSize * 5.2,
              height: Dimensions.heightSize * 4,
              decoration: BoxDecoration(
                color: Get.isDarkMode
                    ? CustomColor.primaryDarkColor
                    : CustomColor.primaryLightColor,
                borderRadius: BorderRadius.all(
                  Radius.circular(
                    Dimensions.radius,
                  ),
                ),
              ),
              child: Icon(
                Icons.tune,
                color: Get.isDarkMode
                    ? CustomColor.blackColor
                    : CustomColor.whiteColor,
              ),
            ),
          ),
        ),
      ],
    );
  }

  void _showFilterWidget(BuildContext context) {
    showModalBottomSheet(
      context: context,
      builder: (context) {
        return Container(
          height: MediaQuery.sizeOf(context).height * 0.38,
          padding: EdgeInsets.symmetric(
            horizontal: Dimensions.widthSize * 2.5,
            vertical: Dimensions.heightSize * 2,
          ),
          decoration: BoxDecoration(
            color: CustomColor.primaryLightScaffoldBackgroundColor,
            borderRadius: BorderRadius.only(
              topLeft: Radius.circular(Dimensions.radius * 2),
              topRight: Radius.circular(Dimensions.radius * 2),
            ),
          ),
          child: Column(
            children: [
              Row(
                mainAxisAlignment: mainSpaceBet,
                children: [
                  TitleHeading3Widget(text: Strings.filter.tr),
                  GestureDetector(
                    onTap: () {
                      Get.close(1);
                    },
                    child: Padding(
                      padding: const EdgeInsets.all(12.0),
                      child: TitleHeading3Widget(
                        text: Strings.close,
                        fontSize: Dimensions.headingTextSize6,
                        color: Theme.of(context).primaryColor,
                      ),
                    ),
                  ),
                ],
              ),
              verticalSpace(Dimensions.heightSize),
              Row(
                children: [
                  Expanded(
                    child: CustomDropDownButton(
                      itemsList: controller.area,
                      selectMethod: controller.selectArea,
                      onChanged: (p0) {
                        controller.selectArea.value = p0!;
                        for (int i = 0; i < controller.area.length; i++) {
                          if (controller.area[i]
                              .contains(controller.selectArea.value)) {
                            controller.selectAreaId.value =
                                controller.areaId[i];
                          }
                        }
                      },
                      label: Strings.area,
                      maxHeight: MediaQuery.sizeOf(context).height * 0.33,
                    ),
                  ),
                  horizontalSpace(Dimensions.widthSize),
                  Expanded(
                    child: CustomDropDownButton(
                      itemsList: controller.type,
                      selectMethod: controller.selectType,
                      onChanged: (p0) {
                        controller.selectType.value = p0!;
                        for (int i = 0; i < controller.type.length; i++) {
                          if (controller.type[i]
                              .contains(controller.selectType.value)) {
                            controller.selectTypeId.value =
                                controller.typeId[i];
                          }
                        }
                      },
                      label: Strings.type,
                      maxHeight: MediaQuery.sizeOf(context).height * 0.33,
                    ),
                  ),
                ],
              ),
              verticalSpace(Dimensions.heightSize * 1.333),
              _buttonWidget(context)
            ],
          ),
        ).customGlassWidget();
      },
    );
  }

  Obx _buttonWidget(BuildContext context) {
    return Obx(() => controller.isSearchSubmitLoading
        ? const CustomLoadingAPI()
        : PrimaryButton(
            title: Strings.filter,
            onPressed: () {
              controller.isSearch.value = true;
              controller
                  .searchSubmitGetProcess(
                      controller.selectAreaId.value,
                      controller.selectTypeId.value,
                      controller.searchController.text,
                      'en')
                  .then((value) => Get.close(1));
            },
            borderColor: Theme.of(context).primaryColor,
            buttonColor: Theme.of(context).primaryColor));
  }

  SizedBox _servicesListWidget(BuildContext context) {
    var data = controller
        .serviceModel.data.categories[controller.selectIndex.value].service;
    debugPrint(data.length.toString());
    var imagePath =
        "${Get.find<BasicSettingsController>().baseUrl.value}${controller.serviceModel.data.serviceImagePath}";
    RxBool isShow = true.obs;
    if (controller.totalAmount.value == 0) {
      controller.vendorId = 1000;
    }

    return data.isEmpty
        ? SizedBox(
            height: MediaQuery.sizeOf(context).height * 0.65,
            width: MediaQuery.sizeOf(context).width * 0.65,
            child: const NoDataFoundWidget(),
          )
        : SizedBox(
            height: MediaQuery.sizeOf(context).height * 0.65,
            width: MediaQuery.sizeOf(context).width * 0.65,
            child: ListView.builder(
                itemCount: data.length,
                shrinkWrap: true,
                physics: const ClampingScrollPhysics(),
                itemBuilder: (context, index) {
                  return Obx(
                    () {
                      int keyIndex = controller.serviceItemMap.indexWhere(
                          (map) => map.keys.first == data[index].id);

                      RxInt amount =
                          controller.serviceItemMap[keyIndex][data[index].id];
                      return ServiceListWidget(
                        onTap: () {
                          if (!LocalStorage.isLoggedIn()) {
                            loginRequiredDialog(context);
                          } else {
                            if (controller.vendorId == 1000) {
                              controller.vendorId = data[index].vendorId;
                              controller.selectInt.value = index;
                              isPrimaryShow.value = true;
                              if (keyIndex != -1) {
                                controller.serviceItemMap[keyIndex]
                                        [data[index].id] =
                                    (controller.serviceItemMap[keyIndex]
                                                [data[index].id] ??
                                            0.obs) +
                                        1;
                              }
                              amount.value = 1;
                              controller.totalAmount.value++;
                              controller.totalMoney.value =
                                  controller.totalMoney.value +
                                      double.parse(data[index].price);
                              controller.checkoutCartList();
                            } else if (controller.vendorId ==
                                    data[index].vendorId &&
                                controller.vendorId != 1000) {
                              controller.selectInt.value = index;
                              isPrimaryShow.value = true;

                              if (keyIndex != -1) {
                                controller.serviceItemMap[keyIndex]
                                        [data[index].id] =
                                    (controller.serviceItemMap[keyIndex]
                                                [data[index].id] ??
                                            0.obs) +
                                        1;
                              }
                              amount.value = 1;
                              controller.totalAmount.value++;
                              controller.totalMoney.value =
                                  controller.totalMoney.value +
                                      double.parse(data[index].price);
                              controller.checkoutCartList();
                            } else {
                              debugPrint("this if else work");
                              CustomSnackBar.error(
                                Strings.pleaseSelectFromSameVendor,
                              );
                            }
                          }
                        },
                        onTapWhole: () {
                          // if (!LocalStorage.isLoggedIn()) {
                          //   loginRequiredDialog(context);
                          // } else {
                            controller.keyIndexServiceItem.value = keyIndex;
                            controller.serviceId.value =
                                data[index].id.toString();

                            controller.serviceDetailsGetProcess(
                                data[index].id.toString());
                          // }
                        },
                        onTapMinus: () {
                          if (!LocalStorage.isLoggedIn()) {
                            loginRequiredDialog(context);
                          } else {
                            if (keyIndex != -1) {
                              controller.serviceItemMap[keyIndex]
                                      [data[index].id] =
                                  (controller.serviceItemMap[keyIndex]
                                              [data[index].id] ??
                                          0.obs) -
                                      1;
                            }
                            if (controller.totalAmount.value >= 1) {
                              controller.totalAmount.value--;

                              controller.totalMoney.value =
                                  controller.totalMoney.value -
                                      double.parse(data[index].price);
                            }

                            controller.checkoutCartList();
                          }
                        },
                        onTapPlus: () {
                          if (!LocalStorage.isLoggedIn()) {
                            loginRequiredDialog(context);
                          } else {
                            if (keyIndex != -1) {
                              controller.serviceItemMap[keyIndex]
                                      [data[index].id] =
                                  (controller.serviceItemMap[keyIndex]
                                              [data[index].id] ??
                                          0.obs) +
                                      1;
                            }
                            controller.checkoutCartList();
                            controller.totalAmount.value++;
                            controller.totalMoney.value =
                                controller.totalMoney.value +
                                    double.parse(
                                      data[index].price,
                                    );
                          }
                        },
                        isShowingButton: controller.serviceItemMap[keyIndex]
                                    [data[index].id] ==
                                0
                            ? !isShow.value
                            : isShow.value,
                        number: controller.serviceItemMap[keyIndex]
                            [data[index].id],
                        image: "$imagePath/${data[index].thumbnail}",
                        amount:
                            "${data[index].price} ${controller.serviceModel.data.currencyCode}",
                        title: data[index].serviceName,
                        subtitle: Strings.getServicesMsg,
                      ).paddingOnly(
                        top: Dimensions.heightSize,
                      );
                    },
                  );
                }),
          );
  }

  Obx _checkoutButtonWidget(BuildContext context) {
    return Obx(() {
      return Visibility(
        visible: controller.totalAmount.value != 0,
        child: Column(
          children: [
            GestureDetector(
              onTap: () {
                LocalStorage.isFromCartSuccess(id: false);
                controller.checkoutList();

                if (LocalStorage.isServiceScheduleScreenFromPreview()) {
                  Get.toNamed(Routes.previewScreen)?.then(
                    (value) => LocalStorage.isServiceScheduleFromPreviewSuccess(
                      isFromPreview: false,
                    ),
                  );
                } else {
                  LocalStorage.isServiceScheduleFromPreviewSuccess(
                    isFromPreview: false,
                  ).then((value) => Get.toNamed(Routes.serviceDeliveryScreen));
                }
              },
              child: Container(
                height: Dimensions.heightSize * 4.333,
                padding:
                    EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
                decoration: BoxDecoration(
                  color: Theme.of(context).primaryColor,
                  borderRadius: BorderRadius.all(
                    Radius.circular(Dimensions.radius),
                  ),
                ),
                child: Row(
                  mainAxisAlignment: mainSpaceBet,
                  children: [
                    Container(
                      height: Dimensions.heightSize * 1.9,
                      padding: EdgeInsets.symmetric(
                          horizontal: Dimensions.widthSize * 0.5),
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
                          text:
                              "${controller.totalAmount.value} ${Get.find<LanguageController>().getTranslation(Strings.services)}",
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
                      text:
                          "${controller.totalMoney.value.toStringAsFixed(2)} ${controller.serviceModel.data.currencyCode}",
                      color: CustomColor.whiteColor,
                      fontSize: Dimensions.headingTextSize6,
                      fontWeight: FontWeight.w600,
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      );
    });
  }

  SizedBox _searchResultWidget(BuildContext context) {
    var data = controller.searchSubmitModel.data.services;
    var imagePath =
        "${Get.find<BasicSettingsController>().baseUrl.value}${controller.searchSubmitModel.data.serviceImagePath}";
    RxBool isShow = true.obs;

    return data.isEmpty
        ? SizedBox(
            height: MediaQuery.sizeOf(context).height * 0.65,
            width: MediaQuery.sizeOf(context).width * 0.65,
            child: const NoDataFoundWidget())
        : SizedBox(
            height: MediaQuery.sizeOf(context).height * 0.65,
            width: MediaQuery.sizeOf(context).width * 0.65,
            child: ListView.builder(
                itemCount: data.length,
                shrinkWrap: true,
                physics: const ClampingScrollPhysics(),
                itemBuilder: (context, index) {
                  return Obx(
                    () {
                      int keyIndex = controller.serviceItemMap.indexWhere(
                          (map) => map.keys.first == data[index].id);

                      RxInt amount =
                          controller.serviceItemMap[keyIndex][data[index].id];
                      return ServiceListWidget(
                        onTap: () {
                          if (!LocalStorage.isLoggedIn()) {
                            loginRequiredDialog(context);
                          } else {
                            if (controller.vendorId == 1000) {
                              controller.vendorId = data[index].vendorId;
                              controller.selectInt.value = index;
                              isPrimaryShow.value = true;
                              if (keyIndex != -1) {
                                controller.serviceItemMap[keyIndex]
                                        [data[index].id] =
                                    (controller.serviceItemMap[keyIndex]
                                                [data[index].id] ??
                                            0.obs) +
                                        1;
                              }
                              amount.value = 1;
                              controller.totalAmount.value++;
                              controller.totalMoney.value =
                                  controller.totalMoney.value +
                                      double.parse(data[index].price);
                              controller.checkoutCartList();
                            } else if (controller.vendorId ==
                                    data[index].vendorId &&
                                controller.vendorId != 1000) {
                              controller.selectInt.value = index;
                              isPrimaryShow.value = true;

                              if (keyIndex != -1) {
                                controller.serviceItemMap[keyIndex]
                                        [data[index].id] =
                                    (controller.serviceItemMap[keyIndex]
                                                [data[index].id] ??
                                            0.obs) +
                                        1;
                              }
                              amount.value = 1;
                              controller.totalAmount.value++;
                              controller.totalMoney.value =
                                  controller.totalMoney.value +
                                      double.parse(data[index].price);
                              controller.checkoutCartList();
                            } else {
                              debugPrint("this if else work");
                              CustomSnackBar.error(
                                Strings.pleaseSelectFromSameVendor,
                              );
                            }
                          }
                        },
                        onTapWhole: () {
                          // if (!LocalStorage.isLoggedIn()) {
                          //   loginRequiredDialog(context);
                          // } else {
                            controller.keyIndexServiceItem.value = keyIndex;
                            controller.serviceId.value =
                                data[index].id.toString();

                            controller.serviceDetailsGetProcess(
                                data[index].id.toString());
                          // }
                        },
                        onTapMinus: () {
                          if (!LocalStorage.isLoggedIn()) {
                            loginRequiredDialog(context);
                          } else {
                            if (keyIndex != -1) {
                              controller.serviceItemMap[keyIndex]
                                      [data[index].id] =
                                  (controller.serviceItemMap[keyIndex]
                                              [data[index].id] ??
                                          0.obs) -
                                      1;
                            }
                            if (controller.totalAmount.value >= 1) {
                              controller.totalAmount.value--;

                              controller.totalMoney.value =
                                  controller.totalMoney.value -
                                      double.parse(data[index].price);
                            }

                            controller.checkoutCartList();
                          }
                        },
                        onTapPlus: () {
                          if (!LocalStorage.isLoggedIn()) {
                            loginRequiredDialog(context);
                          } else {
                            if (keyIndex != -1) {
                              controller.serviceItemMap[keyIndex]
                                      [data[index].id] =
                                  (controller.serviceItemMap[keyIndex]
                                              [data[index].id] ??
                                          0.obs) +
                                      1;
                            }
                            controller.checkoutCartList();
                            controller.totalAmount.value++;
                            controller.totalMoney.value =
                                controller.totalMoney.value +
                                    double.parse(
                                      data[index].price,
                                    );
                          }
                        },
                        isShowingButton: controller.serviceItemMap[keyIndex]
                                    [data[index].id] ==
                                0
                            ? !isShow.value
                            : isShow.value,
                        number: controller.serviceItemMap[keyIndex]
                            [data[index].id],
                        image: "$imagePath/${data[index].thumbnail}",
                        amount:
                            "${data[index].price} ${controller.serviceModel.data.currencyCode}",
                        title: data[index].serviceName,
                        subtitle: Strings.getServicesMsg,
                      ).paddingOnly(
                        top: Dimensions.heightSize,
                      );
                    },
                  );
                }),
          );
  }
}
