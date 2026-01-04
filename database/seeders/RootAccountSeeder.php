<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RootAccount;

/**
 * Seeder: Import all 10 mock root accounts from original React app
 */
class RootAccountSeeder extends Seeder
{
    public function run(): void
    {
        $roots = [
            [
                'id' => 1,
                'type' => 'gmail',
                'identifier' => 'work.ceo@gmail.com',
                'purposes' => ['Work', 'Finance'],
                'status' => 'active',
                'notes' => 'Main business identity',
                'intelligence' => 'Created in 2015. Used primary for corporate banking and domain registration. Recovery email is set to r5.',
            ],
            [
                'id' => 2,
                'type' => 'gmail',
                'identifier' => 'gaming.pro@gmail.com',
                'purposes' => ['Gaming', 'Testing'],
                'status' => 'active',
                'notes' => 'Steam & Epic primary',
                'intelligence' => 'Linked to a physical Yubikey. Do not use for social media.',
            ],
            [
                'id' => 3,
                'type' => 'phone',
                'identifier' => '+84 901 234 567',
                'purposes' => ['Recovery', 'Social Media'],
                'status' => 'active',
                'notes' => 'Primary SIM card',
                'intelligence' => 'Physical SIM is kept in the safe. Only used for 2FA SMS.',
            ],
            [
                'id' => 4,
                'type' => 'apple',
                'identifier' => 'icloud.personal@me.com',
                'purposes' => ['Personal'],
                'status' => 'active',
                'notes' => 'Personal Ecosystem',
                'intelligence' => 'Main iCloud for photos and backups. Linked to credit card x4421.',
            ],
            [
                'id' => 5,
                'type' => 'other',
                'identifier' => 'proton.secure@proton.me',
                'purposes' => ['Finance', 'Work'],
                'status' => 'restricted',
                'notes' => 'Crypto & High Security',
                'intelligence' => 'ULTRA SECURE. This account holds recovery keys for all other Gmails. Restricted due to unusual login from VPN.',
            ],
            [
                'id' => 6,
                'type' => 'gmail',
                'identifier' => 'junk.mail@gmail.com',
                'purposes' => ['Testing', 'Social Media'],
                'status' => 'banned',
                'notes' => 'Spam / Testing box',
                'intelligence' => 'Discardable. If lost, do not attempt recovery.',
            ],
            [
                'id' => 7,
                'type' => 'phone',
                'identifier' => '+84 988 777 666',
                'purposes' => ['Work', 'Recovery'],
                'status' => 'active',
                'notes' => 'Secondary work phone',
                'intelligence' => 'E-sim on the secondary iPhone.',
            ],
            [
                'id' => 8,
                'type' => 'apple',
                'identifier' => 'dev.apple@icloud.com',
                'purposes' => ['Testing', 'Work'],
                'status' => 'active',
                'notes' => 'Developer ID',
                'intelligence' => 'Paid developer account. Annual renewal on Nov 15th.',
            ],
            [
                'id' => 9,
                'type' => 'gmail',
                'identifier' => 'family.shared@gmail.com',
                'purposes' => ['Personal', 'Recovery'],
                'status' => 'inactive',
                'notes' => 'Family storage unit',
                'intelligence' => 'Shared with family members. Monitoring disabled.',
            ],
            [
                'id' => 10,
                'type' => 'other',
                'identifier' => 'admin@mycompany.com',
                'purposes' => ['Work'],
                'status' => 'active',
                'notes' => 'Corporate Admin',
                'intelligence' => 'Requires hardware key for every login.',
            ],
        ];

        foreach ($roots as $root) {
            RootAccount::create($root);
        }
    }
}
