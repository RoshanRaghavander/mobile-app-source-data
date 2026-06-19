import 'package:dropdown_button2/dropdown_button2.dart';

import 'package:google_fonts/google_fonts.dart';
import 'package:handiman/utils/basic_screen_imports.dart';


import 'language_controller.dart';

class ChangeLanguageWidget extends StatelessWidget {
  ChangeLanguageWidget({super.key, this.isHome = false});

  final bool isHome;
  final _languageController = Get.find<LanguageController>();

  @override
  Widget build(BuildContext context) {
    return Obx(
      () => !isHome
          ? _dropDown(context)
          : Container(
              alignment: Alignment.center,
              padding: EdgeInsets.symmetric(
                horizontal: Dimensions.paddingSize * 0.5,
              ),
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(Dimensions.radius),
              ),
              child: _dropDown(context),
            ),
    );
  }

  DropdownButton2<String> _dropDown(BuildContext context) {
    return DropdownButton2<String>(
      hint: Text(
        _languageController.selectedLanguage.value.toUpperCase(),
        overflow: TextOverflow.ellipsis,

        style: GoogleFonts.inter(
          fontSize: Dimensions.headingTextSize4,
          fontWeight: FontWeight.w500,
          color: Get.isDarkMode
              ? CustomColor.primaryDarkTextColor.withValues(alpha:.30)
              : CustomColor.primaryLightTextColor,
        ),
      ),
      underline: isHome ? Container() : null,

      style: Get.isDarkMode
          ? CustomStyle.darkHeading4TextStyle
          : CustomStyle.lightHeading4TextStyle,
      dropdownStyleData: DropdownStyleData(
        maxHeight: 300.h,
        decoration: const BoxDecoration(
          color: CustomColor.primaryLightColor,
        ),
      ),

      onChanged: (String? newValue) {
        if (newValue != null) {
          _languageController.changeLanguage(newValue);
        }
      },
      items: _languageController.languages.map<DropdownMenuItem<String>>(
        (language) {
          return DropdownMenuItem<String>(
            value: language.code,
            child: Text(
              isHome ? language.code.toUpperCase() : language.name,
              style: CustomStyle.lightHeading5TextStyle
                  .copyWith(color: CustomColor.whiteColor),

            ),
          );
        },
      ).toList(),
    );
  }
}
