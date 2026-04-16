import { useState } from "react";
import { useNavigate } from "react-router-dom";
import "../assets/style/Register.css";
import nkar from "../assets/images/frChating.webp";
import Button from "../components/Button.jsx";
import Inp from "../components/Inp.jsx";

function Register() {
  const navigate = useNavigate();

  const [formData, setFormData] = useState({
    fullName: "",
    email: "",
    phone: "",
    username: "",
    password: "",
    confirmPassword: ""
  });

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData({
      ...formData,
      [name]: value
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();

    if (formData.password !== formData.confirmPassword) {
      alert("Passwords don't match");
      return;
    }

    try {
      const res = await fetch(
        "http://localhost/student_chat/backend/app/controllers/Auth.php?action=register",
        {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify(formData)
        }
      );

      // const data = await res.json();

      const text = await res.text();
      console.log(text);
      const data = JSON.parse(text);

      if (data.success) {
        alert("Registration successful!");
        navigate("/login"); // redirect to login page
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
      <div className="login-section">
        <div className="login-box">

          <h2>Register</h2>
          <p>Create your account</p>

          <form onSubmit={handleSubmit}>
            <Inp
              type="text"
              name="fullName"
              placeholder="Full Name"
              value={formData.fullName}
              onChange={handleChange}
              required
            />
            <Inp
              type="email"
              name="email"
              placeholder="Email"
              value={formData.email}
              onChange={handleChange}
              required
            />
            <Inp
              type="number"
              name="phone"
              placeholder="Phone Number"
              value={formData.phone}
              onChange={handleChange}
            />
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
            <Inp
              type="password"
              name="confirmPassword"
              placeholder="Confirm Password"
              value={formData.confirmPassword}
              onChange={handleChange}
              required
            />

            <Button text="Sign Up" type="submit" className="login-btn" />
          </form>

          <div className="signup">
            <span>Already have an account?</span>
            <Button text="Login" onClick={() => navigate("/login")} />
          </div>

        </div>
      </div>

      <div className="welcome-section">
        <div className="welcome-text">
          <h1>Welcome to <br /> student chat</h1>
          <p>Register to start chatting</p>
        </div>
        <img src={nkar} className="photo" alt="photo" />
      </div>
    </div>
  );
}

export default Register;