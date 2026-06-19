import 'package:carq_owner/Employee/Model/employees_response.dart';
import 'package:carq_owner/Employee/Provider/employee_provider.dart';
import 'package:carq_owner/Localization/localization_constant.dart';
import 'package:carq_owner/Service%20Request/Model/single_request_response.dart';
import 'package:carq_owner/Service%20Request/Provider/service_request_provider.dart';
import 'package:carq_owner/Theme/colors.dart';
import 'package:carq_owner/Theme/theme.dart';
import 'package:carq_owner/Utils/device_utils.dart';
import 'package:carq_owner/Utils/lang_const.dart';
import 'package:carq_owner/Widgets/app_bar_back_icon.dart';
import 'package:carq_owner/Widgets/constant_widget.dart';
import 'package:flutter/cupertino.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter_spinkit/flutter_spinkit.dart';
import 'package:modal_progress_hud_nsn/modal_progress_hud_nsn.dart';
import 'package:provider/provider.dart';

class ServiceRequestDetailsScreen extends StatefulWidget {
  final int id;
  final int index;

  const ServiceRequestDetailsScreen({super.key, required this.id, required this.index});

  @override
  State<ServiceRequestDetailsScreen> createState() => _ServiceRequestDetailsScreenState();
}

class _ServiceRequestDetailsScreenState extends State<ServiceRequestDetailsScreen> {
  late ServiceRequestProvider serviceRequestProvider;
  late EmployeeProvider employeeProvider;

  @override
  void initState() {
    super.initState();
    serviceRequestProvider = Provider.of<ServiceRequestProvider>(context, listen: false);
    employeeProvider = Provider.of<EmployeeProvider>(context, listen: false);
    Future.delayed(Duration.zero, () {
      if (kDebugMode) {
        print("Booking Id ${widget.id}");
      }
      serviceRequestProvider.callSingleRequest(widget.id);
    });
  }

