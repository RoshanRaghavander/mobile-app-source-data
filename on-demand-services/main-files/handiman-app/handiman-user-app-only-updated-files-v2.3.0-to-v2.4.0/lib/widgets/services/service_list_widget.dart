import 'package:shimmer/shimmer.dart';

import '/widgets/text_labels/title_heading5_widget.dart';
import 'package:material_symbols_icons/symbols.dart';
import 'package:cached_network_image/cached_network_image.dart';
import '../../utils/basic_screen_imports.dart';

class ServiceListWidget extends StatelessWidget {
  const ServiceListWidget(
      {super.key,
      this.onTap,
      this.onTapPlus,
      this.onTapMinus,
      required this.isShowingButton,
      required this.number,
      this.onTapWhole,
      required this.image,
      required this.amount,
      required this.title,
      required this.subtitle});

  final void Function()? onTap;
  final void Function()? onTapWhole;
  final void Function()? onTapPlus;
  final void Function()? onTapMinus;

  final bool isShowingButton;
  final RxInt number;
  final String image, amount, title, subtitle;

  @override
  Widget build(BuildContext context) {
    bool isTablet() {
      return MediaQuery.sizeOf(context).shortestSide >= 650;
    }

    return GestureDetector(
      onTap: onTapWhole,
      child: Row(
        children: [
          CachedNetworkImage(
            imageUrl: image,
            height: isTablet() ? 100.h : 75.h,
            width: isTablet() ? 100.h : 75.h,
            fit: BoxFit.cover,
            imageBuilder: (context, imageProvider) {
              return Container(
                width: 75.h,
                height: 75.h,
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
                highlightColor: CustomColor.primaryLightColor.withValues(alpha:0.3),
                child: Container(
                  width: 75.h,
                  height: 75.h,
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
          horizontalSpace(Dimensions.widthSize * 0.7),
          SizedBox(
            height: isTablet() ? 100.h : 75.h,
            child: Column(
              crossAxisAlignment: crossStart,
              mainAxisAlignment: mainSpaceBet,
              children: [
                SizedBox(
                  width: MediaQuery.sizeOf(context).width * 0.35,
                  child: TitleHeading5Widget(
                    text: title,
                    fontWeight: FontWeight.w500,
                    maxLines: 1,
                    textOverflow: TextOverflow.ellipsis,
                  ),
                ),
                SizedBox(
                  width: MediaQuery.sizeOf(context).width * 0.35,
                  child: TitleHeading5Widget(
                    text: subtitle,
                    fontWeight: FontWeight.w500,
                    maxLines: 2,
                    textOverflow: TextOverflow.ellipsis,
                    fontSize: Dimensions.headingTextSize6,
                    color: CustomColor.secondaryLightTextColor,
                  ),
                ),
                Row(
                  mainAxisAlignment: mainSpaceBet,
                  children: [
                    TitleHeading5Widget(
                      text: amount,
                      color: CustomColor.primaryLightColor,
                      fontWeight: FontWeight.w600,
                      fontSize: Dimensions.headingTextSize6,
                    ),
                    isShowingButton
                        ? horizontalSpace(Dimensions.widthSize * 2.5)
                        : horizontalSpace(Dimensions.widthSize * 4),
                    Visibility(
                      child: isShowingButton
                          ? Row(
                              children: [
                                _plusMinusWidget(
                                    context, Symbols.remove, onTapMinus),
                                Container(
                                  padding: EdgeInsets.symmetric(
                                      horizontal: Dimensions.widthSize * 0.65),
                                  margin: EdgeInsets.symmetric(
                                      horizontal: Dimensions.widthSize * 0.2),
                                  height: isTablet() ? 25.h : 18.h,
                                  decoration: BoxDecoration(
                                      borderRadius: BorderRadius.all(
                                        Radius.circular(
                                            Dimensions.radius * 0.33),
                                      ),
                                      border: Border.all(
                                          color:
                                              Theme.of(context).primaryColor)),
                                  child: Center(
                                    child: TitleHeading5Widget(
                                      text: number.toString(),
                                      fontWeight: FontWeight.w500,
                                      fontSize:
                                          Dimensions.headingTextSize6 * 1.2,
                                      color: Theme.of(context).primaryColor,
                                    ),
                                  ),
                                ),
                                _plusMinusWidget(
                                    context, Symbols.add, onTapPlus),
                              ],
                            )
                          : GestureDetector(
                              onTap: onTap,
                              child: Container(
                                width: Dimensions.widthSize * 5,
                                height: isTablet() ? 25.h : 18.h,
                                decoration: BoxDecoration(
                                  color: Theme.of(context).primaryColor,
                                  borderRadius: BorderRadius.all(
                                    Radius.circular(
                                      Dimensions.radius * 0.33,
                                    ),
                                  ),
                                ),
                                child: Center(
                                  child: TitleHeading5Widget(
                                    text: Strings.add,
                                    fontSize: Dimensions.headingTextSize6,
                                    fontWeight: FontWeight.w600,
                                    color: CustomColor.whiteColor,
                                  ),
                                ),
                              ),
                            ),
                    ),
                  ],
                ),
                Container(
                  width: MediaQuery.sizeOf(context).width * 0.35,
                  height: 1,
                  color: CustomColor.primaryLightTextColor.withValues(alpha:.10),
                )
              ],
            ),
          )
        ],
      ),
    );
  }

  GestureDetector _plusMinusWidget(
      BuildContext context, IconData icon, void Function()? onTap1) {
    return GestureDetector(
      onTap: onTap1,
      child: Container(
        height: 18.h,
        width: 18.w,
        decoration: BoxDecoration(
          color: Theme.of(context).primaryColor,
          borderRadius: BorderRadius.all(
            Radius.circular(Dimensions.radius * 0.33),
          ),
        ),
        child: Icon(
          icon,
          size: Dimensions.iconSizeSmall,
          color: CustomColor.whiteColor,
        ),
      ),
    );
  }
}
