// To parse this JSON data, do
//
//     final whyBestModel = whyBestModelFromJson(jsonString);

import 'dart:convert';

WhyBestModel whyBestModelFromJson(String str) =>
    WhyBestModel.fromJson(json.decode(str));

String whyBestModelToJson(WhyBestModel data) => json.encode(data.toJson());

class WhyBestModel {
  final List<WhyBest>? data;

  WhyBestModel({
    this.data,
  });

  factory WhyBestModel.fromJson(Map<String, dynamic> json) => WhyBestModel(
        data: json["data"] == null
            ? []
            : List<WhyBest>.from(json["data"]!.map((x) => WhyBest.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "data": data == null
            ? []
            : List<dynamic>.from(data!.map((x) => x.toJson())),
      };
}

class WhyBest {
  final int? id;
  final String? title;
  final String? description;
  final int? status;
  final String? image;

  WhyBest({
    this.id,
    this.title,
    this.description,
    this.status,
    this.image,
  });

  factory WhyBest.fromJson(Map<String, dynamic> json) => WhyBest(
        id: json["id"],
        title: json["title"],
        description: json["description"],
        status: json["status"],
        image: json["image"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "title": title,
        "description": description,
        "status": status,
        "image": image,
      };
}
