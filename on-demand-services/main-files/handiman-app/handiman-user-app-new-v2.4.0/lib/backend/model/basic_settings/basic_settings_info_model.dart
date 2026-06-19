
class BasicSettingsInfoModel {
  final Message message;
  final Data data;

  BasicSettingsInfoModel({
    required this.message,
    required this.data,
  });

  factory BasicSettingsInfoModel.fromJson(Map<String, dynamic> json) =>
      BasicSettingsInfoModel(
        message: Message.fromJson(json["message"]),
        data: Data.fromJson(json["data"]),
      );

  Map<String, dynamic> toJson() => {
    "message": message.toJson(),
    "data": data.toJson(),
  };
}

class Data {
  final String baseUrl;
  final String imagePath;
  final String logoImagePath;
  final String defaultLogoPath;
  final AllLogo allLogo;
  final AppUrl appUrl;
  final AppSettings appSettings;

  Data({
    required this.baseUrl,
    required this.imagePath,
    required this.logoImagePath,
    required this.defaultLogoPath,
    required this.allLogo,
    required this.appUrl,
    required this.appSettings,
  });

  factory Data.fromJson(Map<String, dynamic> json) => Data(
    baseUrl: json["base_url"],
    imagePath: json["image_path"],
    logoImagePath: json["logo_image_path"],
    defaultLogoPath: json["default_logo_path"],
    allLogo: AllLogo.fromJson(json["all_logo"]),
    appUrl: AppUrl.fromJson(json["app_url"]),
    appSettings: AppSettings.fromJson(json["app_settings"]),
  );

  Map<String, dynamic> toJson() => {
    "image_path": imagePath,
    "logo_image_path": logoImagePath,
    "default_logo_path": defaultLogoPath,
    "all_logo": allLogo.toJson(),
    "app_url": appUrl.toJson(),
    "app_settings": appSettings.toJson(),
  };
}

class AllLogo {
  final String siteLogoDark;
  final String siteLogo;
  final String siteFavDark;
  final String siteFav;

  AllLogo({
    required this.siteLogoDark,
    required this.siteLogo,
    required this.siteFavDark,
    required this.siteFav,
  });

  factory AllLogo.fromJson(Map<String, dynamic> json) => AllLogo(
    siteLogoDark: json["site_logo_dark"],
    siteLogo: json["site_logo"],
    siteFavDark: json["site_fav_dark"],
    siteFav: json["site_fav"],
  );

  Map<String, dynamic> toJson() => {
    "site_logo_dark": siteLogoDark,
    "site_logo": siteLogo,
    "site_fav_dark": siteFavDark,
    "site_fav": siteFav,
  };
}

class AppSettings {
  final User user;
  final User vendor;

  AppSettings({
    required this.user,
    required this.vendor,
  });

  factory AppSettings.fromJson(Map<String, dynamic> json) => AppSettings(
    user: User.fromJson(json["user"]),
    vendor: User.fromJson(json["vendor"]),
  );

  Map<String, dynamic> toJson() => {
    "user": user.toJson(),
    "vendor": vendor.toJson(),
  };
}

class User {
  final SplashScreen splashScreen;
  final List<OnboardScreen> onboardScreen;

  User({
    required this.splashScreen,
    required this.onboardScreen,
  });

  factory User.fromJson(Map<String, dynamic> json) => User(
    splashScreen: SplashScreen.fromJson(json["splash_screen"]),
    onboardScreen: List<OnboardScreen>.from(
        json["onboard_screen"].map((x) => OnboardScreen.fromJson(x))),
  );

  Map<String, dynamic> toJson() => {
    "splash_screen": splashScreen.toJson(),
    "onboard_screen":
    List<dynamic>.from(onboardScreen.map((x) => x.toJson())),
  };
}

class OnboardScreen {
  final int id;
  final String title;
  final String subTitle;
  final String image;
  final int status;
  final DateTime createdAt;
  final DateTime updatedAt;

  OnboardScreen({
    required this.id,
    required this.title,
    required this.subTitle,
    required this.image,
    required this.status,
    required this.createdAt,
    required this.updatedAt,
  });

  factory OnboardScreen.fromJson(Map<String, dynamic> json) => OnboardScreen(
    id: json["id"],
    title: json["title"],
    subTitle: json["sub_title"],
    image: json["image"],
    status: json["status"],
    createdAt: DateTime.parse(json["created_at"]),
    updatedAt: DateTime.parse(json["updated_at"]),
  );

  Map<String, dynamic> toJson() => {
    "id": id,
    "title": title,
    "sub_title": subTitle,
    "image": image,
    "status": status,
    "created_at": createdAt.toIso8601String(),
    "updated_at": updatedAt.toIso8601String(),
  };
}

class SplashScreen {
  final int id;
  final dynamic splashScreenImage;
  final dynamic version;

  SplashScreen({
    required this.id,
    required this.splashScreenImage,
    required this.version,
  });

  factory SplashScreen.fromJson(Map<String, dynamic> json) => SplashScreen(
    id: json["id"],
    splashScreenImage: json["splash_screen_image"] ?? "",
    version: json["version"] ?? "",
  );

  Map<String, dynamic> toJson() => {
    "id": id,
    "splash_screen_image": splashScreenImage,
    "version": version,
  };
}

class AppUrl {
  final int id;
  final String androidUrl;
  final String isoUrl;
  final DateTime createdAt;
  final DateTime updatedAt;

  AppUrl({
    required this.id,
    required this.androidUrl,
    required this.isoUrl,
    required this.createdAt,
    required this.updatedAt,
  });

  factory AppUrl.fromJson(Map<String, dynamic> json) => AppUrl(
    id: json["id"],
    androidUrl: json["android_url"],
    isoUrl: json["iso_url"],
    createdAt: DateTime.parse(json["created_at"]),
    updatedAt: DateTime.parse(json["updated_at"]),
  );

  Map<String, dynamic> toJson() => {
    "id": id,
    "android_url": androidUrl,
    "iso_url": isoUrl,
    "created_at": createdAt.toIso8601String(),
    "updated_at": updatedAt.toIso8601String(),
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
