import 'dart:convert';
import 'dart:io';
import 'dart:math' as math;
import 'dart:ui' as ui;
import 'package:flutter/services.dart';
import 'package:google_maps_flutter/google_maps_flutter.dart';
import 'dart:math';
import 'dart:typed_data';
import 'package:geocoding/geocoding.dart' as geocoding;
import 'package:get_thumbnail_video/index.dart';
import 'package:get_thumbnail_video/video_thumbnail.dart';
import 'package:cloud_firestore/cloud_firestore.dart';
import 'package:firebase_storage/firebase_storage.dart';
import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:location/location.dart' as loc;
import 'package:poolmate/constant/show_toast_dialog.dart';
import 'package:poolmate/model/admin_commission.dart';
import 'package:poolmate/model/chat_video_container.dart';
import 'package:poolmate/model/conversation_admin_model.dart';
import 'package:poolmate/model/currency_model.dart';
import 'package:poolmate/model/language_model.dart';
import 'package:poolmate/model/map/geometry.dart';
import 'package:poolmate/model/tax_model.dart';
import 'package:poolmate/themes/app_them_data.dart';
import 'package:poolmate/utils/dynamic_traslator.dart';
import 'package:poolmate/utils/preferences.dart';
import 'package:poolmate/utils/translation_notifier.dart';
import 'package:poolmate/widgets/translated_text.dart';
import 'package:url_launcher/url_launcher.dart';
import 'package:uuid/uuid.dart';

class Constant {
  static const String phoneLoginType = "phone";
  static const String googleLoginType = "google";
  static const String appleLoginType = "apple";

  static String mapAPIKey = "";
  static String distanceType = "";
  static String nearByEVChargingStation = '';

  static String senderId = '';
  static String jsonNotificationFileURL = '';

  static String priceVariation = "5";
  static String radius = "5";
  static String intervalHoursForPublishNewRide = "0";

  static String appBannerImageDark = "";
  static String appBannerImageLight = "";
  static String termsAndConditions = "";
  static String privacyPolicy = "";
  static String supportURL = "";
  static String minimumAmountToDeposit = "0.0";
  static String minimumAmountToWithdrawal = "0.0";
  static String? referralAmount = "0.0";
  static String? countryCode = "";
  static bool? verifyPublish = false;
  static bool? verifyBooking = false;

  static List<TaxModel>? taxList;
  static String? country;
  static AdminCommission? adminCommission;

  static CurrencyModel? currencyModel;

  static const String placed = "placed";
  static const String accept = "accepted";
  static const String reject = "rejected";
  static const String onGoing = "onGoing";
  static const String completed = "completed";
  static const String canceled = "canceled";

  static String? adminType = "admin";

  static String globalUrl = "";

  static const userPlaceHolder = 'assets/images/user_placeholder.png';

  static const chattiness = ['I love to chat', 'I’m chatty when I feel comfortable', 'I’m the quite type'];
  static const smoking = ['I’m fine with smoking', 'Cigarette breaks outside the car are ok', 'No smoking, Please'];
  static const music = ['It’s all about the playlist!', 'I’ll jam depending on the moon', 'Silence is golden'];
  static const pets = ['Pet welcome. woof!', 'I’ll travel with pets depending on the animal', 'I’d prefer not to travel with pet'];

  static const booking_confirmed = "booking_confirmed";
  static const payment_successful = "payment_successful";
  static const trip_accept = "trip_accept";
  static const trip_reject = "trip_reject";
  static const ride_arrive = "ride_arrive";

  static String localisationType = "AI/ML"; // AI/ML or Deepl
  static String apiKeyOfDeepl = "AI/ML"; // AI/ML or Deepl

  static String currentLangCode = '';

  // static MtnMomo mtnMomo = MtnMomo(
  //     primaryKey: '4ce893d3ace3475a9b72d647c5b0ef06',
  //     secondaryKey: 'df0451257d5c4da899884d85bec830d9',
  //     expiryTimeSeconds: '180',
  //     callbackUrl: 'poolmate.siswebapp.com',
  //     isSandbox: true,
  //     enable: true,
  //     name: 'MTNMOMO',
  //     targetEnvironment: 'mtnuganda');

