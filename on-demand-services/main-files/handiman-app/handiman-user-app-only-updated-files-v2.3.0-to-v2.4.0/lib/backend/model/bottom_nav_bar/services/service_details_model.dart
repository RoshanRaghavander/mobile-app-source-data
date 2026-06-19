import 'dart:convert';

ServiceDetailsModel serviceDetailsModelFromJson(String str) =>
    ServiceDetailsModel.fromJson(json.decode(str));

String serviceDetailsModelToJson(ServiceDetailsModel data) =>
    json.encode(data.toJson());

class ServiceDetailsModel {
  final Message message;
  final Data data;

  ServiceDetailsModel({
    required this.message,
    required this.data,
  });

  factory ServiceDetailsModel.fromJson(Map<String, dynamic> json) =>
      ServiceDetailsModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() =>
      {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class Data {
  final String serviceImagePath;
  final String currencyCode;
  final String defaultImage;
  final String userImage;
  final ServiceDetails serviceDetails;
  final List<Review> reviews;

  Data({
    required this.serviceImagePath,
    required this.currencyCode,
    required this.defaultImage,
    required this.userImage,
    required this.serviceDetails,
    required this.reviews,
  });

  factory Data.fromJson(Map<String, dynamic> json) =>
      Data(
        serviceImagePath: json["service_image_path"],
        currencyCode: json["currency_code"],
        defaultImage: json["default_image"],
        userImage: json["user_image"],
        serviceDetails: ServiceDetails.fromJson(json["serviceDetails"]),
        reviews:
        List<Review>.from(json["reviews"].map((x) => Review.fromJson(x))),
      );

  Map<String, dynamic> toJson() =>
      {
        "service_image_path": serviceImagePath,
        "currency_code": currencyCode,
        "default_image": defaultImage,
        "user_image": userImage,
        "serviceDetails": serviceDetails.toJson(),
        "reviews": List<dynamic>.from(reviews.map((x) => x.toJson())),
      };
}

class Review {
  final int id;
  final String name;
  final String comment;
  final String image;
  final DateTime date;

  Review({
    required this.id,
    required this.name,
    required this.comment,
    required this.image,
    required this.date,
  });

  factory Review.fromJson(Map<String, dynamic> json) =>
      Review(
        id: json["id"],
        name: json["name"],
        comment: json["comment"],
        image: json["image"],
        date: DateTime.parse(json["date"]),
      );

  Map<String, dynamic> toJson() =>
      {
        "id": id,
        "name": name,
        "comment": comment,
        "image": image,
        "date": date.toIso8601String(),
      };
}

class ServiceDetails {
  final int id;
  final int vendorId;
  final String image;
  final String vendor;
  final String serviceName;
  final String item;
  final String price;
  final String details;

  ServiceDetails({
    required this.id,
    required this.vendorId,
    required this.image,
    required this.vendor,
    required this.serviceName,
    required this.item,
    required this.price,
    required this.details,
  });

  factory ServiceDetails.fromJson(Map<String, dynamic> json) =>
      ServiceDetails(
        id: json["id"],
        vendorId: json["vendor_id"],
        image: json["image"],
        vendor: json["vendor"],
        serviceName: json["service_name"],
        item: json["item"],
        price: json["price"],
        details: json["details"],
      );

  Map<String, dynamic> toJson() =>
      {
        "id": id,
        "vendor_id": vendorId,
        "image": image,
        "vendor": vendor,
        "service_name": serviceName,
        "item": item,
        "price": price,
        "details": details,
      };
}

class Message {
  final List<String> success;

  Message({
    required this.success,
  });

  factory Message.fromJson(Map<String, dynamic> json) =>
      Message(
        success: List<String>.from(json["success"].map((x) => x)),
      );

  Map<String, dynamic> toJson() =>
      {
        "success": List<dynamic>.from(success.map((x) => x)),
      };
}
