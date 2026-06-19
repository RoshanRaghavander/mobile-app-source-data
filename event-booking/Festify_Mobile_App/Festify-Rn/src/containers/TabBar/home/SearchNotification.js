import {
  FlatList,
  Image,
  StyleSheet,
  Text,
  TouchableOpacity,
  View,
} from 'react-native';
import React, {useEffect, useState} from 'react';
import Ionicons from 'react-native-vector-icons/Ionicons';
import {useSelector} from 'react-redux';

//custom imports
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import CHeader from '../../../components/common/CHeader';
import strings from '../../../i18n/strings';
import CKeyBoardAvoidWrapper from '../../../components/common/CKeyBoardAvoidWrapper';
import {styles} from '../../../themes';
import CInput from '../../../components/common/CInput';
import {moderateScale} from '../../../common/constants';
import CText from '../../../components/common/CText';
import {NotificatioSearchData} from '../../../api/constant';
import CButton from '../../../components/common/CButton';

export default function SearchNotification() {
  const color = useSelector(state => state.theme.theme);
  const [search, setSearch] = useState('');
  const [searchData, setSearchData] = useState(NotificatioSearchData);

  useEffect(() => {
    filterData();
  }, [search]);

  const filterData = () => {
    if (!!search) {
      const filteredData = NotificatioSearchData.filter(item =>
        item.name.toLowerCase().includes(search.toLowerCase()),
      );
      setSearchData(filteredData);
    } else {
      setSearchData(NotificatioSearchData);
    }
  };

  const onpressClose = () => {
    setSearch('');
  };

  const onChangeTextSearch = item => {
    setSearch(item);
  };

  const InsideLeftIconLocation = () => {
    return (
      <Ionicons
        name={'search'}
        size={moderateScale(22)}
        color={color.dark ? color.white : color.black}
      />
    );
  };

  const RightAccessory = () => {
    return (
      <TouchableOpacity style={styles.p10} onPress={onpressClose}>
        {search ? (
          <Ionicons
            name={'close'}
            size={moderateScale(24)}
            color={color.dark ? color.white : color.black}
          />
        ) : null}
      </TouchableOpacity>
    );
  };

  const CommonNotification = ({
    name,
    time,
    about,
    img,
    eventImg,
    eventTime,
    eventTitle,
    eventLocation,
  }) => {
    return (
      <View style={styles.flexRow}>
        <Image source={img} style={localStyles.imgStyle} />
        <View style={localStyles.mainContainer}>
          <View style={styles.rowSpaceBetween}>
            <CText type={'b14'} numberOfLines={1}>
              {name}
            </CText>
            <CText type={'r10'} numberOfLines={1}>
              {time}
            </CText>
          </View>
          <CText type={'r14'} numberOfLines={2}>
            {about}
          </CText>
          <View
            style={[
              localStyles.mainContent,
              {backgroundColor: color.dark ? color.white : color.black},
            ]}>
            <View style={localStyles.topContainerStyle}>
              <Image source={eventImg} style={localStyles.contentStyle} />
              <CText
                type={'r10'}
                numberOfLines={1}
                style={styles.ml10}
                color={color.dark ? color.black : color.white}>
                {eventTitle}
              </CText>
            </View>
            <View style={localStyles.topContainerStyle}>
              <CText
                type={'r10'}
                numberOfLines={1}
                style={styles.ml10}
                color={color.dark ? color.black : color.white}>
                {eventTime}
              </CText>
              <View
                style={[
                  localStyles.dotStyle,
                  {
                    backgroundColor: color.dark ? color.black : color.white,
                  },
                ]}
              />
              <CText
                type={'r10'}
                numberOfLines={1}
                style={styles.ml10}
                color={color.dark ? color.black : color.white}>
                {eventLocation}
              </CText>
              <CText
                type={'r10'}
                numberOfLines={1}
                style={styles.ml10}
                color={color.dark ? color.black : color.white}>
                {strings.detail}
              </CText>
            </View>
          </View>
        </View>
      </View>
    );
  };

  const renderItem = ({item}) => {
    return (
      <View style={styles.mv20}>
        {search ? (
          <View>
            <CommonNotification
              name={item.name}
              img={item.img}
              about={item.aboutDes}
              eventImg={item.eventImg}
              eventTitle={item.eventTitle}
              eventTime={item.eventTime}
              eventLocation={item.eventLocation}
            />
            <CommonNotification
              name={item.name}
              img={item.img}
              about={item.aboutDes}
              eventImg={item.eventImg}
              eventTitle={item.eventTitle}
              eventTime={item.eventTime}
              eventLocation={item.eventLocation}
            />
            <View style={styles.flexRow}>
              <Image source={item.img} style={localStyles.imgStyle} />
              <View style={localStyles.mainContainer}>
                <View style={styles.rowSpaceBetween}>
                  <CText type={'b14'} numberOfLines={1}>
                    {item.name}
                  </CText>
                  <CText type={'r10'} numberOfLines={1}>
                    {item.time2}
                  </CText>
                </View>
                <CText type={'r14'} numberOfLines={2}>
                  {item.aboutDes1}
                </CText>
              </View>
            </View>
            <View style={styles.mv20}>
              <View style={styles.flexRow}>
                <Image source={item.img} />
                <View style={localStyles.mainContainer}>
                  <View style={styles.rowSpaceBetween}>
                    <CText type={'b14'} numberOfLines={1}>
                      {item.name}
                    </CText>
                    <CText type={'r10'} numberOfLines={1}>
                      {item.time3}
                    </CText>
                  </View>
                  <CText type={'r14'} numberOfLines={2}>
                    {item.aboutDes2}
                  </CText>
                  <View style={localStyles.topContainer}>
                    <CButton
                      containerStyle={localStyles.containerStyle}
                      title={item.confirm}
                      textType={'b14'}
                    />
                    <CButton
                      containerStyle={[
                        localStyles.BtnContainerStyle,
                        {
                          borderColor: color.dark ? color.white : color.black,
                        },
                      ]}
                      title={item.delete}
                      bgColor={color.backgroundColor}
                      color={color.dark ? color.white : color.black}
                      textType={'b14'}
                    />
                  </View>
                </View>
              </View>
            </View>
          </View>
        ) : (
          <View style={styles.flexRow}>
            <Image source={item.img} style={localStyles.imgStyle} />
            <View style={localStyles.mainContainer}>
              <View style={styles.rowSpaceBetween}>
                <CText type={'b14'} numberOfLines={1}>
                  {item.name}
                </CText>
                <CText type={'r10'} numberOfLines={1}>
                  {item.time}
                </CText>
              </View>
              <CText type={'r14'} numberOfLines={2}>
                {item.about}
              </CText>
            </View>
          </View>
        )}
      </View>
    );
  };

  return (
    <CSafeAreaView>
      <CHeader title={strings.search} />
      <CKeyBoardAvoidWrapper contentContainerStyle={styles.ph20}>
        <CInput
          placeHolder={strings.searchFriend}
          insideLeftIcon={InsideLeftIconLocation}
          inputContainerStyle={[
            localStyles.inputContainerStyle,
            {borderColor: color.dark ? color.white : color.black},
          ]}
          rightAccessory={RightAccessory}
          value={search}
          onChangeText={onChangeTextSearch}
        />
        {!search ? (
          <CText type={'b32'} numberOfLines={1}>
            {strings.recently}
          </CText>
        ) : null}
        <FlatList
          data={searchData}
          renderItem={renderItem}
          contentContainerStyle={styles.mv20}
          pagingEnabled
          showsHorizontalScrollIndicator={false}
          keyExtractor={(item, index) => index.toString()}
        />
      </CKeyBoardAvoidWrapper>
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  inputContainerStyle: {
    ...styles.mt40,
    ...styles.mb30,
  },
  mainContainer: {
    ...styles.flex,
    ...styles.ml15,
    gap: moderateScale(10),
  },
  imgStyle: {
    width: moderateScale(48),
    height: moderateScale(48),
  },
  contentStyle: {
    width: moderateScale(40),
    height: moderateScale(40),
    borderRadius: moderateScale(16),
  },
  mainContent: {
    ...styles.p15,
    borderRadius: moderateScale(16),
    ...styles.mt10,
    ...styles.mb25,
  },
  dotStyle: {
    width: moderateScale(6),
    height: moderateScale(6),
    borderRadius: moderateScale(6),
    ...styles.ml10,
    ...styles.onChangeTextSearch,
  },
  topContainerStyle: {
    ...styles.flexRow,
    ...styles.itemsCenter,
  },
  containerStyle: {
    width: '45%',
    height: moderateScale(40),
  },
  BtnContainerStyle: {
    width: '45%',
    height: moderateScale(40),
    borderWidth: moderateScale(1),
  },
  topContainer: {
    ...styles.rowSpaceBetween,
    ...styles.mt10,
  },
});
