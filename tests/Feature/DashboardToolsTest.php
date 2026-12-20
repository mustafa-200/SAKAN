<?php

namespace Tests\Feature;

use App\Models\Advertisement;
use App\Models\BookingRequest;
use App\Models\Contact;
use App\Models\ContentReport;
use App\Models\InspectionRequest;
use App\Models\Owner;
use App\Models\Property;
use App\Models\PropertyReview;
use App\Models\ServiceProvider;
use App\Models\ServiceRequest;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\VacantBed;
use App\Models\VideoTour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** إعدادات الموقع، وشاشة النهاردة، والبلاغات والمراجعة اللاحقة */
class DashboardToolsTest extends TestCase
{
    use RefreshDatabase;

    private ?User $ownerUser = null;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function property(array $overrides = []): Property
    {
        $this->ownerUser ??= User::factory()->create(['role' => 'owner']);
        $owner = Owner::firstOrCreate(['user_id' => $this->ownerUser->id],
            ['name' => 'مالك', 'address' => 'شرق النيل', 'phone' => '01012345678']);

        return Property::create(array_merge([
            'title' => 'شقة شرق النيل', 'description' => 'وصف', 'location' => 'شرق النيل',
            'price' => 2000, 'owner_id' => $owner->id, 'rooms' => 3, 'bathroom' => 1,
            'tenants' => 4, 'gender' => 'male', 'unit_type' => 'apartment',
            'is_available' => true, 'is_furnished' => true,
        ], $overrides));
    }

    private function settings(array $overrides = []): array
    {
        return array_merge([
            'phone' => '01198765432',
            'email' => 'hello@sakani.example',
            'inspection_fee' => 220,
            'university_name' => 'جامعة بني سويف التكنولوجية',
            'university_latitude' => 29.048338,
            'university_longitude' => 31.123941,
        ], $overrides);
    }

    public function test_settings_start_from_env_defaults_and_only_admin_sees_them(): void
    {
        $admin = $this->admin();
        $student = User::factory()->create();
        $this->property();

        $this->assertSame(0, SiteSetting::count());
        $this->actingAs($admin)->get('/dashboard/settings')->assertOk()
            ->assertSee((string) config('site.phone'))
            ->assertSee((string) config('site.email'))
            ->assertSee('أول حفظ من هنا هو اللي هيبقى المعتمد');

        $this->actingAs($student)->get('/dashboard/settings')->assertRedirect('/');
        $this->actingAs($student)->put('/dashboard/settings', $this->settings())->assertRedirect('/');
        $this->actingAs($this->ownerUser)->get('/dashboard/settings')->assertRedirect('/');
        $this->assertSame(0, SiteSetting::count());
    }

    public function test_saved_settings_are_heard_across_the_whole_site_at_once(): void
    {
        $admin = $this->admin();
        $student = User::factory()->create();
        // شقة عند نقطة الجامعة الأصلية بالظبط
        $property = $this->property([
            'latitude' => config('site.university.latitude'),
            'longitude' => config('site.university.longitude'),
        ]);
        $this->assertSame(0.0, $property->distanceToUniversityKm());

        // الرقم بصيغة دولية، والجامعة بتتنقل لنقطة تانية
        $this->actingAs($admin)->put('/dashboard/settings', $this->settings([
            'phone' => '+201198765432',
            'university_name' => 'الجامعة التكنولوجية ببني سويف',
            'university_latitude' => 29.0661,
            'university_longitude' => 31.0994,
        ]))->assertRedirect(route('dashboard.settings.edit'));

        // اتخزن محلي، والإعدادات الحالية سمعته في نفس الطلب
        $this->assertDatabaseHas('site_settings', ['key' => 'phone', 'value' => '01198765432']);
        $this->assertSame('+201198765432', config('site.phone_international'));
        $this->assertGreaterThan(1, $property->distanceToUniversityKm());

        $this->get('/')->assertOk()->assertSee('01198765432')->assertSee('hello@sakani.example');
        $this->get('/contact')->assertOk()->assertSee('01198765432')->assertSee('hello@sakani.example');
        $this->get('/Property-details/'.$property->id)->assertOk()
            ->assertSee('معاينة موثقة اختيارية بـ220 جنيه')
            ->assertSee('الجامعة التكنولوجية ببني سويف');

        // طلب المعاينة الجديد بيتثبت بالسعر الجديد
        $this->actingAs($student)->post('/properties/'.$property->id.'/inspection',
            ['phone' => '01012345678'])->assertRedirect();
        $this->assertSame('220.00', (string) InspectionRequest::first()->fee);

        // إعادة التركيب من قاعدة البيانات لوحدها، زي بداية أي طلب جديد
        config(['site.phone' => '01000000000', 'site.inspection_fee' => 1]);
        SiteSetting::applyToConfig();
        $this->assertSame('01198765432', config('site.phone'));
        $this->assertSame(220.0, config('site.inspection_fee'));
    }

