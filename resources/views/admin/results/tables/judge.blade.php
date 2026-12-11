{{--
    One judge's sheet for one segment, in candidate order. Shared by the results page and its PDF ($print).
    A scaled segment (Talent) also shows what the judge's total is worth at its weight in the round.
--}}
@use('App\Scoring\Points')
@php
    $segment = $result['segment'];
    $scaled = $segment->isScaled();
    $weight = Points::plain($segment->weight());
@endphp

<table class="{{ $print ? 'sheet' : 'data-table data-table-ranked' }}">
    <thead>
        <tr>
            <th scope="col">Candidate</th>
            @foreach ($segment->criteria as $criterion)
                <th scope="col">{{ $criterion['label'] }}<span class="sub">of {{ Points::plain($criterion['max']) }}</span></th>
            @endforeach
            <th scope="col">Total<span class="sub">of {{ Points::plain($segment->maxPoints()) }}</span></th>
            @if ($scaled)
                <th scope="col">{{ $segment->roundLabel() }} ({{ $weight }}%)<span class="sub">of {{ $weight }}</span></th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse ($result['rows'] as $row)
            <tr>
                <th scope="row">No. {{ $row['candidate']->number }}@if ($print && $row['candidate']->college)<span class="sub">{{ $row['candidate']->college }}</span>@endif</th>
                @foreach (array_keys($segment->criteria) as $criterion)
                    <td>@include('admin.results.tables.value', ['value' => $row['points'][$judge->id][$criterion]])</td>
                @endforeach
                <td class="strong">@include('admin.results.tables.value', ['value' => $row['totals'][$judge->id]])</td>
                @if ($scaled)
                    <td>@include('admin.results.tables.value', ['value' => $segment->weighted($row['totals'][$judge->id])])</td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="{{ count($segment->criteria) + ($scaled ? 3 : 2) }}" class="{{ $print ? 'empty' : 'data-table-empty' }}">
                    {{ $segment->forFinalistsOnly() ? 'No finalists saved yet.' : 'No candidates yet.' }}
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
