import 'package:flutter/widgets.dart';
import 'package:get/get.dart';
import 'package:get_storage/get_storage.dart';
import '/utils/service_item_storage.dart';

import '../../model/service_checkout_item_add_model.dart';
import '../utils/constants.dart';

const String idKey = "idKey";

const String twoFactorPhone = "two_factor_phone";
const String twoFaKey = "twoFaKey";

const String kycKey = "kycKey";
const String numKey = "numKey";

const String nameKey = "nameKey";

const String deepLinkKey = "deepLinkKey";

const String qrCodeIdKey = "qrCodeIdKey";

const String tokenKey = "tokenKey";
const String tokenOtpKey = "tokenOtpKey";

const String emailKey = "emailKey";

const String imageKey = "imageKey";

const String isLoggedInKey = "isLoggedInKey";
const String isPickupScheduleFromPreview = "isPickupScheduleFromPreview";
const String isServiceScheduleFromPreview = "isServiceScheduleFromPreview";
const String isUserVerifiedKey = "isUserVerifiedKey";
const String isSmsVerifyKey = "isSmsVerifyKey";

const String isOnBoardDoneKey = "isOnBoardDoneKey";

const String language = "language";
const String saveLogoImageKey = "saveLogoImageKey";
const String saveLogoDarkImageKey = "saveLogoDarkImageKey";

const String smallLanguage = "smallLanguage";
const String isPickupPreview = "isPickupPreview";

const String capitalLanguage = "capitalLanguage";
const String addressId = "addressId";
const String checkoutId = "checkoutId";
const String fromSignUp = "fromSignUp";
const String pickupPreviewDate = "pickupPreviewDate";
const String servicePreviewDate = "servicePreviewDate";
const String pickupPreviewTime = "pickupPreviewTime";
const String deliveryPickupTime = "deliveryPickupTime";
const String servicePreviewTime = "servicePreviewTime";
const String deliveryPreviewDate = "deliveryPreviewDate";
const String serviceCheckoutDataKey = "serviceCheckoutDataKey";

class LocalStorage {
  static Future<void> saveId({required int id}) async {
    final box = GetStorage();

    await box.write(idKey, id);
  }

  static Future<void> saveCheckoutData(
      {required List<ServiceCheckoutItemAddModel> serviceList}) async {
    final box = GetStorage();
    await box.write(serviceCheckoutDataKey, serviceList);
  }

  static Object getCheckoutData() {
    return GetStorage().read(serviceCheckoutDataKey) ?? false;
  }

  static Future<void> isFromCartSuccess({required bool id}) async {
    final box = GetStorage();
    await box.write(checkoutId, id);
  }

  static bool isFromCart() {
    return GetStorage().read(checkoutId) ?? false;
  }

  static Future<void> savePickupPreviewDate({required String date}) async {
    final box = GetStorage();
    await box.write(pickupPreviewDate, date);
  }

  static Future<void> saveLogoImage({required String logo}) async {
    final box = GetStorage();

    await box.write(saveLogoImageKey, logo);
  }

  static Future<void> saveLogoImageDark({required String logo}) async {
    final box = GetStorage();

    await box.write(saveLogoDarkImageKey, logo);
  }

  static String getLogoImage() {
    return GetStorage().read(saveLogoImageKey);
  }

  static String getLogoImageDark() {
    return GetStorage().read(saveLogoDarkImageKey);
  }

  static Future<void> saveServicePreviewDate({required String date}) async {
    final box = GetStorage();

    await box.write(servicePreviewDate, date);
  }

  static String getPickupPreviewDate() {
    return GetStorage().read(pickupPreviewDate);
  }

  static String getServicePreviewDate() {
    return GetStorage().read(servicePreviewDate);
  }

  static Future<void> savePickupPreviewTime({required String time}) async {
    final box = GetStorage();

    await box.write(pickupPreviewTime, time);
  }

  static Future<void> saveDeliveryPreviewTime({required String time}) async {
    final box = GetStorage();

    await box.write(deliveryPickupTime, time);
  }

  static String getDeliveryPreviewTime() {
    return GetStorage().read(deliveryPickupTime);
  }

  static Future<void> saveServicePreviewTime({required String time}) async {
    final box = GetStorage();

    await box.write(servicePreviewTime, time);
  }

  static Future<void> saveDeliveryPreviewDate({required String time}) async {
    final box = GetStorage();

    await box.write(deliveryPreviewDate, time);
  }

  static String getDeliveryPreviewDate() {
    return GetStorage().read(deliveryPreviewDate);
  }

  static String getPickupPreviewTime() {
    return GetStorage().read(pickupPreviewTime);
  }

  static String getServicePreviewTime() {
    return GetStorage().read(servicePreviewTime);
  }

  static Future<void> saveAddressId({required String id}) async {
    final box = GetStorage();

    await box.write(addressId, id);
  }

  static String getAddressId() {
    return GetStorage().read(addressId) ?? 'Null';
  }

  static Future<void> saveTwoFactorPhone({required String number}) async {
    final box = GetStorage();

    await box.write(twoFactorPhone, number);
    debugPrint(number);
  }

  static Future<void> saveTwoFaID({required bool id}) async {
    final box = GetStorage();
    await box.write(twoFaKey, id);
  }

  static Future<void> saveKyc({required bool id}) async {
    final box = GetStorage();
    await box.write(kycKey, id);

    debugPrint('is Kyc Verified:$id');
  }

  static Future<void> saveName({required String name}) async {
    final box = GetStorage();

    await box.write(nameKey, name);
    debugPrint(name);
  }

