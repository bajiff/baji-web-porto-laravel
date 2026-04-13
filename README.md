<div id="top" align="center">
  <h1>📝 Baji Neobrutalist Portfolio</h1>
  <p>
    Website portofolio interaktif berskala modern dengan tema desain Neobrutalism. Dibangun menggunakan arsitektur MVC dari Laravel modern dan ditenagai oleh Tailwind CSS v4.
    <br />
    <br />
    <a href="https://baji.dev/"><strong>Lihat Live Demo »</strong></a>
    ·
    <a href="https://github.com/bajiff/baji-portfolio/issues">Laporkan Bug</a>
  </p>
</div>

<details>
  <summary><strong>Table of Contents</strong></summary>
  <ol>
    <li>
      <a href="#about-the-project">About The Project</a>
      <ul>
        <li><a href="#built-with">Built With</a></li>
      </ul>
    </li>
    <li>
      <a href="#getting-started">Getting Started</a>
      <ul>
        <li><a href="#prerequisites">Prerequisites</a></li>
        <li><a href="#installation">Installation</a></li>
      </ul>
    </li>
    <li><a href="#features">Features</a></li>
    <li><a href="#limitations">Limitations</a></li>
    <li><a href="#contributing">Contributing</a></li>
  </ol>
</details>

<hr>

<h2 id="about-the-project">About The Project</h2>

![My-App](public/images/demo.png)

Proyek ini adalah implementasi praktis dan <i>Final Quest</i> untuk Mata Kuliah <b>Pemrograman Web Lanjut</b> di program studi Teknik Informatika Universitas Muhammadiyah Cirebon. Proyek ini berfokus pada perakitan antarmuka (UI) dengan tema <i>Neobrutalism</i> yang berani—menggunakan kontras tinggi, bayangan solid (<i>hard shadows</i>), dan struktur asimetris.

Sistem dibangun di atas arsitektur <i>Single Page</i> memanfaatkan kekuatan fitur <i>Blade Templating Component</i> untuk menghasilkan struktur kode yang <i>maintainable</i>, modular, dan memisahkan logika penyajian konten layaknya standar industri global.

<h3 id="built-with">Built With</h3>

