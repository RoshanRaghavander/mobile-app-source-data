// To parse this JSON data, do
//
//     final insertDeliveryModel = insertDeliveryModelFromJson(jsonString);

import 'dart:convert';

InsertDeliveryModel insertDeliveryModelFromJson(String str) =>
    InsertDeliveryModel.fromJson(json.decode(str));

String insertDeliveryModelToJson(InsertDeliveryModel data) =>
    json.encode(data.toJson());

class InsertDeliveryModel {
  final Message message;
  final Data data;

  InsertDeliveryModel({
    required this.message,
    required this.data,
  });

  factory InsertDeliveryModel.fromJson(Map<String, dynamic> json) =>
      InsertDeliveryModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class Data {
  final String identifier;
  final OrderInfo orderInfo;

  Data({
    required this.identifier,
    required this.orderInfo,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        identifier: json["identifier"],
        orderInfo: OrderInfo.fromJson(json["order_info"]),
      );

  Map<String, dynamic> toJson() => {
        "identifier": identifier,
        "order_info": orderInfo.toJson(),
      };
}

class OrderInfo {
  final String details;
  final List<Order> order;

  OrderInfo({
    required this.details,
    required this.order,
  });

  factory OrderInfo.fromJson(Map<String, dynamic> json) => OrderInfo(
        details: json["details"],
        order: List<Order>.from(json["order"].map((x) => Order.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "details": details,
        "order": List<dynamic>.from(order.map((x) => x.toJson())),
      };
}

class Order {
  final String name;
  final String brandName;
  final String size;
  final String price;
  final String quantity;
  final String shop;
  final String shopAddress;

  Order({
    required this.name,
    required this.brandName,
    required this.size,
    required this.price,
    required this.quantity,
    required this.shop,
    required this.shopAddress,
  });

  factory Order.fromJson(Map<String, dynamic> json) => Order(
        name: json["name"],
        brandName: json["brand_name"],
        size: json["size"],
        price: json["price"],
        quantity: json["quantity"],
        shop: json["shop"],
        shopAddress: json["shop_address"],
      );

  Map<String, dynamic> toJson() => {
        "name": name,
        "brand_name": brandName,
        "size": size,
        "price": price,
        "quantity": quantity,
        "shop": shop,
        "shop_address": shopAddress,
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
