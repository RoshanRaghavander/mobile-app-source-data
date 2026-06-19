import {ImageBackground, StyleSheet} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';

// Custom Imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import images from '../../../assets/images';
import {moderateScale} from '../../../common/constants';
import {styles} from '../../../themes';
import CKeyBoardAvoidWrapper from '../../../components/common/CKeyBoardAvoidWrapper';
import {
  CallDarkIcon,
  EditIcon,
  ProfileDarkIcon,
  ProfileLightIcon,
} from '../../../assets/svgs';
import CInput from '../../../components/common/CInput';
import CButton from '../../../components/common/CButton';

export default function EditProfile({navigation}) {
  const colors = useSelector(state => state.theme.theme);
  const iconScale = moderateScale(24);
  const [phoneNumber, setPhoneNumber] = React.useState('');
  const [name, setName] = React.useState('');

  const onChangeNumber = val => setPhoneNumber(val);
  const onChangeName = val => setName(val);

  const onPressSvaeChanges = () => navigation.goBack();

  const PhoneNumberIcon = () => {
    return colors.dark ? (
      <CallDarkIcon width={iconScale} height={iconScale} />
    ) : (
      <CallDarkIcon width={iconScale} height={iconScale} />
    );
  };

  const NameIcon = () => {
    return colors.dark ? (
      <ProfileDarkIcon width={iconScale} height={iconScale} />
    ) : (
      <ProfileLightIcon width={iconScale} height={iconScale} />
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.editProfile} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <ImageBackground
          source={images.userPic}
          style={localStyles.userPicStyle}>
          <EditIcon width={iconScale} height={iconScale} />
        </ImageBackground>

        <CInput
          label={strings.yourPhoneNumber}
          placeholder={strings.enterYourPhoneNumber}
          labelStyle={styles.mb20}
          inputContainerStyle={[
            localStyles.inputContainerStyle,
            {
              borderColor: colors.textColor,
            },
          ]}
          inputBoxStyle={styles.ph10}
          value={phoneNumber}
          toGetTextFieldValue={onChangeNumber}
          insideLeftIcon={PhoneNumberIcon}
          keyBoardType={'number-pad'}
          maxLength={10}
        />
        <CInput
          label={strings.name}
          placeholder={strings.enterYourName}
          labelStyle={styles.mb20}
          inputContainerStyle={[
            localStyles.inputContainerStyle,
            {
              borderColor: colors.textColor,
            },
          ]}
          inputBoxStyle={styles.ph10}
          value={name}
          toGetTextFieldValue={onChangeName}
          insideLeftIcon={NameIcon}
        />
      </CKeyBoardAvoidWrapper>
      <CButton
        textType={'b20'}
        title={strings.saveChanges}
        onPress={onPressSvaeChanges}
        containerStyle={localStyles.btnContainerStyle}
        bgColor={colors.primary}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  userPicStyle: {
    height: moderateScale(104),
    width: moderateScale(104),
    borderRadius: moderateScale(24),
    ...styles.selfCenter,
    ...styles.justifyEnd,
    ...styles.itemsEnd,
    ...styles.mv30,
    resizeMode: 'cover',
  },
  inputContainerStyle: {
    height: moderateScale(50),
    ...styles.mv10,
    ...styles.ph10,
    borderRadius: moderateScale(16),
  },
  btnContainerStyle: {
    borderRadius: moderateScale(16),
    height: moderateScale(76),
    bottom: moderateScale(-10),
  },
});
