import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:ovoride_driver/core/utils/my_color.dart';
import 'package:ovoride_driver/core/utils/my_strings.dart';
import 'package:ovoride_driver/core/utils/style.dart';

class HomeModeToggle extends StatelessWidget {
  final bool showRideList;
  final Function(bool) onToggle;

  const HomeModeToggle({
    super.key,
    required this.showRideList,
    required this.onToggle,
  });

  @override
  Widget build(BuildContext context) {
    return DecoratedBox(
      decoration: BoxDecoration(
        color: MyColor.colorWhite.withValues(alpha: 0.95),
        borderRadius: BorderRadius.circular(50),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.08),
            blurRadius: 12,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Padding(
        padding: const EdgeInsets.all(4),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            // "Map" mode button
            _buildModeButton(
              title: MyStrings.map.tr,
              selected: !showRideList,
              onTap: () => onToggle(false),
            ),
            // "Rides" mode button (shows available ride requests)
            _buildModeButton(
              title: MyStrings.rides.tr,
              selected: showRideList,
              onTap: () => onToggle(true),
            ),
          ],
        ),
      ),
    );
  }

  // Reusable button widget for the toggle modes
  Widget _buildModeButton({
    required String title,
    required bool selected,
    required VoidCallback onTap,
  }) {
    return GestureDetector(
      onTap: onTap,
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 180),
        curve: Curves.easeInOut,
        padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 8),
        decoration: BoxDecoration(
          color: selected ? MyColor.primaryColor : Colors.transparent,
          borderRadius: BorderRadius.circular(30),
        ),
        child: Text(
          title.tr,
          style: semiBoldDefault.copyWith(
            color: selected ? MyColor.colorWhite : MyColor.colorBlack,
          ),
        ),
      ),
    );
  }
}
