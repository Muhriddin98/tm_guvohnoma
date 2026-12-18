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
    $qrCode = \QrCode::format('png')->size(300)->margin(1)->generate($qrUrl);
@endphp
<!doctype html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <style>
        @font-face {
            font-family: 'Liberation Serif';
            src: url('{{ resource_path('fonts/liberation-serif/LiberationSerif-Regular.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        @font-face {
            font-family: 'Liberation Serif';
            src: url('{{ resource_path('fonts/liberation-serif/LiberationSerif-Bold.ttf') }}') format('truetype');
            font-weight: bold;
            font-style: normal;
        }
        @font-face {
            font-family: 'Liberation Serif';
            src: url('{{ resource_path('fonts/liberation-serif/LiberationSerif-Italic.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: italic;
        }
        @font-face {
            font-family: 'Liberation Serif';
            src: url('{{ resource_path('fonts/liberation-serif/LiberationSerif-BoldItalic.ttf') }}') format('truetype');
            font-weight: bold;
            font-style: italic;
        }
        @font-face {
            font-family: 'Liberation Sans';
            src: url('{{ resource_path('fonts/liberation-sans/LiberationSans-Regular.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        @font-face {
            font-family: 'Liberation Sans';
            src: url('{{ resource_path('fonts/liberation-sans/LiberationSans-Bold.ttf') }}') format('truetype');
            font-weight: bold;
            font-style: normal;
        }
        @font-face {
            font-family: 'Liberation Sans';
            src: url('{{ resource_path('fonts/liberation-sans/LiberationSans-Italic.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: italic;
        }
        @font-face {
            font-family: 'Liberation Sans';
            src: url('{{ resource_path('fonts/liberation-sans/LiberationSans-BoldItalic.ttf') }}') format('truetype');
            font-weight: bold;
            font-style: italic;
        }

        @page { margin: 0; }
        body {
            font-family: 'Liberation Serif', 'Times New Roman', serif;
            color: #111827;
            margin: 0;
        }
        p { margin: 0; padding: 0; }
        .bg {
            position: absolute;
            left: 0;
            top: 0;
            width: 297mm;
            height: 210mm;
            z-index: -1;
        }
        .content {
            position: relative;
            z-index: 1;
            padding: 11mm 16mm 6mm 16mm;
            text-align: center;
        }

        .org1, .org2, .org3 {
            font-family: 'Liberation Sans', sans-serif;
            font-weight: bold;
            font-size: 17pt;
            color: #0c314d;
            margin-top: 2pt;
        }
        .org1 { margin-top: 0; }
        .gold-line { width: 38%; height: 1.5pt; background: #c9a227; margin: 5pt auto 0 auto; }

        .title {
            font-weight: bold;
            font-size: 25pt;
            color: #b91c1c;
            margin-top: 18pt;
        }
        .berildi { font-size: 12.5pt; margin-top: 24pt; }
        .berildi .name { font-family: 'Liberation Sans', sans-serif; font-weight: bold; font-size: 14.5pt; color: #0c314d; }
        .caption { font-family: 'Liberation Sans', sans-serif; font-style: italic; font-size: 10pt; color: #4b5563; margin-top: 2pt; }

        .body-text { font-size: 14pt; line-height: 1.35; margin-top: 10pt; }
        .exam-text { font-size: 14pt; line-height: 1.35; margin-top: 4pt; }
        .b { font-weight: bold; color: #0b1926; }

        table.lower { width: 100%; border-collapse: collapse; table-layout: fixed; margin-top: 24pt; }
        table.lower td { padding: 0 6pt; vertical-align: top; }
        .grades { border-left: 3pt solid #0a6e53; padding-left: 10pt; text-align: left; }
        .grade-row { width: 100%; border-collapse: collapse; }
        .grade-row td { padding: 5pt 0; font-family: 'Liberation Sans', sans-serif; font-weight: bold; font-size: 10.5pt; }
        .grade-row td.label { color: #0a6e53; }
        .grade-row td.value { color: #0c314d; text-align: right; }
        .grade-row.dotted td { border-bottom: 1pt dotted #9aa5b1; }

        .qr-box {
            display: inline-block;
            border: 1.5pt solid #c9a227;
            border-radius: 6pt;
            background: #ffffff;
            padding: 4pt;
        }
        .qr-box img { display: block; width: 26mm; height: 26mm; }

        .right-col { text-align: right; border-right: 3pt solid #0a6e53; padding-right: 10pt; }
        .issue { font-family: 'Liberation Sans', sans-serif; font-weight: bold; font-size: 10pt; color: #1f2937; }
        .commission-label { font-family: 'Liberation Sans', sans-serif; font-weight: bold; font-size: 10pt; color: #0a6e53; margin-top: 6pt; }
        .commission-name { font-family: 'Liberation Sans', sans-serif; font-weight: bold; font-size: 12pt; color: #0c314d; margin-top: 2pt; }
        .right-col .caption { margin-top: 1pt; }

        .hr-gold { border-top: 1.5pt solid #c9a227; margin-top: 16pt; }
        .inspector-text {
            width: 80%;
            margin: 8pt auto 0 auto;
            text-align: left;
            font-size: 10.5pt;
            line-height: 1.55;
        }
        table.sign { width: 80%; margin: 6pt auto 0 auto; border-collapse: collapse; table-layout: fixed; }
        table.sign td { padding: 0 4pt; vertical-align: top; }
        .sign-line { border-bottom: 0.8pt solid #111827; height: 12pt; }
        .sign-caption { font-family: 'Liberation Sans', sans-serif; font-style: italic; font-size: 10pt; color: #4b5563; margin-top: 1pt; }
        .inspector-name { font-family: 'Liberation Sans', sans-serif; font-size: 10pt; color: #0c314d; }
        .mo { font-weight: bold; font-size: 11.5pt; color: #0c314d; text-align: center; }
    </style>
</head>
<body>
<img class="bg" src="{{ resource_path('blank/certificate-background.png') }}" alt="">

<div class="content">
    <p class="org1">O‘ZBEKISTON RESPUBLIKASI</p>
    <p class="org3">“TRAKTORCHI-MASHINIST TALABI” MChJ</p>
    <div class="gold-line"></div>

    <p class="title">G U V O H N O M A &nbsp;№ {{ $certificate->certificate_number }}</p>

    <p class="berildi">Berildi: <span class="name">{{ $certificate->full_name }}</span> ga</p>
    <p class="caption">(familiyasi, ismi, otasining ismi)</p>

    <p class="body-text">
        O‘zbekistan Respublikasi Vazirlar Mahkamasining 2023-yil 29-apreldagi <span class="b">170-son</span> qarori bilan<br>tasdiqlangan <span class="b">{{ $certificate->training_hours }} soatli</span> o‘quv dasturi asosida <span class="b">{{ $certificate->categories }}</span> toifasiga {{ $certificate->start_date->format('Y') }}-yil «{{ $certificate->start_date->format('d') }}» {{ $months[(int) $certificate->start_date->format('n')]['from'] }} {{ $certificate->end_date->format('Y') }}-yil «{{ $certificate->end_date->format('d') }}» {{ $months[(int) $certificate->end_date->format('n')]['to'] }}<br><span class="b">nazariy va amaliy bilimini oshirdi va kursini tamomladi.</span>
    </p>

    <p class="exam-text">
        {{ $certificate->exam_date->format('Y') }}-yil «{{ $certificate->exam_date->format('d') }}» {{ $months[(int) $certificate->exam_date->format('n')]['at'] }} <span class="b">{{ $certificate->meeting_number }}</span> raqamli majlis qaroriga asosan bitirish imtihonidan quyidagi baholarni <i>(qoniqarli, yaxshi, a’lo)</i> oldi:
    </p>

    <table class="lower">
        <tr>
            <td style="width: 34%;">
                <div class="grades">
                    <table class="grade-row dotted">
                        <tr><td class="label">YHHQ bo‘yicha</td><td class="value">{{ \App\Models\Certificate::gradeName($certificate->grade_yhhq) }}</td></tr>
                    </table>
                    <table class="grade-row dotted">
                        <tr><td class="label">Nazariy amaliyot bo‘yicha</td><td class="value">{{ \App\Models\Certificate::gradeName($certificate->grade_theory_practice) }}</td></tr>
                    </table>
                    <table class="grade-row">
                        <tr><td class="label">Texnikani boshqarish</td><td class="value">{{ \App\Models\Certificate::gradeName($certificate->grade_machine_control) }}</td></tr>
                    </table>
                </div>
            </td>

            <td style="width: 32%; text-align: center;">
                <span class="qr-box"><img src="data:image/png;base64,{{ base64_encode($qrCode) }}" alt="QR"></span>
            </td>

            <td style="width: 34%;">
                <div class="right-col">
                    <p class="issue">Ushbu hujjat «{{ $certificate->issue_date->format('d') }}» {{ $months[(int) $certificate->issue_date->format('n')]['name'] }} {{ $certificate->issue_date->format('Y') }}-yilda berildi.</p>
                    <p class="commission-label">Imtihon komissiyasi rahbari:</p>
                    <p class="commission-name">{{ $certificate->commission_head_name }}</p>
                    <p class="caption">(familiyasi, ismi, otasining ismi)</p>
                </div>
            </td>
        </tr>
    </table>

    <div class="hr-gold"></div>

    <p class="inspector-text">
        “O‘zagroinspeksiyaning” _______________ tuman bo‘limi tomonidan 20__ yil ______________ da ____________ seriali va ______________ raqamli <span class="b">traktorchi-mashinist guvohnomasi berildi.</span>
    </p>

    <table class="sign">
        <tr>
            <td style="width: 48%;">
                <p class="inspector-name">Inspektor ____________________</p>
                <p class="sign-caption">(familiyasi, ismi, otasining ismi)</p>
            </td>
            <td style="width: 27%;">
                <div class="sign-line"></div>
                <p class="sign-caption" style="text-align: center;">(imzo)</p>
            </td>
            <td style="width: 25%;">
                <p class="mo">M.O‘.</p>
            </td>
        </tr>
    </table>
</div>
</body>
</html>
