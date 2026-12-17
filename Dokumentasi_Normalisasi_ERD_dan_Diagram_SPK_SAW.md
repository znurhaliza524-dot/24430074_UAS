# Laporan Normalisasi (1NF–3NF), ERD, dan Diagram Sistem

**Judul Proyek / Skripsi:** Sistem Pendukung Keputusan untuk Klasifikasi Tingkat Permasalahan Siswa SMP Xaverius Metro Menggunakan Metode SAW  
**Objek Penelitian:** SMP Xaverius Metro (Fokus Siswa Kelas VIII: VIII A, VIII B, VIII C)  
**Pengguna Sistem:** Guru BK, Wali Kelas, Wali Siswa, Siswa  
**Teknologi Target:** PHP (Laravel), MySQL (XAMPP), Pendekatan OOP, Metode Waterfall, SPK Metode SAW  

---

## 1. Perbaikan Normalisasi Basis Data (UNF → 1NF → 2NF → 3NF)

### 1.1 Unnormalized Form (UNF) → 1NF (First Normal Form)
**Masalah pada data mentah (dokumen manual):**
- Satu siswa memiliki banyak catatan kejadian di *Buku Anekdot BK*, banyak tindakan pembinaan, beberapa surat panggilan/teguran (*Teguran, SP1, SP2, SP3*), serta penilaian terhadap banyak kriteria SAW (*repeating groups*).
- Kolom `tahun_ajaran` (contoh: `2026/2027`) menggabungkan dua nilai tahun dalam satu sel.

**Aturan & Perbaikan 1NF:**
1. Menetapkan *Primary Key* unik yang didefinisikan secara eksplisit pada setiap tabel (contoh: `id_user`, `id_kelas`, `id_siswa`, `id_laporan`, dan seterusnya).
2. Memisahkan setiap grup berulang ke tabel relasional tersendiri (`laporan_permasalahans`, `pembinaans`, `surat_panggilans`, `surat_peringatans`, `sub_kriterias`, `penilaian_saws`).
3. Memecah `tahun_ajaran` menjadi atribut atomik `tahun_mulai` dan `tahun_selesai` pada tabel `semesters`.

---

### 1.2 1NF → 2NF (Second Normal Form)
**Masalah ketergantungan parsial (*partial dependency*):**
- Jika keanggotaan siswa, kelas, semester, dan wali kelas digabung pada kunci komposit `(id_semester, id_kelas, id_siswa)`, maka atribut `id_wali_kelas` hanya bergantung pada `(id_semester, id_kelas)`, bukan pada `id_siswa`.

**Aturan & Perbaikan 2NF:**
1. Memisahkan entitas `rombongan_belajars` (PK: `id_rombongan_belajar`, *unique*: `id_semester, id_kelas`) untuk menyimpan `id_wali_kelas`.
2. Memisahkan entitas `anggota_kelas` (PK: `id_anggota_kelas`, *unique*: `id_rombongan_belajar, id_siswa`) untuk mencatat riwayat siswa per kelas per semester.
3. Seluruh atribut non-kunci pada 17 tabel bergantung penuh pada *Primary Key* masing-masing tabel (dan *candidate key* kompositnya).

---

