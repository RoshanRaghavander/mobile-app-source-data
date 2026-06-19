import '../../utils/basic_screen_imports.dart';
import '/widgets/text_labels/title_heading5_widget.dart';

class PickupHistoryCard extends StatelessWidget {
  const PickupHistoryCard(
      {super.key,
      required this.date,
      required this.month,
      required this.status,
      required this.pickupId,
      required this.amount});

  final String date, month, status, pickupId, amount;

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: EdgeInsets.symmetric(vertical: Dimensions.heightSize * 0.5),
      padding: EdgeInsets.symmetric(
          horizontal: Dimensions.widthSize * 1.3,
          vertical: Dimensions.heightSize),
      decoration: BoxDecoration(
        color: CustomColor.primaryInputTextFieldColor,
        borderRadius: BorderRadius.all(
          Radius.circular(Dimensions.radius),
        ),
      ),
      child: Row(
        children: [
          Container(
            padding: EdgeInsets.all(Dimensions.paddingSize * 0.2),
            decoration: BoxDecoration(
              color: CustomColor.whiteColor,
              borderRadius: BorderRadius.all(
                Radius.circular(Dimensions.radius),
              ),
            ),
            child: Column(
              children: [
                TitleHeading1Widget(text: date),
                TitleHeading5Widget(
                  text: month,
                  fontSize: Dimensions.headingTextSize6,
                ),
              ],
            ),
          ),
          horizontalSpace(Dimensions.widthSize),
          Column(
            crossAxisAlignment: crossStart,
            children: [
              TitleHeading3Widget(text: pickupId),
              Row(
                children: [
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
                  horizontalSpace(Dimensions.widthSize * 0.4),
                  TitleHeading5Widget(
                    text: status,
                    fontSize: Dimensions.headingTextSize6,
                    fontWeight: FontWeight.w500,
                  )
                ],
              )
            ],
          ),
          const Spacer(),
          TitleHeading3Widget(
            text: amount,
            color: Theme.of(context).primaryColor,
          )
        ],
      ),
    );
  }
}
