<?php
// app/Http/Controllers/AnnouncementController.php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Teacher;
use App\Models\Group;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * แสดงรายการข่าวสารทั้งหมด
     */
    public function index(Request $request)
    {
        $query = Announcement::with(['creator', 'group']);

        // กรองตามประเภท
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // กรองตามกลุ่มเป้าหมาย
        if ($request->has('target_audience')) {
            $query->where('target_audience', $request->target_audience);
        }

        // แสดงเฉพาะข่าวที่ยังใช้งานได้
        if ($request->input('show_active', true)) {
            $query->active();
        }

        // เรียงลำดับ: ข่าวปักหมุดก่อน
        $announcements = $query
            ->orderBy('is_pinned', 'desc')
            ->orderBy('publish_date', 'desc')
            ->paginate(20);

        return view('announcements.index', compact('announcements'));
    }

    /**
     * แสดงฟอร์มสร้างข่าวสาร
     */
    public function create()
    {
        $teachers = Teacher::orderBy('first_name')->get();
        $groups = Group::all();

        $types = [
            'general' => 'ทั่วไป',
            'urgent' => 'ด่วน',
            'event' => 'กิจกรรม',
            'exam' => 'การสอบ',
            'holiday' => 'วันหยุด'
        ];

        $audiences = [
            'all' => 'ทุกคน',
            'students' => 'นักเรียน',
            'teachers' => 'อาจารย์',
            'specific_group' => 'กลุ่มเฉพาะ'
        ];

        return view('announcements.create', compact('teachers', 'groups', 'types', 'audiences'));
    }

    /**
     * บันทึกข่าวสารใหม่
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:general,urgent,event,exam,holiday',
            'target_audience' => 'required|in:all,students,teachers,specific_group',
            'group_id' => 'nullable|exists:groups,id',
            'created_by' => 'required|exists:teachers,id',
            'publish_date' => 'required|date',
            'expire_date' => 'nullable|date|after:publish_date',
            'is_pinned' => 'boolean'
        ]);

        // ถ้าเลือก specific_group ต้องมี group_id
        if ($validated['target_audience'] === 'specific_group' && !$validated['group_id']) {
            return back()->with('error', 'กรุณาเลือกกลุ่มเป้าหมาย');
        }

        $validated['is_pinned'] = $request->has('is_pinned');

        $announcement = Announcement::create($validated);

        return redirect()
            ->route('announcements.index')
            ->with('success', 'สร้างข่าวสารสำเร็จ');
    }

    /**
     * แสดงรายละเอียดข่าวสาร
     */
    public function show(Announcement $announcement)
    {
        $announcement->load(['creator', 'group']);
        return view('announcements.show', compact('announcement'));
    }

    /**
     * แสดงฟอร์มแก้ไขข่าวสาร
     */
    public function edit(Announcement $announcement)
    {
        $teachers = Teacher::orderBy('first_name')->get();
        $groups = Group::all();

        $types = [
            'general' => 'ทั่วไป',
            'urgent' => 'ด่วน',
            'event' => 'กิจกรรม',
            'exam' => 'การสอบ',
            'holiday' => 'วันหยุด'
        ];

        $audiences = [
            'all' => 'ทุกคน',
            'students' => 'นักเรียน',
            'teachers' => 'อาจารย์',
            'specific_group' => 'กลุ่มเฉพาะ'
        ];

        return view('announcements.edit', compact('announcement', 'teachers', 'groups', 'types', 'audiences'));
    }

    /**
     * อัปเดตข่าวสาร
     */
    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:general,urgent,event,exam,holiday',
            'target_audience' => 'required|in:all,students,teachers,specific_group',
            'group_id' => 'nullable|exists:groups,id',
            'publish_date' => 'required|date',
            'expire_date' => 'nullable|date|after:publish_date',
            'is_pinned' => 'boolean'
        ]);

        $validated['is_pinned'] = $request->has('is_pinned');

        $announcement->update($validated);

        return redirect()
            ->route('announcements.index')
            ->with('success', 'อัปเดตข่าวสารสำเร็จ');
    }

    /**
     * ลบข่าวสาร
     */
    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()
            ->route('announcements.index')
            ->with('success', 'ลบข่าวสารสำเร็จ');
    }

    /**
     * ปักหมุดข่าวสาร
     */
    public function pin(Announcement $announcement)
    {
        $announcement->update(['is_pinned' => true]);

        return back()->with('success', 'ปักหมุดข่าวสารสำเร็จ');
    }

    /**
     * ยกเลิกปักหมุดข่าวสาร
     */
    public function unpin(Announcement $announcement)
    {
        $announcement->update(['is_pinned' => false]);

        return back()->with('success', 'ยกเลิกปักหมุดข่าวสารสำเร็จ');
    }

    /**
     * แสดงข่าวสารตามประเภท
     */
    public function byType($type)
    {
        $announcements = Announcement::where('type', $type)
            ->active()
            ->with(['creator', 'group'])
            ->orderBy('is_pinned', 'desc')
            ->orderBy('publish_date', 'desc')
            ->paginate(20);

        $typeNames = [
            'general' => 'ทั่วไป',
            'urgent' => 'ด่วน',
            'event' => 'กิจกรรม',
            'exam' => 'การสอบ',
            'holiday' => 'วันหยุด'
        ];

        $typeName = $typeNames[$type] ?? $type;

        return view('announcements.by-type', compact('announcements', 'type', 'typeName'));
    }
}