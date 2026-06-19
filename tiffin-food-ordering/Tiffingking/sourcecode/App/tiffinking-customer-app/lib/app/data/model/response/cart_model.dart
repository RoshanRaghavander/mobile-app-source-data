class MenuItem {
  int? id;
  String? name;
  String? imgUrl;
  double? price;
  double? discount;
  int? qty;
  double? avgRating;
  int? stockCount;
  bool? inStock;

  MenuItem({
    this.id,
    this.name,
    this.inStock,
    this.stockCount,
    this.avgRating,
    this.price,
    this.discount,
    this.qty,
    this.imgUrl,
  });
}

class OrderMenuItem {
  int? id;
  String? name;
  String? instructions;
  double? price;
  int? qty;
  String? imgUrl;
  int? stockCount;
  String? variationId;
  bool? inStock;
  List? options = [];

  OrderMenuItem(
      {this.id,
      this.name,
      this.instructions,
      this.inStock,
      this.stockCount,
      this.price,
      this.qty,
      this.imgUrl,
      this.options,
      this.variationId});
}