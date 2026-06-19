import 'dart:async';

import '/backend/local_storage/local_storage.dart';

import '../../backend/model/basic_settings/basic_settings_info_model.dart';
import '../../backend/utils/api_method.dart';
import '../../backend/services/basic_settings/basic_settings_api_services.dart';
import '../../utils/basic_screen_imports.dart';

class BasicSettingsController extends GetxController {
  RxString splashImage = ''.obs;
  RxString onboardImage = ''.obs;
  RxString onBoardTitle = ''.obs;
  RxString onBoardSubTitle = ''.obs;
  RxString appBasicLogo = ''.obs;
  RxString appBasicLogoDark = ''.obs;
  RxString privacyPolicy = ''.obs;
  RxString contactUs = ''.obs;
  RxString aboutUs = ''.obs;
  RxString baseUrl = ''.obs;

  RxBool isVisible = false.obs;

  @override
  void onInit() {
    getBasicSettingsApiProcess("en");

    //     .then(
    //   (value) => Timer(const Duration(seconds: 5), () {
    //     isVisible.value = true;
    //   }),
    // );
    super.onInit();
  }

  final _isLoading = false.obs;

  bool get isLoading => _isLoading.value;
  late BasicSettingsInfoModel _appSettingsModel;

  BasicSettingsInfoModel get appSettingsModel => _appSettingsModel;

  Future<BasicSettingsInfoModel> getBasicSettingsApiProcess(String ln) async {
    _isLoading.value = true;
    update();
    await BasicSettingsApiServices.getBasicSettingProcessApi(ln).then((value) {
      _appSettingsModel = value!;
      saveInfo();
      update();
      _isLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
      _isLoading.value = false;
    });
    _isLoading.value = false;
    update();
    return _appSettingsModel;
  }

  void saveInfo() {
    /// >>> get splash & onboard data
    baseUrl.value = _appSettingsModel.data.baseUrl;
    var onBoardData = _appSettingsModel.data.appSettings.user.onboardScreen.first;
    var imageSplash = _appSettingsModel.data.appSettings.user.splashScreen.splashScreenImage;
    var imageOnboard = onBoardData.image;
    var imagePath = _appSettingsModel.data.imagePath;
    splashImage.value = "${baseUrl.value}$imagePath/$imageSplash";
    debugPrint("🔴🟠🟡🟢🔵🟣 ${splashImage.value}");
    onboardImage.value = "${baseUrl.value }$imagePath/$imageOnboard";
    onBoardTitle.value = onBoardData.title;
    onBoardSubTitle.value = onBoardData.subTitle;
    appBasicLogo.value =
        "${baseUrl.value }${_appSettingsModel.data.logoImagePath}/${_appSettingsModel.data.allLogo.siteLogo}";

    appBasicLogoDark.value =
        "${Get.find<BasicSettingsController>().baseUrl.value}${_appSettingsModel.data.logoImagePath}/${_appSettingsModel.data.allLogo.siteLogoDark}";
    debugPrint("🐤🙄🤪😊🐤 ${appBasicLogo.value}");
    LocalStorage.saveLogoImage(logo: appBasicLogo.value);
    LocalStorage.saveLogoImageDark(logo: appBasicLogoDark.value);

    // privacyPolicy.value = _appSettingsModel.data.webLinks.privacyPolicy;
    // contactUs.value = _appSettingsModel.data.webLinks.contactUs;
    // aboutUs.value = _appSettingsModel.data.webLinks.aboutUs;
  }
}
