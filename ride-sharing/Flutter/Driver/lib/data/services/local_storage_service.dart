import 'dart:convert';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:ovoride_driver/core/helper/shared_preference_helper.dart';
import 'package:ovoride_driver/core/helper/string_format_helper.dart';
import 'package:ovoride_driver/core/utils/app_status.dart';
import 'package:ovoride_driver/data/model/country_model/country_model.dart';
import 'package:ovoride_driver/data/model/general_setting/general_setting_response_model.dart';
import 'package:shared_preferences/shared_preferences.dart';

class LocalStorageService {
  final SharedPreferences sharedPreferences;
  final FlutterSecureStorage _secureStorage = const FlutterSecureStorage(
    aOptions: AndroidOptions(
      keyCipherAlgorithm: KeyCipherAlgorithm.RSA_ECB_PKCS1Padding,
      storageCipherAlgorithm: StorageCipherAlgorithm.AES_CBC_PKCS7Padding,
    ),
  );
  LocalStorageService({required this.sharedPreferences});

  // Token Management
  Future<String> getToken() async {
    final secureToken = await _secureStorage.read(key: SharedPreferenceHelper.accessTokenKey);
    return secureToken ?? '';
  }

  Future<String> getTokenType() async {
    final secureType = await _secureStorage.read(key: SharedPreferenceHelper.accessTokenType);
    if (secureType == null || secureType.isEmpty) {
      return 'Bearer';
    }
    return secureType;
  }

  Future<void> saveToken(String token, String type) async {
    await _secureStorage.write(key: SharedPreferenceHelper.accessTokenKey, value: token);
    await _secureStorage.write(key: SharedPreferenceHelper.accessTokenType, value: type);
  }

  Future<void> removeToken() async {
    await _secureStorage.delete(key: SharedPreferenceHelper.accessTokenKey);
    await _secureStorage.delete(key: SharedPreferenceHelper.accessTokenType);
  }

  Future<void> clearSession() async {
    await removeToken();
    await sharedPreferences.setBool(SharedPreferenceHelper.rememberMeKey, false);
    await sharedPreferences.setBool(
      SharedPreferenceHelper.userOnlineStatusKey,
      false,
    );
  }

  // Remember Me Functionality
  void setRememberMe(bool value) {
    sharedPreferences.setBool(SharedPreferenceHelper.rememberMeKey, value);
  }

  bool getRememberMe() {
    return sharedPreferences.getBool(SharedPreferenceHelper.rememberMeKey) ?? false;
  }

  // General Settings
  void storeGeneralSetting(GeneralSettingResponseModel model) {
    String json = jsonEncode(model.toJson());
    sharedPreferences.setString(SharedPreferenceHelper.generalSettingKey, json);
  }

  GeneralSettingResponseModel getGeneralSettings() {
    String pre = sharedPreferences.getString(SharedPreferenceHelper.generalSettingKey) ?? '{}';
    try {
      return GeneralSettingResponseModel.fromJson(jsonDecode(pre));
    } catch (e) {
      return GeneralSettingResponseModel();
    }
  }

  // Pusher Configuration
  void storePushSetting(PusherConfig pusherConfig) {
    String json = jsonEncode(pusherConfig.toJson());
    sharedPreferences.setString(
      SharedPreferenceHelper.pusherConfigSettingKey,
      json,
    );
  }

  PusherConfig getPushConfig() {
    String pre = sharedPreferences.getString(
          SharedPreferenceHelper.pusherConfigSettingKey,
        ) ??
        '{}';
    try {
      return PusherConfig.fromJson(jsonDecode(pre));
    } catch (e) {
      return PusherConfig();
    }
  }

  // Notification Audio
  void storeNotificationAudio(String notificationAudioPath) {
    sharedPreferences.setString(
      SharedPreferenceHelper.notificationAudioKey,
      notificationAudioPath,
    );
  }

  String getNotificationAudio() {
    return sharedPreferences.getString(
          SharedPreferenceHelper.notificationAudioKey,
        ) ??
        '';
  }

  void storeNotificationAudioEnable(bool isEnable) {
    sharedPreferences.setString(
      SharedPreferenceHelper.notificationAudioEnableKey,
      isEnable ? '1' : '0',
    );
  }

  bool isNotificationAudioEnable() {
    String pre = sharedPreferences.getString(
          SharedPreferenceHelper.notificationAudioEnableKey,
        ) ??
        '1';
    return pre == '1';
  }

  // User Information
  String getUserEmail() {
    return sharedPreferences.getString(SharedPreferenceHelper.userEmailKey) ?? '';
  }

  String getUserName() {
    return sharedPreferences.getString(SharedPreferenceHelper.userNameKey) ?? '';
  }

  String getUserID() {
    return sharedPreferences.getString(SharedPreferenceHelper.userIdKey) ?? '';
  }

  String getUserPhone() {
    String phone = sharedPreferences.getString(
          SharedPreferenceHelper.userPhoneNumberKey,
        ) ??
        '';
    return phone;
  }

  // Utility Methods

  bool isGoogleLoginEnabled() {
    GeneralSettingResponseModel model = getGeneralSettings();
    return model.data?.generalSetting?.googleLogin == '1';
  }

  bool isAppleLoginEnabled() {
    GeneralSettingResponseModel model = getGeneralSettings();
    return model.data?.generalSetting?.appleLogin == '1';
  }

  String getSocialCredentialsRedirectUrl() {
    GeneralSettingResponseModel model = getGeneralSettings();
    return model.data?.socialLoginRedirect ?? "";
  }

  String getCurrency({bool isSymbol = false}) {
    GeneralSettingResponseModel model = getGeneralSettings();
    return isSymbol ? model.data?.generalSetting?.curSym ?? '' : model.data?.generalSetting?.curText ?? '';
  }

  List<Countries> getOperatingCountries() {
    GeneralSettingResponseModel model = getGeneralSettings();
    return model.data?.generalSetting?.operatingCountry ?? [];
  }

  bool getPasswordStrengthStatus() {
    GeneralSettingResponseModel model = getGeneralSettings();
    return model.data?.generalSetting?.securePassword == '1';
  }

  bool isMultiLanguageEnabled() {
    GeneralSettingResponseModel model = getGeneralSettings();
    return model.data?.generalSetting?.multiLanguage == '1';
  }

  String getTemplateName() {
    GeneralSettingResponseModel model = getGeneralSettings();
    return model.data?.generalSetting?.activeTemplate ?? '';
  }

  bool isAgreePolicyEnabled() {
    GeneralSettingResponseModel model = getGeneralSettings();
    return model.data?.generalSetting?.agree == '1';
  }

  String getDistanceUnit() {
    GeneralSettingResponseModel model = getGeneralSettings();
    return model.data?.generalSetting?.distanceUnit ?? AppStatus.DISTANCE_UNIT_KM;
  }

  bool getUserOnlineStatus() {
    return sharedPreferences.getBool(
          SharedPreferenceHelper.userOnlineStatusKey,
        ) ??
        false;
  }

  void setOnlineStatus(bool status) {
    sharedPreferences.setBool(
      SharedPreferenceHelper.userOnlineStatusKey,
      status,
    );
  }

  Future<bool> isLoggedIn() async {
    final token = await getToken();
    printD(token);
    return token.isNotEmpty;
  }
}
