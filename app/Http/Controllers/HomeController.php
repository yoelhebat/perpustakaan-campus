<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $siteSettings = Setting::allMap();

        $missions = array_values(array_filter(
            array_map('trim', explode("\n", $siteSettings['mission_items'] ?? ''))
        ));

        $news = News::query()
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $announcements = Announcement::query()
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $studyPrograms = StudyProgram::query()
            ->orderBy('name')
            ->get();

        $facilities = Facility::query()
            ->orderBy('id')
            ->get();

        return view('home', [
            'siteSettings' => $siteSettings,
            'missions' => $missions,
            'news' => $news,
            'announcements' => $announcements,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
        ]);
    }
}
