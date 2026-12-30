<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class BaksoProjectSeeder extends Seeder
{
    /**
     * Seed the BAKSO population archive portfolio project.
     */
    public function run(): void
    {
        $catWeb = ProjectCategory::firstOrCreate(
            ['slug' => 'web-apps'],
            ['name_id' => 'Aplikasi Web', 'name_en' => 'Web Applications', 'sort_order' => 1]
        );

        $catApi = ProjectCategory::firstOrCreate(
            ['slug' => 'backend-api'],
            ['name_id' => 'Backend & API', 'name_en' => 'Backend & API', 'sort_order' => 2]
        );

        $catFullstack = ProjectCategory::firstOrCreate(
            ['slug' => 'fullstack'],
            ['name_id' => 'Full-Stack', 'name_en' => 'Full-Stack Systems', 'sort_order' => 3]
        );

        $techs = [
            'laravel' => Technology::firstOrCreate(['slug' => 'laravel'], ['name' => 'Laravel 12', 'icon_key' => 'laravel']),
            'php' => Technology::firstOrCreate(['slug' => 'php'], ['name' => 'PHP 8.3', 'icon_key' => 'php']),
            'mysql' => Technology::firstOrCreate(['slug' => 'mysql'], ['name' => 'MySQL', 'icon_key' => 'mysql']),
            'tailwind' => Technology::firstOrCreate(['slug' => 'tailwind-css'], ['name' => 'Tailwind CSS', 'icon_key' => 'tailwind']),
            'typescript' => Technology::firstOrCreate(['slug' => 'typescript'], ['name' => 'TypeScript', 'icon_key' => 'typescript']),
            'react' => Technology::firstOrCreate(['slug' => 'react'], ['name' => 'React', 'icon_key' => 'react']),
            'inertia' => Technology::firstOrCreate(['slug' => 'inertiajs'], ['name' => 'Inertia.js', 'icon_key' => 'inertia']),
        ];

        $project = Project::firstOrCreate(
            ['slug' => 'bakso-basis-arsip-kependudukan-sosial-online'],
            [
                'title_id' => 'BAKSO — Basis Arsip Kependudukan Sosial Online',
                'title_en' => 'BAKSO — Community Population Archive & Social Records System',
                'summary_id' => 'Aplikasi web arsip kependudukan untuk mengelola Kartu Keluarga, penduduk, mutasi, dokumen privat, dan wilayah hierarkis dengan ekspor PDF/Excel, audit log, serta enkripsi data sensitif.',
                'summary_en' => 'A web-based population archive system for managing family cards, resident records, mutations, private documents, and hierarchical regions with PDF/Excel exports, audit logs, and encrypted sensitive data.',
                'description_id' => "BAKSO (Basis Arsip Kependudukan Sosial Online) adalah aplikasi web arsip kependudukan yang dirancang untuk menggantikan pengelolaan data warga berbasis spreadsheet manual di lingkup RT, RW, Desa, atau Kelurahan.\n\n### Fitur Utama & Keunggulan Rekayasa Sistem:\n1. **Arsip Kartu Keluarga & Penduduk Terpusat:**\n   Pengelolaan data Kartu Keluarga (No. KK unik) dan Penduduk (NIK unik) yang saling terhubung, lengkap dengan hubungan keluarga, status tinggal, mutasi penduduk, serta soft delete dan restore data.\n2. **Enkripsi Data Sensitif & Blind Index:**\n   NIK dan No. KK disimpan terenkripsi di database (Laravel encrypted cast) dengan blind index HMAC-SHA256 sehingga pencarian exact tetap cepat tanpa menyimpan data mentah.\n3. **Kontrol Akses Berbasis Peran & Wilayah:**\n   Pemisahan peran Admin dan Operator dengan scoping wilayah hierarkis fleksibel (RT/RW/Desa/Kelurahan), policy per record, serta perlindungan dokumen privat di storage lokal.\n4. **Ekspor PDF & Excel:**\n   Ekspor daftar penduduk dan profil KK ke PDF berkop instansi dinamis (DomPDF) serta Excel (maatwebsite/excel) mengikuti filter dan cakupan wilayah.\n5. **Audit Log & Pengaturan Instansi:**\n   Pencatatan aktivitas sensitif (login, CRUD, ekspor, unduh dokumen) dengan spatie/laravel-activitylog serta pengaturan identitas instansi dan kop laporan.\n6. **Antarmuka Modern & Responsif:**\n   Dibangun dengan Laravel 13, Inertia.js, React, TypeScript, dan Tailwind CSS v4 untuk pengalaman SPA-like yang nyaman di desktop maupun ponsel.",
                'description_en' => "BAKSO (Basis Arsip Kependudukan Sosial Online) is a web-based population archive application designed to replace manual spreadsheet workflows for resident data in RT, RW, village, or subdistrict scopes.\n\n### Key Engineering Highlights & Problem Solutions:\n1. **Centralized Family Card & Resident Archives:**\n   Manage Kartu Keluarga (unique family card numbers) and residents (unique national IDs) linked together, complete with family relationships, residency status, population mutations, soft deletes, and restore support.\n2. **Sensitive Data Encryption & Blind Indexing:**\n   National IDs and family card numbers are encrypted at rest (Laravel encrypted casts) with HMAC-SHA256 blind indexes, keeping exact-match searches fast without storing raw values.\n3. **Role & Region-Based Access Control:**\n   Separate Admin and Operator roles with flexible hierarchical region scoping (RT/RW/village/subdistrict), per-record policies, and private document protection on local storage.\n4. **PDF & Excel Exports:**\n   Export resident lists and family card profiles to PDF with dynamic official letterheads (DomPDF) and Excel (maatwebsite/excel) following active filters and assigned regions.\n5. **Audit Log & Institution Settings:**\n   Track sensitive actions (login, CRUD, exports, document downloads) with spatie/laravel-activitylog, plus manage institution identity and report letterheads.\n6. **Modern & Responsive Interface:**\n   Built with Laravel 13, Inertia.js, React, TypeScript, and Tailwind CSS v4 for a fast SPA-like experience on desktop and mobile.",
                'role_id' => 'Full-Stack Web Developer & System Designer',
                'role_en' => 'Full-Stack Web Developer & System Designer',
                'client_name' => 'Personal Engineering Project (Production-Ready)',
                'project_url' => null,
                'repository_url' => null,
                'cover_image_path' => null,
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 5,
                'published_at' => now(),
            ]
        );

        if ($project->wasRecentlyCreated) {
            $project->categories()->sync([$catWeb->id, $catFullstack->id, $catApi->id]);
            $project->technologies()->sync([
                $techs['laravel']->id,
                $techs['php']->id,
                $techs['inertia']->id,
                $techs['react']->id,
                $techs['typescript']->id,
                $techs['tailwind']->id,
                $techs['mysql']->id,
            ]);
        }
    }
}
