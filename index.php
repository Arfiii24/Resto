<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Resto Magrib - Home</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-image: url('images/bg_2.png');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      margin: 0;
      padding: 0;
      color: #004d40;
    }

    nav {
      background-color: #004d40;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 30px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo img {
      width: 70px;
      height: auto;
      display: block;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 25px;
      margin: 0;
      padding: 0;
    }

    nav ul li a {
      color: #b2dfdb;
      text-decoration: none;
      font-weight: 600;
      font-size: 1.1rem;
      padding: 8px 12px;
      border-radius: 8px;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    nav ul li a.active,
    nav ul li a:hover {
      background-color: #1de9b6;
      color: #004d40;
      box-shadow: 0 4px 10px rgba(29, 233, 182, 0.6);
    }

    .hero {
      position: relative;
      max-width: 900px;
      margin: 60px auto 80px;
      padding: 60px 40px;
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
      text-align: center;
      color: #004d40;
      z-index: 1;
    }

    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.4);
      border-radius: 16px;
      z-index: -1;
    }

    .hero h1,
    .hero p {
      color: #e0f2f1;
    }

    .hero h1 {
      font-size: 3.2rem;
      margin-bottom: 25px;
      font-weight: 700;
      letter-spacing: 1.2px;
    }

    .hero p {
      font-size: 1.4rem;
      max-width: 650px;
      margin: 0 auto 40px;
      line-height: 1.7;
      font-weight: 500;
    }

    .btn-primary {
      background-color: #1de9b6;
      color: #004d40;
      font-weight: 700;
      font-size: 1.3rem;
      padding: 18px 40px;
      border-radius: 12px;
      text-decoration: none;
      display: inline-block;
      box-shadow: 0 8px 18px rgba(29, 233, 182, 0.7);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #00bfa5;
      box-shadow: 0 10px 25px rgba(0, 191, 165, 0.8);
    }

    @media (max-width: 600px) {
      .hero {
        padding: 40px 20px;
        margin: 40px 15px 60px;
      }

      .hero h1 {
        font-size: 2.4rem;
      }

      .hero p {
        font-size: 1.1rem;
      }

      nav ul {
        gap: 15px;
      }

      nav ul li a {
        font-size: 1rem;
        padding: 6px 10px;
      }
    }
  </style>
</head>

<body>
  <?php include './components/navbar.php'; ?>

  <section class="hero">
    <h1>Selamat Datang di Resto Magrib</h1>
    <p>
      Nikmati hidangan lezat khas Magrib dengan cita rasa autentik dan suasana
      yang nyaman. Kami menyediakan berbagai menu pilihan yang siap memanjakan
      lidah Anda.
    </p>
    <a href="./Menu/" class="btn-primary">Lihat Menu Kami</a>
  </section>
</body>

</html>