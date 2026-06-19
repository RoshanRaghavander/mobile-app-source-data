// To parse this JSON data, do
//
//     final countModel = countModelFromJson(jsonString);

import 'dart:convert';

CountModel countModelFromJson(String str) =>
    CountModel.fromJson(json.decode(str));

String countModelToJson(CountModel data) => json.encode(data.toJson());

class CountModel {
  CountModel({this.data});

  CountData? data;

  factory CountModel.fromJson(Map<String, dynamic> json) => CountModel(
    data: json["data"] == null ? null : CountData.fromJson(json["data"]),
  );

  Map<String, dynamic> toJson() => {"data": data?.toJson()};
}

class CountData {
  CountData({this.totalDelivered, this.totalPending});

  int? totalPending;
  int? totalDelivered;

  factory CountData.fromJson(Map<String, dynamic> json) => CountData(
    totalDelivered: json["total_delivered"],
    totalPending: json["total_pending"],
  );

  Map<String, dynamic> toJson() => {
    "total_delivered": totalDelivered,
    "total_pending": totalPending,
  };
}
