@extends('shared.app')

@section('title')حساب
@endsection

@section('menu')
    <ul class="nav flex-column p-0 m-0" style="list-style: none;">
        @if(auth()->user() && auth()->user()->role === 'admin')
        <li class="mb-3">
            <a href="{{ route('dashboard') }}" class="btn btn-light w-100 text-end shadow sm-3 border-right-primary">
             الإحصاء
            </a>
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
<div>
    <h2>حساب جديد</h2>
    <form action="/register" method="POST">
        @csrf
        <div>
            <label for="name">الاسم:</label>
            <input class="form-control" type="text" name="name" id="name" value="{{ old('name')}}" autofocus/>
        </div>
        <div>
            <label for="email">البريد الالكتروني:</label>
            <input class="form-control" type="email" name="email" id="email" value="{{ old('email')}}" autofocus/>
        </div>
        <div>
            <label for="role">الدور:</label>
            <select class="form-control" name="role" id="role">
                <option value="admin">مدير</option>
                <option value="user">موظف</option>
            </select>
        </div>
        <div>
            <label for="password">كلمة المرور:</label>
            <input class="form-control" type="password" name="password" id="password" value="{{ old('password')}}"/>
        </div>
        <div>
            <label for="password_confirmation">تأكيد كلمة المرور:</label>
            <input class="form-control" type="password" name="password_confirmation" id="password_confirmation" value="{{ old('password_confirmation')}}"/>
        </div>
        <div>
            <button class="btn btn-warning">حفظ</button>
        </div>
</div>
@endsection
