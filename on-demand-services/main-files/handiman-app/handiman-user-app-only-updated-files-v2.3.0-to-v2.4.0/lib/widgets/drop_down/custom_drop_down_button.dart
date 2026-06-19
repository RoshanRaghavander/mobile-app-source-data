import 'package:dropdown_button2/dropdown_button2.dart';
import 'package:google_fonts/google_fonts.dart';
import '/language/language_controller.dart';

import '../../utils/basic_screen_imports.dart';

class CustomDropDownButton extends StatelessWidget {
  final RxString selectMethod;
  final List<String> itemsList;
  final void Function(String?)? onChanged;
  final String label;
  final double maxHeight;

  const CustomDropDownButton({
    required this.itemsList,
    super.key,
    required this.selectMethod,
    this.onChanged,
    required this.label,
    required this.maxHeight,
  });

  @override
  Widget build(BuildContext context) {
    return Obx(() => Column(
          crossAxisAlignment: crossStart,
          children: [
            Text(
              Get.find<LanguageController>().getTranslation(label),
              style: CustomStyle.darkHeading3TextStyle.copyWith(
                color: CustomColor.inputFieldColor,
                fontWeight: FontWeight.w500,
              ),
            ),
            verticalSpace(Dimensions.heightSize * 0.75),
            Container(
              height: Dimensions.heightSize * 4.3,
              width: double.infinity,
              decoration: BoxDecoration(
                color: CustomColor.primaryInputTextFieldColor,
                borderRadius: BorderRadius.circular(Dimensions.radius * 0.5),
              ),
              child: DropdownButtonHideUnderline(
                child: DropdownButton2(
                  isExpanded: true,
                  hint: SizedBox(
                    width: MediaQuery.sizeOf(context).width * 0.75,
                    child: Text(
                      overflow: TextOverflow.ellipsis,
                      selectMethod.value,
                      style: GoogleFonts.inter(
                        fontSize: Dimensions.headingTextSize3,
                        fontWeight: FontWeight.w500,
                        color: Get.isDarkMode
                            ? CustomColor.primaryDarkTextColor.withValues(alpha:.30)
                            : CustomColor.primaryLightTextColor,
                      ),
                    ),
                  ),
                  underline: Container(),
                  iconStyleData: IconStyleData(
                      icon: const Icon(
                        Icons.arrow_drop_down,
                      ).paddingOnly(right: 10),
                      iconDisabledColor: CustomColor.hintTextColor,
                      iconEnabledColor: CustomColor.hintTextColor),
                  dropdownStyleData: DropdownStyleData(
                    maxHeight: maxHeight,
                    decoration: const BoxDecoration(
                      color: CustomColor.primaryLightColor,
                    ),
                  ),
                  items: itemsList.map<DropdownMenuItem<String>>((value) {
                    return DropdownMenuItem<String>(
                      value: value.toString(),
                      child: Text(
                        value.toString(),
                        style: CustomStyle.lightHeading5TextStyle
                            .copyWith(color: CustomColor.whiteColor),
                      ),
                    );
                  }).toList(),
                  onChanged: onChanged,
                ),
              ),
            ),
          ],
        ));
  }
}
