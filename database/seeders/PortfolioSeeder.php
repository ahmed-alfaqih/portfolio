<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;

class PortfolioSeeder
{
    public static function run(): void
    {
        // Seed Projects
        Project::updateOrCreate(['slug' => 'enterprise-multi-tenant-erp'], [
            'name' => 'Enterprise Multi-Tenant ERP System',
            'category' => 'Laravel/PHP',
            'short_description' => 'Enterprise-grade resource planning system for multi-branch organizations with automated financial reporting and RBAC.',
            'overview' => 'Scalable business management platform built to streamline financials, inventory control, purchase ordering, and employee activity tracking.',
            'problem_statement' => 'Medium and large enterprises struggle with fragmented legacy software.',
            'solution' => 'Engineered a centralized multi-tenant web application using Laravel with isolated database tenant support.',
            'key_features' => ['Multi-Tenant Architecture', 'RBAC Permission Matrix', 'Financial Ledger Engine', 'Low-Stock Alerts'],
            'technologies' => ['Laravel 10', 'PHP 8.2', 'MySQL', 'REST API', 'JavaScript'],
            'database_design' => 'Normalized schema with tenant_id foreign keys and ledger journal tables.',
            'architecture' => 'Layered MVC with Service Repository pattern and Redis queue workers.',
            'challenges' => 'Preventing rounding drift during multi-currency conversions.',
            'lessons_learned' => 'Database row-level locking guarantees financial consistency under high concurrency.',
            'image_path' => './assets/images/project_laravel_erp.png',
            'github_url' => 'https://github.com/ahmed-alfaqih/laravel-enterprise-erp',
            'live_demo_url' => 'https://erp-demo.ahmedalfaqih.dev',
            'featured' => true,
        ]);

        Project::updateOrCreate(['slug' => 'cybershield-auditor'], [
            'name' => 'CyberShield Vulnerability & Code Auditor',
            'category' => 'Security',
            'short_description' => 'Automated static security analysis tool that scans PHP and Python source code for OWASP Top 10 vulnerabilities.',
            'overview' => 'Static application security testing (SAST) platform tailored for software developers to detect vulnerabilities before deployment.',
            'problem_statement' => 'Developers unintentionally push hardcoded keys and unescaped SQL queries.',
            'solution' => 'Developed an AST parsing engine in Python with regex rule matching to flag vulnerability vectors.',
            'key_features' => ['OWASP Top 10 Scanner', 'Secret Leak Detection', 'CVSS Severity Rating', 'PDF Remediation Reports'],
            'technologies' => ['Python 3.11', 'PHP', 'Docker', 'SQLite', 'HTML5/CSS3'],
            'database_design' => 'Scan execution logs tied to vulnerability findings via scan_id.',
            'architecture' => 'Asynchronous worker queues processing git commit payloads inside isolated containers.',
            'challenges' => 'Eliminating false positives on dynamic PHP variable interpolations.',
            'lessons_learned' => 'Abstract Syntax Tree tokenization provides far greater accuracy than simple regex matching.',
            'image_path' => './assets/images/project_security_scanner.png',
            'github_url' => 'https://github.com/ahmed-alfaqih/cybershield-scanner',
            'live_demo_url' => 'https://scanner.ahmedalfaqih.dev',
            'featured' => true,
        ]);

        // Seed Skills
        $skillsData = [
            ['name' => 'PHP', 'category' => 'Programming Languages', 'level' => 92],
            ['name' => 'Python', 'category' => 'Programming Languages', 'level' => 85],
            ['name' => 'C++', 'category' => 'Programming Languages', 'level' => 80],
            ['name' => 'JavaScript', 'category' => 'Programming Languages', 'level' => 88],
            ['name' => 'Laravel', 'category' => 'Frameworks & Tools', 'level' => 95],
            ['name' => 'REST APIs', 'category' => 'Frameworks & Tools', 'level' => 90],
            ['name' => 'MySQL', 'category' => 'Database & Storage', 'level' => 90],
            ['name' => 'Secure Coding', 'category' => 'Engineering & Security', 'level' => 92],
        ];

        foreach ($skillsData as $skill) {
            Skill::updateOrCreate(['name' => $skill['name']], $skill);
        }

        // Seed Certificates
        Certificate::updateOrCreate(['title' => 'CCNA - Cisco Certified Network Associate'], [
            'issuer' => 'Cisco Networking Academy',
            'date' => '2024',
            'credential_id' => 'CSC-NET-884920',
            'description' => 'IP networking, routing & switching protocols, network security, and IPv4/IPv6 subnetting.',
            'badge_color' => 'cyan',
        ]);

        Certificate::updateOrCreate(['title' => 'ICDL - International Computer Driving License'], [
            'issuer' => 'ICDL Foundation',
            'date' => '2022',
            'credential_id' => 'ICDL-YE-77401',
            'description' => 'Certified proficiency in Computer Essentials, IT Security, and Database Management.',
            'badge_color' => 'emerald',
        ]);

        // Seed Experiences
        Experience::updateOrCreate(['title' => 'Senior Backend & Security Developer'], [
            'period' => '2024 - Present',
            'organization' => 'Independent Software Engineering',
            'description' => 'Architecting enterprise Laravel web applications, developing RESTful APIs, and implementing automated security auditing tools.',
        ]);

        // Seed Blog Posts
        BlogPost::updateOrCreate(['slug' => 'securing-laravel-apps'], [
            'title' => 'Securing Laravel Applications: OWASP Top 10 Prevention Strategies',
            'category' => 'Laravel',
            'tags' => ['Laravel', 'Security', 'PHP', 'OWASP'],
            'read_time' => '6 min read',
            'featured' => true,
            'summary' => 'A practical developer guide to preventing SQL Injection, XSS, CSRF, and Mass Assignment vulnerabilities in production Laravel web applications.',
            'content' => '### Introduction\nBuilding secure endpoints is paramount...',
            'published_at' => now(),
        ]);
    }
}
