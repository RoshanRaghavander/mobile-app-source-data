import 'dart:convert';

SearchGetModel searchGetModelFromJson(String str) =>
    SearchGetModel.fromJson(json.decode(str));

String searchGetModelToJson(SearchGetModel data) => json.encode(data.toJson());

class SearchGetModel {
  final Message message;
  final Data data;

  SearchGetModel({
    required this.message,
    required this.data,
  });

  factory SearchGetModel.fromJson(Map<String, dynamic> json) => SearchGetModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
        "message": message.toJson(),
        "data": data.toJson(),
      };
}

class Data {
  final List<State> state;

  Data({
    required this.state,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
        state: List<State>.from(json["state"].map((x) => State.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "state": List<dynamic>.from(state.map((x) => x.toJson())),
      };
}

class State {
  final int id;
  final int adminId;
  final dynamic name;
  final dynamic slug;
  final int status;

  final dynamic editData;
  final Map<dynamic, dynamic> city; // Change the type to Map<String, dynamic>
  final dynamic stateId;

  State({
    required this.id,
    required this.adminId,
    required this.name,
    required this.slug,
    required this.status,
    required this.editData,
    required this.city,
    required this.stateId,
  });

  factory State.fromJson(Map<String, dynamic> json) => State(
        id: json["id"],
        adminId: json["admin_id"],
        name: json["name"] ?? '',
        slug: json["slug"] ?? '',
        status: json["status"],
        editData: json["editData"] ?? '',
        city: json["city"] != null
            ? Map<dynamic, dynamic>.from(json["city"])
            : <dynamic, dynamic>{},
        stateId: json["state_id"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "admin_id": adminId,
        "name": name,
        "slug": slug,
        "status": status,
        "editData": editData,
        "city": city,
        "state_id": stateId,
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
