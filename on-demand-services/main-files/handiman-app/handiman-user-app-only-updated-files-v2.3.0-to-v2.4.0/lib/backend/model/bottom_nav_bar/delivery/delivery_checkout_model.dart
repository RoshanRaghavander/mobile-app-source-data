import 'dart:convert';

DeliveryCheckoutModel deliveryCheckoutModelFromJson(String str) =>
    DeliveryCheckoutModel.fromJson(json.decode(str));

String deliveryCheckoutModelToJson(DeliveryCheckoutModel data) =>
    json.encode(data.toJson());

class DeliveryCheckoutModel {
  final Message message;
  final Data data;

  DeliveryCheckoutModel({
    required this.message,
    required this.data,
  });

  factory DeliveryCheckoutModel.fromJson(Map<String, dynamic> json) =>
      DeliveryCheckoutModel(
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
  final String url;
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
        url: json["url"],
        method: json["method"],
      );

  Map<String, dynamic> toJson() => {
        "gateway_type": gatewayType,
        "gateway_currency_name": gatewayCurrencyName,
        "alias": alias,
        "identify": identify,
        "url": url,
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
