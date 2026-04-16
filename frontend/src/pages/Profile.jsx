import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import "../assets/style/Profile.css";
import Button from "../components/Button.jsx";

function Profile() {
  const navigate = useNavigate();

  const [user, setUser] = useState(null);
  const [editMode, setEditMode] = useState(false);

  const [form, setForm] = useState({
    full_name: "",
    email: "",
    username: ""
  });

  useEffect(() => {
    const storedUser = JSON.parse(localStorage.getItem("user"));

    if (!storedUser) {
      navigate("/login");
      return;
    }

    setUser(storedUser);
    setForm({
      full_name: storedUser.full_name,
      email: storedUser.email,
      username: storedUser.username
    });
  }, [navigate]);

  const handleChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const updateProfile = async () => {
    try {
      const res = await fetch(
        "http://localhost/student_chat/backend/app/controllers/Auth.php?action=updateProfile",
        {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({
            ...form,
            id: user.id
          })
        }
      );

      const data = await res.json();

      if (data.success) {
        alert("Profile updated!");
        const updatedUser = { ...user, ...form };
        setUser(updatedUser);
        localStorage.setItem("user", JSON.stringify(updatedUser));
        setEditMode(false);
      } else {
        alert(data.message);
      }
    } catch (error) {
      console.error(error);
      alert("Server error");
    }
  };

  if (!user) return null;

  return (
    <div className="profile-container">
      <div className="profile-card">
        <h2 className="profile-title">My Profile</h2>

        {!editMode ? (
          <div className="profile-info">
            <div className="avatar">
              {user.full_name?.charAt(0).toUpperCase()}
            </div>

            <p><span>Full Name:</span> {user.full_name}</p>
            <p><span>Username:</span> {user.username}</p>
            <p><span>Email:</span> {user.email}</p>
            <p><span>Created:</span> {user.created_at}</p>

            <div className="profile-buttons">
              <Button
                text="Edit Profile"
                className="btn-primary"
                onClick={() => setEditMode(true)}
              />
              <Button
                text="Back to Chat"
                className="btn-secondary"
                onClick={() => navigate("/chat")}
              />
            </div>
          </div>
        ) : (
          <div className="profile-form">
            <input
              name="full_name"
              value={form.full_name}
              onChange={handleChange}
              placeholder="Full Name"
            />
            <input
              name="email"
              value={form.email}
              onChange={handleChange}
              placeholder="Email"
            />
            <input
              name="username"
              value={form.username}
              onChange={handleChange}
              placeholder="Username"
            />

            <div className="profile-buttons">
              <Button
                text="Save"
                className="btn-primary"
                onClick={updateProfile}
              />
              <Button
                text="Cancel"
                className="btn-secondary"
                onClick={() => setEditMode(false)}
              />
            </div>
          </div>
        )}
      </div>
    </div>
  );
}

export default Profile;