    public function test_settings_reject_bad_phone_email_fee_and_coordinates(): void
    {
        $admin = $this->admin();

        $cases = [
            [['phone' => '01312345678'], 'phone'],
            [['phone' => '010123'], 'phone'],
            [['email' => 'مش بريد'], 'email'],
            [['inspection_fee' => 0], 'inspection_fee'],
            [['inspection_fee' => -50], 'inspection_fee'],
            [['university_latitude' => 91], 'university_latitude'],
            [['university_longitude' => 181], 'university_longitude'],
            [['university_latitude' => 0, 'university_longitude' => 0], 'university_latitude'],
            [['university_name' => ''], 'university_name'],
        ];

        foreach ($cases as [$overrides, $field]) {
            $this->actingAs($admin)->put('/dashboard/settings', $this->settings($overrides))
                ->assertSessionHasErrors($field);
        }

        $this->assertSame(0, SiteSetting::count());
    }

    public function test_today_is_clean_when_nothing_is_waiting(): void
    {
        $response = $this->actingAs($this->admin())->get('/dashboard')->assertOk()
            ->assertSee('النهاردة')
            ->assertSee('مفيش حاجة مستنية قرار منك دلوقتي')
            // العدّادات القديمة في مكانها
            ->assertSee('شقة وعقار منشور')->assertSee('إضافة سريعة');

        $this->assertSame([], $response->viewData('today'));
    }

