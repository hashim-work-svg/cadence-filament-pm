<?php

namespace Database\Seeders;

use App\Models\Epic;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $admin = User::firstOrCreate(
            ['email' => 'admin@cadence.dev'],
            [
                'name' => 'Alex Mercer',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('super_admin');

        $team = collect([
            ['name' => 'Maya Lin', 'email' => 'maya@cadence.dev'],
            ['name' => 'David Patel', 'email' => 'david@cadence.dev'],
            ['name' => 'Sara Kim', 'email' => 'sara@cadence.dev'],
            ['name' => 'Omar Hassan', 'email' => 'omar@cadence.dev'],
        ])->map(function (array $data): User {
            $u = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $u->assignRole('member');
            return $u;
        });

        $allUsers = collect([$admin])->merge($team);

        $priorities = collect([
            ['name' => 'Critical', 'color' => '#dc2626'],
            ['name' => 'High', 'color' => '#ea580c'],
            ['name' => 'Medium', 'color' => '#0d9488'],
            ['name' => 'Low', 'color' => '#64748b'],
        ])->mapWithKeys(fn ($p) => [
            $p['name'] => TicketPriority::firstOrCreate(['name' => $p['name']], ['color' => $p['color']])
        ]);

        $projectsSpec = [
            [
                'name' => 'Core Platform v3',
                'description' => 'Multi-tenant Laravel & Filament API core, RBAC policies, and webhook delivery engine.',
                'ticket_prefix' => 'CORE',
                'color' => '#0d9488',
                'start_date' => now()->subDays(45),
                'end_date' => now()->addDays(35),
                'epics' => [
                    ['name' => 'Auth & Tenant Isolation', 'description' => 'Zero-trust RBAC, OAuth2, and scoped tenant middleware.'],
                    ['name' => 'Event Webhook Pipeline', 'description' => 'Signed HMAC webhooks with exponential backoff retries.'],
                ],
                'tickets' => [
                    ['Implement Redis sliding-window rate limiter', 'In Progress', 'Critical', 0, 12],
                    ['Add Filament Shield tenant permission sync', 'Done', 'High', 0, 34],
                    ['Build webhook HMAC-SHA256 signing & replay UI', 'In Review', 'High', 1, 8],
                    ['Optimize eager-loading on TicketBoard queries', 'Done', 'Medium', 0, 26],
                    ['Add CSV bulk sprint ticket import validator', 'Backlog', 'Medium', 1, 5],
                    ['Write Pest integration suite for OAuth callbacks', 'Done', 'High', 0, 40],
                    ['Implement dead-letter retry scheduler', 'In Progress', 'High', 1, 6],
                    ['Audit SQLite/PostgreSQL index coverage', 'Done', 'Low', 0, 18],
                    ['Upgrade Vite Tailwind v4 theme tokens', 'In Review', 'Medium', 0, 4],
                    ['Add audit log export to JSON/CSV', 'Backlog', 'Low', 1, 2],
                ],
            ],
            [
                'name' => 'Edge API Gateway',
                'description' => 'Nginx HTTP/3 reverse proxy, Redis cluster caching layer, and zero-downtime blue/green routing.',
                'ticket_prefix' => 'EDGE',
                'color' => '#2563eb',
                'start_date' => now()->subDays(30),
                'end_date' => now()->addDays(40),
                'epics' => [
                    ['name' => 'Nginx TLS & HTTP/3 Rollout', 'description' => 'Brotli compression, OCSP stapling, and HSTS preload.'],
                    ['name' => 'Redis Cache-Aside Layer', 'description' => 'Tagged cache invalidation and Sentinel failover tests.'],
                ],
                'tickets' => [
                    ['Configure Nginx upstream health checks & failover', 'Done', 'Critical', 0, 28],
                    ['Enable Redis Sentinel automatic primary promotion', 'In Progress', 'Critical', 1, 9],
                    ['Benchmark p99 latency under 10k req/s burst', 'In Review', 'High', 0, 7],
                    ['Implement stale-while-revalidate edge cache headers', 'Done', 'Medium', 1, 22],
                    ['Automate LetsEncrypt ACME renewal webhook', 'Done', 'Medium', 0, 35],
                    ['Add Prometheus scrape endpoint for Nginx stub_status', 'Backlog', 'Medium', 0, 3],
                    ['Harden CSP & Permissions-Policy headers', 'In Progress', 'High', 0, 5],
                    ['Document blue/green cutover runbook', 'Backlog', 'Low', 1, 1],
                ],
            ],
            [
                'name' => 'Analytics & ML Portal',
                'description' => 'Executive KPI forecasting, churn risk scoring, and automated weekly stakeholder digests.',
                'ticket_prefix' => 'ANLY',
                'color' => '#7c3aed',
                'start_date' => now()->subDays(25),
                'end_date' => now()->addDays(50),
                'epics' => [
                    ['name' => 'Sprint Velocity Forecasting', 'description' => 'Monte Carlo completion bounds and burn-down charts.'],
                    ['name' => 'Executive Report Exports', 'description' => 'Scheduled PDF & CSV metrics snapshots.'],
                ],
                'tickets' => [
                    ['Train gradient-boosted ticket cycle-time estimator', 'In Progress', 'High', 0, 10],
                    ['Build interactive epic progress Gantt timeline', 'Done', 'High', 0, 24],
                    ['Add monthly ticket throughput cohort chart', 'Done', 'Medium', 1, 31],
                    ['Generate automated Friday leadership PDF digest', 'In Review', 'Medium', 1, 6],
                    ['Add contributor velocity leaderboard filters', 'Done', 'Low', 0, 19],
                    ['Surface SLA breach risk badges on Kanban cards', 'Backlog', 'High', 0, 2],
                ],
            ],
        ];

        $statusTemplates = [
            ['name' => 'Backlog', 'sort_order' => 1, 'color' => '#64748b', 'is_completed' => false],
            ['name' => 'In Progress', 'sort_order' => 2, 'color' => '#0ea5e9', 'is_completed' => false],
            ['name' => 'In Review', 'sort_order' => 3, 'color' => '#f59e0b', 'is_completed' => false],
            ['name' => 'Done', 'sort_order' => 4, 'color' => '#10b981', 'is_completed' => true],
        ];

        foreach ($projectsSpec as $pIdx => $spec) {
            $project = Project::create([
                'name' => $spec['name'],
                'description' => $spec['description'],
                'ticket_prefix' => $spec['ticket_prefix'],
                'color' => $spec['color'],
                'start_date' => $spec['start_date'],
                'end_date' => $spec['end_date'],
                'pinned_date' => now()->subMinutes($pIdx),
            ]);

            $project->members()->sync($allUsers->pluck('id')->all());

            $statuses = [];
            foreach ($statusTemplates as $st) {
                $statuses[$st['name']] = TicketStatus::create([
                    'project_id' => $project->id,
                    'name' => $st['name'],
                    'sort_order' => $st['sort_order'],
                    'color' => $st['color'],
                    'is_completed' => $st['is_completed'],
                ]);
            }

            $epics = [];
            foreach ($spec['epics'] as $eIdx => $eSpec) {
                $epics[] = Epic::create([
                    'project_id' => $project->id,
                    'name' => $eSpec['name'],
                    'description' => $eSpec['description'],
                    'start_date' => now()->subDays(30 - $eIdx * 10),
                    'end_date' => now()->addDays(25 + $eIdx * 15),
                    'sort_order' => $eIdx + 1,
                ]);
            }

            foreach ($spec['tickets'] as $tIdx => [$title, $statusName, $priorityName, $epicIdx, $daysAgo]) {
                $createdAt = Carbon::now()->subDays($daysAgo);
                $ticket = Ticket::create([
                    'project_id' => $project->id,
                    'ticket_status_id' => $statuses[$statusName]->id,
                    'priority_id' => $priorities[$priorityName]->id,
                    'epic_id' => $epics[$epicIdx]->id,
                    'name' => $title,
                    'description' => "Engineering deliverable for {$spec['name']} — tracked in {$epics[$epicIdx]->name} with acceptance criteria and automated verification.",
                    'start_date' => $createdAt->toDateString(),
                    'due_date' => $createdAt->copy()->addDays(14)->toDateString(),
                    'created_by' => $admin->id,
                ]);
                $ticket->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->saveQuietly();

                $assignee = $allUsers[($pIdx + $tIdx) % $allUsers->count()];
                $ticket->assignees()->sync([$assignee->id]);

                TicketHistory::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $assignee->id,
                    'ticket_status_id' => $statuses[$statusName]->id,
                ]);
            }
        }
    }
}
