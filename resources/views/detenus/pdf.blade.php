<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #324969;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #324969;
            color: white;
        }
        .footer {
            margin-top: 20px;
            font-size: 15px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>المملكة المغربية</h2>
        <h3>لائحة تتبع الوضعية الجنائية والعقوبات</h3>
        <p>تاريخ الاستخراج: {{ date('Y-m-d H:i') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>ر.ت</th>
                <th>الاسم الكامل</th>
                <th>ر.الاعتقال</th>
                <th>تاريخ الإزدياد</th>
                <th>ر.القضية</th>
                <th>التهمة</th>
                <th>منطوق الحكم</th>
                <th>بداية العقوبة</th>
                <th>نهاية العقوبة</th>
                <th>الوضعية الجنائية</th>
                <th>المخالفات</th>
                <th>حالة العود</th>
                <th>التخفيض</th>
                <th>نهاية العقوبة بعد التخفيض</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $detenu)
            <tr>
                <td>{{ $detenu->id }}</td>
                <td>{{ $detenu->nom_complet }}</td>
                <td>{{ $detenu->num_ecrou }}</td>
                <td>{{ $detenu->date_naissance }}</td>
                <td>{{ $detenu->num_dossier }}</td>
                <td>{{ $detenu->accusation }}</td>
                <td>{{ $detenu->verdict_details }}</td>
                <td>{{ $detenu->date_debut_peine }}</td>
                <td>{{ $detenu->date_fin_initiale }}</td>
                <td>{{ $detenu->situationPenale->etat_penal ?? '---' }}</td>
                <td>{{ $detenu->situationPenale->infractions ?? '---' }}</td>
                <td>{{ $detenu->situationPenale->recidive ?? '---' }}</td>
                <td>
                    @php
                        $latestReduction = $detenu->reductions->last();
                    @endphp
                    @if($latestReduction)
                        {{ ($latestReduction->annees > 0 ? $latestReduction->annees . ' س' : '') .
                        ($latestReduction->mois > 0 ? $latestReduction->mois . ' ش ' : '') .
                        ($latestReduction->jours > 0 ? $latestReduction->jours . ' ي ' : '') }}
                    @else
                    ---
                    @endif
                </td>

                <td>
                    {{ $latestReduction->date_sortie_finale ?? '---' }}
                </td>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>تم استخراج هذا التقرير بواسطة نظام تدبير الاعتقالات</p>
    </div>
</body>
</html>
