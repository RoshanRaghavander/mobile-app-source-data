


// DOM Elements
let conversationList;
let conversationSearch;
let messageContainer;
let emptyState;
let chatInterface;
let chatHeader;
let messageList;
let messageForm;
let messageInput;

// Current state
const state = {
  conversations: [],
  currentConversation: null,
  messages: {},
  me: {
    id: firebaseUid,
    name: 'Loading...',
    avatar: appData?.defaultImage || '/images/default_icon_user.png'
  }
};

// Function to initialize the page
function initInboxPage() {
  // Get DOM elements
  conversationList = document.getElementById('conversationList');
  conversationSearch = document.getElementById('conversationSearch');
  messageContainer = document.getElementById('messageContainer');
  emptyState = document.getElementById('emptyState');
  chatInterface = document.getElementById('chatInterface');
  chatHeader = document.getElementById('chatHeader');
  messageList = document.getElementById('messageList');
  messageForm = document.getElementById('messageForm');
  messageInput = document.getElementById('messageInput');
  
  // Set up event listeners
  initEventListeners();
  
  // Load current user data
  loadCurrentUser();
  
  // Load conversations
  loadConversations();
  
  // Check URL params for direct conversation
  checkUrlParamsForConversation();
}

// Function to load current user data
function loadCurrentUser() {
  db.collection('users').doc(state.me.id).get().then((doc) => {
    if (doc.exists) {
      const userData = doc.data();
      state.me = {
        id: doc.id,
        name: userData.firstName + ' ' + userData.lastName || 'User',
        avatar: userData.profilePic ||  appData?.defaultImage || '/images/default_icon_user.png'
      };
    }
  });
}

// Function to initialize event listeners
function initEventListeners() {
  // Conversation search
  if (conversationSearch) {
    conversationSearch.addEventListener('input', handleConversationSearch);
  }
  
  // Message form submission
  if (messageForm) {
    messageForm.addEventListener('submit', (e) => {
      e.preventDefault();
      handleSendMessage();
    });
  }
}

// Function to load conversations from Firestore
/* function loadConversations() {
  db.collection('chat')
    .doc(state.me.id)
    .collection('inbox')
    .orderBy('timestamp', 'desc')
    .onSnapshot((querySnapshot) => {
      // Create a temporary map to track existing conversations
      const existingConversations = new Map();
      state.conversations.forEach(conv => existingConversations.set(conv.id, conv));
      
      querySnapshot.forEach((doc) => {
        const inboxData = doc.data();
        // If conversation already exists, update it
        if (existingConversations.has(doc.id)) {
          const existingConv = existingConversations.get(doc.id);
          existingConv.lastMessage = {
            text: inboxData.lastMessage || '',
            timestamp: inboxData.timestamp?.toDate()?.toISOString() || new Date().toISOString(),
            isRead: inboxData.seen || false
          };
          existingConv.unreadCount = inboxData.seen ? 0 : 1;
        } else {
          // Otherwise, load the new conversation
          loadConversationUser(inboxData, doc.id);
        }
      });
      
      // Remove any conversations that no longer exist
      state.conversations = state.conversations.filter(conv => {
        return querySnapshot.docs.some(doc => doc.id === conv.id);
      });
      
      renderConversations();
    }, (error) => {
      console.error("Error loading conversations:", error);
    });
} */
// Function to load conversations from Firestore
function loadConversations() {
  db.collection('chat')
    .doc(state.me.id)
    .collection('inbox')
    .orderBy('timestamp', 'desc')
    .onSnapshot((querySnapshot) => {
      // Create a temporary map to track existing conversations
      const existingConversations = new Map();
      state.conversations.forEach(conv => existingConversations.set(conv.id, conv));
      
      // Track which conversations we've seen in this snapshot
      const seenConversations = new Set();
      
      querySnapshot.forEach((doc) => {
        seenConversations.add(doc.id);
        const inboxData = doc.data();
        
        // If conversation already exists, update it
        if (existingConversations.has(doc.id)) {
          const existingConv = existingConversations.get(doc.id);
          existingConv.lastMessage = {
            text: inboxData.lastMessage || '',
            timestamp: inboxData.timestamp?.toDate()?.toISOString() || new Date().toISOString(),
            isRead: inboxData.seen || false
          };
          
          // Don't set unreadCount here - we'll calculate it properly in a separate function
          // existingConv.unreadCount = inboxData.seen ? 0 : 1;
        } else {
          // Otherwise, load the new conversation
          loadConversationUser(inboxData, doc.id);
        }
      });
      
      // Keep conversations that either:
      // 1. Are in the inbox snapshot (have real messages)
      // 2. Are the current conversation (even if no messages yet)
      state.conversations = state.conversations.filter(conv => {
        return seenConversations.has(conv.id) || 
               (state.currentConversation && state.currentConversation.id === conv.id);
      });
      
      // After we have all conversations, load unread counts for each
      loadUnreadCounts();
      
    }, (error) => {
      console.error("Error loading conversations:", error);
    });
}

