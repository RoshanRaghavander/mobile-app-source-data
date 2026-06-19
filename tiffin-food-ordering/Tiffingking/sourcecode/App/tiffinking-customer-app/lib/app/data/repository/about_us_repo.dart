// ignore_for_file: prefer_interpolation_to_compose_strings, avoid_print

import 'dart:convert';
import 'package:tiffinking/app/data/model/response/why_best_model.dart';

import '../../../util/api-list.dart';
import '../api/server.dart';
import '../model/response/about_us_model.dart';

class AboutUsRepo {
  static Server server = Server();
  static AboutUsModel aboutUsModelData = AboutUsModel();
  static WhyBestModel whyBestModelData = WhyBestModel();

  static Future<AboutUsModel?> getAboutUs() async {
    try {
      await server
          .getRequestWithoutToken(
        endPoint: APIList.aboutUs,
      )
          .then((response) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);
          aboutUsModelData = AboutUsModel.fromJson(jsonResponse);
          return aboutUsModelData;
        }
      });
      return aboutUsModelData;
    } catch (e) {
      print(e);
    }
    return null;
  }

  static Future<WhyBestModel?> getWhyBest() async {
    try {
      await server
          .getRequestWithoutToken(
        endPoint: APIList.whyBest,
      )
          .then((response) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);
          whyBestModelData = WhyBestModel.fromJson(jsonResponse);
          return whyBestModelData;
        }
      });
      return whyBestModelData;
    } catch (e) {
      print(e);
    }
    return null;
  }
}
