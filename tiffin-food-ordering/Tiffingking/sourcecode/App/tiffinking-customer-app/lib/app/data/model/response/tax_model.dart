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
        type: json["type"],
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
