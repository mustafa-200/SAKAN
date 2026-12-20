<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * صورة المستخدم: صاحب الحساب بس، ومفيش رقم مستخدم في الرابط أصلًا
     * فمحدش يقدر يغيّر صورة غيره.
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048',
                'dimensions:min_width=80,min_height=80,max_width=6000,max_height=6000'],
        ], [
            'avatar.required' => 'اختار صورة الأول.',
            'avatar.image' => 'الملف ده مش صورة.',
            'avatar.mimes' => 'الصورة تكون JPG أو PNG أو WebP بس.',
            'avatar.max' => 'الصورة كبيرة، الحد الأقصى 2 ميجا.',
            'avatar.dimensions' => 'أبعاد الصورة مش مناسبة، جرّب صورة أوضح.',
        ]);

        $user = $request->user();
        $old = $user->avatar_path;
        $path = $this->storeAvatar($request->file('avatar'));

        $user->forceFill(['avatar_path' => $path])->save();

        // القديمة تتمسح بعد ما الجديدة تتحفظ، عشان لو حاجة وقعت ما يضيعش الاتنين
        if ($old && $old !== $path) {
            Storage::disk('public')->delete($old);
        }

        return Redirect::route('profile.edit')->with('status', 'avatar-updated');
    }

    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
            $user->forceFill(['avatar_path' => null])->save();
        }

        return Redirect::route('profile.edit')->with('status', 'avatar-removed');
    }

    /**
     * يحفظ الصورة باسم عشوائي، ويقصها مربع من النص ويصغرها 400x400 لو
     * مكتبة GD موجودة (موجودة في XAMPP). إعادة الحفظ بتشيل بيانات الكاميرا
     * والموقع من الصورة كمان. لو GD مش موجودة، الصورة الأصلية المتحقق منها
     * بتتحفظ بنفس الاسم العشوائي.
     */
    private function storeAvatar($file): string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return $file->storeAs('avatars', Str::random(40).'.'.$file->extension(), 'public');
        }

        $source = match ($file->getMimeType()) {
            'image/png' => @imagecreatefrompng($file->getRealPath()),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file->getRealPath()) : false,
            default => @imagecreatefromjpeg($file->getRealPath()),
        };

        if (! $source) {
            return $file->storeAs('avatars', Str::random(40).'.'.$file->extension(), 'public');
        }

        // صور الموبايل أحيانًا متخزنة مقلوبة واتجاهها مكتوب في بياناتها
        if ($file->getMimeType() === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($file->getRealPath());
            $angle = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 0] ?? 0;
            if ($angle !== 0) {
                $source = imagerotate($source, $angle, 0);
            }
        }

        $side = min(imagesx($source), imagesy($source));
        $x = intdiv(imagesx($source) - $side, 2);
        $y = intdiv(imagesy($source) - $side, 2);
        $size = min(400, $side);

        $square = imagecreatetruecolor($size, $size);
        imagefill($square, 0, 0, imagecolorallocate($square, 255, 255, 255));
        imagecopyresampled($square, $source, 0, 0, $x, $y, $size, $size, $side, $side);

        $path = 'avatars/'.Str::random(40).'.jpg';
        Storage::disk('public')->makeDirectory('avatars');
        imagejpeg($square, Storage::disk('public')->path($path), 85);
        imagedestroy($square);
        imagedestroy($source);

        return $path;
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
