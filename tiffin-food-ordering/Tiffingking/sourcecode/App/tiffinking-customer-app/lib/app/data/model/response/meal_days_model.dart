// To parse this JSON data, do
//
//     final mealDays = mealDaysFromJson(jsonString);

import 'dart:convert';

MealDays mealDaysFromJson(String str) => MealDays.fromJson(json.decode(str));

String mealDaysToJson(MealDays data) => json.encode(data.toJson());

class MealDays {
  final List<Days>? data;

  MealDays({
    this.data,
  });

  factory MealDays.fromJson(Map<String, dynamic> json) => MealDays(
        data: json["data"] == null
            ? []
            : List<Days>.from(json["data"]!.map((x) => Days.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "data": data == null
            ? []
            : List<dynamic>.from(data!.map((x) => x.toJson())),
      };
}

class Days {
  final int? id;
  final int? numberOfDays;
  final int? status;

  Days({
    this.id,
    this.numberOfDays,
    this.status,
  });

  factory Days.fromJson(Map<String, dynamic> json) => Days(
        id: json["id"],
        numberOfDays: json["number_of_days"],
        status: json["status"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "number_of_days": numberOfDays,
        "status": status,
      };
}
