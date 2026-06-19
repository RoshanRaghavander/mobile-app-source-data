import 'dart:io';
import 'package:flutter/material.dart';
import 'package:poolmate/main.dart';
import 'package:poolmate/widgets/translated_text.dart';
import 'package:url_launcher/url_launcher.dart';

class MapLauncherService {
  static Future<void> openMap({
    required double lat,
    required double lng,
    String title = "Destination",
  }) async {
    final String googleUrl = "comgooglemaps://?q=$lat,$lng";
    final String appleUrl = "http://maps.apple.com/?q=$lat,$lng";
    final String webGoogleUrl = "https://www.google.com/maps/search/?api=1&query=$lat,$lng";

    if (Platform.isAndroid) {
      // -------------------------------
      // ANDROID → Auto Redirect Google Maps
      // -------------------------------
      final Uri gmapsApp = Uri.parse("geo:$lat,$lng?q=$lat,$lng($title)");
      if (await canLaunchUrl(gmapsApp)) {
        await launchUrl(gmapsApp, mode: LaunchMode.externalApplication);
      } else {
        await launchUrl(Uri.parse(webGoogleUrl), mode: LaunchMode.externalApplication);
      }
    } else if (Platform.isIOS) {
      // -------------------------------
      // iOS → Show Options (Google + Apple)
      // -------------------------------
      await _showiOSChooser(lat, lng, title, googleUrl, appleUrl, webGoogleUrl);
    }
  }

  static Future<void> _showiOSChooser(
    double lat,
    double lng,
    String title,
    String googleUrl,
    String appleUrl,
    String webGoogleUrl,
  ) async {
    // Google Maps
    bool googleInstalled = await canLaunchUrl(Uri.parse(googleUrl));

    // Show bottom sheet with options
    showModalBottomSheet(
      context: navigatorKey.currentContext!,
      builder: (_) {
        return SafeArea(
          child: Wrap(
            children: [
              if (googleInstalled)
                ListTile(
                  leading: const Icon(Icons.map),
                  title: const TranslatedText("Open in Google Maps"),
                  onTap: () async {
                    Navigator.pop(navigatorKey.currentContext!);
                    await launchUrl(Uri.parse(googleUrl), mode: LaunchMode.externalApplication);
                  },
                ),
              ListTile(
                leading: const Icon(Icons.map_outlined),
                title: const TranslatedText("Open in Apple Maps"),
                onTap: () async {
                  Navigator.pop(navigatorKey.currentContext!);
                  await launchUrl(Uri.parse(appleUrl), mode: LaunchMode.externalApplication);
                },
              ),
              ListTile(
                leading: const Icon(Icons.public),
                title: const TranslatedText("Open in Browser"),
                onTap: () async {
                  Navigator.pop(navigatorKey.currentContext!);
                  await launchUrl(Uri.parse(webGoogleUrl), mode: LaunchMode.externalApplication);
                },
              ),
            ],
          ),
        );
      },
    );
  }
}