  @override
  Widget build(BuildContext context) {
    return Consumer<ServiceRequestProvider>(
      builder: (context, srp, _) {
        return ModalProgressHUD(
          inAsyncCall: srp.singleLoader,
          opacity: 0.5,
          progressIndicator: const SpinKitPulsingGrid(
            color: AppColors.primary,
            size: 50.0,
          ),
          child: Scaffold(
            backgroundColor: AppColors.white,
            appBar: AppBar(
              leading: const AppBarBack(),
              title: Text(
                getTranslated(context, LangConst.bookingDetails).toString(),
              ),
            ),
            body: srp.singleRequest == null
                ? const SizedBox()
                : SingleChildScrollView(
                    padding: const EdgeInsets.all(Amount.screenMargin),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        srp.singleRequest!.status == 0
                            ? Row(
                                children: [
                                  Expanded(
                                    child: ElevatedButton.icon(
                                      onPressed: () {
                                        showRejectDialog(context);
                                      },
                                      icon: const Icon(
                                        CupertinoIcons.multiply_circle_fill,
                                        size: 20,
                                        color: AppColors.cancel,
                                      ),
                                      label: Text(
                                        getTranslated(context, LangConst.reject).toString(),
                                        style: Theme.of(context).textTheme.bodyMedium!.copyWith(
                                              fontWeight: FontWeight.w500,
                                              color: AppColors.cancel,
                                            ),
                                      ),
                                      style: ElevatedButton.styleFrom(
                                        minimumSize: const Size.fromHeight(30),
                                        padding: const EdgeInsets.only(
                                          top: 8,
                                          bottom: 8,
                                        ),
                                        backgroundColor: AppColors.white,
                                        shape: const RoundedRectangleBorder(
                                          borderRadius: AppBorderRadius.k08,
                                          side: BorderSide(color: AppColors.stroke),
                                        ),
                                      ),
                                    ),
                                  ),
                                  const WidthBox(20),
                                  Expanded(
                                    child: ElevatedButton.icon(
                                      onPressed: () {
                                        employeeProvider.selectedEmployeeId = null;
                                        showEmployeeDialog(context, employeeProvider.employees);
                                      },
                                      icon: const Icon(
                                        Icons.check_circle,
                                        size: 20,
                                        color: AppColors.white,
                                      ),
                                      label: Text(
                                        getTranslated(context, LangConst.accept).toString(),
                                        style: Theme.of(context).textTheme.bodyMedium!.copyWith(
                                              fontWeight: FontWeight.w500,
                                              color: AppColors.white,
                                            ),
                                      ),
                                      style: ElevatedButton.styleFrom(
                                        minimumSize: const Size.fromHeight(30),
                                        padding: const EdgeInsets.only(
                                          top: 8,
                                          bottom: 8,
                                        ),
                                        backgroundColor: AppColors.complete,
                                        shape: const RoundedRectangleBorder(
                                          borderRadius: AppBorderRadius.k08,
                                          side: BorderSide(color: AppColors.stroke),
                                        ),
                                      ),
                                    ),
                                  ),
                                ],
                              )
                            : const SizedBox(),
                        srp.singleRequest!.status == 0 ? const HeightBox(5) : const SizedBox(),

                        ///vehicle details
                        Text(
                          getTranslated(context, LangConst.vehicleType).toString(),
                          style: Theme.of(context)
                              .textTheme
                              .titleMedium!
                              .copyWith(fontWeight: FontWeight.bold, fontSize: 16),
                        ),
                        const HeightBox(8),
                        Container(
                          padding: const EdgeInsets.all(Amount.screenMargin),
                          decoration: BoxDecoration(
                              color: AppColors.white,
                              borderRadius: AppBorderRadius.k16,
                              border: Border.all(color: AppColors.stroke)),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                getTranslated(context, LangConst.shopName).toString(),
                                style: Theme.of(context).textTheme.bodyMedium!.copyWith(color: AppColors.subText),
                              ),
                              Text(
                                "${srp.singleRequest == null ? "" : srp.singleRequest!.shop!.name}",
                                style: Theme.of(context)
                                    .textTheme
                                    .bodyMedium!
                                    .copyWith(color: AppColors.bodyText, fontWeight: FontWeight.w500),
                              ),
                              const HeightBox(5),
                              Row(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Expanded(
                                      child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        getTranslated(context, LangConst.carModel).toString(),
                                        style:
                                            Theme.of(context).textTheme.bodyMedium!.copyWith(color: AppColors.subText),
                                      ),
                                      Text(
                                        "${srp.singleRequest == null ? "" : srp.singleRequest!.model == null ? "-" : srp.singleRequest!.model!.model!.name}",
                                        style: Theme.of(context)
                                            .textTheme
                                            .bodyMedium!
                                            .copyWith(color: AppColors.bodyText, fontWeight: FontWeight.w500),
                                      )
                                    ],
                                  )),
                                  Expanded(
                                      child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        getTranslated(context, LangConst.regNumber).toString(),
                                        style:
                                            Theme.of(context).textTheme.bodyMedium!.copyWith(color: AppColors.subText),
                                      ),
                                      Text(
                                        srp.singleRequest == null
                                            ? ""
                                            : srp.singleRequest!.model != null
                                                ? srp.singleRequest!.model!.regNumber!
                                                : "-",
                                        style: Theme.of(context)
                                            .textTheme
                                            .bodyMedium!
                                            .copyWith(color: AppColors.bodyText, fontWeight: FontWeight.w500),
                                      )
                                    ],
                                  )),
                                  Expanded(
                                      child: Column(
                                    children: [
                                      Text(
                                        getTranslated(context, LangConst.color).toString(),
                                        style:
                                            Theme.of(context).textTheme.bodyMedium!.copyWith(color: AppColors.subText),
                                      ),
                                      Text(
                                        srp.singleRequest == null
                                            ? ""
                                            : srp.singleRequest!.model != null
                                                ? srp.singleRequest!.model!.color!
                                                : "-",
                                        style: Theme.of(context)
                                            .textTheme
                                            .bodyMedium!
                                            .copyWith(color: AppColors.bodyText, fontWeight: FontWeight.w500),
                                      )
                                    ],
                                  ))
                                ],
                              ),
                            ],
                          ),
                        ),
                        const HeightBox(8),

                        ///booking details
                        Text(
                          getTranslated(context, LangConst.bookingDetails).toString(),
                          style: Theme.of(context)
                              .textTheme
                              .titleMedium!
                              .copyWith(fontWeight: FontWeight.bold, fontSize: 16),
                        ),
                        const HeightBox(8),
                        Container(
                          padding: const EdgeInsets.all(Amount.screenMargin),
                          decoration: BoxDecoration(
                              color: AppColors.white,
                              borderRadius: AppBorderRadius.k16,
                              border: Border.all(color: AppColors.stroke)),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Row(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Expanded(
                                    child: Column(
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          getTranslated(context, LangConst.orderId).toString(),
                                          style: Theme.of(context)
                                              .textTheme
                                              .bodyMedium!
                                              .copyWith(color: AppColors.subText),
                                        ),
                                        Text(
                                          "${srp.singleRequest!.bookingId}",
                                          style: Theme.of(context)
                                              .textTheme
                                              .bodyMedium!
                                              .copyWith(color: AppColors.bodyText, fontWeight: FontWeight.w500),
                                        ),
                                      ],
                                    ),
                                  ),
                                  if (srp.singleRequest?.paymentMethod?.toLowerCase() == "offline")
                                    Expanded(
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          Text(
                                            getTranslated(context, LangConst.paymentStatus).toString(),
                                            style: Theme.of(context)
                                                .textTheme
                                                .bodyMedium!
                                                .copyWith(color: AppColors.subText),
                                          ),
                                          Row(
                                            children: [
                                              if (srp.singleRequest!.paymentStatus == 1)
                                                const Icon(
                                                  Icons.check_circle,
                                                  size: 16,
                                                  color: AppColors.complete,
                                                )
                                              else
                                                const Icon(
                                                  CupertinoIcons.multiply_circle_fill,
                                                  size: 16,
                                                  color: AppColors.cancel,
                                                ),
                                              const SizedBox(width: 4),
                                              Text(
                                                srp.singleRequest!.paymentStatus == 1
                                                    ? getTranslated(context, LangConst.paymentStatusPaid).toString()
                                                    : getTranslated(context, LangConst.paymentStatusUnpaid).toString(),
                                                style: Theme.of(context).textTheme.bodyMedium!.copyWith(
                                                    color: srp.singleRequest!.paymentStatus == 1
                                                        ? AppColors.success
                                                        : AppColors.error,
                                                    fontWeight: FontWeight.bold),
                                              ),
                                            ],
                                          ),
                                        ],
                                      ),
                                    ),
                                ],
                              ),
                              const HeightBox(5),
                              Row(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Expanded(
                                      child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        getTranslated(context, LangConst.date).toString(),
                                        style:
                                            Theme.of(context).textTheme.bodyMedium!.copyWith(color: AppColors.subText),
                                      ),
                                      Text(
                                        DeviceUtils.bookingDate(srp.singleRequest!.startTime!),
                                        style: Theme.of(context)
                                            .textTheme
                                            .bodyMedium!
                                            .copyWith(color: AppColors.bodyText, fontWeight: FontWeight.w500),
                                      )
                                    ],
                                  )),
                                  Expanded(
                                      child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        getTranslated(context, LangConst.time).toString(),
                                        style:
                                            Theme.of(context).textTheme.bodyMedium!.copyWith(color: AppColors.subText),
                                      ),
                                      Text(
                                        "${DeviceUtils.twentyFourHourFormatWithDate(srp.singleRequest!.startTime!)} to ${DeviceUtils.twentyFourHourFormatWithDate(srp.singleRequest!.endTime!)}",
                                        style: Theme.of(context)
                                            .textTheme
                                            .bodyMedium!
                                            .copyWith(color: AppColors.bodyText, fontWeight: FontWeight.w500),
                                      )
                                    ],
                                  ))
                                ],
                              ),
                              const HeightBox(5),
                              Text(
                                getTranslated(context, LangConst.address).toString(),
                                style: Theme.of(context).textTheme.bodyMedium!.copyWith(color: AppColors.subText),
                              ),
                              Text(
                                "${srp.singleRequest!.address}",
                                maxLines: 3,
                                style: Theme.of(context)
                                    .textTheme
                                    .bodyMedium!
                                    .copyWith(color: AppColors.bodyText, fontWeight: FontWeight.w500),
                              )
                            ],
                          ),
                        ),
                        const HeightBox(8),

                        ///service Details
                        Text(
                          getTranslated(context, LangConst.serviceDetails).toString(),
                          style: Theme.of(context)
                              .textTheme
                              .titleMedium!
                              .copyWith(fontWeight: FontWeight.bold, fontSize: 16),
                        ),
                        const HeightBox(8),
                        Container(
                          padding: const EdgeInsets.all(Amount.screenMargin),
                          decoration: BoxDecoration(
                              color: AppColors.white,
                              borderRadius: AppBorderRadius.k16,
                              border: Border.all(color: AppColors.stroke)),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Row(
                                children: [
                                  Expanded(
                                    child: Column(
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          getTranslated(context, LangConst.servicePlace).toString(),
                                          style: Theme.of(context)
                                              .textTheme
                                              .bodyMedium!
                                              .copyWith(color: AppColors.subText),
                                        ),
                                        Text(
                                          "${getTranslated(context, LangConst.at).toString()} ${srp.singleRequest!.serviceType == 0 ? getTranslated(context, LangConst.home).toString() : getTranslated(context, LangConst.shop).toString()}",
                                          style: Theme.of(context)
                                              .textTheme
                                              .bodyMedium!
                                              .copyWith(color: AppColors.bodyText, fontWeight: FontWeight.w500),
                                        ),
                                      ],
                                    ),
                                  ),
                                  Expanded(
                                      child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.end,
                                    children: [
                                      Text(
                                        getTranslated(context, LangConst.employee).toString(),
                                        style:
                                            Theme.of(context).textTheme.bodyMedium!.copyWith(color: AppColors.subText),
                                      ),
                                      Text(
                                        srp.singleRequest!.employee != null
                                            ? "${srp.singleRequest!.employee!.name}"
                                            : "-",
                                        style: Theme.of(context)
                                            .textTheme
                                            .bodyMedium!
                                            .copyWith(color: AppColors.bodyText, fontWeight: FontWeight.w500),
                                      ),
                                    ],
                                  ))
                                ],
                              ),
                              const HeightBox(5),
                              Row(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Expanded(
                                      child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        getTranslated(context, LangConst.serviceName).toString(),
                                        style:
                                            Theme.of(context).textTheme.bodyMedium!.copyWith(color: AppColors.subText),
                                      ),
                                      ListView.builder(
                                        shrinkWrap: true,
                                        itemCount:
                                            srp.singleRequest == null ? 0 : srp.singleRequest!.serviceData!.length,
                                        physics: const NeverScrollableScrollPhysics(),
                                        itemBuilder: (context, index) {
                                          ServiceData data = srp.singleRequest!.serviceData![index];
                                          return Text(
                                            "• ${data.name!}",
                                            style: Theme.of(context)
                                                .textTheme
                                                .bodyMedium!
                                                .copyWith(color: AppColors.bodyText, fontWeight: FontWeight.w500),
                                          );
                                        },
                                      ),
                                    ],
                                  )),
                                  Expanded(
                                      child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.end,
                                    children: [
                                      Text(
                                        getTranslated(context, LangConst.amount).toString(),
                                        style:
                                            Theme.of(context).textTheme.bodyMedium!.copyWith(color: AppColors.subText),
                                      ),
                                      Text(
                                        "${srp.singleRequest!.currency} ${srp.singleRequest!.amount}",
                                        style: Theme.of(context)
                                            .textTheme
                                            .bodyMedium!
                                            .copyWith(color: AppColors.primary, fontWeight: FontWeight.bold),
                                      )
                                    ],
                                  ))
                                ],
                              ),
                            ],
                          ),
                        ),
                        const HeightBox(8),

                        srp.singleRequest!.status == 1 ? const HeightBox(22) : const SizedBox(),

                        ///complete button
                        srp.singleRequest!.status == 1
                            ? ElevatedButton(
                                onPressed: null,
                                style: AppButtonStyle.filledLarge.copyWith(
                                  minimumSize: MaterialStatePropertyAll(
                                    Size(MediaQuery.of(context).size.width, 45),
                                  ),
                                ),
                                child: Text(
                                  getTranslated(context, LangConst.completeLabel).toString(),
                                  style: Theme.of(context).textTheme.labelLarge!.copyWith(
                                        color: AppColors.white,
                                        fontWeight: FontWeight.w500,
                                      ),
                                ),
                              )
                            : const SizedBox(),
                        if (srp.singleRequest?.paymentMethod?.toLowerCase() == "offline")
                          ElevatedButton(
                            onPressed: () async {
                              await srp.callTogglePaymentStatusForOfflineService(widget.id.toInt());
                            },
                            style: AppButtonStyle.outlinedLarge.copyWith(
                              backgroundColor: srp.singleRequest!.paymentStatus == 1
                                  ? MaterialStateProperty.all(AppColors.error)
                                  : MaterialStateProperty.all(AppColors.complete),
                              minimumSize: MaterialStatePropertyAll(
                                Size(MediaQuery.of(context).size.width, 45),
                              ),
                            ),
                            child: Text(
                              srp.singleRequest?.paymentStatus == 1
                                  ? getTranslated(context, LangConst.markAsUnpaid).toString()
                                  : getTranslated(context, LangConst.markAsPaid).toString(),
                              style: Theme.of(context)
                                  .textTheme
                                  .labelLarge!
                                  .copyWith(color: AppColors.white, fontWeight: FontWeight.w500),
                            ),
                          )
                      ],
                    ),
                  ),
          ),
        );
      },
    );
  }

  showEmployeeDialog(BuildContext context, List<EmployeeData> employees) {
    return showDialog(
      context: context,
      builder: (context) => StatefulBuilder(
        builder: (context, setState) {
          return AlertDialog(
            surfaceTintColor: AppColors.white,
            shadowColor: AppColors.white,
            backgroundColor: AppColors.white,
            title: Text(
              getTranslated(context, LangConst.employee).toString(),
              style: Theme.of(context).textTheme.titleMedium!.copyWith(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            actionsPadding: const EdgeInsets.only(bottom: 10, right: 16),
            content: SizedBox(
                width: MediaQuery.of(context).size.width,
                child: SingleChildScrollView(
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      ListView.separated(
                        separatorBuilder: (context, index) => const HeightBox(5),
                        itemCount: employees.length,
                        shrinkWrap: true,
                        physics: const NeverScrollableScrollPhysics(),
                        itemBuilder: (context, index) {
                          EmployeeData data = employees[index];
                          // return ListTile(
                          //   contentPadding: EdgeInsets.zero,
                          //   visualDensity: VisualDensity(vertical: -4,horizontal: -4),
                          //   selected: employeeProvider.selectedEmployeeId == data.id!.toInt(),
                          //   onTap: () {
                          //     setState(() {
                          //       employeeProvider.selectedEmployeeId = data.id!.toInt();
                          //     });
                          //   },
                          //   selectedTileColor: AppColors.primary,
                          //   shape: RoundedRectangleBorder(
                          //     borderRadius: AppBorderRadius.k08,
                          //   ),
                          //   title: Text(
                          //     data.name!,
                          //     style: Theme.of(context).textTheme.bodyMedium,
                          //   ),
                          // );
                          return RadioListTile(
                            value: data.id,
                            groupValue: employeeProvider.selectedEmployeeId,
                            visualDensity: const VisualDensity(horizontal: -4, vertical: -4),
                            contentPadding: EdgeInsets.zero,
                            controlAffinity: ListTileControlAffinity.trailing,
                            title: Text(data.name!),
                            onChanged: (value) {
                              setState(() {
                                employeeProvider.selectedEmployeeId = value!.toInt();
                              });
                            },
                          );
                        },
                      ),
                    ],
                  ),
                )),
            actions: [
              ElevatedButton(
                onPressed: () {
                  Navigator.of(context).pop();
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.grey,
                ),
                child: Text(
                  getTranslated(context, LangConst.back).toString(),
                ),
              ),
              ElevatedButton(
                onPressed: () async {
                  if (employeeProvider.selectedEmployeeId == null) {
                    DeviceUtils.toastMessage("Please Select Employee");
                  } else {
                    if (kDebugMode) {
                      print(widget.id);
                      print(employeeProvider.selectedEmployeeId);
                    }
                    Map<String, dynamic> body = {
                      "employee_id": employeeProvider.selectedEmployeeId,
                      "status": 1,
                    };
                    await serviceRequestProvider.callUpdateBooking(widget.id.toInt(), body, "approved");
                    Navigator.of(context).pop();
                    Navigator.of(context).pop();
                    Navigator.of(context).pop();
                  }
                },
                child: Text(
                  getTranslated(context, LangConst.ok).toString(),
                ),
              ),
            ],
          );
        },
      ),
    );
  }

  showRejectDialog(BuildContext context) {
    return showDialog(
      context: context,
      builder: (context) => StatefulBuilder(
        builder: (context, setState) {
          return AlertDialog(
            surfaceTintColor: AppColors.white,
            shadowColor: AppColors.white,
            backgroundColor: AppColors.white,
            title: Text(
              getTranslated(context, LangConst.reject).toString(),
              style: Theme.of(context).textTheme.titleMedium!.copyWith(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            actionsPadding: const EdgeInsets.only(bottom: 10, right: 16),
            content: Text(getTranslated(context, LangConst.areYouSureToRejectThis).toString()),
            actions: [
              ElevatedButton(
                onPressed: () {
                  Navigator.of(context).pop();
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.grey,
                ),
                child: Text(
                  getTranslated(context, LangConst.back).toString(),
                ),
              ),
              ElevatedButton(
                onPressed: () async {
                  Map<String, dynamic> body = {
                    "status": 5,
                  };
                  await serviceRequestProvider.callUpdateBooking(widget.id, body, "reject");
                  Navigator.of(context).pop();
                  Navigator.of(context).pop();
                },
                style: ElevatedButton.styleFrom(
                  backgroundColor: AppColors.error,
                ),
                child: Text(
                  getTranslated(context, LangConst.ok).toString(),
                ),
              ),
            ],
          );
        },
      ),
    );
  }
}
