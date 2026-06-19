import 'dart:convert';

DeliveryPreviewModel deliveryPreviewModelFromJson(String str) =>
    DeliveryPreviewModel.fromJson(json.decode(str));

String deliveryPreviewModelToJson(DeliveryPreviewModel data) =>
    json.encode(data.toJson());

class DeliveryPreviewModel {
  final Message message;
  final DeliveryPreviewModelData data;

  DeliveryPreviewModel({
    required this.message,
    required this.data,
  });

  factory DeliveryPreviewModel.fromJson(Map<String, dynamic> json) =>
      DeliveryPreviewModel(
        message: Message.fromJson(json["message"]),
        data: DeliveryPreviewModelData.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class DeliveryPreviewModelData {
  final dynamic fixedCharge;
  final dynamic percentCharge;
  final DeliveryInfo deliveryInfo;
  final List<String> dates;
  final List<ScheduleTime> scheduleTime;
  final List<Address> address;
  final List<Gateway> gateways;
  final List<PaymentType> paymentType;

  DeliveryPreviewModelData({
    required this.fixedCharge,
    required this.percentCharge,
    required this.deliveryInfo,
    required this.dates,
    required this.scheduleTime,
    required this.address,
    required this.gateways,
    required this.paymentType,
  });

  factory DeliveryPreviewModelData.fromJson(Map<String, dynamic> json) =>
      DeliveryPreviewModelData(
        fixedCharge: json["fixed_charge"] ?? '0.0',
        percentCharge: json["percent_charge"] ?? '0.0',
        deliveryInfo: DeliveryInfo.fromJson(json["delivery_info"]),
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
        "percent_charge": percentCharge,
        "delivery_info": deliveryInfo.toJson(),
        "dates": List<dynamic>.from(dates.map((x) => x)),
        "scheduleTime": List<dynamic>.from(scheduleTime.map((x) => x.toJson())),
        "address": List<dynamic>.from(address.map((x) => x.toJson())),
        "gateways": List<dynamic>.from(gateways.map((x) => x.toJson())),
        "paymentType": List<dynamic>.from(paymentType.map((x) => x.toJson())),
      };
}

class Address {
  final int id;

  final String address;
  final String landmark;
  final String addressType;
  final String mobile;
  final String googleMap;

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

class DeliveryInfo {
  final int id;
  final String type;
  final String identifier;
  final dynamic gatewayCode;
  final dynamic currencyCode;
  final DeliveryInfoData data;

  DeliveryInfo({
    required this.id,
    required this.type,
    required this.identifier,
    required this.gatewayCode,
    required this.currencyCode,
    required this.data,
  });

  factory DeliveryInfo.fromJson(Map<String, dynamic> json) => DeliveryInfo(
        id: json["id"],
        type: json["type"],
        identifier: json["identifier"],
        gatewayCode: json["gateway_code"],
        currencyCode: json["currency_code"],
        data: DeliveryInfoData.fromJson(json["data"]),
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

class DeliveryInfoData {
  final String details;
  final List<Order> order;

  DeliveryInfoData({
    required this.details,
    required this.order,
  });

  factory DeliveryInfoData.fromJson(Map<String, dynamic> json) =>
      DeliveryInfoData(
        details: json["details"],
        order: List<Order>.from(json["order"].map((x) => Order.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "details": details,
        "order": List<dynamic>.from(order.map((x) => x.toJson())),
      };
}

class Order {
  final String name;
  final String brandName;
  final dynamic size;
  final dynamic price;
  final dynamic quantity;
  final String shop;
  final String shopAddress;

  Order({
    required this.name,
    required this.brandName,
    required this.size,
    required this.price,
    required this.quantity,
    required this.shop,
    required this.shopAddress,
  });

  factory Order.fromJson(Map<String, dynamic> json) => Order(
        name: json["name"],
        brandName: json["brand_name"],
        size: json["size"] ?? "0",
        price: json["price"] ?? "0",
        quantity: json["quantity"] ?? "0",
        shop: json["shop"],
        shopAddress: json["shop_address"],
      );

  Map<String, dynamic> toJson() => {
        "name": name,
        "brand_name": brandName,
        "size": size,
        "price": price,
        "quantity": quantity,
        "shop": shop,
        "shop_address": shopAddress,
      };
}

class Gateway {
  final int id;
  final String image;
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
        image: json["image"],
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
  final dynamic value;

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
        value: json["value"] ?? '0',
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

  final String startTime;
  final String endTime;

  ScheduleTime({
    required this.id,
    required this.startTime,
    required this.endTime,
  });

  factory ScheduleTime.fromJson(Map<String, dynamic> json) => ScheduleTime(
        id: json["id"],
        startTime: json["start_time"],
        endTime: json["end_time"],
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
