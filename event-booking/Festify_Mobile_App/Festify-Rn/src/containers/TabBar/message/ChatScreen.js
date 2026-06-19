import {
  FlatList,
  Image,
  KeyboardAvoidingView,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React, {memo, useEffect, useState} from 'react';
import {useSelector} from 'react-redux';
import Ionicons from 'react-native-vector-icons/Ionicons';
import Feather from 'react-native-vector-icons/Feather';

// Custom components
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import {StackNav} from '../../../navigation/NavigationKeys';
import CText from '../../../components/common/CText';
import {styles} from '../../../themes';
import {moderateScale, screenWidth} from '../../../common/constants';
import {chatData} from '../../../api/constant';
import CInput from '../../../components/common/CInput';
import {checkPlatform} from '../../../utils/helpers';
import {BackDarkIcon, BackLightIcon} from '../../../assets/svgs';

export default function ChatScreen({navigation, route}) {
  const {item} = route.params;
  const colors = useSelector(state => state.theme.theme);
  const iconScale = moderateScale(24);

  const [addChat, setAddChat] = useState('');
  const [isDisable, setIsDisable] = useState(true);

  useEffect(() => {
    if (addChat.length > 0) {
      setIsDisable(false);
    } else {
      setIsDisable(true);
    }
  }, [addChat]);

  const onchangeComment = text => setAddChat(text);

  const onPressBack = () => navigation.goBack();

  const onPressProfile = () =>
    navigation.navigate(StackNav.FriendProfileSetting, {item: item});

  const onPressCall = () =>
    navigation.navigate(StackNav.CallingScreen, {item: item});

  const RightIcon = () => {
    return (
      <TouchableOpacity onPress={onPressCall} style={styles.pr10}>
        <Ionicons
          name="call-outline"
          size={moderateScale(26)}
          color={colors.textColor}
        />
      </TouchableOpacity>
    );
  };

  const SenderMessage = memo(({item, index}) => {
    return (
      <View
        style={[
          localStyles.senderContainer,
          {
            backgroundColor:
              item.type == 'sender' ? colors.subTextColor : colors.textColor,
            alignSelf: item.type == 'sender' ? 'flex-end' : 'flex-start',
            borderBottomLeftRadius:
              item.type == 'sender' ? moderateScale(16) : 0,
            borderBottomRightRadius:
              item.type !== 'sender' ? moderateScale(16) : 0,
          },
        ]}>
        <CText
          style={styles.flex}
          color={item.type == 'sender' ? colors.white : colors.textRevertColor}
          type="m16">
          {item.message}
        </CText>
        <CText
          color={
            item.type == 'sender' ? colors.grayScale3 : colors.subTextColor
          }
          align={item.type == 'sender' ? 'right' : 'left'}
          style={styles.mt10}
          type="r12">
          {item.time}
        </CText>
      </View>
    );
  });

  return (
    <CSafeAreaView>
      <View style={localStyles.headerStyle}>
        <View style={styles.rowStart}>
          <TouchableOpacity onPress={onPressBack}>
            {colors.dark ? (
              <BackDarkIcon width={iconScale} height={iconScale} />
            ) : (
              <BackLightIcon width={iconScale} height={iconScale} />
            )}
          </TouchableOpacity>
          <TouchableOpacity
            onPress={onPressProfile}
            style={localStyles.userPicStyle}>
            <Image source={item.img} style={localStyles.imageStyle} />
            <CText
              numberOfLines={1}
              align={'center'}
              style={styles.ml5}
              type={'B20'}>
              {item.name}
            </CText>
          </TouchableOpacity>
        </View>
        <RightIcon />
      </View>
      <KeyboardAvoidingView
        keyboardVerticalOffset={
          checkPlatform() === 'ios' ? moderateScale(50) : null
        }
        style={styles.flex}
        behavior={checkPlatform() === 'ios' ? 'padding' : null}>
        <View style={styles.flex}>
          <FlatList
            data={chatData}
            renderItem={({item, index}) => (
              <SenderMessage item={item} index={index} />
            )}
            keyExtractor={(item, index) => index.toString()}
            contentContainerStyle={styles.mh20}
          />
        </View>
        <View style={styles.rowCenter}>
          <TouchableOpacity style={localStyles.fileContainer}>
            <Ionicons
              name={'attach-outline'}
              size={moderateScale(26)}
              color={colors.textColor}
            />
          </TouchableOpacity>
          <CInput
            placeHolder={strings.message + '...'}
            keyBoardType={'default'}
            _value={addChat}
            autoCapitalize={'none'}
            toGetTextFieldValue={onchangeComment}
            inputContainerStyle={[
              {backgroundColor: colors.inputBg},
              localStyles.inputContainerStyle,
            ]}
          />
          <TouchableOpacity
            disabled={isDisable}
            style={[localStyles.sendBtn, {backgroundColor: colors.textColor}]}>
            <Feather
              name={'send'}
              size={moderateScale(24)}
              color={colors.dark ? colors.black : colors.primary}
            />
          </TouchableOpacity>
        </View>
      </KeyboardAvoidingView>
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  senderContainer: {
    ...styles.p15,
    ...styles.flex,
    borderTopLeftRadius: moderateScale(16),
    borderTopRightRadius: moderateScale(16),
    maxWidth: '80%',
    ...styles.mt10,
  },
  inputContainerStyle: {
    borderRadius: moderateScale(15),
    borderWidth: moderateScale(1),
    ...styles.ph15,
    ...styles.flexGrow1,
    height: moderateScale(48),
    width: screenWidth - moderateScale(160),
  },
  sendBtn: {
    height: moderateScale(48),
    width: moderateScale(48),
    borderRadius: moderateScale(16),
    ...styles.rowCenter,
    ...styles.ml10,
    ...styles.mr20,
  },
  headerStyle: {
    ...styles.rowSpaceBetween,
    ...styles.ph20,
    ...styles.pv15,
  },
  imageStyle: {
    width: moderateScale(40),
    height: moderateScale(40),
    borderRadius: moderateScale(20),
    ...styles.ml10,
  },
  fileContainer: {
    height: moderateScale(48),
    width: moderateScale(48),
    ...styles.rowCenter,
    ...styles.ml20,
    ...styles.mr10,
  },
  userPicStyle: {
    ...styles.rowCenter,
  },
});
