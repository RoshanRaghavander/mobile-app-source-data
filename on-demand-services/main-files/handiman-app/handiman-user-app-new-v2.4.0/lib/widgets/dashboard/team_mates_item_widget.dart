import 'package:transparent_image/transparent_image.dart';

import '../../utils/basic_screen_imports.dart';
import '/widgets/text_labels/title_heading5_widget.dart';

class TeamMatesItemWidget extends StatelessWidget {
  const TeamMatesItemWidget(
      {super.key,
      required this.image,
      required this.name,
      required this.occupation});

  final String image, name, occupation;

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        CircleAvatar(
          radius: Dimensions.radius * 4.1,
          backgroundColor: Theme.of(context).primaryColor,
          child: CircleAvatar(
            radius: Dimensions.radius * 3.8,
            backgroundColor: Theme.of(context).primaryColor,
            child: ClipOval(
              child: FadeInImage.memoryNetwork(
                placeholder: kTransparentImage,
                image: image,
                fit: BoxFit.cover,
                height: 85.h,
                width: 85.h,
              ),
            ),
          ),
        ),
        // CircleAvatar(
        //   radius: Dimensions.radius * 4.1,
        //   backgroundColor: Theme.of(context).primaryColor,
        //   child: CircleAvatar(
        //     radius: Dimensions.radius * 3.8,
        //     backgroundImage: NetworkImage(image),
        //   ),
        // ),
        verticalSpace(Dimensions.heightSize * 0.7),
        TitleHeading5Widget(
          text: name,
          fontWeight: FontWeight.w500,
        ),
        TitleHeading5Widget(
          text: occupation,
          fontWeight: FontWeight.w500,
          fontSize: Dimensions.headingTextSize6,
          color: CustomColor.secondaryLightTextColor,
        ),
      ],
    ).paddingOnly(right: Dimensions.widthSize);
  }
}