  static Future<void> saveNumber({required String num}) async {
    final box = GetStorage();

    await box.write(numKey, num);
  }

  static Future<void> saveQrCodeId({required String id}) async {
    final box = GetStorage();
    await box.write(qrCodeIdKey, id);
  }

  static Future<void> saveEmail({required String email}) async {
    final box = GetStorage();
    debugPrint(email);
    await box.write(emailKey, email);
  }

  static Future<void> saveToken({required String token}) async {
    final box = GetStorage();

    await box.write(tokenKey, token);
  }

  static Future<void> saveOtpToken({required String token}) async {
    final box = GetStorage();

    await box.write(tokenOtpKey, token);
  }

  static Future<void> saveImage({required String image}) async {
    final box = GetStorage();

    await box.write(imageKey, image);
  }

  static Future<void> isServiceScheduleFromPreviewSuccess(
      {required bool isFromPreview}) async {
    final box = GetStorage();

    await box.write(isServiceScheduleFromPreview, isFromPreview);
  }

  static bool isServiceScheduleScreenFromPreview() {
    return GetStorage().read(isServiceScheduleFromPreview) ?? false;
  }

  static Future<void> isLoginSuccess({required bool isLoggedIn}) async {
    final box = GetStorage();

    await box.write(isLoggedInKey, isLoggedIn);
  }

  static Future<void> isPickupPreviewScreenSuccess(
      {required bool isPick}) async {
    final box = GetStorage();

    await box.write(isPickupScheduleFromPreview, isPick);
  }

  static bool isPickupPreviewScreen() {
    return GetStorage().read(isPickupScheduleFromPreview) ?? false;
  }

  static Future<void> saveDeepLink({required bool deepLink}) async {
    final box = GetStorage();

    await box.write(deepLinkKey, deepLink);
  }

  static Future<void> saveUserVerified({required bool value}) async {
    final box = GetStorage();

    await box.write(isUserVerifiedKey, value);
  }

  static Future<void> saveIsSmsVerify({required bool value}) async {
    final box = GetStorage();

    await box.write(isSmsVerifyKey, value);
  }

  static Future<void> saveOnboardDoneOrNot(
      {required bool isOnBoardDone}) async {
    final box = GetStorage();

    await box.write(isOnBoardDoneKey, isOnBoardDone);
  }

  static Future<void> saveLanguage({
    required String langSmall,
    required String langCap,
    required String languageName,
  }) async {
    final box1 = GetStorage();
    final box2 = GetStorage();
    final box3 = GetStorage();
    languageStateName = languageName;
    var locale = Locale(langSmall, langCap);
    Get.updateLocale(locale);
    await box1.write(smallLanguage, langSmall);
    await box2.write(capitalLanguage, langCap);
    await box3.write(language, languageName);
  }

  static List getLanguage() {
    String small = GetStorage().read(smallLanguage) ?? 'en';
    String capital = GetStorage().read(capitalLanguage) ?? 'EN';
    String languages = GetStorage().read(language) ?? 'English';
    return [small, capital, languages];
  }

  static Future<void> changeLanguage() async {
    final box = GetStorage();
    await box.remove(language);
  }

  static int getId() {
    return GetStorage().read(idKey);
  }

  static String getQrCodeId() {
    return GetStorage().read(qrCodeIdKey) ?? 'Null';
  }

  static bool getTwoFaID() {
    return GetStorage().read(twoFaKey) ?? false;
  }

  static bool getDeepLink() {
    return GetStorage().read(deepLinkKey) ?? false;
  }

  static bool isUserVerified() {
    return GetStorage().read(isUserVerifiedKey) ?? false;
  }

  static bool isKycVerified() {
    return GetStorage().read(kycKey) ?? false;
  }

  static String getName() {
    return GetStorage().read(nameKey) ?? '';
  }

  static String getTwoFactorPhone() {
    return GetStorage().read(twoFactorPhone) ?? '';
  }

  static String getEmail() {
    return GetStorage().read(emailKey) ?? 'NULL';
  }

  static String getNumber() {
    return GetStorage().read(numKey) ?? 'no number added';
  }

  static String? getToken() {
    var rtrn = GetStorage().read(tokenKey);

    debugPrint(rtrn == null ? "##Token is null###" : "");

    return rtrn;
  }

  static String? getOtpToken() {
    var rtrn = GetStorage().read(tokenOtpKey);

    debugPrint(rtrn == null ? "##Token is null###" : "");

    return rtrn;
  }

  static String? getImage() {
    return GetStorage().read(imageKey);
  }

  static bool isLoggedIn() {
    return GetStorage().read(isLoggedInKey) ?? false;
  }

  static bool isSmsVerify() {
    return GetStorage().read(isSmsVerifyKey) ?? false;
  }

  static bool isOnBoardDone() {
    return GetStorage().read(isOnBoardDoneKey) ?? false;
  }

  static Future<void> signOut() async {
    final box = GetStorage();

    await box.remove(idKey);

    await box.remove(nameKey);

    await box.remove(emailKey);

    await box.remove(imageKey);

    await box.remove(isLoggedInKey);

    await box.remove(isOnBoardDoneKey);

    await box.remove(tokenKey);

    await box.remove(tokenOtpKey);

    ServiceStorage.storage.remove("service_info_list_key");
  }

  static Future<void> removeDeepLinkValue() async {
    final box = GetStorage();
    await box.remove(deepLinkKey);
    await box.remove(qrCodeIdKey);
  }
}
