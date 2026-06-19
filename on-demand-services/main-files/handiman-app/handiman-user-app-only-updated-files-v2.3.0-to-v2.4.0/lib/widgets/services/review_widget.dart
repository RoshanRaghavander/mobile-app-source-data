import '/widgets/text_labels/title_heading5_widget.dart';

import '../../utils/basic_screen_imports.dart';

class ReviewWidget extends StatelessWidget {
  const ReviewWidget(
      {super.key,
      required this.image,
      required this.review,
      required this.name});

  final String image, review, name;

  @override
  Widget build(BuildContext context) {
    return Container(
      width: MediaQuery.sizeOf(context).width * 0.55,
      height: MediaQuery.sizeOf(context).height * 1.35,
      margin: EdgeInsets.only(right: Dimensions.widthSize),
      padding: EdgeInsets.symmetric(
          horizontal: Dimensions.widthSize * 0.9,
          vertical: Dimensions.heightSize * 0.75),
      decoration: BoxDecoration(
          borderRadius: BorderRadius.all(
            Radius.circular(Dimensions.radius * 0.6),
          ),
          color: CustomColor.primaryInputTextFieldColor),
      child: Row(
        crossAxisAlignment: crossStart,
        children: [
          Container(
            height: 42.h,
            width: 42.h,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.all(
                Radius.circular(Dimensions.radius),
              ),
              image: DecorationImage(
                  image: NetworkImage(image), fit: BoxFit.cover),
            ),
          ),
          horizontalSpace(Dimensions.widthSize * 0.7),
          Column(
            crossAxisAlignment: crossStart,
            children: [
              SizedBox(
                width: MediaQuery.sizeOf(context).width * 0.35,
                child: TitleHeading5Widget(
                  text: name,
                  textOverflow: TextOverflow.ellipsis,
                  maxLines: 2,
                  fontWeight: FontWeight.w600,
                ),
              ),
              SizedBox(
                width: MediaQuery.sizeOf(context).width * 0.35,
                child: TitleHeading5Widget(
                  text: review,
                  maxLines: 5,
                  textOverflow: TextOverflow.ellipsis,
                  fontWeight: FontWeight.w500,
                  fontSize: Dimensions.headingTextSize6,
                  color: CustomColor.secondaryLightTextColor,
                ),
              ),
            ],
          )
        ],
      ),
    );
  }
}
