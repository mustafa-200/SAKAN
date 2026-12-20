<?php

namespace Tests\Feature;

use App\Models\Advertisement;
use App\Models\InspectionRequest;
use App\Models\Owner;
use App\Models\Property;
use App\Models\ServiceProvider;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RevenueFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function property(): Property
    {
        $owner = Owner::create(['name' => 'مالك', 'address' => 'شرق النيل', 'phone' => '01012345678']);

        return Property::create([
            'title' => 'شقة شرق النيل', 'description' => 'وصف', 'location' => 'شرق النيل',
            'price' => 2500, 'owner_id' => $owner->id, 'rooms' => 3, 'bathroom' => 1,
            'tenants' => 4, 'gender' => 'male', 'unit_type' => 'apartment',
            'is_available' => true, 'is_furnished' => true,
        ]);
    }

    private function ad(array $overrides = []): Advertisement
    {
        return Advertisement::create(array_merge([
            'business_name' => 'مطعم الشيماء', 'offer_text' => 'وجبة طلبة كل يوم',
            'student_discount' => 'خصم 20% بكارنيه الجامعة',
            'phone' => '01012345678',
            'starts_on' => today()->subDay(), 'ends_on' => today()->addMonth(),
            'sort_order' => 1, 'is_active' => true, 'agreed_amount' => 1000,
        ], $overrides));
    }

    public function test_only_live_ads_show_and_counters_really_move(): void
    {
        $live = $this->ad();
        $expired = $this->ad(['business_name' => 'محل منتهي', 'ends_on' => today()->subDay(), 'starts_on' => today()->subMonth()]);
        $stopped = $this->ad(['business_name' => 'محل موقوف', 'is_active' => false]);
        $future = $this->ad(['business_name' => 'محل جاي', 'starts_on' => today()->addWeek()]);

        $this->get('/')->assertOk()
            ->assertSee('مطعم الشيماء')->assertSee('إعلان')
            ->assertDontSee('محل منتهي')->assertDontSee('محل موقوف')->assertDontSee('محل جاي');
        $this->get('/')->assertOk();
        $this->assertSame(2, (int) $live->fresh()->views_count);
        $this->assertSame(0, (int) $expired->fresh()->views_count);

        $this->get('/ads/'.$live->id.'/click')->assertRedirect('tel:01012345678');
        $this->assertSame(1, (int) $live->fresh()->clicks_count);
        $this->get('/ads/'.$expired->id.'/click')->assertNotFound();
        $this->get('/ads/'.$stopped->id.'/click')->assertNotFound();
        $this->assertSame(0, (int) $expired->fresh()->clicks_count);

        $this->get('/student-offers')->assertOk()->assertSee('خصم 20%')->assertDontSee('محل منتهي');
    }

    public function test_homepage_is_fine_without_ads_and_students_cannot_manage_them(): void
    {
        $this->get('/')->assertOk()->assertDontSee('عروض الطلبة حوالين الجامعة');
        $student = User::factory()->create();
        $this->actingAs($student)->get('/dashboard/ads')->assertRedirect('/');
        $this->actingAs($student)->get('/dashboard/revenue')->assertRedirect('/');
    }

    public function test_admin_creates_ad_with_image_and_rejects_bad_dates(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $this->actingAs($admin)->post('/dashboard/ads', [
            'business_name' => 'كافيه', 'offer_text' => 'قهوة الطلبة',
            'starts_on' => today()->toDateString(), 'ends_on' => today()->subDay()->toDateString(),
        ])->assertSessionHasErrors('ends_on');

        $this->actingAs($admin)->post('/dashboard/ads', [
            'business_name' => 'كافيه', 'offer_text' => 'قهوة الطلبة', 'is_active' => 1,
            'link_url' => 'https://example.com/offer', 'agreed_amount' => 800,
            'starts_on' => today()->toDateString(), 'ends_on' => today()->addMonth()->toDateString(),
            'image' => UploadedFile::fake()->image('ad.jpg', 900, 500),
        ])->assertRedirect(route('dashboard.ads.index'));

        $ad = Advertisement::first();
        Storage::disk('public')->assertExists($ad->image_path);
        $this->get('/ads/'.$ad->id.'/click')->assertRedirect('https://example.com/offer');
    }

    public function test_service_request_records_client_and_percent_commission_is_exact(): void
    {
        $provider = ServiceProvider::create([
            'name' => 'نقل الشرق', 'category' => 'moving', 'phone' => '01112345678',
            'is_active' => true, 'commission_type' => 'percent', 'commission_value' => 10,
        ]);
        $student = User::factory()->create(['name' => 'طالب الخدمة']);

        // الزائر يشوف الخدمة، ورقم المقدم واتفاق العمولة ما بيظهروش له
        $this->get('/home-services')->assertOk()->assertSee('نقل الشرق')
            ->assertDontSee('01112345678')->assertDontSee('10% من قيمة');

        $this->actingAs($student)->post('/home-services/'.$provider->id.'/requests', [
            'phone' => '01012345678', 'details' => 'نقل أوضة لشرق النيل',
        ])->assertRedirect(route('home-services.index'));

        $req = ServiceRequest::first();
        $this->assertSame('new', $req->status);
        $this->assertNull($req->commission_amount);

        $admin = $this->admin();
        // نسبة من غير قيمة شغلانة بتترفض بدل ما يتخترع رقم
        $this->actingAs($admin)->patch('/dashboard/service-requests/'.$req->id,
            ['status' => 'completed'])->assertSessionHasErrors('job_value');

        $this->actingAs($admin)->patch('/dashboard/service-requests/'.$req->id,
            ['status' => 'completed', 'job_value' => 2500])->assertRedirect();
        // 10% من 2500 = 250 بالظبط
        $this->assertSame('250.00', (string) $req->fresh()->commission_amount);

        $this->actingAs($admin)->get('/dashboard/providers')->assertOk()
            ->assertSee('250.00 جنيه');
        $this->actingAs($admin)->get('/dashboard/revenue')->assertOk()->assertSee('250.00 جنيه');

        // تغيير الاتفاق بعدين ما يغيرش عمولة مثبتة
        $provider->update(['commission_value' => 20]);
        $this->assertSame('250.00', (string) $req->fresh()->commission_amount);
    }

    public function test_fixed_commission_and_inactive_provider(): void
    {
        $provider = ServiceProvider::create([
            'name' => 'تنظيف سريع', 'category' => 'cleaning', 'phone' => '01112345678',
            'is_active' => true, 'commission_type' => 'fixed', 'commission_value' => 100,
        ]);
        $student = User::factory()->create();
        $this->actingAs($student)->post('/home-services/'.$provider->id.'/requests',
            ['phone' => '01012345678', 'details' => 'تنظيف شقة']);
        $req = ServiceRequest::first();

        $this->actingAs($this->admin())->patch('/dashboard/service-requests/'.$req->id,
            ['status' => 'completed', 'job_value' => 900, 'commission_collected' => 1]);
        $this->assertSame('100.00', (string) $req->fresh()->commission_amount);
        $this->assertTrue($req->fresh()->commission_collected);

        $provider->update(['is_active' => false]);
        $this->get('/home-services')->assertDontSee('تنظيف سريع');
        $this->actingAs($student)->post('/home-services/'.$provider->id.'/requests',
            ['phone' => '01012345678', 'details' => 'تاني'])->assertNotFound();
    }

    public function test_inspection_from_request_to_private_report(): void
    {
        Storage::fake('local');
        config(['site.inspection_fee' => 150]);
        $property = $this->property();
        $student = User::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($student)->get('/properties/'.$property->id.'/inspection')
            ->assertOk()->assertSee('اختيارية')->assertSee('الدفع بيتم بره الموقع')->assertSee('150');

        $this->actingAs($student)->post('/properties/'.$property->id.'/inspection',
            ['phone' => '01012345678', 'notes' => 'ركزوا على الميه'])->assertRedirect();
        $inspection = InspectionRequest::first();
        $this->assertSame('150.00', (string) $inspection->fee);

        $admin = $this->admin();
        // تقرير جاهز من غير نتيجة بيترفض
        $this->actingAs($admin)->put('/dashboard/inspections/'.$inspection->id,
            ['status' => 'done'])->assertSessionHasErrors('result');

        $this->actingAs($admin)->put('/dashboard/inspections/'.$inspection->id, [
            'status' => 'done', 'result' => 'notes',
            'report_notes' => 'الميه ضعيفة بالليل، والفرش زي الصور.',
            'images' => [UploadedFile::fake()->image('room.jpg', 800, 600)],
        ])->assertRedirect(route('dashboard.inspections.index'));

        $this->actingAs($student)->get('/my/inspections/'.$inspection->id)
            ->assertOk()->assertSee('فيها ملاحظات')->assertSee('الميه ضعيفة');
        $this->actingAs($student)->get('/my/inspections/'.$inspection->id.'/images/0')->assertOk();

        // غير صاحبها: لا التقرير ولا الصورة، ووجود الطلب نفسه ما يبانش
        $this->actingAs($stranger)->get('/my/inspections/'.$inspection->id)->assertNotFound();
        $this->actingAs($stranger)->get('/my/inspections/'.$inspection->id.'/images/0')->assertNotFound();
        $this->actingAs($stranger)->get('/my/inspections')->assertDontSee('الميه ضعيفة');
        $this->assertSame(1, $student->siteNotifications()->where('type', 'inspection')->count());
    }

    public function test_no_owner_or_student_fees_anywhere_in_new_pages(): void
    {
        $this->property();
        $this->get('/')->assertOk()->assertSee('من غير عمولة');
        $this->get('/home-services')->assertOk()->assertSee('الطلب من سكني ببلاش');
    }
}
