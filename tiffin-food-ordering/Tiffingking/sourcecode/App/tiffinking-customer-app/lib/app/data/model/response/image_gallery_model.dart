// To parse this JSON data, do
//
//     final imageGalleryModel = imageGalleryModelFromJson(jsonString);

import 'dart:convert';

ImageGalleryModel imageGalleryModelFromJson(String str) =>
    ImageGalleryModel.fromJson(json.decode(str));

String imageGalleryModelToJson(ImageGalleryModel data) =>
    json.encode(data.toJson());

class ImageGalleryModel {
  final List<Images>? data;

  ImageGalleryModel({
    this.data,
  });

  factory ImageGalleryModel.fromJson(Map<String, dynamic> json) =>
      ImageGalleryModel(
        data: json["data"] == null
            ? []
            : List<Images>.from(json["data"]!.map((x) => Images.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "data": data == null
            ? []
            : List<dynamic>.from(data!.map((x) => x.toJson())),
      };
}

class Images {
  final int? id;
  final String? title;
  final int? status;
  final String? image;

  Images({
    this.id,
    this.title,
    this.status,
    this.image,
  });

  factory Images.fromJson(Map<String, dynamic> json) => Images(
        id: json["id"],
        title: json["title"],
        status: json["status"],
        image: json["image"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "title": title,
        "status": status,
        "image": image,
      };
}
