// Libraries Imports
import {StyleSheet} from 'react-native';
import React, {useEffect, useState} from 'react';
import {useSelector} from 'react-redux';
import OTPInputView from '@twotalltotems/react-native-otp-input';

// Custom Imports
import CSafeAreaView from '../../components/common/CSafeAreaView';
import CHeader from '../../components/common/CHeader';
import CKeyBoardAvoidWrapper from '../../components/common/CKeyBoardAvoidWrapper';
import CText from '../../components/common/CText';
import strings from '../../i18n/strings';
import {styles} from '../../themes';
import {getHeight, moderateScale} from '../../common/constants';
import CButton from '../../components/common/CButton';
import IncorrectPassword from '../../components/models/IncorrectPassword';
import {StackNav} from '../../navigation/NavigationKeys';
import typography from '../../themes/typography';

export default function ForgotPassword({navigation}) {
  const colors = useSelector(state => state.theme.theme);
  const [modalVisible, setModalVisible] = useState(false);
  const [password, setPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [btnDisable, setBtnDisable] = useState(true);

  useEffect(() => {
    if (password.length === 6 && confirmPassword.length === 6) {
      setBtnDisable(false);
    } else {
      setBtnDisable(true);
    }
  }, [password, confirmPassword]);

  const onPressModalClose = () => setModalVisible(false);
  const onPressModalView = () => setModalVisible(true);

  const onPressContinue = () => {
    // For modal incorrect password
    // onPressModalView();

    // For success
    navigation.navigate(StackNav.TabBar);
  };

  const onChangePassword = code => setPassword(code);
  const onChangeConfirmPassword = code => setConfirmPassword(code);

  return (
    <CSafeAreaView>
      <CHeader title={strings.newPassword} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <CText type={'b20'} color={colors.textColor} style={styles.mt40}>
          {strings.enterPassword}
        </CText>
        <OTPInputView
          pinCount={6}
          code={password}
          onCodeChanged={onChangePassword}
          autoFocusOnLoad={false}
          codeInputFieldStyle={[
            localStyles.pinInputStyle,
            {
              color: colors.textColor,
              backgroundColor: colors.backgroundColor,
              borderColor: colors.backgroundColor,
              borderBottomColor: colors.primary,
            },
          ]}
          codeInputHighlightStyle={{
            borderBottomColor: colors.primary,
          }}
          selectionColor={colors.primary}
          style={localStyles.inputStyle}
          secureTextEntry={true}
        />
        <CText type={'b20'} color={colors.textColor} style={styles.mt40}>
          {strings.confirmPassword}
        </CText>
        <OTPInputView
          pinCount={6}
          code={confirmPassword}
          onCodeChanged={onChangeConfirmPassword}
          autoFocusOnLoad={false}
          codeInputFieldStyle={[
            localStyles.pinInputStyle,
            {
              color: colors.textColor,
              backgroundColor: colors.backgroundColor,
              borderColor: colors.backgroundColor,
              borderBottomColor: colors.primary,
            },
          ]}
          codeInputHighlightStyle={{
            borderBottomColor: colors.primary,
          }}
          selectionColor={colors.primary}
          style={localStyles.inputStyle}
          secureTextEntry={true}
        />
      </CKeyBoardAvoidWrapper>
      <CButton
        title={strings.continue}
        containerStyle={[
          localStyles.btnStyle,
          btnDisable && {
            opacity: 0.3,
          },
        ]}
        onPress={onPressContinue}
        disabled={btnDisable}
      />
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
  pinInputStyle: {
    height: getHeight(60),
    width: moderateScale(45),
    fontSize: moderateScale(26),
    fontFamily: typography.fontWeights.Bold.fontFamily,
    borderBottomWidth: moderateScale(1),
  },
  inputStyle: {
    height: getHeight(70),
    ...styles.mt20,
    ...styles.mb25,
  },
  btnStyle: {
    ...styles.m20,
  },
});
