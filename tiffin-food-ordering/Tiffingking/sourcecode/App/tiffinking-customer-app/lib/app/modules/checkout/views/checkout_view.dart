import 'package:cached_network_image/cached_network_image.dart';
import 'package:dropdown_button2/dropdown_button2.dart';
import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:tiffinking/app/data/model/response/delivery_area_model.dart';
import 'package:get/get.dart';
import 'package:rflutter_alert/rflutter_alert.dart';
import 'package:shimmer/shimmer.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../main.dart';
import '../../../../util/constant.dart';
import '../../../../util/style.dart';
import '../../../../widget/custom_snackbar.dart';
import '../../../../widget/custom_toast.dart';
import '../../../../widget/loader.dart';
import '../../../data/model/body/place_order_body.dart';
import '../../../data/model/response/order_details_model.dart';
import '../../cart/controllers/cart_controller.dart';
import '../../cart/widgets/cart_instruction_widget.dart';
import '../../dashboard/views/dashboard_view.dart';
import '../../home/controllers/home_controller.dart';
import '../../order/controllers/order_controller.dart';
import '../../payment/views/payment_view.dart';
import '../../splash/controllers/splash_controller.dart';
import '../controllers/checkout_controller.dart';
import '../controllers/order_controller.dart';
import 'package:lottie/lottie.dart' as lottie;
import '../widget/order_confirm_dialog_button.dart';
import 'package:table_calendar/table_calendar.dart';

class CheckoutView extends StatefulWidget {
  final int? orderId;
  final double? total;
  CheckoutView({Key? key, this.orderId, this.total}) : super(key: key);

  @override
  State<CheckoutView> createState() => _CheckoutViewState();
}

class _CheckoutViewState extends State<CheckoutView> {
  final _formKey = GlobalKey<FormState>();

  SplashController splashController = Get.put(SplashController());
  CheckoutController checkoutController = Get.put(CheckoutController());
  CartController cartController = Get.put(CartController());
  HomeController homeController = Get.put(HomeController());

  bool maploading = true;
  bool isDropdownOpen = false;

  double branchLat = 0.0;
  double branchLong = 0.0;
  double addressLat = 0.0;
  double addressLon = 0.0;

  bool isActive = true;
  String selectedDate = '';
  int isAdvanceOrder = 10;
  int? selectedMealIndex;
  String? selectedMealName;

  int? selectedDayValue;
  int? selectedDayIndex;
  int? selectedDayId;
  // double areaCharge = 0;

  DateTime focusedDay = DateTime.now().add(const Duration(days: 1));

  List<dynamic> selectedDates = [];

  void resetSelectedDates() {
    setState(() {
      selectedDates.clear();
    });
  }

  @override
  void initState() {
    super.initState();
    splashController.getConfiguration();
    checkoutController.getAddress();
    checkoutController.getAreas();
    cartController.deliveryCharge = 0;
    cartController.totalTax = 0;
    cartController.subtotal = 0;
    cartController.totalDays = 1;
    cartController.mealCount = 1;
    cartController.mealTypes.clear();
    cartController.filteredMealTypes.clear();
    cartController.checkMeal();
    checkoutController.getAreaDetails(
      id: int.parse(checkoutController.areaController.text),
    );
    cartController.calculateTotal();
  }