  // static PhonePe phonePe = PhonePe(
  //   merchantId: 'PGTESTPAYUAT86',
  //   flowId: 'PGTESTPAYUAT86',
  //   clientId: 'M23P717MFISL5_2602121410',
  //   clientSecret: 'MTQ0NjE1ZGYtNDhiNy00NGZkLWJlMTQtYzU1YjliYTI1NjMx',
  //   image: 'MTNMOMO',
  //   name: 'PhonePe',
  //   isSandbox: true,
  //   enable: true,
  // );
  // static Cashfree cashfree = Cashfree(
  //   clientId: 'TEST10994013998a39af804b64f8c95a31049901',
  //   clientSecret: 'cfsk_ma_test_c1beda0adc12195430dab82e6b90795e_d69bd3e0',
  //   image: 'MTNMOMO',
  //   name: 'Cashfree',
  //   isSandbox: true,
  //   enable: true,
  // );
  // static Instamojo instamojo = Instamojo(
  //   clientId: 'XgXkTVrguNvbiSjr4UNV9fmKyDLW2AI9JJvCCTzP',
  //   clientSecret: 'HuCjzWp0lJvtBmGpNT2FvzeYnTIdtGaLX2KM4Yw4KHVzLU5wrpYGCZPvS2jtKsSryDK3I1wLRoBBST6PhDKphy9Jq1qYw4zwzoYANgD2OPoeuw3IXxW3NcKSN6GBWBXj',
  //   image: 'Instamojo',
  //   name: 'Instamojo',
  //   isSandbox: true,
  //   enable: true,
  // );
  // static Foloosi foloosi = Foloosi(
  //   merchantKey: '',
  //   image: 'Instamojo',
  //   name: 'Instamojo',
  //   isSandbox: true,
  //   enable: true,
  // );
  // static PayMongo payMongo = PayMongo(
  //   secretKey: '',
  //   image: 'PayMongo',
  //   name: 'PayMongo',
  //   isSandbox: true,
  //   enable: true,
  // );

  static String orderId({String orderId = ''}) {
    return "#${(orderId).substring(orderId.length - 6)}";
  }

  static String orderIdwithoutHash({String orderId = ''}) {
    return (orderId).substring(orderId.length - 6);
  }

  static String amountShow({required String? amount}) {
    if (Constant.currencyModel!.symbolAtRight == true) {
      return "${double.parse(amount.toString()).toStringAsFixed(Constant.currencyModel!.decimalDigits!)}${Constant.currencyModel!.symbol.toString()}";
    } else {
      return "${Constant.currencyModel!.symbol.toString()} ${double.parse(amount.toString()).toStringAsFixed(Constant.currencyModel!.decimalDigits!)}";
    }
  }

  static String distanceCalculate(String value) {
    String distance = "0.0";
    if (Constant.distanceType.toLowerCase() == "Km".toLowerCase()) {
      distance = (double.parse(value) / 1000).toStringAsFixed(0);
    } else {
      distance = (double.parse(value) / 1609.34).toStringAsFixed(0);
    }
    return distance;
  }

  double calculateTax({String? amount, TaxModel? taxModel}) {
    double taxAmount = 0.0;
    if (taxModel != null && taxModel.enable == true) {
      if (taxModel.type == "fix") {
        taxAmount = double.parse(taxModel.tax.toString());
      } else {
        taxAmount = (double.parse(amount.toString()) * double.parse(taxModel.tax!.toString())) / 100;
      }
    }
    return taxAmount;
  }

  static double calculateOrderAdminCommission({String? amount, AdminCommission? adminCommission}) {
    double taxAmount = 0.0;
    if (adminCommission != null) {
      if (adminCommission.type == "fix") {
        taxAmount = double.parse(adminCommission.amount.toString());
      } else {
        taxAmount = (double.parse(amount.toString()) * double.parse(adminCommission.amount!.toString())) / 100;
      }
    }
    return taxAmount;
  }

  static FutureBuilder<List<geocoding.Placemark>?> getCityName(themeChange, Location location, {TextStyle? style}) {
    return FutureBuilder<List<geocoding.Placemark>?>(
        future: geocoding.placemarkFromCoordinates(location.lat!, location.lng!),
        builder: (context, snapshot) {
          switch (snapshot.connectionState) {
            case ConnectionState.waiting:
              return const SizedBox();
            case ConnectionState.done:
              if (snapshot.hasError) {
                return const SizedBox();
              } else {
                return TranslatedText(
                  "${snapshot.data!.first.locality}",
                  maxLines: 1,
                  style: style ?? TextStyle(color: themeChange.getThem() ? AppThemeData.grey100 : AppThemeData.grey800, fontFamily: AppThemeData.bold, fontSize: 14),
                );
              }
            default:
              return TranslatedText('Error');
          }
        });
  }

