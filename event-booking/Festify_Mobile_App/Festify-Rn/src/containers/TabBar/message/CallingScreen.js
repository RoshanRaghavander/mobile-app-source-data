import {Image, StyleSheet, TouchableOpacity, View} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';
import Ionicons from 'react-native-vector-icons/Ionicons';

// Custom Imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import CText from '../../../components/common/CText';
import {styles} from '../../../themes';
import {moderateScale} from '../../../common/constants';
import strings from '../../../i18n/strings';

export default function CallingScreen({navigation, route}) {
  const {item} = route.params;
  const colors = useSelector(state => state.theme.theme);

  const goBack = () => navigation.goBack();

  const RenderIcon = ({
    bgColor = colors.textColor,
    icon,
    iconColor = colors.textRevertColor,
    onPress,
  }) => {
    return (
      <TouchableOpacity
        onPress={onPress}
        style={[localStyles.btnContainer, {backgroundColor: bgColor}]}>
        <Ionicons name={icon} size={moderateScale(26)} color={iconColor} />
      </TouchableOpacity>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader />
      <View style={styles.flex}>
        <Image source={item.img} style={localStyles.imageStyle} />
        <CText numberOfLines={1} align={'center'} type={'B20'}>
          {item.name}
        </CText>
        <CText
          numberOfLines={1}
          align={'center'}
          type={'B16'}
          style={styles.mt10}
          color={colors.subTextColor}>
          {strings.ringing}
        </CText>
      </View>
      <View
        style={[
          localStyles.bottomContainer,
          {
            backgroundColor: colors.textColor,
          },
        ]}>
        <RenderIcon icon={'videocam'} />
        <RenderIcon icon={'mic'} />
        <RenderIcon icon={'camera-reverse'} />
        <RenderIcon
          icon={'call'}
          bgColor={colors.redColor}
          iconColor={colors.textColor}
          onPress={goBack}
        />
      </View>
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  imageStyle: {
    width: moderateScale(80),
    height: moderateScale(80),
    borderRadius: moderateScale(40),
    ...styles.selfCenter,
    ...styles.mv20,
  },
  bottomContainer: {
    ...styles.rowSpaceBetween,
    ...styles.mh20,
    ...styles.mb50,
    ...styles.p10,
    borderRadius: moderateScale(16),
  },
  btnContainer: {
    ...styles.p10,
    borderRadius: moderateScale(16),
  },
});
