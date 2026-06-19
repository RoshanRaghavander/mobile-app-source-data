// To parse this JSON data, do
//
//     final commonResponse = commonResponseFromJson(jsonString);

import 'dart:convert';

CommonResponse commonResponseFromJson(String str) => CommonResponse.fromJson(json.decode(str));

String commonResponseResponseToJson(CommonResponse data) => json.encode(data.toJson());

class CommonResponse {
  String? msg;
  bool? success;

  CommonResponse({
    this.msg,
    this.success,
  });

  factory CommonResponse.fromJson(Map<String, dynamic> json) => CommonResponse(
        msg: json["msg"],
        success: json["success"],
      );

  Map<String, dynamic> toJson() => {
        "msg": msg,
        "success": success,
      };
}
