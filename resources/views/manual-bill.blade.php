@extends('layouts.ceb')

@section('title', 'Manual Bill')

@section('content')
<div class="rounded-lg bg-white p-6 shadow print:shadow-none">
    <style>
        .tg { border-collapse: collapse; border-spacing: 0; width: 100%; font-size: 14px; }
        .tg td, .tg th { border: 1px solid #000; padding: 8px; }
    </style>
    <p class="text-center font-bold underline">නිම කරන ලද සේවා රැහැන් / නිම කරන ලද බිඳ වැටුම් කාර්යයන් සඳහා වූ බිල්පත</p>
    <p class="mt-4">
        01. කොන්ත්‍රාත්කරුගේ නම සහ ලිපිනය: අයි. ඒ රණවීර, "දම්පිය නිවාස", නාරංගල, කරගොඩ උයන්ගොඩ.<br>
        02. පාරිභෝගික සේවා මධ්‍යස්ථානය: දික්වැල්ල. බිල්පත ඉදිරිපත් කරන දිනය:
        <input type="text" class="border-b border-gray-400 bg-transparent" style="min-width:120px">
    </p>
    <p class="mt-4 text-sm leading-relaxed">
        පහත සඳහන් කාර්ය අංක දරණ සේවා වැටීම් බින්දවටීම් කාර්යයන් සතුටුදායක ලෙස හා ලංවිම ප්‍රමිතීන්ට අනුකුලව නිම කරන ලද බැවින් ඒ සඳහා වූ බිල්පත් මේ සමග ගෙවීම් කටයුතු සඳහා කාරුණිකව ඉදිරිපත් කරමි.
    </p>
    <table class="tg mt-6">
        <thead>
            <tr>
                <th rowspan="2">අනු අංකය</th>
                <th rowspan="2">බිල්පත් අංකය</th>
                <th rowspan="2">කාර්යය අංකය</th>
                <th rowspan="2">කාර්යය භාරගත් දිනය</th>
                <th rowspan="2">කාර්යය නිමකල දිනය</th>
                <th rowspan="2">ගත වූ දින ගණන</th>
                <th colspan="2">ඉල්ලා සිටින මුදල</th>
            </tr>
            <tr>
                <th>රු</th>
                <th>ශත</th>
            </tr>
        </thead>
        <tbody>
            @for ($i = 1; $i <= 10; $i++)
                <tr>
                    <td class="text-center">{{ str_pad((string) $i, 2, '0', STR_PAD_LEFT) }}</td>
                    <td><input type="text" class="w-full border-0 bg-transparent"></td>
                    <td><input type="text" class="w-full border-0 bg-transparent"></td>
                    <td><input type="text" class="w-full border-0 bg-transparent"></td>
                    <td><input type="text" class="w-full border-0 bg-transparent"></td>
                    <td><input type="text" class="w-full border-0 bg-transparent text-center"></td>
                    <td><input type="text" class="w-full border-0 bg-transparent text-right"></td>
                    <td><input type="text" class="w-full border-0 bg-transparent text-right"></td>
                </tr>
            @endfor
        </tbody>
    </table>
    <div class="mt-6 flex gap-3 print:hidden">
        <button type="button" onclick="window.print()" class="rounded bg-[#025893] px-4 py-2 text-white">Print</button>
        <a href="{{ route('dashboard') }}" class="rounded border px-4 py-2">Back</a>
    </div>
</div>
@endsection