  static double getPlusPercentageAmount(String amount) {
    return double.parse(amount) + ((double.parse(amount.toString()) * double.parse(Constant.priceVariation)) / 100);
  }

  static double getMinusPercentageAmount(String amount) {
    return double.parse(amount) - (double.parse(amount.toString()) * double.parse(Constant.priceVariation)) / 100;
  }

  static String calculateReview({required String? reviewCount, required String? reviewSum}) {
    if (reviewCount == null && reviewSum == null) {
      return "0";
    }
    if (reviewCount == "0.0" && reviewSum == "0.0") {
      return "0";
    }
    return (double.parse(reviewSum.toString()) / double.parse(reviewCount.toString())).toStringAsFixed(1);
  }

  static String getUuid() {
    return const Uuid().v4();
  }

  static Widget loader() {
    return Center(
      child: CircularProgressIndicator(color: AppThemeData.primary300),
    );
  }

  static Widget showEmptyView({required String message, required bool isDarkMode}) {
    return Center(
      child: TranslatedText(message, style: TextStyle(color: isDarkMode ? AppThemeData.grey50 : AppThemeData.grey700, fontFamily: AppThemeData.medium, fontSize: 18)),
    );
  }

  static String getReferralCode() {
    var rng = math.Random();
    return (rng.nextInt(900000) + 100000).toString();
  }

  static LanguageModel getLanguage() {
    final String user = Preferences.getString(Preferences.languageCodeKey);
    Map<String, dynamic> userMap = jsonDecode(user);
    return LanguageModel.fromJson(userMap);
  }

  String? validateRequired(String? value, String type) {
    if (value!.isEmpty) {
      return '$type required';
    }
    return null;
  }

  static bool? validateEmail(String? value) {
    String pattern = r'^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$';
    RegExp regExp = RegExp(pattern);
    if (value == null || value.isEmpty) {
      return false;
    } else if (!regExp.hasMatch(value)) {
      return false;
    } else {
      return true;
    }
  }

  bool hasValidUrl(String value) {
    String pattern = r'(http|https)://[\w-]+(\.[\w-]+)+([\w.,@?^=%&amp;:/~+#-]*[\w@?^=%&amp;/~+#-])?';
    RegExp regExp = RegExp(pattern);
    if (value.isEmpty) {
      return false;
    } else if (!regExp.hasMatch(value)) {
      return false;
    }
    return true;
  }

  static Future<String> uploadUserImageToFireStorage(File image, String filePath, String fileName) async {
    Reference upload = FirebaseStorage.instance.ref().child('$filePath/$fileName');
    UploadTask uploadTask = upload.putFile(image);
    var downloadUrl = await (await uploadTask.whenComplete(() {})).ref.getDownloadURL();
    return downloadUrl.toString();
  }

  static Future<void> makePhoneCall(String phoneNumber) async {
    try {
      print(phoneNumber);
      final Uri launchUri = Uri(
        scheme: 'tel',
        path: phoneNumber,
      );
      await launchUrl(launchUri);
    } catch (e) {
      print(e);
    }
  }

  Future<void> launchURL(Uri url) async {
    if (!await launchUrl(
      url,
      mode: LaunchMode.externalApplication,
    )) {
      throw Exception('Could not launch $url');
    }
  }

  Future<Uint8List> getBytesFromAsset(String path, int width) async {
    ByteData data = await rootBundle.load(path);
    ui.Codec codec = await ui.instantiateImageCodec(data.buffer.asUint8List(), targetWidth: width);
    ui.FrameInfo fi = await codec.getNextFrame();
    return (await fi.image.toByteData(format: ui.ImageByteFormat.png))!.buffer.asUint8List();
  }

  static Future<TimeOfDay?> selectTime(context) async {
    FocusScope.of(context).requestFocus(FocusNode()); //remove focus
    TimeOfDay? newTime = await showTimePicker(
      context: context,
      initialTime: TimeOfDay.now(),
    );
    if (newTime != null) {
      return newTime;
    }
    return null;
  }

