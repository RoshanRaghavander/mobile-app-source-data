// Libraries import
import React from 'react';
import {Modal, StyleSheet, View, TouchableWithoutFeedback} from 'react-native';
import {useSelector} from 'react-redux';

// Local import
import {moderateScale} from '../../common/constants';
import strings from '../../i18n/strings';
import {commonColor, styles} from '../../themes';
import CButton from '../common/CButton';
import CText from '../common/CText';

const SuccessModal = props => {
  const colors = useSelector(state => state.theme.theme);

  const {visible, onPressModalClose, onPressContinue, isRegister} = props;
  return (
    <Modal animationType="fade" transparent={true} visible={visible}>
      <TouchableWithoutFeedback onPress={onPressModalClose}>
        <View style={localStyles.modalMainContainer}>
          <View
            style={[
              localStyles.root,
              {backgroundColor: colors.backgroundColor},
            ]}>
            <CText type={'b20'} align={'center'} style={styles.mv25}>
              {strings.theAppWants}
              {!isRegister ? 'log in' : 'register'}
            </CText>
            <CText
              type={'r16'}
              color={colors.subTextColor}
              align={'center'}
              style={styles.mb15}>
              {strings.thisAllows}
            </CText>
            <View style={localStyles.btnContainer}>
              <CButton
                title={strings.cancel}
                textType={'b16'}
                color={colors.dark ? colors.white : colors.primary}
                containerStyle={[
                  localStyles.cancelBtnContainer,
                  {
                    borderColor: colors.textColor,
                  },
                ]}
                bgColor={colors.backgroundColor}
                onPress={onPressModalClose}
              />
              <CButton
                title={strings.continue}
                textType={'b16'}
                color={colors.black}
                containerStyle={localStyles.skipBtnContainer}
                onPress={onPressContinue}
              />
            </View>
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
    ...styles.center,
    backgroundColor: commonColor.modalBg,
  },
  btnContainer: {
    ...styles.mt20,
    ...styles.rowSpaceAround,
  },
  skipBtnContainer: {
    height: moderateScale(48),
    width: '45%',
  },
  cancelBtnContainer: {
    height: moderateScale(48),
    width: '45%',
    borderWidth: moderateScale(1),
  },
});

export default SuccessModal;
