@extends('errors.layout')

@section('title', '404 - الصفحة غير موجودة | عيادة ثيرابي كير')

@section('content')
    <div class="error-badge badge-404">
        <span>🔍 رابط غير موجود</span>
        <span>• 404 Not Found</span>
    </div>

    <div class="error-icon-box">
        🧭
    </div>

    <h1 class="error-code">404</h1>
    <h2 class="error-title">عفواً، الصفحة التي تبحث عنها غير موجودة</h2>
    
    <p class="error-description">
        يبدو أن الرابط الذي حاولت الوصول إليه قد تم نقله أو تغييره، أو ربما تمت كتابة العنوان بشكل غير دقيق.
    </p>

    <div class="error-actions">
        <a href="{{ url('/admin') }}" class="btn-primary">
            <span>🏠 لوحة التحكم</span>
        </a>

        <a href="{{ url('/') }}" class="btn-secondary">
            <span>🌐 الصفحة الرئيسية للعيادة</span>
        </a>

        <button onclick="history.back()" class="btn-secondary">
            <span>↩️ الرجوع للخلف</span>
        </button>
    </div>
@endsection
