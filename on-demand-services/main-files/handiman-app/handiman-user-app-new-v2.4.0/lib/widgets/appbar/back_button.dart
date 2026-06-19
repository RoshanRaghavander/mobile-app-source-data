import '../../utils/basic_widget_imports.dart';

class BackButtonWidget extends StatelessWidget {
  const BackButtonWidget({super.key, required this.onTap});

  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    bool isTablet() {
      return MediaQuery.sizeOf(context).shortestSide >= 650;
    }

    return IconButton(
      onPressed: onTap,
      icon: Container(
        height: 24.h,
        width: 30.w,
        decoration: BoxDecoration(
          shape: BoxShape.circle,
          color: Theme.of(context).primaryColor,
        ),
        child: Row(
          mainAxisAlignment: mainCenter,
          children: [
            SizedBox(
              width: isTablet() ? 3.w : 7.w,
            ),
            Icon(
              Icons.arrow_back_ios,
              color: Colors.white,
              size: Dimensions.iconSizeDefault * 0.75,
            ),
          ],
        ),
      ),
    );
  }
}
