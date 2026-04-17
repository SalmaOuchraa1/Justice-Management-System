@extends('shared.app')

@section('title')تعديل بيانات المعتقل
@endsection

@section('menu')
    <ul class="nav flex-column p-0 m-0" style="list-style: none;">
        <li class="mb-3">
            <a href="{{ route('dashboard') }}" class="btn btn-light w-100 text-end shadow-sm border-right-primary">
             الإحصاء
            </a>
        </li>
        @if (Auth::user())
        <li class="mb-3">
            <form method="POST" action="{{ route('logout.destroy')}}">
            @csrf
                <button class="btn btn-light w-100 text-end shadow-sm border-right-primary" type="submit">
                 تسجيل الخروج
                </button>
            </form>
        </li>
        @endif
    </ul>
@endsection

@section('content')
<div class="container-fluid mt-4">
    <div class="card shadow">
        <div class="card-header text-white text-center" style="background-color: #324969; border-bottom: 4px solid #c5a059;">
            <h3 class="card-title mb-0">تعديل الوضعية الجنائية والعقوبات</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('detenus.update', $detenu->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                            <tr>
                                <th>الاسم الكامل</th>
                                <th>ر.الاعتقال</th>
                                <th>تاريخ الإزدياد</th>
                                <th>ر.القضية</th>
                            </tr>
                            <tr>
                                <td><input type="text" name="nom_complet" class="form-control" value="{{ $detenu->nom_complet }}"></td>
                                <td><input type="text" name="num_ecrou" class="form-control" value="{{ $detenu->num_ecrou }}"></td>
                                <td><input type="date" name="date_naissance" class="form-control" value="{{ $detenu->date_naissance }}"></td>
                                <td><input type="text" name="num_dossier" class="form-control" value="{{ $detenu->num_dossier }}"></td>
                            </tr>
                            <tr>
                                <th>التهمة</th>
                                <th>منطوق الحكم</th>
                                <th>بداية العقوبة</th>
                                <th>نهاية العقوبة</th>
                            </tr>
                            <tr>
                                <td><input type="text" name="accusation" class="form-control" value="{{ $detenu->accusation }}"></td>
                                <td><input type="text" name="verdict_details" class="form-control" value="{{ $detenu->verdict_details }}"></td>
                                <td><input type="date" name="date_debut_peine" class="form-control" value="{{ $detenu->date_debut_peine }}"></td>
                                <td><input type="date" name="date_fin_initiale" class="form-control" value="{{ $detenu->date_fin_initiale }}"></td>
                            </tr>
                    </table>
                    <table class="table table-bordered align-middle text-center mt-3">
                        <thead class="table-light">
                            <tr>
                                <th>الوضعية الجنائية</th>
                                <th>المخالفات</th>
                                <th>حالة العود</th>
                                <th>سنوات التخفيض</th>
                                <th>شهور</th>
                                <th>أيام</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select name="etat_penal" class="form-select">
                                        <option value="محكوم نهائي " {{ optional($detenu->situationPenale)->etat_penal == ' محكوم نهائي' ? 'selected' : '' }}>محكوم نهائي</option>
                                        <option value="مستأنف" {{ optional($detenu->situationPenale)->etat_penal == 'مستأنف' ? 'selected' : '' }}>مستأنف</option>
                                        <option value="ناقض" {{ optional($detenu->situationPenale)->etat_penal == 'ناقض' ? 'selected' : '' }}>ناقض</option>
                                    </select>
                                </td>
                                <td><input type="text" name="infractions" class="form-control" value="{{ optional($detenu->situationPenale)->infractions }}"></td>
                                <td>
                                    <select name="recidive" class="form-select">
                                        <option value="مبتدئ" {{ optional($detenu->situationPenale)->recidive == 'مبتدئ' ? 'selected' : '' }}>مبتدئ</option>
                                        <option value="عائد" {{ optional($detenu->situationPenale)->recidive == 'عائد' ? 'selected' : '' }}>عائد</option>
                                    </select>
                                </td>
                                @php $latestRed = $detenu->reductions->last(); @endphp
                                <td><input type="number" name="annees" class="form-control" value="{{ $latestRed->annees ?? 0 }}"></td>
                                <td><input type="number" name="mois" class="form-control" value="{{ $latestRed->mois ?? 0 }}"></td>
                                <td><input type="number" name="jours" class="form-control" value="{{ $latestRed->jours ?? 0 }}"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-warning text-white fw-bold px-5 shadow-sm">
                     حفظ التعديلات
                    </button>
                    <a href="{{ route('detenus.index') }}" class="btn btn-outline-secondary px-5 ms-2">
                    ← العودة للائحة
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
