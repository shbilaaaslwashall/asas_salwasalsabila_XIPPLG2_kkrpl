<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Dashboard PPLG</title>

    <style>
      /* RESET */

      * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: Arial, sans-serif;
      }

      body {
          background-color: white;
      }
      /* NAVBAR */

      .navbar {
          width: 100%;
          height: 65px;
          background-color: #15477f;
          display: flex;
          justify-content: space-between;
          align-items: center;
          padding: 0 30px;
      }

      .logo {
          display: flex;
          align-items: center;
          gap: 10px;
      }

      .logo-icon {
          color: #20b5a7;
          font-size: 40px;
          font-weight: bold;
      }

      .logo h2 {
          color: black;
          font-size: 22px;
      }

      .navbar nav {
          display: flex;
          gap: 40px;
          margin-right: 100px;
      }

      .navbar nav a {
          color: white;
          text-decoration: none;
          font-size: 13px;
          font-weight: bold;
      }

      .navbar nav a:hover {
          color: #bce3e8;
      }
      /* DASHBOARD */

      .dashboard {
          padding: 18px 20px;
          min-height: 330px;
      }
      /* KOTAK SELAMAT DATANG */

      .welcome-card {
          width: 65%;
          height: 155px;
          background-color: #247fa5;
          border-radius: 12px;
          display: flex;
          justify-content: space-between;
          align-items: center;
          padding: 20px;
      }

      .welcome-text h1 {
          color: white;
          font-size: 23px;
          margin-bottom: 10px;
      }

      .welcome-text p {
          color: white;
          font-size: 15px;
          line-height: 1.5;
      }
      /* IKON LAPTOP */

      .laptop-icon {
          width: 85px;
          height: 85px;
          background-color: white;
          border-radius: 50%;
          display: flex;
          justify-content: center;
          align-items: center;
          font-size: 40px;
          margin-right: 10px;
      }
      /* KARTU INFORMASI */

      .feature-container {
          display: grid;
          grid-template-columns: repeat(3, 1fr);
          gap: 15px;
          margin-top: 16px;
      }

      .feature-card {
          height: 75px;
          background-color: #dedede;
          border-radius: 12px;
          display: flex;
          align-items: center;
          gap: 10px;
          padding: 10px;
      }

      .feature-icon {
          font-size: 35px;
          min-width: 40px;
          text-align: center;
      }

      .feature-card h3 {
          color: #15477f;
          font-size: 13px;
          margin-bottom: 5px;
      }

      .feature-card p {
          font-size: 10px;
          line-height: 1.4;
      }
      /* FOOTER */

      footer {
          background-color: #15477f;
          color: white;
          text-align: center;
          padding: 15px;
          font-size: 12px;
      }
      /* RESPONSIVE HP */

      @media screen and (max-width: 768px) {
          .navbar {
              height: auto;
              flex-direction: column;
              padding: 15px;
              gap: 15px;
          }
          .navbar nav {
              margin: 0;
              gap: 20px;
          }
          .dashboard {
              padding: 15px;
          }
          .welcome-card {
              width: 100%;
          }
          .feature-container {
              grid-template-columns: 1fr;
          }
          .feature-card {
              height: 75px;
          }
      }
      /* HP KECIL */

      @media screen and (max-width: 400px) {
          .navbar nav {
              gap: 12px;
          }
          .navbar nav a {
              font-size: 11px;
          }
          .welcome-text h1 {
              font-size: 19px;
          }
          .welcome-text p {
              font-size: 13px;
          }
          .laptop-icon {
              width: 65px;
              height: 65px;
              font-size: 30px;
          }
      }
    </style>
  </head>

  <body>
    <!-- NAVBAR -->
    <header class="navbar">
      <div class="logo">
        <div class="logo-icon">◢</div>
        <h2>PPLG</h2>
      </div>

      <nav>
        <a href="#dashboard">Dashboard</a>
        <a href="#guru">Data Guru</a>
        <a href="#about">About</a>
      </nav>
    </header>

    <!-- DASHBOARD -->
    <section class="dashboard" id="dashboard">
      <!-- SELAMAT DATANG -->
      <div class="welcome-card">
        <div class="welcome-text">
          <h1>Selamat Datang!</h1>

          <p>
            di Aplikasi Informasi<br />
            Jurusan PPLG
          </p>
        </div>

        <div class="laptop-icon">💻</div>
      </div>

      <!-- MENU INFORMASI -->
      <div class="feature-container">
        <!-- PROFIL JURUSAN -->
        <div class="feature-card">
          <div class="feature-icon">🎓</div>

          <div>
            <h3>Profil Jurusan</h3>

            <p>
              Kenali lebih dalam tentang<br />
              jurusan
            </p>
          </div>
        </div>

        <!-- DATA GURU -->
        <div class="feature-card">
          <div class="feature-icon">👥</div>

          <div>
            <h3>Data Guru</h3>

            <p>
              Informasi guru pengajar<br />
              jurusan PPLG
            </p>
          </div>
        </div>

        <!-- LABORATORIUM -->
        <div class="feature-card">
          <div class="feature-icon">🖥️</div>

          <div>
            <h3>Laboratorium</h3>

            <p>
              Fasilitas lengkap untuk<br />
              belajar dan berkarya
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer>
      <p>© 2026 Aplikasi Informasi Jurusan PPLG</p>
      <p>SMK Negeri 4</p>
    </footer>
  </body>
</html>
<?php /**PATH C:\laragon\www\laravel_asas_salwaS_XIPPLG2_kkrpl\resources\views/dashboard.blade.php ENDPATH**/ ?>