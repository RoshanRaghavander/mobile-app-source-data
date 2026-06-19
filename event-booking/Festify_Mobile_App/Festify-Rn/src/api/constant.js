import images from '../assets/images';
import {
  CardDarkIcon,
  CardLightIcon,
  HeartDarkIcon,
  HeartLightIcon,
  ListFrdDarkIcon,
  ListFrdLightIcon,
  LockDarkIcon,
  LockLightIcon,
  NotificationDarkIcon,
  NotificationLightIcon,
  VoucherDarkIcon,
  VoucherLightIcon,
} from '../assets/svgs';
import {StackNav} from '../navigation/NavigationKeys';

export const countryCodeData = [
  {label: '+1', value: '+1'},
  {label: '+91', value: '+91'},
  {label: '+92', value: '+92'},
  {label: '+93', value: '+93'},
  {label: '+94', value: '+94'},
  {label: '+9', value: '+9'},
  {label: '+8', value: '+8'},
  {label: '+61', value: '+61'},
  {label: '+22', value: '+22'},
];

export const profileEventAttended = [
  {
    id: 1,
    img: images.eventAttend2,
    title: 'New Product Press Conference',
    date: '2 Jan',
  },
  {
    id: 2,
    img: images.eventAttend1,
    title: 'Seminar Book',
    date: '18 May',
  },
  {
    id: 3,
    img: images.eventAttend4,
    title: 'Glowing Art Performance',
    date: '31 Jul',
  },
  {
    id: 4,
    img: images.eventAttend3,
    title: 'Light Festival',
    date: '5 Sep',
  },
];

export const settingListData = [
  {
    iconDark: <ListFrdDarkIcon />,
    iconLight: <ListFrdLightIcon />,
    title: 'List Friend',
    route: StackNav.ListFriend,
  },
  {
    iconDark: <VoucherDarkIcon />,
    iconLight: <VoucherLightIcon />,
    title: 'Voucher',
    route: StackNav.Voucher,
  },
  {
    iconDark: <CardDarkIcon />,
    iconLight: <CardLightIcon />,
    title: 'Payment Card',
    route: StackNav.PaymentCard,
  },
  {
    iconDark: <HeartDarkIcon />,
    iconLight: <HeartLightIcon />,
    title: 'Wishlist',
    route: StackNav.Wishlist,
  },
  {
    iconDark: <NotificationDarkIcon />,
    iconLight: <NotificationLightIcon />,
    title: 'Notification Setting',
    route: StackNav.Notification,
  },
  {
    iconDark: <LockDarkIcon />,
    iconLight: <LockLightIcon />,
    title: 'Change Password',
    route: StackNav.CreateNewPassword,
  },
  {
    title: 'Dark Mode',
    rightIcon: 'rightIcon',
  },
];

export const eventData = ['All', 'Concert', 'Sport', 'Theatre', 'DJ-Set'];

export const eventList = [
  {
    id: 1,
    img: images.eventAttend4,
    title: 'Glowing Art Performance',
    date: '23 June',
    time: '22:00 PM',
    location: 'Singapore',
  },
  {
    id: 2,
    img: images.eventAttend5,
    title: 'New Product Press Conference',
    date: '23 June',
    time: '22:00 PM',
    location: 'Singapore',
  },
];

export const trendingEventList = [
  {
    id: 1,
    img: images.trendingEvent2,
    title: 'Glowing Art Performance',
    date: '12',
    month: 'Jun',
    time: '22:00 PM',
    location: 'Singapore',
  },
  {
    id: 2,
    img: images.trendingEvent1,
    title: 'Monsoon Music Festival',
    date: '23',
    month: 'Jul',
    time: '22:00 PM',
    location: 'Singapore',
  },
  {
    id: 3,
    img: images.trendingEvent1,
    title: 'Monsoon Music Festival',
    date: '23',
    month: 'Jul',
    time: '22:00 PM',
    location: 'Singapore',
  },
  {
    id: 4,
    img: images.trendingEvent1,
    title: 'Monsoon Music Festival',
    date: '23',
    month: 'Jul',
    time: '22:00 PM',
    location: 'Singapore',
  },
];

