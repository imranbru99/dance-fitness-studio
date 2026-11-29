<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(615) 555-0163',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pulsegroove.example'],
            [
                'name' => 'Tasha Quinn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0163',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@pulsegroove.example'],
            [
                'name' => 'Evan Brooks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0163',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pulsegroove Studio',
            'company_phone' => '(615) 555-0163',
            'company_email' => 'hello@pulsegroove.example',
            'whatsapp' => '16155550163',
            'service_area' => 'Nashville, East Nashville, Germantown & Brentwood',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => '12-Class Pass', 'sku' => 'DF-PASS12', 'category' => 'membership', 'unit_cost' => 48, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Unlimited Monthly', 'sku' => 'DF-UNLIM', 'category' => 'membership', 'unit_cost' => 52, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Bridal Workshop', 'sku' => 'DF-BRIDAL', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Private Choreography Hour', 'sku' => 'DF-PRIV', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Beginner Shine Series', 'sku' => 'DF-SHINE', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Studio Tee', 'sku' => 'MERCH-TEE', 'category' => 'retail', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 60],
            ['name' => 'Grip Socks', 'sku' => 'MERCH-SOCK', 'category' => 'retail', 'unit_cost' => 3, 'unit_price' => 12, 'stock_qty' => 100],
            ['name' => 'Drop-In Class', 'sku' => 'DF-DROP', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 24, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Harper Lane', 'email' => 'harper.lane@example.com', 'phone' => '(615) 555-6601', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '501 Broadway'],
            ['name' => 'Mia Chen', 'email' => 'mia@eastnashcollective.example', 'phone' => '(615) 555-6610', 'company' => 'East Nash Collective', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37206', 'address' => '1006 Fatherland St'],
            ['name' => 'Olivia Grant', 'email' => 'ops@brentwoodwell.example', 'phone' => '(615) 555-6699', 'company' => 'Brentwood Wellness Circle', 'city' => 'Brentwood', 'state' => 'TN', 'zip' => '37027', 'address' => '5211 Maryland Way'],
            ['name' => 'Sam Rivera', 'email' => 'sam.rivera@example.com', 'phone' => '(615) 555-6188', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37208', 'address' => '1224 4th Ave N'],
            ['name' => 'Jordan Ellis', 'email' => 'jordan@germantownhr.example', 'phone' => '(615) 555-6177', 'company' => 'Germantown HR Club', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37208', 'address' => '900 Rosa L Parks Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Unlimited — Harper Lane', 'service_type' => 'membership', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 165],
            ['customer' => 1, 'title' => 'Bridal workshop — East Nash', 'service_type' => 'bridal', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 380],
            ['customer' => 2, 'title' => 'Shine series — Brentwood', 'service_type' => 'beginner', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 110],
            ['customer' => 3, 'title' => 'Private choreo — Sam Rivera', 'service_type' => 'private', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'Class pass — Germantown HR', 'service_type' => 'pack', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 150, 'final_amount' => 150],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Pulsegroove ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Cardio dance — Harper Lane'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'cardio',
                'starts_at' => now()->addDays(1)->setTime(18, 0),
                'ends_at' => now()->addDays(1)->setTime(19, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Bridal workshop — East Nash'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'bridal',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(13, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Pulsegroove Layers Choreo for Mixed Rooms',
                'excerpt' => 'Everyone leaves successful.',
                'cover' => 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=1200&q=80',
                'body' => 'We teach base, add-on, and shine options in every track.',
            ],
            [
                'title' => 'Playlist Peaks That Make Rhythm HIIT Stick',
                'excerpt' => 'Music drives the interval.',
                'cover' => 'https://images.unsplash.com/photo-1524594152303-9fd13543fe6e?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Intervals lock to chorus energy so form stays intentional.',
            ],
            [
                'title' => 'Planning a Bridal Party Workshop Without Stress',
                'excerpt' => 'Easy cues, big smiles.',
                'cover' => 'https://images.unsplash.com/photo-1511285560929-80b456fd646c?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Workshops keep choreo short and photo-friendly.',
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Lost the choreo mid-class', 'body' => "1. Follow the base layer only.
2. Watch the instructor mirrors.
3. Ask for a beginner shine recap.
4. Replay the class notes email."],
            ['category' => 'issues', 'title' => 'Pass credits not updating', 'body' => "Front desk reconciles passes in ERP; confirm the email used at checkout."],
            ['category' => 'guides', 'title' => 'First Pulsegroove class tips', 'body' => "1. Wear grip-friendly shoes or socks.
2. Arrive early for orientation.
3. Stand mid-room for sightlines.
4. Hydrate between songs."],
            ['category' => 'guides', 'title' => 'From drop-in to unlimited', 'body' => "Drop-in.
Beginner shine.
Class pass.
Unlimited.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add members.
2. Create pass jobs.
3. Schedule formats.
4. Track merch stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: members, inventory, invoices, scheduling.
Staff: check-in and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Member cannot see workshop confirmation', 'body' => "Resend the appointment email and confirm the correct customer record."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}