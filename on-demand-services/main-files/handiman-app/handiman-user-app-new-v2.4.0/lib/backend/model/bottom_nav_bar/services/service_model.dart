import 'dart:convert';

ServiceModel serviceModelFromJson(String str) =>
    ServiceModel.fromJson(json.decode(str));

String serviceModelToJson(ServiceModel data) => json.encode(data.toJson());

class ServiceModel {
  final Message message;
  final Data data;

  ServiceModel({
    required this.message,
    required this.data,
  });

  factory ServiceModel.fromJson(Map<String, dynamic> json) => ServiceModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class Data {
  final String serviceImagePath;
  final String categoryImagePath;
  final String defaultImage;
  final String currencyCode;
  final List<Category> categories;

  Data({
    required this.serviceImagePath,
    required this.categoryImagePath,
    required this.defaultImage,
    required this.currencyCode,
    required this.categories,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        serviceImagePath: json["service_image_path"],
        categoryImagePath: json["category_image_path"],
        defaultImage: json["default_image"],
        currencyCode: json["currency_code"],
        categories: List<Category>.from(
            json["categories"].map((x) => Category.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "service_image_path": serviceImagePath,
        "category_image_path": categoryImagePath,
        "default_image": defaultImage,
        "currency_code": currencyCode,
        "categories": List<dynamic>.from(categories.map((x) => x.toJson())),
      };
}

class Category {
  late final int id;
  final String name;
  final String slug;
  final String image;



  final List<Service> service;
  final Fees fees;

  Category({
    required this.id,
    required this.name,
    required this.slug,
    required this.image,

    required this.service,
    required this.fees,
  });

  factory Category.fromJson(Map<String, dynamic> json) => Category(
      id: json["id"],
      name: json["name"],
      slug: json["slug"],
      image: json["image"],

      service:
          List<Service>.from(json["service"].map((x) => Service.fromJson(x))),
      fees: json["fees"] != null
          ? Fees.fromJson(json["fees"])
          : Fees(
              id: 0,
              categoryId: 0,
              vendorFixedCharge: "",
              vendorPercentCharge: "",
              userFixedCharge: "",
              userPercentCharge: "",
            ));

  Map<String, dynamic> toJson() => {
        "id": id,
        "name": name,
        "slug": slug,
        "image": image,

        "service": List<dynamic>.from(service.map((x) => x.toJson())),
        "fees": fees.toJson(),
      };
}

class Fees {
  final int id;
  final int categoryId;
  final dynamic vendorFixedCharge;
  final dynamic vendorPercentCharge;
  final dynamic userFixedCharge;
  final dynamic userPercentCharge;

  Fees({
    required this.id,
    required this.categoryId,
    required this.vendorFixedCharge,
    required this.vendorPercentCharge,
    required this.userFixedCharge,
    required this.userPercentCharge,
  });

  factory Fees.fromJson(Map<String, dynamic> json) => Fees(
        id: json["id"],
        categoryId: json["category_id"],
        vendorFixedCharge: json["vendor_fixed_charge"] ?? '0.0',
        vendorPercentCharge: json["vendor_percent_charge"] ?? '0.0',
        userFixedCharge: json["user_fixed_charge"] ?? '0.0',
        userPercentCharge: json["user_percent_charge"] ?? '0.0',
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "category_id": categoryId,
        "vendor_fixed_charge": vendorFixedCharge,
        "vendor_percent_charge": vendorPercentCharge,
        "user_fixed_charge": userFixedCharge,
        "user_percent_charge": userPercentCharge,
      };
}

class Service {
  final int id;
  final int vendorId;
  final int categoryId;
  final int stateId;
  final int cityId;
  final String serviceName;
  final String item;
  final String price;
  final String details;
  final String thumbnail;

  final dynamic rejectedReason;

  Service({
    required this.id,
    required this.vendorId,
    required this.categoryId,
    required this.stateId,
    required this.cityId,
    required this.serviceName,
    required this.item,
    required this.price,
    required this.details,
    required this.thumbnail,

    required this.rejectedReason,
  });

  factory Service.fromJson(Map<String, dynamic> json) => Service(
        id: json["id"],
        vendorId: json["vendor_id"],
        categoryId: json["category_id"],
        stateId: json["state_id"],
        cityId: json["city_id"],
        serviceName: json["service_name"],
        item: json["item"],
        price: json["price"],
        details: json["details"],
        thumbnail: json["thumbnail"],

        rejectedReason: json["rejected_reason"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "vendor_id": vendorId,
        "category_id": categoryId,
        "state_id": stateId,
        "city_id": cityId,
        "service_name": serviceName,
        "item": item,
        "price": price,
        "details": details,
        "thumbnail": thumbnail,

        "rejected_reason": rejectedReason,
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
