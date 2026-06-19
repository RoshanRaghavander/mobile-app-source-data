import '/extensions/custom_extensions.dart';

class ApiEndpoint {
  static String mainDomain = "PUT YOUR OWN DOMAIN";

  static String baseUrl = "$mainDomain/api/v1";

  ///-> Login
  static String loginURL = '/user/login'.addBaseURl();

  ///-> Forgot Password
  static String forgotPasswordSendOtpURL = '/user/forgot/password/send/otp'
      .addBaseURl();
  static String forgotOtpVerifyURL = '/user/forgot/password/verify'
      .addBaseURl();
  static String resetPasswordURL = '/user/forgot/password/reset'.addBaseURl();

  ///-> Register
  static String registerURL = '/user/register'.addBaseURl();
  static String registerOtpVerifyURL = '/user/email/otp/verify'.addBaseURl();
  static String registerOtpResendURL = '/user/email/resend/code'.addBaseURl();
  static String registerSmsCodeVerifyURL = '/user/sms/otp/verify'.addBaseURl();
  static String registerSmsCodeResendURL = '/user/sms/resend/code'.addBaseURl();
  static String logOutURL = '/user/logout'.addBaseURl();

  ///-> Profile
  static String profileInfoGetURL = '/user/profile'.addBaseURl();
  static String profileUpdateURL = '/user/profile/update'.addBaseURl();
  static String profileDeleteURL = '/user/profile/delete/account'.addBaseURl();
  static String passwordUpdateURL = '/user/profile/password/update'
      .addBaseURl();

  ///-> Change password
  static String changePasswordURL = '/user/profile/password/update'
      .addBaseURl();

  ///-> Two Facator
  static String twoFactorStatusURL = '/user/2fa/status'.addBaseURl();
  static String twoFactorSubmitURL = '/user/2fa/submit'.addBaseURl();
  static String twoFactorVerifyURL = '/user/2fa/verify'.addBaseURl();
  static String twoFactorResendURL = '/user/2fa/resend'.addBaseURl();
  static String twoFactorDisabledURL = '/user/2fa/disabled'.addBaseURl();

  //-> Buying Transactions
  static String buyingTransactionsURL = '/user/transactions/buying'
      .addBaseURl();
  static String basicSettingsURL = '/basic/settings'.addBaseURl();

  ///Currency
  static String currencyListUrl = '/user/currency/list'.addBaseURl();

  /// Add money
  static String addMoneyInfoURL = '/user/add-money/information'.addBaseURl();
  static String addMoneyInsertURL = '/user/add-money/submit-data'.addBaseURl();
  static String addMoneyManualPaymentConfirm =
      '/user/add-money/manual/payment/confirmed'.addBaseURl();
  static String stripePayConfirm = '/user/add-money/stripe/payment/confirm'
      .addBaseURl();

  /// Two fa
  static String twoFaGetURL = '/user/profile/google-2fa'.addBaseURl();
  static String twoFaSubmitURL = '/user/profile/google-2fa/status/update'
      .addBaseURl();
  static String twoFaOtoVerifyURL = '/user/google-2fa/otp/verify'.addBaseURl();

  /// >> notification
  static String notificationURL = '/user/notification/list'.addBaseURl();

  static String addressListUrl = '/user/address'.addBaseURl();

  /// address
  static String addAddressURL = '/user/address/store'.addBaseURl();
  static String editAddressURL = '/user/address/edit?target='
      .addBaseCustomURl();
  static String updateAddressURL = '/user/address/update'.addBaseURl();
  static String deleteAddressURL = '/user/address/delete'.addBaseURl();

  ///pickup
  static String pickupCheckoutURL = '/user/pickup/checkout'.addBaseURl();
  static String pickupUrl = '/user/pickup/save'.addBaseURl();
  static String pickupDeliveryAddressUrl = '/user/pickup/delivery-address/save'
      .addBaseURl();
  static String pickupPreviewURL = '/user/pickup/preview?identifier='
      .addBaseCustomURl();
  static String pickupMyAddressURL = '/user/pickup/my-address/save'
      .addBaseURl();

  /// services
  static String servicesURL = '/services'.addBaseURl();
  static String serviceReviewURL = '/service/review'.addBaseURl();
  static String serviceDetailsURL = '/service/details?id='.addBaseCustomURl();
  static String serviceCheckoutURL = '/user/service/checkout'.addBaseURl();
  static String servicePreviewURL = '/user/service/date-time'.addBaseURl();
  static String serviceCouponURL = '/user/service/coupon/apply'.addBaseURl();
  static String serviceDeliveryAddressURL =
      '/user/delivery/delivery-address/save'.addBaseURl();

  /// home
  static String homeUrl = '/global/index'.addBaseURl();
  static String changeProfilePasswordURL = '/user/profile/password/update'
      .addBaseURl();

  /// history
  static String transactionHistoryURL = '/user/transaction'.addBaseURl();

  /// delivery
  static String insertDeliveryURL = "/user/delivery/save".addBaseURl();
  static String deliveryPreviewURL = "/user/delivery/preview?identifier="
      .addBaseCustomURl();
  static String insertDeliveryAddressURL =
      "/user/delivery/delivery-address/save".addBaseURl();

  static String deliveryCheckoutURL = "/user/delivery/checkout".addBaseURl();

  /// search
  static String searchGetURL = "/service/search-get".addBaseURl();

  /// profile
  static String languagesURL = "/language".addBaseCustomURl();

  ///dashboard
  static String dashboardURL = "/user/dashboard/cart_count".addBaseCustomURl();

  // Authorize
  static String serviceAuthorizeConfirm = "/service/authorize-payment-submit"
      .addBaseCustomURl();
  static String pickupAuthorizeConfirm = "/pickup/authorize-payment-submit"
      .addBaseCustomURl();
  static String deliveryAuthorizeConfirm = "/delivery/authorize-payment-submit"
      .addBaseCustomURl();
}
