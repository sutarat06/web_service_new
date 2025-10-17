<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // ข้อมูลสถิติโรงเรียน
        $stats = [
            'students' => 2547,
            'teachers' => 156,
            'courses' => 89,
            'achievements' => 342
        ];
        
        $recent_news = [
            ['title' => 'ประกาศผลสอบปลายภาค', 'date' => '2024-01-15'],
            ['title' => 'กิจกรรมวันกีฬาสี', 'date' => '2024-01-20'],
            ['title' => 'รับสมัครนักเรียนใหม่', 'date' => '2024-02-01']
        ];
        
        return view('home', compact('stats', 'recent_news'));
    }
    
    /**
     * Show about page
     */
    public function about()
    {
        $school_info = [
            'name' => 'โรงเรียนสาธิตมหาวิทยาลัย',
            'established' => '2520',
            'students_total' => 2547,
            'teachers_total' => 156
        ];
        
        return view('about', compact('school_info'));
    }
}