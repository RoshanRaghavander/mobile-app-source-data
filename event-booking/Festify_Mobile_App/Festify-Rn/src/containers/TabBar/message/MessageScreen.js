import {
  FlatList,
  Image,
  ScrollView,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React, {useEffect, useState} from 'react';
import {useSelector} from 'react-redux';
import Ionicons from 'react-native-vector-icons/Ionicons';

// Custom import
import {moderateScale} from '../../../common/constants';
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import strings from '../../../i18n/strings';
import {styles} from '../../../themes';
import CText from '../../../components/common/CText';
import CInput from '../../../components/common/CInput';
import {SearchDarkIcon, SearchLightIcon} from '../../../assets/svgs';
import {messageListData} from '../../../api/constant';
import {StackNav} from '../../../navigation/NavigationKeys';

export default function MessageScreen({navigation}) {
  const color = useSelector(state => state.theme.theme);
  const [search, setSearch] = useState();
  const [searchData, setSearchData] = useState(messageListData);

  const onChangeTextSearch = item => setSearch(item);

  useEffect(() => {
    filterData();
  }, [search]);

  const filterData = () => {
    if (!!search) {
      const filteredData = messageListData.filter(item =>
        item.name.toLowerCase().includes(search.toLowerCase()),
      );
      setSearchData(filteredData);
    } else {
      setSearchData(messageListData);
    }
  };

  const onPressProfile = item =>
    navigation.navigate(StackNav.ChatScreen, {item});

  const InsideLeftIcon = () => {
    return color.dark ? <SearchDarkIcon /> : <SearchLightIcon />;
  };

  const renderMessageList = ({item}) => {
    return (
      <TouchableOpacity
        style={localStyles.mainContainerStyle}
        onPress={() => onPressProfile(item)}>
        <View style={styles.flexRow}>
          <Image source={item.img} style={localStyles.avatar} />
          <View style={[styles.flex, styles.ml10]}>
            <View style={styles.rowSpaceBetween}>
              <CText type={'b16'} numberOfLines={1}>
                {item.name}
              </CText>
              {item?.isMsgPending && (
                <View
                  style={[
                    localStyles.messageOnStyle,
                    {backgroundColor: color.primary},
                  ]}
                />
              )}
            </View>
            <View style={styles.rowSpaceBetween}>
              <CText
                type={'r14'}
                color={
                  item?.isMsgPending ? color.subTextColor : color.textColor
                }
                style={styles.mt10}
                numberOfLines={1}>
                {'Message'}
              </CText>
              <CText type={'r14'} style={styles.mt10} numberOfLines={1}>
                {'07 : 49'}
              </CText>
            </View>
          </View>
        </View>
      </TouchableOpacity>
    );
  };

  const onPressAddFriend = () => navigation.navigate(StackNav.AddFriendScreen);

  return (
    <CSafeAreaView>
      <View style={localStyles.headerStyle}>
        <CText numberOfLines={1} align={'center'} type={'B20'}>
          {strings.message}
        </CText>
        <TouchableOpacity style={styles.ph10} onPress={onPressAddFriend}>
          <Ionicons
            name={'person-add-outline'}
            size={moderateScale(26)}
            color={color.textColor}
          />
        </TouchableOpacity>
      </View>
      <ScrollView
        showsVerticalScrollIndicator={false}
        contentContainerStyle={localStyles.rootContainerStyle}>
        <View style={styles.ph20}>
          <CInput
            placeHolder={strings.search}
            inputContainerStyle={[
              localStyles.textInputStyle,
              {borderColor: color.dark ? color.white : color.black},
            ]}
            insideLeftIcon={InsideLeftIcon}
            value={search}
            onChangeText={onChangeTextSearch}
          />
        </View>
        <FlatList
          data={searchData}
          renderItem={renderMessageList}
          showsVerticalScrollIndicator={false}
          pagingEnabled
          keyExtractor={(item, index) => index.toString()}
          contentContainerStyle={styles.p20}
          scrollEnabled={false}
        />
      </ScrollView>
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  headerStyle: {
    ...styles.rowSpaceBetween,
    ...styles.ph20,
    ...styles.pv15,
  },
  textInputStyle: {
    height: moderateScale(48),
    borderRadius: moderateScale(16),
  },
  mainContainerStyle: {
    ...styles.pv15,
  },
  messageOnStyle: {
    width: moderateScale(10),
    height: moderateScale(10),
    borderRadius: moderateScale(10),
  },
  rootContainerStyle: {
    paddingBottom: moderateScale(100),
  },
  avatar: {
    width: moderateScale(40),
    height: moderateScale(40),
    borderRadius: moderateScale(20),
  }
});
