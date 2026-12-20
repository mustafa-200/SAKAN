<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\Property;
use App\Models\ShortStay;
use App\Models\User;
use App\Models\VacantBed;
use App\Models\VideoTour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExtraFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $ownerUser;

    private function property(array $overrides = []): Property
    {
        $this->ownerUser ??= User::factory()->create(['role' => 'owner']);
        $owner = Owner::firstOrCreate(['user_id' => $this->ownerUser->id],
            ['name' => 'مالك', 'address' => 'شرق النيل', 'phone' => '01012345678']);

        return Property::create(array_merge([
            'title' => 'شقة', 'description' => 'وصف', 'location' => 'شرق النيل',
            'price' => 2000, 'owner_id' => $owner->id, 'rooms' => 3, 'bathroom' => 1,
            'tenants' => 4, 'gender' => 'male', 'unit_type' => 'apartment',
            'is_available' => true, 'is_furnished' => true,
        ], $overrides));
    }

    public function test_vacant_bed_shows_in_search_and_assistant_without_private_data(): void
    {
        $property = $this->property();
        $resident = User::factory()->create(['name' => 'ساكن سري']);
        $bed = VacantBed::create([
            'property_id' => $property->id, 'user_id' => $resident->id, 'price' => 700,
            'gender' => 'male', 'residents_count' => 3,
            'residents_faculties' => 'تكنولوجيا المعلومات', 'available_from' => today(),
        ]);

        $this->get('/beds')->assertOk()->assertSee('700')->assertDontSee('ساكن سري');
        $this->postJson('/assistant/message', ['message' => 'عايز سرير شباب في حدود ألف جنيه'])
            ->assertOk()->assertJsonPath('cards.0.price', 700);

        $student = User::factory()->create();
        $this->actingAs($student)->post('/beds/'.$bed->id.'/interest', ['phone' => '01012345678'])
            ->assertRedirect(route('plans.index'));
        $this->assertDatabaseHas('listing_interests', ['kind' => 'bed', 'vacant_bed_id' => $bed->id]);
        $this->assertSame(1, $resident->siteNotifications()->count());
    }

    public function test_video_tour_link_exists_only_when_accepted_and_only_for_both_sides(): void
    {
        $property = $this->property();
        $student = User::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($student)->post('/properties/'.$property->id.'/video-tour',
            ['scheduled_at' => now()->addDay()->format('Y-m-d H:i')])->assertRedirect();
        $tour = VideoTour::first();
        $this->assertNull($tour->meeting_url);

        $this->actingAs($this->ownerUser)
            ->patch('/manage/extra-requests/tour/'.$tour->id, ['status' => 'accepted'])->assertRedirect();
        $tour->refresh();
        $this->assertStringStartsWith('https://meet.jit.si/sakani-', $tour->meeting_url);

        $this->actingAs($student)->get('/my/plans')->assertSee($tour->meeting_url);
        $this->actingAs($stranger)->get('/my/plans')->assertDontSee($tour->meeting_url);
        $this->get('/Property-details/'.$property->id)->assertDontSee($tour->meeting_url);

        $this->actingAs($this->ownerUser)
            ->patch('/manage/extra-requests/tour/'.$tour->id, ['status' => 'rejected']);
        $this->assertNull($tour->fresh()->meeting_url);
    }

    public function test_handover_rejects_past_dates_and_records_interest(): void
    {
        $property = $this->property();
        $this->actingAs($this->ownerUser)
            ->post('/properties/'.$property->id.'/vacant-from', ['vacant_from' => today()->subDay()->toDateString()])
            ->assertSessionHasErrors('vacant_from');
        $this->actingAs($this->ownerUser)
            ->post('/properties/'.$property->id.'/vacant-from', ['vacant_from' => today()->addDays(20)->toDateString()])
            ->assertRedirect(route('handover.index'));

        $this->get('/soon-vacant')->assertOk()->assertSee('شقة');
        $student = User::factory()->create();
        $this->actingAs($student)->post('/properties/'.$property->id.'/handover-interest',
            ['phone' => '01012345678'])->assertRedirect(route('plans.index'));
        $this->assertDatabaseHas('listing_interests', ['kind' => 'handover']);
    }

    public function test_exam_nights_price_overlap_and_bad_dates(): void
    {
        $property = $this->property(['nightly_price' => 100, 'weekly_price' => 600]);
        $this->assertSame(300.0, ShortStay::priceFor($property, 3));
        $this->assertSame(600.0, ShortStay::priceFor($property, 7));
        $this->assertSame(800.0, ShortStay::priceFor($property, 9));

        $student = User::factory()->create();
        $in = today()->addDays(10);
        $this->actingAs($student)->post('/properties/'.$property->id.'/short-stays', [
            'check_in' => $in->toDateString(), 'check_out' => $in->copy()->addDays(3)->toDateString(),
            'phone' => '01012345678',
        ])->assertRedirect(route('plans.index'));
        ShortStay::first()->update(['status' => 'accepted']);

        // متداخل مع المقبول يتمنع، ويوم الخروج نفسه متاح
        $other = User::factory()->create();
        $this->actingAs($other)->post('/properties/'.$property->id.'/short-stays', [
            'check_in' => $in->copy()->addDay()->toDateString(),
            'check_out' => $in->copy()->addDays(4)->toDateString(), 'phone' => '01012345678',
        ])->assertSessionHas('error');
        $this->assertSame(1, ShortStay::count());
        $this->actingAs($other)->post('/properties/'.$property->id.'/short-stays', [
            'check_in' => $in->copy()->addDays(3)->toDateString(),
            'check_out' => $in->copy()->addDays(5)->toDateString(), 'phone' => '01012345678',
        ])->assertRedirect(route('plans.index'));

        $this->actingAs($other)->post('/properties/'.$property->id.'/short-stays', [
            'check_in' => $in->toDateString(), 'check_out' => $in->toDateString(), 'phone' => '01012345678',
        ])->assertSessionHasErrors('check_out');
    }

    public function test_parents_page_is_public_and_never_invents_safety(): void
    {
        $safe = $this->property(['gender' => 'female', 'has_supervisor' => true,
            'has_security_gate' => true, 'house_rules' => 'الدخول لحد عشرة']);
        $unknown = $this->property(['title' => 'من غير بيانات']);

        $this->get('/properties/'.$safe->id.'/parents')->assertOk()
            ->assertSee('الدخول لحد عشرة')->assertDontSee('01012345678');
        $this->get('/properties/'.$unknown->id.'/parents')->assertOk()
            ->assertSee('لسه ما اتقالتش')->assertSee('ما بنخترعش');
    }
}
