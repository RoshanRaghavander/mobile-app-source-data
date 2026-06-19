import {
  Image,
  StyleSheet,
  TextInput,
  TouchableOpacity,
  View,
} from 'react-native';
import React, {useState} from 'react';
import {useSelector} from 'react-redux';
import {Dropdown} from 'react-native-element-dropdown';
import Feather from 'react-native-vector-icons/Feather';

// Custom Imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import {
  FriendsKnowDarkIcon,
  FriendsKnowLightIcon,
  PhoneBookDarkIcon,
  PhoneBookLightIcon,
  QrDarkIcon,
  QrLightIcon,
} from '../../../assets/svgs';
import {getHeight, moderateScale} from '../../../common/constants';
import images from '../../../assets/images';
import {commonColor, styles} from '../../../themes';
import CText from '../../../components/common/CText';
import {countryCodeData} from '../../../api/constant';
import CKeyBoardAvoidWrapper from '../../../components/common/CKeyBoardAvoidWrapper';
import {StackNav} from '../../../navigation/NavigationKeys';
import typography from '../../../themes/typography';

export default function AddFriendScreen({navigation}) {
  const colors = useSelector(state => state.theme.theme);
  const iconScale = moderateScale(26);

  const [value, setValue] = useState('+91');
  const [phoneNumber, setPhoneNumber] = useState('');

  const onChangePhoneNumber = text => setPhoneNumber(text);

  const onChangeCountryCode = item => setValue(item.value);

  const scanrQrCode = () => navigation.navigate(StackNav.ScanQr);

  const RightIcon = () => {
    return (
      <TouchableOpacity onPress={scanrQrCode}>
        {colors.dark ? (
          <QrDarkIcon height={iconScale} width={iconScale} />
        ) : (
          <QrLightIcon height={iconScale} width={iconScale} />
        )}
      </TouchableOpacity>
    );
  };

  const RenderBottomIcon = ({DarkIcon, LightIcon, title}) => {
    return (
      <TouchableOpacity
        style={[
          localStyles.bottomIconContainer,
          {
            borderColor: colors.textColor,
          },
        ]}>
        {colors.dark ? (
          <DarkIcon height={iconScale} width={iconScale} />
        ) : (
          <LightIcon height={iconScale} width={iconScale} />
        )}
        <CText type={'b16'}>{title}</CText>
        <View />
      </TouchableOpacity>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.addFriend} rightIcon={<RightIcon />} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.mh20}>
        <Image
          source={images.qRCode}
          style={[
            localStyles.qrIconStyle,
            {
              tintColor: colors.textColor,
            },
          ]}
        />
        <CText type={'r14'} align={'center'}>
          {strings.qeDesc}
        </CText>
        <View style={localStyles.inputContainer}>
          <View style={localStyles.outerContainer}>
            <Dropdown
              data={countryCodeData}
              maxHeight={300}
              labelField="label"
              valueField="value"
              placeholder={'Select item'}
              value={value}
              onChange={onChangeCountryCode}
              selectedTextStyle={{
                color: colors.textColor,
                fontSize: moderateScale(18),
                fontFamily: typography.fontWeights.Bold.fontFamily,
              }}
              itemContainerStyle={{
                backgroundColor: colors.inputBg,
              }}
              activeColor={colors.inputBg}
              itemTextStyle={{
                color: colors.textColor,
                fontSize: moderateScale(16),
                fontFamily: typography.fontWeights.Regular.fontFamily,
              }}
              style={[
                localStyles.dropdownStyle,
                {
                  backgroundColor: colors.backgroundColor,
                  color: colors.white,
                },
              ]}
              placeholderStyle={{color: colors.grayScale5}}
            />
            <TextInput
              style={[
                localStyles.textInputStyle,
                {
                  backgroundColor: colors.backgroundColor,
                  color: colors.textColor,
                },
              ]}
              placeholder={strings.phoneNumber}
              placeholderTextColor={colors.placeHolderColor}
              keyboardType={'number-pad'}
              maxLength={10}
              value={phoneNumber}
              onChangeText={onChangePhoneNumber}
            />
          </View>
          <TouchableOpacity
            style={[
              localStyles.rightBtnContainer,
              {
                backgroundColor: colors.textColor,
              },
            ]}>
            <Feather
              name={'arrow-up-right'}
              size={moderateScale(26)}
              color={colors.textRevertColor}
              style={localStyles.closeContainer}
            />
          </TouchableOpacity>
        </View>
        <RenderBottomIcon
          DarkIcon={PhoneBookDarkIcon}
          LightIcon={PhoneBookLightIcon}
          title={strings.phonebook}
        />
        <RenderBottomIcon
          DarkIcon={FriendsKnowDarkIcon}
          LightIcon={FriendsKnowLightIcon}
          title={strings.friendsMayKnow}
        />
      </CKeyBoardAvoidWrapper>
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  qrIconStyle: {
    width: moderateScale(240),
    height: moderateScale(240),
    ...styles.selfCenter,
    ...styles.mv20,
    resizeMode: 'contain',
  },
  dropdownStyle: {
    width: '25%',
    height: getHeight(60),
    ...styles.ph5,
  },
  inputContainer: {
    ...styles.rowSpaceBetween,
    ...styles.mt30,
  },
  outerContainer: {
    ...styles.flexRow,
    ...styles.mt20,
    ...styles.mb40,
    ...styles.pb5,
    borderBottomWidth: moderateScale(1),
    borderBottomColor: commonColor.primary,
  },
  textInputStyle: {
    width: '55%',
    height: getHeight(60),
    ...styles.ph5,
    fontSize: moderateScale(18),
    fontFamily: typography.fontWeights.Bold.fontFamily,
  },
  rightBtnContainer: {
    height: moderateScale(48),
    width: moderateScale(48),
    borderRadius: moderateScale(16),
    ...styles.center,
  },
  bottomIconContainer: {
    height: moderateScale(48),
    borderRadius: moderateScale(16),
    ...styles.rowSpaceBetween,
    ...styles.ph20,
    ...styles.mv15,
    borderWidth: moderateScale(1),
  },
});
