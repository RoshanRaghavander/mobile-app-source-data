import {Image, StyleSheet, View} from 'react-native';
import React, {useState} from 'react';
import ImagePicker from 'react-native-image-crop-picker';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import CText from '../../../components/common/CText';
import {styles} from '../../../themes';
import images from '../../../assets/images';
import {getHeight, moderateScale, screenWidth} from '../../../common/constants';
import CButton from '../../../components/common/CButton';
import {StackNav} from '../../../navigation/NavigationKeys';
import {useSelector} from 'react-redux';

export default function AddNewCardAR({navigation}) {
  const color = useSelector(state => state.theme.theme);
  const [selectImage, setSelectImage] = useState();

  const onPressCamera = () => {
    ImagePicker.openCamera({
      mediaType: 'photo',
      includeBase64: true,
    }).then(image => {
      navigation.navigate(StackNav.AddNewCard);
      setSelectImage(image.path);
    });
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.addNewCard} />
      <View style={styles.ph20}>
        <CText type={'b18'} align={'center'} style={styles.mv40}>
          {strings.ShowTheFrontOfTheCard}
        </CText>
        <Image
          source={selectImage ? {uri: selectImage} : images.cardScan}
          style={localStyles.imgContainer}
        />
        <CButton
          title={strings.openCamera}
          containerStyle={localStyles.btnContainerStyle}
          bgColor={color.dark ? color.white : color.black}
          textType={'b16'}
          onPress={onPressCamera}
        />
      </View>
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  imgContainer: {
    width: screenWidth - moderateScale(40),
    height: getHeight(570),
    borderRadius: moderateScale(48),
  },
  btnContainerStyle: {
    width: moderateScale(170),
    height: moderateScale(40),
    ...styles.selfCenter,
    ...styles.mv20,
  },
});
