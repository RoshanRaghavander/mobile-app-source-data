// To parse this JSON data, do
//
//     final orderListModel = orderListModelFromJson(jsonString);

import 'dart:convert';

OrderListModel orderListModelFromJson(String str) =>
    OrderListModel.fromJson(json.decode(str));

String orderListModelToJson(OrderListModel data) => json.encode(data.toJson());

class OrderListModel {
  final List<OrderListData>? data;

  OrderListModel({this.data});

  factory OrderListModel.fromJson(Map<String, dynamic> json) => OrderListModel(
    data:
        json["data"] == null
            ? []
            : List<OrderListData>.from(
              json["data"]!.map((x) => OrderListData.fromJson(x)),
            ),
  );

  Map<String, dynamic> toJson() => {
    "data":
        data == null ? [] : List<dynamic>.from(data!.map((x) => x.toJson())),
  };
}

class OrderListData {
  final int? id;
  final String? orderSerialNo;
  final int? orderType;
  final String? orderDatetime;
  final String? orderDate;
  final String? orderTime;
  final int? paymentMethod;
  final int? paymentStatus;
  final int? status;
  final String? statusName;
  final dynamic reason;
  final OrderAddress? orderAddress;
  final String? deliveryDate;
  final int? categoryId;
  final String? categoryName;
  final String? customerName;
  final String? source;
  final OrderHistory? orderHistory;

  OrderListData({
    this.id,
    this.orderSerialNo,
    this.orderType,
    this.orderDatetime,
    this.orderDate,
    this.orderTime,
    this.paymentMethod,
    this.paymentStatus,
    this.status,
    this.statusName,
    this.reason,
    this.orderAddress,
    this.deliveryDate,
    this.categoryId,
    this.categoryName,
    this.customerName,
    this.source,
    this.orderHistory,
  });

  factory OrderListData.fromJson(Map<String, dynamic> json) => OrderListData(
    id: json["id"],
    orderSerialNo: json["order_serial_no"],
    orderType: json["order_type"],
    orderDatetime: json["order_datetime"],
    orderDate: json["order_date"],
    orderTime: json["order_time"],
    paymentMethod: json["payment_method"],
    paymentStatus: json["payment_status"],
    status: json["status"],
    statusName: json["status_name"],
    reason: json["reason"],
    orderAddress:
        json["order_address"] == null
            ? null
            : OrderAddress.fromJson(json["order_address"]),
    deliveryDate: json["delivery_date"],
    categoryId: json["category_id"],
    categoryName: json["category_name"],
    customerName: json["customer_name"],
    source: json["source"],
    orderHistory:
        json["order_history"] == null
            ? null
            : OrderHistory.fromJson(json["order_history"]),
  );

  Map<String, dynamic> toJson() => {
    "id": id,
    "order_serial_no": orderSerialNo,
    "order_type": orderType,
    "order_datetime": orderDatetime,
    "order_date": orderDate,
    "order_time": orderTime,
    "payment_method": paymentMethod,
    "payment_status": paymentStatus,
    "status": status,
    "status_name": statusName,
    "reason": reason,
    "order_address": orderAddress?.toJson(),
    "delivery_date": deliveryDate,
    "category_id": categoryId,
    "category_name": categoryName,
    "customer_name": customerName,
    "source": source,
    "order_history": orderHistory?.toJson(),
  };
}

class OrderAddress {
  final int? id;
  final int? userId;
  final String? name;
  final String? address;
  final dynamic areaId;
  final String? countryCode;
  final String? phone;

  OrderAddress({
    this.id,
    this.userId,
    this.name,
    this.address,
    this.areaId,
    this.countryCode,
    this.phone,
  });

  factory OrderAddress.fromJson(Map<String, dynamic> json) => OrderAddress(
    id: json["id"],
    userId: json["user_id"],
    name: json["name"],
    address: json["address"],
    areaId: json["area_id"],
    countryCode: json["country_code"],
    phone: json["phone"],
  );

  Map<String, dynamic> toJson() => {
    "id": id,
    "user_id": userId,
    "name": name,
    "address": address,
    "area_id": areaId,
    "country_code": countryCode,
    "phone": phone,
  };
}

class OrderHistory {
  final int? id;
  final int? orderId;
  final int? orderItemCategoryId;
  final int? deliveryBoyId;
  final String? deliveryBoyName;
  final DateTime? date;
  final int? status;
  final String? statusName;

  OrderHistory({
    this.id,
    this.orderId,
    this.orderItemCategoryId,
    this.deliveryBoyId,
    this.deliveryBoyName,
    this.date,
    this.status,
    this.statusName,
  });

  factory OrderHistory.fromJson(Map<String, dynamic> json) => OrderHistory(
    id: json["id"],
    orderId: json["order_id"],
    orderItemCategoryId: json["order_item_category_id"],
    deliveryBoyId: json["delivery_boy_id"],
    deliveryBoyName: json["delivery_boy_name"],
    date: json["date"] == null ? null : DateTime.parse(json["date"]),
    status: json["status"],
    statusName: json["status_name"],
  );

  Map<String, dynamic> toJson() => {
    "id": id,
    "order_id": orderId,
    "order_item_category_id": orderItemCategoryId,
    "delivery_boy_id": deliveryBoyId,
    "delivery_boy_name": deliveryBoyName,
    "date": date?.toIso8601String(),
    "status": status,
    "status_name": statusName,
  };
}
