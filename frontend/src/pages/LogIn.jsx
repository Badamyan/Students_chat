import { useState } from "react";
import { useNavigate } from "react-router-dom";
import Button from "../components/Button.jsx";
import Inp from "../components/Inp.jsx";
import "../assets/style/Register.css";
import nkar from "../assets/images/frChating.webp";

function Login() {
  const navigate = useNavigate();

  const [formData, setFormData] = useState({
    username: "",
    password: ""
  });

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();

    try {
      const res = await fetch(
        "http://localhost/student_chat/backend/app/controllers/Auth.php?action=login",
        {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify(formData)
        }
      );

      const data = await res.json();

      if (data.success) {
        // 💾 save user to localStorage
        localStorage.setItem("user", JSON.stringify(data.user));

        // navigate to chat page
        navigate("/chat");
      } else {
        alert(data.message);
      }

    } catch (error) {
      console.error(error);
      alert("Server error");
    }
  };

  return (
    <div className="container">
      {/* LEFT LOGIN */}
      <div className="login-section">
        <div className="login-box">

          <h2>Login</h2>
          <p>Enter your account details</p>

          <form onSubmit={handleSubmit}>
            <Inp
              type="text"
              name="username"
              placeholder="Username"
              value={formData.username}
              onChange={handleChange}
              required
            />
            <Inp
              type="password"
              name="password"
              placeholder="Password"
              value={formData.password}
              onChange={handleChange}
              required
            />

            <Button text="Login" type="submit" className="login-btn" />
          </form>

          <div className="signup">
            <span>Don't have an account?</span>
            <Button text="Sign Up" onClick={() => navigate("/")} />
          </div>

        </div>
      </div>

      {/* RIGHT WELCOME */}
      <div className="welcome-section">
        <div className="welcome-text">
          <h1>Welcome Back!</h1>
          <p>Login to continue chatting</p>
        </div>
        <img src={nkar} className="photo" alt="photo" />
      </div>
    </div>
  );
}

export default Login;