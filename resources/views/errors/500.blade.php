@extends('errors.layout')

@section('title', '500 - حدث خطأ غير متوقع | عيادة ثيرابي كير')

@section('content')
    <div class="error-badge badge-500">
        <span>⚠️ خطأ في الخادم</span>
        <span>• 500 Server Error</span>
    </div>

    <div class="error-icon-box">
        ⚙️
    </div>

    <h1 class="error-code">500</h1>
    <h2 class="error-title">حدث خطأ غير متوقع أثناء معالجة الطلب</h2>
    
    <p class="error-description">
        واجه الخادم مشكلة تقنية مؤقتة أثناء تنفيذ العملية. يمكنك إعادة المحاولة الآن أو الرجوع إلى لوحة التحكم.
    </p>

    <div class="error-actions">
        <button onclick="window.location.reload()" class="btn-primary">
            <span>🔄 إعادة المحاولة</span>
        </button>

        <a href="{{ url('/admin') }}" class="btn-secondary">
            <span>🏠 لوحة التحكم</span>
        </a>

        <a href="{{ url('/') }}" class="btn-secondary">
            <span>🌐 الرئيسية</span>
        </a>
    </div>
@endsection
