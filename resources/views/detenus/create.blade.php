@extends('shared.app')

@section('title')إضافة معتقل جديد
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
<div class="container mt-4 text-end" dir="rtl">
    <div class="mb-3 text-start">
        <a href="{{ route('detenus.index') }}" class="btn btn-secondary btn-sm shadow-sm">← العودة للائحة</a>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card shadow-lg border-0">
        <div class="card-header text-white text-center" style="background-color: #324969; border-bottom: 4px solid #c5a059;">
            <h4 class="mb-0 fw-bold">إدخال معطيات معتقل جديد</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('detenus.store') }}" method="POST">
                @csrf
                <h5 class="mb-3 text-secondary border-bottom pb-2">المعلومات الشخصية والقضائية</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">الاسم الكامل</label>
                        <input type="text" name="nom_complet" value="{{ old('nom_complet') }}" class="form-control border-secondary" placeholder="مثال: أحمد محمد" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-dark">تاريخ الازدياد</label>
                        <input type="date" name="date_naissance" value="{{ old('date_naissance') }}" class="form-control border-secondary" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-dark">رقم الاعتقال</label>
                        <input type="text" name="num_ecrou" value="{{ old('num_ecrou') }}" class="form-control border-secondary" placeholder="0000" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-dark">رقم القضية</label>
                        <input type="text" name="num_dossier" value="{{ old('num_dossier') }}" class="form-control border-secondary" placeholder="2026/...">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold text-dark">التهمة</label>
                        <input type="text" name="accusation" value="{{ old('accusation') }}" class="form-control border-secondary" placeholder="أدخل التهمة الموجهة">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold text-dark">منطوق الحكم</label>
                        <textarea name="verdict_details" class="form-control border-secondary" rows="2" placeholder="تفاصيل الحكم الصادر...">{{ old('verdict_details') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">تاريخ بداية العقوبة</label>
                        <input type="date" name="date_debut_peine" value="{{ old('date_debut_peine') }}" class="form-control border-secondary">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">تاريخ نهاية العقوبة (الأصلي)</label>
                        <input type="date" name="date_fin_initiale" value="{{ old('date_fin_initiale') }}" class="form-control border-secondary" required>
                    </div>
                </div>
                <hr class="my-4">
                <h5 class="mb-3 text-secondary border-bottom pb-2">الوضعية الجنائية</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">الحالة الجنائية</label>
                        <select name="etat_penal" class="form-select border-secondary shadow-sm" required>
                            <option value="">-- اختر الحالة --</option>
                            <option value="محكوم نهائي" {{ old('etat_penal') == 'محكوم نهائي' ? 'selected' : '' }}>محكوم نهائي</option>
                            <option value="مستأنف" {{ old('etat_penal') == 'مستأنف' ? 'selected' : '' }}>مستأنف</option>
                            <option value="ناقض" {{ old('etat_penal') == 'ناقض' ? 'selected' : '' }}>ناقض</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">حالة العود</label>
                        <select name="recidive" class="form-select border-secondary shadow-sm">
                            <option value="مبتدئ" {{ old('recidive') == 'مبتدئ' ? 'selected' : '' }}>مبتدئ</option>
                            <option value="عائد" {{ old('recidive') == 'عائد' ? 'selected' : '' }}>عائد</option>
                        </select>
                    </div>
                </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-dark">المخالفات (Infractions)</label>
                        <input type="text" name="infractions" value="{{ old('infractions') }}" class="form-control border-secondary" placeholder="نص المخالفة...">
                    </div>
                </div>
                <hr class="my-4">
                <h5 class="mb-3 text-warning border-bottom pb-2">معطيات التخفيض (إن وجدت)</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-dark">التخفيض (بالسنوات)</label>
                        <input type="number" name="annees" value="{{ old('annees') }}" min="0" class="form-control border-warning shadow-sm" placeholder="0">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold text-dark">التخفيض (بالشهور)</label>
                        <input type="number" name="mois" value="{{ old('mois') }}" min="0" max="12" class="form-control border-warning shadow-sm" placeholder="0">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold text-dark">التخفيض (بالأيام)</label>
                        <input type="number" name="jours" value="{{ old('jours') }}" min="0" max="31" class="form-control border-warning shadow-sm" placeholder="0">
                    </div>

                    <div class="col-12 mt-2">
                        <p class="text-muted small">
                            <i class="fas fa-info-circle"></i> يمكنك ترك هذه الخانات فارغة إذا لم يكن هناك تخفيض مسجل حالياً.
                        </p>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-warning text-white fw-bold px-5 py-2 shadow-sm rounded-pill">
                        حفظ المعطيات الجديدة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
