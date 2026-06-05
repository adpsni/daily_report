<?php
// header('location:data/main-dashboard'); 
?>
<?php
    session_start();    
    if (empty($_SESSION['fullname']) && !empty($_SESSION['username'])) {
        $_SESSION['fullname'] = $_SESSION['username'];
    }
$fullname = $_SESSION['fullname'] ?? '';
if ($fullname && !isset($_SESSION['daily_report'])) {
  header("location: update_visitor");
} else if ($fullname && isset($_SESSION['daily_report'])) {
  header("location: data/main-dashboard");
} else {
  header("location: login");
}
?>
<script type="module">
  // Import the functions you need from the SDKs you need
  import {
    initializeApp
  } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-app.js";
  import {
    getAnalytics
  } from "https://www.gstatic.com/firebasejs/11.0.2/firebase-analytics.js";
  // TODO: Add SDKs for Firebase products that you want to use
  // https://firebase.google.com/docs/web/setup#available-libraries

  // Your web app's Firebase configuration
  // For Firebase JS SDK v7.20.0 and later, measurementId is optional
  const firebaseConfig = {
    apiKey: "AIzaSyAq_23IQv4eX8eDJdqvS3dq-uRPB3iM-B8",
    authDomain: "daily-dashboard-bga.firebaseapp.com",
    projectId: "daily-dashboard-bga",
    storageBucket: "daily-dashboard-bga.firebasestorage.app",
    messagingSenderId: "415600296215",
    appId: "1:415600296215:web:a7f346adb6bb1d48fb3752",
    measurementId: "G-512TTXGSTB"
  };

  // Initialize Firebase
  const app = initializeApp(firebaseConfig);
  const analytics = getAnalytics(app);
</script>