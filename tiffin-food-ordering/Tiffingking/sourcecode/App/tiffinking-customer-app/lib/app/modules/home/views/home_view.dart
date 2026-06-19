// ignore: depend_on_referenced_packages
import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:tiffinking/app/modules/home/widget/about_us_widget.dart';
import 'package:tiffinking/app/modules/home/widget/faq_shimmer.dart';
import 'package:tiffinking/app/modules/profile/views/change_language_view.dart';
import 'package:get/get.dart';
import 'package:get_storage/get_storage.dart';
import '../../../../util/constant.dart';
import '../../menu/controllers/menu_controller.dart';
import '../controllers/home_controller.dart';
import '../widget/about_us_shimmer.dart';
import '../widget/faq_widget.dart';
import '../widget/header_shimmer.dart';
import '../widget/header_widget.dart';
import '../widget/home_menu_section.dart';
import '../widget/home_vew_shimmer.dart';
import '../widget/image_gallery_shimmer.dart';
import '../widget/image_gallery_widget.dart';

class HomeView extends StatefulWidget {
  const HomeView({super.key});

  @override
  State<HomeView> createState() => _HomeViewState();
}

class _HomeViewState extends State<HomeView> {
  final box = GetStorage();
  @override
  void initState() {
    WidgetsBinding.instance.addPostFrameCallback((_) {
      Get.find<MenuuController>().getCategoryList();
      Get.find<HomeController>().getCategoryList();
      Get.find<HomeController>().getImageGallery();
      Get.find<HomeController>().getBanner();
      Get.find<HomeController>().getAboutUs();
      Get.find<HomeController>().getFaqs();
      Get.find<HomeController>().getPopularItemDataList();
      Get.find<HomeController>().getFeaturedItemDataList();
      if (box.read('isLogedIn') == true) {
        Get.find<HomeController>().getActiveOrderList();
      }
    });
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: GetBuilder<HomeController>(
        builder:
            (homeController) => Stack(
              children: [
                Scaffold(
                  backgroundColor: Colors.white,
                  appBar: AppBar(
                    leadingWidth: 100.w,
                    leading: Padding(
                      padding: EdgeInsets.only(left: 16.w, right: 16.w),
                      child: Image.asset(Images.logo, width: 85.w),
                    ),
                    actions: [
                      Padding(
                        padding: EdgeInsets.only(left: 16.w, right: 16.w),
                        child: Row(
                          children: [
                            GestureDetector(
                              onTap: () {
                                Get.to(() => ChangeLanguageView());
                              },
                              child: Container(
                                decoration: BoxDecoration(
                                  color: Colors.white,
                                  borderRadius: BorderRadius.circular(40.r),
                                  border: Border.all(
                                    color: AppColor.dividerColor,
                                    width: 1.w,
                                  ),
                                ),
                                child: Padding(
                                  padding: EdgeInsets.symmetric(
                                    horizontal: 10.w,
                                    vertical: 10.h,
                                  ),
                                  child: Row(
                                    children: [
                                      box.read('languageImage').toString() !=
                                              'null'
                                          ? Image.network(
                                            box
                                                .read('languageImage')
                                                .toString(),
                                            height: 12.h,
                                            width: 12.w,
                                          )
                                          : Image.asset(
                                            Images.flagEn,
                                            height: 12.h,
                                            width: 12.w,
                                          ),
                                      SizedBox(width: 4.w),
                                      Text(
                                        box
                                            .read('selectedLanguageValue')
                                            .toString(),
                                        style: TextStyle(
                                          fontFamily: 'Rubik',
                                          color: Colors.black,
                                          fontSize: 8.sp,
                                          fontWeight: FontWeight.w400,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                    centerTitle: false,
                    elevation: 0,
                    backgroundColor: Colors.white,
                  ),
                  body: GetBuilder<HomeController>(
                    builder:
                        (homeController) => Stack(
                          children: [
                            Padding(
                              padding:
                                  homeController.activeOrderData.isEmpty ||
                                          box.read('isLogedIn') == false
                                      ? EdgeInsets.only(left: 16.h, right: 16.h)
                                      : EdgeInsets.only(
                                        left: 16.h,
                                        right: 16.h,
                                      ),
                              child: Column(
                                children: [
                                  Expanded(
                                    child: RefreshIndicator(
                                      color: AppColor.primaryColor,
                                      onRefresh: () async {
                                        homeController.getImageGallery();
                                        homeController.getBanner();
                                        homeController.getAboutUs();
                                        homeController.getWhyBest();
                                        homeController.getFaqs();
                                        homeController.getCategoryList();
                                        homeController
                                            .getFeaturedItemDataList();
                                        homeController.getPopularItemDataList();
                                        if (box.read('isLogedIn') == true) {
                                          homeController.getActiveOrderList();
                                        }
                                      },
                                      child: SingleChildScrollView(
                                        physics: const BouncingScrollPhysics(),
                                        primary: false,
                                        scrollDirection: Axis.vertical,
                                        child: Stack(
                                          children: [
                                            Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              children: [
                                                homeController.banner
                                                    ? headerShimmer()
                                                    : headerWidget(),
                                                homeController.menuLoader ||
                                                        homeController
                                                            .categoryDataList
                                                            .isEmpty
                                                    ? menuSectionShimmer()
                                                    : homeMenuSection(),
                                                homeController.aboutUs &&
                                                        homeController
                                                            .whyBestDataList
                                                            .isEmpty
                                                    ? aboutUsShimmer()
                                                    : aboutUsWidget(),
                                                homeController.imageList.isEmpty
                                                    ? imageGallerySectionShimmer()
                                                    : imageGalleryWidget(),
                                                homeController.faq
                                                    ? faqShimmer()
                                                    : faqWidget(),
                                              ],
                                            ),
                                          ],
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
              ],
            ),
      ),
    );
  }
}