  static String dateCustomizationShow(DateTime selectedDate) {
    final now = DateTime.now();
    final today = DateTime(now.year, now.month, now.day);
    final tomorrow = DateTime(now.year, now.month, now.day + 1);

    final aDate = DateTime(selectedDate.year, selectedDate.month, selectedDate.day);
    if (aDate == today) {
      return "Today";
    } else if (aDate == tomorrow) {
      return "Tomorrow";
    } else {
      return DateFormat('MMMM dd,yyyy').format(selectedDate);
    }
  }

  static Future<DateTime?> selectDate(BuildContext context) async {
    return await showDatePicker(
      context: context,
      helpText: 'Select Date'.tryTr,
      cancelText: 'Cancel'.tryTr,
      confirmText: 'OK'.tryTr,
      initialDate: DateTime.now(),
      firstDate: DateTime(2000),
      lastDate: DateTime(2101),
      builder: (context, child) {
        return AnimatedBuilder(
          animation: TranslationNotifier.refresh,
          builder: (context, _) {
            return Theme(
              data: Theme.of(context).copyWith(
                colorScheme: ColorScheme.light(
                  primary: AppThemeData.primary300,
                  onPrimary: AppThemeData.grey900,
                  onSurface: AppThemeData.grey900,
                ),
                textButtonTheme: TextButtonThemeData(
                  style: TextButton.styleFrom(
                    foregroundColor: AppThemeData.grey900,
                  ),
                ),
              ),
              child: child!,
            );
          },
        );
      },
    );
  }

  static Future<DateTime?> selectFeatureDate(
    BuildContext context,
    DateTime? date,
  ) async {
    final DateTime now = DateTime.now();

    // Ensure initialDate is never null and never before firstDate
    final DateTime initial = (date != null && !date.isBefore(now)) ? date : now;

    return await showDatePicker(
      context: context,
      helpText: 'Select Date'.tryTr,
      cancelText: 'Cancel'.tryTr,
      confirmText: 'OK'.tryTr,
      initialDate: initial,
      firstDate: now,
      lastDate: DateTime(2101),
      builder: (context, child) {
        return AnimatedBuilder(
          animation: TranslationNotifier.refresh,
          builder: (context, _) {
            return Theme(
              data: Theme.of(context).copyWith(
                colorScheme: ColorScheme.light(
                  primary: AppThemeData.primary300,
                  onPrimary: AppThemeData.grey900,
                  onSurface: AppThemeData.grey900,
                ),
                textButtonTheme: TextButtonThemeData(
                  style: TextButton.styleFrom(
                    foregroundColor: AppThemeData.grey900,
                  ),
                ),
              ),
              child: child!,
            );
          },
        );
      },
    );
  }

  static Future<DateTime?> selectPastDate(BuildContext context) async {
    final DateTime firstDate = DateTime(1800);
    final DateTime lastDate = DateTime(2008);

    // Ensure initialDate is within range
    final DateTime initialDate = DateTime.now().isBefore(lastDate) ? DateTime.now() : lastDate;

    return await showDatePicker(
      context: context,
      helpText: 'Select Date'.tryTr,
      cancelText: 'Cancel'.tryTr,
      confirmText: 'OK'.tryTr,
      initialDate: initialDate,
      firstDate: firstDate,
      lastDate: lastDate,
      builder: (context, child) {
        return AnimatedBuilder(
          animation: TranslationNotifier.refresh,
          builder: (context, _) {
            return Theme(
              data: Theme.of(context).copyWith(
                colorScheme: ColorScheme.light(
                  primary: AppThemeData.primary300,
                  onPrimary: AppThemeData.grey900,
                  onSurface: AppThemeData.grey900,
                ),
                textButtonTheme: TextButtonThemeData(
                  style: TextButton.styleFrom(
                    foregroundColor: AppThemeData.grey900,
                  ),
                ),
              ),
              child: child!,
            );
          },
        );
      },
    );
  }

  static String timestampToDate(Timestamp timestamp) {
    DateTime dateTime = timestamp.toDate();
    return DateFormat('MMM dd,yyyy').format(dateTime);
  }

  static String timestampToDateTime(Timestamp timestamp) {
    DateTime dateTime = timestamp.toDate();
    return DateFormat('MMM dd,yyyy hh:mm aa').format(dateTime);
  }

  static String dateToString(DateTime timestamp) {
    return DateFormat('MMM dd,yyyy hh:mm aa').format(timestamp);
  }

