import 'dart:ui';
import 'package:get/get.dart';
import 'package:get_storage/get_storage.dart';

class LanguageController extends GetxController {
  final box = GetStorage();

  @override
  void onInit() {
    if (box.read('selectedLanguageValue') == null) {
      box.write('languageCode', 'en');
      box.write('selectedLanguageValue', 'English');
      update();
    }
    super.onInit();
  }

  changeLanguage(String languageCode, String languageName, String image) {
    box.write('languageCode', languageCode);
    box.write('selectedLanguageValue', languageName);
    box.write('languageImage', image);
    Get.updateLocale(Locale(languageCode, null));
    update();
  }
}
