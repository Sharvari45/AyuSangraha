<?php
// Optional session handling
// session_start();
// if (!isset($_SESSION['user'])) {
//   header('Location: login.php');
//   exit();
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>AyuSangraha | Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f9ff;
      color: #333;
    }

    .navbar {
      background: linear-gradient(to right, #0f4c81, #1261a0);
      color: white;
      padding: 20px;
      text-align: center;
      font-size: 28px;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .tabs {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin: 20px auto;
      flex-wrap: wrap;
    }

    .tab {
      padding: 12px 25px;
      border: none;
      background-color: #e0ebf7;
      color: #114d7a;
      border-radius: 30px;
      font-size: 16px;
      font-weight: 500;
      cursor: pointer;
      transition: 0.3s ease;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .tab.active,
    .tab:hover {
      background-color: #1261a0;
      color: white;
    }

    .content {
      display: none;
      padding: 30px;
      margin: 0 auto;
      width: 90%;
      max-width: 900px;
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }

    .content.active {
      display: block;
    }

    h2 {
      color: #1261a0;
      margin-bottom: 10px;
    }

    ul {
      margin-top: 10px;
      padding-left: 20px;
    }

    iframe {
      width: 100%;
      height: 450px;
      border: 1px solid #ccc;
      border-radius: 10px;
    }

    @media (max-width: 600px) {
      .tab {
        padding: 10px 15px;
        font-size: 14px;
      }

      .content {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="navbar">Welcome to AyuSangraha Dashboard</div>

  <div class="tabs">
    <button class="tab active" onclick="showTab('documents', this)">Documents</button>
    <button class="tab" onclick="showTab('chatbot', this)">Chatbot</button>
    <button class="tab" onclick="showTab('hospitals', this)">Hospitals</button>
  </div>

  <div id="documents" class="content active">
    <h2>Uploaded Documents</h2>
    <p>Here you can access your health reports, prescriptions, and more.</p>
    <ul>
      <li>Prescription - 20 June 2025.pdf</li>
      <li>Blood Report - 10 July 2025.pdf</li>
      <li>X-ray - 01 August 2025.jpg</li>
    </ul>
  </div>

  <div id="chatbot" class="content">
    <h2>Health Chatbot</h2>
    <p>Ask anything related to health, medicines, symptoms, or nearby hospitals.</p>
    <iframe src="https://cdn.jotfor.ms/agent/embedjs/019874a26dc07c5e8b27543cffd982afce1f/embed.js?skipWelcome=1&maximizable=1" title="Chatbot">ChatBot</iframe>
  </div>

  <div id="hospitals" class="content">
    <h2>Nearby Hospitals</h2>
    <p>List of hospitals based on your location:</p>
    <ul>
      <li>CityCare Hospital - Andheri East, Mumbai</li>
      <li>Fortis Healthcare - Mulund, Mumbai</li>
      <li>Apollo Hospitals - Navi Mumbai</li>
    </ul>
  </div>

  <script>
    function showTab(tabId, element) {
      const contents = document.querySelectorAll('.content');
      const tabs = document.querySelectorAll('.tab');

      contents.forEach(c => c.classList.remove('active'));
      tabs.forEach(t => t.classList.remove('active'));

      document.getElementById(tabId).classList.add('active');
      element.classList.add('active');
    }
  </script>
</body>
</html>
