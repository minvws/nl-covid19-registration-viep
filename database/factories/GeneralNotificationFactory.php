<?php

namespace Database\Factories;

use App\Models\GeneralNotification;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GeneralNotification>
 */
class GeneralNotificationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = GeneralNotification::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     *
     * @psalm-suppress UndefinedMagicMethod
     */
    public function definition(): array
    {
        return [
            'title' => [
                'nl' => $this->faker->word(),
                'en' => $this->faker->word(),
            ],
            'description' => [
                'nl' => $this->faker->text(),
                'en' => $this->faker->text(),
            ],
            'internal_note' => $this->faker->text(),
            'category' => $this->faker->randomElement(array_keys(GeneralNotification::possibleNotificationClasses())),
            'notification_class' => $this->faker->randomElement(array_keys(GeneralNotification::possibleNotificationClasses())),
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now(),
            'needs_confirmation' => $this->faker->boolean(),
            'is_enabled' => $this->faker->boolean(),
//            'created_by' => null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
