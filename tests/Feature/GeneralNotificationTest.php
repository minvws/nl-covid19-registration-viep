<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\GeneralNotification;
use App\Models\User;
use Illuminate\Support\Facades\App;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GeneralNotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test mark resolved single message
     *
     * @return void
     */
    public function testMarkReadSingleMessage()
    {
        // Setup message
        $user = $this->setupUser();
        $notification = GeneralNotification::factory()->create([
            'start_date' => null,
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => true,
            'created_by' => User::factory()->create()->id,
        ]);

        // Test the post request
        $response = $this->post('/general-notifications/markRead', [
            "resolvedIds" => json_encode([$notification->id])
        ]);

        // Make sure that the 204 redirect is correct
        $response->assertStatus(204);

        // Test if the notification has been read
        $userReadNotification = $notification->users()->where('id', $user->id)->exists();
        $this->assertTrue($userReadNotification);
    }

    /**
     * Test mark read multiple notifications
     *
     * @return void
     */
    public function testMarkReadMultipleNotifications()
    {
        // Setup some messages
        $user = $this->setupUser();
        $notifications = [];
        $notifications[] = GeneralNotification::factory()->create([
            'start_date' => null,
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => true,
            'created_by' => User::factory()->create()->id,
        ]);

        $notifications[] = GeneralNotification::factory()->create([
            'start_date' => null,
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => true,
            'created_by' => User::factory()->create()->id,
        ]);

        $notifications[] = GeneralNotification::factory()->create([
            'start_date' => null,
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => true,
            'created_by' => User::factory()->create()->id,
        ]);

        // Test the post request
        $response = $this->post('/general-notifications/markRead', [
            "resolvedIds" => json_encode(collect($notifications)->map->id->toArray()),
        ]);

        // Make sure that the 204 redirect is correct
        $response->assertStatus(204);

        foreach ($notifications as $notification) {
            // Test if the notification has been read
            $userReadNotification = $notification->users()->where('id', $user->id)->exists();
            $this->assertTrue($userReadNotification);
        }
    }

    public function testMultilingualNotification(): void
    {
        // Create user
        $user = $this->setupUser();

        // Create notification
        $notification = GeneralNotification::factory()->create([
            'title' => [
                'nl' => 'Nederlandse titel',
                'en' => 'English title',
            ],
            'description' => [
                'nl' => 'Nederlandse omschrijving',
                'en' => 'English description',
            ],
            'created_by' => $user->id,
        ]);

        // Set locale and check translated description
        App::setLocale('nl');
        self::assertSame('Nederlandse titel', $notification->translated_title);
        self::assertSame('Nederlandse omschrijving', $notification->translated_description);

        // Set locale and check translated description
        App::setLocale('en');
        self::assertSame('English title', $notification->translated_title);
        self::assertSame('English description', $notification->translated_description);
    }

    /**
     * @dataProvider dataProviderPurifiedDescription
     */
    public function testHtmlStrippingOfTranslatedDescription($description, $purified): void
    {
        // Create user
        $user = $this->setupUser();

        // Create notification
        $notification = GeneralNotification::factory()->create([
            'description' => [
                'nl' => $description,
                'en' => $description,
            ],
            'created_by' => $user->id,
        ]);

        // Set locale and check translated description
        App::setLocale('nl');
        self::assertSame($purified, $notification->translated_description);

        // Set locale and check translated description
        App::setLocale('en');
        self::assertSame($purified, $notification->translated_description);
    }

    public function dataProviderPurifiedDescription(): array
    {

        return [
            [
                'Test description',
                'Test description'
            ],
            [
                "Test description\n",
                'Test description<br />
'
            ],
            [
                "This description contains html <script>alert('test');</script>",
                "This description contains html &lt;script&gt;alert('test');&lt;/script&gt;"
            ],
            [
                "This description contains html <IMG SRC=javascript:alert('XSS')>",
                "This description contains html &lt;IMG SRC=javascript:alert('XSS')&gt;"
            ]
        ];
    }
}