// Function to load user data for a conversation
function loadConversationUser(inboxData, userId) {
  db.collection('users').doc(userId).get().then((userDoc) => {
    if (userDoc.exists) {
      const userData = userDoc.data();
      const conversation = {
        id: userId,
        user: {
          id: userId,
          name: userData.firstName + ' ' + userData.lastName || 'User',
          avatar: userData.profilePic || appData.defaultImage,
          email: userData.email
        },
        lastMessage: {
          text: inboxData.lastMessage || '',
          timestamp: inboxData.timestamp?.toDate()?.toISOString() || new Date().toISOString(),
          isRead: inboxData.seen || false
        },
        unreadCount: inboxData.seen ? 0 : 1
      };
      
      state.conversations.push(conversation);
      renderConversations();
      
      // Load messages if this is the current conversation
      if (state.currentConversation && state.currentConversation.id === userId) {
        loadMessages(userId);
      }
    }
  });
}

// Function to load messages for a conversation
function loadMessages(conversationId) {
  db.collection('chat')
    .doc(state.me.id)
    .collection(conversationId)
    .orderBy('timestamp', 'desc')
    .onSnapshot((querySnapshot) => {
      state.messages[conversationId] = [];
      
      querySnapshot.forEach((doc) => {
        const messageData = doc.data();
        
        const message = {
          id: doc.id,
          sender: messageData.senderId,
          text: messageData.message || '',
          timestamp: messageData.timestamp?.toDate()?.toISOString() || new Date().toISOString(),
          isRead: messageData.seen || false
        };
        
        state.messages[conversationId].push(message);
        
        // Mark as read if it's a received message
        if (message.sender !== state.me.id && !message.isRead) {
          markMessageAsRead(conversationId, doc.id);
        }
      });
      
      renderMessages();
    }, (error) => {
      console.error("Error loading messages:", error);
    });
}

// Function to mark a message as read
function markMessageAsRead(conversationId, messageId) {
  const batch = db.batch();
  
  // Update in sender's collection
  const senderRef = db.collection('chat')
    .doc(state.me.id)
    .collection(conversationId)
    .doc(messageId);
  batch.update(senderRef, { seen: true });
  
  // Update in receiver's collection
  const receiverRef = db.collection('chat')
    .doc(conversationId)
    .collection(state.me.id)
    .doc(messageId);
  batch.update(receiverRef, { seen: true });
  
  // For inbox, we need to check if there are any remaining unread messages
  // We'll do this after marking this message as read
  batch.commit().then(() => {
    console.log("Message marked as read");
    
    // Check if there are any remaining unread messages from the other user
    db.collection('chat')
      .doc(state.me.id)
      .collection(conversationId)
      .where('seen', '==', false)
      .where('senderId', '!=', state.me.id)
      .get()
      .then((querySnapshot) => {
        const hasUnreadMessages = querySnapshot.size > 0;
        
        // Update inbox seen status
        return db.collection('chat')
          .doc(state.me.id)
          .collection('inbox')
          .doc(conversationId)
          .update({ seen: !hasUnreadMessages });
      })
      .then(() => {
        // Update local state
        const conversation = state.conversations.find(c => c.id === conversationId);
        if (conversation) {
          // Recalculate unread count
          db.collection('chat')
            .doc(state.me.id)
            .collection(conversationId)
            .where('seen', '==', false)
            .where('senderId', '!=', state.me.id)
            .get()
            .then((querySnapshot) => {
              conversation.unreadCount = querySnapshot.size;
              renderConversations();
            });
        }
      })
      .catch((error) => {
        console.error("Error updating inbox after marking as read:", error);
      });
  }).catch((error) => {
    console.error("Error marking messages as read:", error);
  });
}

