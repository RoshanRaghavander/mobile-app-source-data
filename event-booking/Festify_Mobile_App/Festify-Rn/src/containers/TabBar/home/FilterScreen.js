import {FlatList, StyleSheet, TouchableOpacity, View} from 'react-native';
import React, {useState} from 'react';
import DateTimePickerModal from 'react-native-modal-datetime-picker';
import {useSelector} from 'react-redux';

//custom import
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import {
  CalendarDarkIcon,
  CalendarLightIcon,
  ClockIcon,
  ClockLightIcon,
  GpsDarkIcon,
  GpsLightIcon,
  LocationDarkIcon,
  LocationLightIcon,
} from '../../../assets/svgs';
import {moderateScale, screenWidth} from '../../../common/constants';
import {styles} from '../../../themes';
import CKeyBoardAvoidWrapper from '../../../components/common/CKeyBoardAvoidWrapper';
import CInput from '../../../components/common/CInput';
import CText from '../../../components/common/CText';
import typography from '../../../themes/typography';
import SliderComponent from '../../../components/HomeComponent/SliderComponent';
import {categoryData} from '../../../api/constant';
import CButton from '../../../components/common/CButton';
import moment from 'moment';

export default function FilterScreen({navigation}) {
  const color = useSelector(state => state.theme.theme);
  const [location, setLocation] = useState();
  const [slider, setSliderData] = useState();
  const [datePickerVisible, setDatePickerVisible] = useState(false);
  const [dateOfBirth, setDateOfBirth] = useState('');
  const [isTimePickerVisible, setTimePickerVisibility] = useState(false);
  const [selectedTime, setSelectedTime] = useState();
  const [selectCategory, setSelectCategory] = useState();

  const onChangeTextLocation = item => {
    setLocation(item);
  };

  const onValuesChangeSlider = item => {
    setSliderData(item);
  };

  const handleDateConfirm = date => {
    var expiryDate = date.toISOString().split('T')[0];
    const day = expiryDate.split('-')[2];
    const month = expiryDate.split('-')[1];
    const year = expiryDate.split('-')[0];
    setDateOfBirth(day + '/' + month + '/' + year);
    setDatePickerVisible(false);
  };

  const handleTimeConfirm = time => {
    console.log(data);
    const data = moment(time).format('LT');
    setSelectedTime(data);
    hideTimePicker();
  };

  const hideTimePicker = () => {
    setTimePickerVisibility(false);
  };

  const hideDatePicker = () => setDatePickerVisible(false);

  const onPressCalender = () => setDatePickerVisible(true);

  const onpressClock = () => setTimePickerVisibility(true);

  const onPressApply = () => {
    navigation.goBack();
  };

  const onPressCategory = item => {
    setSelectCategory(item);
  };

  const InsideLeftIconLocation = () => {
    return color.dark ? <LocationDarkIcon /> : <LocationLightIcon />;
  };

  const InsideLeftIconDate = () => {
    return (
      <TouchableOpacity onPress={onPressCalender}>
        {color.dark ? <CalendarDarkIcon /> : <CalendarLightIcon />}
      </TouchableOpacity>
    );
  };

  const InsideLeftIconHour = () => {
    return (
      <TouchableOpacity onPress={onpressClock}>
        {color.dark ? (
          <ClockIcon height={moderateScale(20)} width={moderateScale(20)} />
        ) : (
          <ClockLightIcon />
        )}
      </TouchableOpacity>
    );
  };

  const renderItemCategory = ({item}) => {
    return (
      <TouchableOpacity
        style={[
          localStyles.categoryStyle,
          {
            borderColor:
              selectCategory === item
                ? color.orange
                : color.dark
                ? color.white
                : color.black,
          },
        ]}
        onPress={() => onPressCategory(item)}>
        <CText color={color.grayScale5} type={'r14'} numberOfLines={1}>
          {item}
        </CText>
      </TouchableOpacity>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.filter} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <View style={localStyles.mainContainerStyle}>
          <CInput
            label={strings.location}
            placeHolder={strings.locationPlaceHolder}
            inputContainerStyle={[
              localStyles.textInputStyle,
              {borderColor: color.dark ? color.white : color.black},
            ]}
            labelTextStyle={localStyles.inputLableStyle}
            insideLeftIcon={InsideLeftIconLocation}
            value={location}
            onChangeText={onChangeTextLocation}
            keyboardType={'default'}
          />
          <TouchableOpacity
            style={[
              localStyles.likeBtnStyle,
              {backgroundColor: color.dark ? color.white : color.black},
            ]}>
            {color.dark ? <GpsDarkIcon /> : <GpsLightIcon />}
          </TouchableOpacity>
        </View>
        <CText type={'b20'} style={styles.mt30}>
          {strings.date}
        </CText>
        <TouchableOpacity
          style={[
            localStyles.dateContainer,
            {borderColor: color.dark ? color.white : color.black},
          ]}
          onPress={onPressCalender}>
          <InsideLeftIconDate />
          <CText
            type={'r14'}
            style={styles.ml10}
            color={
              !dateOfBirth
                ? color.grayScale5
                : color.dark
                ? color.white
                : color.black
            }>
            {dateOfBirth ? dateOfBirth : strings.datePlaceHolder}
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
        <CText type={'b20'} style={styles.mt30}>
          {strings.hour}
        </CText>
        <TouchableOpacity
          style={[
            localStyles.dateContainer,
            {borderColor: color.dark ? color.white : color.black},
          ]}
          onPress={onpressClock}>
          <InsideLeftIconHour />
          <CText
            type={'r14'}
            style={styles.ml10}
            color={
              !selectedTime
                ? color.grayScale5
                : color.dark
                ? color.white
                : color.black
            }>
            {selectedTime ? selectedTime : strings.hourPlaceHolder}
          </CText>
        </TouchableOpacity>
        <DateTimePickerModal
          isVisible={isTimePickerVisible}
          mode="time"
          onConfirm={handleTimeConfirm}
          onCancel={hideTimePicker}
          is24Hour={true}
        />
        <SliderComponent
          maxValue={100}
          onValuesChange={onValuesChangeSlider}
          title={strings.distance}
        />
        <View style={styles.rowSpaceBetween}>
          <CText type={'b14'}>{0}</CText>
          <CText type={'b14'}>{100}</CText>
        </View>
        <CText type={'b20'} style={[styles.mv30]} numberOfLines={1}>
          {strings.category}
        </CText>
        <FlatList
          data={categoryData}
          renderItem={renderItemCategory}
          numColumns={2}
          key={2}
          showsVerticalScrollIndicator={false}
          pagingEnabled
          keyExtractor={(item, index) => index.toString()}
        />
      </CKeyBoardAvoidWrapper>
      <CButton
        textType={'b20'}
        title={strings.apply}
        onPress={onPressApply}
        containerStyle={localStyles.btnContainerStyle}
        bgColor={color.primary}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  textInputStyle: {
    width: screenWidth - 110,
    height: moderateScale(56),
    borderRadius: moderateScale(16),
    ...styles.mt30,
  },
  likeBtnStyle: {
    width: moderateScale(56),
    height: moderateScale(56),
    borderRadius: moderateScale(16),
    ...styles.center,
    ...styles.ml20,
    ...styles.selfEnd,
    ...styles.mb10,
  },
  mainContainerStyle: {
    ...styles.rowSpaceBetween,
    ...styles.mt30,
  },
  inputLableStyle: {
    ...typography.fontSizes.f20,
  },
  categoryStyle: {
    height: moderateScale(40),
    borderWidth: 1,
    ...styles.ph20,
    borderRadius: moderateScale(16),
    ...styles.center,
    ...styles.mr20,
    ...styles.mv15,
  },
  btnContainerStyle: {
    borderRadius: moderateScale(16),
    height: moderateScale(76),
    bottom: moderateScale(-10),
  },
  dateContainer: {
    height: moderateScale(56),
    borderRadius: moderateScale(16),
    ...styles.flexRow,
    ...styles.itemsCenter,
    borderWidth: moderateScale(1),
    ...styles.ph10,
    ...styles.mb20,
    ...styles.mt30,
  },
});
