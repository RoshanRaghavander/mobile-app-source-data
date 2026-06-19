import 'dart:convert';

TransactionHistoryModel transactionHistoryModelFromJson(String str) =>
    TransactionHistoryModel.fromJson(json.decode(str));

String transactionHistoryModelToJson(TransactionHistoryModel data) =>
    json.encode(data.toJson());

class TransactionHistoryModel {
  final Message message;
  final Data data;

  TransactionHistoryModel({
    required this.message,
    required this.data,
  });

  factory TransactionHistoryModel.fromJson(Map<String, dynamic> json) =>
      TransactionHistoryModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class Data {
  final List<ServiceOrder> serviceOrders;
  final List<PickupOrder> pickupOrders;
  final List<DeliveryOrder> deliveryOrders;

  Data({
    required this.serviceOrders,
    required this.pickupOrders,
    required this.deliveryOrders,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        serviceOrders: List<ServiceOrder>.from(
            json["service_orders"].map((x) => ServiceOrder.fromJson(x))),
        pickupOrders: List<PickupOrder>.from(
            json["pickup_orders"].map((x) => PickupOrder.fromJson(x))),
        deliveryOrders: List<DeliveryOrder>.from(
            json["delivery_orders"].map((x) => DeliveryOrder.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "service_orders":
            List<dynamic>.from(serviceOrders.map((x) => x.toJson())),
        "pickup_orders":
            List<dynamic>.from(pickupOrders.map((x) => x.toJson())),
        "delivery_orders":
            List<dynamic>.from(deliveryOrders.map((x) => x.toJson())),
      };
}

class DeliveryOrder {
  final dynamic trx;
  final dynamic type;
  final dynamic paymentType;
  final dynamic gatewayName;
  final dynamic requestAmount;
  final dynamic charge;
  final dynamic payable;
  final dynamic currency;
  final dynamic payableCurrency;
  final List<DeliveryOrderPickupInfo> pickupInfo;
  final dynamic name;
  final dynamic phone;
  final dynamic scheduleTime;
  final dynamic scheduleDate;
  final dynamic address;
  final dynamic landmark;
  final dynamic shortaddress;
  final dynamic fulladdress;
  final dynamic deliveryPhone;
  final dynamic status;

  DeliveryOrder({
    required this.trx,
    required this.type,
    required this.paymentType,
    required this.gatewayName,
    required this.requestAmount,
    required this.charge,
    required this.payable,
    required this.currency,
    required this.payableCurrency,
    required this.pickupInfo,
    required this.name,
    required this.phone,
    required this.scheduleTime,
    required this.scheduleDate,
    required this.address,
    required this.landmark,
    required this.shortaddress,
    required this.fulladdress,
    required this.deliveryPhone,
    required this.status,
  });

  factory DeliveryOrder.fromJson(Map<String, dynamic> json) => DeliveryOrder(
        trx: json["trx"] ?? '',
        type: json["type"] ?? '',
        paymentType: json["payment_type"] ?? '',
        gatewayName: json["gateway_name"] ?? '',
        requestAmount: json["request_amount"] ?? '',
        charge: json["charge"] ?? "0.0",
        payable: json["payable"] ?? '',
        currency: json["currency"] ?? '',
        payableCurrency: json["payable_currency"] ?? '',
        pickupInfo: List<DeliveryOrderPickupInfo>.from(json["pickup_info"]
            .map((x) => DeliveryOrderPickupInfo.fromJson(x))),
        name: json["name"] ?? '',
        phone: json["phone"] ?? '',
        scheduleTime: json["schedule_time"] ?? '',
        scheduleDate: json["schedule_date"] ?? '',
        address: json["address"] ?? '',
        landmark: json["landmark"] ?? '',
        shortaddress: json["shortaddress"] ?? '',
        fulladdress: json["fulladdress"] ?? '',
        deliveryPhone: json["delivery_phone"] ?? '',
        status: json["status"] ?? '',
      );

  Map<String, dynamic> toJson() => {
        "trx": trx,
        "type": type,
        "payment_type": paymentType,
        "gateway_name": gatewayName,
        "request_amount": requestAmount,
        "charge": charge,
        "payable": payable,
        "currency": currency,
        "payable_currency": payableCurrency,
        "pickup_info": List<dynamic>.from(pickupInfo.map((x) => x.toJson())),
        "name": name,
        "phone": phone,
        "schedule_time": scheduleTime,
        "schedule_date": scheduleDate,
        "address": address,
        "landmark": landmark,
        "shortaddress": shortaddress,
        "fulladdress": fulladdress,
        "delivery_phone": deliveryPhone,
        "status": status,
      };
}

class DeliveryOrderPickupInfo {
  final dynamic name;
  final dynamic brandName;
  final dynamic size;
  final dynamic price;
  final dynamic quantity;
  final dynamic shop;
  final dynamic shopAddress;

  DeliveryOrderPickupInfo({
    required this.name,
    required this.brandName,
    required this.size,
    required this.price,
    required this.quantity,
    required this.shop,
    required this.shopAddress,
  });

  factory DeliveryOrderPickupInfo.fromJson(Map<String, dynamic> json) =>
      DeliveryOrderPickupInfo(
        name: json["name"] ?? '',
        brandName: json["brand_name"] ?? '',
        size: json["size"] ?? '',
        price: json["price"] ?? '',
        quantity: json["quantity"] ?? '',
        shop: json["shop"] ?? '',
        shopAddress: json["shop_address"] ?? '',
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

class PickupOrder {
  final dynamic trx;
  final dynamic type;
  final dynamic paymentType;
  final dynamic gatewayName;
  final dynamic requestAmount;
  final dynamic payable;
  final dynamic currency;
  final dynamic payableCurrency;
  final List<PickupOrderPickupInfo> pickupInfo;
  final dynamic name;
  final dynamic phone;
  final dynamic scheduleTime;
  final dynamic scheduleDate;
  final dynamic addressType;
  final dynamic address;
  final dynamic landmark;
  final dynamic shortaddress;
  final dynamic fulladdress;
  final dynamic deliveryPhone;
  final dynamic status;

  PickupOrder({
    required this.trx,
    required this.type,
    required this.paymentType,
    required this.gatewayName,
    required this.requestAmount,
    required this.payable,
    required this.currency,
    required this.payableCurrency,
    required this.pickupInfo,
    required this.name,
    required this.phone,
    required this.scheduleTime,
    required this.scheduleDate,
    required this.addressType,
    required this.address,
    required this.landmark,
    required this.shortaddress,
    required this.fulladdress,
    required this.deliveryPhone,
    required this.status,
  });

  factory PickupOrder.fromJson(Map<String, dynamic> json) => PickupOrder(
        trx: json["trx"] ?? '',
        type: json["type"] ?? '',
        paymentType: json["payment_type"] ?? '',
        gatewayName: json["gateway_name"] ?? '',
        requestAmount: json["request_amount"] ?? '',
        payable: json["payable"] ?? '',
        currency: json["currency"] ?? '',
        payableCurrency: json["payable_currency"] ?? '',
        pickupInfo: List<PickupOrderPickupInfo>.from(
            json["pickup_info"].map((x) => PickupOrderPickupInfo.fromJson(x))),
        name: json["name"] ?? '',
        phone: json["phone"] ?? '',
        scheduleTime: json["schedule_time"] ?? '',
        scheduleDate: json["schedule_date"] ?? '',
        addressType: json["address_type"] ?? '',
        address: json["address"] ?? '',
        landmark: json["landmark"] ?? '',
        shortaddress: json["shortaddress"] ?? '',
        fulladdress: json["fulladdress"] ?? '',
        deliveryPhone: json["delivery_phone"] ?? '',
        status: json["status"] ?? '',
      );

  Map<String, dynamic> toJson() => {
        "trx": trx,
        "type": type,
        "payment_type": paymentType,
        "gateway_name": gatewayName,
        "request_amount": requestAmount,
        "payable": payable,
        "currency": currency,
        "payable_currency": payableCurrency,
        "pickup_info": List<dynamic>.from(pickupInfo.map((x) => x.toJson())),
        "name": name,
        "phone": phone,
        "schedule_time": scheduleTime,
        "schedule_date": scheduleDate,
        "address_type": addressType,
        "address": address,
        "landmark": landmark,
        "shortaddress": shortaddress,
        "fulladdress": fulladdress,
        "delivery_phone": deliveryPhone,
        "status": status,
      };
}

class PickupOrderPickupInfo {
  final dynamic name;
  final dynamic quantity;
  final dynamic kg;

  PickupOrderPickupInfo({
    required this.name,
    required this.quantity,
    required this.kg,
  });

  factory PickupOrderPickupInfo.fromJson(Map<String, dynamic> json) =>
      PickupOrderPickupInfo(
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

class ServiceOrder {
  final dynamic trx;
  final dynamic type;
  final dynamic paymentType;
  final dynamic gatewayName;
  final dynamic requestAmount;
  final dynamic payable;
  final dynamic currency;
  final dynamic payableCurrency;
  final ServiceOrders serviceOrders;
  final dynamic status;

  final List<ServiceInfo> serviceInfo;

  ServiceOrder({
    required this.trx,
    required this.type,
    required this.paymentType,
    required this.gatewayName,
    required this.requestAmount,
    required this.payable,
    required this.currency,
    required this.payableCurrency,
    required this.serviceOrders,
    required this.status,
    required this.serviceInfo,
  });

  factory ServiceOrder.fromJson(Map<String, dynamic> json) => ServiceOrder(
        trx: json["trx"] ?? '',
        type: json["type"] ?? '',
        paymentType: json["payment_type"] ?? '',
        gatewayName: json["gateway_name"] ?? '',
        requestAmount: json["request_amount"] ?? '',
        payable: json["payable"] ?? '',
        currency: json["currency"] ?? '',
        payableCurrency: json["payable_currency"] ?? '',
        serviceOrders: ServiceOrders.fromJson(json["service_orders"]),
        status: json["status"] ?? '',
        serviceInfo: List<ServiceInfo>.from(
            json["service_info"].map((x) => ServiceInfo.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "trx": trx,
        "type": type,
        "payment_type": paymentType,
        "gateway_name": gatewayName,
        "request_amount": requestAmount,
        "payable": payable,
        "currency": currency,
        "payable_currency": payableCurrency,
        "service_orders": serviceOrders.toJson(),
        "status": status,
        "service_info": List<dynamic>.from(serviceInfo.map((x) => x.toJson())),
      };
}

class ServiceInfo {
  final dynamic trxId;
  final dynamic serviceName;
  final dynamic quantity;
  final dynamic item;
  final dynamic rejectReason;
  final dynamic details;
  final dynamic singlePrice;
  final dynamic percentCharge;
  final dynamic fixedCharge;
  final dynamic discount;


  ServiceInfo({
    required this.trxId,
    required this.serviceName,
    required this.quantity,
    required this.item,
    required this.rejectReason,
    required this.details,
    required this.singlePrice,
    required this.percentCharge,
    required this.fixedCharge,
    required this.discount,

  });

  factory ServiceInfo.fromJson(Map<String, dynamic> json) => ServiceInfo(
        trxId: json["trx_id"] ?? '',
        serviceName: json["service_name"] ?? '',
        quantity: json["quantity"] ?? '',
        item: json["item"] ?? '',
        rejectReason: json["reject_reason"] ?? '',
        details: json["details"] ?? '',
        singlePrice: json["single_price"] ?? '',
        percentCharge: json["percent_charge"] ?? '',
        fixedCharge: json["fixed_charge"] ?? '',
        discount: json["discount"] ?? '',

      );

  Map<String, dynamic> toJson() => {
        "trx_id": trxId,
        "service_name": serviceName,
        "quantity": quantity,
        "item": item,
        "reject_reason": rejectReason,
        "details": details,
        "single_price": singlePrice,
        "percent_charge": percentCharge,
        "fixed_charge": fixedCharge,
        "discount": discount,

      };
}

class ServiceOrders {
  final dynamic name;
  final dynamic address;
  final dynamic landmark;
  final dynamic addressType;
  final dynamic phone;
  final dynamic googleMap;
  final dynamic scheduleTime;
  final dynamic scheduleDate;
  final dynamic typeAddress;
  final dynamic paymentType;
  final bool myWallet;
  final dynamic serviceType;

  ServiceOrders({
    required this.name,
    required this.address,
    required this.landmark,
    required this.addressType,
    required this.phone,
    required this.googleMap,
    required this.scheduleTime,
    required this.scheduleDate,
    required this.typeAddress,
    required this.paymentType,
    required this.myWallet,
    required this.serviceType,
  });

  factory ServiceOrders.fromJson(Map<String, dynamic> json) => ServiceOrders(
        name: json["name"] ?? '',
        address: json["address"] ?? '',
        landmark: json["landmark"] ?? '',
        addressType: json["address_type"] ?? '',
        phone: json["phone"] ?? '',
        googleMap: json["google_map"] ?? '',
        scheduleTime: json["schedule_time"] ?? '',
        scheduleDate: json["schedule_date"] ?? '',
        typeAddress: json["type_address"] ?? '',
        paymentType: json["payment_type"] ?? '',
        myWallet: json["my_wallet"],
        serviceType: json["service_type"] ?? '',
      );

  Map<String, dynamic> toJson() => {
        "name": name,
        "address": address,
        "landmark": landmark,
        "address_type": addressType,
        "phone": phone,
        "google_map": googleMap,
        "schedule_time": scheduleTime,
        "schedule_date": scheduleDate,
        "type_address": typeAddress,
        "payment_type": paymentType,
        "my_wallet": myWallet,
        "service_type": serviceType,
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
