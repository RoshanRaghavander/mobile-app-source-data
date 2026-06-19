import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:ovoride_driver/core/helper/string_format_helper.dart';
import 'package:ovoride_driver/core/utils/dimensions.dart';
import 'package:ovoride_driver/core/utils/my_color.dart';
import 'package:ovoride_driver/core/utils/my_strings.dart';
import 'package:ovoride_driver/core/utils/style.dart';
import 'package:ovoride_driver/core/utils/url_container.dart';
import 'package:ovoride_driver/data/controller/driver_and_vehicle_info/driver_and_vehicle_info_controller.dart';
import 'package:ovoride_driver/presentation/components/card/inner_shadow_container.dart';
import 'package:ovoride_driver/presentation/components/divider/custom_spacer.dart';
import 'package:ovoride_driver/presentation/components/file_download_dialog/download_dialogue.dart';
import 'package:ovoride_driver/presentation/components/image/my_network_image_widget.dart';

class VehicleInfoSection extends StatelessWidget {
  const VehicleInfoSection({super.key});

  @override
  Widget build(BuildContext context) {
    return GetBuilder<DriverAndVehicleInfoController>(
      builder: (controller) {
        return Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              margin: const EdgeInsets.all(5),
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(10),
                color: MyColor.screenBgColor,
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  if (controller.selectedService.id != '-1') ...[
                    _buildColumnWidget(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            MyStrings.selectedService,
                            style: semiBoldDefault.copyWith(
                              fontSize: Dimensions.fontDefault,
                              color: MyColor.getHeadingTextColor(),
                            ),
                          ),
                          spaceDown(Dimensions.space10),
                          Text(
                            '${MyStrings.serviceName.tr} : ${controller.selectedService.name?.tr ?? ''}',
                            style: regularDefault.copyWith(
                              color: MyColor.getBodyTextColor(),
                            ),
                          ),
                          spaceDown(Dimensions.space10),
                          Center(
                            child: MyImageWidget(
                              imageUrl: '${UrlContainer.domainUrl}/${controller.serviceImagePath}/${controller.selectedService.image ?? ''}',
                              boxFit: BoxFit.contain,
                              height: 100,
                              width: 150,
                              errorImageSize: 70,
                            ),
                          ),
                        ],
                      ),
                    ),
                    spaceDown(Dimensions.space15),
                  ],
                  if (controller.pendingVehicleData?.brand != null) ...[
                    _buildColumnWidget(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            MyStrings.selectedBrand,
                            style: semiBoldDefault.copyWith(
                              fontSize: Dimensions.fontDefault,
                              color: MyColor.getHeadingTextColor(),
                            ),
                          ),
                          spaceDown(Dimensions.space10),
                          Text(
                            '${MyStrings.brandName.tr} : ${controller.pendingVehicleData?.brand?.name ?? ''}',
                            style: regularDefault.copyWith(
                              color: MyColor.getBodyTextColor(),
                            ),
                          ),
                          spaceDown(Dimensions.space10),
                          Center(
                            child: MyImageWidget(
                              imageUrl: '${UrlContainer.domainUrl}/${controller.brandImagePath}/${controller.pendingVehicleData?.brand?.image ?? ''}',
                              boxFit: BoxFit.contain,
                              height: 100,
                              width: 100,
                              errorImageSize: 70,
                            ),
                          ),
                        ],
                      ),
                    ),
                    spaceDown(Dimensions.space15),
                  ],
                  if ((controller.pendingVehicleData?.imageSrc ?? '').isNotEmpty) ...[
                    _buildColumnWidget(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            MyStrings.vehicleImage,
                            style: semiBoldDefault.copyWith(
                              fontSize: Dimensions.fontDefault,
                              color: MyColor.getHeadingTextColor(),
                            ),
                          ),
                          spaceDown(Dimensions.space10),
                          Center(
                            child: MyImageWidget(
                              imageUrl: controller.pendingVehicleData?.imageSrc ?? '',
                              boxFit: BoxFit.contain,
                              errorImageSize: 70,
                              height: 150,
                              width: 150,
                            ),
                          ),
                        ],
                      ),
                    ),
                    spaceDown(Dimensions.space15),
                  ],
                  if ((controller.pendingVehicleData?.color?.name ?? '').isNotEmpty) ...[
                    _buildColumnWidget(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            MyStrings.vehicleColor,
                            style: semiBoldDefault.copyWith(
                              fontSize: Dimensions.fontDefault,
                              color: MyColor.getHeadingTextColor(),
                            ),
                          ),
                          spaceDown(Dimensions.space10),
                          Text(
                            StringConverter.removeQuotationAndSpecialCharacterFromString(
                              controller.pendingVehicleData?.color?.name ?? '',
                            ),
                            style: regularDefault.copyWith(
                              color: MyColor.getBodyTextColor(),
                            ),
                          ),
                        ],
                      ),
                    ),
                    spaceDown(Dimensions.space15),
                  ],
                  if ((controller.pendingVehicleData?.model?.name ?? '').isNotEmpty) ...[
                    _buildColumnWidget(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            MyStrings.vehicleModel,
                            style: semiBoldDefault.copyWith(
                              fontSize: Dimensions.fontDefault,
                              color: MyColor.getHeadingTextColor(),
                            ),
                          ),
                          spaceDown(Dimensions.space10),
                          Text(
                            StringConverter.removeQuotationAndSpecialCharacterFromString(
                              controller.pendingVehicleData?.model?.name ?? '',
                            ),
                            style: regularDefault.copyWith(
                              color: MyColor.getBodyTextColor(),
                            ),
                          ),
                        ],
                      ),
                    ),
                    spaceDown(Dimensions.space15),
                  ],
                  if ((controller.pendingVehicleData?.year?.name ?? '').isNotEmpty) ...[
                    _buildColumnWidget(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            MyStrings.vehicleYear,
                            style: semiBoldDefault.copyWith(
                              fontSize: Dimensions.fontDefault,
                              color: MyColor.getHeadingTextColor(),
                            ),
                          ),
                          spaceDown(Dimensions.space10),
                          Text(
                            StringConverter.removeQuotationAndSpecialCharacterFromString(
                              controller.pendingVehicleData?.year?.name ?? '',
                            ),
                            style: regularDefault.copyWith(
                              color: MyColor.getBodyTextColor(),
                            ),
                          ),
                        ],
                      ),
                    ),
                    spaceDown(Dimensions.space15),
                  ],
                  if (controller.vehicleDynamicDataList.isNotEmpty)
                    ListView.separated(
                      separatorBuilder: (context, index) {
                        return spaceDown(Dimensions.space15);
                      },
                      shrinkWrap: true,
                      physics: const NeverScrollableScrollPhysics(),
                      itemCount: controller.vehicleDynamicDataList.length,
                      itemBuilder: (context, index) {
                        final item = controller.vehicleDynamicDataList[index];
                        return _buildColumnWidget(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                item.name ?? '',
                                style: semiBoldDefault.copyWith(
                                  fontSize: Dimensions.fontDefault,
                                  color: MyColor.getHeadingTextColor(),
                                ),
                              ),
                              spaceDown(Dimensions.space10),
                              if (item.type == 'file') ...[
                                GestureDetector(
                                  onTap: () {
                                    final String url = '${UrlContainer.domainUrl}/${controller.vehicleFilePath}/${item.value.toString()}';
                                    printX(url);
                                    showDialog(
                                      context: context,
                                      builder: (context) {
                                        return DownloadingDialog(
                                          url: url,
                                          fileName: MyStrings.kycData,
                                        );
                                      },
                                    );
                                  },
                                  child: Row(
                                    children: [
                                      const Icon(
                                        Icons.file_download,
                                        size: 17,
                                        color: MyColor.primaryColor,
                                      ),
                                      const SizedBox(width: 12),
                                      Text(
                                        MyStrings.attachment.tr,
                                        style: regularDefault.copyWith(
                                          color: MyColor.primaryColor,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ] else ...[
                                Text(
                                  StringConverter.removeQuotationAndSpecialCharacterFromString(
                                    item.value ?? '',
                                  ),
                                  style: regularDefault.copyWith(
                                    color: MyColor.getBodyTextColor(),
                                  ),
                                ),
                              ],
                            ],
                          ),
                        );
                      },
                    ),
                ],
              ),
            ),
          ],
        );
      },
    );
  }

  Widget _buildColumnWidget({required Widget child}) {
    return InnerShadowContainer(
      width: double.infinity,
      backgroundColor: MyColor.textFieldBgColor,
      borderRadius: Dimensions.largeRadius,
      blur: 6,
      offset: const Offset(3, 3),
      shadowColor: MyColor.colorBlack.withValues(alpha: 0.04),
      isShadowTopLeft: true,
      isShadowBottomRight: true,
      alignment: AlignmentDirectional.centerStart,
      padding: const EdgeInsets.symmetric(
        horizontal: Dimensions.space10,
        vertical: Dimensions.space15,
      ),
      child: child,
    );
  }
}
