<?php

namespace App\Exports;

use App\Exports\StyledHeadings;
use App\Models\CourseUnit;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;

class SingleUnitSessionSheet implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    use StyledHeadings;

    public function __construct(
        private CourseUnit $unit,
        private \Illuminate\Support\Collection $sessions
    ) {}

    public function title(): string
    {
        // Sheet names max 31 chars, no special chars
        return substr(preg_replace('/[^a-zA-Z0-9 ]/', '', $this->unit->code . ' ' . $this->unit->name), 0, 31);
    }

    public function headings(): array
    {
        return ['Date', 'Slot', 'Mode', 'Venue', 'Lecturer', 'Coordinator', 'Week', 'Topic', 'Status', 'Duration (hrs)', 'Retroactive'];
    }

    public function collection(): \Illuminate\Support\Collection { return $this->sessions; }

    public function map($session): array
    {
        return [
            $session->date->format('d/m/Y'),
            ucfirst($session->session_slot),
            ucfirst($session->mode),
            $session->venue ?? '—',
            $session->lecturer->name,
            $session->coordinator->name,
            $session->week_number ?? '—',
            $session->topic ?? '—',
            ucfirst($session->status),
            $session->duration_hours ?: '—',
            $session->is_retroactive ? 'Yes' : 'No',
        ];
    }
}