    public function test_today_counts_real_waiting_work_and_every_link_opens(): void
    {
        $admin = $this->admin();
        $student = User::factory()->create();
        $property = $this->property();

        BookingRequest::create(['user_id' => $student->id, 'property_id' => $property->id, 'phone' => '01012345678', 'status' => 'new']);
        BookingRequest::create(['user_id' => User::factory()->create()->id, 'property_id' => $property->id, 'phone' => '01012345678', 'status' => 'new']);
        BookingRequest::create(['user_id' => User::factory()->create()->id, 'property_id' => $property->id, 'phone' => '01012345678', 'status' => 'contacted']);

        $provider = ServiceProvider::create([
            'name' => 'نقل الشرق', 'category' => 'moving', 'phone' => '01112345678',
            'is_active' => true, 'commission_type' => 'percent', 'commission_value' => 10,
        ]);
        ServiceRequest::create(['user_id' => $student->id, 'service_provider_id' => $provider->id, 'phone' => '01012345678', 'details' => 'نقل أوضة', 'status' => 'new']);
        ServiceRequest::create(['user_id' => $student->id, 'service_provider_id' => $provider->id, 'phone' => '01012345678', 'details' => 'نقل أوضة', 'status' => 'completed', 'commission_amount' => 100, 'commission_collected' => false]);
        ServiceRequest::create(['user_id' => $student->id, 'service_provider_id' => $provider->id, 'phone' => '01012345678', 'details' => 'نقل أوضة', 'status' => 'completed', 'commission_amount' => 250.50, 'commission_collected' => false]);
        ServiceRequest::create(['user_id' => $student->id, 'service_provider_id' => $provider->id, 'phone' => '01012345678', 'details' => 'نقل أوضة', 'status' => 'completed', 'commission_amount' => 900, 'commission_collected' => true]);

        foreach (['new', 'scheduled', 'done', 'cancelled'] as $status) {
            InspectionRequest::create(['user_id' => $student->id, 'property_id' => $property->id,
                'phone' => '01012345678', 'fee' => 150, 'status' => $status]);
        }

        VideoTour::create(['user_id' => $student->id, 'property_id' => $property->id, 'scheduled_at' => now()->addDay(), 'status' => 'new']);
        VideoTour::create(['user_id' => $student->id, 'property_id' => $property->id, 'scheduled_at' => now()->addDay(), 'status' => 'accepted']);

        $ad = fn (array $o) => Advertisement::create(array_merge([
            'business_name' => 'محل', 'offer_text' => 'عرض', 'phone' => '01012345678',
            'starts_on' => today()->subDay(), 'ends_on' => today()->addDays(3),
            'sort_order' => 1, 'is_active' => true,
        ], $o));
        $ad([]);
        $ad(['business_name' => 'طويل', 'ends_on' => today()->addMonth()]);
        $ad(['business_name' => 'منتهي', 'ends_on' => today()->subDay()]);
        $ad(['business_name' => 'موقوف', 'is_active' => false]);

        Contact::create(['name' => 'أ', 'email' => 'a@example.com', 'message' => 'سؤال', 'phone' => '01012345678', 'status' => 'pending']);
        Contact::create(['name' => 'ب', 'email' => 'b@example.com', 'message' => 'سؤال', 'phone' => '01012345678', 'status' => 'pending']);
        Contact::create(['name' => 'ج', 'email' => 'c@example.com', 'message' => 'سؤال', 'phone' => '01012345678', 'status' => 'replied']);

        ContentReport::create(['user_id' => $student->id, 'reportable_type' => 'property',
            'reportable_id' => $property->id, 'reason' => 'misleading', 'status' => 'new']);
        VacantBed::create(['property_id' => $property->id, 'user_id' => $student->id, 'price' => 700,
            'gender' => 'male', 'residents_count' => 3, 'available_from' => today(), 'is_active' => true]);
        PropertyReview::create(['user_id' => $student->id, 'property_id' => $property->id, 'rating' => 4, 'comment' => 'كويسة']);

        $response = $this->actingAs($admin)->get('/dashboard')->assertOk()
            ->assertSee('350.50 جنيه')
            ->assertDontSee('مفيش حاجة مستنية قرار منك');

        $today = collect($response->viewData('today'))->keyBy('key');
        $this->assertSame([
            'reports' => 1, 'bookings' => 2, 'inspections' => 2, 'services' => 1,
            'tours' => 1, 'commissions' => 2, 'ads' => 1, 'contacts' => 2,
            'beds' => 1, 'reviews' => 1,
        ], $today->map(fn ($task) => $task['count'])->all());
        $this->assertSame(350.50, $today['commissions']['amount']);

        foreach ($today as $task) {
            $this->actingAs($admin)->get(strtok($task['url'], '#'))->assertOk();
        }
    }

    public function test_student_reports_a_property_once_and_admin_is_notified(): void
    {
        $admin = $this->admin();
        $student = User::factory()->create();
        $property = $this->property();

        // الزائر لا، والطالب من صفحة الشقة نفسها
        $this->post('/reports/property/'.$property->id, ['reason' => 'misleading'])
            ->assertRedirect(route('login'));
        $this->actingAs($student)->get('/Property-details/'.$property->id)->assertOk()
            ->assertSee('بلّغ عن الشقة دي')->assertSee('البيانات أو الصور مش حقيقية');

        $this->actingAs($student)->post('/reports/property/'.$property->id, [
            'reason' => 'wrong_price', 'details' => 'السعر في التليفون غير المكتوب',
        ])->assertRedirect()->assertSessionHas('success');

        // نفس الطالب ونفس الحاجة والبلاغ لسه مفتوح: ما بيتكررش
        $this->actingAs($student)->post('/reports/property/'.$property->id, ['reason' => 'spam'])
            ->assertRedirect()->assertSessionHas('error');
        $this->assertSame(1, ContentReport::count());
        $this->assertSame(1, $admin->siteNotifications()->where('type', 'content_report_new')->count());

        // البلاغ لوحده ما خفاش حاجة
        $this->get('/Property-details/'.$property->id)->assertOk();

        $this->actingAs($admin)->get('/dashboard/reports')->assertOk()
            ->assertSee('السعر مختلف عن الحقيقة')
            ->assertSee('السعر في التليفون غير المكتوب')
            ->assertSee('اخفي المحتوى');
    }

