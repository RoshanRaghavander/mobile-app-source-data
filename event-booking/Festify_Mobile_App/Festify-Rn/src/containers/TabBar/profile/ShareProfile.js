import {Image, StyleSheet, Text, View} from 'react-native';
import React from 'react';
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import images from '../../../assets/images';
import { moderateScale } from '../../../common/constants';
import {commonColor, styles} from '../../../themes';
import { useSelector } from 'react-redux';
import CText from '../../../components/common/CText';


export default function ShareProfile() {
  const colors = useSelector(state => state.theme.theme);

  return (
    <CSafeAreaView>
      <CHeader title={strings.shareProfile} />
      <View style={localStyles.innerMainContainer}>

      <Image
          source={images.qRCode}
          style={[
            localStyles.qrIconStyle,
            {
              tintColor: colors.textColor,
            },
          ]}
        />
        <CText align={'center'}>{'Send code to your friend to make friends'}</CText>
      </View>
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  qrIconStyle: {
    width: moderateScale(240),
    height: moderateScale(240),
    ...styles.selfCenter,
    ...styles.mv20,
    resizeMode: 'contain',
  },
  innerMainContainer: {
    ...styles.flex,
    justifyContent:'center',
  }
});
