// To parse this JSON data, do
//
//     final deliveryAreaModel = deliveryAreaModelFromJson(jsonString);

import 'dart:convert';

DeliveryAreaModel deliveryAreaModelFromJson(String str) =>
    DeliveryAreaModel.fromJson(json.decode(str));

String deliveryAreaModelToJson(DeliveryAreaModel data) =>
    json.encode(data.toJson());

class DeliveryAreaModel {
  final List<Area>? data;

  DeliveryAreaModel({
    this.data,
  });

  factory DeliveryAreaModel.fromJson(Map<String, dynamic> json) =>
      DeliveryAreaModel(
        data: json["data"] == null
            ? []
            : List<Area>.from(json["data"]!.map((x) => Area.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "data": data == null
            ? []
            : List<dynamic>.from(data!.map((x) => x.toJson())),
      };
}

class Area {
  final int? id;
  final String? name;
  final String? deliveryCharge;
  final String? flatDeliveryCharge;
  final String? currencyDeliveryCharge;
  final dynamic convertDeliveryCharge;
  final int? status;

  Area({
    this.id,
    this.name,
    this.deliveryCharge,
    this.flatDeliveryCharge,
    this.currencyDeliveryCharge,
    this.convertDeliveryCharge,
    this.status,
  });

  factory Area.fromJson(Map<String, dynamic> json) => Area(
        id: json["id"],
        name: json["name"],
        deliveryCharge: json["delivery_charge"],
        flatDeliveryCharge: json["flat_delivery_charge"],
        currencyDeliveryCharge: json["currency_delivery_charge"],
        convertDeliveryCharge: json["convert_delivery_charge"],
        status: json["status"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "name": name,
        "delivery_charge": deliveryCharge,
        "flat_delivery_charge": flatDeliveryCharge,
        "currency_delivery_charge": currencyDeliveryCharge,
        "convert_delivery_charge": convertDeliveryCharge,
        "status": status,
      };
}
