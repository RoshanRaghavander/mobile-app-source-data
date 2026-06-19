// To parse this JSON data, do
//
//     final notificationKeysResponse = notificationKeysResponseFromJson(jsonString);

import 'dart:convert';

NotificationKeysResponse notificationKeysResponseFromJson(String str) => NotificationKeysResponse.fromJson(json.decode(str));

class NotificationKeysResponse {
  dynamic msg;
  Data? data;
  bool? success;

  NotificationKeysResponse({
    this.msg,
    this.data,
    this.success,
  });

  factory NotificationKeysResponse.fromJson(Map<String, dynamic> json) => NotificationKeysResponse(
        msg: json["msg"],
        data: json["data"] == null ? null : Data.fromJson(json["data"]),
        success: json["success"],
      );
}

class Data {
  String? appId;
  String? restApiKey;
  String? authKey;
  String? projectNumber;
  bool isNotificationEnabled;

  Data({
    this.appId,
    this.restApiKey,
    this.authKey,
    this.projectNumber,
    this.isNotificationEnabled = false,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        isNotificationEnabled: json["is_notification_enabled"],
        appId: json["APP_ID_OWNER"],
        restApiKey: json["REST_API_KEY_OWNER"],
        authKey: json["USER_AUTH_KEY"],
        projectNumber: json["PROJECT_NUMBER"],
      );
}
