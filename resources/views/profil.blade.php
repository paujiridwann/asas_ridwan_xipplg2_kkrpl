<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About / Profil - Jurusan PPLG</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      padding: 5px 0;
      background: #202020;
      color: #111;
      font-family: Arial, Helvetica, sans-serif;
    }

    .website {
      width: 312px;
      min-height: 678px;
      margin: 0 auto;
      overflow: hidden;
      background: #9afa7d;
    }

    /* Bagian header */
    .header {
      height: 51px;
      padding: 0 15px;
      display: flex;
      align-items: center;
      gap: 13px;
      background: #9afa7d;
    }

    .logo {
      width: 34px;
      height: 34px;
      border-radius: 6px;
      background: #f4fff2;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #16898c;
      font-size: 26px;
      font-weight: bold;
      font-style: italic;
      transform: skew(-8deg);
    }

    .brand {
      font-size: 9px;
      line-height: 1.35;
    }

    /* Menu navigasi */
    .navigation {
      height: 38px;
      display: flex;
      align-items: center;
      justify-content: space-around;
      background: #fff;
    }

    .navigation a {
      color: #111;
      text-decoration: none;
      font-size: 11px;
      white-space: nowrap;
    }

    /* Konten halaman */
    main {
      min-height: 589px;
      padding: 14px 15px 35px;
      background: #9afa7d;
    }

    h1 {
      margin: 0 0 3px 2px;
      font-size: 16px;
      font-weight: 500;
    }

    .subtitle {
      margin: 0 0 17px;
      font-size: 10px;
    }

    /* Kartu profil utama */
    .profile-card {
      min-height: 175px;
      padding: 17px 10px 15px;
      margin-bottom: 13px;
      display: flex;
      flex-direction: column;
      align-items: center;
      background: #fff;
      border: 3px solid #258cff;
      border-radius: 10px;
    }

    .avatar {
      width: 78px;
      height: 78px;
      margin-bottom: 11px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      background: #ededed;
      color: #555;
      font-size: 27px;
      font-weight: bold;
    }

    .profile-card h2 {
      margin-bottom: 8px;
      font-size: 12px;
      font-weight: 700;
    }

    .profile-card h3 {
      font-size: 12px;
      font-weight: 700;
    }

    /* Kartu detail pembuat */
    .details-card {
      padding: 14px 14px 13px;
      background: #fff;
      border-radius: 10px;
    }

    .details-card h2 {
      margin-bottom: 10px;
      font-size: 12px;
    }

    .profile-data {
      display: grid;
      grid-template-columns: 92px 1fr;
      column-gap: 8px;
      row-gap: 7px;
      font-size: 10px;
      line-height: 1.3;
    }

    .profile-data dt {
      font-weight: 400;
    }

    .profile-data dd {
      margin: 0;
      font-weight: 700;
    }

    @media (max-width: 330px) {
      .website {
        width: calc(100% - 16px);
      }

      .profile-data {
        grid-template-columns: 88px 1fr;
      }
    }

    @media (min-width: 600px) {
      body {
        padding-top: 20px;
      }
    }
  </style>
</head>

<body>
  <div class="website">

    <header class="header">
      <div class="logo">P</div>
      <div class="brand">
        Jurusan PPLG<br>
        SMKN 4 TASIKMALAYA
      </div>
    </header>

    <nav class="navigation">
      <a href="index.html">Dashboard</a>
      <a href="data-guru.html">Data Guru</a>
      <a href="#profil">About/Profil</a>
    </nav>

    <main id="profil">
      <h1>About / Profil</h1>
      <p class="subtitle">Daftar guru beserta mata pelajaran yang diampu</p>

      <section class="profile-card">
        <div class="avatar" aria-label="Foto profil Ridwan">
          RP
        </div>
        <h2>Ridwan Pauji Hidayat</h2>
        <h3>XI - PPLG 2</h3>
      </section>

      <section class="details-card">
        <h2>Profil Pembuat</h2>

        <dl class="profile-data">
          <dt>Nama</dt>
          <dd>Ridwan Pauji Hidayat</dd>

          <dt>Kelas / Jurusan</dt>
          <dd>XI - PPLG 2</dd>

          <dt>Info Singkat</dt>
          <dd>Siswa PPLG yang kreatif, disiplin, dan tertarik pada teknologi serta desain web.</dd>

          <dt>Email</dt>
          <dd>rdwanblanderz@gmail.com</dd>

          <dt>Media Sosial</dt>
          <dd>Tiktok</dd>
        </dl>
      </section>
    </main>

  </div>
</body>
</html>
