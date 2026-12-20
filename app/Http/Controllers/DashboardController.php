<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesPropertyForm;
use App\Models\Advertisement;
use App\Models\BookingRequest;
use App\Models\Contact;
use App\Models\ContentReport;
use App\Models\InspectionRequest;
use App\Models\Owner;
use App\Models\Place;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyReview;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\VacantBed;
use App\Models\VideoTour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    use ManagesPropertyForm;

    public function index()
    {
        $usersCount = User::count();
        $ownersCount = Owner::count();
        $propertiesCount = Property::count();
        $servicesCount = Service::count();
        $contactsCount = Contact::count();
        $placesCount = Place::count();
        $bookingRequestsCount = BookingRequest::count();
        $newBookingRequestsCount = BookingRequest::where('status', 'new')->count();
        $today = $this->todayTasks($newBookingRequestsCount);

        return view('Dashboard.dashboard', compact(
            'usersCount', 'ownersCount', 'propertiesCount', 'contactsCount',
            'servicesCount', 'placesCount', 'bookingRequestsCount', 'newBookingRequestsCount',
            'today'
        ));
    }

    /**
     * اللي مستني الأدمن النهاردة، من البيانات الحقيقية بس.
     *
     * كل سطر برقمه ورابط صفحته، واللي رقمه صفر ما بيظهرش أصلًا
     * عشان الشاشة تبقى قائمة شغل مش لوحة أرقام. لو كله صفر
     * الصفحة بتقول إن مفيش حاجة مستنية.
     */
    private function todayTasks(int $newBookingRequestsCount): array
    {
        $dueCommissions = ServiceRequest::where('status', 'completed')
            ->whereNotNull('commission_amount')
            ->where('commission_collected', false);

        $tasks = [
            [
                'key' => 'reports',
                'count' => ContentReport::where('status', 'new')->count(),
                'label' => 'بلاغ جديد من الطلبة',
                'note' => 'راجعه واخفي المحتوى أو ارفض البلاغ',
                'icon' => 'fa-flag',
                'url' => route('dashboard.reports.index'),
            ],
            [
                'key' => 'bookings',
                'count' => $newBookingRequestsCount,
                'label' => 'طلب حجز جديد',
                'note' => 'طلبة سابوا رقمهم ومستنيين تواصل',
                'icon' => 'fa-calendar-check',
                'url' => route('dashboard.booking-requests.index'),
            ],
            [
                'key' => 'inspections',
                'count' => InspectionRequest::whereIn('status', ['new', 'scheduled'])->count(),
                'label' => 'معاينة موثقة لسه ما خلصتش',
                'note' => 'جديدة أو متحدد معادها والتقرير لسه ما اترفعش',
                'icon' => 'fa-clipboard-check',
                'url' => route('dashboard.inspections.index'),
            ],
            [
                'key' => 'services',
                'count' => ServiceRequest::where('status', 'new')->count(),
                'label' => 'طلب خدمة جديد',
                'note' => 'وصّله لمقدم الخدمة وتابع الشغلانة',
                'icon' => 'fa-tools',
                'url' => route('dashboard.service-requests.index'),
            ],
            [
                'key' => 'tours',
                'count' => VideoTour::where('status', 'new')->count(),
                'label' => 'جولة فيديو مستنية الرد',
                'note' => 'طلبة عاوزين يشوفوا الشقة من بلدهم',
                'icon' => 'fa-video',
                'url' => route('manage.extra.index'),
            ],
            [
                'key' => 'commissions',
                'count' => (clone $dueCommissions)->count(),
                'amount' => (float) (clone $dueCommissions)->sum('commission_amount'),
                'label' => 'عمولة مستحقة لسه ما اتحصلتش',
                'note' => 'شغلانات تمت وعمولتها عند مقدم الخدمة',
                'icon' => 'fa-hand-holding-usd',
                'url' => route('dashboard.service-requests.index'),
            ],
            [
                'key' => 'ads',
                'count' => Advertisement::live()
                    ->whereDate('ends_on', '<=', today()->addDays(7))
                    ->count(),
                'label' => 'إعلان شغال هيخلص في أسبوع',
                'note' => 'كلّم المعلن لو عاوز يجدّد قبل ما يقف',
                'icon' => 'fa-bullhorn',
                'url' => route('dashboard.ads.index'),
            ],
            [
                'key' => 'contacts',
                'count' => Contact::where('status', 'pending')->count(),
                'label' => 'رسالة تواصل بانتظار الرد',
                'note' => 'جت من صفحة التواصل ولسه ما اتردش عليها',
                'icon' => 'fa-envelope',
                'url' => route('contact'),
            ],
            [
                'key' => 'beds',
                'count' => VacantBed::awaitingReview()->count(),
                'label' => 'سرير فاضي مستني مراجعة',
                'note' => 'ظاهر للطلبة خلاص، بص عليه وعلّم إنه اتراجع',
                'icon' => 'fa-bed',
                'url' => route('dashboard.reports.index').'#beds-review',
            ],
            [
                'key' => 'reviews',
                'count' => PropertyReview::awaitingReview()->count(),
                'label' => 'تقييم جديد مستني مراجعة',
                'note' => 'ظاهر للطلبة خلاص، بص عليه وعلّم إنه اتراجع',
                'icon' => 'fa-star',
                'url' => route('dashboard.reports.index').'#reviews-review',
            ],
        ];

        return array_values(array_filter($tasks, fn ($task) => $task['count'] > 0));
    }

    public function properties()
    {
        $properties = Property::with(['images', 'owner'])->latest()->get();
        return view('Dashboard.property.properties', compact('properties'));
    }

    public function createProperty()
    {
        $owners = Owner::all();
        return view('Dashboard.property.createproperty', compact('owners'));
    }

    public function storeProperty(Request $request)
    {
        $validated = $request->validate($this->propertyRules(creating: true, withOwner: true));

        $property = Property::create($this->propertyData($validated));
        $this->storePropertyImages($request, $property);

        return redirect()->route('properties')
            ->with('success', 'تم إضافة العقار والصور بنجاح!');
    }

    public function editProperty($id)
    {
        $property = Property::with('images')->findOrFail($id);
        $owners = Owner::all();
        return view('Dashboard.property.editProperty', compact('property', 'owners'));
    }

    public function updateProperty(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $validated = $request->validate($this->propertyRules(creating: false, withOwner: true));

        // تعديل العنوان ما بينقلش مجلدات صور، المسارات المسجلة بتفضل زي ما هي
        $property->update($this->propertyData($validated));
        $this->deleteSelectedImages($request, $property);
        $this->storePropertyImages($request, $property);

        return redirect()->route('properties')
            ->with('success', 'تم تحديث العقار بنجاح!');
    }

    public function destroyProperty($id)
    {
        $property = Property::with('images')->findOrFail($id);

        $this->deleteAllPropertyImages($property);
        $property->delete();

        return redirect()->route('properties')
            ->with('success', 'تم حذف العقار بنجاح!');
    }

    public function deleteImage($id)
    {
        $image = PropertyImage::findOrFail($id);
        $property_id = $image->property_id;

        Storage::disk('public_disk')->delete($image->image_path);
        $image->delete();

        return redirect()->route('dashboard.properties.edit', $property_id)
            ->with('success', 'تم حذف الصورة بنجاح');
    }
}
