import { useState, useEffect } from "react";
import { useNavigate } from "react-router-dom";
import "../assets/style/Chat.css";

function Chat() {
  const navigate = useNavigate();
  const user = JSON.parse(localStorage.getItem("user"));

  const [friends, setFriends] = useState([]);
  const [messages, setMessages] = useState([]);
  const [selectedFriend, setSelectedFriend] = useState(null);
  const [text, setText] = useState("");
  const [users, setUsers] = useState([]);
  const [requests, setRequests] = useState([]);

  const logout = () => {
    localStorage.removeItem("user");
    navigate("/login");
  };

  const goToProfile = () => {
    navigate("/profile");
  };

  useEffect(() => {
    if (!user?.id) return;

    fetch(`http://localhost/student_chat/backend/app/controllers/Friend.php?action=getFriends&user_id=${user.id}`)
      .then(res => res.json())
      .then(data => {
        console.log("FRIENDS API:", data);
        setFriends(data.data || []);
      })
      .catch(err => {
        console.log("FRIENDS ERROR:", err);
        setFriends([]);
      });
  }, []);

  const openChat = (friend) => {
    setSelectedFriend(friend);

    fetch(`http://localhost/student_chat/backend/app/controllers/Message.php?action=getMessages&sender=${user.id}&receiver=${friend.id}`)
      .then(res => res.json())
      .then(data => {
        console.log("MESSAGES API:", data);
        setMessages(data.data || []);
      })
      .catch(err => {
        console.log("MESSAGES ERROR:", err);
        setMessages([]);
      });
  };

  const sendMessage = () => {
    if (!text.trim() || !selectedFriend) return;

    fetch("http://localhost/student_chat/backend/app/controllers/Message.php?action=sendMessage", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        sender: user.id,
        receiver: selectedFriend.id,
        message: text
      })
    }).then(() => {
      setText();
      openChat(selectedFriend);
    });
  };
  useEffect(() => {
    fetch(`http://localhost/student_chat/backend/app/controllers/Friend.php?action=getUsers&user_id=${user.id}`)
      .then(res => res.json())
      .then(data => setUsers(data.data || []));
  }, []);

  useEffect(() => {
    fetch(`http://localhost/student_chat/backend/app/controllers/FriendRequest.php?action=get&user_id=${user.id}`)
      .then(res => res.json())
      .then(data => setRequests(data.data || []));
  }, []);

  const sendRequest = (receiverId) => {
    fetch("http://localhost/student_chat/backend/app/controllers/FriendRequest.php?action=send", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        sender: user.id,
        receiver: receiverId
      })
    });
  };

  const accept = (r) => {
    fetch("http://localhost/student_chat/backend/app/controllers/FriendRequest.php?action=accept", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(r)
    });
  };

  const reject = (id) => {
    fetch("http://localhost/student_chat/backend/app/controllers/FriendRequest.php?action=reject", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id })
    });
  };

  return (
    <div className="chat-container">

      {/* LEFT SIDE */}
      <div className="chat-sidebar">

        <div className="sidebar-header">
          <h2>{user?.username}</h2>

          <div className="sidebar-buttons">
            <button onClick={goToProfile}>Profile</button>
            <button onClick={logout}>Logout</button>
          </div>
        </div>

        {/* 🔥 NEW: FRIEND REQUESTS */}
        <div className="requests-box">
          <h4>Friend Requests</h4>

          {(Array.isArray(requests) ? requests : []).map(r => (
            <div key={r.id} className="request-item">
              {r.username}

              <button onClick={() => accept(r)}>✔</button>
              <button onClick={() => reject(r.id)}>❌</button>
            </div>
          ))}
        </div>

        {/* 🔥 NEW: USERS LIST */}
        <div className="users-box">
          <h4>Users</h4>

          {(Array.isArray(users) ? users : []).map(u => (
            <div key={u.id} className="user-item">
              {u.username}
              <button onClick={() => sendRequest(u.id)}>Add</button>
            </div>
          ))}
        </div>

        {/* 👇 EXISTING FRIENDS (keep last) */}
        <div className="friends-list">
          {(Array.isArray(friends) ? friends : []).map((f) => (
            <div
              key={f.id}
              className={`friend ${selectedFriend?.id === f.id ? "active" : ""}`}
              onClick={() => openChat(f)}
            >
              {f.username}
            </div>
          ))}
        </div>

      </div>


    </div>
  );
}

export default Chat;