// Function to render conversations
function renderConversations() {
  if (!conversationList) return;
  
  // Clear existing conversations
  conversationList.innerHTML = '';
  
  if (state.conversations.length === 0) {
    conversationList.innerHTML = `
      <div class="empty-state">
        <div class="empty-state-text">No conversations</div>
      </div>
    `;
    return;
  }
  
  // Create HTML for each conversation
  state.conversations.forEach(conversation => {
    const conversationItem = document.createElement('div');
    conversationItem.className = 'conversation-item';
    conversationItem.setAttribute('data-conversation-id', conversation.id);
    
    if (state.currentConversation && state.currentConversation.id === conversation.id) {
      conversationItem.classList.add('active');
    }
    
    const lastMessageTime = new Date(conversation.lastMessage.timestamp);
    const now = new Date();
    const isToday = lastMessageTime.toDateString() === now.toDateString();
    const isYesterday = new Date(now - 86400000).toDateString() === lastMessageTime.toDateString();
    
    let timeDisplay;
    if (isToday) {
      timeDisplay = formatTime(lastMessageTime);
    } else if (isYesterday) {
      timeDisplay = 'Yesterday';
    } else {
      timeDisplay = formatDate(lastMessageTime);
    }
    
    conversationItem.innerHTML = `
      <div class="chat-avatar">
          <img src="${conversation.user.avatar}" alt="${conversation.user.name}">
        </div>
        <div style="width: -webkit-fill-available;">
      <div class="conversation-header">
        <div class="conversation-name">${conversation.user.name}</div>
        <div class="conversation-time">${timeDisplay}</div>
      </div>
      <div class="conversation-meta">
        <div class="conversation-preview">${conversation.lastMessage.text}</div>
        ${conversation.unreadCount > 0 ? `<div class="unread-badge">${conversation.unreadCount}</div>` : ''}
      </div>
    </div>
    `;
    
    // Add event listener to conversation item
    conversationItem.addEventListener('click', () => {
      handleConversationClick(conversation.id);
    });
    
    conversationList.appendChild(conversationItem);
  });
}

// Function to render messages
function renderMessages() {
  if (!messageList || !state.currentConversation) return;
  
  // Clear existing messages
  messageList.innerHTML = '';
  
  // Get messages for current conversation
  const conversationId = state.currentConversation.id;
  let messages = state.messages[conversationId] || [];
  messages = messages.sort((a, b) => new Date(a.timestamp) - new Date(b.timestamp));
  
  if (messages.length === 0) {
    messageList.innerHTML = `
      <div class="empty-messages">
        <p>No messages yet. Start the conversation!</p>
      </div>
    `;
    return;
  }
  
  // Group messages by date
  const messagesByDate = {};
  messages.forEach(message => {
    const messageDate = new Date(message.timestamp).toDateString();
    if (!messagesByDate[messageDate]) {
      messagesByDate[messageDate] = [];
    }
    messagesByDate[messageDate].push(message);
  });
  
  // Create HTML for each message group
  Object.keys(messagesByDate).forEach(date => {
    const dateGroup = document.createElement('div');
    dateGroup.className = 'message-date-group';
    
    const dateHeader = document.createElement('div');
    dateHeader.className = 'message-date-header';
    
    const now = new Date();
    const messageDate = new Date(date);
    const isToday = messageDate.toDateString() === now.toDateString();
    const isYesterday = new Date(now - 86400000).toDateString() === messageDate.toDateString();
    
    let dateDisplay;
    if (isToday) {
      dateDisplay = 'Today';
    } else if (isYesterday) {
      dateDisplay = 'Yesterday';
    } else {
      dateDisplay = formatDate(messageDate);
    }
    
    dateHeader.innerText = dateDisplay;
    dateGroup.appendChild(dateHeader);
    
    // Create HTML for each message
    messagesByDate[date].forEach(message => {
      const messageItem = document.createElement('div');
      messageItem.className = `message-item ${message.sender === state.me.id ? 'sent' : 'received'}`;
      
      const messageTime = new Date(message.timestamp);
      const formattedTime = formatTime(messageTime);
      
      let avatarImg;
      if (message.sender === state.me.id) {
        avatarImg = state.me.avatar;
      } else {
        avatarImg = state.currentConversation.user.avatar;
      }
      
      messageItem.innerHTML = `
        <div class="message-avatar">
          <img src="${avatarImg}" alt="Avatar">
        </div>
        <div class="message-bubble">
          <div class="message-text">${message.text}</div>
          <div class="message-time">${formattedTime}</div>
        </div>
      `;
      
      dateGroup.appendChild(messageItem);
    });
    
    messageList.appendChild(dateGroup);
  });
  
  // Scroll to bottom
  messageList.scrollTop = messageList.scrollHeight;
}

