// Libraries Imports
import {StyleSheet, TextInput, TouchableOpacity, View} from 'react-native';
import React, {useState} from 'react';
import {useSelector} from 'react-redux';
import {Dropdown} from 'react-native-element-dropdown';

// Custom Imports
import CSafeAreaView from '../../components/common/CSafeAreaView';
import CHeader from '../../components/common/CHeader';
import strings from '../../i18n/strings';
import CText from '../../components/common/CText';
import {commonColor, styles} from '../../themes';
import {getHeight, moderateScale} from '../../common/constants';
import CKeyBoardAvoidWrapper from '../../components/common/CKeyBoardAvoidWrapper';
import {countryCodeData} from '../../api/constant';
import {
  GoogleLightIcon,
  AppleDarkIcon,
  AppleLightIcon,
  CloseDarkIcon,
  CloseLightIcon,
  FbDarkIcon,
  FbLightIcon,
  GoogleDarkIcon,
} from '../../assets/svgs';
import CButton from '../../components/common/CButton';
import SuccessModal from '../../components/models/SuccessModal';
import {StackNav} from '../../navigation/NavigationKeys';
import typography from '../../themes/typography';

export default function Register({navigation, route}) {
  const isRegister = route.params?.isRegister;
  const colors = useSelector(state => state.theme.theme);
  const iconScale = moderateScale(24);

  const [value, setValue] = useState('+91');
  const [phoneNumber, setPhoneNumber] = useState('');
  const [modalVisible, setModalVisible] = useState(false);

  const onChangePhoneNumber = text => setPhoneNumber(text);

  const onChangeCountryCode = item => setValue(item.value);

  const onPressClose = () => setPhoneNumber('');

  const onPressContinue = () => setModalVisible(true);

  const onPressModalClose = () => setModalVisible(false);

  const onPressModalContinue = async () => {
    setModalVisible(false);
    navigation.navigate(StackNav.EnterPassword);
  };

  const BottomSocialIcons = ({IconDark, IconLight,onPress}) => (
    <TouchableOpacity
      style={[
        localStyles.socialContainer,
        {
          borderColor: colors.textColor,
        },
      ]}
      onPress={onPress}
      >
      {colors.dark ? (
        <IconDark width={iconScale} height={iconScale} />
      ) : (
        <IconLight width={iconScale} height={iconScale} />
      )}
    </TouchableOpacity>
  );

  return (
    <CSafeAreaView>
      <CHeader title={isRegister ? strings.signUp : strings.signIn} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <CText
          type={'b20'}
          color={colors.textColor}
          style={localStyles.welcomeText}>
          {strings.enterYourPhoneNumber}
        </CText>
        <CText type={'r14'} color={colors.subTextColor} style={styles.mt10}>
          {strings.enterYourPhoneNumberDesc}
        </CText>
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
              fontFamily:typography.fontWeights.Bold.fontFamily,
            }}
            itemContainerStyle={{
              backgroundColor: colors.inputBg,
            }}
            activeColor={colors.inputBg}
            itemTextStyle={{
              color: colors.textColor,
              fontSize: moderateScale(16),
              fontFamily:typography.fontWeights.Regular.fontFamily,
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
          {phoneNumber && (
            <TouchableOpacity
              onPress={onPressClose}
              style={localStyles.closeContainer}>
              {colors.dark ? (
                <CloseDarkIcon width={iconScale} height={iconScale} />
              ) : (
                <CloseLightIcon width={iconScale} height={iconScale} />
              )}
            </TouchableOpacity>
          )}
        </View>
        <CButton
          title={strings.continue}
          containerStyle={[
            localStyles.btnStyle,
            phoneNumber.length !== 10 && {
              opacity: 0.3,
            },
          ]}
          onPress={onPressContinue}
          disabled={phoneNumber.length != 10}
        />
      </CKeyBoardAvoidWrapper>
      <View style={localStyles.divider}>
        <View style={localStyles.orContainer} />
        <CText type={'r14'} style={styles.mh10} color={colors.subTextColor}>
          {strings.orContinueWith}
        </CText>
        <View style={localStyles.orContainer} />
      </View>
      <View style={localStyles.bottomIconContainer}>
        <BottomSocialIcons
          IconDark={AppleDarkIcon}
          IconLight={AppleLightIcon}
          onPress={onPressModalContinue}
        />
        <BottomSocialIcons IconDark={FbDarkIcon} IconLight={FbLightIcon}  onPress={onPressModalContinue} />
        <BottomSocialIcons
          IconDark={GoogleDarkIcon}
          IconLight={GoogleLightIcon}
          onPress={onPressModalContinue}
        />
      </View>
      <SuccessModal
        visible={modalVisible}
        onPressModalClose={onPressModalClose}
        onPressContinue={onPressModalContinue}
        isRegister={isRegister}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  welcomeText: {
    ...styles.mt20,
  },
  dropdownStyle: {
    width: '25%',
    height: getHeight(60),
    ...styles.ph15,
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
    width: '65%',
    height: getHeight(60),
    ...styles.ph5,
    fontSize: moderateScale(18),
    fontFamily: typography.fontWeights.Bold.fontFamily,
  },
  closeContainer: {
    width: '10%',
    height: getHeight(60),
    ...styles.center,
  },
  btnStyle: {
    ...styles.mt40,
  },
  orContainer: {
    height: getHeight(1),
    width: '30%',
    backgroundColor: commonColor.primary,
  },
  divider: {
    ...styles.rowCenter,
    ...styles.m20,
  },
  socialContainer: {
    height: moderateScale(50),
    width: moderateScale(50),
    borderRadius: moderateScale(16),
    ...styles.center,
    borderWidth: moderateScale(1),
  },
  bottomIconContainer: {
    ...styles.rowCenter,
    ...styles.mb20,
    gap: moderateScale(15),
  },
});
