// To parse this JSON data, do
//
//     final couponCodeModel = couponCodeModelFromJson(jsonString);

import 'dart:convert';

CouponCodeModel couponCodeModelFromJson(String str) =>
    CouponCodeModel.fromJson(json.decode(str));

String couponCodeModelToJson(CouponCodeModel data) =>
    json.encode(data.toJson());

class CouponCodeModel {
  final Message message;
  final Data data;

  CouponCodeModel({
    required this.message,
    required this.data,
  });

  factory CouponCodeModel.fromJson(Map<String, dynamic> json) =>
      CouponCodeModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class Data {
  final Coupon coupon;

  Data({
    required this.coupon,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        coupon: Coupon.fromJson(json["coupon"]),
      );

  Map<String, dynamic> toJson() => {
        "coupon": coupon.toJson(),
      };
}

class Coupon {
  final dynamic code;

  final dynamic amount;

  Coupon({
    required this.code,
    required this.amount,
  });

  factory Coupon.fromJson(Map<String, dynamic> json) => Coupon(
        code: json["code"],
        amount: json["amount"],
      );

  Map<String, dynamic> toJson() => {
        "code": code,
        "amount": amount,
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
