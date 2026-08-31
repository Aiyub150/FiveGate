# FiveGate Project — Sistem Akses Pintu Berbasis RFID dan Face Capture

![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge\&logo=laravel\&logoColor=white)
![MongoDB](https://img.shields.io/badge/MongoDB-4EA94B?style=for-the-badge\&logo=mongodb\&logoColor=white)
![HiveMQ](https://img.shields.io/badge/HiveMQ-000000?style=for-the-badge\&logo=hivemq\&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge\&logo=docker\&logoColor=white)
![Kubernetes](https://img.shields.io/badge/Kubernetes-326CE5?style=for-the-badge\&logo=kubernetes\&logoColor=white)

---

## 📌 Deskripsi Proyek & Antarmuka Sistem

**FiveGate Project** merupakan platform **sistem akses pintu berbasis RFID dan Face Capture** yang mengintegrasikan teknologi **RFID, pengambilan gambar wajah, kamera, dan sistem manajemen berbasis web**.

Sistem ini dirancang untuk mengelola proses autentikasi pengguna melalui RFID, pengambilan data wajah untuk verifikasi, mengendalikan akses pintu secara otomatis, memantau aktivitas perangkat secara *real-time*, serta menyimpan riwayat akses untuk kebutuhan monitoring dan audit keamanan.

Berikut merupakan gambaran antarmuka dan fitur utama yang tersedia pada sistem FiveGate:

### 1. 🏠 Halaman Utama (Landing Page)

Halaman utama merupakan halaman awal yang memperkenalkan platform FiveGate kepada pengguna. Antarmuka menggunakan desain modern dengan konsep keamanan digital yang menggambarkan fungsi sistem sebagai platform kendali akses pintu otomatis.

Pada halaman ini, pengguna dapat melihat informasi singkat mengenai FiveGate serta mengakses navigasi menuju halaman login dan informasi proyek.

> **Tampilan Landing Page FiveGate**
>
> Halaman utama menampilkan informasi singkat tentang FiveGate dengan desain modern yang menekankan keamanan dan otomasi akses pintu.
>
> ![Landing Page FiveGate](preview/home.png)

---

### 2. 🔐 Halaman Login Sistem

Halaman login digunakan sebagai **gerbang autentikasi** sebelum pengguna dapat mengakses sistem.

Pengguna harus memasukkan **username dan password** yang telah terdaftar. Setelah proses autentikasi berhasil, sistem akan memberikan akses sesuai dengan **role** pengguna, seperti Admin atau Karyawan.

> **Tampilan Halaman Login**
>
> Halaman login menyediakan formulir autentikasi dengan username dan password untuk memberikan akses ke sistem sesuai dengan role pengguna.
>
> ![Login Page](preview/login.png)

---

### 3. 📊 Dashboard Utama & Live Camera Monitoring

Dashboard merupakan **pusat kendali dan monitoring** sistem FiveGate. Halaman ini menampilkan informasi mengenai kondisi sistem serta aktivitas akses pintu secara *real-time*.

Salah satu fitur utama pada halaman ini adalah **Live Camera Monitoring**, yang digunakan untuk menampilkan *preview* kamera dan membantu proses identifikasi pengguna.

Dashboard juga digunakan untuk memantau antrean atau proses *capture* gambar yang berkaitan dengan aktivitas akses.

> **Tampilan Dashboard & Live Camera Monitoring**
>
> Dashboard menampilkan status sistem secara real-time dengan preview live dari kamera untuk proses identifikasi dan pengambilan data wajah pengguna.
>
> ![Dashboard Monitoring](preview/dashboard.png)

---

### 4. 👥 Manajemen Pengguna (User Management)

Fitur **User Management** digunakan oleh administrator untuk mengelola data pengguna yang memiliki hak akses terhadap sistem.

Administrator dapat melakukan beberapa operasi, seperti:

* Menambahkan pengguna baru.
* Mengubah data pengguna.
* Menghapus pengguna.
* Mendaftarkan UID kartu RFID.
* Mengatur password pengguna.
* Menentukan role atau hak akses pengguna.

Data pengguna yang dikelola meliputi **UID RFID, nama, password, dan role**.

> **Tampilan Manajemen Pengguna**
>
> Interface untuk mengelola data pengguna termasuk pendaftaran UID RFID, pengaturan password, role akses, dan data identitas pengguna.
>
> ![Manage Users](preview/user.png)

---

### 5. ⚠️ Pengguna Tidak Dikenal (Unrecognized Access)

Fitur **Unrecognized Access** digunakan untuk mencatat dan memantau percobaan akses yang dilakukan oleh pengguna yang belum teridentifikasi atau belum terdaftar dalam sistem.

Percobaan akses dapat berasal dari:

* UID kartu RFID yang belum terdaftar.
* Wajah yang belum terdaftar dalam sistem.
* Pengguna yang belum memiliki hak akses.

Data percobaan akses tersebut disimpan sebagai informasi yang dapat ditinjau oleh administrator. Data ini juga dapat digunakan sebagai referensi apabila administrator ingin mendaftarkan pengguna tersebut ke dalam sistem.

> **Tampilan Unrecognized Access**
>
> Halaman yang mencatat dan memantau semua percobaan akses dari pengguna yang belum teridentifikasi atau belum terdaftar dalam sistem.
>
> ![Unknown Users](preview/unknown%20user.png)

---

### 6. 📜 Riwayat Akses (Access History)

Fitur **Access History** digunakan untuk mencatat seluruh aktivitas akses pintu secara kronologis.

Riwayat ini dapat digunakan administrator untuk memantau aktivitas pengguna, mengetahui waktu terjadinya akses, serta melakukan penelusuran apabila terdapat aktivitas yang tidak diinginkan.

Data riwayat akses juga dapat diekspor ke dalam format **PDF dan Excel** untuk kebutuhan dokumentasi, pelaporan, maupun audit keamanan.

> **Tampilan Riwayat Akses**
>
> Sistem pencatatan kronologis seluruh aktivitas akses pintu dengan fitur ekspor ke PDF dan Excel untuk dokumentasi dan audit keamanan.
>
> ![Access History](preview/history.png)

---

## ⚙️ Detail Arsitektur & Teknologi yang Digunakan

FiveGate dirancang menggunakan pendekatan **arsitektur sistem terdistribusi** yang mengintegrasikan tiga komponen utama, yaitu **IoT, jaringan & komunikasi, serta aplikasi web dan infrastruktur cloud**.

### 1. 🔌 Perangkat IoT (Hardware & Sensor)

Perangkat IoT bertanggung jawab dalam proses identifikasi pengguna, pengambilan data, komunikasi dengan server, serta pengendalian mekanisme penguncian pintu.

* **ESP32-S3 / ESP32-CAM**
  Mikrokontroler yang menangani konektivitas Wi-Fi, pembacaan sensor, komunikasi dengan server, serta pengiriman data gambar dari kamera.

* **RFID RC522**
  Modul RFID yang digunakan untuk membaca UID kartu sebagai metode utama identifikasi pengguna.

* **Solenoid Door Lock XG-01 & Relay**
  Aktuator dan sakelar elektronik yang digunakan untuk mengendalikan mekanisme buka dan kunci pintu secara otomatis.

* **LCD I2C 16x2 & Buzzer**
  Digunakan sebagai indikator visual dan suara untuk memberikan informasi mengenai status proses autentikasi, seperti akses diterima atau ditolak.

### 2. 🌐 Jaringan & Protokol Komunikasi

FiveGate menggunakan protokol **MQTT (Message Queuing Telemetry Transport)** sebagai mekanisme komunikasi utama antara perangkat IoT dan layanan backend.

#### HiveMQ

**HiveMQ** berfungsi sebagai **MQTT Message Broker** yang menjadi pusat pertukaran pesan antara perangkat IoT, layanan pemrosesan seperti Node-RED, dan aplikasi backend.

Penggunaan MQTT memungkinkan komunikasi berlangsung secara **ringan, asinkron, dan real-time**, sehingga perangkat IoT tidak perlu berkomunikasi secara langsung dengan setiap komponen sistem.

#### Struktur Topik MQTT

FiveGate menggunakan struktur topik MQTT yang terorganisasi, antara lain:

```text
fivegate/uid/identified
fivegate/command
```

Topik tersebut digunakan untuk kebutuhan komunikasi seperti:

* `fivegate/uid/identified` — mengirimkan informasi UID atau hasil identifikasi pengguna.
* `fivegate/command` — mengirimkan perintah kepada perangkat IoT, seperti `open` untuk membuka pintu.

### 3. ☁️ Web & Cloud Infrastructure

* **Laravel 12**
  Digunakan sebagai framework utama untuk membangun REST API, backend aplikasi, autentikasi, manajemen pengguna, pengolahan data akses, serta antarmuka web administrator.

* **MongoDB**
  Digunakan sebagai database NoSQL untuk menyimpan data pengguna, UID RFID, riwayat akses, data pengguna tidak dikenal, serta log aktivitas sistem.

* **Docker**
  Digunakan untuk melakukan *containerization* terhadap layanan aplikasi sehingga setiap komponen dapat dijalankan dalam lingkungan yang terisolasi dan konsisten.

* **Minikube & Kubernetes**
  Digunakan untuk menjalankan dan mengelola aplikasi berbasis container dalam lingkungan Kubernetes, termasuk deployment, pengelolaan service, serta kebutuhan *scaling* dan orkestrasi.

---

## � Diagram Desain Sistem

Diagram desain sistem FiveGate menunjukkan hubungan dan integrasi antar komponen utama dalam ekosistem sistem kendali akses.

Diagram ini mengilustrasikan bagaimana perangkat IoT (ESP32, RFID RC522, Solenoid Lock) terhubung dengan MQTT Broker (HiveMQ), yang kemudian berkomunikasi dengan backend application (Laravel) dan database (MongoDB).

Infrastruktur cloud menggunakan Docker untuk containerization dan Kubernetes untuk orchestration, memastikan sistem dapat di-scale dan di-maintain dengan efisien.

> **Diagram Desain Sistem FiveGate**
>
> Visualisasi komponen-komponen sistem dan alur komunikasi antara IoT devices, message broker, backend, dan infrastruktur cloud.
>
> ![System Design](preview/desain%20sistem.png)

---

## 🔀 Flowchart Sistem

Flowchart FiveGate menggambarkan alur logika dan pengambilan keputusan dalam proses autentikasi dan kendali akses pintu.

Flowchart mencakup tahapan-tahapan penting seperti pembacaan UID RFID, validasi pengguna di database, pengambilan data wajah melalui kamera, pengambilan keputusan akses (terima atau tolak), pencatatan aktivitas, serta pengiriman perintah kepada perangkat IoT untuk membuka atau mengunci pintu.

Dengan flowchart ini, developer dan stakeholder dapat memahami logika bisnis sistem secara visual dan komprehensif.

> **Flowchart Proses Autentikasi & Kendali Akses**
>
> Diagram alur yang menunjukkan setiap langkah dalam proses identifikasi pengguna, validasi, dan kontrol akses pintu.
>
> ![System Flowchart](preview/flowchart.png)

---

## �🔄 Alur Kerja Sistem (System Workflow)

Secara umum, proses kerja FiveGate terdiri dari beberapa tahapan berikut:

### 1. Identifikasi Pengguna

Pengguna melakukan **tap kartu RFID** pada sensor **RFID RC522**. Sensor kemudian membaca UID kartu dan mengirimkan informasi tersebut ke mikrokontroler ESP32.

```text
User
  ↓
RFID RC522
  ↓
ESP32
```

### 2. Pengiriman Data melalui MQTT

ESP32 mengirimkan UID yang telah diperoleh melalui jaringan Wi-Fi menuju **MQTT Broker HiveMQ**.

```text
ESP32
  ↓
Wi-Fi
  ↓
HiveMQ
  ↓
MQTT Topic
```

### 3. Validasi pada Backend

Data UID yang diterima kemudian diproses oleh backend dan divalidasi terhadap data pengguna yang tersimpan di MongoDB.

```text
HiveMQ
  ↓
Backend / Laravel
  ↓
MongoDB
  ↓
Validasi Pengguna
```

### 4. Akses Berhasil

Apabila pengguna terdaftar dan memiliki hak akses:

1. Sistem memvalidasi identitas pengguna.
2. Aktivitas akses dicatat ke database.
3. Backend mengirimkan perintah `open` melalui MQTT.
4. ESP32 menerima perintah tersebut.
5. Relay diaktifkan.
6. Solenoid door lock membuka pintu.
7. LCD dan buzzer memberikan indikator bahwa akses berhasil.

```text
UID Valid
   ↓
Validasi Berhasil
   ↓
Catat Access History
   ↓
MQTT → Command: open
   ↓
ESP32
   ↓
Relay
   ↓
Solenoid Door Lock
   ↓
Pintu Terbuka
```

### 5. Akses Ditolak

Apabila UID atau identitas pengguna tidak ditemukan dalam database, sistem akan menolak akses dan mencatat percobaan tersebut sebagai **Unrecognized Access**.

```text
UID Tidak Dikenal
        ↓
   Akses Ditolak
        ↓
Catat Unrecognized Access
        ↓
      MongoDB
        ↓
   Dashboard Admin
```

Dengan alur tersebut, FiveGate tidak hanya berfungsi sebagai sistem untuk membuka dan mengunci pintu secara otomatis, tetapi juga menyediakan **autentikasi pengguna, monitoring real-time, pencatatan aktivitas, serta pengelolaan akses secara terpusat**.

---

## 🎯 Tujuan Pengembangan

FiveGate dikembangkan sebagai solusi **kendali akses pintu berbasis IoT** yang menggabungkan teknologi identifikasi, komunikasi real-time, otomasi perangkat, dan pengelolaan sistem melalui aplikasi web.

Tujuan utama pengembangan sistem ini meliputi:

* 🔐 **Secure Access** — memberikan akses pintu berdasarkan identitas pengguna yang telah terdaftar melalui RFID.
* ⚡ **Real-Time Communication** — menggunakan MQTT untuk komunikasi cepat antara perangkat dan server.
* 📹 **Face Capture** — mendukung pengambilan data wajah pengguna melalui kamera untuk verifikasi dan monitoring.
* 📡 **IoT Integration** — menghubungkan sensor, mikrokontroler, dan aktuator dalam satu sistem terintegrasi.
* 📊 **Centralized Monitoring** — menyediakan dashboard untuk memantau kondisi perangkat dan aktivitas akses secara real-time.
* 📜 **Access Logging** — menyimpan riwayat aktivitas keluar-masuk untuk kebutuhan monitoring dan audit keamanan.
* ⚠️ **Unrecognized Access Detection** — mencatat percobaan akses dari pengguna yang belum teridentifikasi.
* ☁️ **Cloud-Native Infrastructure** — menggunakan Docker dan Kubernetes sebagai fondasi deployment aplikasi berbasis container.

Dengan mengintegrasikan **RFID, Face Capture, ESP32, MQTT, Laravel, MongoDB, Docker, dan Kubernetes**, FiveGate dirancang sebagai platform kendali akses yang tidak hanya berfokus pada otomatisasi pintu, tetapi juga menyediakan **autentikasi, monitoring, pencatatan aktivitas, dan manajemen akses secara terpusat**.
