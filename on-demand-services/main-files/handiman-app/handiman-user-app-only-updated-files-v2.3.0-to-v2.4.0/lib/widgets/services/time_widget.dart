import '../../utils/basic_screen_imports.dart';

class TimeWidget extends StatelessWidget {
  const TimeWidget(
      {super.key, required this.time, required this.isSelect, this.onTap});

  final String time;
  final bool isSelect;
  final void Function()? onTap;

  @override
  Widget build(BuildContext context) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        width: MediaQuery.sizeOf(context).width * 0.42,
        margin: EdgeInsets.only(right: Dimensions.widthSize),
        height: Dimensions.heightSize * 4.33,
        decoration: BoxDecoration(
          color: isSelect
              ? Theme.of(context).primaryColor
              : CustomColor.primaryInputTextFieldColor,
          borderRadius: BorderRadius.all(
            Radius.circular(Dimensions.radius * 0.5),
          ),
        ),
        child: Center(
          child: TitleHeading4Widget(
            text: time,
            fontWeight: FontWeight.w500,
            fontSize: Dimensions.headingTextSize5,
            color: isSelect
                ? CustomColor.whiteColor
                : CustomColor.secondaryLightTextColor,
          ),
        ),
      ),
    );
  }
}
