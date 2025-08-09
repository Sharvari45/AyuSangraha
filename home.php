<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>AyuSangraha | Digital Health Portal</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9fcff;
      color: #213547;
    }

    header {
      background-color: #ffffff;
      border-bottom: 1px solid #d9e6f2;
      padding: 15px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    header .logo-section {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    header img {
      height: 60px;
      border-radius: 50%;
    }

    header h1 {
      font-size: 26px;
      color: #1261a0;
    }

    header nav {
      display: flex;
      gap: 30px;
    }

    header nav a {
      text-decoration: none;
      font-weight: 500;
      color: #1261a0;
      font-size: 16px;
      padding: 6px 12px;
      border-radius: 4px;
      transition: background-color 0.2s ease;
    }

    header nav a:hover {
      background-color: #eaf5ff;
    }

    .tagline {
        font-size: 13px;
        font-style: italic;
        color: #5d8ca9;
        margin-top: 4px;
}

    .hero {
      background: linear-gradient(to right, #ebf7ff, #f9ffff);
      padding: 60px 40px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
    }

    .hero-text {
      max-width: 600px;
    }

    .hero-text h2 {
      font-size: 38px;
      color: #114d7a;
      margin-bottom: 20px;
    }

    .hero-text p {
      font-size: 18px;
      color: #2e4859;
      line-height: 1.6;
    }

    .hero img {
        flex-shrink: 0;
        width: 400px;        /* Fixed or desired width */
        height: auto;
        max-height: 350px;
        object-fit: contain;
        margin-left: auto;   /* Pushes image to extreme right */
        border-radius: 10px;

    }


    .features {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
      padding: 60px 40px;
      background-color: #ffffff;
    }

    .card {
        background: #f4faff;
        border: 1px solid #d2e9f7;
        border-radius: 10px;
        width: 280px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease; /* Smooth transition */
    }

    .card:hover {
        transform: scale(1.05); /* Slight zoom on hover */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Optional: stronger shadow on hover */
    }


    .card h3 {
      color: #1261a0;
      margin-bottom: 10px;
    }

    .card img {
      height: 80px;
      margin: 10px 0;
    }

    .card p {
      color: #2c4d5c;
      font-size: 15px;
    }

    .stats {
      background-color: #eaf5ff;
      padding: 40px 20px;
      display: flex;
      justify-content: space-evenly;
      flex-wrap: wrap;
      text-align: center;
    }

    .stats div {
      font-size: 18px;
      font-weight: bold;
      color: #1261a0;
      margin: 10px 20px;
    }

    footer {
      background-color: #1261a0;
      color: white;
      padding: 20px;
      text-align: center;
      font-size: 14px;
    }

    @media (max-width: 768px) {
      .hero {
        flex-direction: column;
        text-align: center;
      }

      header {
        flex-direction: column;
        gap: 10px;
      }

      header nav {
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
      }
    }
  </style>
</head>
<body>

  <header>
  <div class="logo-section">
    <img src="logo.png" alt="AyuSangraha Logo" />
    <div>
      <h1>AyuSangraha</h1>
      <p class="tagline">आरोग्यं परमं भाग्यं – Health is the Greatest Fortune</p>
    </div>
  </div>
  <nav>
    <a href="home.php">Home</a>
    <a href="#">About</a>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
  </nav>
</header>

  <section class="hero">
    <div class="hero-text">
      <h2>Your Health, All in One Place</h2>
      <p>
        AyuSangraha is your digital health companion that securely stores your medical records, reports, and history in one place.<br>
        Access verified hospital details across India and get instant answers to your health-related queries through our intelligent chatbot.
      </p>
    </div>
    <img src="health_care.jpeg" alt="Hospital Illustration">
  </section>

  <section class="features">
    <div class="card">
      <h3>Hospital Contacts</h3>
      <img src="hospital.jpg" alt="Hospital Icon">
      <p>Authorized Hospital details across India</p>
    </div>
    <div class="card">
      <h3>Documents</h3>
      <img src="medical_documents.png" alt="Documents Icon">
      <p>Save your medical documents and reports securely.</p>
    </div>
    <div class="card">
      <h3>ChatBot</h3>
      <img src="chatbot.avif" alt="Chatbot Icon">
      <p>Instant answers to your health-related queries through our intelligent chatbot.</p>
    </div>
  </section>

  <section class="stats">
    <div><strong>Sharvari Bhale</strong><br>9422052547</br>B.Tech</br>DIEMS, Chh. Sambhajinagar</div>
    <div><strong>Dipali Deshmukh</strong><br>9322536445</br>B.Tech</br>DIEMS, Chh. Sambhajinagar</div>
    <div><strong>Sayali Ramkar</strong><br>9011830629</br>B.Tech</br>DIEMS, Chh. Sambhajinagar</div>
    <div><strong>Suchita Nirmal</strong><br>7276787891</br>B.Tech</br>DIEMS, Chh. Sambhajinagar</div>
  </section>

  <footer>
    &copy; 2025 AyuSangraha. All rights reserved.
  </footer>

</body>
</html>

