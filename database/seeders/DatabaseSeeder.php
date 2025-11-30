<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin and regular user
        $admin = \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'role' => 'admin',
            'badge' => 'premium_admin',
            'password' => bcrypt('password'),
        ]);

        $user = \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@gmail.com',
            'role' => 'user',
            'password' => bcrypt('password'),
        ]);

        // Create WhatsApp-related categories
        $categories = [
            [
                'name' => 'WhatsApp Community',
                'description' => 'Ajak orang untuk bergabung ke grup WhatsApp komunitas. Setiap orang yang berhasil join akan mendapat reward.',
            ],
            [
                'name' => 'WhatsApp Business',
                'description' => 'Promosikan grup WhatsApp bisnis dan dapatkan komisi untuk setiap member baru yang join.',
            ],
            [
                'name' => 'WhatsApp Marketing',
                'description' => 'Bantu tingkatkan member grup WhatsApp untuk keperluan marketing dan promosi produk.',
            ],
        ];

        $createdCategories = collect();
        foreach ($categories as $categoryData) {
            $createdCategories->push(\App\Models\Category::factory()->create([
                'name' => $categoryData['name'],
                'description' => $categoryData['description'],
                'created_by_admin_id' => $admin->id,
                'is_active' => true,
                'expired_at' => now()->addMonths(2),
            ]));
        }

        // Create WhatsApp group invitation tasks
        $whatsappTasks = [
            // Community groups
            [
                'category_id' => $createdCategories[0]->id,
                'title' => 'Komunitas Freelancer Indonesia',
                'description' => "Ajak minimal 5 orang untuk join ke grup WhatsApp Komunitas Freelancer Indonesia.\n\nSyarat:\n- Screenshot bukti 5 orang yang berhasil join\n- Konfirmasi dari member baru di grup\n- Member harus aktif minimal 3 hari",
                'difficulty_level' => \App\Models\Task::DIFFICULTY_EASY,
                'whatsapp_group_link' => 'https://chat.whatsapp.com/ABC123XYZ',
            ],
            [
                'category_id' => $createdCategories[0]->id,
                'title' => 'Grup Belajar Digital Marketing',
                'description' => "Undang 10 orang untuk bergabung ke grup belajar digital marketing.\n\nTarget:\n- 10 member baru\n- Upload screenshot daftar member\n- Pastikan mereka mengisi form registrasi",
                'difficulty_level' => \App\Models\Task::DIFFICULTY_MEDIUM,
                'whatsapp_group_link' => 'https://chat.whatsapp.com/DEF456UVW',
            ],
            [
                'category_id' => $createdCategories[0]->id,
                'title' => 'Komunitas Pengusaha Muda',
                'description' => "Rekrut 15 pengusaha muda untuk join grup diskusi bisnis.\n\nKriteria:\n- Minimal 15 member\n- Usia 18-35 tahun\n- Punya usaha/bisnis\n- Upload bukti chat perkenalan mereka",
                'difficulty_level' => \App\Models\Task::DIFFICULTY_HARD,
                'whatsapp_group_link' => 'https://chat.whatsapp.com/GHI789RST',
            ],

            // Business groups
            [
                'category_id' => $createdCategories[1]->id,
                'title' => 'Reseller Produk Fashion',
                'description' => "Cari reseller untuk bergabung di grup bisnis fashion.\n\nTarget:\n- 8 reseller baru\n- Screenshot konfirmasi join\n- Data kontak reseller",
                'difficulty_level' => \App\Models\Task::DIFFICULTY_MEDIUM,
                'whatsapp_group_link' => 'https://chat.whatsapp.com/JKL012MNO',
            ],
            [
                'category_id' => $createdCategories[1]->id,
                'title' => 'Supplier & Dropshipper Network',
                'description' => "Undang supplier dan dropshipper ke grup network bisnis online.\n\nRequirement:\n- Minimal 12 member\n- Verifikasi usaha mereka\n- Screenshot bukti join grup",
                'difficulty_level' => \App\Models\Task::DIFFICULTY_HARD,
                'whatsapp_group_link' => 'https://chat.whatsapp.com/PQR345STU',
            ],

            // Marketing groups
            [
                'category_id' => $createdCategories[2]->id,
                'title' => 'Tim Marketing & Sales',
                'description' => "Rekrut tim marketing untuk join grup koordinasi sales.\n\nDetail:\n- 6 member baru\n- Pengalaman marketing/sales\n- Upload CV singkat\n- Konfirmasi join grup",
                'difficulty_level' => \App\Models\Task::DIFFICULTY_EASY,
                'whatsapp_group_link' => 'https://chat.whatsapp.com/VWX678YZA',
            ],
            [
                'category_id' => $createdCategories[2]->id,
                'title' => 'Affiliate Marketing Group',
                'description' => "Ajak affiliate marketer join grup untuk belajar strategi marketing.\n\nTarget:\n- 10 affiliate marketer\n- Screenshot profile mereka\n- Bukti join grup",
                'difficulty_level' => \App\Models\Task::DIFFICULTY_MEDIUM,
                'whatsapp_group_link' => 'https://chat.whatsapp.com/BCD901EFG',
            ],
        ];

        $tasks = collect();
        foreach ($whatsappTasks as $taskData) {
            $tasks->push(\App\Models\Task::factory()->create([
                'category_id' => $taskData['category_id'],
                'admin_id' => $admin->id,
                'title' => $taskData['title'],
                'description' => $taskData['description'],
                'difficulty_level' => $taskData['difficulty_level'],
                'whatsapp_group_link' => $taskData['whatsapp_group_link'],
                'expired_at' => now()->addWeeks(3),
                'is_expired' => false,
                'priority_order' => $tasks->count() + 1,
            ]));
        }

        // Create some additional random tasks
        foreach ($createdCategories as $category) {
            for ($i = 0; $i < 3; $i++) {
                $tasks->push(\App\Models\Task::factory()->create([
                    'category_id' => $category->id,
                    'admin_id' => $admin->id,
                    'title' => 'Grup WhatsApp ' . fake()->words(3, true),
                    'description' => "Ajak orang untuk join grup WhatsApp ini.\n\nSyarat:\n- Minimal " . rand(5, 15) . " orang\n- Screenshot bukti join\n- Member aktif minimal 2 hari",
                    'whatsapp_group_link' => 'https://chat.whatsapp.com/' . strtoupper(fake()->bothify('???###???')),
                ]));
            }
        }

        // Don't create any tasks in "taken" status - let users take tasks themselves
        // This prevents the redirect issue on dashboard

        // Create some completed user tasks for history
        foreach ($tasks->skip(0)->take(3) as $task) {
            \App\Models\UserTask::factory()->completed()->create([
                'task_id' => $task->id,
                'user_id' => $user->id,
                'payment_verified_by_admin_id' => $admin->id,
            ]);
        }

        // Create some pending verification user tasks (already submitted, waiting for admin)
        foreach ($tasks->skip(3)->take(2) as $task) {
            \App\Models\UserTask::factory()->pendingVerification()->create([
                'task_id' => $task->id,
                'user_id' => $user->id,
            ]);
        }
    }
}