export const searchDataList = [
  {
    id: 1,
    img: images.suggestedEvent1,
    title: 'Quest Festival',
    date: '12',
    month: 'Jun',
    time: '15:00 PM',
    location: 'Singapore',
  },
  {
    id: 2,
    img: images.trendingEvent2,
    title: 'Event EDM',
    date: '5',
    month: 'May',
    time: '18:00 PM',
    location: 'Viet Nam',
  },
  {
    id: 3,
    img: images.suggestedEvent2,
    title: 'Coachella Music Festival',
    date: '12',
    month: 'Jun',
    time: '22:00 PM',
    location: 'Singapore',
  },
  {
    id: 4,
    img: images.suggestedEvent3,
    title: 'Music Festival - KPOP Awards Ceremony',
    date: '7',
    month: 'Sep',
    time: '20:00 PM',
    location: 'Korean',
  },
  {
    id: 5,
    img: images.suggestedEvent2,
    title: 'Coachella Music Festival',
    date: '12',
    month: 'Jun',
    time: '22:00 PM',
    location: 'Singapore',
  },
];

export const categoryData = [
  'Ourdoor',
  'Indoor',
  'On the beach',
  'Education',
  'Workshops',
];

export const eventDetailList = [
  {
    id: 1,
    img: images.eventAttend4,
    title: 'Glowing Art Performance',
    date: '23 June',
  },
  {
    id: 2,
    img: images.eventDetail1,
    title: 'Glowing Art Performance',
    date: '23 June',
  },
  {
    id: 3,
    img: images.eventDetail2,
    title: 'Glowing Art Performance',
    date: '23 June',
  },
];

export const listFriendData = [
  {
    id: 1,
    img: images.friend1,
    name: 'Toni Phung',
    fullName: 'Phung Tuan Hung',
  },
  {
    id: 2,
    img: images.friend2,
    name: 'Toa Heftiba',
    fullName: 'Toa Heftiba',
  },
  {
    id: 3,
    img: images.friend3,
    name: 'Rafaella Mendes',
    fullName: 'Rafaella Mendes',
  },
  {
    id: 4,
    img: images.friend4,
    name: 'Ivana Cajina',
    fullName: 'Ivana Cajina',
  },
  {
    id: 5,
    img: images.friend5,
    name: 'Ivana Cahna',
    fullName: 'Ivana Cahna',
  },
  {
    id: 6,
    img: images.friend6,
    name: 'Matheus Ferro',
    fullName: 'Matheus Ferro',
  },
  {
    id: 7,
    img: images.friend7,
    name: 'Houcine Ncib',
    fullName: 'Houcine Ncib',
  },
  {
    id: 8,
    img: images.friend8,
    name: 'Mathues Ferreero',
    fullName: 'Mathues Ferreero',
  },
];

export const listEventData = [
  {
    id: 1,
    img: images.eventAttend2,
    title: 'New Product Press Conference',
    date: '2 May',
  },
  {
    id: 2,
    img: images.eventAttend1,
    title: 'Seminar Book',
    date: '12 Jun',
  },
  {
    id: 3,
    img: images.eventAttend4,
    title: 'Glowing Art Performance',
    date: '23 Jun',
  },
  {
    id: 4,
    img: images.eventAttend3,
    title: 'Light Festival',
    date: '30 Sep',
  },
  {
    id: 5,
    img: images.eventAttend6,
    title: 'Light Festival',
    date: '4 Oct',
  },
  {
    id: 6,
    img: images.eventAttend7,
    title: 'Light Festival',
    date: '6 Dec',
  },
];

export const userImgData = [
  images.avatar1,
  images.avatar2,
  images.avatar3,
  images.avatar4,
];

export const ticketListData = [
  {
    img: images.eventAttend4,
    title: 'Glowing Art Performance',
    date: '23 . 06 . 2023',
    time: '22 : 00 PM',
    gate: 'Zephyrus',
    seat: 'F1 - Festival 1',
  },
  {
    img: images.eventAttend4,
    title: 'Glowing Art Performance',
    date: '23 . 06 . 2023',
    time: '22 : 00 PM',
    gate: 'Zephyrus',
    seat: 'F2 - Festival 2',
  },
  {
    img: images.eventAttend4,
    title: 'Glowing Art Performance',
    date: '23 . 06 . 2023',
    time: '22 : 00 PM',
    gate: 'Zephyrus',
    seat: 'F2 - Festival 2',
  },
];

export const NotificationData = [
  {
    img: images.userImage1,
    name: 'Alex Drew',
    time: '10 minutes',
    about: 'Alex Drew wants to send you a friend request.',
    confirm: 'Confirm',
    delete: 'Delete',
  },
  {
    img: images.userImage2,
    name: 'Toa Heftiba',
    time: '30 minute',
    about: 'Toa Heftiba wants to send you a friend request.',
    confirm: 'Confirm',
    delete: 'Delete',
  },
  {
    img: images.userImage3,
    name: 'Rafaella Mendes',
    time: '1 hour',
    about: 'Rafaella Mendes wants to send you a friend request.',
    confirm: 'Confirm',
    delete: 'Delete',
  },
  {
    img: images.userImage4,
    name: 'Ivana Cajina',
    time: '1 day',
    about: 'Ivana Cajina and you became friends.',
  },
  {
    img: images.userImage5,
    name: 'Ayo Quin',
    time: '1 week',
    about: 'Ayo Quin and you became friends.',
  },
];

