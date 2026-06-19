// ignore_for_file: prefer_interpolation_to_compose_strings, avoid_print

import 'dart:convert';
import '../../../util/api-list.dart';
import '../api/server.dart';
import '../model/response/banner_model.dart';

class BannerRepo {
  static Server server = Server();
  static BannerModel bannerModelData = BannerModel();

  static Future<BannerModel?> getBanner() async {
    try {
      await server
          .getRequestWithoutToken(
        endPoint: APIList.banner,
      )
          .then((response) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);
          bannerModelData = BannerModel.fromJson(jsonResponse);
          return bannerModelData;
        }
      });
      return bannerModelData;
    } catch (e) {
      print(e);
    }
    return null;
  }
}
