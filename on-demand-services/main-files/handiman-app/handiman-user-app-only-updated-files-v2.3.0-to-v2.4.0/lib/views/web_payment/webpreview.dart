import 'package:flutter_inappwebview/flutter_inappwebview.dart';
import 'package:material_symbols_icons/symbols.dart';

import '../../../backend/utils/custom_loading_api.dart';
import '../../routes/routes.dart';
import '../../utils/basic_screen_imports.dart';

class WebViewScreen extends StatelessWidget {
  WebViewScreen({super.key, required this.text, required this.url});

  final ValueNotifier<bool> isLoading = ValueNotifier<bool>(true);
  final String text, url;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        text,
        centerTitle: true,
        action: [
          InkWell(
            onTap: () {
              Get.offAllNamed(Routes.dashboardScreen);
            },
            child: Padding(
              padding: EdgeInsets.only(
                right: Dimensions.paddingSize,
              ),
              child: const Icon(
                Symbols.home,
                color: CustomColor.primaryLightColor,
              ),
            ),
          )
        ],
        onTap: () {
          Get.close(1);
        },
      ),
      body: Stack(
        children: [
          InAppWebView(
            initialUrlRequest: URLRequest(
              url: WebUri.uri(Uri.parse(url)),
            ),
            onWebViewCreated: (controller) {},
            onLoadStart: (controller, url) {
              isLoading.value = true;
            },
            onLoadStop: (controller, url) {
              isLoading.value = false;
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
      ),
    );
  }
}
