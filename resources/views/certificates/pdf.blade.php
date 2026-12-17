@php
    $months = [
        1 => ['name' => 'yanvar', 'from' => 'yanvardan', 'to' => 'yanvargacha', 'at' => 'yanvardagi'],
        2 => ['name' => 'fevral', 'from' => 'fevraldan', 'to' => 'fevralgacha', 'at' => 'fevraldagi'],
        3 => ['name' => 'mart', 'from' => 'martdan', 'to' => 'martgacha', 'at' => 'martdagi'],
        4 => ['name' => 'aprel', 'from' => 'apreldan', 'to' => 'aprelgacha', 'at' => 'apreldagi'],
        5 => ['name' => 'may', 'from' => 'maydan', 'to' => 'maygacha', 'at' => 'maydagi'],
        6 => ['name' => 'iyun', 'from' => 'iyundan', 'to' => 'iyungacha', 'at' => 'iyundagi'],
        7 => ['name' => 'iyul', 'from' => 'iyuldan', 'to' => 'iyulgacha', 'at' => 'iyuldagi'],
        8 => ['name' => 'avgust', 'from' => 'avgustdan', 'to' => 'avgustgacha', 'at' => 'avgustdagi'],
        9 => ['name' => 'sentabr', 'from' => 'sentabrdan', 'to' => 'sentabrgacha', 'at' => 'sentabrdagi'],
        10 => ['name' => 'oktabr', 'from' => 'oktabrdan', 'to' => 'oktabrgacha', 'at' => 'oktabrdagi'],
        11 => ['name' => 'noyabr', 'from' => 'noyabrdan', 'to' => 'noyabrgacha', 'at' => 'noyabrdagi'],
        12 => ['name' => 'dekabr', 'from' => 'dekabrdan', 'to' => 'dekabrgacha', 'at' => 'dekabrdagi'],
    ];

    $qrUrl = route('certificates.qr-code', [
        'certificate' => $certificate->id,
        'number' => $certificate->certificate_number,
    ]);
    $qrCode = \QrCode::format('png')->size(300)->margin(0)->generate($qrUrl);
