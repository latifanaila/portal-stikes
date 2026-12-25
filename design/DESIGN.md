---
name: "STIKes Banua Sehat — Portal Kesehatan"
description: "Sistem desain bersih, modern, dan terpercaya bernuansa kesehatan untuk portal akademik dan direktori lahan praktik klinik STIKes Banua Sehat."
---

## Overview

STIKes Banua Sehat adalah portal institusi pendidikan tinggi ilmu kesehatan (fiktif) yang melayani calon mahasiswa, mahasiswa aktif, pembimbing klinik, dan administrator kampus. Antarmuka dirancang agar **bersih, modern, terpercaya, dan bernuansa kesehatan** dengan ruang napas yang lega, hierarki tipografi yang tegas, serta keterbacaan tinggi di perangkat desktop (`1366px`) maupun mobile (`360px`).

Gaya visual mengadopsi pendekatan **Corporate / Modern Healthcare** dengan latar putih bersih dan abu-abu muda yang menenangkan, dipadukan warna utama **Teal Medis (`#0F766E`)** serta sentuhan **Oranye Lembut (`#C2410C` / `#FFEDD5`)** untuk penanda kategori, status kapasitas, dan aksen hangat.

## Colors

Palet berfokus pada mode terang (light mode) untuk menjaga kesan klinis yang bersih, higienis, dan mudah dipindai:

- **Primary (`#0F766E`):** Teal utama institusi untuk tombol aksi utama, tautan aktif, dan penekanan merek.
- **Background & Surface (`#F8FAFC`, `#FFFFFF`):** Putih bersih untuk kartu dan navbar, serta abu-abu muda untuk latar halaman agar pemisahan antarbagian terasa ringan.
- **Tertiary / Aksen Oranye Lembut (`#C2410C`, `#FFEDD5`, `#FB923C`):** Digunakan secara terukur untuk lencana pengumuman, sorotan program, dan indikator kapasitas.
- **Status Fungsional:** Hijau (`#15803D`) untuk status aktif/tersedia, kuning (`#B45309`) untuk peringatan kapasitas terbatas, merah (`#B91C1C`) untuk aksi hapus/error.

```yaml
colors:
  primary: "#0F766E"
  on-primary: "#FFFFFF"
  primary-container: "#CCFBF1"
  on-primary-container: "#115E59"
  secondary: "#334155"
  on-secondary: "#FFFFFF"
  secondary-container: "#E2E8F0"
  on-secondary-container: "#1E293B"
  tertiary: "#C2410C"
  on-tertiary: "#FFFFFF"
  tertiary-container: "#FFEDD5"
  on-tertiary-container: "#9A3412"
  accent-soft: "#FB923C"
  background: "#F8FAFC"
  on-background: "#0F172A"
  surface: "#FFFFFF"
  on-surface: "#0F172A"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F1F5F9"
  surface-container: "#E2E8F0"
  surface-container-high: "#CBD5E1"
  on-surface-variant: "#475569"
  outline: "#64748B"
  outline-variant: "#E2E8F0"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#166534"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#92400E"
  error: "#B91C1C"
  on-error: "#FFFFFF"
  error-container: "#FEE2E2"
  on-error-container: "#991B1B"
```

## Typography

Kombinasi dua jenis huruf sans-serif modern untuk menyeimbangkan ketegasan judul institusi dengan kenyamanan membaca paragraf panjang berbahasa Indonesia:

- **Instrument Sans** digunakan untuk judul hero, judul bagian, dan nama kartu dengan tracking rapat yang rapi.
- **Plus Jakarta Sans** digunakan untuk teks isi, label tombol, formulir, dan tabel agar tetap jernih di ukuran kecil maupun layar mobile `360px`.
- **Red Hat Mono** digunakan untuk angka statistik (`tabular-nums`), tanggal, dan kode registrasi lahan praktik.

```yaml
typography:
  display-lg:
    fontFamily: "Instrument Sans"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Instrument Sans"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.4px
  headline-lg:
    fontFamily: "Instrument Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Instrument Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Instrument Sans"
    fontSize: 26px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Instrument Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.1px
  title-lg:
    fontFamily: "Instrument Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Red Hat Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.3px
```

## Layout & Spacing

Sistem tata letak menggunakan **Grid 12-kolom** pada viewport desktop (`1366px`, lebar konten maksimum `1240px` dengan margin samping `63px` atau `px-8`) dan **Grid 1-kolom** pada viewport mobile (`360px` dengan padding horizontal `16px`).

- Pada desktop, kartu berita, program studi, fasilitas, dan lahan praktik disusun dalam grid 3 kolom atau 2 kolom dengan `items-stretch` dan `h-full` agar tinggi kartu selalu seragam.
- Pada mobile (`360px`), seluruh grid kartu runtuh menjadi 1 kolom penuh, navbar berubah menjadi tombol menu hamburger dengan drawer/dropdown, filter program studi melebar penuh (`w-full`), dan tabel admin dibungkus kontainer `overflow-x-auto` agar halaman tidak melebar ke samping.
- Skala jarak berbasis kelipatan `4px` / `8px` dengan jarak antar bagian vertikal yang konsisten (`64px` di desktop, `40px` di mobile).

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki kedalaman mengandalkan **lapisan permukaan tonal** (`#F8FAFC` latar halaman vs `#FFFFFF` permukaan kartu) yang dipadukan dengan garis batas tipis (`1px solid #E2E8F0`) dan bayangan sangat lembut (`0 1px 3px rgba(15, 23, 42, 0.06)`). Hindari bayangan tebal atau efek kaca buram yang berlebihan agar tampilan tetap klinis dan mudah dipindai.

## Shapes

Sudut membulat yang konsisten mencerminkan keramahan layanan kesehatan sekaligus keteraturan akademik:

- Tombol utama, input formulir, dan kontainer gambar menggunakan radius `8px`–`12px`.
- Kartu informasi, panel formulir, dan kotak sambutan menggunakan radius `16px`.
- Lencana kategori, chip filter program studi, dan indikator status menggunakan bentuk pil penuh (`9999px`).

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi berlangsung cepat dan halus tanpa animasi dekoratif yang mengganggu fokus pembaca. Perubahan status hover pada tombol dan kartu menggunakan kurva `ease-out` selama `150ms`, sedangkan pembukaan menu hamburger atau modal konfirmasi menggunakan `220ms`. Seluruh animasi menghormati `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada bicara:** Formal-ramah, informatif, meyakinkan, dan ringkas dalam **Bahasa Indonesia baku** yang mudah dipahami calon mahasiswa maupun mitra rumah sakit.
- **Kapitalisasi:** *Title Case* untuk judul bagian dan nama program studi; *Sentence case* untuk paragraf, label formulir, dan pesan status.
- **Label tombol:** Gunakan kata kerja atau tujuan yang jelas seperti *"Lihat Program Studi"*, *"Lahan Praktik Klinik"*, *"Masuk ke Panel Admin"*, *"Simpan Lahan Praktik"*.
- **Format angka & tanggal:** Gunakan format tanggal Indonesia (`24 Desember 2026`), angka kapasitas dengan satuan jelas (`24 Mahasiswa`), dan `tabular-nums` pada seluruh angka statistik dan tabel.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
