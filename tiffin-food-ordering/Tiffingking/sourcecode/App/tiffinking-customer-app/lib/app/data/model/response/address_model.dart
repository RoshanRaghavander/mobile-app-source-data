// To parse this JSON data, do
//
//     final addressModel = addressModelFromJson(jsonString);

import 'dart:convert';

AddressModel addressModelFromJson(String str) =>
    AddressModel.fromJson(json.decode(str));

String addressModelToJson(AddressModel data) => json.encode(data.toJson());

class AddressModel {
  final Address? data;

  AddressModel({
    this.data,
  });

  factory AddressModel.fromJson(Map<String, dynamic> json) => AddressModel(
        data: json["data"] == null ? null : Address.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "data": data?.toJson(),
      };
}

class Address {
  final int? id;
  final int? userId;
  final String? name;
  final String? address;
  final int? areaId;
  final String? countryCode;
  final String? phone;

  Address({
    this.id,
    this.userId,
    this.name,
    this.address,
    this.areaId,
    this.countryCode,
    this.phone,
  });

  factory Address.fromJson(Map<String, dynamic> json) => Address(
        id: json["id"],
        userId: json["user_id"],
        name: json["name"],
        address: json["address"],
        areaId: json["area_id"],
        countryCode: json["country_code"],
        phone: json["phone"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "user_id": userId,
        "name": name,
        "address": address,
        "area_id": areaId,
        "country_code": countryCode,
        "phone": phone,
      };
}