  @override
  Widget build(BuildContext context) {
    return GetBuilder<PlaceOrderController>(
      init: PlaceOrderController(),
      builder:
          (placeOrderController) => Stack(
            children: [
              Scaffold(
                resizeToAvoidBottomInset: false,
                backgroundColor: Colors.white,
                appBar: AppBar(
                  titleSpacing: -5,
                  title: Text('CHECKOUT'.tr, style: fontBoldWithColorBlack),
                  centerTitle: false,
                  elevation: 0,
                  backgroundColor: Colors.white,
                  leading: IconButton(
                    icon: SvgPicture.asset(Images.back),
                    onPressed: () {
                      Get.back();
                    },
                  ),
                ),
                body: Stack(
                  children: [
                    SizedBox(
                      height: Get.height,
                      child: SingleChildScrollView(
                        physics: const BouncingScrollPhysics(),
                        child: Form(
                          key: _formKey,
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Padding(
                                padding: EdgeInsets.only(
                                  left: 16.w,
                                  right: 16.w,
                                  top: 16.h,
                                ),
                                child: Container(
                                  width: double.infinity,
                                  decoration: BoxDecoration(
                                    borderRadius: BorderRadius.circular(16.r),
                                    color: Colors.white,
                                    boxShadow: [
                                      BoxShadow(
                                        color: Colors.black.withValues(
                                          alpha: 0.04,
                                        ),
                                        offset: const Offset(0.0, 6),
                                        blurRadius: 32.r,
                                      ),
                                    ],
                                  ),
                                  child: Padding(
                                    padding: EdgeInsets.all(12.r),
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          "HOUSE_OFFICE_NAME".tr,
                                          style: fontProfileLite,
                                        ),
                                        SizedBox(height: 4.h),
                                        TextFormField(
                                          textInputAction: TextInputAction.next,
                                          keyboardType: TextInputType.text,
                                          controller:
                                              checkoutController
                                                  .homeOrOfficeController,
                                          style: const TextStyle(
                                            fontFamily: 'Rubik',
                                            fontSize: 14,
                                            fontWeight: FontWeight.w400,
                                            color: AppColor.fontColor,
                                          ),
                                          validator:
                                              (value) =>
                                                  value!.isEmpty
                                                      ? 'PLEASE_TYPE_HOUSE_OFFICE_NAME'
                                                          .tr
                                                      : null,
                                          decoration: InputDecoration(
                                            errorBorder: OutlineInputBorder(
                                              borderRadius:
                                                  BorderRadius.circular(8.r),
                                              borderSide: BorderSide(
                                                width: 1.w,
                                                color: AppColor.primaryColor,
                                              ),
                                            ),
                                            focusedErrorBorder:
                                                OutlineInputBorder(
                                                  borderRadius:
                                                      BorderRadius.circular(
                                                        8.r,
                                                      ),
                                                  borderSide: BorderSide(
                                                    width: 1.w,
                                                    color:
                                                        AppColor.primaryColor,
                                                  ),
                                                ),
                                            fillColor: Colors.red,
                                            focusedBorder: OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                Radius.circular(8.r),
                                              ),
                                              borderSide: BorderSide(
                                                color: AppColor.primaryColor,
                                                width: 1.w,
                                              ),
                                            ),
                                            enabledBorder: OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                Radius.circular(8.r),
                                              ),
                                              borderSide: BorderSide(
                                                width: 1.w,
                                                color: AppColor.dividerColor,
                                              ),
                                            ),
                                          ),
                                        ),
                                        SizedBox(height: 16.h),
                                        Text(
                                          "FULL_ADDRESS".tr,
                                          style: fontProfileLite,
                                        ),
                                        SizedBox(height: 4.h),
                                        TextFormField(
                                          textInputAction: TextInputAction.next,
                                          keyboardType: TextInputType.text,
                                          controller:
                                              checkoutController
                                                  .fullAddressController,
                                          style: const TextStyle(
                                            fontFamily: 'Rubik',
                                            fontSize: 14,
                                            fontWeight: FontWeight.w400,
                                            color: AppColor.fontColor,
                                          ),
                                          validator:
                                              (value) =>
                                                  value!.isEmpty
                                                      ? 'PLEASE_TYPE_FULL_ADDRESS'
                                                          .tr
                                                      : null,
                                          decoration: InputDecoration(
                                            errorBorder: OutlineInputBorder(
                                              borderRadius:
                                                  BorderRadius.circular(8.r),
                                              borderSide: BorderSide(
                                                width: 1.w,
                                                color: AppColor.primaryColor,
                                              ),
                                            ),
                                            focusedErrorBorder:
                                                OutlineInputBorder(
                                                  borderRadius:
                                                      BorderRadius.circular(
                                                        8.r,
                                                      ),
                                                  borderSide: BorderSide(
                                                    width: 1.w,
                                                    color:
                                                        AppColor.primaryColor,
                                                  ),
                                                ),
                                            fillColor: Colors.red,
                                            focusedBorder: OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                Radius.circular(8.r),
                                              ),
                                              borderSide: BorderSide(
                                                color: AppColor.primaryColor,
                                                width: 1.w,
                                              ),
                                            ),
                                            enabledBorder: OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                Radius.circular(8.r),
                                              ),
                                              borderSide: BorderSide(
                                                width: 1.w,
                                                color: AppColor.dividerColor,
                                              ),
                                            ),
                                          ),
                                        ),
                                        SizedBox(height: 16.h),
                                        Text("AREA".tr, style: fontProfileLite),
                                        SizedBox(height: 4.h),
                                        GetBuilder<CheckoutController>(
                                          init: CheckoutController(),
                                          builder:
                                              (
                                                checkoutController,
                                              ) => DropdownButtonHideUnderline(
                                                child: DropdownButton2<String>(
                                                  isExpanded: true,
                                                  hint: Text(
                                                    checkoutController.areaList
                                                        .firstWhere(
                                                          (area) =>
                                                              area.id
                                                                  .toString() ==
                                                              checkoutController
                                                                  .areaController
                                                                  .text,
                                                          orElse:
                                                              () => Area(
                                                                id: 0,
                                                                name:
                                                                    'Select Area',
                                                              ),
                                                        )
                                                        .name
                                                        .toString(),
                                                    style: TextStyle(
                                                      fontFamily: 'Rubik',
                                                      fontSize: 14,
                                                      fontWeight:
                                                          FontWeight.w400,
                                                      color: AppColor.fontColor,
                                                    ),
                                                  ),
                                                  items:
                                                      checkoutController
                                                          .areaList
                                                          .map(
                                                            (
                                                              Area item,
                                                            ) => DropdownMenuItem<
                                                              String
                                                            >(
                                                              value:
                                                                  item.id
                                                                      .toString(),
                                                              child: Text(
                                                                item.name
                                                                    .toString(),
                                                                style: TextStyle(
                                                                  fontFamily:
                                                                      'Rubik',
                                                                  fontSize: 14,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w400,
                                                                  color:
                                                                      AppColor
                                                                          .fontColor,
                                                                ),
                                                              ),
                                                            ),
                                                          )
                                                          .toList(),
                                                  value:
                                                      checkoutController
                                                                  .areaController
                                                                  .text
                                                                  .isNotEmpty &&
                                                              checkoutController.areaList.any(
                                                                (area) =>
                                                                    area.id
                                                                        .toString() ==
                                                                    checkoutController
                                                                        .areaController
                                                                        .text,
                                                              )
                                                          ? checkoutController
                                                              .areaController
                                                              .text
                                                          : null,
                                                  onChanged: (String? value) {
                                                    setState(() {
                                                      checkoutController
                                                          .areaController
                                                          .text = value!;

                                                      final selectedArea =
                                                          checkoutController
                                                              .areaList
                                                              .firstWhere(
                                                                (area) =>
                                                                    area.id
                                                                        .toString() ==
                                                                    checkoutController
                                                                        .areaController
                                                                        .text,
                                                              );

                                                      checkoutController
                                                              .areaDeliveryCharge =
                                                          double.parse(
                                                            selectedArea
                                                                .convertDeliveryCharge
                                                                .toString(),
                                                          );

                                                      cartController
                                                          .calculateDeliveryCharge(
                                                            areaCharge:
                                                                checkoutController
                                                                    .areaDeliveryCharge,
                                                          );
                                                    });
                                                  },
                                                  onMenuStateChange: (isOpen) {
                                                    setState(() {
                                                      isDropdownOpen = isOpen;
                                                    });
                                                  },
                                                  buttonStyleData: ButtonStyleData(
                                                    padding:
                                                        EdgeInsets.symmetric(
                                                          horizontal: 12.w,
                                                        ),
                                                    height: 60.h,
                                                    width: double.infinity,
                                                    decoration: BoxDecoration(
                                                      borderRadius:
                                                          BorderRadius.circular(
                                                            8.r,
                                                          ),
                                                      border: Border.all(
                                                        width: 1.w,
                                                        color:
                                                            AppColor
                                                                .dividerColor,
                                                      ),
                                                    ),
                                                  ),
                                                  iconStyleData: IconStyleData(
                                                    icon:
                                                        isDropdownOpen
                                                            ? Icon(
                                                              Icons
                                                                  .arrow_drop_up_rounded,
                                                              size: 25.sp,
                                                            )
                                                            : Icon(
                                                              Icons
                                                                  .arrow_drop_down_rounded,
                                                              size: 25.sp,
                                                            ),
                                                  ),
                                                  menuItemStyleData:
                                                      MenuItemStyleData(
                                                        height: 40.h,
                                                      ),
                                                  dropdownStyleData:
                                                      DropdownStyleData(
                                                        decoration: BoxDecoration(
                                                          borderRadius:
                                                              BorderRadius.circular(
                                                                8.r,
                                                              ),
                                                        ),
                                                      ),
                                                ),
                                              ),
                                        ),
                                        SizedBox(height: 16.h),
                                        Text(
                                          "PHONE_NUMBER".tr,
                                          style: fontProfileLite,
                                        ),
                                        SizedBox(height: 4.h),
                                        SizedBox(
                                          height: 56.h,
                                          child: Row(
                                            children: [
                                              Container(
                                                width: 100.w,
                                                height: 56.h,
                                                decoration: BoxDecoration(
                                                  borderRadius:
                                                      BorderRadius.circular(
                                                        8.r,
                                                      ),
                                                  border: Border.all(
                                                    color:
                                                        AppColor.dividerColor,
                                                  ),
                                                ),
                                                child: Row(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.center,
                                                  mainAxisAlignment:
                                                      MainAxisAlignment.center,
                                                  children: [
                                                    Text(
                                                      splashController
                                                          .countryInfoData
                                                          .flagEmoji!,
                                                    ),
                                                    SizedBox(width: 6.w),
                                                    Text(
                                                      splashController
                                                          .countryInfoData
                                                          .callingCode!,
                                                    ),
                                                  ],
                                                ),
                                              ),
                                              SizedBox(width: 8.w),
                                              Expanded(
                                                child: TextFormField(
                                                  controller:
                                                      checkoutController
                                                          .phoneNumberController,
                                                  keyboardType:
                                                      TextInputType.number,
                                                  validator:
                                                      (value) =>
                                                          value!.isEmpty
                                                              ? 'PLEASE_TYPE_PHONE_NUMBER'
                                                                  .tr
                                                              : null,
                                                  decoration: InputDecoration(
                                                    errorBorder: OutlineInputBorder(
                                                      borderRadius:
                                                          BorderRadius.circular(
                                                            8.r,
                                                          ),
                                                      borderSide: BorderSide(
                                                        width: 1.w,
                                                        color:
                                                            AppColor
                                                                .primaryColor,
                                                      ),
                                                    ),
                                                    focusedErrorBorder:
                                                        OutlineInputBorder(
                                                          borderRadius:
                                                              BorderRadius.circular(
                                                                8.r,
                                                              ),
                                                          borderSide: BorderSide(
                                                            width: 1.w,
                                                            color:
                                                                AppColor
                                                                    .primaryColor,
                                                          ),
                                                        ),
                                                    fillColor: Colors.red,
                                                    focusedBorder:
                                                        OutlineInputBorder(
                                                          borderRadius:
                                                              BorderRadius.all(
                                                                Radius.circular(
                                                                  8.r,
                                                                ),
                                                              ),
                                                          borderSide: BorderSide(
                                                            color:
                                                                AppColor
                                                                    .primaryColor,
                                                            width: 1.w,
                                                          ),
                                                        ),
                                                    enabledBorder: OutlineInputBorder(
                                                      borderRadius:
                                                          BorderRadius.circular(
                                                            8.r,
                                                          ),
                                                      borderSide: BorderSide(
                                                        width: 1.w,
                                                        color:
                                                            AppColor
                                                                .dividerColor,
                                                      ),
                                                    ),
                                                  ),
                                                ),
                                              ),
                                            ],
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                              ),
                              SizedBox(height: 10.h),
                              Padding(
                                padding: EdgeInsets.only(
                                  left: 16.w,
                                  right: 16.w,
                                  top: 16.h,
                                ),
                                child: Container(
                                  width: double.infinity,
                                  decoration: BoxDecoration(
                                    borderRadius: BorderRadius.circular(16.r),
                                    color: Colors.white,
                                    boxShadow: [
                                      BoxShadow(
                                        color: Colors.black.withValues(
                                          alpha: 0.04,
                                        ),
                                        offset: const Offset(0.0, 6),
                                        blurRadius: 32.r,
                                      ),
                                    ],
                                  ),
                                  child: Padding(
                                    padding: EdgeInsets.all(12.r),
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          'SELECT_DAYS'.tr,
                                          style: TextStyle(
                                            fontFamily: 'Rubik',
                                            fontWeight: FontWeight.w500,
                                            fontSize: 14.sp,
                                          ),
                                        ),
                                        SizedBox(height: 8.h),
                                        SizedBox(
                                          height: 40.h,
                                          child: SingleChildScrollView(
                                            primary: false,
                                            scrollDirection: Axis.horizontal,
                                            child: ListView.builder(
                                              shrinkWrap: true,
                                              scrollDirection: Axis.horizontal,
                                              itemCount:
                                                  homeController
                                                      .daysdataList
                                                      .length,
                                              itemBuilder: (
                                                BuildContext context,
                                                y,
                                              ) {
                                                return GestureDetector(
                                                  onTap: () {
                                                    setState(() {
                                                      selectedDayIndex = y;
                                                      selectedDayId =
                                                          homeController
                                                              .daysdataList[y]
                                                              .id;
                                                      selectedDayValue =
                                                          int.parse(
                                                            homeController
                                                                .daysdataList[y]
                                                                .numberOfDays
                                                                .toString(),
                                                          ) -
                                                          1;

                                                      cartController.totalDays =
                                                          selectedDayValue! + 1;

                                                      checkoutController
                                                          .getAreaDetails(
                                                            id: int.parse(
                                                              checkoutController
                                                                  .areaController
                                                                  .text,
                                                            ),
                                                          );

                                                      cartController
                                                          .calculateDeliveryCharge(
                                                            areaCharge:
                                                                checkoutController
                                                                    .areaDeliveryCharge,
                                                          );

                                                      cartController
                                                          .calculateTotal();

                                                      resetSelectedDates();
                                                    });

                                                    (context as Element)
                                                        .markNeedsBuild();
                                                  },
                                                  child: Row(
                                                    children: [
                                                      Container(
                                                        padding:
                                                            const EdgeInsets.only(
                                                              left: 0,
                                                              right: 12,
                                                            ),
                                                        alignment:
                                                            Alignment.center,
                                                        height: 40.h,
                                                        decoration: BoxDecoration(
                                                          borderRadius:
                                                              BorderRadius.circular(
                                                                8.r,
                                                              ),
                                                          color:
                                                              y ==
                                                                      selectedDayIndex
                                                                  ? AppColor
                                                                      .primaryColor
                                                                      .withOpacity(
                                                                        0.08,
                                                                      )
                                                                  : AppColor
                                                                      .itembg,
                                                          border:
                                                              y ==
                                                                      selectedDayIndex
                                                                  ? Border.all(
                                                                    color:
                                                                        AppColor
                                                                            .primaryColor,
                                                                  )
                                                                  : Border.all(
                                                                    color:
                                                                        Colors
                                                                            .white,
                                                                  ),
                                                        ),
                                                        child: Row(
                                                          mainAxisAlignment:
                                                              MainAxisAlignment
                                                                  .start,
                                                          children: [
                                                            Padding(
                                                              padding:
                                                                  EdgeInsets.only(
                                                                    left: 8.w,
                                                                  ),
                                                              child: SizedBox(
                                                                height: 52.h,
                                                                child: Row(
                                                                  children: [
                                                                    SizedBox(
                                                                      width:
                                                                          20.w,
                                                                      height:
                                                                          20.h,
                                                                      child:
                                                                          y ==
                                                                                  selectedDayIndex
                                                                              ? SvgPicture.asset(
                                                                                Images.iconVariationSelected,
                                                                                fit:
                                                                                    BoxFit.cover,
                                                                                color:
                                                                                    AppColor.primaryColor,
                                                                              )
                                                                              : SvgPicture.asset(
                                                                                Images.iconVariation,
                                                                                fit:
                                                                                    BoxFit.cover,
                                                                              ),
                                                                    ),
                                                                  ],
                                                                ),
                                                              ),
                                                            ),
                                                            SizedBox(
                                                              width: 6.w,
                                                            ),
                                                            Padding(
                                                              padding: EdgeInsets.only(
                                                                left:
                                                                    box.read(
                                                                              'languageCode',
                                                                            ) ==
                                                                            'ar'
                                                                        ? 10.w
                                                                        : 0.w,
                                                              ),
                                                              child: Column(
                                                                crossAxisAlignment:
                                                                    CrossAxisAlignment
                                                                        .start,
                                                                mainAxisAlignment:
                                                                    MainAxisAlignment
                                                                        .center,
                                                                children: [
                                                                  Text(
                                                                    "${homeController.daysdataList[y].numberOfDays} ${"DAYS".tr}",
                                                                    style:
                                                                        fontRegular,
                                                                    overflow:
                                                                        TextOverflow
                                                                            .ellipsis,
                                                                    maxLines: 1,
                                                                  ),
                                                                ],
                                                              ),
                                                            ),
                                                          ],
                                                        ),
                                                      ),
                                                      SizedBox(width: 12.w),
                                                    ],
                                                  ),
                                                );
                                              },
                                            ),
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                              ),
                              SizedBox(height: 10.h),
                              Padding(
                                padding: EdgeInsets.only(
                                  left: 16.w,
                                  right: 16.w,
                                  top: 16.h,
                                ),
                                child: Container(
                                  width: double.infinity,
                                  decoration: BoxDecoration(
                                    borderRadius: BorderRadius.circular(16.r),
                                    color: Colors.white,
                                    boxShadow: [
                                      BoxShadow(
                                        color: Colors.black.withValues(
                                          alpha: 0.04,
                                        ),
                                        offset: const Offset(0.0, 6),
                                        blurRadius: 32.r,
                                      ),
                                    ],
                                  ),
                                  child: Padding(
                                    padding: EdgeInsets.all(12.r),
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          'SELECT_DATES'.tr,
                                          style: TextStyle(
                                            fontFamily: 'Rubik',
                                            fontWeight: FontWeight.w500,
                                            fontSize: 14.sp,
                                          ),
                                        ),
                                        SizedBox(height: 8.h),
                                        TableCalendar(
                                          firstDay: DateTime.now().add(
                                            Duration(days: 1),
                                          ),
                                          lastDay: DateTime.now().add(
                                            Duration(
                                              days: int.parse(
                                                splashController
                                                    .configData
                                                    .siteOrderAcceptDuration
                                                    .toString(),
                                              ),
                                            ),
                                          ),
                                          focusedDay: focusedDay,
                                          availableCalendarFormats: const {
                                            CalendarFormat.month: 'Month',
                                          },
                                          selectedDayPredicate: (day) {
                                            return selectedDates.any(
                                              (selectedDate) =>
                                                  selectedDate.year ==
                                                      day.year &&
                                                  selectedDate.month ==
                                                      day.month &&
                                                  selectedDate.day == day.day,
                                            );
                                          },
                                          onDaySelected: (
                                            selectedDay,
                                            _focusedDay,
                                          ) {
                                            setState(() {
                                              focusedDay = _focusedDay;

                                              DateTime pureDate = DateTime.utc(
                                                selectedDay.year,
                                                selectedDay.month,
                                                selectedDay.day,
                                              );

                                              if (selectedDates.any(
                                                (d) =>
                                                    d.year == pureDate.year &&
                                                    d.month == pureDate.month &&
                                                    d.day == pureDate.day,
                                              )) {
                                                selectedDates.removeWhere(
                                                  (d) =>
                                                      d.year == pureDate.year &&
                                                      d.month ==
                                                          pureDate.month &&
                                                      d.day == pureDate.day,
                                                );
                                              } else if (selectedDates.length <
                                                  selectedDayValue! + 1) {
                                                DateTime formattedDate =
                                                    DateTime.utc(
                                                      selectedDay.year,
                                                      selectedDay.month,
                                                      selectedDay.day,
                                                      DateTime.now().hour,
                                                      DateTime.now().minute,
                                                      DateTime.now().second,
                                                    );
                                                selectedDates.add(
                                                  formattedDate,
                                                );
                                              } else {
                                                customSnackbar(
                                                  "INFO".tr,
                                                  'DATE_SELECTION_LIMIT_EXCEEDED'
                                                      .tr,
                                                  Colors.blue,
                                                );
                                              }
                                            });
                                          },
                                          headerStyle: HeaderStyle(
                                            titleCentered: true,
                                            formatButtonVisible: false,
                                            titleTextStyle: TextStyle(
                                              fontSize: 18.sp,
                                              fontWeight: FontWeight.bold,
                                            ),
                                            leftChevronVisible: true,
                                            rightChevronVisible: true,
                                          ),
                                          calendarStyle: const CalendarStyle(
                                            selectedDecoration: BoxDecoration(
                                              color: AppColor.primaryColor,
                                              shape: BoxShape.circle,
                                            ),
                                            todayDecoration: BoxDecoration(
                                              color: Colors.blue,
                                              shape: BoxShape.circle,
                                            ),
                                            rangeHighlightColor:
                                                AppColor.primaryColor,
                                            rangeEndDecoration: BoxDecoration(
                                              color: AppColor.primaryColor,
                                              shape: BoxShape.circle,
                                            ),
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                              ),
                              SizedBox(height: 24.h),
                              cartSummarySection(context),
                            ],
                          ),
                        ),
                      ),
                    ),
                    Positioned(
                      bottom: 0,
                      child: Container(
                        decoration: BoxDecoration(
                          borderRadius: BorderRadius.circular(16.r),
                          color: Colors.white,
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withValues(alpha: 0.04),
                              offset: const Offset(0.0, 6),
                              blurRadius: 32.r,
                            ),
                          ],
                        ),
                        child: Padding(
                          padding: EdgeInsets.symmetric(
                            horizontal: 16.w,
                            vertical: 16,
                          ),
                          child: GetBuilder<PlaceOrderController>(
                            builder:
                                (placeOrderController) => Row(
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  children: [
                                    ElevatedButton(
                                      onPressed: () async {
                                        setState(() {
                                          if (_formKey.currentState!
                                              .validate()) {
                                            if (checkoutController
                                                    .areaController
                                                    .text
                                                    .isEmpty ||
                                                checkoutController
                                                        .areaController
                                                        .text ==
                                                    '' ||
                                                checkoutController
                                                        .areaController
                                                        .text ==
                                                    'null') {
                                              customTast(
                                                "PLEASE_SELECT_AREA".tr,
                                                AppColor.error,
                                              );
                                            } else if (selectedDayId == null) {
                                              customTast(
                                                "PLEASE_SELECT_DAYS".tr,
                                                AppColor.error,
                                              );
                                            } else if (selectedDates.isEmpty ||
                                                selectedDates.length !=
                                                    selectedDayValue! + 1) {
                                              customTast(
                                                "PLEASE_SELECT_DATES".tr,
                                                AppColor.error,
                                              );
                                            } else {
                                              placeOrderController.placeOrderPost(
                                                PlaceOrderBody(
                                                  deliveryCharge:
                                                      cartController
                                                          .deliveryCharge,
                                                  subtotal:
                                                      cartController.subtotal,
                                                  total: cartController.total,
                                                  source: 10,
                                                  discount: 0,
                                                  items: cartController.cart,
                                                  mealTypes:
                                                      cartController
                                                              .filteredMealTypes
                                                              .isEmpty
                                                          ? []
                                                          : cartController
                                                              .filteredMealTypes
                                                              .map(
                                                                (
                                                                  meal,
                                                                ) => MealType(
                                                                  id: meal.id,
                                                                  name:
                                                                      meal.name,
                                                                ),
                                                              )
                                                              .toList(),
                                                  numberOfDays:
                                                      cartController.totalDays,
                                                  dates:
                                                      selectedDates
                                                          .map(
                                                            (d) =>
                                                                d.toIso8601String(),
                                                          )
                                                          .toList(),
                                                  address:
                                                      checkoutController
                                                          .fullAddressController
                                                          .text,
                                                  area:
                                                      checkoutController
                                                          .areaController
                                                          .text,
                                                  cartTotal:
                                                      cartController
                                                          .totalCartValue
                                                          .toString(),
                                                  countryCode:
                                                      checkoutController
                                                          .countryCode,
                                                  name:
                                                      checkoutController
                                                          .homeOrOfficeController
                                                          .text,
                                                  orderType: 5,
                                                  phone:
                                                      checkoutController
                                                          .phoneNumberController
                                                          .text,
                                                  totalTax:
                                                      cartController.totalTax,
                                                ),
                                                callback,
                                              );
                                            }
                                          }
                                        });
                                      },
                                      style: ElevatedButton.styleFrom(
                                        elevation: 0,
                                        backgroundColor: AppColor.primaryColor,
                                        minimumSize: Size(328.w, 52.h),
                                        shape: RoundedRectangleBorder(
                                          borderRadius: BorderRadius.circular(
                                            24.r,
                                          ),
                                        ),
                                      ),
                                      child: Text(
                                        "PLACE_ORDER".tr,
                                        style: fontMedium,
                                      ),
                                    ),
                                  ],
                                ),
                          ),
                        ),
                      ),
                    ),
                  ],
                ),
              ),
              placeOrderController.loader
                  ? Positioned(
                    child: Container(
                      height: MediaQuery.of(context).size.height,
                      width: MediaQuery.of(context).size.width,
                      color: Colors.white60,
                      child: const Center(child: LoaderCircle()),
                    ),
                  )
                  : const SizedBox.shrink(),
            ],
          ),
    );
  }

  void callback(bool isSuccess, OrderDetailsData orderDetailsData) {
    if (isSuccess == true) {
      Get.offAll(() => const DashboardView());
      confirmAlert(context, orderDetailsData).show();
    } else {
      Get.offAll(() => const DashboardView());
    }
  }

  confirmAlert(BuildContext context, OrderDetailsData orderDetaislData) {
    return Alert(
      closeIcon: GestureDetector(
        onTap: () {
          Get.back();
        },
        child: Image.asset(
          Images.closeCircle,
          fit: BoxFit.cover,
          height: 20.h,
          width: 20.w,
        ),
      ),
      style: AlertStyle(
        animationType: AnimationType.grow,
        descStyle: fontMedium,
        descTextAlign: TextAlign.center,
        animationDuration: const Duration(milliseconds: 400),
        alertBorder: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(16.0.r),
        ),
        alertAlignment: Alignment.center,
      ),
      context: context,
      content: Column(
        children: [
          Text("THANK_YOU_FOR_YOUR_ORDER".tr, style: fontMedium),
          lottie.Lottie.asset(
            Images.animationConfirmed,
            height: 120.h,
            width: 120.w,
          ),
          const SizedBox(height: 12),
          Text("ORDER_CONFIRMED".tr, style: fontBoldWithColor),
          const SizedBox(height: 24),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      splashController.configData.companyName!,
                      style: fontMediumPro,
                    ),
                    SizedBox(height: 6.h),
                    Text(
                      splashController.configData.companyAddress!,
                      style: fontMediumPro,
                    ),
                  ],
                ),
              ),
              Row(
                children: [
                  GestureDetector(
                    onTap: () async {
                      final call = Uri.parse(
                        'tel:${splashController.configData.companyPhone.toString()}',
                      );
                      if (await canLaunchUrl(call)) {
                        launchUrl(call);
                      } else {
                        throw 'Could not launch $call';
                      }
                    },
                    child: Container(
                      height: 35.h,
                      width: 35.w,
                      decoration: BoxDecoration(
                        color: AppColor.viewAllbg,
                        borderRadius: BorderRadius.circular(100),
                      ),
                      child: Padding(
                        padding: const EdgeInsets.all(5.0),
                        child: SvgPicture.asset(Images.call),
                      ),
                    ),
                  ),
                ],
              ),
            ],
          ),
          SizedBox(height: 20.h),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              OrderConfirmDialogButton(
                height: 48.h,
                width: 110.w,
                text: "GO_TO_ORDER_DETAILS".tr,
                textSize: 14.sp,
                textColor: AppColor.primaryColor,
                borderColor: 0xffFF006B,
                buttonColor: Colors.white,
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                onTap: () {
                  Get.back();
                  Get.find<OrderController>().getOrderDetails(
                    orderDetaislData.id!,
                  );
                },
              ),
              GestureDetector(
                onTap: () {
                  Get.back();
                  Get.find<OrderController>().getOrderDetails(
                    orderDetaislData.id!,
                  );
                  Get.to(() => PaymentView(orderId: orderDetaislData.id));
                },
                child: Container(
                  height: 48.h,
                  width: 110.w,
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(24.r),
                    color: AppColor.primaryColor,
                  ),
                  child: Center(
                    child: Text(
                      "PAY_NOW".tr,
                      style: TextStyle(
                        fontSize: 14.sp,
                        fontFamily: "Rubik",
                        fontWeight: FontWeight.w600,
                        color: Colors.white,
                      ),
                    ),
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
      buttons: [],
    );
  }
}

