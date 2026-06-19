import 'package:dotted_line/dotted_line.dart';
import '/widgets/text_labels/title_heading5_widget.dart';

import '../../utils/basic_screen_imports.dart';

class OrderSummaryWidget extends StatelessWidget {
  const OrderSummaryWidget(
      {super.key,
      required this.text1,
      required this.text2,
      required this.text3,
      required this.text4,
      required this.heading1,
      required this.heading2,
      required this.heading3,
      required this.text5});

  final String text1, text2, text3, text4, text5;
  final String heading1, heading2, heading3;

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
          TitleHeading3Widget(text: text1),
          verticalSpace(Dimensions.heightSize * 0.75),
          const DottedLine(
            dashColor: CustomColor.hintTextColor,
          ),
          verticalSpace(Dimensions.heightSize * 0.75),
          _buildRowWidget(context, heading1, text2),
          _buildRowWidget(context, heading2, text3),
          _buildRowWidget(context, heading3, text4),
          verticalSpace(Dimensions.heightSize * 0.75),
          const DottedLine(
            dashColor: CustomColor.hintTextColor,
          ),
          verticalSpace(Dimensions.heightSize * 0.75),
          _buildRowWidgetNew(context, Strings.amountTobePaid, text5),
        ],
      ),
    );
  }

  Widget _buildRowWidget(BuildContext context, String text1, text2) {
    return Row(
      mainAxisAlignment: mainSpaceBet,
      children: [
        text1 == ''
            ? Container()
            : TitleHeading5Widget(
                text: text1,
                fontWeight: FontWeight.w500,
                color: CustomColor.secondaryLightTextColor,
              ),
        text2 == ''
            ? Container()
            : TitleHeading3Widget(
                text: text2,
                fontSize: Dimensions.headingTextSize5,
              )
      ],
    ).paddingOnly(bottom: Dimensions.heightSize * 0.75);
  }

  Widget _buildRowWidgetNew(BuildContext context, String text1, text2) {
    return Row(
      mainAxisAlignment: mainSpaceBet,
      children: [
        TitleHeading3Widget(
          text: text1,
          fontWeight: FontWeight.w600,
          fontSize: Dimensions.headingTextSize5,
        ),
        TitleHeading3Widget(
          text: text2,
          fontSize: Dimensions.headingTextSize5,
          color: Theme.of(context).primaryColor,
        )
      ],
    ).paddingOnly(bottom: Dimensions.heightSize * 0.75);
  }
}
