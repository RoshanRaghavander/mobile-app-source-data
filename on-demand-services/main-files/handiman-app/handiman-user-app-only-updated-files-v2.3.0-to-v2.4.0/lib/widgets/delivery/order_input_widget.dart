import 'package:dotted_line/dotted_line.dart';

import '/widgets/inputs/price_input_widget.dart';
import 'package:material_symbols_icons/symbols.dart';

import '../../utils/basic_screen_imports.dart';
import '../inputs/primary_input_widget.dart';
import '../text_labels/title_heading5_widget.dart';
//ignore: must_be_immutable
class OrderInputWidget extends StatelessWidget {
   OrderInputWidget(
      {super.key,
      required this.nameController,
      required this.brandNameController,
      required this.weightController,
      this.onTap,
        required this.isLastItem,
      required this.sizeController,
      required this.priceController,
      required this.quantityController,
      required this.shopController,
      required this.shopAddressController});

  final TextEditingController nameController;
  final TextEditingController brandNameController;

  final TextEditingController weightController;
  final TextEditingController sizeController;
  final TextEditingController priceController;
  final TextEditingController quantityController;
  final TextEditingController shopController;
  final TextEditingController shopAddressController;

  final void Function()? onTap;
  bool isLastItem = false;

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        _productWidget(context),
        verticalSpace(Dimensions.heightSize * 1.33),
        const DottedLine(
          dashColor: CustomColor.hintTextColor,
        ),
        verticalSpace(Dimensions.heightSize * 1.33),
        PrimaryInputWidget(
          controller: nameController,
          hintText: Strings.enterItemName,
          label: Strings.itemName,
          fillColor: CustomColor.whiteColor,
          textInputType: TextInputType.text,
        ),
        verticalSpace(Dimensions.heightSize * 1.33),
        PrimaryInputWidget(
          controller: brandNameController,
          hintText: Strings.enterBrandName,
          label: Strings.brandName,
          isValidator: false,
          fillColor: CustomColor.whiteColor,
          textInputType: TextInputType.text,
        ),
        verticalSpace(Dimensions.heightSize * 1.33),
        Row(
          children: [
            Expanded(
              child: PrimaryInputWidget(
                controller: sizeController,
                hintText: Strings.enterSize,
                isValidator: false,
                label: Strings.sizeAny,
                fillColor: CustomColor.whiteColor,
                textInputType: TextInputType.number,
              ),
            ),
            horizontalSpace(Dimensions.widthSize * 1.6),
            Expanded(
              child: PriceInputWidget(
                controller: priceController,
                hintText: Strings.amount,
                label: Strings.possiblePrice,
                fillColor: CustomColor.whiteColor,
                textInputType: TextInputType.number,
              ),
            ),
          ],
        ),
        verticalSpace(Dimensions.heightSize * 1.33),
        Row(
          children: [
            Expanded(
              child: PrimaryInputWidget(
                controller: quantityController,
                hintText: Strings.enterQuantity,
                label: Strings.quantity,
                fillColor: CustomColor.whiteColor,
                textInputType: TextInputType.number,
              ),
            ),
            horizontalSpace(Dimensions.widthSize * 1.6),
            Expanded(
              child: PrimaryInputWidget(
                controller: shopController,
                hintText: Strings.enterShopName,
                label: Strings.preferredShop,
                fillColor: CustomColor.whiteColor,
                textInputType: TextInputType.text,
              ),
            ),
          ],
        ),
        verticalSpace(Dimensions.heightSize * 1.33),
        PrimaryInputWidget(
          controller: shopAddressController,
          hintText: Strings.enterShopAddress,
          label: Strings.shopAddress,
          fillColor: CustomColor.whiteColor,
          textInputType: TextInputType.text,
        ),
      ],
    );
  }

  Column _productWidget(BuildContext context) {
    return Column(
      crossAxisAlignment: crossStart,
      children: [
        Row(
          children: [
            const TitleHeading3Widget(text: Strings.orderItem),
            horizontalSpace(Dimensions.widthSize * 0.5),
            Visibility(
              visible: !isLastItem,
              child: GestureDetector(
                onTap: onTap,
                child: const Icon(
                  Symbols.delete,
                  color: CustomColor.redColor,
                ),
              ),
            ),
          ],
        ),
        const TitleHeading5Widget(
          text: Strings.addProductsDetailsHere,
          fontWeight: FontWeight.w500,
          color: CustomColor.secondaryLightTextColor,
        )
      ],
    );
  }
}
