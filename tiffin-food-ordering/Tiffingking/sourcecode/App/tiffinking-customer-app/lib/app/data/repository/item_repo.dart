// ignore_for_file: prefer_interpolation_to_compose_strings

import 'dart:convert';
import '../../../util/api-list.dart';
import '../api/server.dart';
import '../model/response/item_model.dart';
import '../model/response/meal_days_model.dart';

class ItemRepo {
  static Server server = Server();
  static ItemModel itemModel = ItemModel();
  static MealDays mealDays = MealDays();

  static Future<ItemModel?> getItem() async {
    try {
      await server
          .getRequestWithoutToken(
        endPoint: APIList.itemList! + "?status=5",
      )
          .then((response) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);
          itemModel = ItemModel.fromJson(jsonResponse);
          return itemModel;
        }
      });
      return itemModel;
    } catch (e) {
      return null;
    }
  }

  static Future<MealDays?> getMealDays() async {
    try {
      await server
          .getRequestWithoutToken(
        endPoint: APIList.mealDays!,
      )
          .then((response) {
        if (response != null && response.statusCode == 200) {
          final jsonResponse = json.decode(response.body);
          mealDays = MealDays.fromJson(jsonResponse);
          return mealDays;
        }
      });
      return mealDays;
    } catch (e) {
      return null;
    }
  }
}
