// class ServiceCheckoutItemAddModel {
//   final String rowId;
//   final int id;
//   final String name;
//   final int qty;
//   final dynamic price;
//   final Options options;
//   final String tax;
//   final String subtotal;
//
//   ServiceCheckoutItemAddModel({
//     required this.rowId,
//     required this.id,
//     required this.name,
//     required this.qty,
//     required this.price,
//     required this.options,
//     required this.tax,
//     required this.subtotal,
//   });
//
//   Map<String, dynamic> toJson() {
//     return {
//       "rowId": rowId,
//       "id": id,
//       "name": name,
//       "qty": qty,
//       "price": price,
//       "options": options.toJson(),
//       "tax": tax,
//       "subtotal": subtotal,
//     };
//   }
// }
//
// class Options {
//   final String thumbnail;
//   final String item;
//
//   // ignore: non_constant_identifier_names
//   final int cat_id;
//
//   // ignore: non_constant_identifier_names
//   final int user_id;
//
//   // ignore: non_constant_identifier_names
//   final int vendor_id;
//
//   // ignore: non_constant_identifier_names
//   final int main_amount;
//
//   Options({
//     required this.thumbnail,
//     required this.item,
//     // ignore: non_constant_identifier_names
//     required this.cat_id,
//     // ignore: non_constant_identifier_names
//     required this.user_id,
//     // ignore: non_constant_identifier_names
//     required this.vendor_id,
//     // ignore: non_constant_identifier_names
//     required this.main_amount,
//   });
//
//   Map<String, dynamic> toJson() {
//     return {
//       "thumbnail": thumbnail,
//       "item": item,
//       "cat_id": cat_id,
//       "user_id": user_id,
//       "vendor_id": vendor_id,
//       "main_amount": main_amount,
//     };
//   }
// }

class ServiceCheckoutItemAddModel {
  final String rowId;
  final int id;
  final String name;
  final int qty;
  final dynamic price;
  final Options options;
  final String tax;
  final String subtotal;

  ServiceCheckoutItemAddModel({
    required this.rowId,
    required this.id,
    required this.name,
    required this.qty,
    required this.price,
    required this.options,
    required this.tax,
    required this.subtotal,
  });

  Map<String, dynamic> toJson() {
    return {
      "rowId": rowId,
      "id": id,
      "name": name,
      "qty": qty,
      "price": price,
      "options": options.toJson(),
      "tax": tax,
      "subtotal": subtotal,
    };
  }

  // Add this method
  factory ServiceCheckoutItemAddModel.fromJson(Map<String, dynamic> json) =>
      ServiceCheckoutItemAddModel(
        rowId: json['rowId'] as String,
        id: json['id'] as int,
        name: json['name'] as String,
        qty: json['qty'] as int,
        price: json['price'],
        options: Options.fromJson(json['options']),
        tax: json['tax'] as String,
        subtotal: json['subtotal'] as String,
      );
}

class Options {
  final String thumbnail;
  final String item;

  // ignore: non_constant_identifier_names
  final int cat_id;

  // ignore: non_constant_identifier_names
  final int user_id;

  // ignore: non_constant_identifier_names
  final int vendor_id;

  // ignore: non_constant_identifier_names
  final int main_amount;

  Options({
    required this.thumbnail,
    required this.item,
    // ignore: non_constant_identifier_names
    required this.cat_id,
    // ignore: non_constant_identifier_names
    required this.user_id,
    // ignore: non_constant_identifier_names
    required this.vendor_id,
    // ignore: non_constant_identifier_names
    required this.main_amount,
  });

  Map<String, dynamic> toJson() {
    return {
      "thumbnail": thumbnail,
      "item": item,
      "cat_id": cat_id,
      "user_id": user_id,
      "vendor_id": vendor_id,
      "main_amount": main_amount,
    };
  }

  // Add this method
  factory Options.fromJson(Map<String, dynamic> json) => Options(
        thumbnail: json['thumbnail'] as String,
        item: json['item'] as String,
        cat_id: json['cat_id'] as int,
        user_id: json['user_id'] as int,
        vendor_id: json['vendor_id'] as int,
        main_amount: json['main_amount'] as int,
      );
}
