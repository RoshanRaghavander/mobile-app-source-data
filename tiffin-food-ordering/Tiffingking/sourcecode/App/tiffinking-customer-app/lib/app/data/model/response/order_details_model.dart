// To parse this JSON data, do
//
//     final orderDetailsModel = orderDetailsModelFromJson(jsonString);

import 'dart:convert';

OrderDetailsModel orderDetailsModelFromJson(String str) =>
    OrderDetailsModel.fromJson(json.decode(str));

String orderDetailsModelToJson(OrderDetailsModel data) =>
    json.encode(data.toJson());

class OrderDetailsModel {
  OrderDetailsModel({
    this.data,
  });

  OrderDetailsData? data;

  factory OrderDetailsModel.fromJson(Map<String, dynamic> json) =>
      OrderDetailsModel(
        data: json["data"] == null
            ? null
            : OrderDetailsData.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "data": data?.toJson(),
      };
}

class OrderDetailsData {
  OrderDetailsData(
      {this.id,
      this.orderSerialNo,
      this.token,
      this.subtotalCurrencyPrice,
      this.discountCurrencyPrice,
      this.deliveryChargeCurrencyPrice,
      this.totalCurrencyPrice,
      this.orderType,
      this.orderDatetime,
      this.orderDate,
      this.orderTime,
      this.deliveryDate,
      this.deliveryTime,
      this.paymentMethod,
      this.paymentStatus,
      this.status,
      this.statusName,
      this.reason,
      this.user,
      this.orderAddress,
      this.deliveryBoy,
      this.transaction,
      this.orderItems,
      this.endDate,
      this.mealTypes,
      this.numberOfDays,
      this.startDate,
      this.cartTotalCurrencyPrice,
      this.totalTaxCurrencyPrice,
      this.deliveryDates,
      this.posPaymentMethod,
      this.posPaymentNote});

  int? id;
  String? orderSerialNo;
  dynamic token;
  String? subtotalCurrencyPrice;
  String? discountCurrencyPrice;
  String? deliveryChargeCurrencyPrice;
  String? totalCurrencyPrice;
  int? orderType;
  String? orderDatetime;
  String? orderDate;
  String? orderTime;
  String? deliveryDate;
  String? deliveryTime;
  int? paymentMethod;
  int? paymentStatus;
  int? status;
  String? statusName;
  dynamic reason;
  User? user;
  OrderAddress? orderAddress;
  dynamic deliveryBoy;
  Transaction? transaction;
  List<OrderItem>? orderItems;
  List<MealTypes>? mealTypes;
  int? numberOfDays;
  DateTime? startDate;
  DateTime? endDate;
  String? cartTotalCurrencyPrice;
  String? totalTaxCurrencyPrice;
  List<DeliveryDate>? deliveryDates;
  int? posPaymentMethod;
  String? posPaymentNote;

  factory OrderDetailsData.fromJson(Map<String, dynamic> json) =>
      OrderDetailsData(
          id: json["id"],
          orderSerialNo: json["order_serial_no"],
          token: json["token"],
          subtotalCurrencyPrice: json["subtotal_currency_price"],
          discountCurrencyPrice: json["discount_currency_price"],
          deliveryChargeCurrencyPrice: json["delivery_charge_currency_price"],
          totalCurrencyPrice: json["total_currency_price"],
          orderType: json["order_type"],
          orderDatetime: json["order_datetime"],
          orderDate: json["order_date"],
          orderTime: json["order_time"],
          deliveryDate: json["delivery_date"],
          deliveryTime: json["delivery_time"],
          paymentMethod: json["payment_method"],
          paymentStatus: json["payment_status"],
          status: json["status"],
          statusName: json["status_name"],
          reason: json["reason"],
          user: json["user"] == null ? null : User.fromJson(json["user"]),
          orderAddress: json["order_address"] == null
              ? null
              : OrderAddress.fromJson(json["order_address"]),
          deliveryBoy: json["delivery_boy"],
          transaction: json["transaction"] == null
              ? null
              : Transaction.fromJson(json["transaction"]),
          orderItems: json["order_items"] == null
              ? []
              : List<OrderItem>.from(
                  json["order_items"]!.map((x) => OrderItem.fromJson(x))),
          mealTypes: json["meal_types"] == null
              ? []
              : List<MealTypes>.from(
                  json["meal_types"]!.map((x) => MealTypes.fromJson(x))),
          numberOfDays: json["number_of_days"],
          startDate: json["start_date"] == null
              ? null
              : DateTime.parse(json["start_date"]),
          endDate: json["end_date"] == null
              ? null
              : DateTime.parse(json["end_date"]),
          cartTotalCurrencyPrice: json["cart_total_currency_price"],
          totalTaxCurrencyPrice: json["total_tax_currency_price"],
          deliveryDates: json["delivery_dates"] == null
              ? []
              : List<DeliveryDate>.from(
                  json["delivery_dates"]!.map((x) => DeliveryDate.fromJson(x))),
          posPaymentMethod: json['pos_payment_method'],
          posPaymentNote: json['pos_payment_note']);

