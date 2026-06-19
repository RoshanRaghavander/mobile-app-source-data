import 'dart:convert';

PickupPreviewModel pickupPreviewModelFromJson(String str) =>
    PickupPreviewModel.fromJson(json.decode(str));

String pickupPreviewModelToJson(PickupPreviewModel data) =>
    json.encode(data.toJson());

class PickupPreviewModel {
  final Message message;
  final PickupPreviewModelData data;

  PickupPreviewModel({
    required this.message,
    required this.data,
  });

  factory PickupPreviewModel.fromJson(Map<String, dynamic> json) =>
      PickupPreviewModel(
        message: Message.fromJson(json["message"]),
        data: PickupPreviewModelData.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class PickupPreviewModelData {
  final dynamic fixedCharge;
  final PickupInfo pickupInfo;
  final List<String> dates;
  final List<ScheduleTime> scheduleTime;
  final List<Address> address;
  final List<Gateway> gateways;
  final List<PaymentType> paymentType;

  PickupPreviewModelData({
    required this.fixedCharge,
    required this.pickupInfo,
    required this.dates,
    required this.scheduleTime,
    required this.address,
    required this.gateways,
    required this.paymentType,
  });

  factory PickupPreviewModelData.fromJson(Map<String, dynamic> json) =>
      PickupPreviewModelData(
        fixedCharge: json["fixed_charge"] ?? '',
        pickupInfo: PickupInfo.fromJson(json["pickup_info"]),
        dates: List<String>.from(json["dates"].map((x) => x)),
        scheduleTime: List<ScheduleTime>.from(
            json["scheduleTime"].map((x) => ScheduleTime.fromJson(x))),
        address:
            List<Address>.from(json["address"].map((x) => Address.fromJson(x))),
        gateways: List<Gateway>.from(
            json["gateways"].map((x) => Gateway.fromJson(x))),
        paymentType: List<PaymentType>.from(
            json["paymentType"].map((x) => PaymentType.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "fixed_charge": fixedCharge,
        "pickup_info": pickupInfo.toJson(),
        "dates": List<dynamic>.from(dates.map((x) => x)),
        "scheduleTime": List<dynamic>.from(scheduleTime.map((x) => x.toJson())),
        "address": List<dynamic>.from(address.map((x) => x.toJson())),
        "gateways": List<dynamic>.from(gateways.map((x) => x.toJson())),
        "paymentType": List<dynamic>.from(paymentType.map((x) => x.toJson())),
      };
}

class Address {
  final int id;

  final dynamic address;
  final dynamic landmark;
  final dynamic addressType;
  final dynamic mobile;
  final dynamic googleMap;

  Address({
    required this.id,
    required this.address,
    required this.landmark,
    required this.addressType,
    required this.mobile,
    required this.googleMap,
  });

  factory Address.fromJson(Map<String, dynamic> json) => Address(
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

class Gateway {
  final int id;
  final dynamic image;
  final dynamic slug;

  final dynamic type;
  final dynamic alias;
  final List<String> supportedCurrencies;
  final int status;
  final List<Currency> currencies;

  Gateway({
    required this.id,
    required this.image,
    required this.slug,

    required this.type,
    required this.alias,
    required this.supportedCurrencies,
    required this.status,
    required this.currencies,
  });

  factory Gateway.fromJson(Map<String, dynamic> json) => Gateway(
        id: json["id"],
        image: json["image"] ?? '',
        slug: json["slug"] ?? '',

        type: json["type"] ?? '',
        alias: json["alias"] ?? '',
        supportedCurrencies:
            List<String>.from(json["supported_currencies"].map((x) => x)),
        status: json["status"],
        currencies: List<Currency>.from(
            json["currencies"].map((x) => Currency.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "image": image,
        "slug": slug,

        "type": type,
        "alias": alias,
        "supported_currencies":
            List<dynamic>.from(supportedCurrencies.map((x) => x)),
        "status": status,
        "currencies": List<dynamic>.from(currencies.map((x) => x.toJson())),
      };
}

class Currency {
  final int id;

  final String type;
  final String name;
  final String alias;

  final dynamic image;

  Currency({
    required this.id,

    required this.type,
    required this.name,
    required this.alias,
    required this.image,
  });

  factory Currency.fromJson(Map<String, dynamic> json) => Currency(
        id: json["id"],

        type: json["type"],
        name: json["name"],
        alias: json["alias"],
        image: json["image"] ?? '',
      );

  Map<String, dynamic> toJson() => {
        "id": id,

        "type": type,
        "name": name,
        "alias": alias,
        "image": image,
      };
}

class PaymentType {
  final int id;
  final dynamic fieldName;
  final dynamic labelName;
  final dynamic value;

  PaymentType({
    required this.id,
    required this.fieldName,
    required this.labelName,
    required this.value,
  });

  factory PaymentType.fromJson(Map<String, dynamic> json) => PaymentType(
        id: json["id"],
        fieldName: json["field_name"] ?? '',
        labelName: json["label_name"] ?? '',
        value: json["value"] ?? '',
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "field_name": fieldName,
        "label_name": labelName,
        "value": value,
      };
}

class PickupInfo {
  final int id;
  final dynamic type;
  final dynamic identifier;
  final dynamic gatewayCode;
  final dynamic currencyCode;
  final PickupInfoData data;

  PickupInfo({
    required this.id,
    required this.type,
    required this.identifier,
    required this.gatewayCode,
    required this.currencyCode,
    required this.data,
  });

  factory PickupInfo.fromJson(Map<String, dynamic> json) => PickupInfo(
        id: json["id"],
        type: json["type"] ?? '',
        identifier: json["identifier"] ?? '',
        gatewayCode: json["gateway_code"] ?? '',
        currencyCode: json["currency_code"] ?? '',
        data: PickupInfoData.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "type": type,
        "identifier": identifier,
        "gateway_code": gatewayCode,
        "currency_code": currencyCode,
        "data": data.toJson(),
      };
}

class PickupInfoData {
  final String? details;
  final List<Order> order;

  PickupInfoData({
    required this.details,
    required this.order,
  });

  factory PickupInfoData.fromJson(Map<String, dynamic> json) => PickupInfoData(
        details: json["details"] ?? "",
        order: List<Order>.from(json["order"].map((x) => Order.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "details": details,
        "order": List<dynamic>.from(order.map((x) => x.toJson())),
      };
}

class Order {
  final dynamic name;
  final dynamic quantity;
  final dynamic kg;

  Order({
    required this.name,
    required this.quantity,
    required this.kg,
  });

  factory Order.fromJson(Map<String, dynamic> json) => Order(
        name: json["name"] ?? '',
        quantity: json["quantity"] ?? '',
        kg: json["kg"] ?? '',
      );

  Map<String, dynamic> toJson() => {
        "name": name,
        "quantity": quantity,
        "kg": kg,
      };
}

class ScheduleTime {
  final int id;

  final dynamic startTime;
  final dynamic endTime;


  ScheduleTime({
    required this.id,

    required this.startTime,
    required this.endTime,

  });

  factory ScheduleTime.fromJson(Map<String, dynamic> json) => ScheduleTime(
        id: json["id"],

        startTime: json["start_time"] ?? '',
        endTime: json["end_time"] ?? '',

      );

  Map<String, dynamic> toJson() => {
        "id": id,

        "start_time": startTime,
        "end_time": endTime,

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
