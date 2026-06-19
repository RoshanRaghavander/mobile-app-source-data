import 'package:flutter_inappwebview/flutter_inappwebview.dart';

import '../../../routes/routes.dart';
import '../../backend/utils/custom_loading_api.dart';
import '../../utils/basic_screen_imports.dart';
import '../../widgets/appbar/back_button.dart';
import '../congratulation_screen/congratulation_screen.dart';

// ignore: must_be_immutable
class WebPaymentScreen extends StatelessWidget {
  WebPaymentScreen(
      {super.key,
      required this.appBarName,
      required this.webUri,
      required this.subtitle});

  final String appBarName, webUri, subtitle;

  // final controller = Get.put(PickupController());
  late InAppWebViewController webViewController;
  final ValueNotifier<bool> isLoading = ValueNotifier<bool>(true);

  @override
  Widget build(BuildContext context) {
    return PopScope(
      onPopInvokedWithResult: (didPop, value) async {
        Get.offAllNamed(Routes.bottomNavBarScreen);
      },
      canPop: true,
      child: Scaffold(
        appBar: PreferredSize(
          preferredSize: const Size.fromHeight(50.0),
          child: AppBar(
            backgroundColor: Get.isDarkMode
                ? CustomColor.whiteColor
                : CustomColor.whiteColor,
            leading: BackButtonWidget(
              onTap: () {
                Get.offAllNamed(Routes.bottomNavBarScreen);
              },
            ),
            elevation: 0,
            centerTitle: false,
            title: TitleHeading2Widget(
              text: appBarName,
              color: CustomColor.blackColor,
            ),
            actions: [
              IconButton(
                onPressed: () {
                  Get.offAllNamed(Routes.bottomNavBarScreen);
                },
                icon: Icon(
                  Icons.home,
                  size: 30.sp,
                  color: Get.isDarkMode
                      ? CustomColor.primaryLightColor
                      : CustomColor.primaryLightColor,
                ),
              )
            ],
          ),
        ),
        body: _bodyWidget(context),
      ),
    );
  }

  Stack _bodyWidget(BuildContext context) {
    return Stack(
      children: [
        InAppWebView(
          initialUrlRequest: URLRequest(
            url: WebUri(webUri, forceToStringRawValue: false),
          ),
          onWebViewCreated: (controller) {
            webViewController = controller;
            controller.addJavaScriptHandler(
              handlerName: 'jsHandler',
              callback: (args) {
                // Handle JavaScript messages from WebView
              },
            );
          },
          onLoadStart: (controller, url) {
            isLoading.value = true;
            if (url.toString().contains('success/response') ||
                url.toString().contains('complete') ||
                url
                    .toString()
                    .contains('add-money/razor/callback?razorpay_order_id') ||
                url.toString().contains('sslcommerz/payment/success?') ||
                url.toString().contains('/paystack/callback/response?') ||
                url.toString().contains('stripe/payment/success/')) {
              debugPrint("Onload start success");
            }
            debugPrint(url.toString());
          },
          onProgressChanged:
              (InAppWebViewController controller, int progress) {},
          onLoadStop: (controller, url) {
            isLoading.value = false;

            if (url.toString().contains('success/response') ||
                url.toString().contains('complete') ||
                url.toString().contains('status=successful') ||
                url.toString().contains('/paystack/callback/response?') ||
                url
                    .toString()
                    .contains('add-money/razor/callback?razorpay_order_id') ||
                url.toString().contains('sslcommerz/payment/success?') ||
                url.toString().contains('stripe/payment/success/')) {
              debugPrint("Success");
              Get.to(
                () => CongratulationScreen(
                  route: Routes.bottomNavBarScreen,
                  subTitle: subtitle,
                  title: Strings.congratulations,
                ),
              );
            }
          },
        ),
        ValueListenableBuilder<bool>(
          valueListenable: isLoading,
          builder: (context, isLoading, _) {
            return isLoading
                ? const Center(child: CustomLoadingAPI())
                : const SizedBox.shrink();
          },
        ),
      ],
    );
  }
}