### 1.3 2NF → 3NF (Third Normal Form)
**Perbaikan untuk menghilangkan ketergantungan transitif ($PK \rightarrow A \rightarrow B$) dan atribut turunan:**
1. **Satu sumber data identitas (`users`)**: Menghapus duplikasi `nama_siswa`, `nama_wali`, dan `no_telepon` dari `siswas` dan `wali_siswas` karena keduanya sudah bergantung pada `id_user` $\rightarrow$ `users`.
2. **Menghapus redundansi konteks di `laporan_permasalahans`**: Mengganti `id_semester`, `id_siswa`, dan `id_wali_kelas` dengan satu kunci asing `id_anggota_kelas`, serta menghapus `kode_bidang` karena sudah ditentukan oleh `id_jenis_permasalahan` $\rightarrow$ `jenis_permasalahans.bidang_bk`.
3. **Menghapus FK transitif di tabel tindak lanjut**: Menghapus `id_siswa`, `id_wali_siswa`, `keterangan_masalah`, dan `uraian_kejadian` dari `pembinaans`, `surat_panggilans`, dan `surat_peringatans` karena semuanya dapat diturunkan dari `id_laporan`.
4. **Menyatukan relasi periode siswa pada SAW**: `penilaian_saws` mereferensikan `id_anggota_kelas` (*unique*: `id_anggota_kelas, id_kriteria`), dan hanya menyimpan `id_sub_kriteria` tanpa menduplikasi `nilai_input` maupun menyimpan kolom turunan (`nilai_normalisasi`, `nilai_terbobot`).
5. **Memisahkan kalkulasi SAW dari penetapan kategori**: Nilai normalisasi ($r_{ij}$), total preferensi ($V_i$), dan peringkat dihitung dinamis melalui *query*/SQL View (`v_perhitungan_saw`), sedangkan penetapan kategori oleh Guru BK disimpan di `klasifikasi_siswas` yang merujuk pada `kategori_masalahs` (*Rendah, Sedang, Tinggi*). Tidak ada ketergantungan transitif `total_preferensi` $\rightarrow$ `id_kategori_masalah`.

---

## 2. Daftar Primary Key & Foreign Key Setiap Tabel (17 Tabel)

| No | Nama Tabel | Primary Key (PK) | Foreign Key (FK) & Unique Key (UK) |
| :-: | :--- | :--- | :--- |
| 1 | `users` | `id_user` | `email` (UK) |
| 2 | `semesters` | `id_semester` | — |
| 3 | `kelas` | `id_kelas` | — |
| 4 | `rombongan_belajars` | `id_rombongan_belajar` | `id_semester` (FK), `id_kelas` (FK), `id_wali_kelas` (FK $\rightarrow$ `users.id_user`), UK(`id_semester, id_kelas`) |
| 5 | `wali_siswas` | `id_wali_siswa` | `id_user` (FK $\rightarrow$ `users.id_user`, UK) |
| 6 | `siswas` | `id_siswa` | `id_user` (FK $\rightarrow$ `users.id_user`, UK), `id_wali_siswa` (FK), `nis` (UK), `nisn` (UK) |
| 7 | `anggota_kelas` | `id_anggota_kelas` | `id_rombongan_belajar` (FK), `id_siswa` (FK), UK(`id_rombongan_belajar, id_siswa`) |
| 8 | `jenis_permasalahans` | `id_jenis_permasalahan` | `kode_masalah` (UK) |
| 9 | `laporan_permasalahans` | `id_laporan` | `kode_laporan` (UK), `id_anggota_kelas` (FK), `id_pelapor` (FK $\rightarrow$ `users`), `id_guru_bk` (FK $\rightarrow$ `users`), `id_jenis_permasalahan` (FK) |
| 10 | `pembinaans` | `id_pembinaan` | `id_laporan` (FK), `id_guru_bk` (FK $\rightarrow$ `users`) |
| 11 | `surat_panggilans` | `id_surat_panggilan` | `nomor_surat` (UK), `id_laporan` (FK), `id_guru_bk` (FK $\rightarrow$ `users`) |
| 12 | `surat_peringatans` | `id_surat_peringatan` | `nomor_surat` (UK), `id_laporan` (FK), `id_guru_bk` (FK $\rightarrow$ `users`) |
| 13 | `kriterias` | `id_kriteria` | `kode_kriteria` (UK) |
| 14 | `sub_kriterias` | `id_sub_kriteria` | `id_kriteria` (FK) |
| 15 | `penilaian_saws` | `id_penilaian_saw` | `id_anggota_kelas` (FK), `id_kriteria` (FK), `id_sub_kriteria` (FK), `id_penilai` (FK $\rightarrow$ `users`), UK(`id_anggota_kelas, id_kriteria`) |
| 16 | `kategori_masalahs` | `id_kategori_masalah` | — |
| 17 | `klasifikasi_siswas` | `id_klasifikasi_siswa` | `id_anggota_kelas` (FK, UK), `id_kategori_masalah` (FK), `id_penetap_bk` (FK $\rightarrow$ `users`) |

---

