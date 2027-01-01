<?php

namespace Database\Seeders;

use App\Models\Chunk;
use App\Models\Experience;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Chunk cleanup first: bulk deletes bypass model events, so stale
        // chunks would otherwise survive a standalone re-seed.
        Chunk::query()->delete();
        Project::query()->delete();
        Post::query()->delete();
        Experience::query()->delete();

        // =====================================================================
        // 5. PROJECTS (Top 4 Featured + Alaala Collections & Green Campus Evolution demoted)
        // =====================================================================

        // Project 1: Plinth
        Project::create([
            'title' => 'Plinth',
            'slug' => 'plinth',
            'summary' => 'Multi-tenant B2B SaaS for managing clients, projects, and tasks across workspaces with 4-tier RBAC and a Redis-cached metrics dashboard.',
            'description' => "Plinth models a production-style multi-tenant B2B SaaS. Data is workspace-scoped with tenant isolation enforced at the database query level, and 4-tier role-based access control (owner, admin, member, viewer) is enforced on every mutating endpoint. Inputs are validated with Zod before controllers run, and the metrics dashboard is cached in Redis with explicit write invalidation.\n\nBuilt with a layered modular backend (routes/controller/service/model/validation) and verified by a Jest + Supertest integration test suite.",
            'highlights' => [
                'Tenant isolation enforced directly at the database query level across workspaces.',
                '4-tier RBAC (owner, admin, member, viewer) enforced on every mutating endpoint, with member invites and workspace switching.',
                'Validation-first REST API using Zod schemas and JWT authentication via httpOnly cookies.',
                'Workspace metrics dashboard backed by MongoDB aggregation pipelines and cached in Redis with explicit invalidation on writes.',
                'Integration test suite with Jest + Supertest covering tenant isolation and soft-delete behavior inside Docker + GitHub Actions CI.',
            ],
            'tags' => [
                'React 19', 'TypeScript', 'Node.js', 'Express 5', 'MongoDB', 'Redis',
                'Zod', 'Docker', 'Jest', 'Supertest', 'JWT', 'httpOnly Cookies',
                'GitHub Actions', 'Tailwind CSS', 'Vite',
            ],
            'url' => 'https://workpilot-beige.vercel.app/',
            'github_url' => 'https://github.com/jvecinadev/plinth',
            'live_url' => 'https://workpilot-beige.vercel.app/',
            'images' => [
                'https://res.cloudinary.com/dn8e584nq/image/upload/v1787955399/plinth_cover.png',
            ],
            'featured' => true,
            'body' => implode("\n\n", [
                "What It Is: Plinth (live at https://workpilot-beige.vercel.app/, GitHub: https://github.com/jvecinadev/plinth) is a multi-tenant B2B SaaS platform built by John Francis Vecina for managing clients, projects, and tasks across team workspaces.",
                "Engineering Proof & Architecture: Tenant isolation is enforced at the database query level so workspace data never leaks across tenants. Every mutating endpoint enforces a 4-tier RBAC model (owner, admin, member, viewer) and validates inputs with Zod schemas before controllers run. Authentication uses JWTs in httpOnly cookies.",
                "Caching & Verification: The workspace metrics dashboard uses MongoDB aggregation pipelines cached in Redis with explicit cache invalidation on writes. Cross-tenant isolation and soft-delete behavior are verified with an automated Jest + Supertest integration test suite running in Docker and GitHub Actions.",
            ]),
        ]);

        // Project 2: Bantay PH
        Project::create([
            'title' => 'Bantay PH',
            'slug' => 'bantay-ph',
            'summary' => 'Civic issue-reporting platform for barangay-level governance with per-request DB RBAC and race-condition-safe verification workflows.',
            'description' => "Bantay PH is a full-stack community issue-reporting platform designed for barangay-level (Philippine local government) governance. Residents submit civic reports (potholes, flooding, broken streetlights), which move through a strict verification and resolution pipeline handled by validators and staff. The backend uses Node.js, Express 5, Prisma, and MySQL with a layered modular architecture, while the frontend uses React 19, TypeScript, Tailwind CSS, TanStack Query, and Zustand.",
            'highlights' => [
                'Per-request database permission resolution (role-to-permission mapping resolved dynamically from MySQL rather than relying on stale JWT roles).',
                'Race-condition-safe transactional state machine enforcing the report verification and resolution lifecycle.',
                'Complete status history and immutable audit trails for every civic report transition.',
                'Prisma + MySQL schema with decimal-precision geolocation coordinates, unique validator verification constraints, and explicit cascade/restrict rules.',
                'React 19 + TypeScript frontend powered by TanStack Query, Zustand, and a Leaflet interactive map picker.',
            ],
            'tags' => [
                'React 19', 'TypeScript', 'Node.js', 'Express 5', 'Prisma', 'MySQL',
                'TanStack Query', 'Zustand', 'Tailwind CSS', 'Leaflet', 'Zod', 'RBAC', 'Vercel',
            ],
            'url' => 'https://bantay-ph-five.vercel.app',
            'github_url' => 'https://github.com/jvecinadev/bantay-ph',
            'live_url' => 'https://bantay-ph-five.vercel.app',
            'images' => [
                'https://res.cloudinary.com/dn8e584nq/image/upload/v1789970739/bantaycover.png',
            ],
            'featured' => true,
            'body' => implode("\n\n", [
                "What It Is: Bantay PH (live at https://bantay-ph-five.vercel.app, GitHub: https://github.com/jvecinadev/bantay-ph) is a civic issue-reporting platform for barangay-level governance in the Philippines where residents submit issues, validators verify them, and staff resolve them.",
                "Engineering Proof & Architecture: Enforces per-request database permission resolution so role-to-permission changes take effect immediately without stale JWT roles. Report status transitions run inside a race-condition-safe transactional state machine in MySQL + Prisma with complete history and audit trails.",
                "Schema & Frontend State: The Prisma schema enforces decimal-precision map coordinates, unique verification per validator, and deliberate cascade/restrict rules. The React 19 + TypeScript frontend pairs TanStack Query for server state, Zustand for auth state, and Leaflet for map pinning.",
            ]),
        ]);

        // Project 3: Vouch
        Project::create([
            'title' => 'Vouch',
            'slug' => 'vouch',
            'summary' => 'Local, privacy-first AI security reviewer for git diffs using Bandit, Semgrep, tree-sitter, and Ollama with automated patch verification and SARIF export.',
            'description' => "Vouch is a local, privacy-first AI security reviewer for git diffs. It scans code changes with Bandit, Semgrep, and tree-sitter AST analysis, detects removed security safeguards, triages findings using a local AI model via Ollama, and verifies candidate patches through an automated apply → parse → confirm pipeline before exporting SARIF reports.",
            'highlights' => [
                'Detects both newly introduced vulnerabilities and removed security safeguards in git diffs using Bandit, Semgrep, and tree-sitter.',
                'Privacy-first local AI triage powered by Ollama so proprietary source code never leaves the developer machine.',
                'Automated patch verification loop (apply → parse → confirm) that validates AI-suggested fixes against syntax and security scanners.',
                'Exports standardized SARIF reports for seamless integration with GitHub Code Scanning and CI workflows.',
                'Interactive Gradio UI and CLI tested with pytest.',
            ],
            'tags' => [
                'Python', 'Gradio', 'Ollama', 'Bandit', 'Semgrep', 'tree-sitter', 'Git', 'pytest', 'SARIF',
            ],
            'url' => 'https://github.com/jvecinadev/vouch',
            'github_url' => 'https://github.com/jvecinadev/vouch',
            'live_url' => null,
            'images' => [
                'https://res.cloudinary.com/dn8e584nq/image/upload/v1794394708/Vouch_Secure_Code_Review_Poster.png',
            ],
            'featured' => true,
            'body' => implode("\n\n", [
                "What It Is: Vouch (GitHub: https://github.com/jvecinadev/vouch) is a local, privacy-first AI security reviewer for git diffs built in Python by John Francis Vecina.",
                "Engineering Proof & Pipeline: Vouch combines static analysis (Bandit, Semgrep) and AST parsing (tree-sitter) to detect vulnerabilities and removed safeguards in git diffs. It triages findings using a local LLM via Ollama and runs an automated patch verification loop (apply → parse → confirm) to guarantee suggested fixes compile and resolve the finding. Supports SARIF export and includes a Gradio interface and pytest test suite.",
            ]),
        ]);

        // Project 4: jvecina.dev
        Project::create([
            'title' => 'jvecina.dev',
            'slug' => 'jvecina-dev',
            'summary' => 'Full-stack developer portfolio with grounded RAG AI agent powered by PostgreSQL pgvector, Gemini embeddings, and live GitHub README sync.',
            'description' => "Full-stack portfolio and grounded Retrieval-Augmented Generation (RAG) AI agent for John Francis Vecina. Combines PostgreSQL pgvector and Google Gemini embeddings for citation-backed Q&A over projects and experience, with build-time project synchronization and live GitHub README fetching to prevent documentation drift.",
            'highlights' => [
                'Grounded RAG pipeline using PostgreSQL 16 pgvector (768-dim cosine similarity search) and Google Gemini embeddings.',
                'Build step syncs project metadata and pulls live GitHub README content to prevent portfolio drift.',
                'Strict >0.50 cosine similarity threshold and deterministic fallback when retrieval returns 0 matching chunks.',
                'Full request telemetry in rag_logs tracking latency, token consumption, cited chunks, and user feedback.',
            ],
            'tags' => [
                'PostgreSQL', 'pgvector', 'Laravel', 'FastAPI', 'Python', 'Gemini API', 'React 19', 'TypeScript', 'Tailwind CSS',
            ],
            'url' => 'https://jvecinadev-rag.vercel.app/',
            'github_url' => 'https://github.com/jvecinadev/jvecina.dev',
            'live_url' => 'https://jvecinadev-rag.vercel.app/',
            'images' => [
                'https://res.cloudinary.com/dn8e584nq/image/upload/v1796586337/Screenshot_2026-12-07_031455.png',
            ],
            'featured' => true,
            'body' => implode("\n\n", [
                "What It Is: jvecina.dev (live at https://jvecinadev-rag.vercel.app/, GitHub: https://github.com/jvecinadev/jvecina.dev) is John Francis Vecina's developer portfolio featuring a grounded RAG AI agent.",
                "Engineering Proof: Uses PostgreSQL pgvector and Gemini embeddings (768 dimensions) for semantic retrieval with inline [1], [2] source citations and zero-hallucination guardrails. Syncs project data and pulls live GitHub READMEs to prevent documentation drift between repositories and the portfolio.",
            ]),
        ]);

        // Project 5: Green Campus Evolution (non-featured open-source project)
        Project::create([
            'title' => 'Green Campus Evolution',
            'slug' => 'green-campus-evolution',
            'summary' => 'Open-source, gamified, photo-verified eco-tracking platform for schools where PostgreSQL PL/pgSQL triggers enforce points, ranks, garden stages, endorsement limits, and log immutability.',
            'description' => "Green Campus Evolution is an open-source, school-agnostic gamified eco-tracking platform for schools. Learners submit photos of eco-activities; an optional AI pre-screen gives the reviewing officer an advisory confidence score; section officers approve or reject; verified logs award points, raise the learner's rank, and grow the section's shared virtual garden; classmates endorse verified work; and administrators generate monthly PDF certificates for top performers.\n\nBusiness rules — activity point values, learner ranks, garden stages, endorsement limits, audit append-only behavior, and log immutability — are enforced inside PostgreSQL 16 through PL/pgSQL triggers and functions rather than in application code, so they hold no matter which client talks to the database. Custom SQLSTATE codes (UE403, UE422, UE429) are mapped to RFC 7807 application/problem+json responses by the FastAPI API.",
            'highlights' => [
                'Rules live in the database: PL/pgSQL triggers set the point value per activity on insert (the client cannot supply it), force every new log to PENDING, award points and recompute learner rank plus section garden stage on verification, make verified/rejected logs immutable, and forbid log deletion.',
                'Endorsement integrity enforced in PostgreSQL: active learner only, same section as the endorser, verified logs only, never one\'s own, and a configurable daily limit of 5 — with endorsements immutable once created and the audit log append-only.',
                'Advisory-only AI pre-screening (stub / Google Gemini / Groq) that never approves or rejects a log; confidence bands (high ≥ 0.75, review ≥ 0.40) prioritize the human officer queue and transient provider failures degrade safely to "unavailable" with retries and backoff.',
                'Photo hygiene and private storage: file-signature content-type validation, JPEG/PNG up to 5 MiB, EXIF stripping, downscaling, SHA-256 duplicate-photo detection, and short-lived signed URLs for retrieval.',
                'Hardened auth: Argon2id password hashing, 15-minute access tokens, 7-day rotating refresh tokens in HttpOnly cookies, dual-mode cookie/Bearer auth, forced password change on first login, and 5-attempt lockout for 15 minutes.',
                'Admin tooling without redeploys: configurable daily limits, backdating window, AI thresholds and certificate counts, atomic all-or-nothing bulk CSV user import, endorsement-pattern collusion report, CSV report export, immutable audit log, and monthly PDF certificates (single file or ZIP) via ReportLab.',
                'Verified end to end against a real PostgreSQL 16 instance with pytest + HTTPX integration tests in rolled-back transactions, plus GitHub Actions CI covering backend, frontend, Docker smoke test, and dependency audits with Dependabot.',
            ],
            'tags' => [
                'Next.js 16', 'React 19', 'TypeScript', 'Tailwind CSS 4', 'React Hook Form', 'Zod',
                'Recharts', 'FastAPI', 'Python 3.11', 'SQLAlchemy 2', 'Pydantic v2', 'Alembic',
                'PostgreSQL 16', 'PL/pgSQL Triggers', 'PyJWT', 'Argon2id', 'Pillow', 'ReportLab',
                'Docker', 'Docker Compose', 'GitHub Actions', 'Dependabot', 'pytest', 'HTTPX',
                'Gemini', 'Groq', 'RFC 7807', 'MIT License',
            ],
            'url' => 'https://github.com/jvecinadev/green-campus-evolution',
            'github_url' => 'https://github.com/jvecinadev/green-campus-evolution',
            'live_url' => null,
            'images' => [
                'https://res.cloudinary.com/dn8e584nq/image/upload/f_auto/q_auto/green-cover.png',
            ],
            'featured' => false,
            'body' => implode("\n\n", [
                "What It Is: Green Campus Evolution (GitHub: https://github.com/jvecinadev/green-campus-evolution) is an open-source, school-agnostic, gamified and photo-verified eco-tracking platform built by John Francis Vecina. It replaces paper environmental-program checklists with an auditable workflow: a learner logs an eco-activity with a photo, an optional AI pre-screen scores it for the reviewer, a section officer approves or rejects, verified logs award points and grow the section garden, classmates endorse good work, and administrators generate monthly PDF certificates for top performers.",

                "Engineering Proof & Database-Enforced Rules: The distinguishing decision is that business rules live in PostgreSQL 16 as PL/pgSQL triggers and functions (database/schema.sql, with database/triggers.sql as a readable reference copy). Triggers compute the point value for each activity type on insert so a client can never supply it, force new logs to PENDING, resolve learner rank and section garden stage when a log is verified, block modification or deletion of finalized logs, validate endorsement scope and the daily cap, keep the audit log append-only, and auto-create notifications on rank change and garden-stage change. Core tables include users, section_gardens, officer_sections, eco_profiles, eco_logs, endorsements, notifications, certificates, audit_logs, refresh_tokens, and system_settings, with enums for user_role, activity_type, log_status, eco_rank_t, and garden_stage_t.",

                "Gamification Rules: Activity points are Waste Segregation 5, Creative Recycling 10, Campus / Home Gardening 15, and Community Clean-Up 20. Learner ranks are Eco Seed (0+), Green Sprout (50+), and Forest Guardian (150+). Section garden stages are Barren Plot (0+), Seedling Bed (500+), Blooming Garden (1,500+), and Eco Sanctuary (3,000+). Endorsements are worth +1 point each, capped at 5 per learner per day, limited to verified logs in the endorser's own section and never one's own. Points only count after human verification, and dates are evaluated in the Asia/Manila time zone.",

                "AI Pre-Screening: The pre-screen returns whether the photo looks eco-related, whether it matches the declared activity, a 0–1 confidence score, descriptive labels, and spam indicators. Providers are stub (deterministic, default), Google Gemini, Groq (OpenAI-compatible), and none. Confidence is bucketed into High / Medium / Low using admin-configurable thresholds, transient failures (timeouts, rate limits, 5xx) are retried with backoff, and the AI is strictly advisory — a human officer always makes the final decision. Photos sent to an external provider leave the deployment's infrastructure, so provider data terms must be reviewed before enabling one for real learner photos.",

                "Security & Platform: Argon2id password hashing, 15-minute access tokens plus 7-day rotating refresh tokens in HttpOnly cookies (with a Bearer fallback for scripts and tools), forced password change on first login for provisioned accounts, 5-attempt account lockout for 15 minutes, strict CORS allow-list with credentials, private photo and certificate storage served only through short-lived signed URLs (900s default), EXIF stripping and downscaling, content-type validation by file signature, SHA-256 duplicate-photo detection, RFC 7807 problem+json errors, and /health plus /ready probes for orchestration.",

                "Admin & Reporting: Role-based access control for LEARNER, OFFICER, and ADMIN. Administrators get a school-wide dashboard with section standings, user and section management, atomic bulk CSV user import (username, full_name, role, section_name, temporary_password; all rows succeed or none do), runtime system settings that need no redeploy (daily_submission_limit 10, daily_endorsement_limit 5, backdating_days 7, certificates_top_n 3, ai_prescreening_enabled, ai_bands), an endorsement-pattern report to surface possible collusion, CSV report export, an immutable audit log, and monthly certificates with ranking preview, PDF generation, and ZIP download.",

                "Architecture & Stack: Frontend is Next.js 16 (App Router) with React 19, TypeScript, Tailwind CSS 4, React Hook Form, Zod, Recharts, Sonner, and Lucide across auth, learner, officer, admin, profile, help, about, and privacy routes. Backend is FastAPI with Uvicorn, SQLAlchemy 2, Pydantic v2, Alembic, PyJWT, Passlib Argon2id, Pillow, and ReportLab, with routers for auth, logs, verify, gamification, notifications, and admin, versioned under /api/v1. Infrastructure is Docker Compose (PostgreSQL 16 + API), GitHub Actions CI, and Dependabot; testing is pytest + HTTPX against a real PostgreSQL instance so the triggers are exercised end to end, with each test in a rolled-back transaction.",

                "Running It Locally: Prerequisites are Docker with Docker Compose and Node.js 20.9+. Create apps/api/.env with JWT_SECRET_KEY (generate via openssl rand -hex 32) and AI_PROVIDER=stub, then run cd infrastructure && docker compose up -d --build — on first run PostgreSQL loads schema.sql (tables, functions, triggers) followed by seed.sql (sections and default settings). The API serves on http://localhost:8000 with Swagger UI at /docs, and PostgreSQL is exposed on host port 5434. Optional demo data (fictional, local development only) is loaded with docker exec -it green_campus_api python seed_demo.py, and the web app runs with cd apps/web && npm install && npm run dev on http://localhost:3000. The full REST reference is in docs/API_REFERENCE.md with an OpenAPI snapshot at docs/openapi.json, regenerated by apps/api/generate_docs.py. For a clean slate: docker compose down -v then bring the stack back up.",

                "Open-Source Edition & Licensing: Released under the MIT License. The repository is the open-source edition — it contains no real student, staff, or organizational data, school names and policy text are placeholders adopters replace, and it is not an official product of or endorsed by any government agency or educational institution. The license covers source code only; logos, school names, and photographs added by adopters remain their owners' property. Anyone deploying it with real learner data is responsible for obtaining consents and meeting applicable privacy and child-protection requirements.",
            ]),
        ]);

        // Project 6: Alaala Collections (Demoted to non-featured / text mention)
        Project::create([
            'title' => 'Alaala Collections',
            'slug' => 'alaala-collections',
            'summary' => 'Production MERN event management and client reservation platform with Cloudinary galleries, review moderation, and a JWT admin dashboard.',
            'description' => "Alaala Collections is a production full-stack MERN event management platform built for a freelance events business client. Clients browse services, submit reservations, view Cloudinary galleries, and submit reviews, while administrators manage bookings and content through JWT-protected dashboard routes.",
            'highlights' => [
                'End-to-end client event reservation workflow and admin booking management.',
                'JWT-protected admin dashboard for services, galleries, reservations, and review moderation.',
                'Cloudinary media pipeline for event galleries, deployed to production at alaalacollections.site.',
            ],
            'tags' => [
                'React', 'Node.js', 'Express', 'MongoDB', 'Tailwind CSS', 'JWT', 'Cloudinary',
            ],
            'url' => 'https://alaalacollections.site',
            'github_url' => 'https://github.com/jvecinadev/event-management-platform-case-study',
            'live_url' => 'https://alaalacollections.site',
            'images' => [
                'https://res.cloudinary.com/dn8e584nq/image/upload/v1787956838/alaala_cover.png',
            ],
            'featured' => false,
            'body' => implode("\n\n", [
                "What It Is: Alaala Collections (live at https://alaalacollections.site, GitHub: https://github.com/jvecinadev/event-management-platform-case-study) is a production full-stack MERN event management platform built by John Francis Vecina for an events company.",
                "Features & Stack: Built with React, Node.js, Express, MongoDB, JWT auth, and Cloudinary. Includes public service discovery, event reservation submission, photo galleries, customer reviews, and a protected admin dashboard for operations and content moderation.",
            ]),
        ]);

        // =====================================================================
        // 1, 2, 3, 4, 6: IDENTITY, BACKGROUND, EXPERIENCE, EDUCATION & TECH STACK
        // =====================================================================

        // Core Identity, Contact, Education & Master Tech Stack
        Experience::create([
            'title' => 'John Francis Vecina — Full Stack Developer | Backend AI Engineer',
            'slug' => 'john-francis-vecina-identity-and-skills',
            'summary' => 'Full Stack Developer & Backend AI Engineer in the Philippines (UTC+8). IT Student at Pamantasan ng Lungsod ng Valenzuela. Open to work.',
            'tags' => [
                'TypeScript', 'React 19', 'Node.js', 'Express 5', 'Python', 'FastAPI',
                'PostgreSQL', 'pgvector', 'Prisma', 'MySQL', 'MongoDB', 'Redis', 'Docker',
            ],
            'url' => 'https://jvecinadev-rag.vercel.app/',
            'body' => implode("\n\n", [
                "Core Identity & Contact Information:\n"
                . "- Full Name: John Francis Vecina (handle: jvecina.dev / jvecinadev)\n"
                . "- Role / Title: Full Stack Developer | Backend AI Engineer\n"
                . "- Location: Valenzuela / Manila, Philippines (UTC+8)\n"
                . "- Status: Open to work (Full-Stack & Backend AI Engineering roles)\n"
                . "- Email: johnvecina640@gmail.com\n"
                . "- GitHub: https://github.com/jvecinadev\n"
                . "- LinkedIn: https://www.linkedin.com/in/john-francis-vecina-a76aa63b9/\n"
                . "- Portfolio: https://jvecinadev-rag.vercel.app/",

                "Background & Education:\n"
                . "John Francis Vecina is an Information Technology student at Pamantasan ng Lungsod ng Valenzuela (PLV) focusing on Web Development and backend systems engineering. He is driven by building production-grade software end to end—from responsive React 19 + TypeScript interfaces to validation-first APIs, multi-tenant relational/NoSQL databases, and grounded AI/RAG pipelines that solve real operational problems.",

                "Master Tech Stack Inventory:\n"
                . "- Frontend & State: TypeScript, JavaScript, React 19, Next.js, TanStack Query, Zustand, Tailwind CSS, Vite\n"
                . "- Backend & Validation: Node.js, Express 5, Python, FastAPI, Laravel, Zod, Pydantic, JWT, httpOnly Cookies, REST APIs\n"
                . "- Data, ORM & Vectors: Prisma, SQLAlchemy, PostgreSQL, PL/pgSQL, pgvector, MySQL, MongoDB, Redis, SQL\n"
                . "- AI, Testing & Workflow: Google Gemini, Claude, OpenAI, DeepSeek, Ollama, Gradio, Jest, Supertest, pytest, HTTPX, Bandit, Semgrep, tree-sitter, Docker, Docker Compose, GitHub Actions, Postman, Thunder Client, Git, Linux, Vercel, Render, VS Code, Figma",
            ]),
        ]);

        // Work Experience 1: FlyRank AI
        Experience::create([
            'title' => 'Backend AI Engineer - Intern | FlyRank AI (Remote, Aug 2026 – Present)',
            'slug' => 'backend-ai-engineer-intern-flyrank-ai',
            'summary' => 'Building and maintaining backend AI services, LLM/RAG workflows, and data pipelines using Python, FastAPI, Node.js, and PostgreSQL/pgvector.',
            'tags' => [
                'Python', 'FastAPI', 'Node.js', 'PostgreSQL', 'pgvector', 'Gemini', 'OpenAI', 'Claude', 'DeepSeek', 'Pydantic', 'Docker',
            ],
            'url' => 'https://www.linkedin.com/in/john-francis-vecina-a76aa63b9/',
            'body' => implode("\n\n", [
                "Role: Backend AI Engineer - Intern at FlyRank AI (Remote) | August 2026 – Present.",
                "What I Build & Maintain: Engineering backend AI microservices, Retrieval-Augmented Generation (RAG) pipelines, vector search workflows, and structured LLM integrations (leveraging Gemini, Claude, OpenAI, and DeepSeek APIs) with strict schema validation and low-latency API design.",
                "Stack Used at FlyRank AI: Python, FastAPI, Pydantic, Node.js, PostgreSQL, pgvector, Redis, Docker, and Git.",
            ]),
        ]);

        // Work Experience 2: Freelance Software Developer
        Experience::create([
            'title' => 'Freelance Software Developer | Self-Employed (Valenzuela, PH, Aug 2025 – Present)',
            'slug' => 'freelance-software-developer-valenzuela',
            'summary' => 'Designed, built, and deployed custom full-stack web applications and booking platforms for clients using MERN, TypeScript, Prisma, and SQL/NoSQL databases.',
            'tags' => [
                'React 19', 'TypeScript', 'Node.js', 'Express 5', 'MongoDB', 'MySQL', 'Prisma', 'Zod', 'Tailwind CSS', 'Vercel', 'Render',
            ],
            'url' => 'https://alaalacollections.site',
            'body' => implode("\n\n", [
                "Role: Freelance Software Developer (Self-Employed, Valenzuela, Philippines) | August 2025 – Present.",
                "What I Built for Clients: Delivered production end-to-end web platforms and business operations systems—most notably Alaala Collections (https://alaalacollections.site), a full-stack event management and client reservation platform featuring service catalogs, booking workflows, Cloudinary galleries, review moderation, and a JWT-protected admin dashboard.",
                "Primary Stack Used: React, TypeScript, Tailwind CSS, TanStack Query, Node.js, Express, Zod, MongoDB, MySQL, Prisma, Cloudinary, Vercel, and Render.",
            ]),
        ]);

        // =====================================================================
        // ENGINEERING THEMES POST ("How I Build")
        // =====================================================================
        Post::create([
            'title' => 'How I Build: Tenant Isolation, Per-Request RBAC, Validation-First APIs, DB-Enforced Rules & Local AI Verification',
            'slug' => 'how-i-build-engineering-principles',
            'summary' => 'Architectural patterns across Plinth, Bantay PH, Vouch, Green Campus Evolution, and jvecina.dev: DB-level tenant isolation, transactional state machines, Zod/Pydantic validation, PL/pgSQL trigger-enforced business rules, and grounded RAG.',
            'tags' => [
                'Architecture', 'RBAC', 'Multi-Tenancy', 'Zod', 'Prisma', 'Jest', 'Supertest',
                'PostgreSQL', 'PL/pgSQL Triggers', 'Next.js', 'RAG',
            ],
            'url' => 'https://github.com/jvecinadev',
            'body' => implode("\n\n", [
                "John Francis Vecina's engineering philosophy focuses on verifiable backend guarantees rather than happy-path demos:",

                "1. Tenant Isolation & Per-Request RBAC: In Plinth, tenant isolation is enforced at the database query level alongside 4-tier RBAC on every mutating route. In Bantay PH, permissions are resolved from MySQL per request so role updates take effect immediately without stale JWT claims.",

                "2. Validation-First APIs & Transactional State Machines: Inputs are validated at the boundary using Zod (Node/Express) or Pydantic (Python/FastAPI). Multi-step workflows like Bantay PH's civic report pipeline use transactional database state machines with complete audit trails to eliminate race conditions.",

                "3. Rules Pushed Down Into the Database: In Green Campus Evolution, the business rules themselves are enforced by PostgreSQL 16 PL/pgSQL triggers — point values are computed on insert and cannot be supplied by the client, new logs always start PENDING, verification awards points and recomputes learner rank and section garden stage, finalized logs become immutable and undeletable, endorsements are validated against section membership and a daily cap, and the audit log is append-only. Custom SQLSTATE codes (UE403, UE422, UE429) are translated into RFC 7807 problem+json responses by the API, so the guarantees hold no matter which client talks to the database.",

                "4. Automated Verification & Testing: Critical security and tenancy boundaries are backed by Jest + Supertest integration tests (Plinth) and pytest + automated patch verification loops (`apply → parse → confirm` in Vouch). Green Campus Evolution runs pytest + HTTPX against a real PostgreSQL 16 instance inside rolled-back transactions so the triggers themselves are exercised end to end, with GitHub Actions CI covering backend, frontend build, Docker smoke tests, and dependency audits.",

                "5. Grounded AI Systems: Both Vouch (local Ollama triage + SARIF static analysis) and jvecina.dev (PostgreSQL pgvector + Gemini embeddings RAG) treat LLMs as bounded components verified by deterministic checks, similarity thresholds, and explicit source citations. In Green Campus Evolution the AI pre-screen is advisory only — it produces a confidence score and labels for the reviewing officer but can never approve or reject a log, and provider failures degrade safely to unavailable so a human always decides.",
            ]),
        ]);
    }
}