import 'package:carq_owner/Authentication/model/common_response_model.dart';
import 'package:carq_owner/Authentication/model/forgot_response.dart';
import 'package:carq_owner/Authentication/model/login_response.dart';
import 'package:carq_owner/Authentication/model/notification_keys_response.dart';
import 'package:carq_owner/Authentication/model/register_response.dart';
import 'package:carq_owner/Authentication/model/verify_me_response.dart';
import 'package:carq_owner/Authentication/otp_verification_screen.dart';
import 'package:carq_owner/Authentication/set_new_password_screen.dart';
import 'package:carq_owner/Home%20&%20Shops/home_screen.dart';
import 'package:carq_owner/Network/api_header.dart';
import 'package:carq_owner/Network/api_services.dart';
import 'package:carq_owner/Network/base_model.dart';
import 'package:carq_owner/Network/server_error.dart';
import 'package:carq_owner/Utils/device_utils.dart';
import 'package:carq_owner/Utils/preferences_names.dart';
import 'package:carq_owner/Utils/shared_preferences.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:onesignal_flutter/onesignal_flutter.dart';

class AuthProvider extends ChangeNotifier {
  bool loginLoader = false;

  Future<BaseModel<LoginResponse>> callLoginApi(Map<String, dynamic> body, BuildContext context) async {
    LoginResponse response;
    try {
      loginLoader = true;
      notifyListeners();
      response = await ApiServices(ApiHeader().dioData()).callLoginApi(body);
      if (response.success == true) {
        SharedPreferenceHelper.setBoolean(PreferencesNames.isLogin, true);
        SharedPreferenceHelper.setString(PreferencesNames.authToken, response.data!.token ?? "");
        SharedPreferenceHelper.setString(PreferencesNames.imageUrl, response.data!.imageUri!);
        SharedPreferenceHelper.setString(PreferencesNames.phoneNo, response.data!.phoneNo!);
        SharedPreferenceHelper.setString(PreferencesNames.userName, response.data!.name!);
        SharedPreferenceHelper.setString(PreferencesNames.email, response.data!.email!);
        await getNotificationKeys();
        if (context.mounted) Navigator.of(context).pushReplacement(MaterialPageRoute(builder: (context) => const HomeScreen()));
        if (response.msg != null) {
          DeviceUtils.toastMessage(response.msg!);
        }
        notifyListeners();
      } else if (response.success == false) {
        if (response.msg != null) {
          DeviceUtils.toastMessage(response.msg!);
        }
      }
      loginLoader = false;
      notifyListeners();
    } catch (error) {
      loginLoader = false;
      notifyListeners();
      return BaseModel()..setException(ServerError.withError(error: error));
    }
    return BaseModel()..data = response;
  }

  String notificationId = "";
  Future<BaseModel<NotificationKeysResponse>> getNotificationKeys([bool isSilent = false]) async {
    NotificationKeysResponse response;

    try {
      response = await ApiServices(ApiHeader().dioData()).notificationKeys();
      if (response.success == true) {
        if (response.data != null && response.data!.isNotificationEnabled == true) {
          if (response.data?.appId != null && response.data?.isNotificationEnabled == true) {
            notificationId = response.data!.appId!;
          }
          if (SharedPreferenceHelper.getString(PreferencesNames.authToken).isNotEmpty) {
            initOneSignal();
          }
        }
      }
    } catch (error) {
      return BaseModel()..error = ServerError.withError(error: error);
    }
    return BaseModel()..data = response;
  }

