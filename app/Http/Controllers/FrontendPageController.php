<?php

namespace App\Http\Controllers;

use App\Modules\Admissions\Models\AdmissionProgram;
use App\Modules\Cms\Models\CmsGalleryItem;
use App\Modules\Cms\Models\CmsNotice;
use App\Modules\Cms\Models\CmsPage;
use App\Modules\Cms\Models\CmsStaffMember;
use App\Modules\Cms\Support\Sanitizer;
use Illuminate\Support\Facades\Storage;

class FrontendPageController extends Controller
{
    /** Shows a CMS-edited page when one is published for this slug, otherwise the built-in text. */
    private function pageOr(string $slug, string $fallbackView)
    {
        $page = CmsPage::published()->where('slug', $slug)->first();

        return $page
            ? view('frontend.pages.cms_page', ['page' => $page, 'body' => Sanitizer::html($page->body)])
            : view($fallbackView);
    }

    public function about() { return $this->pageOr('about', 'frontend.pages.about'); }
    public function messageChairman() { return $this->pageOr('message-chairman', 'frontend.pages.message_chairman'); }
    public function messageChiefCoordinator() { return $this->pageOr('message-chief-coordinator', 'frontend.pages.message_chief_coordinator'); }
    public function messagePrincipal() { return $this->pageOr('message-principal', 'frontend.pages.message_principal'); }

    public function governingBody()
    {
        return view('frontend.pages.governing_body', [
            'members' => CmsStaffMember::published('GOVERNING_BODY')->get(),
        ]);
    }

    /** Profiles from config/faculty.php (teachers with introduction videos for now). */
    private function people(string $group)
    {
        return collect(config('faculty.members', []))->where('group', $group)->values();
    }

    public function teacherInfo()
    {
        return view('frontend.pages.teacher_info', ['people' => $this->people('teacher')]);
    }

    public function staffInfo()
    {
        return view('frontend.pages.staff_info', ['people' => $this->people('staff')]);
    }

    public function teacherProfile(string $slug)
    {
        return $this->profile('teacher', $slug);
    }

    public function staffProfile(string $slug)
    {
        return $this->profile('staff', $slug);
    }

    private function profile(string $group, string $slug)
    {
        $people = $this->people($group);
        $person = $people->firstWhere('slug', $slug);
        abort_unless($person, 404);

        return view('frontend.pages.person_profile', [
            'person' => $person,
            'group' => $group,
            'others' => $people->reject(fn ($p) => $p['slug'] === $slug)->values(),
        ]);
    }

    public function noticeBoard()
    {
        return view('frontend.pages.notice_board', [
            'notices' => CmsNotice::live()->get(),
        ]);
    }

    /** Download a live notice's attachment under its original file name. */
    public function noticeDownload(string $id)
    {
        $notice = CmsNotice::live()->whereKey($id)->whereNotNull('attachment_path')->firstOrFail();
        $disk = Storage::disk(CmsNotice::ATTACHMENT_DISK);
        abort_unless($disk->exists($notice->attachment_path), 404);

        return $disk->download($notice->attachment_path, $notice->attachment_name ?: basename($notice->attachment_path), [
            'Content-Type' => $notice->attachment_mime ?: 'application/octet-stream',
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function gallery()
    {
        return view('frontend.pages.gallery', [
            'items' => CmsGalleryItem::published()->get(),
        ]);
    }

    public function chairmanProfile() { return view('frontend.pages.chairman_profile'); }
    public function academicCalendar() { return view('frontend.pages.academic_calendar'); }
    public function classRoutine() { return view('frontend.pages.class_routine'); }
    public function research() { return view('frontend.pages.research'); }
    public function admission() { return $this->pageOr('admission', 'frontend.pages.admission'); }

    public function programs()
    {
        return view('frontend.pages.programs', [
            'programs' => AdmissionProgram::with(['academicClass', 'academicGroup'])->active()->orderBy('created_at')->get(),
        ]);
    }
    public function contact() { return view('frontend.pages.contact'); }
}
