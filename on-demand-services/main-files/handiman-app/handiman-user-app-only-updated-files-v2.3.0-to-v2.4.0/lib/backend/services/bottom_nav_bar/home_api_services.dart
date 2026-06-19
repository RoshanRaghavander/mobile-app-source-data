import 'package:get_storage/get_storage.dart';
import '/extensions/custom_extensions.dart';

import '../../model/bottom_nav_bar/home/home_model.dart';
import '../../model/bottom_nav_bar/home/search_get_model.dart';
import '../../model/bottom_nav_bar/home/search_submit_model.dart';
import '../../utils/api_method.dart';
import '../../utils/custom_snackbar.dart';
import '../api_endpoint.dart';

mixin HomeApiServices {
  ///* Get Home api services
  Future<HomeModel?> homeGetProcessApi(String ln) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: true)
          .get(ApiEndpoint.homeUrl, showResult: true);
      if (mapResponse != null) {
        HomeModel result = HomeModel.fromJson(mapResponse);
        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from Home api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* Get SearchGet api services
  static Future<SearchGetModel?> searchGetGetProcessApi(String ln) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: true).get(
        ApiEndpoint.searchGetURL,
        showResult: true,
      );
      if (mapResponse != null) {
        SearchGetModel result = SearchGetModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from SearchGet api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }

  ///* Get SearchSubmit api services
  static Future<SearchSubmitModel?> searchSubmitGetProcessApi(
      String state, city, service, ln) async {
    Map<String, dynamic>? mapResponse;
    try {
      mapResponse = await ApiMethod(isBasic: true).get(
          "/service/search?state=$state&city=$city&search=$service&lang=${GetStorage().read('selectedLanguage')}"
              .addBaseCustomURl(),
          showResult: true);
      if (mapResponse != null) {
        SearchSubmitModel result = SearchSubmitModel.fromJson(mapResponse);

        return result;
      }
    } catch (e) {
      log.e(
          ':ladybug::ladybug::ladybug: err from SearchSubmit api service ==> $e :ladybug::ladybug::ladybug:');
      CustomSnackBar.error('Something went Wrong!');
      return null;
    }
    return null;
  }
}
