// Libraries import
import React from 'react';
import {Modal, StyleSheet, View, TouchableWithoutFeedback} from 'react-native';
import {useSelector} from 'react-redux';

// Local import
import {moderateScale} from '../../common/constants';
import {commonColor, styles} from '../../themes';
import CButton from '../common/CButton';
import CText from '../common/CText';

const IncorrectPassword = props => {
  const colors = useSelector(state => state.theme.theme);

  const {
    visible,
    onPressModalClose,
    isCountDown,
    title1,
    title2,
    title1Desc,
    title2Desc,
    onPress1 = onPressModalClose,
    onPress2 = onPressModalClose,
    btnTitle1,
    btnTitle2,
  } = props;
  return (
    <Modal animationType="fade" transparent={true} visible={visible}>
      <TouchableWithoutFeedback onPress={onPressModalClose}>
        <View style={localStyles.modalMainContainer}>
          <View
            style={[
              localStyles.root,
              {backgroundColor: colors.backgroundColor},
            ]}>
            <CText type={'b24'} align={'center'} style={styles.mv25}>
              {isCountDown ? title1 : title2}
            </CText>
            <CText
              type={'r16'}
              color={colors.subTextColor}
              align={'center'}
              style={styles.mb15}>
              {isCountDown ? title1Desc : title2Desc}
            </CText>
            <CButton
              title={isCountDown ? btnTitle1 : btnTitle2}
              textType={'b16'}
              color={colors.black}
              containerStyle={localStyles.skipBtnContainer}
              onPress={isCountDown ? onPress1 : onPress2}
            />
          </View>
        </View>
      </TouchableWithoutFeedback>
    </Modal>
  );
};

const localStyles = StyleSheet.create({
  root: {
    ...styles.p30,
    ...styles.m25,
    borderRadius: moderateScale(16),
    borderWidth: moderateScale(1),
    borderColor: commonColor.primary,
  },
  modalMainContainer: {
    ...styles.flex,
    ...styles.justifyCenter,
    backgroundColor: commonColor.modalBg,
  },
  skipBtnContainer: {
    height: moderateScale(48),
    ...styles.mt20,
    ...styles.selfCenter,
    width: '90%',
  },
  cancelBtnContainer: {
    width: '45%',
    borderWidth: moderateScale(1),
  },
});

export default IncorrectPassword;
