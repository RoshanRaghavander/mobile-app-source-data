// To parse this JSON data, do
//
//     final editAddressGetModel = editAddressGetModelFromJson(jsonString);

import 'dart:convert';

EditAddressGetModel editAddressGetModelFromJson(String str) =>
    EditAddressGetModel.fromJson(json.decode(str));

String editAddressGetModelToJson(EditAddressGetModel data) =>
    json.encode(data.toJson());

class EditAddressGetModel {
  final Message? message;
  final Data? data;

  EditAddressGetModel({
    this.message,
    this.data,
  });

  factory EditAddressGetModel.fromJson(Map<String, dynamic> json) =>
      EditAddressGetModel(
        message:
            json["message"] == null ? null : Message.fromJson(json["message"]),
        data: json["data"] == null ? null : Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message?.toJson(),
        "data": data?.toJson(),
      };
}

class Data {
  final int? id;

  final String? address;
  final String? landmark;
  final String? addressType;
  final String? mobile;
  final String? googleMap;


  Data({
    this.id,

    this.address,
    this.landmark,
    this.addressType,
    this.mobile,
    this.googleMap,

  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        id: json["id"],

        address: json["address"],
        landmark: json["landmark"],
        addressType: json["address_type"],
        mobile: json["mobile"],
        googleMap: json["google_map"],

      );

  Map<String, dynamic> toJson() => {
        "id": id,

        "address": address,
        "landmark": landmark,
        "address_type": addressType,
        "mobile": mobile,
        "google_map": googleMap,

      };
}

class Message {
  final List<String>? success;

  Message({
    this.success,
  });

  factory Message.fromJson(Map<String, dynamic> json) => Message(
        success: json["success"] == null
            ? []
            : List<String>.from(json["success"]!.map((x) => x)),
      );

  Map<String, dynamic> toJson() => {
        "success":
            success == null ? [] : List<dynamic>.from(success!.map((x) => x)),
      };
}
