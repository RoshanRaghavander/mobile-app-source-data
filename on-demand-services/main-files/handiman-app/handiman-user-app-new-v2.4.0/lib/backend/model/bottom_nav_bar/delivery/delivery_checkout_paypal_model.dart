import 'dart:convert';

DeliveryCheckoutPaypalModel deliveryCheckoutPaypalModelFromJson(String str) =>
    DeliveryCheckoutPaypalModel.fromJson(json.decode(str));

String deliveryCheckoutPaypalModelToJson(DeliveryCheckoutPaypalModel data) =>
    json.encode(data.toJson());

class DeliveryCheckoutPaypalModel {
  final Message message;
  final Data data;

  DeliveryCheckoutPaypalModel({
    required this.message,
    required this.data,
  });

  factory DeliveryCheckoutPaypalModel.fromJson(Map<String, dynamic> json) =>
      DeliveryCheckoutPaypalModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class Data {
  final String gatewayType;
  final String gatewayCurrencyName;
  final String alias;
  final String identify;
  final List<Url> url;
  final String method;

  Data({
    required this.gatewayType,
    required this.gatewayCurrencyName,
    required this.alias,
    required this.identify,
    required this.url,
    required this.method,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        gatewayType: json["gateway_type"],
        gatewayCurrencyName: json["gateway_currency_name"],
        alias: json["alias"],
        identify: json["identify"],
        url: List<Url>.from(json["url"].map((x) => Url.fromJson(x))),
        method: json["method"],
      );

  Map<String, dynamic> toJson() => {
        "gateway_type": gatewayType,
        "gateway_currency_name": gatewayCurrencyName,
        "alias": alias,
        "identify": identify,
        "url": List<dynamic>.from(url.map((x) => x.toJson())),
        "method": method,
      };
}

class Url {
  final String href;
  final String rel;
  final String method;

  Url({
    required this.href,
    required this.rel,
    required this.method,
  });

  factory Url.fromJson(Map<String, dynamic> json) => Url(
        href: json["href"],
        rel: json["rel"],
        method: json["method"],
      );

  Map<String, dynamic> toJson() => {
        "href": href,
        "rel": rel,
        "method": method,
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
