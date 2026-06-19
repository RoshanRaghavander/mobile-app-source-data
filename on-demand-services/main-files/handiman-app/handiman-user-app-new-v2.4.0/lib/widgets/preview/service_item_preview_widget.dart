import 'package:dotted_line/dotted_line.dart';
import '/widgets/text_labels/title_heading5_widget.dart';

import '../../utils/basic_screen_imports.dart';

class ServiceItemPreviewWidget extends StatelessWidget {
  ServiceItemPreviewWidget(
      {super.key,
      this.onTap,
      required this.text1,
      required this.text2,
      required this.text3,
      required this.text4});

  final void Function()? onTap;

  final RxInt number = 0.obs;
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
          Row(
            children: [
              SizedBox(
                width: MediaQuery.sizeOf(context).width * 0.7,
                child: TitleHeading3Widget(
                  text: text1,
                  maxLines: 2,
                  textOverflow: TextOverflow.ellipsis,
                ),
              ),
              horizontalSpace(Dimensions.widthSize),
            ],
          ),
          TitleHeading5Widget(
            fontSize: Dimensions.headingTextSize6,
            text: text2,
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
              TitleHeading5Widget(
                text: text3,
                color: CustomColor.secondaryLightTextColor,
              ),
              TitleHeading3Widget(
                text: text4,
                color: Theme.of(context).primaryColor,
              )
            ],
          )
        ],
      ),
    );
  }
}
