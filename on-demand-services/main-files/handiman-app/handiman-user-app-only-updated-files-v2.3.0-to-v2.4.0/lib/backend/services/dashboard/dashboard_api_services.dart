import 'package:get_storage/get_storage.dart';

import '../../model/bottom_nav_bar/services/coupon_code_model.dart';
import '../../model/bottom_nav_bar/services/service_authorize_submit_model.dart';
import '/backend/model/dashboard/dashboard_info_model.dart';

import '../../model/bottom_nav_bar/services/service_checkout_model.dart';
import '../../model/bottom_nav_bar/services/service_checkout_paypal_model.dart';
import '../../model/bottom_nav_bar/services/service_details_model.dart';
import '../../model/bottom_nav_bar/services/service_model.dart';
import '../../model/bottom_nav_bar/services/service_preview_model.dart';
import '/backend/model/common/common_success_model.dart';

import '../../model/dashboard/address_list_model.dart';
import '../../model/dashboard/edit_address_model.dart';
import '../../utils/api_method.dart';
import '../../utils/custom_snackbar.dart';
import '../api_endpoint.dart';

mixin DashboardApiServices {
  ///* Get AddressList api services
  static Future<AddressListModel?> addressListProcessApi() async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).get(
        ApiEndpoint.addressListUrl,
        showResult: true,
      );
      if (mapResponse != null) {
        AddressListModel result = AddressListModel.fromJson(mapResponse);
        return result;
      }
    } catch (e) {
      log.e('🐞🐞🐞 err from AddressList api service ==> $e 🐞🐞🐞');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* Get dashboard api services
  static Future<DashboardModel?> dashboardInfoApi() async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).get(
        ApiEndpoint.dashboardURL,
        showResult: true,
      );
      if (mapResponse != null) {
        DashboardModel result = DashboardModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e('🐞🐞🐞 err from dashboard api service ==> $e 🐞🐞🐞');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  Future<CommonSuccessModel?> addAddressProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.addAddressURL,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result = CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e('🐞🐞🐞 err from AddAddress api service ==> $e 🐞🐞🐞');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* Get EditAddressGet api services
  Future<EditAddressGetModel?> editAddressGetGetProcessApi(String id) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).get(
        "${ApiEndpoint.editAddressURL}$id&lang=${GetStorage().read(
            'selectedLanguage')}",
      );
      if (mapResponse != null) {
        EditAddressGetModel result = EditAddressGetModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e('🐞🐞🐞 err from EditAddressGet api service ==> $e 🐞🐞🐞');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* UpdateAddress api services
  Future<CommonSuccessModel?> updateAddressProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.updateAddressURL,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result = CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e('🐞🐞🐞 err from UpdateAddress api service ==> $e 🐞🐞🐞');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* AddressDelete api services
  Future<CommonSuccessModel?> addressDeleteProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.deleteAddressURL,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result = CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e('🐞🐞🐞 err from AddressDelete api service ==> $e 🐞🐞🐞');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* Get Service api services
  Future<ServiceModel?> serviceGetProcessApi() async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: true).get(
        ApiEndpoint.servicesURL,
      );
      if (mapResponse != null) {
        ServiceModel result = ServiceModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from Service api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* Get ServiceDetails api services
  Future<ServiceDetailsModel?> serviceDetailsGetProcessApi(String id) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: true).get(
        "${ApiEndpoint.serviceDetailsURL}$id?lang=${GetStorage().read(
            'selectedLanguage')}",
      );
      if (mapResponse != null) {
        ServiceDetailsModel result = ServiceDetailsModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from ServiceDetails api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* ServiceCheckout api services
  Future<ServiceCheckoutModel?> serviceCheckoutProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.serviceCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        ServiceCheckoutModel result =
        ServiceCheckoutModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from ServiceCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }



  // Service Authorize Checkout
    Future<ServiceAuthorizeSubmitModel?> serviceAuthorizeCheckoutProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.serviceCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        ServiceAuthorizeSubmitModel result =
        ServiceAuthorizeSubmitModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from ServiceCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }
  
  Future<CommonSuccessModel?> serviceAuthorizeConfirmApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.serviceAuthorizeConfirm,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result =
        CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from ServiceCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }



  ///* ServiceCheckout api services
  Future<CommonSuccessModel?> serviceCheckoutCashOnProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.serviceCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result = CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from ServiceCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong! ');
      return null;
    }
    return null;
  }

  ///* ServiceCheckout api services
  Future<ServiceCheckoutPaypalModel?> serviceCheckoutPaypalProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.serviceCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        ServiceCheckoutPaypalModel result =
        ServiceCheckoutPaypalModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from ServiceCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* Get ServicePreview api services
  Future<ServicePreviewModel?> servicePreviewGetProcessApi() async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).get(
        ApiEndpoint.servicePreviewURL,
      );
      if (mapResponse != null) {
        ServicePreviewModel result = ServicePreviewModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from ServicePreview api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  Future<CouponCodeModel?> serviceCouponProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.serviceCouponURL,
        body,
      );
      if (mapResponse != null) {
        CouponCodeModel result = CouponCodeModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from ServiceCoupon api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* InsertDeliveryAddress api services
  Future<CommonSuccessModel?> insertDeliveryAddressProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.serviceDeliveryAddressURL,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result = CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from InsertDeliveryAddress api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* InsertDeliveryAddress api services
  Future<CommonSuccessModel?> insertReviewApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.serviceReviewURL,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result = CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from InsertDeliveryAddress api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }
}