## 3. Entity Relationship Diagram (ERD — Murni 3NF)

```mermaid
erDiagram
    USERS {
        bigint id_user PK
        string name
        string email UK
        string password
        string no_hp
        enum role "guru_bk, wali_kelas, wali_siswa, siswa"
        boolean is_active
    }

    SEMESTERS {
        bigint id_semester PK
        year tahun_mulai
        year tahun_selesai
        enum semester "Ganjil, Genap"
        boolean is_active
    }

    KELAS {
        bigint id_kelas PK
        string nama_kelas
        string tingkat
    }

    ROMBONGAN_BELAJARS {
        bigint id_rombongan_belajar PK
        bigint id_semester FK
        bigint id_kelas FK
        bigint id_wali_kelas FK
    }

    WALI_SISWAS {
        bigint id_wali_siswa PK
        bigint id_user FK
        enum hubungan "Ayah, Ibu, Wali"
        text alamat
    }

    SISWAS {
        bigint id_siswa PK
        bigint id_user FK
        bigint id_wali_siswa FK
        string nis UK
        string nisn UK
        enum jenis_kelamin "L, P"
        text alamat
        boolean status_aktif
    }

    ANGGOTA_KELAS {
        bigint id_anggota_kelas PK
        bigint id_rombongan_belajar FK
        bigint id_siswa FK
    }

    JENIS_PERMASALAHANS {
        bigint id_jenis_permasalahan PK
        string kode_masalah UK
        string nama_permasalahan
        enum bidang_bk "Pribadi, Sosial, Belajar, Karier"
        text deskripsi
    }

    LAPORAN_PERMASALAHANS {
        bigint id_laporan PK
        string kode_laporan UK
        bigint id_anggota_kelas FK
        bigint id_pelapor FK
        bigint id_guru_bk FK
        bigint id_jenis_permasalahan FK
        date tanggal_kejadian
        text uraian_kejadian
        text kronologi
        text dampak
        enum status_penanganan "dilaporkan, dicatat_wali, konfirmasi_bk, diperiksa_bk, pembinaan, selesai"
        boolean is_kategori_berat
    }

    PEMBINAANS {
        bigint id_pembinaan PK
        bigint id_laporan FK
        bigint id_guru_bk FK
        date tanggal_pembinaan
        string jenis_layanan
        text uraian_penyelesaian
        text perkembangan
        boolean tampilkan_ke_wali
    }

    SURAT_PANGGILANS {
        bigint id_surat_panggilan PK
        bigint id_laporan FK
        bigint id_guru_bk FK
        string nomor_surat UK
        date tanggal_surat
        string tujuan_pemanggilan
        datetime jadwal_pertemuan
        string tempat_pertemuan
        enum status_kehadiran "dijadwalkan, hadir, tidak_hadir"
    }

    SURAT_PERINGATANS {
        bigint id_surat_peringatan PK
        bigint id_laporan FK
        bigint id_guru_bk FK
        string nomor_surat UK
        date tanggal_surat
        enum jenis_surat "Teguran, SP1, SP2, SP3"
        text arahan_pembinaan
        text pernyataan_siswa
        enum status_penyampaian "diterbitkan, diterima_wali"
    }

    KRITERIAS {
        bigint id_kriteria PK
        string kode_kriteria UK
        string nama_kriteria
        enum atribut "benefit, cost"
        decimal bobot
    }

    SUB_KRITERIAS {
        bigint id_sub_kriteria PK
        bigint id_kriteria FK
        string nama_sub_kriteria
        string range_keterangan
        decimal nilai_rating
    }

    PENILAIAN_SAWS {
        bigint id_penilaian_saw PK
        bigint id_anggota_kelas FK
        bigint id_kriteria FK
        bigint id_sub_kriteria FK
        bigint id_penilai FK
    }

    KATEGORI_MASALAHS {
        bigint id_kategori_masalah PK
        string nama_kategori "Rendah, Sedang, Tinggi"
        decimal nilai_min
        decimal nilai_max
        text keterangan_tindak_lanjut
    }

    KLASIFIKASI_SISWAS {
        bigint id_klasifikasi_siswa PK
        bigint id_anggota_kelas FK
        bigint id_kategori_masalah FK
        bigint id_penetap_bk FK
        datetime tanggal_penetapan
        text catatan_bk
    }

    USERS ||--o| WALI_SISWAS : "profil_wali"
    USERS ||--o| SISWAS : "profil_siswa"
    USERS ||--o{ ROMBONGAN_BELAJARS : "mengampu_kelas"
    SEMESTERS ||--o{ ROMBONGAN_BELAJARS : "periode"
    KELAS ||--o{ ROMBONGAN_BELAJARS : "ruang_kelas"
    ROMBONGAN_BELAJARS ||--o{ ANGGOTA_KELAS : "berisi"
    SISWAS ||--o{ ANGGOTA_KELAS : "riwayat_kelas"
    WALI_SISWAS ||--o{ SISWAS : "mengasuh"

    ANGGOTA_KELAS ||--o{ LAPORAN_PERMASALAHANS : "terlapor"
    USERS ||--o{ LAPORAN_PERMASALAHANS : "pelapor_dan_bk"
    JENIS_PERMASALAHANS ||--o{ LAPORAN_PERMASALAHANS : "kategori_kasus"

    LAPORAN_PERMASALAHANS ||--o{ PEMBINAANS : "ditindaklanjuti"
    USERS ||--o{ PEMBINAANS : "ditangani_bk"
    LAPORAN_PERMASALAHANS ||--o{ SURAT_PANGGILANS : "panggilan_wali"
    USERS ||--o{ SURAT_PANGGILANS : "penerbit_bk"
    LAPORAN_PERMASALAHANS ||--o{ SURAT_PERINGATANS : "surat_sp"
    USERS ||--o{ SURAT_PERINGATANS : "penerbit_bk"

    KRITERIAS ||--o{ SUB_KRITERIAS : "memiliki"
    ANGGOTA_KELAS ||--o{ PENILAIAN_SAWS : "dinilai_per_semester"
    KRITERIAS ||--o{ PENILAIAN_SAWS : "kriteria_uji"
    SUB_KRITERIAS ||--o{ PENILAIAN_SAWS : "nilai_dipilih"
    USERS ||--o{ PENILAIAN_SAWS : "penilai"

    ANGGOTA_KELAS ||--o| KLASIFIKASI_SISWAS : "hasil_semester"
    KATEGORI_MASALAHS ||--o{ KLASIFIKASI_SISWAS : "tingkat_masalah"
    USERS ||--o{ KLASIFIKASI_SISWAS : "ditetapkan_bk"
```

