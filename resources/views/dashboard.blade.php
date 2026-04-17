@extends('shared.app')

@section('title') لوحة التحكم @endsection

@section('menu')
    <ul class="nav flex-column p-0 m-0" style="list-style: none;">
        <li class="mb-3">
            <a href="{{ route('detenus.index') }}" class="btn btn-light w-100 text-end shadow sm-3 border-right-primary">
             لائحة المعتقلين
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
<div class="welcome-card shadow-sm p-4" style="background: white; border-radius: 10px; border-right: 5px solid #c5a059;">

    <div class="text-center p-3 mb-4 text-white rounded" style="background-color: #324969;">
        <h4 class="m-0">إحصائيات النظام</h4>
    </div>

    <div class="card mb-4 border-0 shadow-sm" style="background-color: #f8f9fa;">
        <div class="card-header bg-white border-bottom-0 pt-3">
            <h5 class="fw-bold" style="color: #324969; border-right: 4px solid #c5a059; padding-right: 10px;">الوضعية الجنائية</h5>
        </div>
        <div class="card-body">
            <div class="row g-3 text-center">
                <div class="col-md-4">
                    <div class="p-3 bg-white border rounded shadow-sm" style="border-top: 5px solid #0ea816 !important;">
                        <small class="text-muted d-block mb-2">مستأنف</small>
                        <h2 class="fw-bold m-0" style="color: #0ea522;">{{ $countMustanaf }}</h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-white border rounded shadow-sm" style="border-top: 5px solid #c5a059 !important;">
                        <small class="text-muted d-block mb-2">ناقض</small>
                        <h2 class="fw-bold m-0" style="color: #c5a059;">{{ $countNaqis }}</h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-white border rounded shadow-sm" style="border-top: 5px solid #8f0e0e !important;">
                        <small class="text-muted d-block mb-2">محكوم نهائي</small>
                        <h2 class="fw-bold m-0" style="color: #971919;">{{ $countNiha2i }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="background-color: #f8f9fa;">
        <div class="card-header bg-white border-bottom-0 pt-3">
            <h5 class="fw-bold" style="color: #324969; border-right: 4px solid #c5a059; padding-right: 10px;">حالة العود</h5>
        </div>
        <div class="card-body">
            <div class="row g-3 text-center">
                <div class="col-md-6">
                    <div class="p-3 bg-white border rounded shadow-sm" style="border-top: 5px solid #5e1192 !important;">
                        <small class="text-muted d-block mb-2">مبتدئ</small>
                        <h2 class="fw-bold m-0" style="color: #6323a0;">{{ $countMobtadi }}</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-white border rounded shadow-sm" style="border-top: 5px solid #0d4fb3 !important;">
                        <small class="text-muted d-block mb-2">عائد</small>
                        <h2 class="fw-bold m-0" style="color: #1a52a1;">{{ $countA2id }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
