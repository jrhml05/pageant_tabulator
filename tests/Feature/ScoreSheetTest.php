<?php

namespace Tests\Feature;

use App\Http\Livewire\Judge\ScoreSheet;
use App\Models\Candidate;
use App\Models\OpenSegment;
use App\Models\Score;
use App\Models\ScoreLock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ScoreSheetTest extends TestCase
{
    use RefreshDatabase;

    private User $judge;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        // Talent is a pre-pageant segment, so its sheet belongs to the pre-pageant panel.
        $this->judge = User::where('username', 'prejudge1')->first();
        OpenSegment::create(['segment' => 'talent']);
    }

    public function test_entries_save_as_the_judge_types(): void
    {
        $candidate = Candidate::division('ms')->first();

        $this->sheet()->set("points.c{$candidate->id}.skill", '7.25');

        $this->assertSame('7.25', $this->points($candidate, 'skill'));
    }

    public function test_entries_save_when_the_browser_sends_a_whole_candidate(): void
    {
        // Livewire 4 in the browser batches a candidate's fields into one "points.c{id}" update.
        [$ms, $mr] = [Candidate::division('ms')->first(), Candidate::division('mr')->first()];

        $this->sheet()->set([
            "points.c{$ms->id}" => ['skill' => '7.5', 'performance' => '6.25'],
            "points.c{$mr->id}" => ['skill' => '5', 'performance' => '51'],
        ]);

        $this->assertSame('7.5', $this->points($ms, 'skill'));
        $this->assertSame('6.25', $this->points($ms, 'performance'));
        $this->assertSame('5', $this->points($mr, 'skill'));
        $this->assertNull($this->points($mr, 'performance'));
    }

    public function test_an_out_of_range_entry_is_saved_blank_and_flagged(): void
    {
        $candidate = Candidate::division('mr')->first();

        $this->sheet()
            ->set("points.c{$candidate->id}.skill", '7')
            ->set("points.c{$candidate->id}.skill", '50.5')
            ->assertSee('Enter 0 to 50, up to 2 decimals.');

        $this->assertNull($this->points($candidate, 'skill'));
    }

    public function test_a_closed_segment_refuses_changes(): void
    {
        $candidate = Candidate::division('ms')->first();
        $sheet = $this->sheet();
        OpenSegment::whereKey('talent')->delete();

        $sheet->set("points.c{$candidate->id}.skill", '5')
            ->assertSet("points.c{$candidate->id}.skill", '')
            ->assertSee('The tabulator has closed Talent');

        $this->assertNull($this->points($candidate, 'skill'));
    }

    public function test_a_judge_cannot_score_another_panels_segment(): void
    {
        OpenSegment::create(['segment' => 'swim_wear']);
        $candidate = Candidate::division('ms')->first();

        Livewire::actingAs($this->judge)->test(ScoreSheet::class, ['segment' => 'swim_wear'])
            ->set("points.c{$candidate->id}.beauty", '9');
        Livewire::actingAs(User::where('username', 'judge1')->first())->test(ScoreSheet::class, ['segment' => 'talent'])
            ->set("points.c{$candidate->id}.skill", '9');

        $this->assertSame(0, Score::count());
    }

    public function test_lock_in_needs_every_score_then_blocks_changes(): void
    {
        $sheet = $this->sheet();
        $candidates = Candidate::all();

        $sheet->call('lock')->assertSee('Some scores are missing');
        $this->assertSame(0, ScoreLock::count());

        foreach ($candidates as $candidate) {
            $sheet->set("points.c{$candidate->id}.skill", '7')->set("points.c{$candidate->id}.performance", '6.5');
        }
        $sheet->assertSee('22 of 22 scored')->call('lock');

        $this->assertTrue(ScoreLock::where('segment', 'talent')->where('judge_id', $this->judge->id)->exists());

        $first = $candidates->first();
        $sheet->set("points.c{$first->id}.skill", '1')->assertSee('locked in');
        $this->assertSame('7', $this->points($first, 'skill'));
    }

    public function test_round_one_pairs_ms_and_mr_by_number(): void
    {
        $this->sheet()->assertSeeInOrder(['No. 1', 'Ms. UEP', 'Mr. UEP', 'No. 2']);
    }

    public function test_the_judge_can_show_one_division_and_the_choice_is_remembered(): void
    {
        $this->sheet()
            ->assertSet('viewMode', 'pairs')
            ->call('showView', 'mr')
            ->assertSet('viewMode', 'mr')
            ->assertSee('Showing Mr. UEP candidates only.')
            ->assertSee('Mr. UEP')
            ->assertDontSee('Ms. UEP')
            ->assertSee('aria-pressed="true"', false);

        // A new sheet (the next segment, or a reload) opens in the same view.
        $this->sheet()->assertSet('viewMode', 'mr')->assertDontSee('Ms. UEP');

        $this->sheet()->call('showView', 'pairs')->assertSeeInOrder(['No. 1', 'Ms. UEP', 'Mr. UEP']);
    }

    public function test_an_unknown_view_is_ignored(): void
    {
        $this->sheet()->call('showView', 'everyone')->assertSet('viewMode', 'pairs');
    }

    public function test_judges_see_candidate_numbers_without_colleges(): void
    {
        $this->sheet()->assertSee('No. 1')->assertDontSee('Pateros Technological College');
    }

    public function test_one_division_view_still_saves_and_points_to_the_other_division(): void
    {
        $sheet = $this->sheet()->call('showView', 'mr');

        foreach (Candidate::division('mr')->get() as $candidate) {
            $sheet->set("points.c{$candidate->id}", ['skill' => '6', 'performance' => '6']);
        }

        $sheet->assertSee('11 of 22 scored')
            ->assertSee('Go to Ms. candidates (11 left)')
            ->assertDontSee('Next to score');
        $this->assertSame(22, Score::whereNotNull('points')->count());

        $sheet->call('showView', 'ms')->assertSee('Next to score: Ms. No. 1');
    }

    public function test_round_two_lists_only_finalists(): void
    {
        OpenSegment::create(['segment' => 'final']);
        Candidate::where('division', 'ms')->where('number', 4)->update(['is_finalist' => true]);
        $judge = User::where('username', 'judge1')->first();

        Livewire::actingAs($judge)->test(ScoreSheet::class, ['segment' => 'final'])
            ->assertSee('0 of 1 scored')
            ->assertSee('Intelligence');
    }

    public function test_casual_wear_scores_every_candidate_on_three_criteria(): void
    {
        Candidate::where('division', 'ms')->where('number', 4)->update(['is_finalist' => true]);
        OpenSegment::create(['segment' => 'casual_wear']);
        $judge = User::where('username', 'judge1')->first();
        $candidate = Candidate::division('mr')->first();

        $sheet = Livewire::actingAs($judge)->test(ScoreSheet::class, ['segment' => 'casual_wear'])
            ->assertSee('Special award')
            ->assertSee('0 of 22 scored')
            ->assertSee('Style, creativity &amp; appropriateness of attire', false)
            ->assertSee('Confidence &amp; stage presence', false)
            ->assertSee('Poise, bearing &amp; projection', false)
            ->set("points.c{$candidate->id}", ['attire' => '5', 'confidence' => '4.5', 'poise' => '6'])
            ->assertSee('0 of 22 scored');

        $saved = fn () => Score::where(['segment' => 'casual_wear', 'judge_id' => $judge->id, 'candidate_id' => $candidate->id])
            ->pluck('points', 'criterion')->map(fn ($p) => $p === null ? null : (float) $p)->all();
        // 6 is over the 5-point maximum, so nothing is saved for it.
        $this->assertEquals(['attire' => 5.0, 'confidence' => 4.5], $saved());

        $sheet->set("points.c{$candidate->id}.poise", '5')->assertSee('1 of 22 scored');
        $this->assertEquals(['attire' => 5.0, 'confidence' => 4.5, 'poise' => 5.0], $saved());
    }

    private function sheet()
    {
        return Livewire::actingAs($this->judge)->test(ScoreSheet::class, ['segment' => 'talent']);
    }

    private function points(Candidate $candidate, string $criterion): ?string
    {
        $points = Score::where(['segment' => 'talent', 'candidate_id' => $candidate->id, 'judge_id' => $this->judge->id, 'criterion' => $criterion])->value('points');

        return $points === null ? null : rtrim(rtrim($points, '0'), '.');
    }
}
