import '../../../../backend/utils/custom_snackbar.dart';
import '/backend/local_storage/local_storage.dart';
import 'package:intl/intl.dart';

import '../../../../routes/routes.dart';
import '/controller/bottom_nav_bar/pick_up/pickup_controller.dart';

import '../../../../utils/basic_screen_imports.dart';

import '../../../../widgets/services/date_widget.dart';
import '../../../../widgets/services/time_widget.dart';

class PickupScheduleScreenMobile extends StatelessWidget {
  PickupScheduleScreenMobile({super.key});

  final controller = Get.put(PickupController());

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.schedule,
        onTap: () {
          Get.close(1);
        },
      ),
      body: _bodyWidget(context),
    );
  }

  //

  Padding _bodyWidget(BuildContext context) {
    return Padding(
      padding: EdgeInsets.symmetric(horizontal: Dimensions.widthSize * 2),
      child: Column(
        children: [
          // _dropDownWidget(context),
          Visibility(
            visible: true,
            child: Column(
              children: [
                verticalSpace(Dimensions.heightSize),
                _selectDateWidget(context, ""),
                verticalSpace(Dimensions.heightSize),
                _selectTimeWidget(context),
                verticalSpace(Dimensions.heightSize * 3.33),
                _buttonWidget(context),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Column _selectDateWidget(BuildContext context, String s) {
    bool isTablet() {
      return MediaQuery.sizeOf(context).shortestSide >= 650;
    }

    var data = controller.pickupPreviewModel.data.dates;

    LocalStorage.savePickupPreviewDate(date: data[controller.selectDate.value]);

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
          child: ListView.builder(
            scrollDirection: Axis.horizontal,
            itemCount: data.length,
            itemBuilder: (context, index) => Obx(
              () => DateWidget(
                onTap: () {
                  controller.selectTime.value = -1;
                  controller.selectDate.value = index;
                  LocalStorage.savePickupPreviewDate(
                      date: data[controller.selectDate.value]);
                },
                date:
                    DateFormat("dd-MM-yyyy").parse(data[index]).day.toString(),
                month: DateFormat('EEE')
                    .format(DateFormat("dd-MM-yyyy").parse(data[index])),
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
        i < controller.pickupPreviewModel.data.scheduleTime.length;
        i++) {
      startTime = controller.pickupPreviewModel.data.scheduleTime[i].startTime;
      endTime = controller.pickupPreviewModel.data.scheduleTime[i].endTime;

      final DateFormat timeFormat = DateFormat('HH:mm:ss');

      final DateTime startDateTime = timeFormat.parse(startTime);
      final DateTime endDateTime = timeFormat.parse(endTime);

      final DateFormat formatter = DateFormat('hh:mm a');
      final String formattedStartTime = formatter.format(startDateTime);
      final String formattedEndTime = formatter.format(endDateTime);

      // Combine the formatted times with a hyphen
      final String timeRange = '$formattedStartTime - $formattedEndTime';
      data.add(timeRange);
    }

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
          child: GridView.builder(
            itemCount: data.length,
            shrinkWrap: true,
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
                        LocalStorage.savePickupPreviewTime(
                          time: data[controller.selectTime.value],
                        );

                        controller.isBeforeTime.value = false;
                      }
                    } else {
                      controller.isBeforeTime.value = false;
                      controller.selectTime.value = index;
                      LocalStorage.savePickupPreviewTime(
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
          Get.toNamed(Routes.pickupPreviewScreen);
          debugPrint("time ==> ${LocalStorage.getPickupPreviewTime()}");
          debugPrint("date ==> ${LocalStorage.getPickupPreviewDate()}");
        }
      },
      borderColor: Theme.of(context).primaryColor,
      buttonColor: Theme.of(context).primaryColor,
    );
  }
}
