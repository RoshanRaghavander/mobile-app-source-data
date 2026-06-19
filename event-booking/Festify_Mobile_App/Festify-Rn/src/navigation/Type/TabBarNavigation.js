// Library import
import React from 'react';
import {useSelector} from 'react-redux';
import {StyleSheet, View} from 'react-native';
import {createBottomTabNavigator} from '@react-navigation/bottom-tabs';

// Local import
import {TabRoute} from '../NavigationRoutes';
import {TabNav} from '../NavigationKeys';
import {checkPlatform} from '../../utils/helpers';
import {getHeight, moderateScale} from '../../common/constants';
import CText from '../../components/common/CText';
import strings from '../../i18n/strings';
import {styles} from '../../themes';
import {
  HomeIcon,
  MessageIcon,
  ProfileIcon,
  TicketIcon,
} from '../../assets/svgs';

export default function TabBarNavigation({navigation}) {
  const colors = useSelector(state => state.theme.theme);
  const Tab = createBottomTabNavigator();
  const iconScale = moderateScale(40);

  const TabText = ({text, focused, Icon}) => (
    <View style={localStyles.tabViewContainer}>
      {!focused ? (
        <Icon width={iconScale} height={iconScale} />
      ) : (
        <View
          style={[
            localStyles.activeIconStyle,
            {
              backgroundColor: !colors.dark
                ? colors.primary
                : colors.backgroundColor,
            },
          ]}
        />
      )}
      {focused && !!text && (
        <CText
          type={focused ? 'b16' : 'm14'}
          numberOfLines={1}
          style={styles.mt5}
          color={colors.dark ? colors.backgroundColor : colors.primary}>
          {text}
        </CText>
      )}
    </View>
  );

  return (
    <Tab.Navigator
      screenOptions={{
        tabBarHideOnKeyboard: true,
        headerShown: false,
        tabBarStyle: [
          localStyles.tabBarStyle,
          {
            backgroundColor: colors.dark ? colors.primary : colors.textColor,
          },
        ],
        tabBarShowLabel: false,
      }}
      initialRouteName={TabNav.HomeScreen}>
      <Tab.Screen
        name={TabNav.HomeScreen}
        component={TabRoute.HomeScreen}
        options={{
          tabBarIcon: ({focused}) => (
            <TabText text={strings.home} focused={focused} Icon={HomeIcon} />
          ),
        }}
      />
      <Tab.Screen
        name={TabNav.TicketScreen}
        component={TabRoute.TicketScreen}
        options={{
          tabBarIcon: ({focused}) => (
            <TabText
              text={strings.ticket}
              focused={focused}
              Icon={TicketIcon}
            />
          ),
        }}
      />
      <Tab.Screen
        name={TabNav.MessageScreen}
        component={TabRoute.MessageScreen}
        options={{
          tabBarIcon: ({focused}) => (
            <TabText
              text={strings.message}
              focused={focused}
              Icon={MessageIcon}
            />
          ),
        }}
      />
      <Tab.Screen
        name={TabNav.ProfileScreen}
        component={TabRoute.ProfileScreen}
        options={{
          tabBarIcon: ({focused}) => (
            <TabText
              text={strings.profile}
              focused={focused}
              Icon={ProfileIcon}
            />
          ),
        }}
      />
    </Tab.Navigator>
  );
}

const localStyles = StyleSheet.create({
  tabBarStyle: {
    position: 'absolute',
    height: checkPlatform() === 'ios' ? getHeight(100) : getHeight(70),
    paddingHorizontal: moderateScale(10),
    borderRadius: moderateScale(24),
  },
  tabViewContainer: {
    ...styles.center,
  },
  activeIconStyle: {
    height: moderateScale(6),
    width: moderateScale(6),
    borderRadius: moderateScale(3),
    ...styles.mv5,
  },
});
