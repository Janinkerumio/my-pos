<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $report['title'] }} report</title>
    <style>
        @page { 
            size: A4 landscape; 
            margin: 14mm; 
        }
        * { 
            box-sizing: border-box; 
        }
        body { 
            margin: 0; 
            color: #171717; 
            background: #fff; 
            font: 12px/1.45 Arial, Helvetica, sans-serif; 
        }
        .document { 
            width: 90%; 
            max-width: 100%; 
            margin: 0 auto; 
        }
        .header { 
            padding-bottom: 16px; 
            border-bottom: 2px solid #171717; 
        }
        .store-name { 
            margin: 0; 
            font-size: 23px; 
            line-height: 1.2; 
        }
        .store-address { 
            margin: 5px 0 0; 
            color: #525252; 
            white-space: pre-line; 
        }
        .report-title { 
            margin: 20px 0 3px; 
            font-size: 19px; 
        }
        .report-period { 
            margin: 0; 
            color: #525252; 
        }
        .metadata { 
            display: grid; 
            grid-template-columns: repeat(3, minmax(0, 1fr)); 
            gap: 10px 22px; 
            margin-top: 17px; 
        }
        .metadata-item { 
            min-width: 0; 
        }
        .metadata-label { 
            display: block; 
            margin-bottom: 2px; 
            color: #737373; 
            font-size: 9px; 
            font-weight: 700; 
            letter-spacing: .06em; 
            text-transform: uppercase; 
        }
        .metadata-value { 
            overflow-wrap: anywhere; 
            font-weight: 600; 
        }
        .table-wrap { 
            margin-top: 20px; 
            overflow: visible; 
        }
        .summary { 
            display: grid; 
            grid-template-columns: repeat(6, minmax(0, 1fr)); 
            margin-top: 16px; 
        }
        .summary-item { 
            min-width: 0; 
            border: 1px solid #666666; 
            border-radius: 0; 
        }
        .summary-label { 
            display: block; 
            color: #737373; 
            font-size: 8px; 
            font-weight: 700; 
            letter-spacing: .04em; 
            text-transform: uppercase; 
            border-bottom: 1px solid #525252;
        }
        .summary-item p {
            margin: 5px 4px;
        }
        .summary-value { 
            display: block; 
            margin-top: 4px; 
            font-size: 14px; 
            font-weight: 700; 
            overflow-wrap: anywhere; 
        }
        table { width: 100%; 
            border-collapse: collapse; 
            table-layout: auto; 
        }
        thead { 
            display: table-header-group; 
        }
        tr { 
            break-inside: avoid; 
            page-break-inside: avoid; 
        }
        th { 
            padding: 8px 7px; 
            border-bottom: 1px solid #737373; 
            background: #f3f4f6; 
            text-align: left; 
            font-size: 9px; 
            letter-spacing: .035em; 
            text-transform: uppercase; 
        }
        td { 
            padding: 7px; 
            border-bottom: 1px solid #e5e5e5; 
            vertical-align: top; 
            overflow-wrap: anywhere; 
        }
        tbody tr:nth-child(even) { 
            background: #fafafa; 
        }
        .secondary { 
            display: block; 
            margin-top: 2px; 
            color: #737373; 
            font-size: 10px; 
            white-space: pre-wrap; 
        }
        .empty { 
            padding: 28px 10px; 
            border-bottom: 1px solid #e5e5e5; 
            color: #737373; 
            text-align: center; 
        }
        .footer { 
            display: flex; 
            justify-content: space-between; 
            gap: 12px; 
            margin-top: 12px; 
            color: #737373; 
            font-size: 10px; 
        }
        .actions { 
            display: flex; 
            justify-content: center; 
            gap: 8px; 
            margin: 20px auto; 
        }
        button { 
            padding: 9px 14px; 
            border: 1px solid #a3a3a3; 
            border-radius: 5px; 
            background: white; 
            cursor: pointer; 
        }
        @media print {
            .actions { 
                display: none; 
            }
            .document { 
                max-width: none; 
            }
        }
        @media screen and (max-width: 850px) {
            .summary { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .metadata { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
    </style>
</head>
<body>
    <main class="document">
        <header class="header">
            <h1 class="store-name">{{ $store['name'] }}</h1>
            <p class="store-address">{{ $store['address'] }}</p>
            <h2 class="report-title">{{ $report['title'] }}</h2>
            <p class="report-period">Reporting period: {{ \Illuminate\Support\Carbon::parse($report['from'])->format('M j, Y') }} – {{ \Illuminate\Support\Carbon::parse($report['to'])->format('M j, Y') }}</p>

            <div class="metadata">
                <div class="metadata-item"><span class="metadata-label">Store owner</span><span class="metadata-value">{{ $store['owner'] }}</span></div>
                <div class="metadata-item"><span class="metadata-label">Generated by</span><span class="metadata-value">{{ $generatedBy }}</span></div>
                <div class="metadata-item"><span class="metadata-label">Date generated</span><span class="metadata-value">{{ $generatedAt->format('M j, Y g:i A') }}</span></div>
                <div class="metadata-item"><span class="metadata-label">Report type</span><span class="metadata-value">{{ $report['title'] }}</span></div>
            </div>
        </header>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        @foreach ($report['columns'] as $column)
                            <th>{{ $column['label'] }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($report['rows'] as $row)
                        <tr>
                            @foreach ($report['columns'] as $column)
                                @php
                                    $value = $row[$column['key']] ?? null;
                                    $type = $column['type'] ?? null;
                                    $displayValue = match ($type) {
                                        'money' => $value === null ? '—' : \Illuminate\Support\Number::currency(((float) $value) / 100, 'PHP', 'en_PH'),
                                        'quantity' => $value === null ? '—' : rtrim(rtrim(number_format((float) $value, 3), '0'), '.'),
                                        'date' => $value ? \Illuminate\Support\Carbon::parse($value)->format('M j, Y') : '—',
                                        'datetime' => $value ? \Illuminate\Support\Carbon::parse($value)->format('M j, Y g:i A') : '—',
                                        'humanize' => $value ? \Illuminate\Support\Str::headline($value) : '—',
                                        default => $value === null || $value === '' ? '—' : $value,
                                    };
                                    $secondary = isset($column['secondary']) ? ($row[$column['secondary']] ?? null) : null;
                                @endphp
                                <td>
                                    {{ $displayValue }}
                                    @if ($secondary)
                                        <span class="secondary">{{ $secondary }}</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="{{ count($report['columns']) }}">No records found for this report and date range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <section class="summary" aria-label="Report summary">
            @foreach ($report['summary'] as $item)
                <div class="summary-item">
                    <span class="summary-label">
                        <p>{{ $item['label'] }}</p>
                    </span>
                    <span class="summary-value">
                        <p>
                            @if ($item['format'] === 'money')
                                {{ \Illuminate\Support\Number::currency($item['value'] / 100, 'PHP', 'en_PH') }}
                            @elseif ($item['format'] === 'quantity')
                                {{ rtrim(rtrim(number_format((float) $item['value'], 3), '0'), '.') }}
                            @else
                                {{ number_format((float) $item['value']) }}
                            @endif
                        </p>
                    </span>
                </div>
            @endforeach
        </section>

        <footer class="footer">
            <span>{{ count($report['rows']) }} {{ count($report['rows']) === 1 ? 'row' : 'rows' }}</span>
            <span>{{ $store['name'] }} · {{ $report['title'] }}</span>
        </footer>
    </main>

    <div class="actions">
        <button type="button" onclick="window.print()">Print report</button>
        <button type="button" onclick="window.close()">Close</button>
    </div>
    <script>window.addEventListener('load', () => window.print());</script>
</body>
</html>