  Map<String, dynamic> toJson() => {
        "id": id,
        "order_serial_no": orderSerialNo,
        "token": token,
        "subtotal_currency_price": subtotalCurrencyPrice,
        "discount_currency_price": discountCurrencyPrice,
        "delivery_charge_currency_price": deliveryChargeCurrencyPrice,
        "total_currency_price": totalCurrencyPrice,
        "order_type": orderType,
        "order_datetime": orderDatetime,
        "order_date": orderDate,
        "order_time": orderTime,
        "delivery_date": deliveryDate,
        "delivery_time": deliveryTime,
        "payment_method": paymentMethod,
        "payment_status": paymentStatus,
        "status": status,
        "status_name": statusName,
        "reason": reason,
        "user": user?.toJson(),
        "order_address": orderAddress?.toJson(),
        "delivery_boy": deliveryBoy,
        "transaction": transaction?.toJson(),
        "order_items": orderItems == null
            ? []
            : List<dynamic>.from(orderItems!.map((x) => x.toJson())),
        "meal_types": mealTypes == null
            ? []
            : List<dynamic>.from(mealTypes!.map((x) => x.toJson())),
        "number_of_days": numberOfDays,
        "cart_total_currency_price": cartTotalCurrencyPrice,
        "total_tax_currency_price": totalTaxCurrencyPrice,
        "start_date": startDate?.toIso8601String(),
        "end_date": endDate?.toIso8601String(),
        "delivery_dates": deliveryDates == null
            ? []
            : List<dynamic>.from(deliveryDates!.map((x) => x.toJson())),
        "pos_payment_method": posPaymentMethod,
        "pos_payment_note": posPaymentNote,
      };
}

class MealTypes {
  final int? id;
  final int? orderId;
  final int? orderItemCategoryId;
  final String? categoryName;

  MealTypes({
    this.id,
    this.orderId,
    this.orderItemCategoryId,
    this.categoryName,
  });

  factory MealTypes.fromJson(Map<String, dynamic> json) => MealTypes(
        id: json["id"],
        orderId: json["order_id"],
        orderItemCategoryId: json["order_item_category_id"],
        categoryName: json["category_name"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "order_id": orderId,
        "order_item_category_id": orderItemCategoryId,
        "category_name": categoryName,
      };
}

class DeliveryDate {
  final int? id;
  final int? orderId;
  final DateTime? date;

  DeliveryDate({
    this.id,
    this.orderId,
    this.date,
  });

  factory DeliveryDate.fromJson(Map<String, dynamic> json) => DeliveryDate(
        id: json["id"],
        orderId: json["order_id"],
        date: json["date"] == null ? null : DateTime.parse(json["date"]),
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "order_id": orderId,
        "date": date?.toIso8601String(),
      };
}

class OrderAddress {
  final int? id;
  final int? orderId;
  final int? userId;
  final String? name;
  final String? phone;
  final String? countryCode;
  final String? address;

  OrderAddress({
    this.id,
    this.orderId,
    this.userId,
    this.name,
    this.phone,
    this.countryCode,
    this.address,
  });

  factory OrderAddress.fromJson(Map<String, dynamic> json) => OrderAddress(
        id: json["id"],
        orderId: json["order_id"],
        userId: json["user_id"],
        name: json["name"],
        phone: json["phone"],
        countryCode: json["country_code"],
        address: json["address"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "order_id": orderId,
        "user_id": userId,
        "name": name,
        "phone": phone,
        "country_code": countryCode,
        "address": address,
      };
}

class OrderItem {
  OrderItem(
      {this.id,
      this.orderId,
      this.branchId,
      this.itemId,
      this.itemName,
      this.itemImage,
      this.quantity,
      this.discount,
      this.price,
      this.itemVariations,
      this.itemVariationCurrencyTotal,
      this.itemExtraCurrencyTotal,
      this.totalConvertPrice,
      this.totalCurrencyPrice,
      this.instruction,
      this.categoryName});

