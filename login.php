<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>AyuSangraha | Login</title>
  <script src="https://accounts.google.com/gsi/client" async defer></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f8ff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
      width: 400px;
      text-align: center;
    }

    h2 {
      color: #114d7a;
      margin-bottom: 20px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input[type="email"],
    input[type="password"] {
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    .login-button {
      padding: 10px;
      background-color: #1261a0;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }

    .login-button:hover {
      background-color: #0e4c7f;
    }

    .google-login-wrapper {
      display: flex;
      justify-content: center;
      margin-top: 40px;
    }

    .g_id_signin {
      width: 100% !important;
      max-width: 100% !important;
      display: flex;
      justify-content: center;
    }

    .back-button {
      margin-top: 30px;
      padding: 10px 20px;
      background-color: #1261a0;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .back-button:hover {
      background-color: #0e4c7f;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Login</h2>

    <!-- Custom Login Form -->
    <form onsubmit="loginFormHandler(event)">
      <input type="email" placeholder="Email" required />
      <input type="password" placeholder="Password" required />
      <button class="login-button" type="submit" href="dashboard.php">Login</button>
    </form>

    <!-- Google Login Section -->
    <div id="g_id_onload"
         data-client_id="205457581683-iaeqfia2l3pddl49v2ot0hccmig67ftc.apps.googleusercontent.com"
         data-context="signin"
         data-ux_mode="popup"
         data-callback="handleCredentialResponse"
         data-auto_prompt="false">
    </div>

    <div class="g_id_signin"
         data-type="standard"
         data-shape="rectangular"
         data-theme="outline"
         data-text="signin_with"
         data-size="large"
         data-logo_alignment="left">
    </div>

    <!-- Back to home -->
    <button class="back-button" onclick="window.location.href='dashboard.php'">Back</button>
  </div>

  <script>
    function loginFormHandler(event) {
      event.preventDefault();
      alert("Custom login submitted. You can connect this to your backend logic.");
      // Example: Collect form values and send to backend
      // const email = event.target[0].value;
      // const password = event.target[1].value;
      // Send to server via fetch() or AJAX
    }

    function handleCredentialResponse(response) {
      const decoded = parseJwt(response.credential);
      console.log("ID Token:", response.credential);
      console.log("Decoded User Info:", decoded);

      alert("Welcome, " + decoded.name);
      // window.location.href = 'dashboard.html';
    }

    function parseJwt(token) {
      const base64Url = token.split('.')[1];
      const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
      const jsonPayload = decodeURIComponent(atob(base64).split('').map(function(c) {
        return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
      }).join(''));
      return JSON.parse(jsonPayload);
    }
  </script>
</body>
</html>



