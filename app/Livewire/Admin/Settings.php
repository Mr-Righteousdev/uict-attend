<?php

namespace App\Livewire\Admin;

use App\Models\AcademicYear;
use App\Models\Semester;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithFileUploads;

class Settings extends Component
{
    use WithFileUploads;

    // ── Institute details ─────────────────────────────────────────
    public string $institute_name  = '';
    public string $institute_email = '';
    public string $institute_phone = '';
    public string $institute_address = '';
    public $logo; // file upload

    // ── Academic settings ─────────────────────────────────────────
    public ?int $active_academic_year_id = null;
    public ?int $active_semester_id      = null;
    public array $availableSemesters     = [];

    // ── Attendance defaults ───────────────────────────────────────
    public int    $default_threshold     = 75;
    public string $late_counts_as        = 'present'; // 'present' | 'absent'

    public function mount(): void
    {
        // Load from config/settings (we'll use cache-backed settings)
        $this->institute_name    = $this->setting('institute_name', 'Uganda Institute of Information and Communications Technology (UICT)');
        $this->institute_email   = $this->setting('institute_email', 'info@uict.ac.ug');
        $this->institute_phone   = $this->setting('institute_phone', '+256 762 944 036');
        $this->institute_address = $this->setting('institute_address', 'Plot 9-21 Port Bell Road, Nakawa');
        $this->default_threshold = (int) $this->setting('default_threshold', 75);
        $this->late_counts_as    = $this->setting('late_counts_as', 'present');

        // Load active academic year/semester
        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeSem  = Semester::where('is_active', true)->first();

        $this->active_academic_year_id = $activeYear?->id;
        $this->active_semester_id      = $activeSem?->id;

        if ($activeYear) {
            $this->availableSemesters = Semester::where('academic_year_id', $activeYear->id)
                ->orderBy('name')->get(['id', 'name'])->toArray();
        }
    }

    public function updatedActiveAcademicYearId(): void
    {
        $this->active_semester_id = null;
        $this->availableSemesters = $this->active_academic_year_id
            ? Semester::where('academic_year_id', $this->active_academic_year_id)
                ->orderBy('name')->get(['id', 'name'])->toArray()
            : [];
    }

    // ── Save institute details ─────────────────────────────────────

    public function saveInstituteDetails(): void
    {
        $this->validate([
            'institute_name'    => 'required|string|max:200',
            'institute_email'   => 'required|email',
            'institute_phone'   => 'nullable|string|max:50',
            'institute_address' => 'nullable|string|max:300',
        ]);

        $this->putSetting('institute_name',    $this->institute_name);
        $this->putSetting('institute_email',   $this->institute_email);
        $this->putSetting('institute_phone',   $this->institute_phone);
        $this->putSetting('institute_address', $this->institute_address);

        Notification::make()->title('Institute details saved.')->success()->send();
    }

    // ── Save logo ─────────────────────────────────────────────────

    public function saveLogo(): void
    {
        $this->validate([
            'logo' => 'required|image|max:2048',
        ]);

        $path = $this->logo->storeAs('public/settings', 'logo.' . $this->logo->getClientOriginalExtension());
        $this->putSetting('logo_path', $path);
        $this->logo = null;

        Notification::make()->title('Logo uploaded successfully.')->success()->send();
    }

    // ── Save active semester ──────────────────────────────────────

    public function saveActiveSemester(): void
    {
        $this->validate([
            'active_academic_year_id' => 'required|exists:academic_years,id',
            'active_semester_id'      => 'required|exists:semesters,id',
        ]);

        // Deactivate all years and semesters first
        AcademicYear::query()->update(['is_active' => false]);
        Semester::query()->update(['is_active' => false]);

        // Activate selected
        AcademicYear::where('id', $this->active_academic_year_id)->update(['is_active' => true]);
        Semester::where('id', $this->active_semester_id)->update(['is_active' => true]);

        Notification::make()
            ->title('Active semester updated.')
            ->body('All new sessions and reports will default to the selected semester.')
            ->success()
            ->send();
    }

    // ── Save attendance defaults ──────────────────────────────────

    public function saveAttendanceDefaults(): void
    {
        $this->validate([
            'default_threshold' => 'required|integer|min:1|max:100',
            'late_counts_as'    => 'required|in:present,absent',
        ]);

        $this->putSetting('default_threshold', $this->default_threshold);
        $this->putSetting('late_counts_as',    $this->late_counts_as);

        Notification::make()->title('Attendance defaults saved.')->success()->send();
    }

    // ── Clear application cache ───────────────────────────────────

    public function clearCache(): void
    {
        Cache::flush();
        Artisan::call('view:clear');
        Artisan::call('config:clear');

        Notification::make()->title('Cache cleared.')->success()->send();
    }

    // ── Settings helpers ──────────────────────────────────────────
    // We use the DB-backed cache as a simple key-value settings store.
    // No extra package needed — just cache with a very long TTL.

    private function setting(string $key, mixed $default = null): mixed
    {
        return Cache::get("setting:{$key}", $default);
    }

    private function putSetting(string $key, mixed $value): void
    {
        Cache::put("setting:{$key}", $value, now()->addYears(10));
    }

    // ── Render ────────────────────────────────────────────────────

    public function render()
    {
        $academicYears  = AcademicYear::orderByDesc('start_date')->get();
        $currentLogoUrl = null;

        $logoPath = $this->setting('logo_path');
        if ($logoPath) {
            $currentLogoUrl = asset('storage/' . str_replace('public/', '', $logoPath));
        }

        return view('livewire.admin.settings', compact('academicYears', 'currentLogoUrl'))
            
            ->title('System Settings');
    }
}
