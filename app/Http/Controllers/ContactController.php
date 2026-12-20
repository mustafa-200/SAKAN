<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $messages = Contact::all(); // أو Contact::paginate(10) للـ pagination
        return view('Dashboard.contact', compact('messages'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,replied',
        ]);

        $message = Contact::findOrFail($id);
        $message->status = $request->status;
        $message->save();

        return redirect()->route('contact')->with('success', 'تم تحديث حالة الرسالة بنجاح.');
    }

    public function destroy($id)
    {
        $message = Contact::findOrFail($id);
        $message->delete();

        return redirect()->route('contact')->with('success', 'تم حذف الرسالة بنجاح.');
    }
}
