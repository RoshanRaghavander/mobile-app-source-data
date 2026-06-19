// ignore_for_file: no_leading_underscores_for_local_identifiers, use_key_in_widget_constructors, library_private_types_in_public_api, avoid_unnecessary_containers, avoid_renaming_method_parameters, prefer_interpolation_to_compose_strings, unused_import
import 'dart:io';
import 'package:flutter/material.dart';
import 'package:flutter_inappwebview/flutter_inappwebview.dart';
import 'package:tiffinking/app/modules/order/views/order_details.dart';
import 'package:tiffinking/widget/custom_snackbar.dart';
import 'package:get/get.dart';
import '../../../../util/api-list.dart';
import '../../../../util/constant.dart';
import '../../../../util/style.dart';
import '../../../../widget/custom_toast.dart';
import '../../checkout/controllers/order_controller.dart';
import '../../order/controllers/order_controller.dart';
import 'payment_failed_view.dart';

class PaymentView extends StatefulWidget {
  final int? orderId;
  const PaymentView({super.key, this.orderId});
  @override
  _PaymentViewState createState() => _PaymentViewState();
}

class _PaymentViewState extends State<PaymentView> {
  String? selectedUrl;
  double value = 0.0;
  bool isLoading = true;
  PullToRefreshController pullToRefreshController = PullToRefreshController();
  MyInAppBrowser? browser;

  @override
  void initState() {
    super.initState();
    selectedUrl = APIList.paymentUrl! + widget.orderId.toString() + "/pay";
    _initData();
  }

  void _initData() async {
    browser = MyInAppBrowser(orderID: widget.orderId);
    if (Platform.isAndroid) {
      await InAppWebViewController.setWebContentsDebuggingEnabled(true);

      bool swAvailable = await WebViewFeature.isFeatureSupported(
        WebViewFeature.SERVICE_WORKER_BASIC_USAGE,
      );
      bool swInterceptAvailable = await WebViewFeature.isFeatureSupported(
        WebViewFeature.SERVICE_WORKER_SHOULD_INTERCEPT_REQUEST,
      );

      if (swAvailable && swInterceptAvailable) {
        ServiceWorkerController serviceWorkerController =
            ServiceWorkerController.instance();
        await serviceWorkerController.setServiceWorkerClient(
          ServiceWorkerClient(
            shouldInterceptRequest: (request) async {
              return null;
            },
          ),
        );
      }
    }

    pullToRefreshController = PullToRefreshController(
      settings: PullToRefreshSettings(color: AppColor.primaryColor),
      onRefresh: () async {
        if (Platform.isAndroid) {
          browser?.webViewController?.reload();
        } else if (Platform.isIOS) {
          browser?.webViewController?.loadUrl(
            urlRequest: URLRequest(
              url: await browser?.webViewController?.getUrl(),
            ),
          );
        }
      },
    );

    await browser?.openUrlRequest(
      urlRequest: URLRequest(url: WebUri(selectedUrl!)),
      settings: InAppBrowserClassSettings(
        browserSettings: InAppBrowserSettings(
          hideUrlBar: true,
          hideToolbarTop: true,
        ),
        webViewSettings: InAppWebViewSettings(
          javaScriptEnabled: true,
          useShouldOverrideUrlLoading: true,
          useOnLoadResource: true,
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColor.primaryColor,
      appBar: AppBar(
        centerTitle: true,
        elevation: 0,
        backgroundColor: Colors.white,
        title: Text('DIGITAL_PAYMENT'.tr, style: fontBoldWithColorBlack),
      ),
      body: Center(
        child: Container(
          child: Stack(
            children: [
              isLoading
                  ? const Center(
                    child: CircularProgressIndicator(
                      valueColor: AlwaysStoppedAnimation<Color>(
                        AppColor.primaryColor,
                      ),
                    ),
                  )
                  : const SizedBox.shrink(),
            ],
          ),
        ),
      ),
    );
  }
}

class MyInAppBrowser extends InAppBrowser {
  bool _canRedirect = true;
  int? orderID;

  MyInAppBrowser({required this.orderID});

  @override
  Future onBrowserCreated() async {}

  @override
  Future onLoadStart(url) async {
    _pageRedirect(url.toString());
  }

  @override
  Future onLoadStop(url) async {
    pullToRefreshController?.endRefreshing();
    _pageRedirect(url.toString());
  }

  @override
  void onLoadError(url, code, message) {
    pullToRefreshController?.endRefreshing();
  }

  @override
  void onProgressChanged(progress) {
    if (progress == 100) {
      pullToRefreshController?.endRefreshing();
    }
  }

  @override
  void onExit() {
    if (_canRedirect) {
      showDialog(
        context: Get.context!,
        barrierDismissible: false,
        builder: (BuildContext context) {
          return WillPopScope(
            onWillPop: () async => false,
            child: const AlertDialog(
              contentPadding: EdgeInsets.all(10),
              content: PaymentFailedView(),
            ),
          );
        },
      );
    }
  }

  @override
  Future<NavigationActionPolicy> shouldOverrideUrlLoading(
    navigationAction,
  ) async {
    return NavigationActionPolicy.ALLOW;
  }

  @override
  void onLoadResource(response) {}

  @override
  void onConsoleMessage(consoleMessage) {}

  void _pageRedirect(String url) async {
    if (_canRedirect) {
      bool _isSuccess =
          url.contains('successful') && url.contains(APIList.baseUrl!);
      bool _isFailed = url.contains('fail') && url.contains(APIList.baseUrl!);
      bool _isCancel = url.contains('cancel') && url.contains(APIList.baseUrl!);
      bool _isBack = url.contains('/home') && url.contains(APIList.baseUrl!);
      if (_isSuccess || _isFailed || _isCancel || _isBack) {
        _canRedirect = false;
        close();
      }
      if (_isSuccess) {
        _canRedirect = false;
        close();
        Get.back();
        Get.find<OrderController>().getOrderDetails(orderID!);
        Future.delayed(const Duration(seconds: 0), () {
          customSnackbar(
            "DIGITAL_PAYMENT".tr,
            "YOUR_PAYMENT_HAS_BEEN_CONFIRMED".tr,
            AppColor.success,
          );
        });
      } else if (_isFailed || _isCancel || _isBack) {
        _canRedirect = false;
        close();
        Get.back();
        customSnackbar(
          "DIGITAL_PAYMENT".tr,
          "PAYMENT_FAILED".tr,
          AppColor.error,
        );
      }
    }
  }
}
