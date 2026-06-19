import {
  FlatList,
  Image,
  ImageBackground,
  StyleSheet,
  TouchableOpacity,
  View,
} from 'react-native';
import React, {useState} from 'react';
import {useSelector} from 'react-redux';

//custom import
import CSafeAreaView from '../../../components/common/CSafeAreaView';
import images from '../../../assets/images';
import {moderateScale, screenWidth} from '../../../common/constants';
import {styles} from '../../../themes';
import CText from '../../../components/common/CText';
import strings from '../../../i18n/strings';
import {
  ClockIcon,
  HeartLightIcon,
  LocationDarkIcon,
  LocationLightIcon,
  NotificationDarkIcon,
  NotificationLightIcon,
  SearchDarkIcon,
  SearchLightIcon,
} from '../../../assets/svgs';
import {eventData, eventList, trendingEventList} from '../../../api/constant';
import {StackNav, TabNav} from '../../../navigation/NavigationKeys';
import EventListComponent from '../../../components/HomeComponent/EventListComponent';

export default function HomeScreen({navigation}) {
  const color = useSelector(state => state.theme.theme);
  const [selected, setSelected] = useState(strings.all);

  const onpressitem = item => {
    setSelected(item);
  };

  const onPressEvent = () => {
    navigation.navigate(StackNav.EventDetail);
  };

  const onPressProfile = () => {
    navigation.navigate(TabNav.ProfileScreen);
  };

  const onpressSearch = () => {
    navigation.navigate(StackNav.Search);
  };

  const onPressNotification = () => {
    navigation.navigate(StackNav.Notification);
  };

  const TrendingEventHeader = ({title, onPress, Style}) => {
    return (
      <View style={[localStyles.HeaderTitleStyle, Style]}>
        <CText numberOfLines={1} type={'b32'}>
          {title}
        </CText>
        <TouchableOpacity onPress={onPress}>
          <CText
            type={'r12'}
            color={color.dark ? color.white : color.gray}
            numberOfLines={1}>
            {strings.SeeAll}
          </CText>
        </TouchableOpacity>
      </View>
    );
  };

  const renderItemTrendingEvent = ({item}) => {
    return <EventListComponent item={item} />;
  };

  const renderItemEvent = ({item}) => {
    return (
      <TouchableOpacity
        style={[
          localStyles.listStyle,
          {
            backgroundColor: selected === item ? color.primary : null,
            borderRadius: selected === item ? moderateScale(16) : null,
            paddingVertical: selected === item ? moderateScale(16) : null,
          },
        ]}
        onPress={() => onpressitem(item)}>
        <CText
          type={'b14'}
          style={{
            color:
              selected === item
                ? color.black
                : color.dark
                ? color.white
                : color.grayScale5,
          }}>
          {item}
        </CText>
      </TouchableOpacity>
    );
  };

  const renderItemEventList = ({item}) => {
    return (
      <TouchableOpacity onPress={onPressEvent}>
        <ImageBackground
          source={item.img}
          style={localStyles.imgStyle}
          imageStyle={{borderRadius: moderateScale(48)}}>
          <View
            style={[
              localStyles.dateContainer,
              {
                borderColor: color.textRevertColor,
              },
            ]}>
            <CText numberOfLines={1} type={'r12'} color={color.white}>
              {item.date}
            </CText>
          </View>
          <View style={localStyles.eventDataStyle}>
            <CText
              type={'b24'}
              numberOfLines={2}
              color={color.white}
              style={localStyles.lineStyle}>
              {item.title}
            </CText>
            <View style={styles.rowSpaceBetween}>
              <View style={[localStyles.IconStyle, styles.mt10]}>
                <ClockIcon />
                <CText
                  numberOfLines={1}
                  type={'b14'}
                  style={styles.ml5}
                  color={color.white}>
                  {item.time}
                </CText>
                <LocationDarkIcon style={styles.ml10} />
                <CText
                  numberOfLines={1}
                  type={'b14'}
                  style={styles.ml5}
                  color={color.white}>
                  {item.location}
                </CText>
              </View>
              <TouchableOpacity
                style={[
                  localStyles.likeBtnStyle,
                  {backgroundColor: color.primary},
                ]}>
                <HeartLightIcon />
              </TouchableOpacity>
            </View>
          </View>
        </ImageBackground>
      </TouchableOpacity>
    );
  };

  const HomeHeaderComponent = () => {
    return (
      <View style={localStyles.mainContainerStyle}>
        <TouchableOpacity
          style={localStyles.IconStyle}
          onPress={onPressProfile}>
          <Image source={images.userPic} style={localStyles.profileImgStyle} />
          <View>
            <CText numberOfLines={1} type={'b20'}>
              {strings.userName}
            </CText>
            <View style={localStyles.IconStyle}>
              {color.dark ? <LocationDarkIcon /> : <LocationLightIcon />}
              <CText numberOfLines={1} type={'b14'} style={styles.ml5}>
                {strings.newYork}
              </CText>
            </View>
          </View>
        </TouchableOpacity>
        <View style={localStyles.IconStyle}>
          <TouchableOpacity onPress={onPressNotification}>
            {color.dark ? <NotificationDarkIcon /> : <NotificationLightIcon />}
          </TouchableOpacity>
          <TouchableOpacity style={styles.ml15} onPress={onpressSearch}>
            {color.dark ? <SearchDarkIcon /> : <SearchLightIcon />}
          </TouchableOpacity>
        </View>
      </View>
    );
  };

  const RenderHeaderComponent = () => {
    return (
      <View>
        {/* ================== Header ================== */}
        <HomeHeaderComponent />
        {/* ================== EventData ================== */}
        <FlatList
          data={eventData}
          renderItem={renderItemEvent}
          horizontal
          pagingEnabled
          showsHorizontalScrollIndicator={false}
          keyExtractor={(item, index) => index.toString()}
        />
        {/* ================== Event List ================== */}
        <FlatList
          data={eventList}
          renderItem={renderItemEventList}
          horizontal
          pagingEnabled
          showsHorizontalScrollIndicator={false}
          keyExtractor={(item, index) => index.toString()}
        />
        {/* ================== Trending Event ================== */}
        <TrendingEventHeader
          title={strings.trendingEvent}
          style={localStyles.trendingEventStyle}
        />
      </View>
    );
  };

  return (
    <CSafeAreaView>
      <FlatList
        data={trendingEventList}
        renderItem={renderItemTrendingEvent}
        showsVerticalScrollIndicator={false}
        keyExtractor={(item, index) => index.toString()}
        ListHeaderComponent={<RenderHeaderComponent />}
        contentContainerStyle={localStyles.bottomContainer}
      />
    </CSafeAreaView>
  );
}

