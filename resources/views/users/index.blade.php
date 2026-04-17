@extends('shared.app')

@section('title')قائمة مستخدمي النظام
@endsection

@section('menu')
    <ul class="nav flex-column p-0 m-0" style="list-style: none;">
        <li class="mb-3">
            <a href="{{ route('dashboard') }}" class="btn btn-light w-100 text-end shadow sm-3 border-right-primary">
             الإحصاء
            </a>
        </li>
        <li class="mb-3">
            <a href="{{ route('detenus.index') }}" class="btn btn-light w-100 text-end shadow sm-3 border-right-primary">
             لائحة المعتقلين
            </a>
        </li>
        <li class="mb-3">
            <a href="{{ route('register.create') }}" class="btn btn-light w-100 text-end shadow sm-3 border-right-primary">
             إضافة موظف جديد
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
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header text-white text-center" style="background-color: #324969; border-bottom: 4px solid #c5a059;">
            <h5 class="mb-0">قائمة مستخدمي النظام</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-active">
                    <tr>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الدور (Role)</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role == 'admin')
                                <span class="badge bg-danger">مدير</span>
                            @else
                                <span class="badge bg-info text-dark">موظف</span>
                            @endif
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="text-success">نشط</span>
                            @else
                                <span class="text-secondary">معطل</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <form action="{{ route('users.toggle', $user->id) }}" method="POST" class="me-2">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-warning' : 'btn-success' }}">
                                        {{ $user->is_active ? 'تعطيل' : 'تفعيل' }}
                                    </button>
                                </form>

                                @if($user->id != auth()->id())
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('هل أنتِ متأكدة؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
