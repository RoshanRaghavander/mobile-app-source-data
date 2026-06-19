class PickupModelModel {
  Message message;
  Data data;

  PickupModelModel({
    required this.message,
    required this.data,
  });

  factory PickupModelModel.fromJson(Map<String, dynamic> json) =>
      PickupModelModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );
}

class Data {
  String identifier;
  OrderInfo orderInfo;

  Data({
    required this.identifier,
    required this.orderInfo,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        identifier: json["identifier"],
        orderInfo: OrderInfo.fromJson(json["order_info"]),
      );
}

class OrderInfo {
  String? details;
  List<Order> order;

  OrderInfo({
    required this.details,
    required this.order,
  });

  factory OrderInfo.fromJson(Map<String, dynamic> json) => OrderInfo(
        details: json["details"] ?? "",
        order: List<Order>.from(json["order"].map((x) => Order.fromJson(x))),
      );
}

class Order {
  String name;
  String quantity;
  String kg;

  Order({
    required this.name,
    required this.quantity,
    required this.kg,
  });

  factory Order.fromJson(Map<String, dynamic> json) => Order(
        name: json["name"],
        quantity: json["quantity"],
        kg: json["kg"],
      );
}

class Message {
  List<String> success;

  Message({
    required this.success,
  });

  factory Message.fromJson(Map<String, dynamic> json) => Message(
        success: List<String>.from(json["success"].map((x) => x)),
      );
}
