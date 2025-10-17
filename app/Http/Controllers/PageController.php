<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * หน้าเกี่ยวกับเรา
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * หน้าติดต่อเรา
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * ส่งฟอร์มติดต่อ
     */
    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        // TODO: ส่งอีเมล หรือบันทึกลงฐานข้อมูล
        // Mail::to('admin@smartschool.com')->send(new ContactMessage($validated));

        return redirect()
            ->route('contact')
            ->with('success', 'ส่งข้อความเรียบร้อยแล้ว เราจะติดต่อกลับโดยเร็ว');
    }
}