* ![Laravel](https://img.shields.io/badge/laravel-%23FF2D20.svg?style=for-the-badge&logo=laravel&logoColor=white)
* ![TailwindCSS](https://img.shields.io/badge/tailwindcss-%2338B2AC.svg?style=for-the-badge&logo=tailwind-css&logoColor=white)
* ![Blade Templating](https://img.shields.io/badge/Blade-F55246?style=for-the-badge&logo=laravel&logoColor=white)
* ![Vite](https://img.shields.io/badge/vite-%23646CFF.svg?style=for-the-badge&logo=vite&logoColor=white)

<p align="right">(<a href="#top">back to top</a>)</p>


<h2 id="getting-started">Getting Started</h2>

Berikut adalah instruksi untuk melakukan <i>setup</i> repositori ini ke dalam <i>environment local</i> Anda (seperti Ubuntu atau CachyOS) agar dapat berjalan dengan sempurna.

<h3 id="prerequisites">Prerequisites</h3>
<p>Pastikan sistem Anda sudah dilengkapi dengan PHP, Composer, dan Node.js.</p>

- composer
```bash
composer self-update
```
  
- npm
```bash
npm install npm@latest -g
```

<h3 id="installation">Installation</h3>

- Clone the repo

```bash
git clone [https://github.com/bajiff/baji-portfolio.git](https://github.com/bajiff/baji-portfolio.git)
```

- Go to project directory

```bash
cd baji-portfolio
```


- Install PHP Dependencies

```bash
composer install
```

- Install NPM packages (Tailwind v4 Setup)

```bash
npm install
```

- Copy Environment file & Generate Key

```bash
cp .env.example .env
php artisan key:generate
``` 

- Run Vite Asset Bundler
```bash
npm run dev
```

- Run Laravel Local Server
```bash
php artisan serve
```

<p align="right">(<a href="#top">back to top</a>)</p>

<h2 id="features">Features</h2>

<ul>
<li><b>Neobrutalism UI System:</b> Desain anti-mainstream dengan kombinasi palet <i>Neon Green</i>, <i>Blazing Orange</i>, dan bayangan blok (<i>hard shadows</i>) murni menggunakan kustomisasi Tailwind CSS v4.</li>
<li><b>Single Page Architecture:</b> Navigasi gulir halus (<i>smooth scrolling anchor</i>) yang menyajikan seluruh <i>Lore</i> dan informasi tanpa perlu memuat ulang halaman.</li>
<li><b>Blade Master Components:</b> Pemisahan layout yang ketat menggunakan <code>@extends</code>, <code>@section</code>, dan <code>@include</code> (Navbar & Footer modular).</li>
<li><b>Seamless Marquee Ticker:</b> Animasi berjalan (<i>skill ticker</i>) tanpa jeda (<i>glitch-free</i>) menggunakan CSS murni untuk memamerkan spesialisasi teknologi.</li>
<li><b>Interactive Trophy Room:</b> Galeri proyek dan sertifikasi yang sangat reaktif terhadap pergerakan <i>mouse hover</i>.</li>
</ul>

<p align="right">(<a href="#top">back to top</a>)</p>

<h2 id="limitations">Limitations (Kekurangan Aplikasi)</h2>

Sebagai sebuah prototipe awal untuk <i>submission</i>, terdapat beberapa batasan pada sistem ini:

<ul>
<li><b>Data Statis Berbasis View:</b> Seluruh teks, daftar proyek, dan riwayat pendidikan masih ditulis langsung (hardcoded) di dalam file Blade (<code>resources/views/pages/home.blade.php</code>). Belum terhubung dengan sistem Database/ORM untuk kemudahan manipulasi data.</li>
<li><b>Tidak Ada Admin Panel (CMS):</b> Karena tidak memiliki basis data, penambahan <i>Quest</i> (Proyek) baru atau pembaruan <i>Skill Tree</i> harus dilakukan melalui modifikasi kode (<i>hardcode</i>).</li>
<li><b>High Contrast Only:</b> Sesuai pakem desain <i>Neobrutalism</i>, aplikasi ini tidak mendukung fitur <i>Dark Mode</i> tradisional karena mengandalkan intensitas warna solid untuk memancarkan aura desainnya.</li>

<li><b>Belum Ada Dark Mode:</b> fitur dark mode sangat berguna di <i>Neobrutalism</i>, aplikasi ini belum mendukung fitur <i>Dark Mode</i> tradisional karena developer nya belum bikin aja sih wkwk .</li>

<li><b>Belum Ada Traslate ke bahasa asing:</b> fitur Translate sangat berguna di <i>Web Portfolio</i>, aplikasi ini belum mendukung fitur <i>Translate</i> karena developer nya belum bikin aja sih wkwk .</li>
</ul>


<p align="right">(<a href="#top">back to top</a>)</p>

<h2 id="contributing">Contributing</h2>

Kontribusi adalah hal yang membuat komunitas <i>open source</i> menjadi tempat yang luar biasa untuk belajar, menginspirasi, dan berkreasi. Setiap kontribusi yang Anda berikan akan <b>sangat dihargai</b>.

Jika Anda memiliki saran yang dapat membuat aplikasi portofolio ini menjadi lebih tangguh, silakan <i>fork repo</i> ini dan buat <i>pull request</i>. Anda juga bisa membuka <i>issue</i> dengan tag "enhancement".
Jangan lupa berikan bintang (Star) pada proyek ini! Terima kasih!

<ol>
<li>Fork the Project</li>
<li>Create your Feature Branch (<code>git checkout -b feature/EpicUpdate</code>)</li>
<li>Commit your Changes (<code>git commit -m 'Add some EpicUpdate'</code>)</li>
<li>Push to the Branch (<code>git push origin feature/EpicUpdate</code>)</li>
<li>Open a Pull Request</li>
</ol>

<p align="right">(<a href="#top">back to top</a>)</p>