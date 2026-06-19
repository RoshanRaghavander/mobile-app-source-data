// To parse this JSON data, do
//
//     final deliveryAreaDetailsModel = deliveryAreaDetailsModelFromJson(jsonString);

import 'dart:convert';

DeliveryAreaDetailsModel deliveryAreaDetailsModelFromJson(String str) =>
    DeliveryAreaDetailsModel.fromJson(json.decode(str));

String deliveryAreaDetailsModelToJson(DeliveryAreaDetailsModel data) =>
    json.encode(data.toJson());

class DeliveryAreaDetailsModel {
  final AreaDetails? data;

  DeliveryAreaDetailsModel({
    this.data,
  });

  factory DeliveryAreaDetailsModel.fromJson(Map<String, dynamic> json) =>
      DeliveryAreaDetailsModel(
        data: json["data"] == null ? null : AreaDetails.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "data": data?.toJson(),
      };
}

class AreaDetails {
  final int? id;
  final String? name;
  final String? deliveryCharge;
  final String? flatDeliveryCharge;
  final String? currencyDeliveryCharge;
  final double? convertDeliveryCharge;
  final int? status;

  AreaDetails({
    this.id,
    this.name,
    this.deliveryCharge,
    this.flatDeliveryCharge,
    this.currencyDeliveryCharge,
    this.convertDeliveryCharge,
    this.status,
  });

  factory AreaDetails.fromJson(Map<String, dynamic> json) => AreaDetails(
        id: json["id"],
        name: json["name"],
        deliveryCharge: json["delivery_charge"],
        flatDeliveryCharge: json["flat_delivery_charge"],
        currencyDeliveryCharge: json["currency_delivery_charge"],
        convertDeliveryCharge: json["convert_delivery_charge"]?.toDouble(),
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
