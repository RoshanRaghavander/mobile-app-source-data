import 'package:get_storage/get_storage.dart';

import '../../model/bottom_nav_bar/delivery/delivery_checkout_model.dart';
import '../../model/bottom_nav_bar/delivery/delivery_checkout_paypal_model.dart';
import '../../model/bottom_nav_bar/services/service_authorize_submit_model.dart';
import '/backend/model/common/common_success_model.dart';

import '../../model/bottom_nav_bar/delivery/delivery_preview_model.dart';
import '../../model/bottom_nav_bar/delivery/insert_delivery_model.dart';
import '../../utils/api_method.dart';
import '../../utils/custom_snackbar.dart';
import '../api_endpoint.dart';

mixin DeliveryApiServices {
  ///* InsertDelivery api services
  Future<InsertDeliveryModel?> insertDeliveryProcessApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.insertDeliveryURL,
        body,
      );
      if (mapResponse != null) {
        InsertDeliveryModel result = InsertDeliveryModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from InsertDelivery api service ==> $e :ladybug::ladybug::ladybug:');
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
        ApiEndpoint.insertDeliveryAddressURL,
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

  ///* Get DeliveryPreview api services
  Future<DeliveryPreviewModel?> deliveryPreviewGetProcessApi(
      String identifier) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).get(
        "${ApiEndpoint.deliveryPreviewURL}$identifier&lang=${GetStorage().read(
            'selectedLanguage')}",
      );
      if (mapResponse != null) {
        DeliveryPreviewModel result =
        DeliveryPreviewModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from DeliveryPreview api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* DeliveryCheckout api services
  Future<DeliveryCheckoutModel?> deliveryCheckoutProcessApi(
      {required Map<String, dynamic> body, required String ln}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.deliveryCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        DeliveryCheckoutModel result =
        DeliveryCheckoutModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from DeliveryCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* DeliveryCheckout api services
  Future<CommonSuccessModel?> deliveryCashOnCheckoutProcessApi(
      {required Map<String, dynamic> body, required String ln}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.deliveryCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result = CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from DeliveryCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* DeliveryCheckout api services
  Future<DeliveryCheckoutPaypalModel?> deliveryCheckoutPaypalProcessApi(
      {required Map<String, dynamic> body, required String ln}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.deliveryCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        DeliveryCheckoutPaypalModel result =
        DeliveryCheckoutPaypalModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from DeliveryCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }


  // authorize

    Future<ServiceAuthorizeSubmitModel?> deliveryAuthorizeSubmitApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.deliveryCheckoutURL,
        body,
      );
      if (mapResponse != null) {
        ServiceAuthorizeSubmitModel result =
        ServiceAuthorizeSubmitModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from DeliveryCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }
  
  Future<CommonSuccessModel?> deliveryAuthorizeConfirmApi(
      {required Map<String, dynamic> body}) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: false).post(
        ApiEndpoint.deliveryAuthorizeConfirm,
        body,
      );
      if (mapResponse != null) {
        CommonSuccessModel result =
        CommonSuccessModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from DeliveryCheckout api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }
}