const localStyles = StyleSheet.create({
  profileImgStyle: {
    width: moderateScale(40),
    height: moderateScale(40),
    borderRadius: moderateScale(20),
    ...styles.mr10,
  },
  mainContainerStyle: {
    ...styles.rowSpaceBetween,
    ...styles.mb40,
    ...styles.mt10,
  },
  IconStyle: {
    ...styles.flexRow,
    ...styles.itemsCenter,
  },
  listStyle: {
    ...styles.ph30,
    ...styles.center,
  },
  imgStyle: {
    height: moderateScale(280),
    width: screenWidth - 60,
    ...styles.mr15,
    ...styles.mt25,
    ...styles.p30,
  },
  dateContainer: {
    borderRadius: moderateScale(16),
    borderWidth: moderateScale(1),
    ...styles.p10,
    ...styles.selfEnd,
  },
  eventDataStyle: {
    ...styles.flex,
    ...styles.justifyEnd,
  },
  lineStyle: {
    lineHeight: moderateScale(36),
  },
  likeBtnStyle: {
    width: moderateScale(48),
    height: moderateScale(48),
    borderRadius: moderateScale(40),
    ...styles.center,
  },
  HeaderTitleStyle: {
    ...styles.rowSpaceBetween,
    ...styles.mt40,
  },
  trendingEventStyle: {
    ...styles.m25,
  },
  bottomContainer: {
    ...styles.ph20,
    paddingBottom: moderateScale(100),
  },
});
