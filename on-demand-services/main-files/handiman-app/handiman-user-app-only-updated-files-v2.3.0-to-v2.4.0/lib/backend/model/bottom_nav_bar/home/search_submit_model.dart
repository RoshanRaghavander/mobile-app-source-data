import 'dart:convert';

SearchSubmitModel searchSubmitModelFromJson(String str) =>
    SearchSubmitModel.fromJson(json.decode(str));

String searchSubmitModelToJson(SearchSubmitModel data) =>
    json.encode(data.toJson());

class SearchSubmitModel {
  final Message message;
  final Data data;

  SearchSubmitModel({
    required this.message,
    required this.data,
  });

  factory SearchSubmitModel.fromJson(Map<String, dynamic> json) =>
      SearchSubmitModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class Data {
  final List<Service> services;
  final String serviceImagePath;
  final String defaultImage;

  Data({
    required this.services,
    required this.serviceImagePath,
    required this.defaultImage,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        services: List<Service>.from(
            json["services"].map((x) => Service.fromJson(x))),
        serviceImagePath: json["service_image_path"],
        defaultImage: json["default_image"],
      );

  Map<String, dynamic> toJson() => {
        "services": List<dynamic>.from(services.map((x) => x.toJson())),
        "service_image_path": serviceImagePath,
        "default_image": defaultImage,
      };
}

class Service {
  final int id;
  final int vendorId;

  final dynamic serviceName;
  final dynamic item;
  final dynamic price;
  final dynamic details;
  final dynamic thumbnail;

  final dynamic scheduleTime;
  final int recommended;
  final int trending;


  Service({
    required this.id,
    required this.vendorId,

    required this.serviceName,
    required this.item,
    required this.price,
    required this.details,
    required this.thumbnail,

    required this.scheduleTime,
    required this.recommended,
    required this.trending,

  });

  factory Service.fromJson(Map<String, dynamic> json) => Service(
        id: json["id"],
        vendorId: json["vendor_id"],

        serviceName: json["service_name"] ?? '',
        item: json["item"] ?? '',
        price: json["price"] ?? '',
        details: json["details"] ?? '',
        thumbnail: json["thumbnail"] ?? '',

        scheduleTime: json["schedule_time"] ?? '',
        recommended: json["recommended"],
        trending: json["trending"],

      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "vendor_id": vendorId,

        "service_name": serviceName,
        "item": item,
        "price": price,
        "details": details,
        "thumbnail": thumbnail,

        "schedule_time": scheduleTime,
        "recommended": recommended,
        "trending": trending,

      };
}

class Message {
  final List<String> success;

  Message({
    required this.success,
  });

  factory Message.fromJson(Map<String, dynamic> json) => Message(
        success: List<String>.from(json["success"].map((x) => x)),
      );

  Map<String, dynamic> toJson() => {
        "success": List<dynamic>.from(success.map((x) => x)),
      };
}
