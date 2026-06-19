import 'package:get_storage/get_storage.dart';

import '../../model/bottom_nav_bar/pickup/pickup_checkout_model.dart';
import '../../model/bottom_nav_bar/pickup/pickup_checkout_paypal_model.dart';
import '../../model/bottom_nav_bar/pickup/pickup_preview_model.dart';
import '../../model/bottom_nav_bar/pickup_model.dart';
import '../../model/bottom_nav_bar/services/service_authorize_submit_model.dart';
import '../../model/common/common_success_model.dart';
import '../../utils/api_method.dart';
import '../../utils/custom_snackbar.dart';
import '../api_endpoint.dart';

mixin PickupApiServices {
  ///* PickupModel api services
  Future<PickupModelModel?> pickupInsertProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false)
          .post(ApiEndpoint.pickupUrl, body, showResult: true);
      if (mapResponse != null) {
        PickupModelModel result = PickupModelModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e('🐞🐞🐞 err from PickupModel api service ==> $e 🐞🐞🐞');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* Pickup delivery address api services
  Future<CommonSuccessModel?> pickupDeliveryAddressApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false)
          .post(ApiEndpoint.pickupDeliveryAddressUrl, body, showResult: true);
      if (mapResponse != null) {
        CommonSuccessModel result = CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e('🐞🐞🐞 err from Pickup delivery api service ==> $e 🐞🐞🐞');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* Get PickupPreview api services
  Future<PickupPreviewModel?> pickupPreviewGetProcessApi(
      String identifier) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).get(
          "${ApiEndpoint.pickupPreviewURL}$identifier&lang=${GetStorage().read('selectedLanguage')}",
          showResult: true);
      if (mapResponse != null) {
        PickupPreviewModel result = PickupPreviewModel.fromJson(mapResponse);
        return result;
      }
    } catch (e) {
      log.e('🐞🐞🐞 err from PickupPreview api service ==> $e 🐞🐞🐞');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* PickUpCheckout api services
  Future<PickupCheckoutModel?> pickUpCheckoutProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.pickupCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        PickupCheckoutModel result = PickupCheckoutModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from PickUpCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* PickUpCheckout api services
  Future<CommonSuccessModel?> pickUpCheckoutCashOnProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.pickupCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result = CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from PickUpCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* PickUpCheckout api services
  Future<PickupCheckoutPaypalModel?> pickUpCheckoutPaypalProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.pickupCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        PickupCheckoutPaypalModel result =
            PickupCheckoutPaypalModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from PickUpCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }
  
  
  
/// Authorize
  Future<ServiceAuthorizeSubmitModel?> pickUpCheckoutAuthorizeProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.pickupCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        ServiceAuthorizeSubmitModel result =
            ServiceAuthorizeSubmitModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from PickUpCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }  
  
  Future<CommonSuccessModel?> pickUpAuthorizeConfirmProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.pickupAuthorizeConfirm,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result =
            CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from PickUpCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* PickupAddress api services
  Future<CommonSuccessModel?> pickupAddressProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.pickupMyAddressURL,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result = CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from PickupAddress api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }
}
