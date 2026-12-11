<?php

namespace Database\Seeders;

use App\Models\Candidate;
use Illuminate\Database\Seeder;

class CandidateSeeder extends Seeder
{
    /**
     * Each college sends one Mr. and one Ms. candidate, numbered alike in both divisions. Rehearsal
     * list of UEP Catarman's colleges: edit it, or the Candidates page, once the entries are final.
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
            foreach (self::COLLEGES as $number => $college) {
                Candidate::updateOrCreate(['division' => $division, 'number' => $number], ['college' => $college]);
            }
        }
    }
}
