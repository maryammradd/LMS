<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;

class NotificationsSeeder extends Seeder
{
    public function run(): void
    {
        $userId = 1; // replace with your logged-in user ID

        for ($i = 1; $i <= 5; $i++) {
            Notification::create([
                'user_id' => $userId,
                'title' => "Test Notification $i",
                'message' => "This is test notification number $i.",
                'is_read' => false,
            ]);
        }
    }
}
