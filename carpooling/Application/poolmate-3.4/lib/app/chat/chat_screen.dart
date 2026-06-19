import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:flutterflow_paginate_firestore/paginate_firestore.dart';
import 'package:get/get.dart';
import 'package:poolmate/app/chat/model/chat_model.dart';
import 'package:poolmate/constant/collection_name.dart';
import 'package:poolmate/constant/constant.dart';
import 'package:poolmate/constant/show_toast_dialog.dart';
import 'package:poolmate/controller/chat_controller.dart';
import 'package:poolmate/themes/app_them_data.dart';
import 'package:poolmate/themes/responsive.dart';
import 'package:poolmate/utils/dark_theme_provider.dart';
import 'package:poolmate/utils/dynamic_traslator.dart';
import 'package:poolmate/utils/fire_store_utils.dart';
import 'package:poolmate/utils/network_image_widget.dart';
import 'package:poolmate/utils/translation_notifier.dart';
import 'package:provider/provider.dart';
import 'package:poolmate/widgets/translated_text.dart';

class ChatScreen extends StatelessWidget {
  const ChatScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final themeChange = Provider.of<DarkThemeProvider>(context);
    return GetX<ChatController>(
      init: ChatController(),
      builder: (controller) {
        return Scaffold(
          backgroundColor: themeChange.getThem() ? AppThemeData.grey800 : AppThemeData.grey100,
          appBar: AppBar(
            elevation: 0,
            backgroundColor: themeChange.getThem() ? AppThemeData.grey900 : AppThemeData.grey50,
            leading: InkWell(
              onTap: () {
                Get.back();
              },
              child: Icon(
                Icons.chevron_left_outlined,
                color: themeChange.getThem() ? AppThemeData.grey50 : AppThemeData.grey900,
              ),
            ),
            titleSpacing: 0,
            title: Row(
              children: [
                ClipRRect(
                  borderRadius: BorderRadius.circular(60),
                  child: NetworkImageWidget(
                    imageUrl: controller.receiverUserModel.value.profilePic.toString(),
                    height: Responsive.width(10, context),
                    width: Responsive.width(10, context),
                  ),
                ),
                const SizedBox(
                  width: 10,
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    TranslatedText(
                      controller.receiverUserModel.value.fullName().toString(),
                      style: TextStyle(color: themeChange.getThem() ? AppThemeData.grey100 : AppThemeData.grey800, fontFamily: AppThemeData.semiBold, fontSize: 14),
                    ),
                  ],
                )
              ],
            ),
          ),
          body: controller.isLoading.value
              ? Constant.loader()
              : Column(
                  children: [
                    Expanded(
                      child: PaginateFirestore(
                        scrollDirection: Axis.vertical,
                        query: FireStoreUtils.fireStore
                            .collection(CollectionName.chat)
                            .doc(controller.senderUserModel.value.id)
                            .collection(controller.receiverUserModel.value.id.toString())
                            .orderBy("timestamp", descending: true),
                        itemBuilderType: PaginateBuilderType.listView,
                        isLive: true,
                        physics: const BouncingScrollPhysics(parent: AlwaysScrollableScrollPhysics()),
                        shrinkWrap: true,
                        reverse: true,
                        onEmpty: Constant.showEmptyView(message: "No conversion found", isDarkMode: themeChange.getThem()),
                        onError: (error) {
                          return ErrorWidget(error);
                        },
                        itemBuilder: (context, documentSnapshots, index) {
                          ChatModel chatModel = ChatModel.fromJson(documentSnapshots[index].data() as Map<String, dynamic>);
                          bool isMe = chatModel.senderId == controller.senderUserModel.value.id;
                          return Container(padding: EdgeInsets.only(left: isMe ? 80 : 10, right: isMe ? 10 : 80, top: 10, bottom: 10), child: chatBubbles(isMe ? true : false, chatModel, themeChange));
                        },
                      ),
                    ),
                    Container(
                      color: themeChange.getThem() ? AppThemeData.grey900 : AppThemeData.grey50,
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
                      child: Padding(
                        padding: const EdgeInsets.only(bottom: 10),
                        child: Row(
                          children: [
                            Expanded(
                              child: ValueListenableBuilder(
                                  valueListenable: TranslationNotifier.refresh,
                                  builder: (_, __, ___) {
                                    return TextFormField(
                                      keyboardType: TextInputType.text,
                                      textCapitalization: TextCapitalization.sentences,
                                      controller: controller.messageTextEditorController.value,
                                      textAlign: TextAlign.start,
                                      maxLines: 1,
                                      textInputAction: TextInputAction.done,
                                      style: TextStyle(
                                          fontSize: 14, color: themeChange.getThem() ? AppThemeData.grey300 : AppThemeData.grey800, fontWeight: FontWeight.w500, fontFamily: AppThemeData.medium),
                                      decoration: InputDecoration(
                                          errorStyle: const TextStyle(color: Colors.red),
                                          isDense: true,
                                          filled: true,
                                          enabled: true,
                                          fillColor: themeChange.getThem() ? AppThemeData.grey800 : AppThemeData.grey100,
                                          contentPadding: const EdgeInsets.symmetric(vertical: 16, horizontal: 10),
                                          disabledBorder: OutlineInputBorder(
                                            borderRadius: const BorderRadius.all(Radius.circular(10)),
                                            borderSide: BorderSide(color: themeChange.getThem() ? AppThemeData.grey800 : AppThemeData.grey100, width: 1),
                                          ),
                                          focusedBorder: OutlineInputBorder(
                                            borderRadius: const BorderRadius.all(Radius.circular(10)),
                                            borderSide: BorderSide(color: themeChange.getThem() ? AppThemeData.primary300 : AppThemeData.primary300, width: 1),
                                          ),
                                          enabledBorder: OutlineInputBorder(
                                            borderRadius: const BorderRadius.all(Radius.circular(10)),
                                            borderSide: BorderSide(color: themeChange.getThem() ? AppThemeData.grey800 : AppThemeData.grey100, width: 1),
                                          ),
                                          errorBorder: OutlineInputBorder(
                                            borderRadius: const BorderRadius.all(Radius.circular(10)),
                                            borderSide: BorderSide(color: themeChange.getThem() ? AppThemeData.grey800 : AppThemeData.grey100, width: 1),
                                          ),
                                          border: OutlineInputBorder(
                                            borderRadius: const BorderRadius.all(Radius.circular(10)),
                                            borderSide: BorderSide(color: themeChange.getThem() ? AppThemeData.grey800 : AppThemeData.grey100, width: 1),
                                          ),
                                          hintText: "Type Message".tryTr,
                                          hintStyle: TextStyle(
                                              fontSize: 14, color: themeChange.getThem() ? AppThemeData.grey600 : AppThemeData.grey700, fontWeight: FontWeight.w500, fontFamily: AppThemeData.medium)),
                                    );
                                  }),
                            ),
                            const SizedBox(
                              width: 10,
                            ),
                            InkWell(
                                onTap: () {
                                  if (controller.messageTextEditorController.value.text.isNotEmpty) {
                                    controller.sendMessage(controller.messageTextEditorController.value.text.trim());
                                  } else {
                                    ShowToastDialog.showToast("Please enter message");
                                  }
                                },
                                child: SvgPicture.asset("assets/icons/ic_chat_send.svg"))
                          ],
                        ),
                      ),
                    ),
                  ],
                ),
        );
      },
    );
  }

  Widget chatBubbles(bool isMe, ChatModel chatModel, themeChange) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4, horizontal: 8),
      child: Row(
        mainAxisAlignment: isMe ? MainAxisAlignment.end : MainAxisAlignment.start,
        crossAxisAlignment: CrossAxisAlignment.end,
        children: [
          Flexible(
            child: Column(
              crossAxisAlignment: isMe ? CrossAxisAlignment.end : CrossAxisAlignment.start,
              children: [
                Container(
                  constraints: const BoxConstraints(
                    maxWidth: 250, // 👈 IMPORTANT (prevents overflow)
                  ),
                  padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
                  decoration: BoxDecoration(
                    color: isMe ? AppThemeData.grey200 : AppThemeData.primary300,
                    borderRadius: BorderRadius.only(
                      topLeft: const Radius.circular(10),
                      topRight: const Radius.circular(10),
                      bottomLeft: Radius.circular(isMe ? 10 : 0),
                      bottomRight: Radius.circular(isMe ? 0 : 10),
                    ),
                  ),
                  child: TranslatedText(
                    chatModel.message.toString(),
                    softWrap: true,
                    overflow: TextOverflow.visible,
                    style: TextStyle(
                      color: isMe ? (AppThemeData.grey800) : (themeChange.getThem() ? AppThemeData.grey900 : AppThemeData.grey50),
                      fontFamily: AppThemeData.regular,
                      fontSize: 14,
                    ),
                  ),
                ),
                const SizedBox(height: 4),
                TranslatedText(
                  Constant.timestampToDateTime(chatModel.timestamp!),
                  style: TextStyle(
                    fontSize: 11,
                    color: themeChange.getThem() ? AppThemeData.grey300 : AppThemeData.grey600,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
