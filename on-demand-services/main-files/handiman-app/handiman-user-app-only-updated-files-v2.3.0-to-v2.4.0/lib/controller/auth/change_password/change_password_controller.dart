import '../../../backend/services/auth/auth_api_services.dart';
import '../../../backend/utils/api_method.dart';
import '/backend/model/common/common_success_model.dart';

import '../../../../routes/routes.dart';
import '../../../../utils/basic_screen_imports.dart';
import '../../../../views/congratulation_screen/congratulation_screen.dart';

class ChangePasswordController extends GetxController {
  final newPasswordController = TextEditingController();
  final confirmPasswordController = TextEditingController();
  final oldPasswordController = TextEditingController();
  RxString userToken = ''.obs;

  @override
  void dispose() {
    newPasswordController.dispose();
    confirmPasswordController.dispose();
    oldPasswordController.dispose();
    super.dispose();
  }

  void goToSignInScreen() {
    Get.to(
      () => CongratulationScreen(
        route: Routes.bottomNavBarScreen,
        subTitle: Strings.yourPasswordHasChange,
        title: Strings.congratulations,
      ),
    );
  }

  /// >> set loading process & ChangeLanguage Model
  final _isLoading = false.obs;
  late CommonSuccessModel _changeLanguageModel;

  /// >> get loading process & ChangeLanguage Model
  bool get isLoading => _isLoading.value;

  CommonSuccessModel get changeLanguageModel => _changeLanguageModel;

  ///* ChangeLanguage in process
  Future<CommonSuccessModel> changeLanguageProcess() async {
    _isLoading.value = true;
    update();
    Map<String, dynamic> inputBody = {
      'current_password': oldPasswordController.text,
      'password': newPasswordController.text,
      'password_confirmation': confirmPasswordController.text,
    };
    await AuthApiServices.changeLanguageProcessApi(body: inputBody)
        .then((value) {
      _changeLanguageModel = value!;
      goToSignInScreen();
      _isLoading.value = false;
      update();
    }).catchError((onError) {
      log.e(onError);
    });
    _isLoading.value = false;
    update();
    return _changeLanguageModel;
  }
}
