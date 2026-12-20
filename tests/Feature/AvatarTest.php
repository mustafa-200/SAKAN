<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\Property;
use App\Models\PropertyReview;
use App\Models\RoommateProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AvatarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_user_uploads_a_photo_and_it_is_cropped_resized_and_shown(): void
    {
        $user = User::factory()->create(['name' => 'مصطفى طالب']);

        // صورة عريضة، والاسم الأصلي فيه اسم صاحبها
        $this->actingAs($user)
            ->post('/profile/avatar', ['avatar' => UploadedFile::fake()->image('mostafa.jpg', 1200, 800)])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();
        $this->assertNotNull($user->avatar_path);
        $this->assertStringStartsWith('avatars/', $user->avatar_path);
        $this->assertStringNotContainsString('mostafa', $user->avatar_path); // اسم عشوائي
        Storage::disk('public')->assertExists($user->avatar_path);

        // اتقصت مربع واتصغرت
        [$width, $height] = getimagesize(Storage::disk('public')->path($user->avatar_path));
        $this->assertSame([400, 400], [$width, $height]);

        // باينة في ملفه وفي هيدر الموقع
        $this->actingAs($user)->get('/profile')->assertOk()->assertSee($user->avatar_path, false);
        $this->actingAs($user)->get('/')->assertOk()->assertSee($user->avatar_path, false);
    }

    public function test_changing_the_photo_deletes_the_old_file_and_removing_it_returns_the_initial(): void
    {
        $user = User::factory()->create(['name' => 'سارة محمد']);

        $this->actingAs($user)->post('/profile/avatar', ['avatar' => UploadedFile::fake()->image('a.jpg', 600, 600)]);
        $first = $user->refresh()->avatar_path;

        $this->actingAs($user)->post('/profile/avatar', ['avatar' => UploadedFile::fake()->image('b.png', 500, 700)]);
        $second = $user->refresh()->avatar_path;

        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        $this->actingAs($user)->delete('/profile/avatar')->assertRedirect('/profile');
        $this->assertNull($user->refresh()->avatar_path);
        Storage::disk('public')->assertMissing($second);
        $this->assertSame('س', $user->avatarInitial());
        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('sk-user-avatar--initial', false);
    }

    public function test_wrong_files_are_rejected(): void
    {
        $user = User::factory()->create();

        // ملف نصي متنكر في صورة، وملف تنفيذي، وصورة أكبر من 2 ميجا، وصورة صغيرة قوي
        foreach ([
            UploadedFile::fake()->create('photo.jpg', 20, 'text/plain'),
            UploadedFile::fake()->create('shell.php', 5, 'application/x-php'),
            UploadedFile::fake()->image('big.jpg', 1000, 1000)->size(3000),
            UploadedFile::fake()->image('tiny.jpg', 40, 40),
        ] as $file) {
            $this->actingAs($user)->post('/profile/avatar', ['avatar' => $file])
                ->assertSessionHasErrors('avatar');
            $this->assertNull($user->refresh()->avatar_path);
        }

        $this->assertSame([], Storage::disk('public')->allFiles('avatars'));
    }

    public function test_nobody_can_change_or_delete_someone_elses_photo(): void
    {
        $owner = User::factory()->create(['name' => 'صاحب الصورة']);
        $other = User::factory()->create();

        $this->actingAs($owner)->post('/profile/avatar', ['avatar' => UploadedFile::fake()->image('mine.jpg', 600, 600)]);
        $path = $owner->refresh()->avatar_path;

        // مفيش رقم مستخدم في الرابط، فحتى لو اتبعت في الطلب بيتلغي
        $this->actingAs($other)->post('/profile/avatar', [
            'avatar' => UploadedFile::fake()->image('evil.jpg', 600, 600),
            'user_id' => $owner->id,
        ]);
        $this->actingAs($other)->delete('/profile/avatar', ['user_id' => $owner->id]);

        $this->assertSame($path, $owner->refresh()->avatar_path);
        Storage::disk('public')->assertExists($path);

        // والزائر ما يوصلش أصلًا
        auth()->logout();
        $this->post('/profile/avatar', ['avatar' => UploadedFile::fake()->image('x.jpg', 600, 600)])
            ->assertRedirect('/login');
        $this->delete('/profile/avatar')->assertRedirect('/login');
    }

    public function test_photo_shows_on_reviews_and_only_for_visible_roommate_profiles(): void
    {
        $me = User::factory()->create(['name' => 'أنا']);
        $visible = User::factory()->create(['name' => 'شريك ظاهر', 'avatar_path' => 'avatars/visible.jpg']);
        $hidden = User::factory()->create(['name' => 'شريك مخفي', 'avatar_path' => 'avatars/hidden.jpg']);

        $owner = Owner::create(['name' => 'مالك', 'address' => 'بني سويف', 'phone' => '01000000000']);
        $property = Property::create([
            'title' => 'شقة', 'description' => 'وصف', 'location' => 'شرق النيل', 'price' => 2000,
            'owner_id' => $owner->id, 'rooms' => 3, 'bathroom' => 1, 'tenants' => 4,
            'gender' => 'all', 'unit_type' => 'apartment', 'is_available' => true, 'is_furnished' => true,
        ]);
        PropertyReview::create(['property_id' => $property->id, 'user_id' => $visible->id, 'rating' => 5, 'comment' => 'كويسة']);

        $this->get('/Property-details/'.$property->id)->assertOk()->assertSee('avatars/visible.jpg', false);

        foreach ([[$me, true], [$visible, true], [$hidden, false]] as [$user, $isVisible]) {
            RoommateProfile::create([
                'user_id' => $user->id, 'gender' => 'male', 'faculty' => 'تكنولوجيا المعلومات',
                'budget' => 1500, 'area' => 'شرق النيل', 'is_visible' => $isVisible,
            ]);
        }

        // الظاهر صورته باينة، والمخفي لا هو ولا صورته ولا رقمه
        $this->actingAs($me)->get('/roommates')->assertOk()
            ->assertSee('avatars/visible.jpg', false)
            ->assertDontSee('avatars/hidden.jpg', false)
            ->assertDontSee('شريك مخفي');
    }
}
