import 'package:cached_network_image/cached_network_image.dart';
import '/widgets/text_labels/title_heading5_widget.dart';
import 'package:shimmer/shimmer.dart';

import '../../utils/basic_screen_imports.dart';

class TrendingItemWidget extends StatelessWidget {
  const TrendingItemWidget(
      {super.key,
      required this.imagePath,
      required this.title,
      required this.subtitle,
      required this.price,
      this.onTap});

  final String imagePath, title, subtitle, price;
  final void Function()? onTap;

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        width: MediaQuery.sizeOf(context).width * 0.48,
        decoration: BoxDecoration(
          color: CustomColor.primaryInputTextFieldColor,
          borderRadius: BorderRadius.only(
            bottomLeft: Radius.circular(Dimensions.radius * 0.7),
            bottomRight: Radius.circular(Dimensions.radius * 0.7),
          ),
        ),
        child: Column(
          crossAxisAlignment: crossStart,
          mainAxisAlignment: mainStart,
          children: [
            CachedNetworkImage(
              imageUrl: imagePath,
              height: 110.h,
              width: MediaQuery.sizeOf(context).width * 0.48,
              fit: BoxFit.cover,
              imageBuilder: (context, imageProvider) {
                return Container(
                  height: 110.h,
                  width: MediaQuery.sizeOf(context).width * 0.48,
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.all(
                      Radius.circular(
                        Dimensions.radius,
                      ),
                    ),
                    image: DecorationImage(
                      image: imageProvider,
                      fit: BoxFit.cover,
                    ),
                  ),
                );
              },
              placeholder: (context, url) {
                return Shimmer.fromColors(
                  baseColor: CustomColor.primaryLightColor,
                  highlightColor:
                      CustomColor.primaryLightColor.withValues(alpha:0.3),
                  child: Container(
                    height: 110.h,
                    width: MediaQuery.sizeOf(context).width * 0.48,
                    decoration: BoxDecoration(
                      color: CustomColor.primaryLightColor,
                      borderRadius: BorderRadius.all(
                        Radius.circular(
                          Dimensions.radius,
                        ),
                      ),
                    ),
                  ),
                );
              },
            ),
            Padding(
              padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize),
              child: Column(
                crossAxisAlignment: crossStart,
                children: [
                  verticalSpace(Dimensions.heightSize * 0.5),
                  Row(
                    children: [
                      SizedBox(
                        width: MediaQuery.sizeOf(context).width * 0.4,
                        child: TitleHeading5Widget(
                          text: title,
                          textOverflow: TextOverflow.ellipsis,
                          maxLines: 2,
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                    ],
                  ),
                  Row(
                    mainAxisAlignment: mainSpaceBet,
                    children: [
                      TitleHeading5Widget(
                        text: subtitle,
                        fontWeight: FontWeight.w500,
                        fontSize: Dimensions.headingTextSize6,
                        color: CustomColor.secondaryLightTextColor,
                      ),
                      TitleHeading5Widget(
                        text: price,
                        color: CustomColor.primaryLightColor,
                      )
                    ],
                  ),
                ],
              ),
            )
          ],
        ),
      ).paddingOnly(right: Dimensions.widthSize),
    );
  }
}
