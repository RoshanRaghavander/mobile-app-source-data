import 'dart:convert';

ServicePreviewModel servicePreviewModelFromJson(String str) =>
    ServicePreviewModel.fromJson(json.decode(str));

String servicePreviewModelToJson(ServicePreviewModel data) =>
    json.encode(data.toJson());

class ServicePreviewModel {
  final Message message;
  final Data data;

  ServicePreviewModel({
    required this.message,
    required this.data,
  });

  factory ServicePreviewModel.fromJson(Map<String, dynamic> json) =>
      ServicePreviewModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class Data {
  final List<ScheduleTime> scheduleTime;
  final List<Date> dates;
  final List<Gateway> gateways;
  final List<PaymentType> paymentType;

  Data({
    required this.scheduleTime,
    required this.dates,
    required this.gateways,
    required this.paymentType,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        scheduleTime: List<ScheduleTime>.from(
            json["scheduleTime"].map((x) => ScheduleTime.fromJson(x))),
        dates: List<Date>.from(json["dates"].map((x) => Date.fromJson(x))),
        gateways: List<Gateway>.from(
            json["gateways"].map((x) => Gateway.fromJson(x))),
        paymentType: List<PaymentType>.from(
            json["paymentType"].map((x) => PaymentType.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "scheduleTime": List<dynamic>.from(scheduleTime.map((x) => x.toJson())),
        "dates": List<dynamic>.from(dates.map((x) => x.toJson())),
        "gateways": List<dynamic>.from(gateways.map((x) => x.toJson())),
        "paymentType": List<dynamic>.from(paymentType.map((x) => x.toJson())),
      };
}

class Date {
  final int id;
  final String vendorId;
  final String countDate;

  Date({
    required this.id,
    required this.vendorId,
    required this.countDate,
  });

  factory Date.fromJson(Map<String, dynamic> json) => Date(
        id: json["id"],
        vendorId: json["vendor_id"],
        countDate: json["count_date"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "vendor_id": vendorId,
        "count_date": countDate,
      };
}

class Gateway {
  final int id;
  final dynamic image;
  final String slug;

  final String type;
  final String alias;
  final List<String> supportedCurrencies;

  final List<Currency> currencies;

  Gateway({
    required this.id,
    required this.image,
    required this.slug,
    required this.type,
    required this.alias,
    required this.supportedCurrencies,
    required this.currencies,
  });

  factory Gateway.fromJson(Map<String, dynamic> json) => Gateway(
        id: json["id"],
        image: json["image"] ?? '',
        slug: json["slug"],
        type: json["type"],
        alias: json["alias"],
        supportedCurrencies:
            List<String>.from(json["supported_currencies"].map((x) => x)),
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
        "currencies": List<dynamic>.from(currencies.map((x) => x.toJson())),
      };
}

class Currency {
  final int id;
  final int paymentGatewayId;
  final String type;
  final String name;
  final String alias;
  final String currencyCode;
  final String currencySymbol;
  final dynamic image;

  Currency({
    required this.id,
    required this.paymentGatewayId,
    required this.type,
    required this.name,
    required this.alias,
    required this.currencyCode,
    required this.currencySymbol,
    required this.image,
  });

  factory Currency.fromJson(Map<String, dynamic> json) => Currency(
        id: json["id"],
        paymentGatewayId: json["payment_gateway_id"],
        type: json["type"],
        name: json["name"],
        alias: json["alias"],
        currencyCode: json["currency_code"],
        currencySymbol: json["currency_symbol"],
        image: json["image"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "payment_gateway_id": paymentGatewayId,
        "type": type,
        "name": name,
        "alias": alias,
        "currency_code": currencyCode,
        "currency_symbol": currencySymbol,
        "image": image,
      };
}

class PaymentType {
  final int id;
  final String fieldName;
  final String labelName;
  final String value;

  PaymentType({
    required this.id,
    required this.fieldName,
    required this.labelName,
    required this.value,
  });

  factory PaymentType.fromJson(Map<String, dynamic> json) => PaymentType(
        id: json["id"],
        fieldName: json["field_name"],
        labelName: json["label_name"],
        value: json["value"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "field_name": fieldName,
        "label_name": labelName,
        "value": value,
      };
}

class ScheduleTime {
  final int id;
  final int vendorId;
  final String startTime;
  final String endTime;

  ScheduleTime({
    required this.id,
    required this.vendorId,
    required this.startTime,
    required this.endTime,
  });

  factory ScheduleTime.fromJson(Map<String, dynamic> json) => ScheduleTime(
        id: json["id"],
        vendorId: json["vendor_id"],
        startTime: json["start_time"],
        endTime: json["end_time"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "vendor_id": vendorId,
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
