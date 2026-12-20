<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = Owner::with('user')->withCount('properties')->get();
        return view('Dashboard.owners.index', compact('owners'));
    }

    public function create()
    {
        $ownerUsers = $this->ownerUsers();
        return view('Dashboard.owners.create', compact('ownerUsers'));
    }

    public function store(Request $request)
    {
        Owner::create($request->validate($this->rules()));

        return redirect()->route('owners.index')->with('success', 'تم إضافة المالك بنجاح');
    }

    public function show($id)
    {
        $owner = Owner::with(['properties', 'user'])->withCount('properties')->findOrFail($id);
        return view('Dashboard.owners.show', compact('owner'));
    }

    public function edit($id)
    {
        $owner = Owner::findOrFail($id);
        $ownerUsers = $this->ownerUsers($owner);
        return view('Dashboard.owners.edit', compact('owner', 'ownerUsers'));
    }

    public function update(Request $request, $id)
    {
        $owner = Owner::findOrFail($id);
        $owner->update($request->validate($this->rules($owner)));

        return redirect()->route('owners.index')->with('success', 'تم تعديل المالك بنجاح');
    }

    public function destroy($id)
    {
        Owner::findOrFail($id)->delete();

        return redirect()->route('owners.index')->with('success', 'تم حذف المالك بنجاح');
    }

    protected function rules(?Owner $owner = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            // الحساب المربوط لازم يبقى دوره مالك ومش مربوط بمالك تاني
            'user_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'owner'),
                Rule::unique('owners', 'user_id')->ignore($owner?->id),
            ],
        ];
    }

    /**
     * حسابات الملاك اللي ينفع تتربط: غير المربوطة،
     * زائد الحساب المربوط الحالي في التعديل عشان يفضل ظاهر في القائمة.
     */
    protected function ownerUsers(?Owner $owner = null)
    {
        return User::where('role', 'owner')
            ->where(function ($query) use ($owner) {
                $query->doesntHave('owner');

                if ($owner?->user_id) {
                    $query->orWhere('id', $owner->user_id);
                }
            })
            ->orderBy('name')
            ->get();
    }
}
