<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LinkedAccount;

/**
 * Seeder: Import all 25 mock linked accounts from original React app
 */
class LinkedAccountSeeder extends Seeder
{
    public function run(): void
    {
        $linked = [
            ['root_id' => 1, 'platform' => 'Facebook', 'username' => 'fb.ceo.official', 'status' => 'active', 'notes' => ''],
            ['root_id' => 1, 'platform' => 'LinkedIn', 'username' => 'johndoe-pro', 'status' => 'active', 'notes' => ''],
            ['root_id' => 1, 'platform' => 'Github', 'username' => 'ceo-dev', 'status' => 'active', 'notes' => ''],
            ['root_id' => 2, 'platform' => 'TikTok', 'username' => 'gamer_vn_99', 'status' => 'active', 'notes' => ''],
            ['root_id' => 2, 'platform' => 'Discord', 'username' => 'DarkKnight#1234', 'status' => 'active', 'notes' => ''],
            ['root_id' => 2, 'platform' => 'YouTube', 'username' => 'GamingWithMe', 'status' => 'restricted', 'notes' => 'Copyright strike'],
            ['root_id' => 3, 'platform' => 'Telegram', 'username' => '@ceo_direct', 'status' => 'active', 'notes' => ''],
            ['root_id' => 3, 'platform' => 'WhatsApp', 'username' => '+84901234567', 'status' => 'active', 'notes' => ''],
            ['root_id' => 3, 'platform' => 'Instagram', 'username' => 'lifestyle.vibe', 'status' => 'active', 'notes' => ''],
            ['root_id' => 4, 'platform' => 'Instagram', 'username' => 'personal.backup', 'status' => 'active', 'notes' => ''],
            ['root_id' => 4, 'platform' => 'Twitter', 'username' => 'apple_fan_boy', 'status' => 'active', 'notes' => ''],
            ['root_id' => 5, 'platform' => 'AWS', 'username' => 'root-admin-01', 'status' => 'active', 'notes' => 'Production server'],
            ['root_id' => 5, 'platform' => 'Binance', 'username' => 'crypto_whale', 'status' => 'restricted', 'notes' => 'KYC pending'],
            ['root_id' => 6, 'platform' => 'Facebook', 'username' => 'temp.acc.01', 'status' => 'banned', 'notes' => 'Spam filter'],
            ['root_id' => 6, 'platform' => 'TikTok', 'username' => 'random_scrolls', 'status' => 'active', 'notes' => ''],
            ['root_id' => 7, 'platform' => 'LinkedIn', 'username' => 'work-secondary', 'status' => 'active', 'notes' => ''],
            ['root_id' => 7, 'platform' => 'Telegram', 'username' => '@work_hr', 'status' => 'active', 'notes' => ''],
            ['root_id' => 8, 'platform' => 'Discord', 'username' => 'DevTester', 'status' => 'active', 'notes' => ''],
            ['root_id' => 8, 'platform' => 'Github', 'username' => 'apple-dev-repo', 'status' => 'active', 'notes' => ''],
            ['root_id' => 9, 'platform' => 'YouTube', 'username' => 'FamilyVlog', 'status' => 'active', 'notes' => ''],
            ['root_id' => 10, 'platform' => 'Google Cloud', 'username' => 'corp-project-x', 'status' => 'active', 'notes' => ''],
            ['root_id' => 10, 'platform' => 'Slack', 'username' => 'company-admin', 'status' => 'active', 'notes' => ''],
            ['root_id' => 10, 'platform' => 'Facebook', 'username' => 'marketing.page', 'status' => 'active', 'notes' => ''],
            ['root_id' => 1, 'platform' => 'Instagram', 'username' => 'shop.official', 'status' => 'active', 'notes' => ''],
            ['root_id' => 1, 'platform' => 'Snapchat', 'username' => 'ceo_snaps', 'status' => 'active', 'notes' => ''],
        ];

        foreach ($linked as $item) {
            LinkedAccount::create($item);
        }
    }
}
