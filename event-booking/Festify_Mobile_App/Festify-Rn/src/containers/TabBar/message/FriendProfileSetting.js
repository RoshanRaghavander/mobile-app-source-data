import {Image, StyleSheet, TouchableOpacity, View} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';

// Custom Imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import CText from '../../../components/common/CText';
import {styles} from '../../../themes';
import {moderateScale} from '../../../common/constants';
import {
  LockLightIcon,
  NotificationDarkIcon,
  NotificationLightIcon,
  PrivacyDarkIcon,
  PrivacyLightIcon,
  ProfileDarkIcon,
  ProfileLightIcon,
} from '../../../assets/svgs';
import strings from '../../../i18n/strings';
import {StackNav} from '../../../navigation/NavigationKeys';

export default function FriendProfileSetting({navigation, route}) {
  const {item} = route.params;
  const colors = useSelector(state => state.theme.theme);
  const iconScale = moderateScale(26);

  const onPressEditProfile = () =>
    navigation.navigate(StackNav.AddFriendScreen);

  const onPressNotification = () => navigation.navigate(StackNav.Notification);


  const BottomRow = ({DarkIcon, LightIcon, title, onPress}) => {
    return (
      <TouchableOpacity onPress={onPress} style={localStyles.rowStyle}>
        {colors.dark ? (
          <DarkIcon width={iconScale} height={iconScale} />
        ) : (
          <LightIcon width={iconScale} height={iconScale} />
        )}
        <CText type={'B16'} style={styles.ml20}>
          {title}
        </CText>
      </TouchableOpacity>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader />
      <Image source={item.img} style={localStyles.userPicStyle} />
      <CText type={'B20'} align={'center'} style={styles.mb30}>
        {item.name}
      </CText>
      <View style={localStyles.bottomContainer}>
        <BottomRow
          DarkIcon={ProfileDarkIcon}
          LightIcon={ProfileLightIcon}
          title={strings.profile}
          onPress={onPressEditProfile}
        />
        <BottomRow
          DarkIcon={NotificationDarkIcon}
          LightIcon={NotificationLightIcon}
          title={strings.notification}
          onPress={onPressNotification}
        />
        <BottomRow
          DarkIcon={PrivacyDarkIcon}
          LightIcon={LockLightIcon}
          title={strings.privacySafety}
          // onPress={onPressSetting}
        />
      </View>
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  userPicStyle: {
    height: moderateScale(104),
    width: moderateScale(104),
    borderRadius: moderateScale(24),
    ...styles.selfCenter,
    ...styles.mb30,
    resizeMode: 'cover',
  },
  bottomContainer: {
    ...styles.mt30,
    ...styles.mh20,
  },
  rowStyle: {
    ...styles.rowStart,
    ...styles.pv20,
  },
});
