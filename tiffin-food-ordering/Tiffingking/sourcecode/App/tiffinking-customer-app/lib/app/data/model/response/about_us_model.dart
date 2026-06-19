// To parse this JSON data, do
//
//     final aboutUsModel = aboutUsModelFromJson(jsonString);

import 'dart:convert';

AboutUsModel aboutUsModelFromJson(String str) =>
    AboutUsModel.fromJson(json.decode(str));

String aboutUsModelToJson(AboutUsModel data) => json.encode(data.toJson());

class AboutUsModel {
  final AboutUs? data;

  AboutUsModel({
    this.data,
  });

  factory AboutUsModel.fromJson(Map<String, dynamic> json) => AboutUsModel(
        data: json["data"] == null ? null : AboutUs.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "data": data?.toJson(),
      };
}

class AboutUs {
  final int? detailsPageId;
  final String? title;
  final String? description;
  final String? image;

  AboutUs({
    this.detailsPageId,
    this.title,
    this.description,
    this.image,
  });

  factory AboutUs.fromJson(Map<String, dynamic> json) => AboutUs(
        detailsPageId: json["details_page_id"],
        title: json["title"],
        description: json["description"],
        image: json["image"],
      );

  Map<String, dynamic> toJson() => {
        "details_page_id": detailsPageId,
        "title": title,
        "description": description,
        "image": image,
      };
}
