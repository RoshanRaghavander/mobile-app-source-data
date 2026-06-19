// Libraries Imports
import {StyleSheet, TouchableOpacity, View} from 'react-native';
import React, {useState} from 'react';
import {useSelector} from 'react-redux';
import OTPInputView from '@twotalltotems/react-native-otp-input';
import CountDown from 'react-native-countdown-component';

// Custom Imports
import CSafeAreaView from '../../components/common/CSafeAreaView';
import CHeader from '../../components/common/CHeader';
import CKeyBoardAvoidWrapper from '../../components/common/CKeyBoardAvoidWrapper';
import CText from '../../components/common/CText';
import strings from '../../i18n/strings';
import {styles} from '../../themes';
import {ACCESS_TOKEN, getHeight, moderateScale} from '../../common/constants';
import IncorrectPassword from '../../components/models/IncorrectPassword';
import {StackNav} from '../../navigation/NavigationKeys';
import {setAsyncStorageData} from '../../utils/helpers';
import typography from '../../themes/typography';

export default function OtpConfirmation({navigation}) {
  const colors = useSelector(state => state.theme.theme);
  const [otp, setOtp] = useState('');
  const [counterId, setCounterId] = useState('1');
  const [isTimeOver, setIsTimeOver] = useState(false);
  const [modalVisible, setModalVisible] = useState(false);

  const onPinChange = code => setOtp(code);

  const onFinishTimer = () => setIsTimeOver(true);

  const onPressResend = () => {
    setCounterId(counterId + '1');
    setIsTimeOver(false);
    setOtp('');
  };

  const onPressModalClose = () => setModalVisible(false);
  const onPressModalView = () => setModalVisible(true);

  const onNavigatePassword = async () => {
    await setAsyncStorageData(ACCESS_TOKEN, 'access_token');
    navigation.navigate(StackNav.CreateNewPassword);
  };

  return (
    <CSafeAreaView>
      <CHeader />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <CText type={'b20'} color={colors.textColor} style={styles.mt30}>
          {strings.oTPConfirmation}
        </CText>
        <CText
          type={'r14'}
          color={colors.subTextColor}
          style={localStyles.bottomDesc}>
          {strings.oTPConfirmationDesc}
        </CText>
        <OTPInputView
          pinCount={4}
          code={otp}
          onCodeChanged={onPinChange}
          autoFocusOnLoad={false}
          codeInputFieldStyle={[
            localStyles.pinInputStyle,
            {
              color: colors.textColor,
              backgroundColor: colors.backgroundColor,
              borderColor: colors.textColor,
              borderWidth:0,
              borderBottomWidth:1
            },
          ]}
          codeInputHighlightStyle={{
            borderColor: colors.primary,
          }}
          selectionColor={colors.primary}
          style={localStyles.inputStyle}
          secureTextEntry={true}
          onCodeFilled={onNavigatePassword}
        />
        <View style={styles.rowCenter}>
          {isTimeOver ? (
            <TouchableOpacity
              onPress={onPressResend}
              disabled={isTimeOver ? false : true}
              style={styles.p5}>
              <CText type={'m18'} color={colors.primary} align={'center'}>
                {strings.resendCode}
              </CText>
            </TouchableOpacity>
          ) : (
            <View style={styles.rowCenter}>
              <CText type={'m18'} align={'center'}>
                {strings.resendCodeIn}
              </CText>
              <CountDown
                id={counterId}
                until={10}
                onFinish={onFinishTimer}
                digitStyle={{backgroundColor: colors.backgroundColor}}
                digitTxtStyle={[
                  localStyles.digitStyle,
                  {color: colors.primary},
                ]}
                timeToShow={['S']}
                timeLabels={{m: null, s: null}}
              />
              <CText type={'m18'} align={'center'}>
                {strings.second}
              </CText>
            </View>
          )}
        </View>
      </CKeyBoardAvoidWrapper>
      <IncorrectPassword
        visible={modalVisible}
        onPressModalClose={onPressModalClose}
        isCountDown={true}
        title1={strings.ohNo}
        title2={strings.incorrectPassword}
        title1Desc={strings.ohNoDesc}
        title2Desc={strings.incorrectPasswordDesc}
        btnTitle1={'05:00'}
        btnTitle2={strings.close}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  bottomDesc: {
    ...styles.mt10,
    ...styles.mb50,
  },
  pinInputStyle: {
    height: getHeight(60),
    width: moderateScale(74),
    fontSize: moderateScale(26),
    fontFamily: typography.fontWeights.Bold.fontFamily,
    borderBottomWidth: moderateScale(1),
  },
  inputStyle: {
    height: getHeight(70),
    ...styles.mt50,
    ...styles.mb25,
  },
  btnStyle: {
    ...styles.m20,
  },
});
