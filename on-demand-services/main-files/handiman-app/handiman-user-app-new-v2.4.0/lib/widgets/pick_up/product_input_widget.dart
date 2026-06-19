import 'package:dotted_line/dotted_line.dart';

import 'package:material_symbols_icons/symbols.dart';

import '../../utils/basic_screen_imports.dart';
import '../inputs/primary_input_widget.dart';
import '../text_labels/title_heading5_widget.dart';

//ignore: must_be_immutable
class ProductInputWidget extends StatelessWidget {
   ProductInputWidget(
      {super.key,
      required this.nameController,
      required this.quantityController,
      required this.weightController,
        required this.isLastItem,

      this.onTap});

  final TextEditingController nameController;
  final TextEditingController quantityController;

  final TextEditingController weightController;

   bool isLastItem = false;

  final void Function()? onTap;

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
          hintText: Strings.enterName,
          label: Strings.name,
          fillColor: CustomColor.whiteColor,
          textInputType: TextInputType.text,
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
                controller: weightController,
                hintText: Strings.enterWeight,
                label: Strings.weight,
                fillColor: CustomColor.whiteColor,
                textInputType: TextInputType.number,
              ),
            ),
          ],
        ),
        verticalSpace(Dimensions.heightSize * 1.33),
      ],
    );
  }

  Column _productWidget(BuildContext context) {
    return Column(
      crossAxisAlignment: crossStart,
      children: [
        Row(
          children: [
            const TitleHeading3Widget(text: Strings.products),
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
