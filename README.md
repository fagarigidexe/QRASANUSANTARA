<div align="center">
  <h1>QRASA NUSANTARA</h1>
  <p><strong>Aplikasi Web Berbasis Laravel — Dikelola oleh FAGARIGID</strong></p>

  <p>
    <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel"/>
    <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP"/>
    <img src="https://img.shields.io/badge/Vercel-000000?style=for-the-badge&logo=vercel&logoColor=white" alt="Vercel"/>
    <img src="https://img.shields.io/badge/Status-Active-00FFCC?style=for-the-badge" alt="Status"/>
  </p>
</div>

---

## 📌 Tentang Proyek

**QRASA NUSANTARA** adalah aplikasi web yang dibangun menggunakan framework **Laravel** dan dirancang untuk berjalan baik di lingkungan pengembangan lokal (**Laragon**) maupun *serverless deployment* di **Vercel**.

---

## 🛠️ Tech Stack & Infrastruktur

| Komponen | Teknologi |
| :--- | :--- |
| **Backend / Framework** | Laravel (PHP) |
| **Local Environment** | Laragon (Windows) |
| **Deployment** | Vercel (`vercel-php@0.7.1` runtime) |
| **Routing Serverless** | `api/index.php` & `vercel.json` |
| **Version Control** | Git & GitHub (`FAGARIGID/QRASANUSANTARA`) |

---

## 📂 Struktur Penting Deployment

```text
QRASANUSANTARA/
├── api/
│   └── index.php        # Entry point serverless untuk Vercel
├── vercel.json          # Konfigurasi runtime PHP & routing Vercel
├── app/
├── routes/
├── resources/
└── public/
