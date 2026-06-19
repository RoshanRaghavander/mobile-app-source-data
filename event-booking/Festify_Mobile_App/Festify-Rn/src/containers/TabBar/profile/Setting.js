import {
  FlatList,
  StyleSheet,
  TouchableOpacity,
  View,
  Switch,
} from 'react-native';
import React, {useState} from 'react';
import {useDispatch, useSelector} from 'react-redux';

//custom import
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import {colors, styles} from '../../../themes';
import CText from '../../../components/common/CText';
import {THEME} from '../../../common/constants';
import {
  ArrowRightDark,
  ArrowRightLight,
  LogoutDarkIcon,
  LogoutLightIcon,
} from '../../../assets/svgs';
import {setAsyncStorageData} from '../../../utils/helpers';
import {changeThemeAction} from '../../../redux/action/themeAction';
import {settingListData} from '../../../api/constant';
import {StackNav} from '../../../navigation/NavigationKeys';

export default function Setting({navigation}) {
  const color = useSelector(state => state.theme.theme);
  const [isEnabled, setIsEnabled] = useState(!!color.dark);
  const dispatch = useDispatch();

  const onPressLightTheme = () => {
    setAsyncStorageData(THEME, 'light');
    dispatch(changeThemeAction(colors.light));
  };

  const onPressDarkTheme = () => {
    setAsyncStorageData(THEME, 'dark');
    dispatch(changeThemeAction(colors.dark));
  };

  const onPressLogout = () => {
    navigation.reset({
      index: 0,
      routes: [{name: StackNav.Auth}],
    });
  };

  const onPressItem = item => {
    if(item?.route){
      navigation.navigate(item.route);
    }
  };

  const toggleSwitch = value => {
    if (value) {
      onPressDarkTheme();
    } else {
      onPressLightTheme();
    }
    setIsEnabled(previousState => !previousState);
  };

  const ListFooterComponent = () => {
    return (
      <TouchableOpacity style={localStyles.logoutStyle} onPress={onPressLogout}>
        {color.dark ? <LogoutDarkIcon /> : <LogoutLightIcon />}
        <CText type={'B16'} style={styles.ml15}>
          {strings.logout}
        </CText>
      </TouchableOpacity>
    );
  };

  const renderItemSettingList = ({item}) => {
    return (
      <TouchableOpacity
        style={localStyles.mainContainer}
        onPress={() => onPressItem(item)}>
        <View style={styles.flexRow}>
          {!item?.rightIcon && (
            <View style={styles.mr15}>
              {color.dark ? item.iconDark : item.iconLight}
            </View>
          )}
          <CText type={'B16'}>{item.title}</CText>
        </View>
        {item.rightIcon ? (
          <Switch
            value={isEnabled}
            onValueChange={toggleSwitch}
            trackColor={{true: color.green, false: color.gray}}
            thumbColor={color.white}
          />
        ) : color.dark ? (
          <ArrowRightDark />
        ) : (
          <ArrowRightLight />
        )}
      </TouchableOpacity>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.setting} />
      <FlatList
        data={settingListData}
        renderItem={renderItemSettingList}
        ListFooterComponent={ListFooterComponent}
        pagingEnabled
        keyExtractor={(item, index) => index.toString()}
        showsVerticalScrollIndicator={false}
        contentContainerStyle={styles.ph20}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  mainContainer: {
    ...styles.rowSpaceBetween,
    ...styles.pv20,
  },
  logoutStyle: {
    ...styles.flexRow,
    ...styles.pv20,
  },
});
