@extends('shared.app')

@section('title') تسجيل الدخول @endsection

@section('menu')
@endsection

@section('content')
<div>
    <h2>تسجيل الدخول</h2>
    <form action="{{ route('login.store')}}" method="POST">
        @csrf
            <div>
                <label for="email">البريد الالكتروني:</label>
                <input class="form-control" type="text" name="email" id="email" value="{{ old('email') }}" autofocus />
            </div>
            <div>
                <label for="password">كلمة المرور:</label>
                <input class="form-control" type="password" name="password" id="password" value="{{ old('password') }}" />
            </div>
            <br />
            <div>
                <button class="btn btn-warning">دخول</button>
            </div>
            <br />
            <div>
                <label for="remember">
                    <input type="checkbox" id="remember" name="remember" />
                    <span>تذكرني</span>
                </label>
            </div>
    </form>
</div>
@endsection
