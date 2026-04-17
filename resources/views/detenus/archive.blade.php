@extends('shared.app')

@section('title')الأرشيف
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
    @if(session('error'))
        <div class="alert alert-danger shadow-sm" role="alert" style="border-right: 5px solid red;">
            <i class="fas fa-exclamation-triangle ms-2"></i>
            {{ session('error') }}
        </div>
    @endif
    <a href="{{ route('detenus.index') }}" class="btn btn-secondary btn-sm shadow-sm">الرجوع للائحة الرئيسية</a>
<div class="container-fluid mt-4">
    <div class="card shadow">
        <div class="card-header text-white text-center" style="background-color: #324969; border-bottom: 4px solid #c5a059;">
            <h3 class="card-title mb-0">ارشيف المعتقلين(سلة المهملات)</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-light">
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
                            <th>العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($detenus as $detenu)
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
                                <td>
                                    <div class="btn-group gap-2">
                                        <form action="{{ route('detenus.restore', $detenu->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success shadow-sm">
                                             استرجاع
                                            </button>
                                        </form>
                                        <form action="{{ route('detenus.forceDelete', $detenu->id) }}" method="POST"
                                        onsubmit="return confirm('هل تريد حذف هذا السجين نهائياً من قاعدة البيانات؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger shadow-sm">
                                             حذف نهائي
                                            </button>
                                        </form>
                                    </div>
                                </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
