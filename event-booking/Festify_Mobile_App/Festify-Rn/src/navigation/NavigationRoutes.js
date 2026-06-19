// Tab Routes
import HomeScreen from '../containers/TabBar/home/HomeScreen';
import TicketScreen from '../containers/TabBar/ticket/TicketScreen';
import MessageScreen from '../containers/TabBar/message/MessageScreen';
import ProfileScreen from '../containers/TabBar/profile/ProfileScreen';

// // Screens Route
import OtpConfirmation from '../containers/auth/OtpConfirmation';
import Register from '../containers/auth/Register';
import TabBar from './Type/TabBarNavigation';
import Splash from '../containers/auth/Splash';
import OnBoarding from '../containers/OnBoarding';
import Connect from '../containers/auth/Connect';
import ForgotPassword from '../containers/auth/ForgotPassword';
import ForgotPasswordOtp from '../containers/auth/ForgotPasswordOtp';
import CreateNewPassword from '../containers/auth/CreateNewPassword';
import EnterPassword from '../containers/auth/EnterPassword';

// Profile
import Setting from '../containers/TabBar/profile/Setting';
import EditProfile from '../containers/TabBar/profile/EditProfile';
import FriendProfile from '../containers/TabBar/profile/FriendProfile';
import ListFriend from '../containers/TabBar/profile/ListFriend';
import PaymentCard from '../containers/TabBar/profile/PaymentCard';
import ShareProfile from '../containers/TabBar/profile/ShareProfile';
import ViewCard from '../containers/TabBar/profile/ViewCard';
import Wishlist from '../containers/TabBar/profile/Wishlist';
import Voucher from '../containers/TabBar/profile/Voucher';
import AddNewCard from '../containers/TabBar/profile/AddNewCard';
import AddNewCardAR from '../containers/TabBar/profile/AddNewCardAR';

// Home
import Search from '../containers/TabBar/home/Search';
import EventDetail from '../containers/TabBar/home/EventDetail';
import FilterScreen from '../containers/TabBar/home/FilterScreen';
import EventDetailInvite from '../containers/TabBar/home/EventDetailInvite';
import EventDetailOrganizer from '../containers/TabBar/home/EventDetailOrganizer';
import BookEvent from '../containers/TabBar/home/BookEvent';
import BookEventSummary from '../containers/TabBar/home/BookEventSummary';
import Ticket from '../containers/TabBar/home/Ticket';
import Direction from '../containers/TabBar/home/Direction';
import Notification from '../containers/TabBar/home/Notification';
import SearchNotification from '../containers/TabBar/home/SearchNotification';
import TicketDetail from '../containers/TabBar/ticket/TicketDetail';
import CardDetail from '../containers/TabBar/profile/CardDetail';

// Message
import AddFriendScreen from '../containers/TabBar/message/AddFriendScreen';
import CallingScreen from '../containers/TabBar/message/CallingScreen';
import ChatScreen from '../containers/TabBar/message/ChatScreen';
import FriendProfileSetting from '../containers/TabBar/message/FriendProfileSetting';
import ScanQr from '../containers/TabBar/message/ScanQr';
import PaymentMethod from '../containers/TabBar/home/PaymentMethod';

export const TabRoute = {
  HomeScreen,
  TicketScreen,
  MessageScreen,
  ProfileScreen,
};

export const StackRoute = {
  OtpConfirmation,
  Splash,
  Register,
  TabBar,
  OnBoarding,
  Connect,
  ForgotPassword,
  ForgotPasswordOtp,
  CreateNewPassword,
  EnterPassword,
  Setting,
  EditProfile,
  FriendProfile,
  ListFriend,
  PaymentCard,
  ShareProfile,
  ViewCard,
  Wishlist,
  Search,
  EventDetail,
  FilterScreen,
  EventDetailInvite,
  EventDetailOrganizer,
  BookEvent,
  BookEventSummary,
  Ticket,
  Direction,
  Notification,
  SearchNotification,
  TicketDetail,
  AddFriendScreen,
  CallingScreen,
  ChatScreen,
  FriendProfileSetting,
  ScanQr,
  PaymentMethod,
  Voucher,
  AddNewCard,
  AddNewCardAR,
  CardDetail
};
