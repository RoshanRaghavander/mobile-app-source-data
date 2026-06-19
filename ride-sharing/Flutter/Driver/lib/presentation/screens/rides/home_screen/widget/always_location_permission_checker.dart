// ignore_for_file: control_flow_in_finally

import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:get/get.dart';
import 'package:ovoride_driver/core/utils/dimensions.dart';
import 'package:ovoride_driver/core/utils/my_color.dart';
import 'package:ovoride_driver/core/utils/my_strings.dart';
import 'package:ovoride_driver/core/utils/style.dart';
import 'package:ovoride_driver/presentation/components/buttons/rounded_button.dart';

class AlwaysLocationPermissionChecker extends StatefulWidget {
  const AlwaysLocationPermissionChecker({super.key});

  @override
  State<AlwaysLocationPermissionChecker> createState() => _AlwaysLocationPermissionCheckerState();
}

class _AlwaysLocationPermissionCheckerState extends State<AlwaysLocationPermissionChecker> with WidgetsBindingObserver {
  _LocationPermissionIssue _issue = _LocationPermissionIssue.checking;
  bool _isProcessing = false;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    _refreshPermissionState();
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    if (state == AppLifecycleState.resumed) {
      _refreshPermissionState();
    }
  }

  Future<void> _refreshPermissionState() async {
    final serviceEnabled = await Geolocator.isLocationServiceEnabled();
    if (!mounted) return;

    if (!serviceEnabled) {
      setState(() => _issue = _LocationPermissionIssue.serviceDisabled);
      return;
    }

    final permission = await Geolocator.checkPermission();
    if (!mounted) return;

    setState(() {
      _issue = permission == LocationPermission.always ? _LocationPermissionIssue.none : _LocationPermissionIssue.permissionNotAlways;
    });
  }

  Future<void> _handleAction() async {
    if (_isProcessing) return;

    setState(() => _isProcessing = true);

    try {
      if (_issue == _LocationPermissionIssue.serviceDisabled) {
        await Geolocator.openLocationSettings();
      } else if (_issue == _LocationPermissionIssue.permissionNotAlways) {
        await Geolocator.openAppSettings();
      }
    } finally {
      if (!mounted) return;
      setState(() => _isProcessing = false);
      _refreshPermissionState();
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_issue == _LocationPermissionIssue.none || _issue == _LocationPermissionIssue.checking) {
      return const SizedBox.shrink();
    }

    final isServiceDisabled = _issue == _LocationPermissionIssue.serviceDisabled;

    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 8),
      child: Card(
        color: MyColor.colorWhite,
        elevation: 1,
        surfaceTintColor: MyColor.colorWhite,
        child: Container(
          width: double.infinity,
          margin: const EdgeInsets.only(
            left: Dimensions.space15,
            right: Dimensions.space15,
            top: 0,
            bottom: Dimensions.space1,
          ),
          padding: const EdgeInsets.symmetric(vertical: Dimensions.space10),
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      isServiceDisabled ? MyStrings.locationServiceRequiredTitle.tr : MyStrings.alwaysLocationPermissionTitle.tr,
                      style: semiBoldDefault.copyWith(
                        color: isServiceDisabled ? MyColor.colorOrange : MyColor.primaryColor,
                      ),
                    ),
                    const SizedBox(height: Dimensions.space6),
                    Text(
                      isServiceDisabled ? MyStrings.locationServiceRequiredMessage.tr : MyStrings.alwaysLocationPermissionMessage.tr,
                      style: regularDefault.copyWith(
                        fontSize: Dimensions.fontExtraSmall,
                        color: MyColor.colorBlack,
                      ),
                    ),
                    const SizedBox(height: Dimensions.space12),
                    SizedBox(
                      width: 145,
                      height: 36,
                      child: RoundedButton(
                        text: isServiceDisabled ? MyStrings.enableLocation.tr : MyStrings.openSettings.tr,
                        press: _handleAction,
                        isLoading: _isProcessing,
                        cornerRadius: 10,
                        height: 36,
                        bgColor: isServiceDisabled ? MyColor.colorOrange : MyColor.primaryColor,
                        textStyle: regularDefault.copyWith(
                          color: MyColor.colorWhite,
                          fontWeight: FontWeight.w600,
                          fontSize: 13,
                          letterSpacing: 0,
                        ),
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: Dimensions.space12),
              Padding(
                padding: const EdgeInsets.only(top: Dimensions.space4, right: Dimensions.space2),
                child: Container(
                  width: 36,
                  height: 36,
                  decoration: BoxDecoration(
                    color: (isServiceDisabled ? MyColor.colorOrange : MyColor.primaryColor).withValues(alpha: 0.12),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Icon(
                    isServiceDisabled ? Icons.location_off_rounded : Icons.location_on_rounded,
                    color: isServiceDisabled ? MyColor.colorOrange : MyColor.primaryColor,
                    size: 22,
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

enum _LocationPermissionIssue { checking, none, serviceDisabled, permissionNotAlways }