Widget cartSummarySection(context) {
  SplashController splashController = Get.put(SplashController());
  return GetBuilder<CartController>(
    builder:
        (cartController) => Padding(
          padding: EdgeInsets.only(left: 16.w, right: 16.w, bottom: 100.h),
          child: Container(
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(16.r),
              color: Colors.white,
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.04),
                  offset: const Offset(0.0, 6),
                  blurRadius: 32.r,
                ),
              ],
            ),
            child: Column(
              children: [
                Padding(
                  padding: EdgeInsets.only(top: 16.h, left: 6.w, right: 12.w),
                  child: Text(
                    "CART_SUMMARY".tr,
                    style: TextStyle(
                      fontFamily: 'Rubik',
                      fontSize: 16.sp,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                ),
                Padding(
                  padding: EdgeInsets.only(top: 24.h, left: 6.w, right: 12.w),
                  child: ListView.builder(
                    primary: false,
                    shrinkWrap: true,
                    itemCount: cartController.cart.length,
                    itemBuilder: (BuildContext context, index) {
                      return Column(
                        children: [
                          SizedBox(
                            height: 80.h,
                            child: Row(
                              children: [
                                Stack(
                                  children: [
                                    Padding(
                                      padding: EdgeInsets.only(
                                        left: 8.w,
                                        right: 8.w,
                                      ),
                                      child: SizedBox(
                                        width: 70.w,
                                        height: 80.h,
                                        child: ClipRRect(
                                          borderRadius: BorderRadius.all(
                                            Radius.circular(8.r),
                                          ),
                                          child: CachedNetworkImage(
                                            imageUrl:
                                                cartController
                                                    .cart[index]
                                                    .itemImage!,
                                            imageBuilder:
                                                (context, imageProvider) =>
                                                    Container(
                                                      decoration: BoxDecoration(
                                                        image: DecorationImage(
                                                          image: imageProvider,
                                                          fit: BoxFit.cover,
                                                        ),
                                                      ),
                                                    ),
                                            placeholder:
                                                (context, url) =>
                                                    Shimmer.fromColors(
                                                      baseColor:
                                                          Colors.grey[300]!,
                                                      highlightColor:
                                                          Colors.grey[400]!,
                                                      child: Container(
                                                        height: 130.h,
                                                        width: 200.w,
                                                        color: Colors.grey,
                                                      ),
                                                    ),
                                            errorWidget:
                                                (context, url, error) =>
                                                    const Icon(Icons.error),
                                          ),
                                        ),
                                      ),
                                    ),
                                    Positioned(
                                      top: 22.h,
                                      child: ClipRRect(
                                        borderRadius: BorderRadius.circular(
                                          20.r,
                                        ), //or 15.0
                                        child: Container(
                                          height: 20.h,
                                          width: 20.w,
                                          color: AppColor.fontColor,
                                          child: Align(
                                            alignment: Alignment.center,
                                            child: Text(
                                              cartController
                                                  .cart[index]
                                                  .quantity!
                                                  .toString(),
                                              style: const TextStyle(
                                                color: Colors.white,
                                              ),
                                            ),
                                          ),
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                                SizedBox(width: 4.w),
                                Expanded(
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Container(
                                        decoration: BoxDecoration(
                                          color: AppColor.mealColor,
                                          borderRadius: BorderRadius.circular(
                                            10,
                                          ),
                                        ),
                                        child: Padding(
                                          padding: EdgeInsets.all(2.r),
                                          child: Text(
                                            cartController
                                                .cart[index]
                                                .categoryName
                                                .toString(),
                                            style: TextStyle(
                                              fontFamily: 'Rubik',
                                              fontSize: 10.sp,
                                              fontWeight: FontWeight.w500,
                                              color: AppColor.mealTextColor,
                                            ),
                                            maxLines: 1,
                                            overflow: TextOverflow.ellipsis,
                                          ),
                                        ),
                                      ),
                                      Text(
                                        cartController.cart[index].itemName!,
                                        style: TextStyle(
                                          fontSize: 14.sp,
                                          fontWeight: FontWeight.w500,
                                        ),
                                        maxLines: 1,
                                        overflow: TextOverflow.ellipsis,
                                      ),
                                      SizedBox(height: 2.h),
                                      cartController
                                                  .cart[index]
                                                  .itemVariations !=
                                              null
                                          ? SizedBox(
                                            width: 240.w,
                                            height: 20.h,
                                            child: ListView.builder(
                                              scrollDirection: Axis.horizontal,
                                              shrinkWrap: true,
                                              itemCount:
                                                  cartController
                                                      .cart[index]
                                                      .itemVariations!
                                                      .length,
                                              itemBuilder: (
                                                BuildContext context,
                                                i,
                                              ) {
                                                return Text(
                                                  index ==
                                                          cartController
                                                                  .cart[index]
                                                                  .itemVariations!
                                                                  .length -
                                                              1
                                                      ? "${cartController.cart[index].itemVariations![i].variationName} : ${cartController.cart[index].itemVariations![i].name}."
                                                      : "${cartController.cart[index].itemVariations![i].variationName} : ${cartController.cart[index].itemVariations![i].name}, ",
                                                  style: TextStyle(
                                                    fontFamily: 'Rubik',
                                                    fontSize: 12.sp,
                                                    fontWeight: FontWeight.w400,
                                                    color: AppColor.gray,
                                                  ),
                                                  overflow:
                                                      TextOverflow.ellipsis,
                                                  maxLines: 2,
                                                );
                                              },
                                            ),
                                          )
                                          : const SizedBox.shrink(),
                                      SizedBox(height: 4.h),
                                      Get.find<SplashController>()
                                                  .configData
                                                  .siteCurrencyPosition ==
                                              5
                                          ? Expanded(
                                            child: Row(
                                              children: [
                                                Text(
                                                  Get.find<SplashController>()
                                                      .configData
                                                      .siteDefaultCurrencySymbol!,
                                                  style: fontMediumPro,
                                                ),
                                                Text(
                                                  cartController
                                                      .cart[index]
                                                      .totalPrice!
                                                      .toStringAsFixed(2),
                                                  style: fontMediumPro,
                                                ),
                                              ],
                                            ),
                                          )
                                          : Expanded(
                                            child: Row(
                                              children: [
                                                Text(
                                                  cartController
                                                      .cart[index]
                                                      .totalPrice!
                                                      .toString(),
                                                  style: fontMediumPro,
                                                ),
                                                Text(
                                                  Get.find<SplashController>()
                                                      .configData
                                                      .siteDefaultCurrencySymbol!,
                                                  style: fontMediumPro,
                                                ),
                                              ],
                                            ),
                                          ),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          ),
                          Padding(
                            padding: EdgeInsets.only(left: 10.w),
                            child: cartInstructionSection(index),
                          ),
                          const Divider(),
                        ],
                      );
                    },
                  ),
                ),
                Padding(
                  padding: EdgeInsets.only(
                    left: 12.w,
                    right: 12.w,
                    top: 16.h,
                    bottom: 12.h,
                  ),
                  child: Container(
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(12.r),
                      border: Border.all(color: AppColor.itembg),
                    ),
                    child: Column(
                      children: [
                        Padding(
                          padding: EdgeInsets.all(8.0.r),
                          child: Row(
                            children: [
                              Text('CART_TOTAL'.tr, style: fontRegularLite),
                              const Spacer(),
                              Row(
                                children: [
                                  if (splashController
                                          .configData
                                          .siteCurrencyPosition ==
                                      5)
                                    Text(
                                      splashController
                                          .configData
                                          .siteDefaultCurrencySymbol!,
                                      style: fontRegularLite,
                                    ),
                                  Text(
                                    cartController.totalCartValue
                                        .toStringAsFixed(
                                          int.parse(
                                            splashController
                                                .configData
                                                .siteDigitAfterDecimalPoint!,
                                          ),
                                        ),
                                    style: fontRegularLite,
                                  ),
                                  if (splashController
                                          .configData
                                          .siteCurrencyPosition ==
                                      10)
                                    Text(
                                      splashController
                                          .configData
                                          .siteDefaultCurrencySymbol!,
                                      style: fontRegularLite,
                                    ),
                                ],
                              ),
                            ],
                          ),
                        ),
                        Padding(
                          padding: EdgeInsets.all(8.0.r),
                          child: Row(
                            children: [
                              Text('NO_OF_DAYS'.tr, style: fontRegularLite),
                              const Spacer(),
                              Text(
                                cartController.totalDays == 1
                                    ? '0'
                                    : cartController.totalDays.toString(),
                                style: fontRegularLite,
                              ),
                            ],
                          ),
                        ),
                        Container(color: AppColor.dividerColor, height: 1.h),
                        Padding(
                          padding: EdgeInsets.all(8.0.r),
                          child: Row(
                            children: [
                              Text('SUBTOTAL'.tr, style: fontRegularLite),
                              const Spacer(),
                              Row(
                                children: [
                                  if (splashController
                                          .configData
                                          .siteCurrencyPosition ==
                                      5)
                                    Text(
                                      splashController
                                          .configData
                                          .siteDefaultCurrencySymbol!,
                                      style: fontRegularLite,
                                    ),
                                  Text(
                                    cartController.subtotal.toStringAsFixed(
                                      int.parse(
                                        splashController
                                            .configData
                                            .siteDigitAfterDecimalPoint!,
                                      ),
                                    ),
                                    style: fontRegularLite,
                                  ),
                                  if (splashController
                                          .configData
                                          .siteCurrencyPosition ==
                                      10)
                                    Text(
                                      splashController
                                          .configData
                                          .siteDefaultCurrencySymbol!,
                                      style: fontRegularLite,
                                    ),
                                ],
                              ),
                            ],
                          ),
                        ),
                        Padding(
                          padding: EdgeInsets.all(8.0.r),
                          child: Row(
                            children: [
                              Text('TAX'.tr, style: fontRegularLite),
                              const Spacer(),
                              Row(
                                children: [
                                  if (splashController
                                          .configData
                                          .siteCurrencyPosition ==
                                      5)
                                    Text(
                                      splashController
                                          .configData
                                          .siteDefaultCurrencySymbol!,
                                      style: fontRegularLite,
                                    ),
                                  Text(
                                    cartController.totalTax.toStringAsFixed(
                                      int.parse(
                                        splashController
                                            .configData
                                            .siteDigitAfterDecimalPoint!,
                                      ),
                                    ),
                                    style: fontRegularLite,
                                  ),
                                  if (splashController
                                          .configData
                                          .siteCurrencyPosition ==
                                      10)
                                    Text(
                                      splashController
                                          .configData
                                          .siteDefaultCurrencySymbol!,
                                      style: fontRegularLite,
                                    ),
                                ],
                              ),
                            ],
                          ),
                        ),
                        Padding(
                          padding: EdgeInsets.all(8.0.r),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Text(
                                'DELIVERY_CHARGE'.tr,
                                style: fontRegularLite,
                              ),
                              Row(
                                children: [
                                  if (splashController
                                          .configData
                                          .siteCurrencyPosition ==
                                      5)
                                    Text(
                                      splashController
                                          .configData
                                          .siteDefaultCurrencySymbol!,
                                      style: fontRegularBoldGreen,
                                    ),
                                  Text(
                                    cartController.deliveryCharge
                                        .toStringAsFixed(
                                          int.parse(
                                            splashController
                                                .configData
                                                .siteDigitAfterDecimalPoint!,
                                          ),
                                        ),
                                    style: fontRegularBoldGreen,
                                  ),
                                  if (splashController
                                          .configData
                                          .siteCurrencyPosition ==
                                      10)
                                    Text(
                                      splashController
                                          .configData
                                          .siteDefaultCurrencySymbol!,
                                      style: fontRegularBoldGreen,
                                    ),
                                ],
                              ),
                            ],
                          ),
                        ),
                        Container(color: AppColor.dividerColor, height: 1.h),
                        Padding(
                          padding: EdgeInsets.all(8.0.r),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Text('GRAND_TOTAL'.tr, style: fontMediumPro),
                              Row(
                                children: [
                                  if (splashController
                                          .configData
                                          .siteCurrencyPosition ==
                                      5)
                                    Text(
                                      splashController
                                          .configData
                                          .siteDefaultCurrencySymbol!,
                                      style: fontMediumPro,
                                    ),
                                  Text(
                                    cartController.total.toStringAsFixed(
                                      int.parse(
                                        splashController
                                            .configData
                                            .siteDigitAfterDecimalPoint!,
                                      ),
                                    ),
                                    style: fontMediumPro,
                                  ),
                                  if (splashController
                                          .configData
                                          .siteCurrencyPosition ==
                                      10)
                                    Text(
                                      splashController
                                          .configData
                                          .siteDefaultCurrencySymbol!,
                                      style: fontMediumPro,
                                    ),
                                ],
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
  );
}
