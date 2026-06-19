// ignore_for_file: prefer_interpolation_to_compose_strings, avoid_print

import 'dart:convert';
import '../../../util/api-list.dart';
import '../api/server.dart';
import '../model/response/faq_model.dart';

class FaqRepo {
  static Server server = Server();
  static FaqModel faqModelData = FaqModel();

  static Future<FaqModel?> getFaqs() async {
    try {
      await server
          .getRequestWithoutToken(
        endPoint: APIList.faq,
      )
          .then((response) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);
          faqModelData = FaqModel.fromJson(jsonResponse);
          return faqModelData;
        }
      });
      return faqModelData;
    } catch (e) {
      print(e);
    }
    return null;
  }
}
