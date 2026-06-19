import 'package:dotted_line/dotted_line.dart';
import '/widgets/text_labels/title_heading5_widget.dart';

import '../../utils/basic_screen_imports.dart';

// ignore_for_file: must_be_immutable
class ServiceWidget extends StatelessWidget {
  ServiceWidget(
      {super.key,
      this.onTap,
      required this.isShowingButton,
      required this.text1,
      required this.text2,
      required this.text3,
      required this.text4,
      required this.order,
      required this.status,
      required this.placed,
      required this.price,
      required this.quantity});

  final void Function()? onTap;

  bool isShowingButton = true;
  RxInt number = 0.obs;
  final String text1,
      text2,
      text3,
      text4,
      order,
      status,
      placed,
      price,
      quantity;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: EdgeInsets.symmetric(
        horizontal: Dimensions.widthSize,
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
              Column(
                crossAxisAlignment: crossStart,
                children: [
                  Row(
                    children: [
                      TitleHeading4Widget(
                        text: text1,
                        fontWeight: FontWeight.w600,
                      ),
                      horizontalSpace(Dimensions.widthSize * 0.5),
                      TitleHeading4Widget(
                        text: order,
                        color: Theme.of(context).primaryColor,
                        fontWeight: FontWeight.w600,
                      ),
                      horizontalSpace(Dimensions.widthSize * 0.5),
                      Container(
                        width: Dimensions.widthSize * 0.5,
                        height: Dimensions.heightSize * 0.5,
                        decoration: BoxDecoration(
                          shape: BoxShape.circle,
                          color: status == "Rejected"
                              ? CustomColor.redColor
                              : status == "Completed"
                                  ? CustomColor.greenColor
                                  : CustomColor.yellowColor,
                        ),
                      ),
                      horizontalSpace(Dimensions.widthSize * 0.5),
                      TitleHeading5Widget(
                        text: status,
                        fontWeight: FontWeight.w500,
                      )
                    ],
                  ),
                  TitleHeading5Widget(
                    fontSize: Dimensions.headingTextSize6,
                    text: placed,
                    fontWeight: FontWeight.w500,
                    color: CustomColor.secondaryLightTextColor,
                  ),
                ],
              ),
            ],
          ),
          verticalSpace(Dimensions.heightSize),
          const DottedLine(
            dashColor: CustomColor.hintTextColor,
          ),
          verticalSpace(Dimensions.heightSize),
          Row(
            mainAxisAlignment: mainSpaceBet,
            children: [
              Column(
                mainAxisAlignment: mainStart,
                crossAxisAlignment: crossStart,
                children: [
                  SizedBox(
                    width: MediaQuery.sizeOf(context).width * 0.5,
                    child: TitleHeading4Widget(
                      text: text3,
                      fontWeight: FontWeight.w600,
                      maxLines: 2,
                      textOverflow: TextOverflow.ellipsis,
                    ),
                  ),
                  TitleHeading5Widget(
                    text: text4,
                    color: CustomColor.secondaryLightTextColor,
                    fontWeight: FontWeight.w500,
                  )
                ],
              ),
              Column(
                mainAxisAlignment: mainEnd,
                crossAxisAlignment: crossEnd,
                children: [
                  TitleHeading4Widget(
                    text: price,
                    fontWeight: FontWeight.w600,
                    color: Theme.of(context).primaryColor,
                  ),
                  TitleHeading5Widget(
                    text: quantity,
                    color: CustomColor.secondaryLightTextColor,
                    fontWeight: FontWeight.w500,
                  )
                ],
              ),
            ],
          )
        ],
      ),
    );
  }
}
