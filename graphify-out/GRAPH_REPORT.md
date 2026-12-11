# Graph Report - pageant_tabulator  (2026-12-10)

## Corpus Check
- 140 files · ~40,209 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 667 nodes · 1267 edges · 88 communities (26 shown, 19 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 17 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `0872bd63`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Controller
- score-sheet.blade.php
- composer.json
- pdf/round1.blade.php
- tables/round1.blade.php
- package.json
- tables/segment.blade.php
- pdf/segment.blade.php
- results/round1.blade.php
- Tabulator
- judge.blade.php
- ScoreSheet
- admin.results.settle-ties
- CLAUDE.md
- Segment
- README.md
- AppServiceProvider
- 0001_01_01_000000_create_users_table.php
- announcement.blade.php
- Illuminate\Console\Command
- ResultsController
- Candidate
- Illuminate\Support\Str
- EventServiceProvider.php
- Illuminate\Database\Seeder
- Illuminate\Http\Request
- CreatesApplication.php
- Kernel
- Handler
- ScoreSheetTest
- candidates/create.blade.php
- Http/Kernel.php
- TrustHosts
- AuthServiceProvider
- logging.php
- winners.blade.php
- candidates/edit.blade.php
- config/app.php
- master.blade.php
- app.js
- judge_app/layouts/app.blade.php
- create.blade.php
- edit.blade.php
- Design: Mr. & Ms. UEP 2026 Tabulation
- views/layouts/app.blade.php

## God Nodes (most connected - your core abstractions)
1. `Segment` - 97 edges
2. `Candidate` - 80 edges
3. `User` - 59 edges
4. `Score` - 58 edges
5. `Tabulator` - 47 edges
6. `ScoreLock` - 42 edges
7. `PagesTest` - 36 edges
8. `TabulatorTest` - 28 edges
9. `OpenSegment` - 24 edges
10. `ScoreReset` - 22 edges

## Surprising Connections (you probably didn't know these)
- `AnnouncementTest` --references--> `User`  [EXTRACTED]
  tests/Feature/AnnouncementTest.php → app/Models/User.php
- `ScoreSheetTest` --references--> `User`  [EXTRACTED]
  tests/Feature/ScoreSheetTest.php → app/Models/User.php
- `TieBreakTest` --references--> `User`  [EXTRACTED]
  tests/Feature/TieBreakTest.php → app/Models/User.php
- `PagesTest` --references--> `User`  [EXTRACTED]
  tests/Feature/PagesTest.php → app/Models/User.php
- `ScoreResetTest` --references--> `User`  [EXTRACTED]
  tests/Feature/ScoreResetTest.php → app/Models/User.php

## Import Cycles
- None detected.

## Communities (88 total, 19 thin omitted)

### Community 0 - "Controller"
Cohesion: 0.12
Nodes (12): ConfirmPasswordController, LoginController, Controller, ScoreResetController, RouteServiceProvider, Illuminate\Foundation\Auth\Access\AuthorizesRequests, Illuminate\Foundation\Auth\AuthenticatesUsers, Illuminate\Foundation\Auth\ConfirmsPasswords (+4 more)

### Community 1 - "score-sheet.blade.php"
Cohesion: 0.50
Nodes (3): livewire.judge.card, lock, showView(

### Community 2 - "composer.json"
Cohesion: 0.05
Nodes (43): pestphp/pest-plugin, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins, optimize-autoloader (+35 more)

### Community 3 - "pdf/round1.blade.php"
Cohesion: 0.50
Nodes (3): admin.results.pdf.signatures, admin.results.round1-method, admin.results.tables.round1

### Community 5 - "package.json"
Cohesion: 0.11
Nodes (18): devDependencies, @fontsource-variable/ibm-plex-sans, @fortawesome/fontawesome-free, laravel-vite-plugin, tailwindcss, @tailwindcss/vite, vite, private (+10 more)

### Community 11 - "Tabulator"
Cohesion: 0.13
Nodes (5): Tabulator, PHPUnit\Framework\Attributes\DataProvider, PHPUnit\Framework\TestCase, TabulatorTest, ScoringRulesTest

### Community 14 - "ScoreSheet"
Cohesion: 0.13
Nodes (5): ScoreSheet, Points, Livewire\Attributes\Computed, Livewire\Attributes\Locked, Livewire\Component

### Community 19 - "CLAUDE.md"
Cohesion: 0.22
Nodes (7): Architecture, Commands, Gotchas, Scoring rules, Serving, UI, What this is

### Community 20 - "Segment"
Cohesion: 0.07
Nodes (7): TieDecision, Segment, TieBreak, Illuminate\Support\Collection, self, ScoringConfigTest, TieBreakTest

### Community 22 - "README.md"
Cohesion: 0.25
Nodes (7): Accounts, Candidate photos, Candidates, Logo and artwork, migrate tables and initialize everything, running it for the event (tablets on the venue WLAN, no internet), Scoring

### Community 27 - "AppServiceProvider"
Cohesion: 0.24
Nodes (4): AppServiceProvider, BroadcastServiceProvider, Illuminate\Support\Facades\Broadcast, Illuminate\Support\ServiceProvider

### Community 28 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.19
Nodes (3): Illuminate\Database\Migrations\Migration, Illuminate\Database\Schema\Blueprint, Illuminate\Support\Facades\Schema

### Community 31 - "Illuminate\Console\Command"
Cohesion: 0.24
Nodes (4): ClearScores, ResizeCandidatePhotos, ServeForEvent, Illuminate\Console\Command

### Community 32 - "ResultsController"
Cohesion: 0.13
Nodes (5): ResultsController, Announcement, Barryvdh\DomPDF\Facade\Pdf, Illuminate\Support\Facades\DB, AnnouncementTest

### Community 34 - "Candidate"
Cohesion: 0.05
Nodes (22): HomeController, SegmentController, Candidate, OpenSegment, Score, ScoreLock, User, ScoreReset (+14 more)

### Community 36 - "Illuminate\Support\Str"
Cohesion: 0.29
Nodes (3): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Str

### Community 39 - "EventServiceProvider.php"
Cohesion: 0.25
Nodes (5): EventServiceProvider, Illuminate\Auth\Events\Registered, Illuminate\Auth\Listeners\SendEmailVerificationNotification, Illuminate\Foundation\Support\Providers\EventServiceProvider, Illuminate\Support\Facades\Event

### Community 40 - "Illuminate\Database\Seeder"
Cohesion: 0.27
Nodes (4): CandidateSeeder, DatabaseSeeder, UserSeeder, Illuminate\Database\Seeder

### Community 41 - "Illuminate\Http\Request"
Cohesion: 0.06
Nodes (23): CandidateController, JudgeAppController, UserController, RedirectIfAuthenticated, UserAccess, Closure, Illuminate\Cache\RateLimiting\Limit, Illuminate\Contracts\Http\Kernel (+15 more)

### Community 42 - "CreatesApplication.php"
Cohesion: 0.40
Nodes (3): Illuminate\Contracts\Console\Kernel, Illuminate\Foundation\Application, CreatesApplication

### Community 43 - "Kernel"
Cohesion: 0.40
Nodes (3): Kernel, Illuminate\Console\Scheduling\Schedule, Illuminate\Foundation\Console\Kernel

### Community 44 - "Handler"
Cohesion: 0.40
Nodes (3): Handler, Illuminate\Foundation\Exceptions\Handler, Throwable

### Community 50 - "Http/Kernel.php"
Cohesion: 0.05
Nodes (30): Kernel, Authenticate, EncryptCookies, PreventRequestsDuringMaintenance, TrimStrings, TrustProxies, ValidateSignature, VerifyCsrfToken (+22 more)

### Community 53 - "logging.php"
Cohesion: 0.50
Nodes (3): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler

### Community 132 - "app.js"
Cohesion: 0.26
Nodes (7): pollSegments(), pollTables(), refreshTables(), request(), setLiveNote(), SignedOutError, swapRegion()

### Community 287 - "Design: Mr. & Ms. UEP 2026 Tabulation"
Cohesion: 0.50
Nodes (3): Decisions and reasons, Design: Mr. & Ms. UEP 2026 Tabulation, Identity motif

## Knowledge Gaps
- **86 isolated node(s):** `name`, `type`, `description`, `keywords`, `license` (+81 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 264 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **19 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Segment` connect `Segment` to `ResultsController`, `Controller`, `Candidate`, `Illuminate\Http\Request`, `Tabulator`, `ScoreSheet`?**
  _High betweenness centrality (0.095) - this node is a cross-community bridge._
- **Why does `Candidate` connect `Candidate` to `ResultsController`, `Illuminate\Database\Seeder`, `Illuminate\Http\Request`, `Tabulator`, `ScoreSheetTest`, `ScoreSheet`, `Segment`?**
  _High betweenness centrality (0.083) - this node is a cross-community bridge._
- **Why does `User` connect `Candidate` to `ResultsController`, `Illuminate\Support\Str`, `Illuminate\Database\Seeder`, `Illuminate\Http\Request`, `Tabulator`, `ScoreSheetTest`, `Segment`?**
  _High betweenness centrality (0.068) - this node is a cross-community bridge._
- **What connects `name`, `type`, `description` to the rest of the system?**
  _86 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Controller` be split into smaller, more focused modules?**
  _Cohesion score 0.11692307692307692 - nodes in this community are weakly interconnected._
- **Should `composer.json` be split into smaller, more focused modules?**
  _Cohesion score 0.045454545454545456 - nodes in this community are weakly interconnected._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.11052631578947368 - nodes in this community are weakly interconnected._