// Function to render chat header
function renderChatHeader() {
  if (!chatHeader || !state.currentConversation) return;
  
  const user = state.currentConversation.user;
  
  chatHeader.innerHTML = `
    <div class="chat-avatar">
      <img src="${user.avatar}" alt="${user.name}">
    </div>
    <div class="chat-user-info">
      <div class="chat-username">${user.name}</div>
      <div class="chat-status">
        <span class="fa fa-envelope" style="margin-right: 7px;"></span>
        ${user.email}
      </div>
    </div>
  `;
}

// Function to handle conversation click
function handleConversationClick(conversationId) {
  // Find the conversation
  const conversation = state.conversations.find(c => c.id === conversationId);
  if (!conversation) return;
  
  // Set current conversation
  state.currentConversation = conversation; 
  
  // Load messages for this conversation
  loadMessages(conversationId);
  
  // Update UI
  updateUI();
}

// Function to handle conversation search
function handleConversationSearch(event) {
  const searchTerm = event.target.value.toLowerCase();
  
  // If search term is empty, show all conversations
  if (!searchTerm) {
    renderConversations();
    return;
  }
  
  // Filter conversations
  const filteredConversations = state.conversations.filter(conversation => {
    return (
      conversation.user.name.toLowerCase().includes(searchTerm) ||
      conversation.lastMessage.text.toLowerCase().includes(searchTerm)
    );
  });
  
  // Update state temporarily
  const originalConversations = state.conversations;
  state.conversations = filteredConversations;
  
  // Render filtered conversations
  renderConversations();
  
  // Restore original conversations
  state.conversations = originalConversations;
}

