import 'package:flutter/services.dart';

import '../../../../../backend/utils/custom_loading_api.dart';
import '../../../../../controller/bottom_nav_bar/services_controller.dart';
import '../../../../../utils/basic_screen_imports.dart';


class ServiceAuthorizeGatewayScreen extends StatelessWidget {
  ServiceAuthorizeGatewayScreen({super.key});

    final controller = Get.find<ServicesController>();
  final passwordKey = GlobalKey<FormState>();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: PrimaryAppBar(
        Strings.debitCardPayment,
    
        
      ),
      body: _bodyWidget(context),
    );
  }

  ListView _bodyWidget(BuildContext context) {
    return ListView(
      padding: EdgeInsets.symmetric(
        horizontal: Dimensions.marginSizeHorizontal * 0.9,
      ),
      physics: const BouncingScrollPhysics(),
      children: [_inputWidget(context), _buttonWidget(context)],
    );
  }

  Form _inputWidget(BuildContext context) {
    return Form(
      key: passwordKey,
      child: Column(
        children: [
          verticalSpace(Dimensions.heightSize * 2),

          PrimaryTextInputWidget(
            controller: controller.cardNumberController,
            hintText: Strings.cardNumber,
            labelText: "0000 0000 0000 0000",
            
            keyboardType: TextInputType.number,
            // color: CustomColor.whiteColor,
            inputFormatters: [
              FilteringTextInputFormatter.digitsOnly,
              CardNumberFormatter(),
            ],
          ),
          verticalSpace(Dimensions.heightSize),
          PrimaryTextInputWidget(
            controller: controller.cardExpiryController,
            hintText: Strings.expiryDate,
            // color: CustomColor.whiteColor,
            labelText: "YY/MM",
            keyboardType: TextInputType.number,
            inputFormatters: [
              FilteringTextInputFormatter.digitsOnly,
              ExpiryDateFormatter(),
            ],
          ),
          verticalSpace(Dimensions.heightSize),
          PrimaryTextInputWidget(
            controller: controller.cardCVCController,
            hintText: Strings.cvv,
            // color: CustomColor.whiteColor,
            
            labelText: "123",
            keyboardType: TextInputType.number,
          ),
        ],
      ),
    );
  }

  Container _buttonWidget(BuildContext context) {
    return Container(
      margin: EdgeInsets.only(top: Dimensions.marginSizeVertical * 2),
      child: 
      Obx(
        () => 
        controller.isServiceAuthorizeConfirmLoading
            ? const CustomLoadingAPI()
            : 
            PrimaryButton(
                onPressed: () {
                  if (passwordKey.currentState!.validate()) {
                  controller.serviceAuthorizeConfirmProcess();
                  }
                },
                borderColor: CustomColor.blackColor,
                buttonColor: CustomColor.primaryBGDarkColor,
                title: Strings.confirm,
              ),
      ),
    );
  }
}

class ExpiryDateFormatter extends TextInputFormatter {
  @override
  TextEditingValue formatEditUpdate(
    TextEditingValue oldValue,
    TextEditingValue newValue,
  ) {
    String text = newValue.text.replaceAll(RegExp(r'\D'), '');
    if (text.length > 2) {
      text = "${text.substring(0, 2)}/${text.substring(2)}";
    }
    return TextEditingValue(
      text: text,
      selection: TextSelection.collapsed(offset: text.length),
    );
  }
}

class CardNumberFormatter extends TextInputFormatter {
  @override
  TextEditingValue formatEditUpdate(
    TextEditingValue oldValue,
    TextEditingValue newValue,
  ) {
    final digitsOnly = newValue.text.replaceAll(RegExp(r'\D'), '');
    final formatted = digitsOnly.replaceAllMapped(
      RegExp(r".{1,4}"),
      (match) => "${match.group(0)} ",
    );
    return TextEditingValue(
      text: formatted.trim(),
      selection: TextSelection.collapsed(offset: formatted.length),
    );
  }
  }