  int _triesLeft = 5;
  void initOneSignal() async {
    if (notificationId == "") return;

    OneSignal.shared.consentGranted(true);
    OneSignal.shared.setLogLevel(OSLogLevel.verbose, OSLogLevel.none);
    OneSignal.shared.setAppId(notificationId);

    await OneSignal.shared.getDeviceState().then((value) {
      if (value?.userId != null) {
        print('OneSignal: Token ===> ${value!.userId}');
        SharedPreferenceHelper.setString(PreferencesNames.deviceToken, value.userId.toString());
      }
    });

    String deviceToken = SharedPreferenceHelper.getString(PreferencesNames.deviceToken);
    if (deviceToken.isNotEmpty) {
      sendAppNotificationToken(deviceToken);
      _triesLeft = 5;
    } else {
      while (_triesLeft > 0) {
        print('OneSignal: Device Token is Empty, retrying in 2 seconds ($_triesLeft left)');
        await Future.delayed(const Duration(seconds: 2));
        _triesLeft--;
        initOneSignal();
        return;
      }
      print('OneSignal: Device Token is Empty, all retries failed');
    }

    OneSignal.shared.promptUserForPushNotificationPermission().then((accepted) {
      if (kDebugMode) print("OneSignal: Accepted permission: $accepted");
    });

    OneSignal.shared.setNotificationWillShowInForegroundHandler((OSNotificationReceivedEvent event) {
      // Will be called whenever a notification is received in foreground
      // Display Notification, pass null param for not displaying the notification
      event.complete(event.notification);
    });

    OneSignal.shared.setNotificationOpenedHandler((OSNotificationOpenedResult result) {
      // Will be called whenever a notification is opened/button pressed.
    });

    OneSignal.shared.setPermissionObserver((OSPermissionStateChanges changes) {
      // Will be called whenever the permission changes
      // (ie. user taps Allow on the permission prompt in iOS)
    });

    OneSignal.shared.setSubscriptionObserver((OSSubscriptionStateChanges changes) {
      // Will be called whenever the subscription changes
      // (ie. user gets registered with OneSignal and gets a user ID)
    });

    OneSignal.shared.setEmailSubscriptionObserver((OSEmailSubscriptionStateChanges emailChanges) {
      // Will be called whenever then user's email subscription changes
      // (ie. OneSignal.setEmail(email) is called and the user gets registered
    });
  }

  ///   After Getting Token From Onesignal This Function is Use To Send Token To Backend
  Future<BaseModel<CommonResponse>> sendAppNotificationToken(String token) async {
    CommonResponse response;
    try {
      if (kDebugMode) {
        print('Onesignal: Token ===> $token');
      }
      response = await ApiServices(ApiHeader().dioData()).storeDeviceToken({'device_token': token});
      if (response.success!) {
        if (kDebugMode) {
          print('OneSignal: Token successfully sent to the backend');
        }
      } else {
        if (kDebugMode) {
          print('OneSignal: Error in Sending token to the backend');
        }
      }
    } catch (error) {
      if (kDebugMode) {
        print("Error on sending token to the backend: $error");
      }
      return BaseModel()..setException(ServerError.withError(error: error));
    }
    return BaseModel()..data = response;
  }

  bool registerLoader = false;

  Future<BaseModel<RegisterResponse>> callRegisterApi(Map<String, dynamic> body, BuildContext context) async {
    RegisterResponse response;
    try {
      registerLoader = true;
      notifyListeners();
      response = await ApiServices(ApiHeader().dioData()).callRegisterApi(body);
      if (response.success == true) {
        if (response.flow == "verification" && response.data!.phoneNo != null) {
          if (context.mounted) {
            Navigator.of(context).push(MaterialPageRoute(
                builder: (context) => OtpVerificationScreen(
                      phoneNumber: response.data!.phoneNo!,
                      newPassword: false,
                    )));
          }
        } else {
          if (context.mounted) Navigator.of(context).pop();
        }
        if (response.msg != null) {
          DeviceUtils.toastMessage(response.msg!);
        }
      }
      registerLoader = false;
      notifyListeners();
    } catch (error) {
      registerLoader = false;
      notifyListeners();
      return BaseModel()..setException(ServerError.withError(error: error));
    }
    return BaseModel()..data = response;
  }

  bool verifyMeLoader = false;