---

## 4. Class Diagram (Pendekatan OOP Laravel)

```mermaid
classDiagram
    class User {
        +int id_user
        +string name
        +string email
        +string no_hp
        +string role
        +login()
        +hasRole(role)
    }

    class Semester {
        +int id_semester
        +int tahun_mulai
        +int tahun_selesai
        +string semester
        +bool is_active
        +getLabel()
    }

    class Kelas {
        +int id_kelas
        +string nama_kelas
        +string tingkat
    }

    class RombonganBelajar {
        +int id_rombongan_belajar
        +int id_semester
        +int id_kelas
        +int id_wali_kelas
    }

    class Siswa {
        +int id_siswa
        +int id_user
        +int id_wali_siswa
        +string nis
        +string nisn
        +string jenis_kelamin
    }

    class AnggotaKelas {
        +int id_anggota_kelas
        +int id_rombongan_belajar
        +int id_siswa
        +getRiwayatLaporan()
    }

    class LaporanPermasalahan {
        +int id_laporan
        +string kode_laporan
        +int id_anggota_kelas
        +int id_pelapor
        +int id_guru_bk
        +int id_jenis_permasalahan
        +date tanggal_kejadian
        +string status_penanganan
        +bool is_kategori_berat
        +teruskanKeBK()
        +tandaiKategoriBerat()
    }

    class Pembinaan {
        +int id_pembinaan
        +int id_laporan
        +int id_guru_bk
        +date tanggal_pembinaan
        +string jenis_layanan
        +bool tampilkan_ke_wali
        +kirimInfoKeWali()
    }

    class SuratPanggilan {
        +int id_surat_panggilan
        +int id_laporan
        +string nomor_surat
        +datetime jadwal_pertemuan
        +string status_kehadiran
        +cetakSurat()
    }

    class SuratPeringatan {
        +int id_surat_peringatan
        +int id_laporan
        +string nomor_surat
        +string jenis_surat
        +string status_penyampaian
        +cetakSP()
    }

    class Kriteria {
        +int id_kriteria
        +string kode_kriteria
        +string nama_kriteria
        +string atribut
        +float bobot
    }

    class SubKriteria {
        +int id_sub_kriteria
        +int id_kriteria
        +string nama_sub_kriteria
        +float nilai_rating
    }

    class PenilaianSaw {
        +int id_penilaian_saw
        +int id_anggota_kelas
        +int id_kriteria
        +int id_sub_kriteria
    }

    class SawCalculatorService {
        +buatMatriksKeputusan(idSemester)
        +normalisasiMatriks(matriks)
        +hitungPreferensi(matriksNormal, bobot)
        +rekomendasiKategori(nilaiVi)
    }

    class KlasifikasiSiswa {
        +int id_klasifikasi_siswa
        +int id_anggota_kelas
        +int id_kategori_masalah
        +int id_penetap_bk
        +datetime tanggal_penetapan
        +simpanKeputusan()
    }

    User "1" --> "0..1" Siswa
    User "1" --> "0..*" RombonganBelajar
    Semester "1" --> "0..*" RombonganBelajar
    Kelas "1" --> "0..*" RombonganBelajar
    RombonganBelajar "1" --> "0..*" AnggotaKelas
    Siswa "1" --> "0..*" AnggotaKelas
    AnggotaKelas "1" --> "0..*" LaporanPermasalahan
    LaporanPermasalahan "1" --> "0..*" Pembinaan
    LaporanPermasalahan "1" --> "0..*" SuratPanggilan
    LaporanPermasalahan "1" --> "0..*" SuratPeringatan
    Kriteria "1" --> "1..*" SubKriteria
    AnggotaKelas "1" --> "0..*" PenilaianSaw
    Kriteria "1" --> "0..*" PenilaianSaw
    SubKriteria "1" --> "0..*" PenilaianSaw
    AnggotaKelas "1" --> "0..1" KlasifikasiSiswa
    SawCalculatorService ..> PenilaianSaw : "mengolah"
    SawCalculatorService ..> KlasifikasiSiswa : "merekomendasikan"
```

