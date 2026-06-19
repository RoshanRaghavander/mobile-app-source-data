import {
  ImageBackground,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';
import {useNavigation} from '@react-navigation/native';

//custom import
import {moderateScale} from '../../common/constants';
import {styles} from '../../themes';
import CText from '../common/CText';
import {StackNav} from '../../navigation/NavigationKeys';

export default function EventListComponent({item}) {
  const navigation = useNavigation();
  const color = useSelector(state => state.theme.theme);

  const onPressEvent = () => {
    navigation.navigate(StackNav.EventDetail);
  };

  return (
    <TouchableOpacity
      style={localStyles.mainContentStyle}
      onPress={onPressEvent}>
      <ImageBackground
        source={item.img}
        style={localStyles.trendingImgStyle}
        imageStyle={{borderRadius: moderateScale(32)}}>
        <CText type={'b14'} color={color.white} numberOfLines={1}>
          {item.month}
        </CText>
        <CText type={'b18'} color={color.white} numberOfLines={1}>
          {item.date}
        </CText>
      </ImageBackground>
      <View style={{width: '50%'}}>
        <CText type={'b18'} numberOfLines={2}>
          {item.title}
        </CText>
        <View style={localStyles.iconStyle}>
          <CText
            type={'r12'}
            numberOfLines={1}
            color={color.dark ? color.white : color.grayScale5}>
            {item.time}
          </CText>
          <CText
            type={'r12'}
            numberOfLines={1}
            style={styles.ml30}
            color={color.dark ? color.white : color.grayScale5}>
            {item.location}
          </CText>
        </View>
      </View>
    </TouchableOpacity>
  );
}

const localStyles = StyleSheet.create({
  trendingImgStyle: {
    width: moderateScale(104),
    height: moderateScale(104),
    ...styles.center,
    ...styles.mr15,
  },
  mainContentStyle: {
    ...styles.flexRow,
    ...styles.mb15,
  },
  iconStyle: {
    ...styles.flexRow,
    ...styles.itemsCenter,
    ...styles.mt10,
  },
});
