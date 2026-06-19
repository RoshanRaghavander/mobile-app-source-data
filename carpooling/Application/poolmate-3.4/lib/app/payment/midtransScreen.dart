import 'dart:async';
import 'dart:developer';
import 'package:flutter/material.dart';
import 'package:poolmate/constant/show_toast_dialog.dart';
import 'package:poolmate/themes/app_them_data.dart';
import 'package:poolmate/widgets/translated_text.dart';
import 'package:webview_flutter/webview_flutter.dart';

class MidtransScreen extends StatefulWidget {
  final String initialURl;

  const MidtransScreen({super.key, required this.initialURl});

  @override
  State<MidtransScreen> createState() => _MidtransScreenState();
}

class _MidtransScreenState extends State<MidtransScreen> {
  WebViewController controller = WebViewController();
  bool isLoading = true;
  @override
  void initState() {
    initController();

    super.initState();
  }

  void initController() {
    controller = WebViewController()
      ..setJavaScriptMode(JavaScriptMode.unrestricted)
      ..setBackgroundColor(const Color(0x00000000))
      ..setNavigationDelegate(
        NavigationDelegate(
          onPageStarted: (v) {
            setState(() {
              isLoading = false;
            });
            ShowToastDialog.closeLoader();
          },
          onNavigationRequest: (NavigationRequest navigation) async {
            log("URL :: ${navigation.url}");
            String? orderId = Uri.parse(navigation.url).queryParameters['merchant_order_id'];
            await Future.delayed(const Duration(seconds: 2));
            if (orderId != null) {
              Navigator.of(context).pop(true);
            } else {
              Navigator.of(context).pop(false);
            }
            return NavigationDecision.navigate;
          },
        ),
      )
      ..loadRequest(Uri.parse(widget.initialURl));
  }

  @override
  Widget build(BuildContext context) {
    return WillPopScope(
        onWillPop: () async {
          _showMyDialog();
          return false;
        },
        child: Scaffold(
            appBar: AppBar(
                backgroundColor: Colors.black,
                centerTitle: false,
                leading: GestureDetector(
                  onTap: () {
                    _showMyDialog();
                  },
                  child: Icon(
                    Icons.arrow_back,
                    color: AppThemeData.grey50,
                  ),
                )),
            body: Stack(alignment: Alignment.center, children: [
              WebViewWidget(controller: controller),
            ])));
  }

  Future<void> _showMyDialog() async {
    return showDialog<void>(
      context: context,
      barrierDismissible: true, // user must tap button!
      builder: (BuildContext context) {
        return AlertDialog(
          title: TranslatedText('Cancel Payment'),
          content: SingleChildScrollView(
            child: TranslatedText("cancelPayment?"),
          ),
          actions: <Widget>[
            TextButton(
              child: TranslatedText(
                'Cancel',
                style: const TextStyle(color: Colors.red),
              ),
              onPressed: () {
                Navigator.of(context).pop(false);
                Navigator.of(context).pop(false);
              },
            ),
            TextButton(
              child: TranslatedText(
                'Continue',
                style: const TextStyle(color: Colors.green),
              ),
              onPressed: () {
                Navigator.of(context).pop(false);
              },
            ),
          ],
        );
      },
    );
  }
}