  static String timestampToTime(Timestamp timestamp) {
    DateTime dateTime = timestamp.toDate();
    return DateFormat('hh:mm aa').format(dateTime);
  }

  static String timestampToDateChat(Timestamp timestamp) {
    DateTime dateTime = timestamp.toDate();
    return DateFormat('dd/MM/yyyy').format(dateTime);
  }

  static double calculateAdminCommission({String? amount, AdminCommission? adminCommission}) {
    double taxAmount = 0.0;
    if (adminCommission != null && adminCommission.enable == true) {
      if (adminCommission.type == "fix") {
        taxAmount = double.parse(adminCommission.amount.toString());
      } else {
        taxAmount = (double.parse(amount.toString()) * double.parse(adminCommission.amount!.toString())) / 100;
      }
    }
    return taxAmount;
  }

  static String getMaskedUuid(String? uuid) {
    if (uuid == null || uuid.isEmpty) return '';

    String clean = uuid.replaceAll('-', '');

    if (clean.length <= 5) return '#';

    return '#${clean.substring(5)}';
  }

  static String maskingString(String documentId, int maskingDigit) {
    String maskedDigits = documentId;
    for (int i = 0; i < documentId.length - maskingDigit; i++) {
      maskedDigits = maskedDigits.replaceFirst(documentId[i], "*");
    }
    return maskedDigits;
  }

  static double calculateDistance(Location start, Location end) {
    var p = 0.017453292519943295; //conversion factor from radians to decimal degrees, exactly math.pi/180
    var c = cos;
    var a = 0.5 - c((end.lat! - start.lat!) * p) / 2 + c(start.lat! * p) * c(end.lat! * p) * (1 - c((end.lng! - start.lng!) * p)) / 2;
    var radiusOfEarth = 6371;
    return radiusOfEarth * 2 * asin(sqrt(a));
  }

  static List<LatLng> decodePolyline(String poly) {
    List<LatLng> polylineCoordinates = [];
    int index = 0, len = poly.length;
    int lat = 0, lng = 0;

    while (index < len) {
      int b, shift = 0, result = 0;
      do {
        b = poly.codeUnitAt(index++) - 63;
        result |= (b & 0x1F) << shift;
        shift += 5;
      } while (b >= 0x20);
      int dlat = ((result & 1) != 0 ? ~(result >> 1) : (result >> 1));
      lat += dlat;

      shift = 0;
      result = 0;
      do {
        b = poly.codeUnitAt(index++) - 63;
        result |= (b & 0x1F) << shift;
        shift += 5;
      } while (b >= 0x20);
      int dlng = ((result & 1) != 0 ? ~(result >> 1) : (result >> 1));
      lng += dlng;

      polylineCoordinates.add(LatLng((lat / 1E5).toDouble(), (lng / 1E5).toDouble()));
    }

    return polylineCoordinates;
  }

  String getDurationString(int totalMinutes) {
    int hours = totalMinutes ~/ 60;
    int minutes = totalMinutes % 60;
    String hourPart = hours > 0 ? '$hours hour${hours > 1 ? 's' : ''}' : '';
    String minutePart = minutes > 0 ? '$minutes min${minutes > 1 ? 's' : ''}' : '';
    if (hourPart.isNotEmpty && minutePart.isNotEmpty) {
      return '$hourPart $minutePart';
    } else if (hourPart.isNotEmpty) {
      return hourPart;
    } else {
      return minutePart;
    }
  }

  String getDistanceString(int totalMinutes) {
    double kilometers = totalMinutes / 1000;
    return '${kilometers.toStringAsFixed(1)} km';
  }

  static Future<BitmapDescriptor> getResizedMarker(String path, int width) async {
    final data = await rootBundle.load(path);
    final bytes = data.buffer.asUint8List();

    final codec = await ui.instantiateImageCodec(
      bytes,
      targetWidth: width, // desired width
    );
    final frame = await codec.getNextFrame();
    final resizedBytes = await frame.image.toByteData(format: ui.ImageByteFormat.png);

    return BitmapDescriptor.fromBytes(resizedBytes!.buffer.asUint8List());
  }

  Duration stringConvertIntoDuration(String time) {
    try {
      String timeString = time;
      List<String> timeParts = timeString.split(' ');
      int hours = int.parse(timeParts[0]);
      int minutes = int.parse(timeParts[2]);
      return Duration(hours: hours, minutes: minutes);
    } catch (e) {
      return Duration();
    }
  }

