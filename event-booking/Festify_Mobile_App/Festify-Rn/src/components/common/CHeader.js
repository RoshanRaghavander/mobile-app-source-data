import {StyleSheet, TouchableOpacity, View} from 'react-native';
import React from 'react';
import {useNavigation} from '@react-navigation/native';
import {useSelector} from 'react-redux';

// Custom Imports
import {styles} from '../../themes';
import CText from './CText';
import {moderateScale} from '../../common/constants';
import {BackDarkIcon, BackLightIcon} from '../../assets/svgs';

export default function CHeader(props) {
  const {
    title,
    onPressBack,
    rightIcon = false,
    leftIcon = false,
    color,
    Icon,
  } = props;
  const navigation = useNavigation();
  const colors = useSelector(state => state.theme.theme);
  const iconScale = moderateScale(24);
  const goBack = () => navigation.goBack();

  return (
    <View style={localStyles.container}>
      {leftIcon ? (
        leftIcon
      ) : (
        <TouchableOpacity onPress={onPressBack || goBack}>
          {Icon ? (
            Icon
          ) : colors.dark ? (
            <BackDarkIcon width={iconScale} height={iconScale} />
          ) : (
            <BackLightIcon width={iconScale} height={iconScale} />
          )}
        </TouchableOpacity>
      )}
      <CText
        numberOfLines={1}
        align={'center'}
        style={localStyles.titleText}
        type={'B20'}
        color={color}>
        {title}
      </CText>
      {!!rightIcon ? (
        rightIcon
      ) : (
        <View style={localStyles.rightContainer}></View>
      )}
    </View>
  );
}

const localStyles = StyleSheet.create({
  container: {
    ...styles.rowSpaceBetween,
    ...styles.ph20,
    ...styles.pv15,
  },
  titleText: {
    ...styles.ph20,
  },
  rightContainer: {
    height: moderateScale(24),
    width: moderateScale(24),
  },
});
