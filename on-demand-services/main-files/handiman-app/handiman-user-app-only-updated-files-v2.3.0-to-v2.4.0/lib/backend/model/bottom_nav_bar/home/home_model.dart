import 'dart:convert';

HomeModel homeModelFromJson(String str) => HomeModel.fromJson(json.decode(str));

String homeModelToJson(HomeModel data) => json.encode(data.toJson());

class HomeModel {
  final Message message;
  final Data data;

  HomeModel({
    required this.message,
    required this.data,
  });

  factory HomeModel.fromJson(Map<String, dynamic> json) => HomeModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class Data {
  final String siteSection;
  final String serviceImagePath;
  final String categoryImagePath;
  final String defaultImage;
  final BannerSection bannerSection;
  final List<Category> categories;
  final List<Service> recommendedService;
  final List<Service> trendingService;

  final dynamic currencyCode;
  final List<ItemsDatum> itemsData;

  Data({
    required this.siteSection,
    required this.serviceImagePath,
    required this.defaultImage,
    required this.bannerSection,
    required this.categories,
    required this.recommendedService,
    required this.trendingService,

    required this.itemsData,
    required this.categoryImagePath,
    required this.currencyCode,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        siteSection: json["site-section"],
        currencyCode: json["currency_code"] ?? '',
        serviceImagePath: json["service_image_path"],
        categoryImagePath: json["category_image_path"],
        defaultImage: json["default_image"],
        bannerSection: BannerSection.fromJson(json["banner_section"]),
        categories: List<Category>.from(
            json["categories"].map((x) => Category.fromJson(x))),
        recommendedService: List<Service>.from(
            json["recommended_service"].map((x) => Service.fromJson(x))),
        trendingService: List<Service>.from(
            json["trending_service"].map((x) => Service.fromJson(x))),

        itemsData: List<ItemsDatum>.from(
            json["itemsData"].map((x) => ItemsDatum.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "site-section": siteSection,
        "currency_code": currencyCode,
        "service_image_path": serviceImagePath,
        "category_image_path": categoryImagePath,
        "default_image": defaultImage,
        "banner_section": bannerSection.toJson(),
        "categories": List<dynamic>.from(categories.map((x) => x.toJson())),
        "recommended_service":
            List<dynamic>.from(recommendedService.map((x) => x.toJson())),
        "trending_service":
            List<dynamic>.from(trendingService.map((x) => x.toJson())),

        "itemsData": List<dynamic>.from(itemsData.map((x) => x.toJson())),
      };
}

class BannerSection {
  final int id;
  final BannerSectionValue value;
  final dynamic status;
  final dynamic serialize;
  BannerSection({
    required this.id,

    required this.value,
    required this.status,
    required this.serialize,
  });

  factory BannerSection.fromJson(Map<String, dynamic> json) => BannerSection(
        id: json["id"],
        value: BannerSectionValue.fromJson(json["value"]),
        status: json["status"],
        serialize: json["serialize"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "value": value.toJson(),
        "status": status,
        "serialize": serialize,
      };
}

class BannerSectionValue {
  final dynamic image;


  BannerSectionValue({
    required this.image,

  });

  factory BannerSectionValue.fromJson(Map<String, dynamic> json) =>
      BannerSectionValue(
        image: json["image"] ?? '',

      );

  Map<String, dynamic> toJson() => {
        "image": image,

      };
}

class Category {
  final int id;
  final dynamic name;
  final dynamic slug;
  final dynamic image;
  final dynamic adminId;


  final List<State> states;

  Category({
    required this.id,
    required this.name,
    required this.slug,
    required this.image,
    required this.adminId,

    required this.states,
  });

  factory Category.fromJson(Map<String, dynamic> json) => Category(
        id: json["id"],
        name: json["name"] ?? '',
        slug: json["slug"] ?? '',
        image: json["image"] ?? '',
        adminId: json["admin_id"] ?? '',

        states: List<State>.from(json["states"].map((x) => State.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "name": name,
        "slug": slug,
        "image": image,
        "admin_id": adminId,

        "states": List<dynamic>.from(states.map((x) => x.toJson())),
      };
}

class State {
  final int id;

  final dynamic name;
  final dynamic slug;




  State({
    required this.id,

    required this.name,
    required this.slug,


  });

  factory State.fromJson(Map<String, dynamic> json) => State(
        id: json["id"],

        name: json["name"] ?? '',
        slug: json["slug"] ?? '',


      );

  Map<String, dynamic> toJson() => {
        "id": id,

        "name": name,
        "slug": slug,


      };
}



class ItemsDatum {
  final dynamic name;
  final dynamic teamTitle;
  final dynamic image;

  ItemsDatum({
    required this.name,
    required this.teamTitle,
    required this.image,
  });

  factory ItemsDatum.fromJson(Map<String, dynamic> json) => ItemsDatum(
        name: json["name"] ?? '',
        teamTitle: json["team_title"] ?? '',
        image: json["image"] ?? '',
      );

  Map<String, dynamic> toJson() => {
        "name": name,
        "team_title": teamTitle,
        "image": image,
      };
}

class Service {
  final int id;


  final dynamic serviceName;
  final dynamic item;
  final dynamic price;
  final dynamic details;
  final dynamic thumbnail;

  final dynamic scheduleTime;


  Service({
    required this.id,


    required this.serviceName,
    required this.item,
    required this.price,
    required this.details,
    required this.thumbnail,

    required this.scheduleTime,

  });

  factory Service.fromJson(Map<String, dynamic> json) => Service(
        id: json["id"],

        serviceName: json["service_name"] ?? '',
        item: json["item"] ?? '',
        price: json["price"] ?? '',
        details: json["details"] ?? '',
        thumbnail: json["thumbnail"] ?? '',

        scheduleTime: json["schedule_time"] ?? '',

      );

  Map<String, dynamic> toJson() => {
        "id": id,

        "service_name": serviceName,
        "item": item,
        "price": price,
        "details": details,
        "thumbnail": thumbnail,

        "schedule_time": scheduleTime,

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
