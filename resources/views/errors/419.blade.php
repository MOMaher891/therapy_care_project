@extends('errors.layout')

@section('title', '419 - انتهت صلاحية الجلسة | عيادة ثيرابي كير')

@section('content')
    <div class="error-badge badge-419">
        <span>⏱️ مهلة الجلسة</span>
        <span>• 419 Page Expired</span>
    </div>

    <div class="error-icon-box">
        ⏳
    </div>

    <h1 class="error-code">419</h1>
    <h2 class="error-title">انتهت صلاحية الصفحة أو الجلسة الحالية</h2>
    
    <p class="error-description">
        يرجى تحديث الصفحة أو تسجيل الدخول مجدداً لإعادة تنشيط جلسة العمل الخاصة بك والمتابعة بأمان.
    </p>

    <div class="error-actions">
        <a href="{{ route('filament.admin.auth.login') }}" class="btn-primary">
            <span>🔑 تسجيل الدخول مجدداً</span>
        </a>

        <button onclick="window.location.reload()" class="btn-secondary">
            <span>🔄 تحديث الصفحة</span>
        </button>

        <a href="{{ url('/') }}" class="btn-secondary">
            <span>🌐 الرئيسية</span>
        </a>
    </div>
@endsection