  Future<BaseModel<VerifyMeResponse>> callVerifyMe(Map<String, dynamic> body, BuildContext context, bool newPassword) async {
    VerifyMeResponse response;
    try {
      verifyMeLoader = true;
      notifyListeners();
      response = await ApiServices(ApiHeader().dioData()).callVerifyMe(body);
      if (response.success == true) {
        SharedPreferenceHelper.setBoolean(PreferencesNames.isLogin, true);
        SharedPreferenceHelper.setString(PreferencesNames.authToken, response.data!.token ?? "");
        SharedPreferenceHelper.setString(PreferencesNames.imageUrl, response.data!.imageUri!);
        SharedPreferenceHelper.setString(PreferencesNames.phoneNo, response.data!.phoneNo!);
        SharedPreferenceHelper.setString(PreferencesNames.userName, response.data!.name!);
        SharedPreferenceHelper.setString(PreferencesNames.email, response.data!.email!);
        if (newPassword == true) {
          if (context.mounted) {
            Navigator.of(context).push(MaterialPageRoute(
                builder: (context) => SetNewPasswordScreen(
                      phoneNumber: response.data!.phoneNo ?? "",
                    )));
          }
        } else {
          if (context.mounted) Navigator.of(context).pushReplacement(MaterialPageRoute(builder: (context) => const HomeScreen()));
        }
        if (response.msg != null) {
          DeviceUtils.toastMessage(response.msg!);
        }
      } else {
        if (response.msg != null) {
          DeviceUtils.toastMessage(response.msg!);
        }
      }
      verifyMeLoader = false;
      notifyListeners();
    } catch (error) {
      verifyMeLoader = false;
      notifyListeners();
      return BaseModel()..setException(ServerError.withError(error: error));
    }
    return BaseModel()..data = response;
  }

  bool setNewPassword = false;

  Future<BaseModel<LoginResponse>> callSetNewPassword(Map<String, dynamic> body, BuildContext context) async {
    LoginResponse response;
    try {
      setNewPassword = true;
      notifyListeners();
      response = await ApiServices(ApiHeader().dioData()).callSetNewPassword(body);
      if (response.success == true) {
        SharedPreferenceHelper.setBoolean(PreferencesNames.isLogin, true);
        SharedPreferenceHelper.setString(PreferencesNames.authToken, response.data!.token ?? "");
        SharedPreferenceHelper.setString(PreferencesNames.imageUrl, response.data!.imageUri!);
        SharedPreferenceHelper.setString(PreferencesNames.phoneNo, response.data!.phoneNo!);
        SharedPreferenceHelper.setString(PreferencesNames.userName, response.data!.name!);
        SharedPreferenceHelper.setString(PreferencesNames.email, response.data!.email!);
        if (context.mounted) Navigator.of(context).pushReplacement(MaterialPageRoute(builder: (context) => const HomeScreen()));
        if (response.msg != null) {
          DeviceUtils.toastMessage(response.msg!);
        }
      } else {
        if (response.msg != null) {
          DeviceUtils.toastMessage(response.msg!);
        }
      }
      setNewPassword = false;
      notifyListeners();
    } catch (error) {
      setNewPassword = false;
      notifyListeners();
      return BaseModel()..setException(ServerError.withError(error: error));
    }
    return BaseModel()..data = response;
  }

  bool forgotLoader = false;

  Future<BaseModel<ForgotResponse>> callForgotPassword(Map<String, dynamic> body) async {
    ForgotResponse response;
    try {
      forgotLoader = true;
      notifyListeners();
      response = await ApiServices(ApiHeader().dioData()).callForgotApi(body);
      if (response.success == true) {
        if (response.msg != null) {
          DeviceUtils.toastMessage(response.msg!);
        }
      } else {
        if (response.msg != null) {
          DeviceUtils.toastMessage(response.msg!);
        }
      }
      forgotLoader = false;
      notifyListeners();
    } catch (error) {
      forgotLoader = false;
      notifyListeners();
      return BaseModel()..setException(ServerError.withError(error: error));
    }
    return BaseModel()..data = response;
  }
}