---

## 5. Use Case Diagram (4 Aktor Sistem)

```mermaid
flowchart LR
    S["Aktor: Siswa"]
    WK["Aktor: Wali Kelas"]
    BK["Aktor: Guru BK"]
    WS["Aktor: Wali Siswa"]

    subgraph SYS["Sistem SPK Klasifikasi Permasalahan Siswa (Metode SAW)"]
        UC1(["Login & Kelola Profil"])
        UC2(["Melaporkan Kasus Bullying / Pelanggaran"])
        UC3(["Melihat Riwayat & Status Laporan Pribadi"])
        UC4(["Mencatat & Mengidentifikasi Laporan Awal"])
        UC5(["Meneruskan & Mengonfirmasi Laporan ke BK"])
        UC6(["Kelola Data Siswa Kelas VIII & Semester"])
        UC7(["Periksa Kasus & Panggil Siswa"])
        UC8(["Kelola Kriteria, Bobot, & Sub-Kriteria SAW"])
        UC9(["Input Penilaian & Hitung Klasifikasi SAW"])
        UC10(["Lihat Hasil Klasifikasi: Rendah, Sedang, Tinggi"])
        UC11(["Catat Pembinaan, Surat Panggilan, & SP1-SP3"])
        UC12(["Pantau Perkembangan, Pembinaan, & Surat Anak"])
    end

    S --> UC1
    S --> UC2
    S --> UC3

    WK --> UC1
    WK --> UC4
    WK --> UC5
    WK --> UC10

    BK --> UC1
    BK --> UC6
    BK --> UC5
    BK --> UC7
    BK --> UC8
    BK --> UC9
    BK --> UC10
    BK --> UC11

    WS --> UC1
    WS --> UC10
    WS --> UC12
```

