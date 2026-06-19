import 'dart:convert';

AddressListModel addressListModelFromJson(String str) =>
    AddressListModel.fromJson(json.decode(str));

String addressListModelToJson(AddressListModel data) =>
    json.encode(data.toJson());

class AddressListModel {
  final Message message;
  final List<Datum> data;

  AddressListModel({
    required this.message,
    required this.data,
  });

  factory AddressListModel.fromJson(Map<String, dynamic> json) =>
      AddressListModel(
        message: Message.fromJson(json["message"]),
        data: List<Datum>.from(json["data"].map((x) => Datum.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": List<dynamic>.from(data.map((x) => x.toJson())),
      };
}

class Datum {
  final int id;

  final dynamic address;
  final dynamic landmark;
  final dynamic addressType;
  final dynamic mobile;
  final dynamic googleMap;

  Datum({
    required this.id,
    required this.address,
    required this.landmark,
    required this.addressType,
    required this.mobile,
    required this.googleMap,
  });

  factory Datum.fromJson(Map<String, dynamic> json) => Datum(
        id: json["id"],
        address: json["address"] ?? '',
        landmark: json["landmark"] ?? '',
        addressType: json["address_type"] ?? '',
        mobile: json["mobile"] ?? '',
        googleMap: json["google_map"] ?? '',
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
