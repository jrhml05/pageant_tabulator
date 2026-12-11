<?php

namespace Database\Seeders;

use App\Models\Candidate;
use Illuminate\Database\Seeder;

class CandidateSeeder extends Seeder
{
    /** Candidates per division, numbered 1 to 14 alike in Mr. and Ms. */
    private const COUNT = 14;

    /**
     * Each college sends one Mr. and one Ms. candidate with the same number. Rehearsal list of
     * UEP Catarman's colleges; Nos. 12 to 14 have none yet. Edit it, or the Candidates page,
     * once the entries are final.
     */
    private const COLLEGES = [
        1 => 'College of Agriculture, Fisheries and Natural Resources',
        2 => 'College of Arts and Communication',
        3 => 'College of Business Administration',
        4 => 'College of Criminal Justice',
        5 => 'College of Education',
        6 => 'College of Engineering',
        7 => 'College of Law',
        8 => 'College of Medicine',
        9 => 'College of Nursing and Allied Health Sciences',
        10 => 'College of Science',
        11 => 'College of Veterinary Medicine',
    ];

    public function run(): void
    {
        foreach (array_keys(config('pageant.divisions')) as $division) {
            foreach (range(1, self::COUNT) as $number) {
                Candidate::updateOrCreate(['division' => $division, 'number' => $number], ['college' => self::COLLEGES[$number] ?? null]);
            }
        }
    }
}
