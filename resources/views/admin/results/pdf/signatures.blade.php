{{-- Signature lines, five to a row. `$signers` is a list of labels: the judges, then the Tabulator. --}}
<table class="signatures">
    @foreach (array_chunk($signers, 5) as $row)
        <tr>
            @foreach ($row as $signer)
                <td style="width: 20%;"><div class="line">{{ $signer }}</div></td>
            @endforeach
            @for ($i = count($row); $i < 5; $i++)
                <td style="width: 20%;"></td>
            @endfor
        </tr>
    @endforeach
</table>
