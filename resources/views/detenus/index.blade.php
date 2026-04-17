@extends('shared.app')

@section('title')لائحة تتبع الوضعية الجنائية والعقوبات
@endsection

@section('menu')
    <ul class="nav flex-column p-0 m-0" style="list-style: none;">
        @if(auth()->user() && auth()->user()->role === 'admin')
        <li class="mb-3">
            <a href="{{ route('dashboard') }}" class="btn btn-light w-100 text-end shadow sm-3 border-right-primary">
             الإحصاء
            </a>
        </li>
        <li class="mb-3">
            <a href="{{ route('users.index') }}" class="btn btn-light w-100 text-end shadow sm-3 border-right-primary">
             إدارة المستخدمين
            </a>
        </li>
        <li class="mb-3">
            <a href="{{ route('detenus.archive') }}" class="btn btn-light w-100 text-end shadow sm-3 border-right-primary">
             الأرشيف
            </a>
        </li>
        @endif
        @if (Auth::user())
        <li class="mb-3">
            <form method="POST" action="{{ route('logout.destroy')}}">
            @csrf
                <button class="btn btn-light w-100 text-end shadow sm-3 border-right-primary" type="submit">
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
<div>
    @if(auth()->user() && auth()->user()->role === 'admin')
    <a  href="{{ route('detenus.create')}}"  class="btn btn-warning text-white">إضافة معتقل</a>
    @endif
</div>
<div class="card shadow-sm border-0 mb-4 bg-light">
    <div class="card-body">
        <form action="{{ route('detenus.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control border-secondary"
                           placeholder="الاسم أو رقم الاعتقال..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold text-muted">من تاريخ (بداية العقوبة)</label>
                <input type="date" name="date_debut" class="form-control border-secondary"
                       value="{{ request('date_debut') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold text-muted">إلى تاريخ</label>
                <input type="date" name="date_fin" class="form-control border-secondary"
                       value="{{ request('date_fin') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1 fw-bold" style="background-color: #324969;">
                 بحث
                </button>
                @if(request('search') || request('date_debut') || request('date_fin'))
                    <a href="{{ route('detenus.index') }}" class="btn btn-outline-danger shadow-sm">
                     إلغاء
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>
<div class="container-fluid mt-4">
    <div class="card shadow">
        <div class="card-header text-white text-center" style="background-color: #324969; border-bottom: 4px solid #c5a059;">
            <h3 class="card-title mb-0">
                لائحة تتبع الوضعية الجنائية والعقوبات
            </h3>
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
                             @if(auth()->user() && auth()->user()->role === 'admin')
                                <th>العمليات</th>
                            @endif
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
                            @if(auth()->user() && auth()->user()->role === 'admin')
                                <td>
                                    <div>
                                        <a href="{{ route('detenus.edit', $detenu->id) }}" class="btn btn-primary">
                                         تعديل
                                        </a>
                                        <form action="{{ route('detenus.destroy', $detenu->id) }}" method="POST" class="d-inline" onsubmit="
                                        return confirm('هل أنت متأكد من نقل هذا السجين إلى الأرشيف؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-success">
                                             حذف
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
@if(!$isSearch)
    <div class="d-flex justify-content-center mt-3">
        {{ $detenus->links() }}
    </div>
@endif
            </div>
        </div>
    </div>
<div><a  href="{{ route('detenus.export-pdf',request()->all())}}" class="btn btn-secondary text-white">
    طباعة
    </a>
</div>
</div>
@endsection