  static String dateAndTimeFormatTimestamp(Timestamp? timestamp) {
    var format = DateFormat('dd MMM yyyy hh:mm aa'); // <- use skeleton here
    return format.format(timestamp!.toDate());
  }

  Future<Url> uploadChatImageToFireStorage(File image) async {
    ShowToastDialog.showLoader('Uploading image...');
    var uniqueID = const Uuid().v4();
    Reference upload = FirebaseStorage.instance.ref().child('/chat/images/$uniqueID.png');
    UploadTask uploadTask = upload.putFile(image);
    var storageRef = (await uploadTask.whenComplete(() {})).ref;
    var downloadUrl = await storageRef.getDownloadURL();
    var metaData = await storageRef.getMetadata();
    ShowToastDialog.closeLoader();
    return Url(mime: metaData.contentType ?? 'image', url: downloadUrl.toString());
  }

  Future<ChatVideoContainer?> uploadChatVideoToFireStorage(File video) async {
    try {
      ShowToastDialog.showLoader("Uploading video...");
      final String uniqueID = const Uuid().v4();
      final Reference videoRef = FirebaseStorage.instance.ref('videos/$uniqueID.mp4');
      final UploadTask uploadTask = videoRef.putFile(
        video,
        SettableMetadata(contentType: 'video/mp4'),
      );
      await uploadTask;
      final String videoUrl = await videoRef.getDownloadURL();
      ShowToastDialog.showLoader("Generating thumbnail...");
      final Uint8List thumbnailBytes = await VideoThumbnail.thumbnailData(
        video: video.path,
        imageFormat: ImageFormat.JPEG,
        maxHeight: 200,
        maxWidth: 200,
        quality: 75,
      );

      if (thumbnailBytes.isEmpty) {
        throw Exception("Failed to generate thumbnail.");
      }

      final String thumbnailID = const Uuid().v4();
      final Reference thumbnailRef = FirebaseStorage.instance.ref('thumbnails/$thumbnailID.jpg');
      final UploadTask thumbnailUploadTask = thumbnailRef.putData(
        thumbnailBytes,
        SettableMetadata(contentType: 'image/jpeg'),
      );
      await thumbnailUploadTask;
      final String thumbnailUrl = await thumbnailRef.getDownloadURL();
      // ignore: unused_local_variable
      var metaData = await thumbnailRef.getMetadata();
      ShowToastDialog.closeLoader();

      return ChatVideoContainer(videoUrl: Url(url: videoUrl.toString(), mime: 'video/mp4'), thumbnailUrl: thumbnailUrl);
    } catch (e) {
      ShowToastDialog.closeLoader();
      ShowToastDialog.showToast("Error: ${e.toString()}");
      return null;
    }
  }

  static Future<loc.LocationData?> getCurrentLocation() async {
    loc.Location location = loc.Location();

    bool serviceEnabled;
    loc.PermissionStatus permissionGranted;

    serviceEnabled = await location.serviceEnabled();
    if (!serviceEnabled) {
      serviceEnabled = await location.requestService();
      if (!serviceEnabled) {
        return null;
      }
    }

    permissionGranted = await location.hasPermission();
    if (permissionGranted == loc.PermissionStatus.denied) {
      permissionGranted = await location.requestPermission();
      if (permissionGranted != loc.PermissionStatus.granted) {
        return null;
      }
    }

    return await location.getLocation();
  }

  static String kmMilesEveCharging({String? distance, String? type}) {
    if (Constant.distanceType.toString() == "Km") {
      return "${(double.parse(distance!).toStringAsFixed(1))} ${'Km'.tryTr}";
    } else {
      return "${(double.parse(distance!) * 0.621371).toStringAsFixed(1)} ${'Miles'.tryTr}";
    }
  }

  static String estimateTimeText(double distanceKm) {
    const avgSpeedKmh = 25;
    final totalMinutes = (distanceKm / avgSpeedKmh * 60).round();

    final hours = totalMinutes ~/ 60;
    final minutes = totalMinutes % 60;

    if (hours == 0) {
      return "$minutes min";
    }

    return "${hours}h ${minutes}m";
  }
}

class PointLatLng {
  double latitude;
  double longitude;

  PointLatLng(this.latitude, this.longitude);
}
