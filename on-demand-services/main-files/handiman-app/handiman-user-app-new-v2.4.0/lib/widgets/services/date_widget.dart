import '../../utils/basic_screen_imports.dart';
import '/widgets/text_labels/title_heading5_widget.dart';

class DateWidget extends StatelessWidget {
  const DateWidget(
      {super.key,
      this.onTap,
      required this.date,
      required this.month,
      required this.isSelect});

  final void Function()? onTap;
  final String date, month;
  final bool isSelect;

  @override
  Widget build(BuildContext context) {
    bool isTablet() {
      return MediaQuery.sizeOf(context).shortestSide >= 650;
    }

    return GestureDetector(
      onTap: onTap,
      child: Container(
        margin: EdgeInsets.only(right: Dimensions.widthSize),
        height: isTablet()
            ? MediaQuery.sizeOf(context).height * 0.12
            : MediaQuery.sizeOf(context).height * 0.089,
        width: MediaQuery.sizeOf(context).width * 0.193,
        decoration: BoxDecoration(
          color: isSelect
              ? Theme.of(context).primaryColor
              : CustomColor.primaryInputTextFieldColor,
          borderRadius: BorderRadius.all(
            Radius.circular(
              Dimensions.radius,
            ),
          ),
        ),
        child: Column(
          crossAxisAlignment: crossCenter,
          mainAxisAlignment: mainCenter,
          children: [
            TitleHeading2Widget(
              text: date,
              color: isSelect
                  ? CustomColor.whiteColor
                  : CustomColor.primaryLightTextColor,
            ),
            TitleHeading5Widget(
              text: month,
              color: isSelect
                  ? CustomColor.whiteColor
                  : CustomColor.primaryLightTextColor,
              fontWeight: FontWeight.w500,
            ),
          ],
        ),
      ),
    );
  }
}
