class ServiceAuthorizeSubmitModel {
    Message message;
    Data data;

    ServiceAuthorizeSubmitModel({
        required this.message,
        required this.data,
    });

    factory ServiceAuthorizeSubmitModel.fromJson(Map<String, dynamic> json) => ServiceAuthorizeSubmitModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
    );
}

class Data {
    String gatewayType;
    String gatewayCurrencyName;
    String alias;
    String identify;
    PaymentInformations paymentInformations;
    String url;
    String method;

    Data({
        required this.gatewayType,
        required this.gatewayCurrencyName,
        required this.alias,
        required this.identify,
        required this.paymentInformations,
        required this.url,
        required this.method,
    });

    factory Data.fromJson(Map<String, dynamic> json) => Data(
        gatewayType: json["gateway_type"],
        gatewayCurrencyName: json["gateway_currency_name"],
        alias: json["alias"],
        identify: json["identify"],
        paymentInformations: PaymentInformations.fromJson(json["payment_informations"]),
        url: json["url"],
        method: json["method"],
    );
}

class PaymentInformations {
    String trx;
    String gatewayCurrencyName;
    String requestAmount;
    String exchangeRate;
    String totalCharge;
    String willGet;
    String payableAmount;

    PaymentInformations({
        required this.trx,
        required this.gatewayCurrencyName,
        required this.requestAmount,
        required this.exchangeRate,
        required this.totalCharge,
        required this.willGet,
        required this.payableAmount,
    });

    factory PaymentInformations.fromJson(Map<String, dynamic> json) => PaymentInformations(
        trx: json["trx"],
        gatewayCurrencyName: json["gateway_currency_name"],
        requestAmount: json["request_amount"],
        exchangeRate: json["exchange_rate"],
        totalCharge: json["total_charge"],
        willGet: json["will_get"],
        payableAmount: json["payable_amount"],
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
