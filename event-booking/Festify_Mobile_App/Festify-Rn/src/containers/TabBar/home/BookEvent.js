import {Image, StyleSheet, TouchableOpacity, View} from 'react-native';
import React, {useState} from 'react';
import {useSelector} from 'react-redux';

// Custom inports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import images from '../../../assets/images';
import CKeyBoardAvoidWrapper from '../../../components/common/CKeyBoardAvoidWrapper';
import {styles} from '../../../themes';
import {moderateScale} from '../../../common/constants';
import CText from '../../../components/common/CText';
import {TrashDarkIcon, TrashLightIcon} from '../../../assets/svgs';
import CButton from '../../../components/common/CButton';
import {StackNav} from '../../../navigation/NavigationKeys';

export default function BookEvent({navigation}) {
  const color = useSelector(state => state.theme.theme);
  const [festival1, setFestival1] = useState(1);
  const [festival2, setFestival2] = useState(2);
  const [festival3, setFestival3] = useState(3);

  const onPressMinFes1 = () => {
    if (festival1 === 1) {
      setFestival1(1);
    } else {
      setFestival1(festival1 - 1);
    }
  };
  const onPressMaxFes1 = () => {
    setFestival1(festival1 + 1);
  };

  const onPressMinFes2 = () => {
    if (festival2 === 1) {
      setFestival2(1);
    } else {
      setFestival2(festival2 - 1);
    }
  };
  const onPressMaxFes2 = () => {
    setFestival2(festival2 + 1);
  };

  const onPressMinFes3 = () => {
    if (festival3 === 1) {
      setFestival3(1);
    } else {
      setFestival3(festival3 - 1);
    }
  };
  const onPressMaxFes3 = () => {
    setFestival3(festival3 + 1);
  };

  const onpressBook = () => {
    navigation.navigate(StackNav.BookEventSummary);
  };

  const SeatsBooking = ({text, value, onPressMin, onPressMax}) => {
    return (
      <View
        style={[
          localStyles.mainBoxStyle,
          {borderColor: color.dark ? color.white : color.black},
        ]}>
        <CText type={'b14'} numberOfLines={1}>
          {text}
        </CText>
        <View style={localStyles.counterContainer}>
          <TouchableOpacity onPress={onPressMin}>
            <CText numberOfLines={1}>{'-'}</CText>
          </TouchableOpacity>
          <CText
            style={{width: moderateScale(50)}}
            type={'b16'}
            align={'center'}
            numberOfLines={1}>
            {value}
          </CText>
          <TouchableOpacity onPress={onPressMax}>
            <CText numberOfLines={1}>{'+'}</CText>
          </TouchableOpacity>
        </View>
        <TouchableOpacity>
          <CText> {color.dark ? <TrashDarkIcon /> : <TrashLightIcon />}</CText>
        </TouchableOpacity>
      </View>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.selectYourSeats} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <Image
          source={color.dark ? images.seatDark : images.seatLight}
          style={localStyles.imgStyle}
        />
        <View style={localStyles.mainContainerStyle}>
          <View
            style={[localStyles.roundStyle, {backgroundColor: color.primary}]}
          />
          <CText style={styles.ml10} type={'b12'} numberOfLines={1}>
            {strings.selected}
          </CText>
        </View>
        <View style={localStyles.mainContainerStyle}>
          <View style={[localStyles.mainContainerStyle, {width: '50%'}]}>
            <View
              style={[
                localStyles.roundStyle,
                {
                  borderColor: color.dark ? color.white : color.black,
                  borderWidth: moderateScale(1),
                },
              ]}
            />
            <CText style={styles.ml10} type={'b12'} numberOfLines={1}>
              {strings.avaiable}
            </CText>
          </View>
          <View style={localStyles.mainContainerStyle}>
            <View
              style={[
                localStyles.roundStyle,
                {backgroundColor: color.grayScale5},
              ]}
            />
            <CText style={styles.ml10} type={'b12'} numberOfLines={1}>
              {strings.soldout}
            </CText>
          </View>
        </View>
        <CText type={'b20'} numberOfLines={1}>
          {strings.seats}
        </CText>
        <SeatsBooking
          text={strings.festival1}
          value={festival1}
          onPressMin={onPressMinFes1}
          onPressMax={onPressMaxFes1}
        />
        <SeatsBooking
          text={strings.festival2}
          value={festival2}
          onPressMin={onPressMinFes2}
          onPressMax={onPressMaxFes2}
        />
        <SeatsBooking
          text={strings.festival3}
          value={festival3}
          onPressMin={onPressMinFes3}
          onPressMax={onPressMaxFes3}
        />
        <View
          style={[
            localStyles.subTotalStyle,
            {backgroundColor: color.dark ? color.white : color.black},
          ]}>
          <CText
            color={color.dark ? color.black : color.white}
            type={'r14'}
            numberOfLines={1}>
            {strings.subTotal}
          </CText>
          <CText
            color={color.dark ? color.black : color.white}
            type={'b16'}
            numberOfLines={1}>
            {strings.total}
          </CText>
        </View>
      </CKeyBoardAvoidWrapper>
      <CButton
        textType={'b20'}
        title={strings.book}
        containerStyle={localStyles.btnContainerStyle}
        bgColor={color.primary}
        onPress={onpressBook}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  imgStyle: {
    height: moderateScale(312),
    ...styles.selfCenter,
    resizeMode: 'contain',
    ...styles.mv30,
  },
  roundStyle: {
    width: moderateScale(10),
    height: moderateScale(10),
    borderRadius: moderateScale(5),
  },
  mainContainerStyle: {
    ...styles.flexRow,
    ...styles.itemsCenter,
    ...styles.mb20,
  },
  mainBoxStyle: {
    height: moderateScale(72),
    borderWidth: moderateScale(1),
    borderRadius: moderateScale(24),
    ...styles.rowSpaceBetween,
    ...styles.ph15,
    ...styles.mt15,
  },
  counterContainer: {
    ...styles.rowSpaceBetween,
    width: moderateScale(100),
  },
  subTotalStyle: {
    height: moderateScale(56),
    ...styles.rowSpaceBetween,
    borderRadius: moderateScale(16),
    ...styles.mt30,
    ...styles.mb20,
    ...styles.ph15,
  },
  btnContainerStyle: {
    borderRadius: moderateScale(16),
    height: moderateScale(76),
    bottom: moderateScale(-10),
  },
});
