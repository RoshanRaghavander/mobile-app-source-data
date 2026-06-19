import 'package:dotted_line/dotted_line.dart';
import 'package:material_symbols_icons/symbols.dart';

import '../../utils/basic_screen_imports.dart';
import '/widgets/text_labels/title_heading5_widget.dart';

class CartItemWidget extends StatelessWidget {
  const CartItemWidget(
      {super.key,
      this.onTap,
      required this.isShowingButton,
      required this.number,
      this.onTapPlus,
      this.onTapMinus,
      required this.service,
      required this.serviceTitle,
      required this.price});

  final void Function()? onTap;
  final void Function()? onTapPlus;
  final void Function()? onTapMinus;

  final bool isShowingButton;
  final int number;
  final String service, serviceTitle, price;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: EdgeInsets.symmetric(
        horizontal: Dimensions.widthSize * 2,
        vertical: Dimensions.heightSize,
      ),
      margin: EdgeInsets.symmetric(vertical: Dimensions.heightSize * 0.5),
      decoration: BoxDecoration(
        color: CustomColor.primaryInputTextFieldColor,
        borderRadius: BorderRadius.all(
          Radius.circular(Dimensions.radius),
        ),
      ),
      child: Column(
        crossAxisAlignment: crossStart,
        children: [
          TitleHeading3Widget(text: service),
          TitleHeading5Widget(
            fontSize: Dimensions.headingTextSize6,
            text: serviceTitle,
            fontWeight: FontWeight.w500,
            color: CustomColor.secondaryLightTextColor,
          ),
          verticalSpace(Dimensions.heightSize),
          const DottedLine(
            dashColor: CustomColor.hintTextColor,
          ),
          verticalSpace(Dimensions.heightSize),
          Row(
            mainAxisAlignment: mainSpaceBet,
            children: [
              TitleHeading3Widget(
                text: price,
                color: Theme.of(context).primaryColor,
              ),
              Visibility(
                  child: isShowingButton
                      ? Row(
                          children: [
                            _plusMinusWidget(
                              context,
                              Symbols.remove,
                              onTapMinus,
                            ),
                            Container(
                              padding: EdgeInsets.symmetric(
                                  horizontal: Dimensions.widthSize),
                              margin: EdgeInsets.symmetric(
                                  horizontal: Dimensions.widthSize * 0.4),
                              height: 24.h,
                              decoration: BoxDecoration(
                                  borderRadius: BorderRadius.all(
                                    Radius.circular(Dimensions.radius * 0.33),
                                  ),
                                  border: Border.all(
                                      color: Theme.of(context).primaryColor)),
                              child: Row(
                                children: [
                                  TitleHeading5Widget(
                                    text: number.toString(),
                                    fontWeight: FontWeight.w500,
                                    fontSize: Dimensions.headingTextSize6 * 1.2,
                                    color: Theme.of(context).primaryColor,
                                  ),
                                ],
                              ),
                            ),
                            _plusMinusWidget(context, Symbols.add, onTapPlus),
                          ],
                        )
                      : GestureDetector(
                          onTap: onTap,
                          child: Container(
                            width: Dimensions.widthSize * 6.5,
                            height: Dimensions.heightSize * 2,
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
                                fontSize: Dimensions.headingTextSize5,
                                fontWeight: FontWeight.w600,
                                color: CustomColor.whiteColor,
                              ),
                            ),
                          ),
                        )),
            ],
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
        height: 24.h,
        width: 24.w,
        decoration: BoxDecoration(
          color: Theme.of(context).primaryColor,
          borderRadius: BorderRadius.all(
            Radius.circular(Dimensions.radius * 0.33),
          ),
        ),
        child: Icon(
          icon,
          color: CustomColor.whiteColor,
        ),
      ),
    );
  }
}