// Function to handle sending a message
/* function handleSendMessage() {
  if (!messageInput || !state.currentConversation) return;
  
  const text = messageInput.value.trim();
  if (!text) return;
  
  // Clear input
  messageInput.value = '';
  
  // Create message data
  const messageId = db.collection('chat').doc().id;
  const timestamp = firebase.firestore.FieldValue.serverTimestamp();
  
  // Create message object for sender
  const senderMessage = {
    chatID: messageId,
    message: text,
    receiverId: state.currentConversation.id,
    seen: false,
    senderId: state.me.id,
    timestamp: timestamp,
    type: "text"
  };
  
  // Create message object for receiver
  const receiverMessage = {
    chatID: messageId,
    message: text,
    receiverId: state.currentConversation.id,
    seen: false,
    senderId: state.me.id,
    timestamp: timestamp,
    type: "text"
  };
  
  // Create inbox updates
  const senderInbox = {
    archive: false,
    lastMessage: text,
    mediaUrl: "",
    receiverId: state.currentConversation.id,
    seen: true,
    senderId: state.me.id,
    timestamp: timestamp,
    type: "text"
  };
  
  const receiverInbox = {
    archive: false,
    lastMessage: text,
    mediaUrl: "",
    receiverId: state.currentConversation.id,
    seen: false,
    senderId: state.me.id,
    timestamp: timestamp,
    type: "text"
  };
  
  // Create a batch write
  const batch = db.batch();
  
  // Add message to sender's collection
  const senderRef = db.collection('chat')
    .doc(state.me.id)
    .collection(state.currentConversation.id)
    .doc(messageId);
  batch.set(senderRef, senderMessage);
  
  // Add message to receiver's collection
  const receiverRef = db.collection('chat')
    .doc(state.currentConversation.id)
    .collection(state.me.id)
    .doc(messageId);
  batch.set(receiverRef, receiverMessage);
  
  // Update sender's inbox
  const senderInboxRef = db.collection('chat')
    .doc(state.me.id)
    .collection('inbox')
    .doc(state.currentConversation.id);
  batch.set(senderInboxRef, senderInbox);
  
  // Update receiver's inbox
  const receiverInboxRef = db.collection('chat')
    .doc(state.currentConversation.id)
    .collection('inbox')
    .doc(state.me.id);
  batch.set(receiverInboxRef, receiverInbox);
  
  // Commit the batch
  batch.commit().then(() => {
    console.log("Message sent successfully");
    
    // Send notification
    sendNotification(text);
  }).catch((error) => {
    console.error("Error sending message:", error);
  });
} */
// Function to handle sending a message
function handleSendMessage() {
  if (!messageInput || !state.currentConversation) return;
  
  const text = messageInput.value.trim();
  if (!text) return;
  
  // Clear input
  messageInput.value = '';
  
  // Create message data
  const messageId = db.collection('chat').doc().id;
  const timestamp = firebase.firestore.FieldValue.serverTimestamp();
  const now = new Date().toISOString();
  
  // Create message object for sender
  const senderMessage = {
    chatID: messageId,
    message: text,
    receiverId: state.currentConversation.id,
    seen: false,
    senderId: state.me.id,
    timestamp: timestamp,
    type: "text"
  };
  
  // Create message object for receiver
  const receiverMessage = {
    chatID: messageId,
    message: text,
    receiverId: state.currentConversation.id,
    seen: false,
    senderId: state.me.id,
    timestamp: timestamp,
    type: "text"
  };
  
  // Create inbox updates
  const senderInbox = {
    archive: false,
    lastMessage: text,
    mediaUrl: "",
    receiverId: state.currentConversation.id,
    seen: true,
    senderId: state.me.id,
    timestamp: timestamp,
    type: "text"
  };
  
  const receiverInbox = {
    archive: false,
    lastMessage: text,
    mediaUrl: "",
    receiverId: state.currentConversation.id,
    seen: false,
    senderId: state.me.id,
    timestamp: timestamp,
    type: "text"
  };
  
  // Create a batch write
  const batch = db.batch();
  
  // Add message to sender's collection
  const senderRef = db.collection('chat')
    .doc(state.me.id)
    .collection(state.currentConversation.id)
    .doc(messageId);
  batch.set(senderRef, senderMessage);
  
  // Add message to receiver's collection
  const receiverRef = db.collection('chat')
    .doc(state.currentConversation.id)
    .collection(state.me.id)
    .doc(messageId);
  batch.set(receiverRef, receiverMessage);
  
  // Update sender's inbox
  const senderInboxRef = db.collection('chat')
    .doc(state.me.id)
    .collection('inbox')
    .doc(state.currentConversation.id);
  batch.set(senderInboxRef, senderInbox);
  
  // Update receiver's inbox
  const receiverInboxRef = db.collection('chat')
    .doc(state.currentConversation.id)
    .collection('inbox')
    .doc(state.me.id);
  batch.set(receiverInboxRef, receiverInbox);
  
  // Commit the batch
  batch.commit().then(() => {
    console.log("Message sent successfully");
    
    // Add the conversation to the list if it's not already there
    const existsInList = state.conversations.some(c => c.id === state.currentConversation.id);
    if (!existsInList) {
      // Add to conversations list
      state.conversations.unshift({
        id: state.currentConversation.id,
        user: state.currentConversation.user,
        lastMessage: {
          text: text,
          timestamp: now,
          isRead: true
        },
        unreadCount: 0
      });
      
      // Re-render conversations
      renderConversations();
    }
    
    // Add the message to the local state and render
    if (!state.messages[state.currentConversation.id]) {
      state.messages[state.currentConversation.id] = [];
    }
    
    state.messages[state.currentConversation.id].push({
      id: messageId,
      sender: state.me.id,
      text: text,
      timestamp: now,
      isRead: false
    });
    
    renderMessages();
    
    // Send notification
    sendNotification(text);
  }).catch((error) => {
    console.error("Error sending message:", error);
  });
}

// Function to send notification
function sendNotification(message) {
  // In a real app, you would call your notification service
  console.log(`Notification sent to ${state.currentConversation.user.name}: ${message}`);
}

// Function to update UI
function updateUI() {
  if (state.currentConversation) {
    // Show chat interface
    emptyState.classList.add('hidden');
    chatInterface.classList.remove('hidden');
    
    // Render chat header
    renderChatHeader();
    
    // Render messages
    renderMessages();
  } else {
    // Show empty state
    emptyState.classList.remove('hidden');
    chatInterface.classList.add('hidden');
  }
}

