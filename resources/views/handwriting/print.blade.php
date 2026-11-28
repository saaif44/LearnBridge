<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <title>{{ $sheet->title }} - Printable Worksheet | LearnBridge</title>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <style>
        @page { size: A4; margin: 12mm; }
        body { font-family: 'Hind Siliguri', 'Nirmala UI', 'Vrinda', 'Poppins', sans-serif; margin: 0; background: #e5e7eb; color: #0f172a; }
        .page { width: 210mm; min-height: 297mm; margin: 16px auto; background: #fff; padding: 12mm; box-sizing: border-box; }
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #00285b; padding-bottom: 8px; margin-bottom: 14px; }
        header img { height: 38px; }
        header .t { text-align: right; font-size: 13px; color: #475569; }
        header .t b { display: block; font-size: 16px; color: #00285b; }
        .name { display: flex; gap: 24px; font-size: 13px; margin-bottom: 14px; }
        .name span { flex: 1; border-bottom: 1px dotted #64748b; padding-bottom: 2px; }
        .block { margin-bottom: 12px; page-break-inside: avoid; }
        .grid { display: grid; grid-template-columns: repeat(6, 1fr); border: 1px solid #0f172a; border-bottom: 0; }
        .grid:last-child { border-bottom: 1px solid #0f172a; }
        .cell { height: 52px; border-right: 1px solid #94a3b8; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: 600; position: relative; }
        .cell:last-child { border-right: 0; }
        .cell::before { content: ''; position: absolute; left: 0; right: 0; top: 30%; border-top: 1px solid #fca5a5; }
        .cell.model { background: #f1f5f9; color: #00285b; }
        .cell.trace { color: #d1d5db; -webkit-text-stroke: .6px #9ca3af; }
        .four { height: 46px; border-top: 1px solid #ef4444; border-bottom: 1px solid #ef4444; position: relative; margin-bottom: 10px; display: flex; align-items: flex-end; padding: 0 10px 13px; font-size: 26px; font-family: 'Poppins', sans-serif; }
        .four::before, .four::after { content: ''; position: absolute; left: 0; right: 0; border-top: 1px solid #93c5fd; }
        .four::before { top: 33%; } .four::after { top: 66%; }
        .four.trace { color: #d1d5db; -webkit-text-stroke: .5px #9ca3af; letter-spacing: 3px; }
        .bnline { height: 46px; border-bottom: 1px solid #3b82f6; position: relative; margin-bottom: 10px; font-size: 26px; display: flex; align-items: flex-end; padding: 0 10px 4px; }
        .bnline::before { content: ''; position: absolute; left: 0; right: 0; top: 34%; border-top: 1px solid #f87171; }
        .bnline.trace { color: #d1d5db; -webkit-text-stroke: .5px #9ca3af; }
        footer { text-align: center; font-size: 11px; color: #64748b; margin-top: 16px; border-top: 1px solid #e2e8f0; padding-top: 6px; }
        .actions { text-align: center; margin: 16px; }
        .actions button { background: #f39222; color: #fff; border: 0; padding: 10px 22px; border-radius: 8px; font-size: 15px; cursor: pointer; }
        @media print { body { background: #fff; } .page { margin: 0; width: auto; min-height: 0; padding: 0; } .actions { display: none; } }
    </style>
</head>
<body>
<div class="actions"><button onclick="window.print()">🖨 Print / Save as PDF</button></div>
<div class="page">
    <header>
        <img src="{{ asset('images/logo.png') }}" alt="LearnBridge">
        <div class="t"><b>{{ $sheet->title }}</b>{{ $sheet->category?->name }} · {{ \App\Models\PracticeSheet::DIFFICULTIES[$sheet->difficulty] ?? '' }}</div>
    </header>
    <div class="name"><span>Name:</span><span>Class:</span><span>Date:</span></div>

    @if(in_array($sheet->content_type, ['letter', 'number', 'stroke']))
        @foreach(array_slice($items, 0, 8) as $item)
            <div class="block">
                <div class="grid">@for($i = 0; $i < 6; $i++)<div class="cell model">{{ $item }}</div>@endfor</div>
                <div class="grid">@for($i = 0; $i < 6; $i++)<div class="cell trace">{{ $item }}</div>@endfor</div>
                <div class="grid">@for($i = 0; $i < 6; $i++)<div class="cell {{ $i < 2 ? 'trace' : '' }}">{{ $i < 2 ? $item : '' }}</div>@endfor</div>
            </div>
        @endforeach
    @else
        @php $cls = $sheet->language === 'bn' ? 'bnline' : 'four'; @endphp
        @foreach(array_slice($items, 0, 7) as $item)
            <div class="block">
                <div class="{{ $cls }}" style="color:#00285b">{{ $item }}</div>
                <div class="{{ $cls }} trace">{{ $item }}</div>
                <div class="{{ $cls }}"></div>
            </div>
        @endforeach
    @endif

    <footer>LearnBridge Handwriting Series · Practise a little every day · {{ url('/handwriting') }}</footer>
</div>
</body>
</html>
