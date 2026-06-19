// ignore_for_file: file_names

class APIList {
  static String? baseUrl = "https://demo.tiffinking.app";
  static String? licenseCode = "b6d68vy2-m7g5-20r0-5275-h103w73453q120";
  static String? paymentUrl = "${baseUrl!}/payment/";
  static String? login = "${baseUrl!}/api/auth/login";
  static String? otpSignUp = "${baseUrl!}/api/auth/signup/otp";
  static String? otpVarify = "${baseUrl!}/api/auth/signup/verify";
  static String? register = "${baseUrl!}/api/auth/signup/register";
  static String? guestOtpSignUp = "${baseUrl!}/api/auth/guest-signup/otp";
  static String? guestOtpVarify = "${baseUrl!}/api/auth/guest-signup/verify";
  static String? guestRegister = "${baseUrl!}/api/auth/signup/register";
  static String? forgetPassword = "${baseUrl!}/api/auth/forgot-password";
  static String? passwordResetVarifyCode =
      "${baseUrl!}/api/auth/forgot-password/verify-code";
  static String? passwordReset =
      "${baseUrl!}/api/auth/forgot-password/reset-password";
  static String? profile = "${baseUrl!}/api/profile";
  static String? changeProfileImage = "${baseUrl!}/api/profile/change-image";
  static String? updateProfile = "${baseUrl!}/api/profile/update";
  static String? changePassword = "${baseUrl!}/api/profile/change-password";
  static String? category = "${baseUrl!}/api/frontend/item-category";
  static String? categoryWiseItem =
      "${baseUrl!}/api/frontend/item-category/show/";
  static String? itemList = "${baseUrl!}/api/frontend/item";
  static String? popularItems = "${baseUrl!}/api/frontend/item/popular-items";
  static String? featuredItems = "${baseUrl!}/api/frontend/item/featured-items";
  static String? order = "${baseUrl!}/api/frontend/order";
  static String? orderDetails = "${baseUrl!}/api/frontend/order/show/";
  static String? address = "${baseUrl!}/api/frontend/address";
  static String? deliveryArea =
      "${baseUrl!}/api/frontend/delivery-areas?order_type=asc&status=5";
  static String? deliveryAreaDetails =
      "${baseUrl!}/api/frontend/delivery-areas/show/";
  static String? configuration = "${baseUrl!}/api/frontend/setting";
  static String? countryInfo = "${baseUrl!}/api/frontend/country-code/show/";
  static String? cancelOrder = "${baseUrl!}/api/frontend/order/change-status/";
  static String? activeOrder =
      "${baseUrl!}/api/frontend/order?excepts=13|16|19|22?order_by=asc";
  static String? token = "${baseUrl!}/api/frontend/device-token/mobile";
  static String? refreshToken = "${baseUrl!}/api/refresh-token?token=";
  static String? pages = "${baseUrl!}/api/frontend/page";
  static String? language = "${baseUrl!}/api/frontend/language";
  static String? deleteAccount = "${baseUrl!}/api/auth/delete-account";
  static String? mealDays =
      "${baseUrl!}/api/frontend/delivery-days?status=5&order_column=number_of_days&order_type=asc";
  static String? banner = "${baseUrl!}/api/frontend/banner";
  static String? aboutUs = "${baseUrl!}/api/frontend/about-us";
  static String? whyBest =
      "${baseUrl!}/api/frontend/why-best?paginate=0&order_column=sort&order_type=asc&status=5";
  static String? faq =
      "${baseUrl!}/api/frontend/faq?paginate=0&order_column=sort&order_type=asc&status=5";
  static String? imageGallery =
      "${baseUrl!}/api/frontend/image-gallery?paginate=0&order_column=sort&order_type=asc&status=5";
}
