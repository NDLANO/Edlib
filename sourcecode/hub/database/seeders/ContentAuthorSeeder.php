<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\LtiToolEditMode;
use App\Models\LtiTool;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Connects the hub to Content Author in development environments. The key and
 * secret match the defaults in Content Author's .env.example.
 */
class ContentAuthorSeeder extends Seeder
{
    public function run(): void
    {
        // Runs on every startup, so leave existing setups alone.
        if (LtiTool::exists()) {
            return;
        }

        DB::transaction(function () {
            $tool = LtiTool::create([
                'name' => 'Content Author',
                'slug' => 'content-author',
                'creator_launch_url' => 'https://ca.edlib.test/lti-content/create',
                'consumer_key' => 'h5p',
                'consumer_secret' => 'secret2',
                'send_name' => true,
                'send_email' => true,
                'edit_mode' => LtiToolEditMode::DeepLinkingRequestToContentUrl,
            ]);

            $tool->extras()->create([
                'name' => 'CA admin',
                'slug' => 'ca-admin',
                'lti_launch_url' => 'https://ca.edlib.test/lti/admin',
                'admin' => true,
            ]);
        });
    }
}
