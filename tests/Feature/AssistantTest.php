<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssistantTest extends TestCase
{
    use RefreshDatabase;

    private function property(array $overrides = []): Property
    {
        $owner = Owner::firstOrCreate(['name' => 'مالك'], ['address' => 'بني سويف', 'phone' => '01000000000']);

        return Property::create(array_merge([
            'title' => 'شقة بنات مفروشة',
            'description' => 'وصف',
            'location' => 'شرق النيل',
            'price' => 2000,
            'owner_id' => $owner->id,
            'rooms' => 3,
            'bathroom' => 1,
            'tenants' => 4,
            'gender' => 'female',
            'unit_type' => 'apartment',
            'is_available' => true,
            'is_furnished' => true,
        ], $overrides));
    }

    public function test_it_understands_arabic_words_and_returns_real_cards(): void
    {
        $wanted = $this->property();
        $this->property(['title' => 'شقة شباب', 'gender' => 'male', 'price' => 1500]);

        $response = $this->postJson('/assistant/message', ['message' => 'شقة بنات مفروشة في حدود ألفين جنيه']);

        $response->assertOk()->assertJsonPath('cards.0.id', $wanted->id);
        $this->assertCount(1, $response->json('cards'));
    }

    public function test_it_understands_eastern_digits_and_follow_ups(): void
    {
        $this->property(['is_furnished' => false, 'price' => 1800]);
        $furnished = $this->property();

        $this->postJson('/assistant/message', ['message' => 'عايز شقة بنات ب٢٠٠٠ جنيه'])->assertOk();
        $response = $this->postJson('/assistant/message', ['message' => 'خليها مفروشة']);

        $response->assertOk()->assertJsonPath('cards.0.id', $furnished->id);
        $this->assertCount(1, $response->json('cards'));
    }

    public function test_no_exact_match_returns_explained_alternatives(): void
    {
        $this->property();

        $response = $this->postJson('/assistant/message', ['message' => 'شقة بنات مفروشة بخمسمية جنيه']);

        $response->assertOk();
        $this->assertNotEmpty($response->json('cards'));
        $this->assertNotEmpty($response->json('cards.0.reason'));
    }

    public function test_incomplete_and_off_topic_messages_do_not_invent_results(): void
    {
        $this->property();

        $this->postJson('/assistant/message', ['message' => 'عايز سكن'])
            ->assertOk()->assertJsonPath('cards', []);
        $this->postJson('/assistant/message', ['message' => 'إيه أخبار الكورة؟'])
            ->assertOk()->assertJsonPath('cards', []);
    }

    public function test_very_long_messages_are_rejected(): void
    {
        $this->postJson('/assistant/message', ['message' => str_repeat('شقة ', 200)])
            ->assertUnprocessable();
    }
}
