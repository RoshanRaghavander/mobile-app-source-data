import '../../utils/basic_screen_imports.dart';
import '/widgets/text_labels/title_heading5_widget.dart';

class ServiceItemWidget extends StatelessWidget {
  const ServiceItemWidget(
      {super.key,
      required this.imagePath,
      required this.text,
      this.onTap,
      required this.color,
      required this.color1,
      required this.color2});

  final String imagePath;
  final String text;
  final void Function()? onTap;
  final Color color, color1, color2;

  @override
  Widget build(BuildContext context) {
    bool isTablet() {
      return MediaQuery.sizeOf(context).shortestSide >= 650;
    }

    return GestureDetector(
      onTap: onTap,
      child: Container(
        width: 95.w,
        height: isTablet() ? 100.h : 75.h,
        padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 0.2),
        margin: EdgeInsets.symmetric(
            horizontal: Dimensions.marginSizeHorizontal * 0.2),
        decoration: BoxDecoration(
          color: color,
          borderRadius: BorderRadius.all(
            Radius.circular(Dimensions.radius * 0.6),
          ),
        ),
        child: Column(
          mainAxisAlignment: mainCenter,
          crossAxisAlignment: crossCenter,
          children: [
            Image.network(
              imagePath,
              height: 20.h,
              color: color1,
            ),
            verticalSpace(Dimensions.heightSize * 0.5),
            TitleHeading5Widget(
              text: text,
              textAlign: TextAlign.center,
              fontWeight: FontWeight.w500,
              color: color2,
              fontSize: Dimensions.headingTextSize6,
            )
          ],
        ),
      ),
    );
  }
}
