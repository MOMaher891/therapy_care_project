<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
    :root {
        --font-family-base: 'Tajawal', system-ui, -apple-system, sans-serif;
    }

    body, 
    .fi-main, 
    .fi-sidebar, 
    .fi-topbar,
    .fi-body,
    input, 
    button, 
    select, 
    textarea {
        font-family: 'Tajawal', sans-serif !important;
        letter-spacing: -0.01em;
    }

    /* Light Modern Clean Canvas Background */
    html:not(.dark) body,
    html:not(.dark) .fi-layout,
    html:not(.dark) .fi-main {
        background-color: #F6F9F8 !important;
    }

    /* Premium Modern Cards */
    html:not(.dark) .fi-section,
    html:not(.dark) .fi-ta-ctn,
    html:not(.dark) .fi-wi-stats-overview-stat,
    html:not(.dark) .fi-wi-chart,
    html:not(.dark) .fi-fo-tabs {
        background-color: #ffffff !important;
        border: 1px solid rgba(43, 90, 86, 0.08) !important;
        border-radius: 1.25rem !important;
        box-shadow: 0 4px 20px -4px rgba(27, 46, 44, 0.04), 0 2px 6px -1px rgba(27, 46, 44, 0.02) !important;
        transition: all 0.25s ease-in-out;
    }

    /* Stats Overview Card Hover Effect */
    html:not(.dark) .fi-wi-stats-overview-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px -6px rgba(43, 90, 86, 0.09) !important;
        border-color: rgba(43, 90, 86, 0.2) !important;
    }

    /* Modern Topbar */
    html:not(.dark) .fi-topbar {
        background: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: blur(12px) !important;
        border-bottom: 1px solid rgba(43, 90, 86, 0.08) !important;
    }

    /* Modern Sidebar */
    html:not(.dark) .fi-sidebar {
        background: #ffffff !important;
        border-inline-end: 1px solid rgba(43, 90, 86, 0.08) !important;
    }

    /* Active Sidebar Navigation Item */
    html:not(.dark) .fi-sidebar-item-active > a,
    html:not(.dark) .fi-sidebar-item-active > button {
        background: linear-gradient(135deg, rgba(59, 122, 117, 0.12) 0%, rgba(59, 122, 117, 0.06) 100%) !important;
        color: #1F4E4A !important;
        font-weight: 700 !important;
        border-radius: 0.875rem !important;
    }

    html:not(.dark) .fi-sidebar-item-active svg {
        color: #2E6B65 !important;
    }

    /* Buttons Enhancement */
    .fi-btn-primary {
        background: linear-gradient(135deg, #2E6B65 0%, #3B7A75 100%) !important;
        box-shadow: 0 4px 14px rgba(46, 107, 101, 0.25) !important;
        border-radius: 0.75rem !important;
        font-weight: 700 !important;
        transition: all 0.2s ease !important;
    }

    .fi-btn-primary:hover {
        box-shadow: 0 6px 20px rgba(46, 107, 101, 0.35) !important;
        transform: translateY(-1px);
    }

    /* Badges Pill Shapes */
    .fi-badge {
        border-radius: 9999px !important;
        font-weight: 600 !important;
        padding: 0.25rem 0.75rem !important;
    }

    /* Modern Scrollbars */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    ::-webkit-scrollbar-track {
        background: #F0F4F3;
    }
    ::-webkit-scrollbar-thumb {
        background: #CBDAD6;
        border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #3B7A75;
    }
</style>
