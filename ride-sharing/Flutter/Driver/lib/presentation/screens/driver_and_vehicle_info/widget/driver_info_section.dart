import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:ovoride_driver/core/helper/string_format_helper.dart';
import 'package:ovoride_driver/core/utils/dimensions.dart';
import 'package:ovoride_driver/core/utils/my_color.dart';
import 'package:ovoride_driver/core/utils/style.dart';
import 'package:ovoride_driver/core/utils/url_container.dart';
import 'package:ovoride_driver/data/model/kyc/kyc_pending_data_model.dart';
import 'package:ovoride_driver/presentation/components/card/inner_shadow_container.dart';
import 'package:ovoride_driver/presentation/components/file_download_dialog/download_dialogue.dart';

class DriverInfoSection extends StatelessWidget {
  const DriverInfoSection({
    super.key,
    required this.sectionTitle,
    required this.items,
    required this.filePath,
  });

  final String sectionTitle;
  final List<KycPendingData> items;
  final String filePath;

  @override
  Widget build(BuildContext context) {
    final visibleItems = items.where((item) => item.value != null && item.value!.isNotEmpty).toList();

    if (visibleItems.isEmpty) {
      return const SizedBox.shrink();
    }

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Container(
          margin: const EdgeInsets.all(5),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(10),
            color: MyColor.screenBgColor,
          ),
          child: ListView.separated(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            separatorBuilder: (context, index) => const SizedBox(height: Dimensions.space15),
            itemCount: visibleItems.length,
            itemBuilder: (context, index) {
              final item = visibleItems[index];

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
                  vertical: Dimensions.space10,
                ),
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
                    const SizedBox(height: Dimensions.space5),
                    if (item.type == 'file') ...[
                      GestureDetector(
                        onTap: () {
                          final String url = _buildFileUrl(filePath, item.value ?? '');
                          printX(url);
                          showDialog(
                            context: context,
                            builder: (context) => DownloadingDialog(
                              url: url,
                              fileName: 'KYC Data',
                            ),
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
                              'Attachment'.tr,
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
        ),
      ],
    );
  }

  String _buildFileUrl(String path, String fileName) {
    final String normalizedPath = path.replaceFirst(RegExp(r'^/+'), '').replaceFirst(RegExp(r'/+$'), '');
    return '${UrlContainer.domainUrl}/$normalizedPath/$fileName';
  }
}