@endphp
<!doctype html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 10mm; }
        body {
            font-family: "DejaVu Serif", "Times New Roman", serif;
            color: #000;
            font-size: 10pt;
            line-height: 1.3;
            margin: 0;
        }
        table.blank {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            border: 1.5pt solid #111;
        }
        table.blank > tr > td,
        table.blank td.col-left,
        table.blank td.col-right {
            vertical-align: top;
            padding: 8pt 10pt;
        }
        td.col-left { width: 60%; border-right: 1.5pt solid #111; }
        td.col-right { width: 40%; }
        .center { text-align: center; }
        .org {
            font-weight: bold;
            font-size: 9.5pt;
            line-height: 1.25;
            text-align: center;
        }
        .doc-title {
            font-weight: bold;
            font-size: 16pt;
            letter-spacing: 1pt;
            text-align: center;
            white-space: nowrap;
            margin: 8pt 0 6pt 0;
        }
        .doc-title .num { letter-spacing: 0; }
        .berildi {
            border-bottom: 0.8pt solid #000;
            padding-bottom: 4pt;
            font-size: 11pt;
        }
        .berildi .value { font-weight: bold; }
        .caption {
            font-size: 7.5pt;
            color: #333;
            text-align: center;
            margin-top: 2pt;
        }
        .caption-left { text-align: left; }
        .caption-right { text-align: right; }
        .body-text { font-size: 10.5pt; text-align: center; margin-top: 7pt; }
        .dates { font-size: 10.5pt; margin-top: 9pt; line-height: 1.4; }
        .exam { font-size: 10.5pt; margin-top: 8pt; line-height: 1.4; }
        table.grades { width: 100%; border-collapse: collapse; margin-bottom: 6pt; }
        table.grades td { padding: 2pt 0; vertical-align: top; }
        table.grades td.grade { text-align: right; font-weight: bold; font-size: 11.5pt; width: 34%; }
        table.grades .grade-sub { font-size: 7.5pt; font-weight: normal; color: #333; }
        .issue { font-size: 10.5pt; margin-top: 4pt; }
        .head-title { font-weight: bold; font-size: 11pt; margin-top: 3pt; }
        .head-name { font-weight: bold; font-size: 10.5pt; border-bottom: 0.8pt solid #000; padding-bottom: 2pt; }
        .sign-row { width: 100%; border-collapse: collapse; }
        .sign-row td { padding: 0; vertical-align: top; }
        .qr { text-align: center; margin-top: 6pt; }
        .qr img { width: 27mm; height: 27mm; margin: 5px; }
        .inspector { font-size: 10pt; line-height: 1.45; margin-top: 7pt; }
        .inspector .bold { font-weight: bold; }
        .bottom {
            width: 74%;
            margin-left: auto;
            margin-top: 10pt;
            text-align: center;
        }
        .bottom-word {
            color: #00913f;
            font-weight: bold;
            font-size: 20pt;
            letter-spacing: 7pt;
            margin-bottom: 5pt;
        }
        .bottom img { width: 72mm; }
    </style>
</head>
<body>
<table class="blank">
    <colgroup>
        <col style="width: 60%;">
        <col style="width: 40%;">
    </colgroup>
    <tr>
        <td class="col-left">
            <div class="org">
                O‘ZBEKISTON RESPUBLIKASI<br>
                TOSHKENT SHAHRI<br>
                “TRAKTORCHI-MASHINIST TALABI” MChJ
            </div>

            <div class="doc-title">GUVOHNOMA <span class="num">№ {{ $certificate->certificate_number }}</span></div>

            <div class="berildi">
                Berildi: <span class="value">{{ $certificate->full_name }}</span> ga
            </div>
            <div class="caption">(familiyasi, ismi, otasining ismi)</div>

            <div class="body-text">
                O‘zbekistan Respublikasi Vazirlar Mahkamasining
                2023 yil 29 apreldagi 170-son qarori bilan
                tasdiqlangan <b>{{ $certificate->training_hours }}</b> soatli o‘quv dasturi asosida
                <b>{{ $certificate->categories }}</b> toifasiga
            </div>

            <div class="dates">
                {{ $certificate->start_date->format('Y') }} yil «{{ $certificate->start_date->format('d') }}» {{ $months[(int) $certificate->start_date->format('n')]['from'] }}<br>
                {{ $certificate->end_date->format('Y') }} yil «{{ $certificate->end_date->format('d') }}» {{ $months[(int) $certificate->end_date->format('n')]['to'] }} <b>malakasini oshirdi.</b>
            </div>

            <div class="exam">
                {{ $certificate->exam_date->format('Y') }} yil «{{ $certificate->exam_date->format('d') }}» {{ $months[(int) $certificate->exam_date->format('n')]['at'] }}
                <b>{{ $certificate->meeting_number }}</b>-raqamli majlis qaroriga asosan bitirish imtihonidan
                quyidagi baholarni <i>(qoniqarli, yaxshi, a’lo)</i> oldi.
            </div>
        </td>

        <td class="col-right">
            <table class="grades">
                <tr>
                    <td>YHHQ bo‘yicha</td>
                    <td class="grade">{{ \App\Models\Certificate::gradeName($certificate->grade_yhhq) }}<br><span class="grade-sub">(baho)</span></td>
                </tr>
                <tr>
                    <td>Nazariy amaliyot bo‘yicha</td>
                    <td class="grade">{{ \App\Models\Certificate::gradeName($certificate->grade_theory_practice) }}<br><span class="grade-sub">(baho)</span></td>
                </tr>
                <tr>
                    <td>Texnikani boshqarish</td>
                    <td class="grade">{{ \App\Models\Certificate::gradeName($certificate->grade_machine_control) }}<br><span class="grade-sub">(baho)</span></td>
                </tr>
            </table>

            <div class="issue">
                Ushbu hujjat «{{ $certificate->issue_date->format('d') }}» {{ $months[(int) $certificate->issue_date->format('n')]['name'] }} {{ $certificate->issue_date->format('Y') }} yilda berildi.
            </div>

            <div class="head-title">Imtihon komissiyasi rahbari:</div>
            <div class="head-name">{{ $certificate->commission_head_name }}</div>
            <table class="sign-row">
                <tr>
                    <td class="caption caption-left">(familiyasi, ismi, otasining ismi)</td>
                    <td class="caption caption-right" style="width: 30%;">(imzo)</td>
                </tr>
            </table>

            <div class="qr">
                <img src="data:image/png;base64,{{ base64_encode($qrCode) }}" alt="QR">
            </div>

            <div class="inspector">
                “O‘zagroinspeksiyaning” ______________<br>
                tuman bo‘limi tomonidan 20__ yil<br>
                __________________ da ______________ seriali va<br>
                __________________ raqamli<br>
                <span class="bold">traktorchi-mashinist guvohnomasi</span> berildi.<br><br>
                Inspektor ___________________________<br>
                <span class="caption">(familiyasi, ismi, otasining ismi)</span>
                <span class="caption" style="float: right;">(imzo)</span><br>
                <div class="center" style="margin-top: 6pt;">M.O‘</div>
            </div>
        </td>
    </tr>
</table>

<div class="bottom">
    <div class="bottom-word">GUVOHNOMA</div>
    <img src="{{ resource_path('blank/tractor.jpg') }}" alt="">
</div>
</body>
</html>
