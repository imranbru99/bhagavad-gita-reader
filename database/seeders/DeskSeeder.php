<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\GitaPage::query()->updateOrCreate(
            ['verse_ref' => 'Chapter and verse 1'],
            [
                'verse_ref' => 'Chapter and verse 1',
                'read_on' => '2026-12-02',
                'commentary' => 'Commentary 1',
                'kept_line' => 'Line to keep 1',
                'language' => 'sanskrit',
                'taught' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\GitaPage::query()->updateOrCreate(
            ['verse_ref' => 'Chapter and verse 2'],
            [
                'verse_ref' => 'Chapter and verse 2',
                'read_on' => '2026-12-03',
                'commentary' => 'Commentary 2',
                'kept_line' => 'Line to keep 2',
                'language' => 'hindi',
                'taught' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\GitaPage::query()->updateOrCreate(
            ['verse_ref' => 'Chapter and verse 3'],
            [
                'verse_ref' => 'Chapter and verse 3',
                'read_on' => '2026-12-04',
                'commentary' => 'Commentary 3',
                'kept_line' => 'Line to keep 3',
                'language' => 'english',
                'taught' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Gitapage Temple',
                'reach' => 'desk1@bhagavad-gita-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Gitapage Temple',
                'reach' => 'desk2@bhagavad-gita-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Gitapage Temple',
                'reach' => 'desk3@bhagavad-gita-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
