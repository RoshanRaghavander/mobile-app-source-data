import {Image, StyleSheet, TouchableOpacity, View} from 'react-native';
import React, {useState} from 'react';
import {useSelector} from 'react-redux';
import {useNavigation} from '@react-navigation/native';

//custom import
import {styles} from '../../themes';
import CText from '../common/CText';
import CButton from '../common/CButton';
import {moderateScale} from '../../common/constants';
import strings from '../../i18n/strings';
import {StackNav} from '../../navigation/NavigationKeys';

export default function EventListFriendComponent({item, isFrd = false}) {
  const color = useSelector(state => state.theme.theme);
  const [invite, setInvite] = useState('');
  const navigation = useNavigation();

  const onpressInvite = item => setInvite(item.id);

  const onPressProfile = () =>
    navigation.navigate(StackNav.FriendProfile, {item});

  return (
    <TouchableOpacity
      style={localStyles.mainContainerStyle}
      onPress={onPressProfile}>
      <View style={styles.flexRow}>
        <Image source={item.img} style={localStyles.avatar} />
        <View style={styles.ml10}>
          <CText type={'b16'} numberOfLines={1}>
            {item.name}
          </CText>
          <CText type={'r14'} style={styles.mt10} numberOfLines={1}>
            {item.fullName}
          </CText>
        </View>
      </View>
      <CButton
        containerStyle={[localStyles.btnStyle, {borderColor: color.black}]}
        bgColor={color.white}
        title={
          invite == item.id
            ? isFrd
              ? strings.friend
              : strings.invite
            : isFrd
            ? strings.unfriend
            : strings.invite
        }
        textType={'b14'}
        onPress={() => onpressInvite(item)}
      />
    </TouchableOpacity>
  );
}

const localStyles = StyleSheet.create({
  btnStyle: {
    width: '35%',
    height: moderateScale(40),
    borderWidth: moderateScale(1),
  },
  mainContainerStyle: {
    ...styles.rowSpaceBetween,
    ...styles.mb30,
  },
  avatar:{
    width:moderateScale(40),
    height:moderateScale(40),
    borderRadius:moderateScale(20)
  }
});
