// To parse this JSON data, do
//
//     final placeOrderModel = placeOrderModelFromJson(jsonString);

import 'dart:convert';

PlaceOrderBody placeOrderModelFromJson(String str) =>
    PlaceOrderBody.fromJson(json.decode(str));

String placeOrderModelToJson(PlaceOrderBody data) => json.encode(data.toJson());

class PlaceOrderBody {
  PlaceOrderBody({
    this.deliveryCharge,
    this.name,
    this.subtotal,
    this.total,
    this.discount,
    this.source,
    this.items,
    this.mealTypes,
    this.numberOfDays,
    this.dates,
    this.area,
    this.cartTotal,
    this.address,
    this.phone,
    this.countryCode,
    this.totalTax,
    this.orderType,
  });

  double? deliveryCharge;
  String? name;
  double? subtotal;
  double? total;
  double? discount;
  int? source;
  List<Cart>? items;
  List<MealType>? mealTypes;
  int? numberOfDays;
  dynamic dates;
  String? address;
  String? area;
  String? cartTotal;
  String? countryCode;
  String? phone;
  double? totalTax;
  int? orderType;

  factory PlaceOrderBody.fromJson(Map<String, dynamic> json) => PlaceOrderBody(
    deliveryCharge: json["delivery_charge"],
    subtotal: json["subtotal"],
    total: json["total"],
    name: json["name"],
    discount: json["discount"],
    source: json["source"],
    items:
        json["items"] == null
            ? []
            : List<Cart>.from(json["items"]!.map((x) => Cart.fromJson(x))),
    mealTypes:
        json["meal_types"] == null
            ? []
            : List<MealType>.from(
              json["meal_types"]!.map((x) => MealType.fromJson(x)),
            ),
    numberOfDays: json["number_of_days"],
    dates: json["delivery_dates"],
    address: json["address"],
    area: json["area"],
    cartTotal: json["cart_total"],
    countryCode: json["country_code"],
    phone: json["phone"],
    totalTax: json["total_tax"],
    orderType: json["order_type"],
  );

  Map<String, dynamic> toJson() => {
    "delivery_charge": deliveryCharge,
    "subtotal": subtotal,
    "total": total,
    "name": name,
    "discount": discount,
    "source": source,
    "items":
        items == null ? [] : List<dynamic>.from(items!.map((x) => x.toJson())),
    "meal_types":
        mealTypes == null
            ? []
            : List<dynamic>.from(mealTypes!.map((x) => x.toJson())),
    "number_of_days": numberOfDays,
    "delivery_dates": dates,
    "address": address,
    "area": area,
    "cart_total": cartTotal,
    "country_code": countryCode,
    "phone": phone,
    "total_tax": totalTax,
    "order_type": orderType,
  };
}

class Cart {
  Cart({
    this.itemId,
    this.itemPrice,
    this.itemName,
    this.itemImage,
    this.instruction,
    this.quantity,
    this.discount,
    this.totalPrice,
    this.itemVariationTotal,
    this.itemVariations,
    this.taxes,
    this.category,
    this.categoryName,
  });

  int? itemId;
  double? itemPrice;
  String? itemName;
  String? itemImage;
  String? instruction;
  int? quantity;
  double? discount;
  double? totalPrice;
  double? itemVariationTotal;
  List<Variations>? itemVariations;
  List<Tax>? taxes;
  Category? category;
  String? categoryName;

  factory Cart.fromJson(Map<String, dynamic> json) => Cart(
    itemId: json["item_id"],
    itemPrice: json["item_price"]?.toDouble(),
    itemName: json["item_name"],
    itemImage: json["item_image"],
    instruction: json["instruction"],
    quantity: json["quantity"],
    discount: json["discount"],
    totalPrice: json["total_price"],
    itemVariationTotal: json["item_variation_total"],
    itemVariations:
        json["item_variations"] == null
            ? []
            : List<Variations>.from(
              json["item_variations"]!.map((x) => Variations.fromJson(x)),
            ),
    taxes:
        json["taxes"] == null
            ? []
            : List<Tax>.from(json["taxes"]!.map((x) => Tax.fromJson(x))),
    category:
        json["item_category"] == null
            ? null
            : Category.fromJson(json["item_category"]),
    categoryName: json["category_name"],
  );

  Map<String, dynamic> toJson() => {
    "item_id": itemId,
    "item_price": itemPrice,
    "instruction": instruction,
    "quantity": quantity,
    "discount": discount,
    "total_price": (totalPrice! * quantity!),
    "item_variation_total": itemVariationTotal,
    "item_variations":
        itemVariations == null
            ? []
            : List<dynamic>.from(itemVariations!.map((x) => x.toJson())),
    "taxes":
        taxes == null ? [] : List<dynamic>.from(taxes!.map((x) => x.toJson())),
    "item_category": category?.toJson(),
    "category_name": categoryName,
  };
}

class Variations {
  Variations({
    this.id,
    this.itemId,
    this.itemAttributeId,
    this.variationName,
    this.name,
    this.price,
  });

  int? id;
  int? itemId;
  int? itemAttributeId;
  String? variationName;
  String? name;
  double? price;

  factory Variations.fromJson(Map<String, dynamic> json) => Variations(
    id: json["id"],
    itemId: json["item_id"],
    itemAttributeId: json["item_attribute_id"],
    variationName: json["variation_name"],
    name: json["name"],
    price: json["price"],
  );

  Map<String, dynamic> toJson() => {
    "id": id,
    "item_id": itemId,
    "item_attribute_id": itemAttributeId,
    "variation_name": variationName,
    "name": name,
    "price": price,
  };
}

class Tax {
  final int? id;
  final String? name;
  final String? code;
  final String? taxRate;
  final int? type;
  final double? taxAmount;

  Tax({this.id, this.name, this.code, this.taxRate, this.type, this.taxAmount});

  factory Tax.fromJson(Map<String, dynamic> json) => Tax(
    id: json["id"],
    name: json["name"],
    code: json["code"],
    taxRate: json["tax_rate"],
    // type: json["type"],
    taxAmount: json["tax_amount"],
  );

  Map<String, dynamic> toJson() => {
    "id": id,
    "name": name,
    "code": code,
    "tax_rate": taxRate,
    "type": type,
    "tax_amount": taxAmount,
  };
}

class Category {
  final int? id;
  final String? name;

  Category({this.id, this.name});

  factory Category.fromJson(Map<String, dynamic> json) =>
      Category(id: json["id"], name: json["name"]);

  Map<String, dynamic> toJson() => {"id": id, "name": name};
}

class MealType {
  final int? id;
  final String? name;

  MealType({this.id, this.name});

  factory MealType.fromJson(Map<String, dynamic> json) =>
      MealType(id: json["id"], name: json["name"]);

  Map<String, dynamic> toJson() => {"id": id, "name": name};
}