// Helper function to format time
function formatTime(date) {
  return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

// Helper function to format date
function formatDate(date) {
  return date.toLocaleDateString([], { month: 'short', day: 'numeric' });
}

// Function to check URL params for conversation
/* function checkUrlParamsForConversation() {
  const urlParams = new URLSearchParams(window.location.search);
  const conversationId = urlParams.get('conversation');
  
  if (conversationId) {
    handleConversationClick(conversationId);
  }
} */
// Function to check URL params for conversation
function checkUrlParamsForConversation() {
  const urlParams = new URLSearchParams(window.location.search);
  const conversationId = urlParams.get('conversation');
  
  if (conversationId) {
    // Check if the conversation exists in our list
    const existingConversation = state.conversations.find(c => c.id === conversationId);
    
    if (existingConversation) {
      // If it exists, just select it
      handleConversationClick(conversationId);
    } else {
      // If it doesn't exist, create a temporary conversation
      createTemporaryConversation(conversationId);
    }
  }
}

// Function to create a temporary conversation for a new user
function createTemporaryConversation(userId) {
  // Show loading state
  emptyState.classList.add('hidden');
  chatInterface.classList.remove('hidden');
  
  // Set a loading state in the chat header
  chatHeader.innerHTML = `
    <div class="chat-avatar">
      <img src="${appData?.defaultImage || '/images/default_icon_user.png'}" alt="Loading...">
    </div>
    <div class="chat-user-info">
      <div class="chat-username">Loading user...</div>
      <div class="chat-status">
        <span class="fa fa-spinner fa-spin" style="margin-right: 7px;"></span>
        Please wait
      </div>
    </div>
  `;
  
  // Clear any existing messages
  messageList.innerHTML = `
    <div class="empty-messages">
      <p>No messages yet. Start the conversation!</p>
    </div>
  `;
  
  // Load the user data
  db.collection('users').doc(userId).get().then((userDoc) => {
    if (userDoc.exists) {
      const userData = userDoc.data();
      
      // Create a temporary conversation object
      const tempConversation = {
        id: userId,
        user: {
          id: userId,
          name: userData.firstName + ' ' + userData.lastName || 'User',
          avatar: userData.profilePic || appData?.defaultImage || '/images/default_icon_user.png',
          email: userData.email
        },
        lastMessage: {
          text: '',
          timestamp: new Date().toISOString(),
          isRead: true
        },
        unreadCount: 0
      };
      
      // Set as current conversation
      state.currentConversation = tempConversation;
      
      // Initialize empty messages array for this conversation
      state.messages[userId] = [];
      
      // Update UI
      renderChatHeader();
      
      // Don't add to conversations list yet - wait until first message is sent
      
    } else {
      // User not found
      showErrorMessage("User not found");
      // Go back to empty state
      emptyState.classList.remove('hidden');
      chatInterface.classList.add('hidden');
    }
  }).catch((error) => {
    console.error("Error loading user:", error);
    showErrorMessage("Error loading user");
    emptyState.classList.remove('hidden');
    chatInterface.classList.add('hidden');
  });
}

// Helper function to show error message
function showErrorMessage(message) {
  // You can implement this based on your existing notification system
  alert(message);
}
// Track unread counts using real-time listeners
let unreadCountListeners = new Map(); // Track active listeners

function loadUnreadCounts() {
  unreadCountListeners.forEach((unsubscribe, conversationId) => {
    unsubscribe();
  });
  unreadCountListeners.clear();
  
  state.conversations.forEach(conversation => {  
    const messagesRef = db.collection('chat')
      .doc(state.me.id)
      .collection(conversation.id);
    
    const unsubscribe = messagesRef.onSnapshot((querySnapshot) => {
      let unreadCount = 0;
      
      querySnapshot.forEach((doc) => {
        const message = doc.data();
       
        if (!message.seen && message.senderId !== state.me.id) {
          unreadCount++;
        }
      });      
      
      conversation.unreadCount = unreadCount;
      
      const inboxRef = db.collection('chat')
        .doc(state.me.id)
        .collection('inbox')
        .doc(conversation.id);
      
      if (unreadCount > 0) {
        inboxRef.update({ seen: false }).catch(error => {
          if (error.code === 'not-found') {
            inboxRef.set({ 
              seen: false, 
              lastMessage: conversation.lastMessage.text || '',
              timestamp: firebase.firestore.FieldValue.serverTimestamp(),
              receiverId: conversation.id,
              senderId: state.me.id
            });
          }
        });
      } else {
        inboxRef.update({ seen: true }).catch(() => {});
      }
      
      if (conversationList && document.getElementById('conversationList')) {
        renderConversations();
      }
    }, (error) => {
      console.error(`Error listening to conversation ${conversation.id}:`, error);
    });
    
    unreadCountListeners.set(conversation.id, unsubscribe);
  });
}

// Initialize on DOMContentLoaded
document.addEventListener('DOMContentLoaded', initInboxPage);