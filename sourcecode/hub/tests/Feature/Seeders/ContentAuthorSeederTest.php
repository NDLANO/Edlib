<?php

declare(strict_types=1);

namespace Tests\Feature\Seeders;

use App\Enums\LtiToolEditMode;
use App\Enums\LtiVersion;
use App\Models\LtiTool;
use App\Models\LtiToolExtra;
use Database\Seeders\ContentAuthorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ContentAuthorSeederTest extends TestCase
{
    use RefreshDatabase;

    public function testAddsContentAuthorOnlyOnce(): void
    {
        $this->seed(ContentAuthorSeeder::class);
        $this->seed(ContentAuthorSeeder::class);

        $tool = LtiTool::sole();
        $this->assertSame('content-author', $tool->slug);
        $this->assertSame('https://ca.edlib.test/lti-content/create', $tool->creator_launch_url);
        $this->assertSame('h5p', $tool->consumer_key);
        $this->assertSame('secret2', $tool->consumer_secret);
        $this->assertTrue($tool->send_name);
        $this->assertTrue($tool->send_email);
        $this->assertSame(LtiToolEditMode::DeepLinkingRequestToContentUrl, $tool->edit_mode);
        $this->assertSame(LtiVersion::Lti1_1, $tool->lti_version);

        $extra = LtiToolExtra::sole();
        $this->assertTrue($extra->tool?->is($tool));
        $this->assertSame('ca-admin', $extra->slug);
        $this->assertSame('https://ca.edlib.test/lti/admin', $extra->lti_launch_url);
        $this->assertTrue($extra->admin);
    }

    public function testLeavesExistingToolsAlone(): void
    {
        $tool = LtiTool::factory()->create();

        $this->seed(ContentAuthorSeeder::class);

        $this->assertTrue(LtiTool::sole()->is($tool));
        $this->assertSame(0, LtiToolExtra::count());
    }
}
