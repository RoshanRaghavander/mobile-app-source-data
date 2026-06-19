// ignore_for_file: avoid_function_literals_in_foreach_calls, unnecessary_overrides

import 'package:tiffinking/app/modules/splash/controllers/splash_controller.dart';
import 'package:get/get.dart';
import '../../../data/api/server.dart';
import '../../../data/model/body/place_order_body.dart' as place;
import '../../../data/model/response/add_cart_model.dart';
import '../../../data/model/response/item_model.dart';
import '../../../data/model/response/meal_types_model.dart';
import '../../home/controllers/home_controller.dart';

class CartController extends GetxController {
  bool itemLoader = true;
  List<dynamic> selectedItem = [];
  int selectedSingleVariationIndex = 0;
  List<dynamic>? selectedDish = [];

  int itemQuantity = 1;
  double totalCartValue = 0;
  double subtotal = 0;
  double deliveryCharge = 0.0;
  double total = 0;
  double totalTax = 0;
  int orderTypeIndex = 0;
  double totalQunty = 0;
  int totalDays = 1;
  int mealCount = 1;

  List<MainItem> cartItemList = [];
  List<place.Cart> cart = [];
  List<MealType> mealTypes = [];
  List<MealType> filteredMealTypes = [];
  static Server server = Server();
  HomeController homeController = Get.put(HomeController());
  SplashController splash = Get.put(SplashController());

  @override
  void onInit() {
    super.onInit();
    splash.getConfiguration();
  }

  addQuantity() {
    itemQuantity++;
    update();
  }

  removeQuantity() {
    if (itemQuantity > 1) {
      itemQuantity--;
    }
    update();
  }

  addItem(
    ItemData mainItem,
    variationList,
    totalPrice,
    variationSum,
    instruction,
  ) {
    cart.add(
      place.Cart(
        itemId: mainItem.id,
        itemName: mainItem.name,
        itemPrice:
            mainItem.offer!.isEmpty
                ? mainItem.convertPrice
                : mainItem.offer![0].convertPrice,
        itemImage: mainItem.cover,
        quantity: itemQuantity,
        instruction: instruction,
        totalPrice:
            mainItem.offer!.isEmpty
                ? mainItem.convertPrice! + variationSum
                : mainItem.offer![0].convertPrice! + variationSum,
        itemVariationTotal: variationSum,
        itemVariations: variationList,
        categoryName: mainItem.categoryName,
        category: place.Category(
          id: mainItem.category!.id,
          name: mainItem.category!.name,
        ),
        taxes:
            mainItem.taxes!.isEmpty
                ? []
                : mainItem.taxes!
                    .map(
                      (tax) => place.Tax(
                        id: tax.id,
                        name: tax.name,
                        code: tax.code,
                        taxRate: tax.taxRate,
                        type: tax.type,
                        taxAmount:
                            (((mainItem.convertPrice + variationSum) *
                                (double.parse(tax.taxRate.toString()) / 100) *
                                itemQuantity)),
                      ),
                    )
                    .toList(),
      ),
    );

    itemQuantity = 1;
    update();
    calculateTotal();
    update();
  }

  removeItemFromCart(index) {
    cart.removeAt(index);
    update();
  }

  updateQuantityRemove(
    qty,
    id,
    name,
    price,
    image,
    index,
    variationList,
    itemVariationTotal,
    categoryName,
    category,
    taxList,
    instruction,
  ) {
    if (qty > 0) {
      qty--;
    }
    cart[index] = (place.Cart(
      itemId: id,
      itemName: name,
      itemPrice: price,
      itemImage: image,
      quantity: qty,
      totalPrice: price + itemVariationTotal,
      itemVariationTotal: itemVariationTotal,
      itemVariations: variationList,
      categoryName: categoryName,
      category: category,
      taxes: taxList,
      instruction: instruction,
    ));

    calculateTotal();
    update();
  }

  updateQuantityAdd(
    qty,
    id,
    name,
    price,
    image,
    index,
    variationList,
    itemVariationTotal,
    categoryName,
    category,
    taxList,
    instruction,
  ) {
    qty++;

    cart[index] = (place.Cart(
      itemId: id,
      itemName: name,
      itemPrice: price,
      itemImage: image,
      quantity: qty,
      totalPrice: price + itemVariationTotal,
      itemVariationTotal: itemVariationTotal,
      itemVariations: variationList,
      categoryName: categoryName,
      category: category,
      taxes: taxList,
      instruction: instruction,
    ));
    calculateTotal();
    update();
  }

  removeItem(id) {
    cartItemList.removeWhere((item) => item.id == id);
    update();
  }

  void checkMeal() {
    mealTypes.clear();
    filteredMealTypes.clear();
    for (var item in cart) {
      mealTypes.add(MealType(id: item.category!.id, name: item.category!.name));
    }

    Set<MealType> uniqueMealTypes = mealTypes.toSet();

    filteredMealTypes = uniqueMealTypes.toList();

    mealCount = uniqueMealTypes.length;
  }

  void calculateDeliveryCharge({required double areaCharge}) {
    deliveryCharge = 0.0;
    deliveryCharge = (totalDays * areaCharge) * mealCount;
  }

  void calculateTax() {
    totalTax = 0.0;
    for (var item in cart) {
      for (var tax in item.taxes!) {
        double rate = double.tryParse(tax.taxRate.toString()) ?? 0.0;
        totalTax +=
            (item.itemPrice! + item.itemVariationTotal!) *
            (rate / 100) *
            item.quantity!;
      }
    }
    totalTax = totalTax * totalDays;
  }

  void calculateTotal() {
    totalCartValue = 0.0;
    cart.forEach((f) {
      totalCartValue += (f.itemPrice! + f.itemVariationTotal!) * f.quantity!;
      totalQunty += f.quantity!;
    });

    subtotal = totalCartValue * totalDays;
    calculateTax();
    total = deliveryCharge + subtotal + totalTax;
  }
}
