<?php

namespace Tests\Feature;

use App\Models\BookingRequest;
use App\Models\Owner;
use App\Models\Property;
use App\Models\PropertyReview;
use App\Models\RoommateProfile;
use App\Models\SiteNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UniversityAndCommunityTest extends TestCase
{
    use RefreshDatabase;

    private function property(array $overrides = []): Property
    {
        $owner = Owner::firstOrCreate(['name' => 'مالك'], ['address' => 'بني سويف', 'phone' => '01000000000']);

        return Property::create(array_merge([
            'title' => 'شقة', 'description' => 'وصف', 'location' => 'شرق النيل',
            'price' => 2000, 'owner_id' => $owner->id, 'rooms' => 3, 'bathroom' => 1,
            'tenants' => 4, 'gender' => 'all', 'unit_type' => 'apartment',
            'is_available' => true, 'is_furnished' => true,
        ], $overrides));
    }

    public function test_distance_is_real_straight_line_and_missing_coordinates_stay_blank(): void
    {
        // نقطة الجامعة نفسها، ونقطة غرب النيل، وشقة بلا إحداثيات
        $at = $this->property(['latitude' => 29.048338, 'longitude' => 31.123941]);
        $west = $this->property(['title' => 'غرب', 'latitude' => 29.0661, 'longitude' => 31.0994]);
        $unknown = $this->property(['title' => 'من غير مكان']);

        $this->assertSame(0.0, $at->distanceToUniversityKm());
        $this->assertEqualsWithDelta(3.10, $west->distanceToUniversityKm(), 0.05);
        $this->assertNull($unknown->distanceToUniversityKm());
        $this->assertNull($unknown->distanceLabel());

        $this->get('/Property-details/'.$west->id)->assertOk()->assertSee('من الجامعة');
        $this->get('/Property-details/'.$unknown->id)->assertOk()->assertDontSee('كم من الجامعة');

        // الأقرب الأول، واللي بلا إحداثيات في الآخر
        $ids = Property::nearestToUniversity()->pluck('id')->all();
        $this->assertSame([$at->id, $west->id, $unknown->id], $ids);
    }

    public function test_assistant_puts_nearest_to_university_first_within_budget(): void
    {
        $far = $this->property(['title' => 'بعيدة ورخيصة', 'price' => 2000, 'latitude' => 29.0661, 'longitude' => 31.0994]);
        $near = $this->property(['title' => 'قريبة', 'price' => 1900, 'latitude' => 29.0500, 'longitude' => 31.1260]);
        $this->property(['title' => 'قريبة وغالية', 'price' => 4000, 'latitude' => 29.0484, 'longitude' => 31.1240]);

        $response = $this->postJson('/assistant/message', ['message' => 'شقة قريبة من الجامعة في حدود ألفين']);

        $response->assertOk()->assertJsonPath('cards.0.id', $near->id);
        $this->assertSame($far->id, $response->json('cards.1.id'));
        $this->assertStringContainsString('الجامعة', implode(' ', $response->json('cards.0.tags')));
    }

    public function test_booking_notifies_the_right_owner_and_status_notifies_the_student(): void
    {
        $student = User::factory()->create(['role' => 'user']);
        $ownerUser = User::factory()->create(['role' => 'owner']);
        $otherOwnerUser = User::factory()->create(['role' => 'owner']);
        $owner = Owner::create(['name' => 'صاحب الشقة', 'address' => 'شرق', 'phone' => '01011111111', 'user_id' => $ownerUser->id]);
        Owner::create(['name' => 'مالك تاني', 'address' => 'غرب', 'phone' => '01022222222', 'user_id' => $otherOwnerUser->id]);
        $property = $this->property(['owner_id' => $owner->id]);

        $this->actingAs($student)
            ->post('/properties/'.$property->id.'/booking-requests', ['phone' => '01012345678'])
            ->assertRedirect();

        $this->assertSame(1, $ownerUser->unreadNotificationsCount());
        $this->assertSame(0, $otherOwnerUser->unreadNotificationsCount());
        $this->assertSame(0, $student->unreadNotificationsCount());

        $booking = BookingRequest::first();
        $this->actingAs($ownerUser)->patch('/owner/requests/'.$booking->id, ['status' => 'accepted']);

        $this->assertSame(1, $student->fresh()->unreadNotificationsCount());
        $note = SiteNotification::where('user_id', $student->id)->first();
        $this->assertStringContainsString('مقبول', $note->title);

        // القراءة لصاحب الإشعار بس
        $this->actingAs($otherOwnerUser)->post('/my/notifications/'.$note->id.'/read')->assertNotFound();
        $this->actingAs($student)->get('/my/notifications')->assertOk()->assertSee('مقبول');
        $this->actingAs($student)->post('/my/notifications/read-all');
        $this->assertSame(0, $student->fresh()->unreadNotificationsCount());
    }

    public function test_reviews_average_edit_and_permissions(): void
    {
        $property = $this->property();
        $student = User::factory()->create(['role' => 'user']);
        $second = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post('/properties/'.$property->id.'/reviews', ['rating' => 5])->assertRedirect('/login');

        $this->actingAs($student)->post('/properties/'.$property->id.'/reviews', ['rating' => 4, 'comment' => 'نضيفة']);
        $this->actingAs($second)->post('/properties/'.$property->id.'/reviews', ['rating' => 2]);
        $this->assertSame(3.0, $property->fresh()->averageRating());

        // إعادة التقييم تعديل، مش تقييم تاني
        $this->actingAs($student)->post('/properties/'.$property->id.'/reviews', ['rating' => 5]);
        $this->assertSame(2, PropertyReview::count());
        $this->assertSame(3.5, $property->fresh()->averageRating());

        $review = PropertyReview::where('user_id', $second->id)->first();
        $this->actingAs($student)->delete('/reviews/'.$review->id)->assertForbidden();
        $this->actingAs($admin)->delete('/reviews/'.$review->id);
        $this->assertSame(1, PropertyReview::count());
    }

    public function test_roommates_match_with_reasons_and_strict_privacy(): void
    {
        $me = User::factory()->create(['role' => 'user', 'name' => 'أنا']);
        $match = User::factory()->create(['role' => 'user', 'name' => 'شريك مناسب', 'email' => 'hidden@example.com']);
        $hidden = User::factory()->create(['role' => 'user', 'name' => 'ملف مخفي']);
        $girl = User::factory()->create(['role' => 'user', 'name' => 'طالبة']);

        $this->get('/roommates')->assertRedirect('/login');

        $this->actingAs($me)->post('/roommates/profile', [
            'gender' => 'male', 'faculty' => 'تكنولوجيا المعلومات', 'budget' => 1500,
            'area' => 'شرق النيل', 'prefers_quiet' => 1, 'is_visible' => 1,
        ])->assertRedirect();

        RoommateProfile::create(['user_id' => $match->id, 'gender' => 'male', 'faculty' => 'تكنولوجيا المعلومات',
            'budget' => 1700, 'area' => 'شرق النيل', 'prefers_quiet' => true, 'is_visible' => true,
            'show_contact' => false, 'contact_phone' => '01099999999']);
        RoommateProfile::create(['user_id' => $hidden->id, 'gender' => 'male', 'faculty' => 'تكنولوجيا المعلومات',
            'budget' => 1500, 'area' => 'شرق النيل', 'is_visible' => false]);
        RoommateProfile::create(['user_id' => $girl->id, 'gender' => 'female', 'faculty' => 'تكنولوجيا المعلومات',
            'budget' => 1500, 'area' => 'شرق النيل', 'is_visible' => true]);

        $this->actingAs($me)->get('/roommates')->assertOk()
            ->assertSee('شريك مناسب')
            ->assertSee('بيدور في نفس المنطقة')
            ->assertDontSee('ملف مخفي')
            ->assertDontSee('طالبة')
            ->assertDontSee('01099999999')
            ->assertDontSee('hidden@example.com');

        // رقم بلا إذن إظهار ما يتخزنش
        $this->actingAs($me)->post('/roommates/profile', [
            'gender' => 'male', 'faculty' => 'تكنولوجيا المعلومات', 'budget' => 1500,
            'is_visible' => 1, 'contact_phone' => '01012345678',
        ]);
        $this->assertNull($me->fresh()->roommateProfile->contact_phone);

        $this->actingAs($me)->delete('/roommates/profile');
        $this->assertNull($me->fresh()->roommateProfile);
    }
}
