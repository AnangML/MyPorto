<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class BikinCvProjectSeeder extends Seeder
{
    /**
     * Seed the BikinCV resume builder portfolio project.
     */
    public function run(): void
    {
        $catWeb = ProjectCategory::firstOrCreate(
            ['slug' => 'web-apps'],
            ['name_id' => 'Aplikasi Web', 'name_en' => 'Web Applications', 'sort_order' => 1]
        );

        $catFullstack = ProjectCategory::firstOrCreate(
            ['slug' => 'fullstack'],
            ['name_id' => 'Full-Stack', 'name_en' => 'Full-Stack Systems', 'sort_order' => 3]
        );

        $techs = [
            'laravel' => Technology::firstOrCreate(['slug' => 'laravel'], ['name' => 'Laravel 12', 'icon_key' => 'laravel']),
            'php' => Technology::firstOrCreate(['slug' => 'php'], ['name' => 'PHP 8.3', 'icon_key' => 'php']),
            'tailwind' => Technology::firstOrCreate(['slug' => 'tailwind-css'], ['name' => 'Tailwind CSS', 'icon_key' => 'tailwind']),
            'alpine' => Technology::firstOrCreate(['slug' => 'alpine-js'], ['name' => 'Alpine.js', 'icon_key' => 'alpinejs']),
            'sqlite' => Technology::firstOrCreate(['slug' => 'sqlite'], ['name' => 'SQLite', 'icon_key' => 'sqlite']),
            'gemini' => Technology::firstOrCreate(['slug' => 'google-gemini'], ['name' => 'Google Gemini AI', 'icon_key' => 'ai']),
        ];

        $project = Project::firstOrCreate(
            ['slug' => 'bikincv-ats-friendly-resume-builder'],
            [
                'title_id' => 'BikinCV — ATS-Friendly Resume Builder & Modern Multi-Page PDF Generator',
                'title_en' => 'BikinCV — ATS-Friendly Resume Builder & Modern Multi-Page PDF Generator',
                'summary_id' => 'Platform pembuat CV modern dan 100% ramah ATS dengan 12 template profesional, live preview, cetak multi-page A4 presisi, terjemahan AI Google Gemini, dan privasi penuh tanpa login.',
                'summary_en' => 'A modern, 100% ATS-friendly resume builder with 12 professional templates, live preview, precise multi-page A4 printing, Google Gemini AI translation, and privacy-first zero-login design.',
                'description_id' => "BikinCV adalah aplikasi web pembuat Curriculum Vitae yang dirancang untuk mengatasi masalah gagal parsing ATS pada CV berbasis desain grafis yang penuh tabel dan elemen dekoratif.\n\n### Fitur Utama & Keunggulan Rekayasa Sistem:\n1. **100% Ramah ATS & Privacy-First Tanpa Login:**\n   Struktur heading semantik dan teks murni yang mudah dibaca mesin ATS, tanpa kewajiban registrasi; seluruh data CV tersimpan aman di LocalStorage browser pengguna.\n2. **12 Template CV Profesional:**\n   Pilihan template seperti Classic Executive, Modern Minimalist, Tech & Engineering, Swiss International, sampai Editorial, lengkap dengan kustomisasi 7 font, 3 ukuran dokumen, 4 warna aksen ATS-safe, dan zoom preview.\n3. **Instant Live Preview & Smart Multi-Page Engine:**\n   Tampilan split-screen dengan sinkronisasi real-time, deteksi tinggi konten A4 (297mm/1122.52px), garis pemisah halaman, dan shim anti-terpotong saat mencetak 1, 2, 3+ lembar PDF vektor berkualitas.\n4. **Auto-Translate Bahasa Inggris via Google Gemini AI:**\n   Terjemahan batch seluruh isi CV ke Bahasa Inggris profesional standar ATS dalam satu klik, dilengkapi backup snapshot untuk kembali ke versi Indonesia dan fallback translator client-side.\n5. **Koreksi Typo Lokal + Poles AI Hybrid Review:**\n   Normalisasi typo berbasis aturan PHP dan Hunspell CLI, plus koreksi kalimat via Cloudflare Workers AI dengan modal review per saran, word-level diff, proteksi stale content, dan undo satu langkah.\n6. **Audit Skor ATS Real-Time & Portabilitas Data:**\n   Skor ATS 0–100 dari 5 kategori dengan tombol perbaikan langsung ke seksi terkait, autosave LocalStorage, ekspor/impor JSON, serta 3 preset demo (1 halaman, multi-page, dan English ATS).",
                'description_en' => "BikinCV is a web-based Curriculum Vitae builder engineered to solve ATS parsing failures common to graphic-design CVs filled with tables and decorative vector elements.\n\n### Key Engineering Highlights & Problem Solutions:\n1. **100% ATS-Friendly & Privacy-First Zero-Login:**\n   Semantic heading hierarchy and clean plain-text structure readable by ATS bots, with no account required; all CV data stays safely in the browser's LocalStorage.\n2. **12 Professional CV Templates:**\n   Templates ranging from Classic Executive and Modern Minimalist to Tech & Engineering, Swiss International, and Editorial, complete with 7 fonts, 3 document sizes, 4 ATS-safe accent colors, and preview zoom.\n3. **Instant Live Preview & Smart Multi-Page Engine:**\n   Split-screen editing with real-time synchronization, A4 content-height detection (297mm/1122.52px), page separator lines, and anti-clipping shims for crisp 1, 2, or 3+ page vector PDF printing.\n4. **One-Click English Translation via Google Gemini AI:**\n   Batch translation of the entire CV into professional ATS-standard English, backed by a snapshot restore to Indonesian and a client-side fallback translator.\n5. **Local Typo Normalization + Hybrid AI Refinement:**\n   PHP rule-based and Hunspell CLI spelling normalization plus Cloudflare Workers AI sentence refinement with per-suggestion review modal, word-level diffs, stale-content protection, and one-step undo.\n6. **Real-Time ATS Score Audit & Data Portability:**\n   A 0–100 ATS score across 5 categories with quick-fix navigation, LocalStorage autosave, JSON export/import, and 3 demo presets (one-page, multi-page, and English ATS).",
                'role_id' => 'Full-Stack Web Developer & Product Designer',
                'role_en' => 'Full-Stack Web Developer & Product Designer',
                'client_name' => 'Personal Engineering Project (Production-Ready)',
                'project_url' => null,
                'repository_url' => 'https://github.com/AnangML/BikinCV',
                'cover_image_path' => null,
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 6,
                'published_at' => now(),
            ]
        );

        if ($project->wasRecentlyCreated) {
            $project->categories()->sync([$catWeb->id, $catFullstack->id]);
            $project->technologies()->sync([
                $techs['laravel']->id,
                $techs['php']->id,
                $techs['alpine']->id,
                $techs['tailwind']->id,
                $techs['gemini']->id,
                $techs['sqlite']->id,
            ]);
        }
    }
}