    public function test_hiding_a_property_removes_it_from_public_and_assistant_but_not_admin_or_owner(): void
    {
        $admin = $this->admin();
        $student = User::factory()->create();
        $second = User::factory()->create();
        $property = $this->property([
            'title' => 'شقة البلاغ السرية', 'vacant_from' => today()->addWeek(),
            'nightly_price' => 200, 'latitude' => 29.05, 'longitude' => 31.12,
        ]);
        $bed = VacantBed::create(['property_id' => $property->id, 'user_id' => $second->id,
            'price' => 600, 'gender' => 'male', 'residents_count' => 2,
            'available_from' => today(), 'is_active' => true]);
        $student->favorites()->create(['property_id' => $property->id]);

        $this->actingAs($student)->post('/reports/property/'.$property->id, ['reason' => 'misleading']);
        $this->actingAs($second)->post('/reports/property/'.$property->id, ['reason' => 'fraud']);
        $report = ContentReport::where('user_id', $student->id)->first();

        $this->actingAs($admin)->patch('/dashboard/reports/'.$report->id, ['action' => 'hide'])
            ->assertRedirect()->assertSessionHas('success');

        // القرار على المحتوى: البلاغين اتقفلوا وصاحبيهم وصلهم إشعار
        $this->assertSame(2, ContentReport::where('status', 'hidden')->count());
        $this->assertSame(1, $student->siteNotifications()->where('type', 'content_report')->count());
        $this->assertSame(1, $second->siteNotifications()->where('type', 'content_report')->count());
        $this->assertNotNull($property->fresh()->hidden_at);

        $this->get('/Property-details/'.$property->id)->assertNotFound();
        $this->get('/properties/'.$property->id.'/parents')->assertNotFound();
        foreach (['/', '/properties', '/soon-vacant', '/exam-nights', '/beds'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('شقة البلاغ السرية');
        }
        $this->actingAs($student)->get('/my/favorites')->assertOk()->assertDontSee('شقة البلاغ السرية');

        // المساعد لا بيقترحها ولا بيقترح سريرها
        $this->postJson('/assistant/message', ['message' => 'عايز شقة شباب في حدود ألفين جنيه'])
            ->assertOk()->assertDontSee('شقة البلاغ السرية', false);
        $this->postJson('/assistant/message', ['message' => 'عايز سرير شباب في حدود ألف جنيه'])
            ->assertOk()->assertDontSee('شقة البلاغ السرية', false);

        // طلبات جديدة عليها مقفولة
        $this->actingAs($student)->post('/properties/'.$property->id.'/booking-requests',
            ['phone' => '01012345678'])->assertNotFound();
        $this->actingAs($student)->post('/properties/'.$property->id.'/reviews',
            ['rating' => 5])->assertNotFound();
        $this->actingAs($student)->post('/reports/property/'.$property->id,
            ['reason' => 'spam'])->assertNotFound();

        // اللوحة والمالك والعلاقات زي ما هي
        $this->actingAs($admin)->get('/dashboard/properties')->assertOk()
            ->assertSee('شقة البلاغ السرية')->assertSee('مخفية من الموقع');
        $this->actingAs($admin)->get('/dashboard/properties/'.$property->id.'/edit')->assertOk();
        $this->actingAs($this->ownerUser)->get('/owner/properties')->assertOk()
            ->assertSee('شقة البلاغ السرية')->assertSee('مخفية من الموقع بقرار الإدارة');
        $this->assertTrue($bed->fresh()->is_active);

        // الترجيع بيرجّعها كلها
        $this->actingAs($admin)->patch('/dashboard/reports/'.$report->id, ['action' => 'restore'])
            ->assertRedirect();
        $this->assertNull($property->fresh()->hidden_at);
        $this->get('/Property-details/'.$property->id)->assertOk()->assertSee('شقة البلاغ السرية');
        $this->get('/beds')->assertOk()->assertSee('شقة البلاغ السرية');
    }

    public function test_hidden_review_leaves_the_page_and_the_average(): void
    {
        $admin = $this->admin();
        $property = $this->property();
        $good = User::factory()->create();
        $rude = User::factory()->create();
        $reporter = User::factory()->create();

        PropertyReview::create(['user_id' => $good->id, 'property_id' => $property->id, 'rating' => 5, 'comment' => 'شقة نضيفة']);
        $bad = PropertyReview::create(['user_id' => $rude->id, 'property_id' => $property->id, 'rating' => 1, 'comment' => 'كلام مسيء للمالك']);
        $this->assertSame(3.0, $property->fresh()->averageRating());

        $this->actingAs($reporter)->get('/Property-details/'.$property->id)->assertOk()
            ->assertSee('بلّغ عن التقييم ده');
        $this->actingAs($reporter)->post('/reports/review/'.$bad->id, ['reason' => 'offensive']);
        $report = ContentReport::first();
        $this->actingAs($admin)->patch('/dashboard/reports/'.$report->id, ['action' => 'hide']);

        $fresh = $property->fresh();
        $this->assertSame(5.0, $fresh->averageRating());
        $this->assertSame(1, $fresh->reviewsCount());
        $this->assertSame(2, $fresh->allReviews()->count());
        $this->get('/Property-details/'.$property->id)->assertOk()
            ->assertSee('شقة نضيفة')->assertDontSee('كلام مسيء للمالك');
        $this->get('/properties')->assertOk()->assertSee('5 من 5');

        // صاحب التقييم المخفي ما يرجّعوش بتعديله
        $this->actingAs($rude)->post('/properties/'.$property->id.'/reviews',
            ['rating' => 1, 'comment' => 'نفس الكلام تاني'])->assertSessionHas('error');
        $this->assertNotNull($bad->fresh()->hidden_at);

        $this->actingAs($admin)->patch('/dashboard/moderation/review/'.$bad->id, ['action' => 'restore']);
        $this->assertSame(3.0, $property->fresh()->averageRating());
    }

    public function test_hidden_bed_goes_inactive_and_restore_brings_it_back(): void
    {
        $admin = $this->admin();
        $property = $this->property();
        $resident = User::factory()->create();
        $reporter = User::factory()->create();
        $bed = VacantBed::create(['property_id' => $property->id, 'user_id' => $resident->id,
            'price' => 650, 'gender' => 'male', 'residents_count' => 3,
            'available_from' => today(), 'is_active' => true, 'note' => 'سرير البلاغ']);

        $this->actingAs($reporter)->get('/beds')->assertOk()->assertSee('بلّغ عن السرير ده');
        $this->actingAs($reporter)->post('/reports/bed/'.$bed->id, ['reason' => 'unavailable']);
        $this->actingAs($admin)->patch('/dashboard/reports/'.ContentReport::first()->id, ['action' => 'hide']);

        $this->assertFalse($bed->fresh()->is_active);
        $this->assertNotNull($bed->fresh()->hidden_at);
        $this->get('/beds')->assertOk()->assertDontSee('سرير البلاغ');
        $this->actingAs($reporter)->post('/beds/'.$bed->id.'/interest',
            ['phone' => '01012345678'])->assertNotFound();
        $this->assertSame(1, $reporter->siteNotifications()->where('type', 'content_report')->count());

        $this->actingAs($admin)->patch('/dashboard/moderation/bed/'.$bed->id, ['action' => 'restore']);
        $this->assertTrue($bed->fresh()->is_active);
        $this->get('/beds')->assertOk()->assertSee('سرير البلاغ');
    }

    public function test_beds_and_reviews_show_at_once_then_wait_for_admin_review(): void
    {
        $admin = $this->admin();
        $property = $this->property();
        $student = User::factory()->create();

        $this->actingAs($student)->post('/beds', [
            'property_id' => $property->id, 'price' => 750, 'gender' => 'male',
            'residents_count' => 3, 'available_from' => today()->toDateString(),
            'note' => 'سرير جديد خالص',
        ])->assertRedirect(route('beds.index'));
        $this->actingAs($student)->post('/properties/'.$property->id.'/reviews',
            ['rating' => 4, 'comment' => 'تقييم جديد خالص'])->assertRedirect();

        // ظهور فوري، التجربة القديمة ما اتكسرتش
        $this->get('/beds')->assertOk()->assertSee('سرير جديد خالص');
        $this->get('/Property-details/'.$property->id)->assertOk()->assertSee('تقييم جديد خالص');

        $bed = VacantBed::first();
        $review = PropertyReview::first();
        $this->assertNull($bed->reviewed_at);
        $this->assertNull($review->reviewed_at);

        $this->actingAs($admin)->get('/dashboard/reports')->assertOk()
            ->assertSee('أسرة مستنية مراجعة (1)')
            ->assertSee('تقييمات مستنية مراجعة (1)')
            ->assertSee('سرير جديد خالص')->assertSee('تقييم جديد خالص');

        // اتراجع وتمام: بيخرج من القائمة ويفضل ظاهر
        $this->actingAs($admin)->patch('/dashboard/moderation/bed/'.$bed->id, ['action' => 'approve']);
        $this->assertNotNull($bed->fresh()->reviewed_at);
        $this->get('/beds')->assertOk()->assertSee('سرير جديد خالص');

        // وإخفاء من المراجعة نفسها من غير بلاغ
        $this->actingAs($admin)->patch('/dashboard/moderation/review/'.$review->id, ['action' => 'hide']);
        $this->get('/Property-details/'.$property->id)->assertOk()->assertDontSee('تقييم جديد خالص');
        $this->actingAs($admin)->get('/dashboard/reports')->assertOk()
            ->assertSee('مفيش سرير مستني مراجعة')
            ->assertSee('المحتوى المخفي');
    }

    public function test_rejected_report_notifies_the_student_and_a_new_report_is_allowed(): void
    {
        $admin = $this->admin();
        $property = $this->property();
        $student = User::factory()->create();

        $this->actingAs($student)->post('/reports/property/'.$property->id, ['reason' => 'spam']);
        $this->actingAs($admin)->patch('/dashboard/reports/'.ContentReport::first()->id, ['action' => 'reject']);

        $this->assertSame('rejected', ContentReport::first()->status);
        $this->assertNull($property->fresh()->hidden_at);
        $notification = $student->siteNotifications()->where('type', 'content_report')->first();
        $this->assertNotNull($notification);
        $this->assertStringContainsString('سبناه ظاهر', $notification->body);

        // البلاغ اتقفل، فبلاغ جديد بتفاصيل زيادة مسموح
        $this->actingAs($student)->post('/reports/property/'.$property->id,
            ['reason' => 'misleading', 'details' => 'روحت بنفسي والصور مش هي'])
            ->assertSessionHas('success');
        $this->assertSame(2, ContentReport::count());
    }

    public function test_report_validation_own_content_and_admin_only_pages(): void
    {
        $property = $this->property();
        $student = User::factory()->create();
        $review = PropertyReview::create(['user_id' => $student->id, 'property_id' => $property->id, 'rating' => 5]);

        $this->actingAs($student)->post('/reports/property/'.$property->id, ['reason' => 'مزاجي'])
            ->assertSessionHasErrors('reason', null, 'report_property_'.$property->id);
        $this->actingAs($student)->post('/reports/property/'.$property->id, ['reason' => 'other'])
            ->assertSessionHasErrors('details', null, 'report_property_'.$property->id);
        $this->actingAs($student)->post('/reports/review/'.$review->id, ['reason' => 'spam'])
            ->assertSessionHas('error');
        $this->actingAs($student)->post('/reports/property/999999', ['reason' => 'spam'])->assertNotFound();
        $this->assertSame(0, ContentReport::count());

        $this->actingAs($student)->get('/dashboard/reports')->assertRedirect('/');
        $this->actingAs($student)->patch('/dashboard/moderation/property/'.$property->id,
            ['action' => 'hide'])->assertRedirect('/');
        $this->assertNull($property->fresh()->hidden_at);
    }
}
