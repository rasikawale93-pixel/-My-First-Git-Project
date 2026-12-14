<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - AVCOE</title>
  <style>
    body {
      font-family: 'Poppins', Arial, sans-serif;
      background: url('https://www.avcoe.org/images/SBD_1856.JPG') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      color: white;
    }

    .login-container {
      background: rgba(0, 0, 0, 0.7);
      padding: 40px 45px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
      width: 340px;
      text-align: center;
      backdrop-filter: blur(10px);
      animation: fadeIn 1s ease;
    }

    h2 {
      margin-bottom: 25px;
      color: #00c3ff;
      font-size: 26px;
      letter-spacing: 1px;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0 20px 0;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      outline: none;
      background: rgba(255, 255, 255, 0.9);
      color: #333;
    }

    button {
      background: linear-gradient(90deg, #007bff, #00bfff);
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      width: 100%;
      font-size: 18px;
      cursor: pointer;
      margin-bottom: 15px;
      transition: all 0.3s ease;
    }

    button:hover:not(:disabled) {
      background: linear-gradient(90deg, #0056b3, #0096d6);
      transform: scale(1.05);
    }

    button:disabled {
      background-color: #555;
      cursor: not-allowed;
    }

    .error {
      color: #ff6b6b;
      margin-bottom: 10px;
      min-height: 22px;
    }

    .extra-links {
      margin-top: 10px;
      font-size: 14px;
    }

    .extra-links a {
      color: #00bfff;
      text-decoration: none;
      margin: 0 8px;
      transition: 0.3s;
    }

    .extra-links a:hover {
      color: #ffcc00;
      text-decoration: underline;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Login to AVCOE</h2>
    <form id="loginForm">
      <input type="email" id="email" placeholder="Enter Gmail" required />
      <input type="password" id="password" placeholder="Enter Password" required />
      <div class="error" id="errorMsg"></div>
      <button type="submit" id="loginBtn">Login</button>
    </form>

    <!-- Forgot password & signup links -->
    <div class="extra-links">
      <a href="#" id="forgotPassword">Forgot Password?</a> |
      <a href="#" id="signUp">Sign Up</a>
    </div>

    <!-- Button to go to next page -->
    <button id="nextBtn" disabled>Next</button>
  </div>

  <script>
    const loginForm = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const errorMsg = document.getElementById('errorMsg');
    const nextBtn = document.getElementById('nextBtn');
    const forgotPassword = document.getElementById('forgotPassword');
    const signUp = document.getElementById('signUp');

    let loggedIn = false;

    loginForm.addEventListener('submit', function(e) {
      e.preventDefault();

      const email = emailInput.value.trim();
      const password = passwordInput.value.trim();

      if (!email.endsWith('@gmail.com')) {
        errorMsg.textContent = "Please enter a valid Gmail address.";
        nextBtn.disabled = true;
        loggedIn = false;
        return;
      }

      if (password.length < 5) {
        errorMsg.textContent = "Password must be at least 5 characters.";
        nextBtn.disabled = true;
        loggedIn = false;
        return;
      }

      errorMsg.textContent = "";
      loggedIn = true;
      nextBtn.disabled = false;

      sessionStorage.setItem('userEmail', email);

      alert("✅ Login successful! Click 'Next' to continue.");
    });

    nextBtn.addEventListener('click', function() {
      if (loggedIn) {
        window.location.href = 'page4.html';
      } else {
        alert("Please login first.");
      }
    });

    // Forgot password
    forgotPassword.addEventListener('click', function() {
      const email = prompt("Enter your registered Gmail to reset password:");
      if (email && email.endsWith('@gmail.com')) {
        alert("📩 Password reset link has been sent to " + email);
      } else {
        alert("❌ Please enter a valid Gmail address.");
      }
    });

    // Sign up
    signUp.addEventListener('click', function() {
      window.location.href = 'signup.html'; // Create signup.html separately
    });
  </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Welcome to AVCOE</title>
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #fff;
      overflow-y: auto;
    }

    body::before {
      content: "";
      background: url('https://www.avcoe.org/images/SBD_1856.JPG') no-repeat center center fixed;
      background-size: cover;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: -1;
      filter: blur(6px);
      transform: scale(1.05);
    }

    .container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 30px 20px;
      background-color: rgba(0,0,0,0.6);
      border-radius: 20px;
    }

    .logo {
      display: block;
      margin: 0 auto 15px auto;
      width: 80px;
      height: 80px;
      border-radius: 50%;
      border: 2px solid #ffeb3b;
      box-shadow: 0 0 10px rgba(255, 235, 59, 0.7);
    }

    h1 {
      text-align: center;
      color: #ffeb3b;
      font-size: 2.5rem;
      text-transform: uppercase;
      margin-bottom: 10px;
      text-shadow: 0 0 10px rgba(255, 235, 59, 0.9);
    }

    h2 {
      text-align: center;
      font-size: 2rem;
      margin-bottom: 20px;
      letter-spacing: 2px;
      font-weight: 700;
      color: #fffde7;
    }

    .departments {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 15px;
      margin-bottom: 35px;
    }

    .department {
      background: rgba(255, 235, 59, 0.9);
      color: #222;
      font-weight: 600;
      padding: 12px 20px;
      border-radius: 30px;
      box-shadow: 0 4px 8px rgba(255, 235, 59, 0.6);
      font-size: 1.1rem;
      cursor: pointer;
      user-select: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .department:hover {
      transform: scale(1.1);
      box-shadow: 0 6px 14px rgba(255, 235, 59, 0.9);
    }

    .department-info {
      background-color: rgba(0, 0, 0, 0.6);
      border-radius: 10px;
      padding: 20px;
      margin-top: 20px;
      font-size: 1.1rem;
      max-width: 800px;
      margin-left: auto;
      margin-right: auto;
      display: none;
      color: #fffde7;
    }

    .info {
      font-size: 1.2rem;
      margin: 12px 0;
      text-align: center;
    }

    .principal {
      text-align: center;
      margin-top: 30px;
    }

    .principal-name {
      font-weight: 700;
      font-size: 1.4rem;
      margin-top: 5px;
      color: #ffeb3b;
    }

    h3 {
      text-align: center;
      margin-top: 45px;
      color: #ffeb3b;
      font-size: 1.8rem;
    }

    ul.events {
      padding-left: 30px;
      max-width: 600px;
      margin: 15px auto;
      font-size: 1.1rem;
      color: #fffde7;
    }

    ul.events li {
      margin: 8px 0;
    }

    .next-btn, .logout-btn {
      display: block;
      margin: 20px auto 0 auto;
      padding: 14px 30px;
      background-color: #ffeb3b;
      color: #222;
      border: none;
      border-radius: 40px;
      cursor: pointer;
      font-size: 1.2rem;
      font-weight: 700;
      text-transform: uppercase;
      box-shadow: 0 6px 12px rgba(0,0,0,0.3);
      transition: all 0.3s ease;
      width: 220px;
      text-align: center;
    }

    .next-btn:hover, .logout-btn:hover {
      background-color: #fdd835;
      transform: scale(1.05);
    }

    @media(max-width: 700px) {
      .departments {
        flex-direction: column;
        align-items: center;
      }

      .department {
        min-width: 80%;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <img src="https://cdn.brandfetch.io/idq6ivj9Gz/w/500/h/500/theme/dark/icon.jpeg?c=1bxid64Mup7aczewSAYMX&t=1751475927714" alt="AVCOE Logo" class="logo" />
    <h1>WELCOME TO AVCOE</h1>
    <h2>About AVCOE</h2>

    <div class="departments">
      <div class="department" onclick="showInfo('COMPUTER')">COMPUTER</div>
      <div class="department" onclick="showInfo('IT')">IT</div>
      <div class="department" onclick="showInfo('AIDS')">AIDS</div>
      <div class="department" onclick="showInfo('ELECTRICAL')">ELECTRICAL</div>
      <div class="department" onclick="showInfo('ENTC')">ENTC</div>
      <div class="department" onclick="showInfo('CIVIL')">CIVIL</div>
      <div class="department" onclick="showInfo('MECHANICAL')">MECHANICAL</div>
      <div class="department" onclick="showInfo('ROBOTICS')">ROBOTICS</div>
    </div>

    <div class="department-info" id="dept-info"></div>

    <p class="info"><strong>Established Year:</strong> 1983</p>
    <p class="info"><strong>Certifications:</strong> ISO 21001:2018: EOMS Certified</p>
    <p class="info"><strong>Approval:</strong> Approved by AICTE</p>
    <p class="info"><strong>Contact Number:</strong> +91-9175940037</p>

    <div class="principal">
      <div class="principal-name">Dr. M. A. Venkatesh</div>
    </div>

    <h3>Events (Non-Academic)</h3>
    <ul class="events">
      <li>Annual Sports Meet</li>
      <li>Cultural Fest</li>
      <li>Alumni Meet</li>
      <li>Community Service Initiatives</li>
    </ul>

    <!-- ✅ Updated Navigation Buttons -->
<button class="next-btn" onclick="window.location.href='page5.html'">
   next
</button>
  </div>

  <script>
    function showInfo(dept) {
      const infoBox = document.getElementById("dept-info");
      let content = "";

      switch (dept) {
        case "COMPUTER":
          content = `<strong>Computer Department:</strong><br>
            Established in 1986 with an initial intake of 60 students.<br><br>
            <u>Instructional Area:</u><br>
            • Classrooms: 06<br>
            • Tutorial Rooms: 03<br>
            • Laboratories: 11`;
          break;
        case "IT":
          content = `<strong>Information Technology (IT) Department:</strong><br>
            Established in 2001 with 120 intake.<br>
            Accredited by NBA, 8 labs, seminar hall, smart classrooms.<br>
            15 faculty (5 PhDs), strong focus on placements, AI, cybersecurity.`;
          break;
        case "AIDS":
          content = `<strong>AIDS Department (Artificial Intelligence & Data Science):</strong><br>
            A newly established branch with focus on AI, ML, Big Data.<br><br>
            • Cutting-edge curriculum<br>
            • Modern computing labs<br>
            • Faculty with AI expertise<br>
            • Industry workshops & certifications`;
          break;
        case "ELECTRICAL":
          content = `<strong>Electrical Engineering Department:</strong><br>
            Established in 2012, offering B.E. program.<br>
            Accredited by NBA.<br><br>
            • Focus on power systems, electronics, automation<br>
            • Labs for industry testing & services<br>
            • Tutor system for student support<br>
            • Offers energy and power quality audits<br><br>
            <strong>100% Placement in last year</strong>`;
          break;
        case "ENTC":
          content = `<strong>Electronics & Telecommunication (ENTC) Department:</strong><br>
            Offers Bachelor's with 120 intake. NBA accredited.<br>
            10+ labs, advanced software, industry-relevant skills.<br>
            Value-added courses and career readiness focus.`;
          break;
        case "CIVIL":
          content = `<strong>Civil Engineering Department:</strong><br>
            Known for academic excellence, rural development focus.<br>
            PhD research center, dynamic analysis lab with shake tables.<br>
            Produces top govt. officers and university toppers.`;
          break;
        case "MECHANICAL":
          content = `<strong>Mechanical Engineering Department:</strong><br>
            Established in 1991-92.<br>
            • Lecture Halls: 06<br>
            • Strong foundation in design, manufacturing, thermal and CAD/CAM.`;
          break;
        case "ROBOTICS":
          content = `<strong>Automation & Robotics Department:</strong><br>
            Established in 2021-22.<br>
            Program: B.E. in Automation and Robotics<br>
            Affiliation: Savitribai Phule Pune University<br>
            Approval: AICTE<br>
            Intake: 60 students<br>
            Focus on intelligent systems, robotics, and automation.`;
          break;
        default:
          content = "";
      }

      infoBox.innerHTML = content;
      infoBox.style.display = "block";
    }

    function goToNext() {
      alert('No further page linked yet.');
    }
  </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Campus Navigation - AVCOE</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(to right, #e3f2fd, #fce4ec);
  }
  header {
    background-color: #004080;
    color: white;
    padding: 25px;
    text-align: center;
    font-size: 2rem;
    font-weight: bold;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
  }
  .container {
    max-width: 800px;
    margin: 40px auto;
    padding: 0 20px;
  }
  button {
    display: block;
    width: 100%;
    padding: 15px;
    margin: 10px 0;
    background-color: #0066cc;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 18px;
    cursor: pointer;
    transition: background 0.3s ease;
  }
  button:hover {
    background-color: #004d99;
  }
  .direction-box {
    margin-top: 20px;
    padding: 20px;
    background-color: #ffffff;
    border-left: 5px solid #0066cc;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    font-size: 16px;
    line-height: 1.6;
    display: none;
  }
  .direction-box img {
    max-width: 100%;
    border-radius: 10px;
    margin-top: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
  }
  .marathi {
    color: #c2185b;
    font-style: italic;
    margin-top: 8px;
  }
  .next-button {
    display: block;
    width: 100%;
    padding: 15px;
    margin: 20px 0 0 0;
    background-color: #28a745;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 18px;
    cursor: pointer;
    transition: background 0.3s ease;
    text-align: center;
    text-decoration: none;
  }
  .next-button:hover {
    background-color: #1e7e34;
  }
</style>
</head>
<body>

<header>📍 AVCOE Campus Navigation</header>

<div class="container">
  <button onclick="showDirection('principal')">👨‍🏫 Principal Sir's Cabin</button>
  <button onclick="showDirection('library')">📚 Library</button>
  <button onclick="showDirection('firstyear')">🎓 First Year Department</button>
  <button onclick="showDirection('it')">💻 IT Department</button>
  <button onclick="showDirection('entc')">📡 ENTC Department</button>
  <button onclick="showDirection('aids')">🧠 AI & Data Science (AIDS)</button>
  <button onclick="showDirection('comp')">🖥 Computer Department</button>
  <button onclick="showDirection('auto')">🤖 Automation & Robotics</button>
  <button onclick="showDirection('mba')">💼 MBA Department</button>
  <button onclick="showDirection('canteen')">☕ Atithi Canteen</button>
  <button onclick="showDirection('kalamanch')">🎭 Kalamanch</button>
  <button onclick="showDirection('student')">🗂 Student Section</button>

  <div id="direction" class="direction-box"></div>

  <a href="page6.html" class="next-button">➡ Next</a>
</div>

<script>
function showDirection(place) {
  const directionBox = document.getElementById('direction');
  let output = "";

  switch(place) {
    case 'principal':
      output = `
        <strong>👨‍🏫 Principal Sir's Cabin</strong><br>
        From the main gate, go ↑ straight for a few steps. Then you will see <b>Dr. M. A. Venkatesh Sir’s Cabin</b> on the right → side.
        <p class="marathi">मुख्य गेटमधून सरळ ↑ जा. उजव्या बाजूस <b>डॉ. एम. ए. वेंकटेश सरांचे केबिन</b> दिसेल.</p>
        <img src="https://lh3.googleusercontent.com/gps-cs-s/AC9h4noexc3UAR8TUGvtKGl0-FCtxvGtWtDZilUSCyycpal9Zec9N5EjoAtZ27g68Qm-lXi419n_Nk-6Voxa2jU20vWX2Q6fTtxMXyk__6n_ywlknGSetnLEfnxBZ6bPLquTsj1Pr4-C8A=s1360-w1360-h1020-rw" alt="Principal Cabin">
      `;
      break;

    case 'library':
      output = `
        <strong>📚 Library</strong><br>
        Enter through Gate No. 2, turn left ←, go ↑ straight and the Library is in front of the stairs.
        <p class="marathi">गेट क्र. २ मधून प्रवेश करा, डावीकडे ← वळा, सरळ ↑ जा आणि पायऱ्यांसमोर लायब्ररी आहे.</p>
        <img src="https://www.avcoe.org/images/005.JPG" alt="Library">
      `;
      break;

    case 'firstyear':
      output = `
        <strong>🎓 First Year Department</strong><br>
        You can enter through Gate 1 or Gate 2. The entire 3rd floor is for First Year Engineering Department.
        <p class="marathi">गेट क्र. १ किंवा २ मधून प्रवेश करा. संपूर्ण तिसरा मजला प्रथम वर्ष विभागासाठी आहे.</p>
        <img src="https://dizzy-moccasin-xqmfqwqr81.edgeone.app/first%20year.jpg" alt="First Year Department">
      `;
      break;

    case 'it':
      output = `
        <strong>💻 IT Department</strong><br>
        From Gate 1, go ↑ straight and take the stairs to the 1st floor. IT Department is located there.
        <p class="marathi">गेट क्र. १ पासून सरळ ↑ जा आणि पहिल्या मजल्यावर IT विभाग आहे.</p>
        <img src="https://www.avcoe.org/include/dept_gallery/computer/WhatsApp%20Image%202020-02-24%20at%208.56.26%20AM.jpeg" alt="IT Department">
      `;
      break;

    case 'entc':
      output = `
        <strong>📡 ENTC Department</strong><br>
        ENTC Department is located just above the IT Department, on the 2nd floor of the same building.
        <p class="marathi">ENTC विभाग IT विभागाच्या वरच्या (दुसऱ्या मजल्यावर) आहे.</p>
        <img src="https://cheerful-apricot-x3h2f6mww2.edgeone.app/IMG_20251009_223907.jpg" alt="ENTC Department">
      `;
      break;

    case 'aids':
      output = `
        <strong>🧠 AI & Data Science (AIDS)</strong><br>
        AIDS Department is located above the Computer Department in the same corridor.
        <p class="marathi">AIDS विभाग संगणक विभागाच्या वरच्या मजल्यावर आहे.</p>
        <img src="https://interested-green-2pc5cxf3oi.edgeone.app/IMG_20251009_223633.jpg" alt="AIDS Department">
      `;
      break;

    case 'comp':
      output = `
        <strong>🖥 Computer Department</strong><br>
        It is on the 1st floor, opposite to IT Department.
        <p class="marathi">संगणक विभाग पहिल्या मजल्यावर असून IT विभागाच्या समोर आहे.</p>
        <img src="https://digital-maroon-fhmgo09gq3.edgeone.app/IMG-20251009-WA0014.jpg" alt="Computer Department">
      `;
      break;

    case 'auto':
      output = `
        <strong>🤖 Automation & Robotics</strong><br>
        This department is also in the Dronagiri Building, next to the MBA Department.
        <p class="marathi">ऑटोमेशन आणि रोबोटिक्स विभाग 'द्रोणागिरी' इमारतीत MBA विभागाच्या शेजारी आहे.</p>
        <img src="https://rich-gold-9xrd7ktp1a.edgeone.app/roboticss.jpeg" alt="Automation & Robotics">
      `;
      break;

    case 'mba':
      output = `
        <strong>💼 MBA Department</strong><br>
        MBA Department is in the Dronagiri Building, near the Automation & Robotics Department.
        <p class="marathi">MBA विभाग 'द्रोणागिरी' इमारतीत ऑटोमेशन विभागाजवळ आहे.</p>
        <img src="https://supporting-green-wdirvoezks.edgeone.app/MBA.jpeg" alt="MBA Department">
      `;
      break;

    case 'canteen':
      output = `
        <strong>☕ Atithi Canteen</strong><br>
        From main gate → go ↑ straight, take left ← near Student Section, move ↑ forward and exit from Gate No. 4 to reach Atithi Canteen.
        <p class="marathi">मुख्य गेटमधून सरळ ↑ जा, स्टुडंट सेक्शनवरून डावीकडे ← वळा आणि गेट क्र. ४ मधून बाहेर पडा.</p>
        <img src="https://amrutpoly.co.in/images/infra/mess2.jpg" alt="Atithi Canteen Image">
      `;
      break;

    case 'kalamanch':
      output = `
        <strong>🎭 Kalamanch</strong><br>
        The open area in front of Student Section is Kalamanch.
        <p class="marathi">स्टुडंट सेक्शनसमोरील मोकळं क्षेत्र म्हणजे 'कलामंच'.</p>
        <img src="https://lh3.googleusercontent.com/gps-cs-s/AC9h4nqwlK8ofEzluqvgylrLplPenko_1KhLOGEsx3fCWQa8w-uRWvPB-3EqddZC5jWJjK0d6r5Tzyqz1NHSpu6eHTauloJsP72sSrDHYcKJqAei5cai3At2wUhNG3Nlmco4FHlvWISS=s1360-w1360-h1020-rw" alt="Kalamanch Image">
      `;
      break;

    case 'student':
      output = `
        <strong>🗂 Student Section</strong><br>
        From the main gate, go ↑ straight. Student Section is on the way.
        <p class="marathi">मुख्य गेटमधून सरळ ↑ जा. स्टुडंट सेक्शन वाटेत आहे.</p>
        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3e/Students_in_hall.jpg" alt="Student Section">
      `;
      break;

    default:
      output = "Please select a valid location.";
  }

  directionBox.innerHTML = output;
  directionBox.style.display = 'block';
}
</script>

</body>
</html>
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3758.3105208456523!2d74.18287627392304!3d19.61401798170456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bdd0070e7eb3683%3A0x812069ad0d4f7f8f!2sAmrutvahini%20College%20of%20Engineering!5e0!3m2!1sen!2sin!4v1758909668778!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AVCOE Quick Overview</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      max-width: 800px;
      margin: auto;
    }

    h2 {
      cursor: pointer;
      color: #007BFF;
      text-decoration: underline;
    }

    .video-container {
      position: relative;
      padding-bottom: 56.25%; /* 16:9 */
      height: 0;
      overflow: hidden;
      margin-top: 20px;
      display: none; /* Hide video initially */
    }

    .video-container iframe {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      border: 0;
    }
  </style>
</head>
<body>

  <h2 id="videoTitle">Quick Overview of AVCOE</h2>

  <div class="video-container" id="videoContainer">
    <iframe
      id="videoFrame"
      src=""
      title="Quick Overview of AVCOE"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
      allowfullscreen
    ></iframe>
  </div>

  <script>
    document.getElementById('videoTitle').addEventListener('click', function () {
      const videoContainer = document.getElementById('videoContainer');
      const videoFrame = document.getElementById('videoFrame');

      // Show the video container
      videoContainer.style.display = 'block';

      // Load the video with autoplay enabled
      videoFrame.src = "https://www.youtube.com/embed/Sa8d6ZPZDL8?autoplay=1";
    });
  </script>

</body>
</html>


