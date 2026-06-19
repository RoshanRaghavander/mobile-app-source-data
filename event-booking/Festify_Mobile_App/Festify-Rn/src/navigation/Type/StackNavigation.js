import React from 'react';
import {createNativeStackNavigator} from '@react-navigation/native-stack';
import {StackRoute} from '../NavigationRoutes';
import {StackNav} from '../NavigationKeys';

const Stack = createNativeStackNavigator();

export default function StackNavigation() {
  // Auth Stack
  function AuthNavigation() {
    return (
      <Stack.Navigator
        screenOptions={{
          headerShown: false,
        }}
        initialRouteName={StackNav.Connect}>
        <Stack.Screen name={StackNav.Connect} component={StackRoute.Connect} />
        <Stack.Screen
          name={StackNav.OtpConfirmation}
          component={StackRoute.OtpConfirmation}
        />
        <Stack.Screen
          name={StackNav.Register}
          component={StackRoute.Register}
        />
        <Stack.Screen
          name={StackNav.ForgotPassword}
          component={StackRoute.ForgotPassword}
        />
        <Stack.Screen
          name={StackNav.ForgotPasswordOtp}
          component={StackRoute.ForgotPasswordOtp}
        />
        <Stack.Screen
          name={StackNav.CreateNewPassword}
          component={StackRoute.CreateNewPassword}
        />
        <Stack.Screen
          name={StackNav.EnterPassword}
          component={StackRoute.EnterPassword}
        />
      </Stack.Navigator>
    );
  }

  // Main Stack
  return (
    <Stack.Navigator
      screenOptions={{
        headerShown: false,
      }}
      initialRouteName={StackNav.Splash}>
      <Stack.Screen name={StackNav.Splash} component={StackRoute.Splash} />
      <Stack.Screen
        name={StackNav.onBoarding}
        component={StackRoute.OnBoarding}
      />
      <Stack.Screen name={StackNav.Auth} component={AuthNavigation} />
      <Stack.Screen name={StackNav.TabBar} component={StackRoute.TabBar} />
      <Stack.Screen
        name={StackNav.CreateNewPassword}
        component={StackRoute.CreateNewPassword}
      />
      <Stack.Screen name={StackNav.Setting} component={StackRoute.Setting} />
      <Stack.Screen
        name={StackNav.EditProfile}
        component={StackRoute.EditProfile}
      />
      <Stack.Screen
        name={StackNav.FriendProfile}
        component={StackRoute.FriendProfile}
      />
      <Stack.Screen
        name={StackNav.ListFriend}
        component={StackRoute.ListFriend}
      />
      <Stack.Screen
        name={StackNav.PaymentCard}
        component={StackRoute.PaymentCard}
      />
      <Stack.Screen
        name={StackNav.ShareProfile}
        component={StackRoute.ShareProfile}
      />
      <Stack.Screen name={StackNav.ViewCard} component={StackRoute.ViewCard} />
      <Stack.Screen name={StackNav.Wishlist} component={StackRoute.Wishlist} />
      <Stack.Screen name={StackNav.Search} component={StackRoute.Search} />
      <Stack.Screen
        name={StackNav.EventDetail}
        component={StackRoute.EventDetail}
      />
      <Stack.Screen
        name={StackNav.FilterScreen}
        component={StackRoute.FilterScreen}
      />
      <Stack.Screen
        name={StackNav.EventDetailInvite}
        component={StackRoute.EventDetailInvite}
      />
      <Stack.Screen
        name={StackNav.EventDetailOrganizer}
        component={StackRoute.EventDetailOrganizer}
      />
      <Stack.Screen
        name={StackNav.BookEvent}
        component={StackRoute.BookEvent}
      />
      <Stack.Screen
        name={StackNav.BookEventSummary}
        component={StackRoute.BookEventSummary}
      />
      <Stack.Screen name={StackNav.Ticket} component={StackRoute.Ticket} />
      <Stack.Screen
        name={StackNav.Direction}
        component={StackRoute.Direction}
      />
      <Stack.Screen
        name={StackNav.Notification}
        component={StackRoute.Notification}
      />
      <Stack.Screen
        name={StackNav.SearchNotification}
        component={StackRoute.SearchNotification}
      />
      <Stack.Screen
        name={StackNav.TicketDetail}
        component={StackRoute.TicketDetail}
      />
      <Stack.Screen
        name={StackNav.AddFriendScreen}
        component={StackRoute.AddFriendScreen}
      />
      <Stack.Screen
        name={StackNav.CallingScreen}
        component={StackRoute.CallingScreen}
      />
      <Stack.Screen
        name={StackNav.ChatScreen}
        component={StackRoute.ChatScreen}
      />
      <Stack.Screen
        name={StackNav.FriendProfileSetting}
        component={StackRoute.FriendProfileSetting}
      />
      <Stack.Screen name={StackNav.ScanQr} component={StackRoute.ScanQr} />
      <Stack.Screen
        name={StackNav.PaymentMethod}
        component={StackRoute.PaymentMethod}
      />
      <Stack.Screen name={StackNav.Voucher} component={StackRoute.Voucher} />
      <Stack.Screen
        name={StackNav.AddNewCard}
        component={StackRoute.AddNewCard}
      />
      <Stack.Screen
        name={StackNav.AddNewCardAR}
        component={StackRoute.AddNewCardAR}
      />
      <Stack.Screen
        name={StackNav.CardDetail}
        component={StackRoute.CardDetail}
      />
    </Stack.Navigator>
  );
}