---

## 6. Flowchart / Activity Alur Sistem Usulan (End-to-End + Metode SAW)

```mermaid
flowchart TD
    A(["Mulai"]) --> B["Siswa melapor bullying atau pelanggaran ke sistem"]
    B --> C["Wali Kelas menerima, mencatat, dan identifikasi awal"]
    C --> D["Laporan diteruskan ke Guru BK"]
    D --> E{"Info sudah jelas?"}
    E -- "Belum" --> F["Guru BK meminta konfirmasi ke Wali Kelas"]
    F --> C
    E -- "Sudah" --> G["Pemanggilan siswa untuk klarifikasi dan kronologi"]
    G --> H["Input/sinkron penilaian kriteria ke tabel Penilaian SAW"]
    H --> I["Proses SAW: Matriks Keputusan X -> Normalisasi R -> Preferensi V_i"]
    I --> J["Klasifikasi Otomatis: Rendah / Sedang / Tinggi"]
    J --> K{"Masuk kategori Berat / Tinggi?"}
    K -- "Tidak (Rendah/Sedang)" --> L["Catat Pembinaan / Layanan BK di sistem"]
    K -- "Ya (Berat/Tinggi)" --> M["Terbitkan Surat Panggilan Wali Siswa"]
    M --> N["Pertemuan Wali Siswa & koordinasi pembinaan"]
    N --> O{"Perlu sanksi tertulis?"}
    O -- "Ya" --> P["Terbitkan Dokumen Teguran / SP1 / SP2 / SP3"]
    O -- "Tidak" --> L
    P --> L
    L --> Q["Wali Siswa melihat perkembangan & info pembinaan di sistem"]
    Q --> R(["Selesai"])
```

---

## 7. Sequence Diagram (Alur Pelaporan, SAW, & Tindak Lanjut)

```mermaid
sequenceDiagram
    actor Siswa
    actor WaliKelas as Wali Kelas
    participant Sistem as Aplikasi Web Laravel
    actor GuruBK as Guru BK
    actor WaliSiswa as Wali Siswa

    Siswa->>Sistem: Kirim laporan bullying atau pelanggaran
    Sistem-->>WaliKelas: Notifikasi laporan baru masuk
    WaliKelas->>Sistem: Catat identifikasi awal dan teruskan ke BK
    Sistem-->>GuruBK: Tampilkan laporan dari Wali Kelas

    opt Perlu Klarifikasi
        GuruBK->>Sistem: Minta konfirmasi ke Wali Kelas
        WaliKelas->>Sistem: Kirim konfirmasi detail siswa terlibat
    end

    GuruBK->>Sistem: Input hasil pemeriksaan dan penilaian kriteria SAW
    Sistem->>Sistem: Hitung normalisasi R_ij dan nilai preferensi V_i
    Sistem-->>GuruBK: Tampilkan peringkat dan kategori Rendah / Sedang / Tinggi

    alt Kategori Tinggi / Berat
        GuruBK->>Sistem: Terbitkan Surat Panggilan dan SP1-SP3
        Sistem-->>WaliSiswa: Tampilkan jadwal panggilan dan info pembinaan
    else Kategori Rendah / Sedang
        GuruBK->>Sistem: Simpan catatan pembinaan / konseling
        Sistem-->>WaliSiswa: Tampilkan info perkembangan jika diaktifkan
    end
```

---

## 8. State Diagram Status Penanganan Laporan

```mermaid
stateDiagram-v2
    [*] --> Dilaporkan : Siswa mengirim laporan
    Dilaporkan --> DicatatWali : Wali Kelas mencatat kasus
    DicatatWali --> KonfirmasiBK : Guru BK meminta klarifikasi
    KonfirmasiBK --> DicatatWali : Wali Kelas melengkapi info
    DicatatWali --> DiperiksaBK : Laporan diterima Guru BK
    DiperiksaBK --> Pembinaan : Siswa dipanggil dan dievaluasi SAW
    Pembinaan --> Selesai : Pembinaan atau SP tuntas
    Selesai --> [*]
```
