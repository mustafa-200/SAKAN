<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyReview;
use Illuminate\Http\Request;

class PropertyReviewController extends Controller
{
    public function store(Request $request, Property $property)
    {
        abort_if($property->isHidden(), 404);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ], [], ['rating' => 'التقييم', 'comment' => 'التعليق']);

        $existing = PropertyReview::where('user_id', $request->user()->id)
            ->where('property_id', $property->id)
            ->first();

        // التقييم المخفي بقرار الإدارة ما بيرجعش بتعديل صاحبه
        if ($existing?->isHidden()) {
            return back()->with('error', 'تقييمك على السكن ده مخفي بقرار الإدارة. لو شايف إن ده غلط، كلّم إدارة سكني من صفحة التواصل.');
        }

        // تقييم واحد لكل طالب: التاني بيعدّل الأول.
        // بيظهر على طول، وبيستنى مراجعة الأدمن بعدين، والتعديل
        // بيرجّعه قائمة المراجعة تاني.
        PropertyReview::updateOrCreate(
            ['user_id' => $request->user()->id, 'property_id' => $property->id],
            $validated + ['reviewed_at' => null],
        );

        return back()->with('success', 'شكرًا، تقييمك اتحفظ وهيساعد طلبة غيرك.');
    }

    public function destroy(Request $request, PropertyReview $review)
    {
        // صاحب التقييم، أو الأدمن لو فيه إساءة
        abort_unless($review->user_id === $request->user()->id || $request->user()->role === 'admin', 403);

        $review->delete();

        return back()->with('success', 'التقييم اتشال.');
    }
}
