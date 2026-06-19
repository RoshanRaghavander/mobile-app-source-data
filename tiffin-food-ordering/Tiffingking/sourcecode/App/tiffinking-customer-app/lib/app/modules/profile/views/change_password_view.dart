// ignore_for_file: must_be_immutable

import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:flutter_svg/svg.dart';
import 'package:get/get.dart';
import '../../../../util/constant.dart';
import '../../../../util/style.dart';
import '../../../../widget/loader.dart';
import '../controllers/profile_controller.dart';

class ChangePasswordView extends StatefulWidget {
  const ChangePasswordView({super.key});

  @override
  State<ChangePasswordView> createState() => _ChangePasswordViewState();
}

class _ChangePasswordViewState extends State<ChangePasswordView> {
  bool validate = false;
  final GlobalKey<FormState> _formKey = GlobalKey<FormState>();

  @override
  void initState() {
    Get.find<ProfileController>().oldPasswordController.clear();
    Get.find<ProfileController>().newPasswordController.clear();
    Get.find<ProfileController>().retypePasswordController.clear();
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return GetBuilder<ProfileController>(
      builder:
          (controller) => Stack(
            children: [
              Scaffold(
                backgroundColor: Colors.white,
                appBar: AppBar(
                  elevation: 0,
                  backgroundColor: Colors.white,
                  leadingWidth: double.infinity,
                  leading: Row(
                    children: [
                      IconButton(
                        icon: SvgPicture.asset(Images.back),
                        onPressed: () {
                          Get.back();
                        },
                      ),
                      SizedBox(width: 12.w),
                      Text(
                        'CHANGE_PASSWORD'.tr,
                        style: TextStyle(
                          fontFamily: "Rubik",
                          fontWeight: FontWeight.w600,
                          fontSize: 16.sp,
                          color: Colors.black,
                        ),
                      ),
                    ],
                  ),
                ),
                body: SingleChildScrollView(
                  child: Padding(
                    padding: EdgeInsets.all(16.r),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Form(
                          key: _formKey,
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text('OLD_PASSWORD'.tr, style: fontProfileLite),
                              Padding(
                                padding: EdgeInsets.only(top: 12.r),
                                child: TextFormField(
                                  controller: controller.oldPasswordController,
                                  validator:
                                      (value) =>
                                          value!.isEmpty
                                              ? 'PLEASE_TYPE_OLD_PASSWORD'.tr
                                              : value.length < 6
                                              ? 'PASSWORD_MUST_BE_SIX'.tr
                                              : null,
                                  decoration: InputDecoration(
                                    errorBorder: OutlineInputBorder(
                                      borderRadius: BorderRadius.circular(8.r),
                                      borderSide: BorderSide(
                                        width: 1.w,
                                        color: AppColor.primaryColor,
                                      ),
                                    ),
                                    focusedErrorBorder: OutlineInputBorder(
                                      borderRadius: BorderRadius.circular(8.r),
                                      borderSide: BorderSide(
                                        width: 1.w,
                                        color: AppColor.primaryColor,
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
                              ),
                              SizedBox(height: 16.h),
                              Text('NEW_PASSWORD'.tr, style: fontProfileLite),
                              Padding(
                                padding: EdgeInsets.only(top: 12.0.r),
                                child: TextFormField(
                                  controller: controller.newPasswordController,
                                  validator:
                                      (value) =>
                                          value!.isEmpty
                                              ? 'PLEASE_TYPE_NEW_PASSWORD'.tr
                                              : value.length < 6
                                              ? 'PASSWORD_MUST_BE_SIX'.tr
                                              : null,
                                  decoration: InputDecoration(
                                    errorBorder: OutlineInputBorder(
                                      borderRadius: BorderRadius.circular(8.r),
                                      borderSide: BorderSide(
                                        width: 1.w,
                                        color: AppColor.primaryColor,
                                      ),
                                    ),
                                    focusedErrorBorder: OutlineInputBorder(
                                      borderRadius: BorderRadius.circular(8.r),
                                      borderSide: BorderSide(
                                        width: 1.w,
                                        color: AppColor.primaryColor,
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
                              ),
                              SizedBox(height: 16.h),
                              Text(
                                'RETYPE_NEW_PASSWORD'.tr,
                                style: fontProfileLite,
                              ),
                              Padding(
                                padding: EdgeInsets.only(top: 12.r),
                                child: TextFormField(
                                  controller:
                                      controller.retypePasswordController,
                                  validator:
                                      (value) =>
                                          value!.isEmpty
                                              ? 'PLEASE_RETYPE_PASSWORD'.tr
                                              : value.length < 6
                                              ? 'PASSWORD_MUST_BE_SIX'.tr
                                              : controller
                                                      .newPasswordController
                                                      .text !=
                                                  controller
                                                      .retypePasswordController
                                                      .text
                                              ? 'PASSWORD_DO_NOT_MATCH'.tr
                                              : null,
                                  decoration: InputDecoration(
                                    errorBorder: OutlineInputBorder(
                                      borderRadius: BorderRadius.circular(8.r),
                                      borderSide: BorderSide(
                                        width: 1.w,
                                        color: AppColor.primaryColor,
                                      ),
                                    ),
                                    focusedErrorBorder: OutlineInputBorder(
                                      borderRadius: BorderRadius.circular(8.r),
                                      borderSide: BorderSide(
                                        width: 1.w,
                                        color: AppColor.primaryColor,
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
                              ),
                              SizedBox(height: 22.h),
                              Row(
                                mainAxisAlignment: MainAxisAlignment.center,
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  ElevatedButton(
                                    onPressed: () {
                                      final FormState? form =
                                          _formKey.currentState;
                                      if (form!.validate()) {
                                        FocusManager.instance.primaryFocus
                                            ?.unfocus();
                                        controller.updateUserPassword();
                                        validate = true;
                                      } else {
                                        validate = false;
                                      }
                                      (context as Element).markNeedsBuild();
                                    },
                                    style: ElevatedButton.styleFrom(
                                      minimumSize: Size(328.w, 52.h),
                                      backgroundColor: AppColor.primaryColor,
                                      shape: RoundedRectangleBorder(
                                        borderRadius: BorderRadius.circular(
                                          24.r,
                                        ),
                                      ),
                                    ),
                                    child: Text(
                                      "CHANGE_PASSWORD".tr,
                                      style: fontMedium,
                                    ),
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
              ),
              controller.updateProfileLodear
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
}
