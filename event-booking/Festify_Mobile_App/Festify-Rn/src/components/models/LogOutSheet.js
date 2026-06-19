// Library import
import {StyleSheet, TouchableOpacity, View} from 'react-native';
import React from 'react';
import {useSelector} from 'react-redux';
import ActionSheet from 'react-native-actions-sheet';
import Ionicons from 'react-native-vector-icons/Ionicons';
import {useNavigation} from '@react-navigation/native';

// Custom import
import {moderateScale} from '../../common/constants';
import {styles} from '../../themes';
import CText from '../common/CText';
import strings from '../../i18n/strings';
import {StackNav} from '../../navigation/NavigationKeys';

export default LogOutSheet = props => {
  const {SheetRef} = props;
  const colors = useSelector(state => state.theme.theme);
  const navigation = useNavigation();

  const onPressListFriend = () => {
    SheetRef.current?.hide();
    navigation.navigate(StackNav.ListFriend);
  };

  const RenderUserAccount = ({
    icon,
    iconColor,
    onPress,
    title,
    textColor,
    isRightIcon = false,
  }) => {
    return (
      <TouchableOpacity
        onPress={onPress}
        style={[styles.rowSpaceBetween, styles.mv20]}>
        <View style={styles.rowStart}>
          <Ionicons
            name={icon}
            size={moderateScale(26)}
            color={iconColor}
            style={styles.mr15}
          />

          <CText type="b18" numberOfLines={1} color={textColor}>
            {title}
          </CText>
        </View>
        {isRightIcon && (
          <Ionicons
            name={'chevron-forward-outline'}
            size={moderateScale(26)}
            color={colors.textColor}
            style={styles.mr5}
          />
        )}
      </TouchableOpacity>
    );
  };

  return (
    <ActionSheet
      ref={SheetRef}
      isGestureEnabled={true}
      indicatorColor={colors.primary}
      containerStyle={[
        localStyles.actionSheetContainer,
        {backgroundColor: colors.backgroundColor},
      ]}>
      <View>
        <RenderUserAccount
          icon={'person-outline'}
          iconColor={colors.textColor}
          onPress={onPressListFriend}
          title={strings.listFriend}
          isRightIcon={true}
        />
        <RenderUserAccount
          icon={'trash-outline'}
          iconColor={colors.redColor}
          onPress={onPressListFriend}
          title={strings.deleteFriend}
          textColor={colors.redColor}
        />
      </View>
    </ActionSheet>
  );
};

const localStyles = StyleSheet.create({
  actionSheetContainer: {
    ...styles.p20,
  },
});
