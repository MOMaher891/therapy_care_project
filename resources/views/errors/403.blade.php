@extends('errors.layout')

@section('title', '403 - غير مصرح بالوصول | عيادة ثيرابي كير')

@section('content')
    <div class="error-badge badge-403">
        <span>🔒 صلاحية غير متوفرة</span>
        <span>• 403 Forbidden</span>
    </div>

    <div class="error-icon-box">
        🛡️
    </div>

    <h1 class="error-code">403</h1>
    <h2 class="error-title">عفواً، لا تملك الصلاحية الكافية للوصول</h2>
    
    <p class="error-description">
        هذه الصفحة أو الإجراء مخصص لمستوى صلاحيات آخر داخل نظام العيادة (مثل الطبيب المختص أو إدارة النظام).
        إذا كنت تعتقد أن هذا خطأ أو تحتاج للوصول، يرجى التنسيق مع إدارة العيادة.
    </p>

    <div class="error-actions">
        <a href="{{ url('/admin') }}" class="btn-primary">
            <span>🏠 العودة للوحة التحكم</span>
        </a>

        <button onclick="history.back()" class="btn-secondary">
            <span>↩️ الرجوع للصفحة السابقة</span>
        </button>

        <a href="{{ url('/') }}" class="btn-secondary">
            <span>🌐 الرئيسية</span>
        </a>
    </div>
@endsection