  int? id;
  int? orderId;
  int? branchId;
  int? itemId;
  String? itemName;
  String? itemImage;
  String? categoryName;
  int? quantity;
  String? discount;
  String? price;
  List<ItemVariation>? itemVariations;
  String? itemVariationCurrencyTotal;
  String? itemExtraCurrencyTotal;
  dynamic totalConvertPrice;
  String? totalCurrencyPrice;
  dynamic instruction;

  factory OrderItem.fromJson(Map<String, dynamic> json) => OrderItem(
        id: json["id"],
        orderId: json["order_id"],
        branchId: json["branch_id"],
        itemId: json["item_id"],
        itemName: json["item_name"],
        itemImage: json["item_image"],
        categoryName: json["category_name"],
        quantity: json["quantity"],
        discount: json["discount"],
        price: json["price"],
        itemVariations: json["item_variations"] == null
            ? []
            : List<ItemVariation>.from(
                json["item_variations"]!.map((x) => ItemVariation.fromJson(x))),
        itemVariationCurrencyTotal: json["item_variation_currency_total"],
        itemExtraCurrencyTotal: json["item_extra_currency_total"],
        totalConvertPrice: json["total_convert_price"],
        totalCurrencyPrice: json["total_currency_price"],
        instruction: json["instruction"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "order_id": orderId,
        "branch_id": branchId,
        "item_id": itemId,
        "item_name": itemName,
        "item_image": itemImage,
        "category_name": categoryName,
        "quantity": quantity,
        "discount": discount,
        "price": price,
        "item_variations": itemVariations == null
            ? []
            : List<dynamic>.from(itemVariations!.map((x) => x.toJson())),
        "item_variation_currency_total": itemVariationCurrencyTotal,
        "item_extra_currency_total": itemExtraCurrencyTotal,
        "total_convert_price": totalConvertPrice,
        "total_currency_price": totalCurrencyPrice,
        "instruction": instruction,
      };
}

class ItemVariation {
  ItemVariation({
    this.id,
    this.itemId,
    this.itemAttributeId,
    this.variationName,
    this.name,
  });

  int? id;
  dynamic itemId;
  dynamic itemAttributeId;
  String? variationName;
  String? name;

  factory ItemVariation.fromJson(Map<String, dynamic> json) => ItemVariation(
        id: json["id"],
        itemId: json["item_id"],
        itemAttributeId: json["item_attribute_id"],
        variationName: json["variation_name"],
        name: json["name"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "item_id": itemId,
        "item_attribute_id": itemAttributeId,
        "variation_name": variationName,
        "name": name,
      };
}

class Transaction {
  int? id;
  int? orderId;
  String? orderSerialNo;
  String? transactionNo;
  String? amount;
  String? paymentMethod;
  String? type;
  String? sign;
  String? date;

  Transaction({
    this.id,
    this.orderId,
    this.orderSerialNo,
    this.transactionNo,
    this.amount,
    this.paymentMethod,
    this.type,
    this.sign,
    this.date,
  });

  factory Transaction.fromJson(Map<String, dynamic> json) => Transaction(
        id: json["id"],
        orderId: json["order_id"],
        orderSerialNo: json["order_serial_no"],
        transactionNo: json["transaction_no"],
        amount: json["amount"],
        paymentMethod: json["payment_method"],
        type: json["type"],
        sign: json["sign"],
        date: json["date"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "order_id": orderId,
        "order_serial_no": orderSerialNo,
        "transaction_no": transactionNo,
        "amount": amount,
        "payment_method": paymentMethod,
        "type": type,
        "sign": sign,
        "date": date,
      };
}

class User {
  User({
    this.id,
    this.name,
    this.firstName,
    this.lastName,
    this.phone,
    this.email,
    this.username,
    this.order,
    this.createDate,
    this.updateDate,
    this.image,
  });

  int? id;
  String? name;
  String? firstName;
  String? lastName;
  String? phone;
  String? email;
  String? username;
  int? order;
  String? createDate;
  String? updateDate;
  String? image;

  factory User.fromJson(Map<String, dynamic> json) => User(
        id: json["id"],
        name: json["name"],
        firstName: json["first_name"],
        lastName: json["last_name"],
        phone: json["phone"],
        email: json["email"],
        username: json["username"],
        order: json["order"],
        createDate: json["create_date"],
        updateDate: json["update_date"],
        image: json["image"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "name": name,
        "first_name": firstName,
        "last_name": lastName,
        "phone": phone,
        "email": email,
        "username": username,
        "order": order,
        "create_date": createDate,
        "update_date": updateDate,
        "image": image,
      };
}
