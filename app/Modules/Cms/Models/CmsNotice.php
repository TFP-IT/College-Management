<?php

namespace App\Modules\Cms\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CmsNotice extends Model
{
    use HasUuids;

    protected $table = 'cms_notices';

    /** Attachments live on this (private) disk and are only served through the download route. */
    public const ATTACHMENT_DISK = 'local';
    public const ATTACHMENT_DIR = 'cms/notices';
    public const ATTACHMENT_MIMES = 'pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp';
    public const ATTACHMENT_MAX_KB = 20480;

    protected $fillable = [
        'title', 'body', 'publish_on', 'expires_on', 'is_published', 'created_by',
        'attachment_path', 'attachment_name', 'attachment_mime', 'attachment_size',
    ];

    protected $casts = [
        'publish_on' => 'date',
        'expires_on' => 'date',
        'is_published' => 'boolean',
        'attachment_size' => 'integer',
    ];

    /** Published, and inside the optional publish/expiry window. */
    public function scopeLive(Builder $q): Builder
    {
        $today = now()->toDateString();

        return $q->where('is_published', true)
            ->where(fn ($w) => $w->whereNull('publish_on')->orWhere('publish_on', '<=', $today))
            ->where(fn ($w) => $w->whereNull('expires_on')->orWhere('expires_on', '>=', $today))
            ->orderByDesc('publish_on')
            ->orderByDesc('created_at');
    }

    public function hasAttachment(): bool
    {
        return !empty($this->attachment_path);
    }

    public function attachmentExtension(): string
    {
        return Str::lower(pathinfo((string) ($this->attachment_name ?: $this->attachment_path), PATHINFO_EXTENSION));
    }

    /** pdf | word | sheet | slides | image | file: drives the icon and colour on the notice board. */
    public function attachmentKind(): string
    {
        return match ($this->attachmentExtension()) {
            'pdf' => 'pdf',
            'doc', 'docx' => 'word',
            'xls', 'xlsx' => 'sheet',
            'ppt', 'pptx' => 'slides',
            'jpg', 'jpeg', 'png', 'webp' => 'image',
            default => 'file',
        };
    }

    public function attachmentSizeLabel(): ?string
    {
        $b = (int) $this->attachment_size;
        if ($b <= 0) return null;
        if ($b < 1024 * 1024) return max(1, round($b / 1024)) . ' KB';

        return number_format($b / 1024 / 1024, 1) . ' MB';
    }

    public function attachmentUrl(): ?string
    {
        return $this->hasAttachment() ? route('frontend.notice_download', $this->id) : null;
    }
}