export const NotificatioSearchData = [
  {
    img: images.userImage1,
    name: 'Alex Drew',
    time: '10 minutes',
    about: 'Invited you to Nacopening opening event.',
    aboutDes:
      'Alex Drew shared this event information with you, below is the event summary.',
    eventTitle: 'Glowing Art Performance',
    eventImg: images.eventAttend4,
    eventTime: '23 Jun',
    eventLocation: 'Singarpore',
    aboutDes1: 'Alex Drew and you became friend.',
    aboutDes2: 'Alex Drew wants to send you a friend request.',
    confirm: 'Confirm',
    delete: 'Delete',
    time1: '30 minute',
    time2: '10 hour',
    time3: '1 day',
  },
  {
    img: images.userImage2,
    name: 'Toa Heftiba',
    time: '30 minute',
    about: 'Invited you to Nacopening opening event.',
    aboutDes:
      'Toa Heftiba shared this event information with you, below is the event summary.',
    eventTitle: 'Glowing Art Performance',
    eventImg: images.eventAttend4,
    eventTime: '23 Jun',
    eventLocation: 'Singarpore',
    aboutDes1: 'Toa Heftiba and you became friend.',
    aboutDes2: 'Toa Heftiba wants to send you a friend request.',
    confirm: 'Confirm',
    delete: 'Delete',
    time1: '30 minute',
    time2: '10 hour',
    time3: '1 day',
  },
  {
    img: images.userImage4,
    name: 'Ivana Cajina',
    time: '1 day',
    about: 'Ivana Cajina and you became friends.',
    aboutDes:
      'Ivana Cajina shared this event information with you, below is the event summary.',
    eventTitle: 'Glowing Art Performance',
    eventImg: images.eventAttend4,
    eventTime: '23 Jun',
    eventLocation: 'Singarpore',
    aboutDes1: 'Ivana Cajina and you became friend.',
    aboutDes2: 'Ivana Cajina wants to send you a friend request.',
    confirm: 'Confirm',
    delete: 'Delete',
    time1: '30 minute',
    time2: '10 hour',
    time3: '1 day',
  },
  {
    img: images.userImage5,
    name: 'Ayo Quin',
    time: '1 week',
    about: 'Ayo Quin and you became friends.',
    aboutDes:
      'Ayo Quin shared this event information with you, below is the event summary.',
    eventTitle: 'Glowing Art Performance',
    eventImg: images.eventAttend4,
    eventTime: '23 Jun',
    eventLocation: 'Singarpore',
    aboutDes1: 'Ayo Quin and you became friend.',
    aboutDes2: 'Ayo Quin wants to send you a friend request.',
    confirm: 'Confirm',
    delete: 'Delete',
    time1: '30 minute',
    time2: '10 hour',
    time3: '1 day',
  },
  {
    img: images.userImage6,
    name: 'Matheus Ferro',
    time: '1 week',
    about: 'Mathous Ferro and you became friends.',
    aboutDes:
      'Alex Drew shared this event information with you, below is the event summary.',
    eventTitle: 'Glowing Art Performance',
    eventImg: images.eventAttend4,
    eventTime: '23 Jun',
    eventLocation: 'Singarpore',
    aboutDes1: 'Alex Drew and you became friend.',
    aboutDes2: 'Alex Drew wants to send you a friend request.',
    confirm: 'Confirm',
    delete: 'Delete',
    time1: '30 minute',
    time2: '10 hour',
    time3: '1 day',
  },
];

export const messageListData = [
  {
    id: 1,
    img: images.friend1,
    name: 'Toni Phung',
    isMsgPending: true,
  },
  {
    id: 2,
    img: images.friend2,
    name: 'Toa Heftiba',
    isMsgPending: true,
    fullName: 'Toa Heftiba',
  },
  {
    id: 3,
    img: images.friend3,
    name: 'Rafaella Mendes',
    isMsgPending: false,
    fullName: 'Rafaella Mendes',
  },
  {
    id: 4,
    img: images.friend4,
    name: 'Ivana Cajina',
    isMsgPending: false,
    fullName: 'Ivana Cajina',
  },
  {
    id: 5,
    img: images.friend5,
    name: 'Ivana Cahna',
    fullName: 'Ivana Cahna',
    isMsgPending: true,
  },
  {
    id: 6,
    img: images.friend6,
    name: 'Matheus Ferro',
    fullName: 'Matheus Ferro',
    isMsgPending: false,
  },
  {
    id: 7,
    img: images.friend7,
    name: 'Houcine Ncib',
    fullName: 'Houcine Ncib',
    isMsgPending: false,
  },
  {
    id: 8,
    img: images.friend8,
    name: 'Mathues Ferreero',
    fullName: 'Mathues Ferreero',
    isMsgPending: true,
  },
];

