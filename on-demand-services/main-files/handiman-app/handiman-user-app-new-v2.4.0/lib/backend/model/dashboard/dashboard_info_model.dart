// To parse this JSON data, do
//
//     final dashboardModel = dashboardModelFromJson(jsonString);

import 'dart:convert';

DashboardModel dashboardModelFromJson(String str) =>
    DashboardModel.fromJson(json.decode(str));

String dashboardModelToJson(DashboardModel data) => json.encode(data.toJson());

class DashboardModel {
  final Message message;
  final Data data;

  DashboardModel({
    required this.message,
    required this.data,
  });

  factory DashboardModel.fromJson(Map<String, dynamic> json) => DashboardModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class Data {
  final int completeOrder;
  final UserWallet userWallet;
  final int activeTicket;
  final int pendingTicket;

  Data({
    required this.completeOrder,
    required this.userWallet,
    required this.activeTicket,
    required this.pendingTicket,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        completeOrder: json["complete_order"],
        userWallet: UserWallet.fromJson(json["user_wallet"]),
        activeTicket: json["active_ticket"],
        pendingTicket: json["pending_ticket"],
      );

  Map<String, dynamic> toJson() => {
        "complete_order": completeOrder,
        "user_wallet": userWallet.toJson(),
        "active_ticket": activeTicket,
        "pending_ticket": pendingTicket,
      };
}

class UserWallet {
  final int id;
  final int userId;
  final int currencyId;
  final dynamic balance;
  final int status;

  UserWallet({
    required this.id,
    required this.userId,
    required this.currencyId,
    required this.balance,
    required this.status,
  });

  factory UserWallet.fromJson(Map<String, dynamic> json) => UserWallet(
        id: json["id"],
        userId: json["user_id"],
        currencyId: json["currency_id"],
        balance: json["balance"] ?? '0.0',
        status: json["status"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "user_id": userId,
        "currency_id": currencyId,
        "balance": balance,
        "status": status,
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
