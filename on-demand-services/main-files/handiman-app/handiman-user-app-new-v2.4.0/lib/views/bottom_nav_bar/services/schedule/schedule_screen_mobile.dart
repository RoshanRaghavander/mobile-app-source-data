import '/widgets/no_data_found/no_data_found_widget.dart';

import '/backend/utils/custom_snackbar.dart';
import '/backend/utils/custom_loading_api.dart';
import 'package:intl/intl.dart';

import '../../../../backend/local_storage/local_storage.dart';
import '/controller/bottom_nav_bar/services_controller.dart';
import '../../../../routes/routes.dart';
import '../../../../utils/basic_screen_imports.dart';
import '../../../../widgets/services/date_widget.dart';
import '../../../../widgets/services/time_widget.dart';

class ScheduleScreenMobile extends StatelessWidget {
  ScheduleScreenMobile({super.key});

  final controller = Get.find<ServicesController>();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.schedule,
        onTap: () {
          Get.close(1);
        },
      ),
      body: Obx(() => controller.isPreviewLoading
          ? const CustomLoadingAPI()
          : _bodyWidget(context)),
    );
  }

  Padding _bodyWidget(BuildContext context) {
    return Padding(
      padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
      child: Column(
        children: [
          Column(
            children: [
              verticalSpace(Dimensions.heightSize),
              _selectDateWidget(context, ""),
              verticalSpace(Dimensions.heightSize),
              _selectTimeWidget(context),
              _buttonWidget(context),
            ],
          ),
        ],
      ),
    );
  }

  Column _selectDateWidget(BuildContext context, String s) {
    var data = controller.servicePreviewModel.data.dates;
    debugPrint(data.length.toString());
    for (int i = 0; i < data.length; i++) {
      if (data[i].vendorId == controller.vendorId.toString()) {
        controller.dates =
            controller.generateDates(int.parse(data[i].countDate));
        LocalStorage.saveServicePreviewDate(
          date: controller.dates[controller.selectDate.value],
        );
      }

    }





    bool isTablet() {
      return MediaQuery.sizeOf(context).shortestSide >= 650;
    }

    return Column(
      crossAxisAlignment: crossStart,
      children: [
        const TitleHeading3Widget(
          text: Strings.selectDate,
          fontWeight: FontWeight.w500,
          color: CustomColor.inputFieldColor,
        ),
        verticalSpace(Dimensions.heightSize * 0.75),
        SizedBox(
          height: isTablet()
              ? MediaQuery.sizeOf(context).height * 0.12
              : MediaQuery.sizeOf(context).height * 0.089,
          child: data.isEmpty ? const NoDataFoundWidget() :ListView.builder(
            scrollDirection: Axis.horizontal,
            itemCount: controller.dates.length,
            itemBuilder: (context, index) => Obx(
                  () => DateWidget(
                onTap: () {
                  controller.selectTime.value = -1;
                  controller.selectDate.value = index;
                  LocalStorage.saveServicePreviewDate(
                    date: controller.dates[controller.selectDate.value],
                  );
                },
                date: DateFormat("dd-MM-yyyy")
                    .parse(controller.dates[index])
                    .day
                    .toString(),
                month: DateFormat('EEE').format(
                    DateFormat("dd-MM-yyyy").parse(controller.dates[index])),
                isSelect: controller.selectDate.value == index
                    ? controller.isSelectDate.value
                    : !controller.isSelectDate.value,
              ),
            ),
          ),
        ),
      ],
    );
  }

  Column _selectTimeWidget(BuildContext context) {
    var data = [];

    String startTime = "";
    String endTime = "";
    for (int i = 0;
        i < controller.servicePreviewModel.data.scheduleTime.length;
        i++) {
      startTime = controller.servicePreviewModel.data.scheduleTime[i].startTime;
      endTime = controller.servicePreviewModel.data.scheduleTime[i].endTime;

      final DateFormat timeFormat = DateFormat('HH:mm:ss');

      final DateTime startDateTime = timeFormat.parse(startTime);
      final DateTime endDateTime = timeFormat.parse(endTime);

      final DateFormat formatter = DateFormat('hh:mm a');
      final String formattedStartTime = formatter.format(startDateTime);
      final String formattedEndTime = formatter.format(endDateTime);

      final String timeRange = '$formattedStartTime - $formattedEndTime';

      if (controller.servicePreviewModel.data.scheduleTime[i].vendorId ==
          controller.vendorId) {
        data.add(timeRange);
      }
    }
    // print(data.first);
    return Column(
      crossAxisAlignment: crossStart,
      children: [
        const TitleHeading3Widget(
          text: Strings.selectTime,
          fontWeight: FontWeight.w500,
          color: CustomColor.inputFieldColor,
        ),
        verticalSpace(Dimensions.heightSize * 0.75),
        SizedBox(
          height: MediaQuery.sizeOf(context).height * 0.4,
          child: data.isEmpty ? const NoDataFoundWidget():GridView.builder(
            itemCount: data.length,
            gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
              crossAxisCount: 2,
              crossAxisSpacing: 5,
              mainAxisSpacing: 8,
              childAspectRatio: 3,
            ),
            itemBuilder: (context, index) {
              return Obx(
                    () => TimeWidget(
                  onTap: () {
                    if (controller.selectDate.value == 0) {
                      controller.checkTime(data[index]);
                      if (controller.isBeforeTime.value == true) {
                        CustomSnackBar.error(Strings.selectedTimeNotAvailable);
                      } else {
                        controller.selectTime.value = index;
                        LocalStorage.saveServicePreviewTime(
                          time: data[controller.selectTime.value],
                        );
                        controller.isBeforeTime.value = false;
                      }
                    } else {
                      controller.isBeforeTime.value = false;
                      controller.selectTime.value = index;
                      LocalStorage.saveServicePreviewTime(
                        time: data[controller.selectTime.value],
                      );
                    }
                  },
                  time: data[index],
                  isSelect: controller.isBeforeTime.value == true
                      ? false
                      : controller.selectTime.value == index
                      ? controller.isSelectTime.value
                      : !controller.isSelectTime.value,
                ),
              );
            },
          ),
        )
      ],
    );
  }

  PrimaryButton _buttonWidget(BuildContext context) {
    return PrimaryButton(
        title: Strings.continu,
        onPressed: () {
          if (controller.selectTime.value == -1) {
            CustomSnackBar.error(Strings.pleaseSelectTime);
          } else {
            Get.toNamed(Routes.previewScreen);
          }
        },
        borderColor: Theme.of(context).primaryColor,
        buttonColor: Theme.of(context).primaryColor);
  }
}
