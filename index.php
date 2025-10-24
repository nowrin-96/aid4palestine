
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HalaAid | Home</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
  /* General Reset */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Poppins', sans-serif;
    background-color: #F8F8CB;
    color: #333;
    overflow-x: hidden;
  }

  header {
    background: linear-gradient(135deg, #5A827E, #84AE92);
    color: white;
    text-align: center;
    padding: 25px 10px;
    font-size: 2rem;
    letter-spacing: 1px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
  }

  /* Hero Section */
  .hero {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 80px 20px;
    background: linear-gradient(rgba(255,255,255,0.8), rgba(255,255,255,0.8)), 
                url('https://cdn.pixabay.com/photo/2017/02/01/22/02/help-2036443_1280.jpg') center/cover no-repeat;
  }

  .hero h2 {
    font-size: 2.2rem;
    color: #2F4F4F;
    margin-bottom: 15px;
  }

  .hero p {
    font-size: 1.1rem;
    max-width: 600px;
    color: #333;
    margin-bottom: 30px;
  }

  /* Buttons */
  .hero a button {
    background: #5A827E;
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 10px;
    margin: 10px;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  }

  .hero a button:hover {
    background: #84AE92;
    transform: translateY(-3px);
  }

  /* Info Section */
  .info {
    background-color: #B8CBA3;
    text-align: center;
    padding: 50px 20px;
    color: #2F4F4F;
  }

  .info h3 {
    font-size: 1.8rem;
    margin-bottom: 15px;
  }

  .info p {
    max-width: 700px;
    margin: 0 auto;
    font-size: 1rem;
    line-height: 1.6;
  }

  /* Footer */
  footer {
    text-align: center;
    padding: 20px;
    background-color: #5A827E;
    color: white;
    font-size: 0.95rem;
    letter-spacing: 0.5px;
  }

  @media (max-width: 768px) {
    .hero h2 {
      font-size: 1.8rem;
    }
    .hero p {
      font-size: 1rem;
    }
  }
</style>
</head>

<body>
<header>🌿 HalaAid</header>

<section class="hero">
  <h2>Together We Can Make a Difference</h2>
  <p>Your kindness brings food, water, and hope to those in need. Join hands with HalaAid to empower lives and uplift humanity.</p>
  <div>
    <a href="login.php"><button>Login</button></a>
    <a href="register.php"><button>Register</button></a>
    <a href="products.php"><button>View Causes</button></a>
  </div>
</section>

<section class="info">
  <h3>Why HalaAid?</h3>
  <p>HalaAid is a humanitarian initiative that connects donors to real causes across Palestine. 
     Every rupee you give helps families rebuild their lives, supports education for children, and brings relief to those affected by crisis.</p>
</section>

<footer>© 2025 HalaAid. All Rights Reserved.</footer>
</body>
</html>