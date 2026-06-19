import {Image, StyleSheet, TouchableOpacity, View} from 'react-native';
import React, {useState} from 'react';
import DateTimePickerModal from 'react-native-modal-datetime-picker';
import {useSelector} from 'react-redux';
import Feather from 'react-native-vector-icons/Feather';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import {
  CardDarkIcon,
  CardLightIcon,
  ScanDarkIcon,
  ScanLightIcon,
} from '../../../assets/svgs';
import CKeyBoardAvoidWrapper from '../../../components/common/CKeyBoardAvoidWrapper';
import {styles} from '../../../themes';
import images from '../../../assets/images';
import {moderateScale, screenWidth} from '../../../common/constants';
import CInput from '../../../components/common/CInput';
import CButton from '../../../components/common/CButton';
import {
  validateCardNumber,
  validateCvv,
  validateName,
} from '../../../utils/validators';
import {StackNav} from '../../../navigation/NavigationKeys';
import CText from '../../../components/common/CText';

export default function AddNewCard({navigation}) {
  const color = useSelector(state => state.theme.theme);
  const [name, setName] = useState();
  const [cardNumber, setCardNumber] = useState();
  const [cvv, setCvv] = useState();
  const [expiryDate, setExpiryDate] = useState('');
  const [expiryDateError, setExpiryDateError] = useState('');
  const [errorCardNumber, setErrorCardNumber] = useState();
  const [errorCVV, setErrorCVV] = useState();
  const [errorName, setErrorName] = useState();
  const [datePickerVisible, setDatePickerVisible] = useState(false);

  const onpressScan = () => {
    navigation.navigate(StackNav.AddNewCardAR);
  };

  const onPressSave = () => {
    navigation.navigate(StackNav.CardDetail);
  };

  const handleDateConfirm = date => {
    var expiryDate = date.toISOString().split('T')[0];
    const day = expiryDate.split('-')[2];
    const month = expiryDate.split('-')[1];
    const year = expiryDate.split('-')[0];
    setExpiryDate(day + '/' + month + '/' + year);
    setDatePickerVisible(false);
  };

  const hideDatePicker = () => setDatePickerVisible(false);

  const onChangeTextName = item => {
    const {msg} = validateName(item);
    setName(item);
    setErrorName(msg);
  };

  const onChangeTextNumber = item => {
    const {msg} = validateCardNumber(item);
    setCardNumber(item);
    setErrorCardNumber(msg);
  };

  const onChangeTextCVV = item => {
    const {msg} = validateCvv(item);
    setCvv(item);
    setErrorCVV(msg);
  };

  const onPressDate = () => setDatePickerVisible(true);

  const RightIcon = () => {
    return (
      <TouchableOpacity onPress={onpressScan}>
        {color.dark ? <ScanDarkIcon /> : <ScanLightIcon />}
      </TouchableOpacity>
    );
  };

  const InsideLeftIconNumber = () => {
    return (
      <TouchableOpacity onPress={onpressScan}>
        {color.dark ? <CardDarkIcon /> : <CardLightIcon />}
      </TouchableOpacity>
    );
  };

  const InsideLeftIcon = () => {
    return (
      <TouchableOpacity>
        <Feather
          name={'user'}
          color={color.dark ? color.white : color.black}
          size={moderateScale(22)}
        />
      </TouchableOpacity>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.addNewCard} rightIcon={<RightIcon />} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <Image
          source={color.dark ? images.visaCardDark1 : images.visaCardLight1}
          style={localStyles.imgStyle}
        />
        <CInput
          placeHolder={strings.nameonCard}
          label={strings.nameonCard}
          insideLeftIcon={InsideLeftIcon}
          inputContainerStyle={[
            localStyles.inputContainerStyle,
            {borderColor: color.dark ? color.white : color.black},
          ]}
          value={name}
          onChangeText={onChangeTextName}
          _errorText={errorName}
        />
        <CInput
          placeHolder={strings.numberCard}
          label={strings.numberCard}
          insideLeftIcon={InsideLeftIconNumber}
          inputContainerStyle={[
            localStyles.inputContainerStyle,
            {borderColor: color.dark ? color.white : color.black},
          ]}
          value={cardNumber}
          onChangeText={onChangeTextNumber}
          _maxLength={16}
          _errorText={errorCardNumber}
          keyBoardType={'number-pad'}
        />
        <View style={localStyles.topContainer}>
          <CInput
            placeHolder={strings.cvv}
            label={strings.cvv}
            inputContainerStyle={[
              localStyles.inputMainContainerStyle,
              {borderColor: color.dark ? color.white : color.black},
            ]}
            value={cvv}
            onChangeText={onChangeTextCVV}
            _maxLength={3}
            _errorText={errorCVV}
            keyBoardType={'number-pad'}
          />
          <View>
            <CText type={'b20'} style={styles.mt15}>
              {strings.hour}
            </CText>
            <TouchableOpacity
              style={[
                localStyles.dateContainer,
                {borderColor: color.dark ? color.white : color.black},
              ]}
              onPress={onPressDate}>
              <CText
                type={'r14'}
                style={styles.ml10}
                color={
                  !expiryDate
                    ? color.grayScale5
                    : color.dark
                    ? color.white
                    : color.black
                }>
                {expiryDate ? expiryDate : strings.expiredDate}
              </CText>
            </TouchableOpacity>
            <DateTimePickerModal
              isVisible={datePickerVisible}
              mode="date"
              onConfirm={handleDateConfirm}
              onCancel={hideDatePicker}
              date={new Date()}
              maximumDate={new Date()}
            />
          </View>
        </View>
      </CKeyBoardAvoidWrapper>
      <CButton
        textType={'b20'}
        title={strings.save}
        containerStyle={localStyles.btnContainerStyle}
        bgColor={color.primary}
        onPress={onPressSave}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  imgStyle: {
    width: screenWidth - moderateScale(40),
    height: moderateScale(200),
    borderRadius: moderateScale(24),
    ...styles.mv20,
  },
  inputContainerStyle: {
    ...styles.mt20,
    height: moderateScale(56),
    borderRadius: moderateScale(16),
  },
  inputMainContainerStyle: {
    height: moderateScale(56),
    borderRadius: moderateScale(16),
    width: moderateScale(170),
  },
  topContainer: {
    ...styles.flexRow,
    ...styles.justifyBetween,
  },
  btnContainerStyle: {
    borderRadius: moderateScale(16),
    height: moderateScale(76),
    bottom: moderateScale(-10),
  },
  dateContainer: {
    height: moderateScale(56),
    width: moderateScale(170),
    borderRadius: moderateScale(16),
    ...styles.flexRow,
    ...styles.itemsCenter,
    borderWidth: moderateScale(1),
    ...styles.ph10,
    ...styles.mb20,
    ...styles.mt10,
  },
});