export const chatData = [
  {
    id: 1,
    message: 'Hi Theresa, good morning 😄',
    time: '12:00',
    type: 'sender',
  },
  {
    id: 2,
    message: 'Hi there, good morning! How are you?',
    time: '12:01',
    type: 'receiver',
  },
  {
    id: 3,
    message: 'I am doing well, thanks for asking 😊',
    time: '12:02',
    type: 'sender',
  },
  {
    id: 4,
    message: "That's great to hear! What are your plans for the day?",
    time: '12:03',
    type: 'receiver',
  },
  {
    id: 5,
    message:
      'I have a few meetings scheduled, but otherwise just working from home. How about you?',
    time: '12:04',
    type: 'sender',
  },
  {
    id: 1,
    message: 'Hi Theresa, good morning 😄',
    time: '12:00',
    type: 'sender',
  },
  {
    id: 2,
    message: 'Hi there, good morning! How are you?',
    time: '12:01',
    type: 'receiver',
  },
  {
    id: 3,
    message: 'I am doing well, thanks for asking 😊',
    time: '12:02',
    type: 'sender',
  },
  {
    id: 4,
    message: "That's great to hear! What are your plans for the day?",
    time: '12:03',
    type: 'receiver',
  },
  {
    id: 5,
    message:
      'I have a few meetings scheduled, but otherwise just working from home. How about you?',
    time: '12:04',
    type: 'sender',
  },
  {
    id: 1,
    message: 'Hi Theresa, good morning 😄',
    time: '12:00',
    type: 'sender',
  },
  {
    id: 2,
    message: 'Hi there, good morning! How are you?',
    time: '12:01',
    type: 'receiver',
  },
  {
    id: 3,
    message: 'I am doing well, thanks for asking 😊',
    time: '12:02',
    type: 'sender',
  },
  {
    id: 4,
    message: "That's great to hear! What are your plans for the day?",
    time: '12:03',
    type: 'receiver',
  },
  {
    id: 5,
    message:
      'I have a few meetings scheduled, but otherwise just working from home. How about you?',
    time: '12:04',
    type: 'sender',
  },
];

export const cardList = [
  {
    imgDark: images.visaCardDark1,
    imgLight: images.visaCardLight1,
  },
  {
    imgDark: images.visaCardDark2,
    imgLight: images.visaCardLight2,
  },
  {
    imgDark: images.visaCardLight3,
    imgLight: images.visaCardLight3,
  },
];

export const AddcardList = [
  {
    imgDark: images.visaCardDark1,
    imgLight: images.visaCardLight1,
  },
  {
    imgDark: images.visaCardDark2,
    imgLight: images.visaCardLight2,
  },
  {
    imgDark: images.visaCardLight3,
    imgLight: images.visaCardLight3,
  },
];

export const voucherList = [
  {
    imgDark: images.voucherDark,
    imgLight: images.voucherLight,
    title: 'Reduce 10%',
    des: 'For you to quickly book events.',
    date: 'Expiry date: 12 hours left',
  },
  {
    imgDark: images.voucherDark,
    imgLight: images.voucherLight,
    title: 'Reduce 10%',
    des: 'For you to quickly book events.',
    date: 'Expiry date: 12 hours left',
  },
  {
    imgDark: images.voucherDark,
    imgLight: images.voucherLight,
    title: 'Reduce 10%',
    des: 'For you to quickly book events.',
    date: 'Expiry date: 12 hours left',
  },
  {
    imgDark: images.voucherDark,
    imgLight: images.voucherLight,
    title: 'Reduce 10%',
    des: 'For you to quickly book events.',
    date: 'Expiry date: 12 hours left',
  },
  {
    imgDark: images.voucherDark,
    imgLight: images.voucherLight,
    title: 'Reduce 10%',
    des: 'For you to quickly book events.',
    date: 'Expiry date: 12 hours left',
  },
];

export const recentlyCardList = [
  {
    imgDark: images.visaCardDark2,
    imgLight: images.visaCardLight2,
  },
  {
    imgDark: images.visaCardDark1,
    imgLight: images.visaCardLight1,
  },
];
