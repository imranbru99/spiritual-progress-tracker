<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\PathWeek::query()->updateOrCreate(
            ['week_label' => 'Week 1'],
            [
                'week_label' => 'Week 1',
                'week_of' => '2026-12-02',
                'tradition' => 'Tradition 1',
                'minutes' => 3,
                'obstacle' => 'Obstacle 1',
                'kept' => true,
                'review' => 'Notes for review on record 1.'
            ]
        );
        \App\Models\PathWeek::query()->updateOrCreate(
            ['week_label' => 'Week 2'],
            [
                'week_label' => 'Week 2',
                'week_of' => '2026-12-03',
                'tradition' => 'Tradition 2',
                'minutes' => 7,
                'obstacle' => 'Obstacle 2',
                'kept' => false,
                'review' => 'Notes for review on record 2.'
            ]
        );
        \App\Models\PathWeek::query()->updateOrCreate(
            ['week_label' => 'Week 3'],
            [
                'week_label' => 'Week 3',
                'week_of' => '2026-12-04',
                'tradition' => 'Tradition 3',
                'minutes' => 11,
                'obstacle' => 'Obstacle 3',
                'kept' => true,
                'review' => 'Notes for review on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Pathmark Community',
                'reach' => 'desk1@spiritual-progress-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'guide',
                'place_name' => 'Pathmark Community',
                'reach' => 'desk2@spiritual-progress-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'host',
                'place_name' => 'Pathmark Community',
                'reach' => 'desk3@spiritual-progress-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
    }
}
