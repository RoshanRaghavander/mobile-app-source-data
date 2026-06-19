import 'package:dotted_line/dotted_line.dart';

import '../../utils/basic_screen_imports.dart';
import '/widgets/text_labels/title_heading5_widget.dart';

class ProductDetailsWidget extends StatelessWidget {
  const ProductDetailsWidget(
      {super.key,
      required this.text1,
      required this.text2,
      required this.text3,
      required this.text4});

  final String text1, text2, text3, text4;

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
          _buildRowWidget(context, Strings.name, text2),
          _buildRowWidget(context, Strings.quantity, text3),
          _buildRowWidget(context, Strings.weight, text4),
        ],
      ),
    );
  }

  Widget _buildRowWidget(BuildContext context, String text1, text2) {
    return Row(
      mainAxisAlignment: mainSpaceBet,
      children: [
        TitleHeading5Widget(
          text: text1,
          fontWeight: FontWeight.w500,
          color: CustomColor.secondaryLightTextColor,
        ),
        TitleHeading3Widget(
          text: text2,
          fontSize: Dimensions.headingTextSize5,
        )
      ],
    ).paddingOnly(bottom: Dimensions.heightSize * 0.75);
  }
}
