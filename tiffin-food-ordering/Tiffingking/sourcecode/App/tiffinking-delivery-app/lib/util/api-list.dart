// ignore_for_file: file_names

class APIList {
  static String? baseUrl = "https://demo.tiffinking.app";
  static String? licenseCode = "b6d68vy2-m7g5-20r0-5275-h103w73453q120";
  static String? login = "${baseUrl!}/api/auth/login";
  static String? profile = "${baseUrl!}/api/profile";
  static String? changeProfileImage = "${baseUrl!}/api/profile/change-image";
  static String? configuration = "${baseUrl!}/api/frontend/setting";
  static String? countryInfo = "${baseUrl!}/api/frontend/country-code/show/";
  static String? changePassword = "${baseUrl!}/api/profile/change-password";
  static String? token = "${baseUrl!}/api/frontend/device-token/mobile";
  static String? orderList =
      "${baseUrl!}/api/frontend/delivery-boy-order?category_id=";
  static String? orderHistoryList =
      "${baseUrl!}/api/frontend/delivery-boy-order/order-history?category_id=";
  static String? orderDetails =
      "${baseUrl!}/api/frontend/delivery-boy-order/show/";
  static String? orderCount =
      "${baseUrl!}/api/frontend/delivery-boy-order/count";
  static String? changeOrderStatus =
      "${baseUrl!}/api/frontend/delivery-boy-order/change-status/";
  static String? refreshToken = "${baseUrl!}/api/refresh-token?token=";
  static String? pages = "${baseUrl!}/api/frontend/page";
  static String? language = "${baseUrl!}/api/frontend/language";
  static String? category =
      "${baseUrl!}/api/frontend/item-category?order_column=sort&order_type=asc&status=5";
}
