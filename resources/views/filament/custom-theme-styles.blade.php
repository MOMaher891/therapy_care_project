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

    /* ==========================================================================
       1. Light Mode Styles
       ========================================================================== */
    html:not(.dark) body,
    html:not(.dark) .fi-layout,
    html:not(.dark) .fi-main {
        background-color: #F6F9F8 !important;
    }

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

    html:not(.dark) .fi-wi-stats-overview-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px -6px rgba(43, 90, 86, 0.09) !important;
        border-color: rgba(43, 90, 86, 0.2) !important;
    }

    html:not(.dark) .fi-topbar {
        background: rgba(255, 255, 255, 0.88) !important;
        backdrop-filter: blur(14px) !important;
        border-bottom: 1px solid rgba(43, 90, 86, 0.08) !important;
    }

    /* ==========================================================================
       Sidebar Styling (Light Mode)
       ========================================================================== */
    html:not(.dark) .fi-sidebar {
        background: #FFFFFF !important;
        border-inline-end: 1px solid rgba(43, 90, 86, 0.1) !important;
    }

    html:not(.dark) .fi-sidebar-group-btn {
        padding: 8px 12px !important;
        border-radius: 0.625rem !important;
        color: #475569 !important;
        font-weight: 700 !important;
        font-size: 0.875rem !important;
        transition: all 0.2s ease !important;
    }

    html:not(.dark) .fi-sidebar-group-btn:hover {
        background: rgba(46, 107, 101, 0.06) !important;
        color: #1F4E4A !important;
    }

    html:not(.dark) .fi-sidebar-item a,
    html:not(.dark) .fi-sidebar-item button {
        border-radius: 0.75rem !important;
        padding: 8px 12px !important;
        font-weight: 600 !important;
        color: #334155 !important;
        transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    html:not(.dark) .fi-sidebar-item a:hover,
    html:not(.dark) .fi-sidebar-item button:hover {
        background: rgba(46, 107, 101, 0.08) !important;
        color: #2E6B65 !important;
        transform: translateX(-3px) !important;
    }

    /* Light Active Sidebar Item */
    html:not(.dark) .fi-sidebar-item-active > a,
    html:not(.dark) .fi-sidebar-item-active > button {
        background: linear-gradient(135deg, #2E6B65 0%, #3B7A75 100%) !important;
        color: #FFFFFF !important;
        font-weight: 800 !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 4px 14px rgba(46, 107, 101, 0.35) !important;
        transform: none !important;
    }

    html:not(.dark) .fi-sidebar-item-active svg {
        color: #FFFFFF !important;
        filter: drop-shadow(0 0 4px rgba(255, 255, 255, 0.5)) !important;
    }

    /* ==========================================================================
       2. Modern Dark Mode Theme (Deep Psychological Slate & Emerald Glow)
       ========================================================================== */
    html.dark body,
    html.dark .fi-layout,
    html.dark .fi-main {
        background-color: #0A1114 !important;
        background-image: 
            radial-gradient(at 15% 15%, rgba(46, 107, 101, 0.12) 0px, transparent 50%),
            radial-gradient(at 85% 85%, rgba(224, 122, 95, 0.08) 0px, transparent 50%) !important;
        background-attachment: fixed !important;
        color: #E2E8F0 !important;
    }

    /* Dark Topbar (Navbar) */
    html.dark .fi-topbar {
        background: rgba(13, 22, 26, 0.85) !important;
        backdrop-filter: blur(16px) !important;
        border-bottom: 1px solid rgba(59, 122, 117, 0.22) !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
    }

    /* Dark Sidebar */
    html.dark .fi-sidebar {
        background: #0E181B !important;
        border-inline-end: 1px solid rgba(59, 122, 117, 0.22) !important;
        box-shadow: 4px 0 25px rgba(0, 0, 0, 0.3) !important;
    }

    /* Dark Sidebar Group Buttons */
    html.dark .fi-sidebar-group-btn {
        padding: 8px 12px !important;
        border-radius: 0.625rem !important;
        color: #94A3B8 !important;
        font-weight: 700 !important;
        font-size: 0.875rem !important;
        transition: all 0.2s ease !important;
    }

    html.dark .fi-sidebar-group-btn:hover {
        background: rgba(46, 107, 101, 0.14) !important;
        color: #E2E8F0 !important;
    }

    html.dark .fi-sidebar-group.fi-active .fi-sidebar-group-label {
        color: #5EEAD4 !important;
    }

    /* Dark Sidebar Items */
    html.dark .fi-sidebar-item a,
    html.dark .fi-sidebar-item button {
        border-radius: 0.75rem !important;
        padding: 8px 12px !important;
        font-weight: 600 !important;
        color: #CBD5E1 !important;
        transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    html.dark .fi-sidebar-item a:hover,
    html.dark .fi-sidebar-item button:hover {
        background: rgba(46, 107, 101, 0.2) !important;
        color: #5EEAD4 !important;
        transform: translateX(-3px) !important;
    }

    /* Dark Active Sidebar Item with Distinct Radiant Glow */
    html.dark .fi-sidebar-item-active > a,
    html.dark .fi-sidebar-item-active > button {
        background: linear-gradient(135deg, rgba(46, 107, 101, 0.6) 0%, rgba(20, 184, 166, 0.25) 100%) !important;
        color: #FFFFFF !important;
        font-weight: 800 !important;
        border: 1.5px solid #5EEAD4 !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 4px 20px -2px rgba(46, 107, 101, 0.6), 0 0 12px rgba(94, 234, 212, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.2) !important;
        transform: none !important;
        position: relative !important;
    }

    html.dark .fi-sidebar-item-active > a::after,
    html.dark .fi-sidebar-item-active > button::after {
        content: '';
        position: absolute;
        inset-inline-start: 0;
        top: 25%;
        bottom: 25%;
        width: 3.5px;
        background: #5EEAD4;
        border-radius: 9999px;
        box-shadow: 0 0 8px #5EEAD4;
    }

    html.dark .fi-sidebar-item-active svg {
        color: #5EEAD4 !important;
        filter: drop-shadow(0 0 8px rgba(94, 234, 212, 0.9)) !important;
        transform: scale(1.05);
    }

    /* Dark Cards & Sections */
    html.dark .fi-section,
    html.dark .fi-ta-ctn,
    html.dark .fi-wi-stats-overview-stat,
    html.dark .fi-wi-chart,
    html.dark .fi-fo-tabs,
    html.dark .fi-modal-window,
    html.dark .fi-fo-wizard {
        background-color: #121F23 !important;
        border: 1px solid rgba(59, 122, 117, 0.22) !important;
        border-radius: 1.25rem !important;
        box-shadow: 0 8px 30px -4px rgba(0, 0, 0, 0.5), 0 2px 8px -1px rgba(0, 0, 0, 0.3) !important;
        color: #F1F5F9 !important;
        transition: all 0.25s ease-in-out;
    }

    /* Stats Overview Card Dark Hover */
    html.dark .fi-wi-stats-overview-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 32px -6px rgba(0, 0, 0, 0.6), 0 0 20px rgba(59, 122, 117, 0.25) !important;
        border-color: rgba(94, 234, 212, 0.4) !important;
    }

    html.dark .fi-wi-stats-overview-stat-value {
        color: #FFFFFF !important;
    }

    html.dark .fi-wi-stats-overview-stat-label {
        color: #94A3B8 !important;
    }

    /* Dark Table & Grid */
    html.dark .fi-ta-table thead,
    html.dark .fi-ta-table thead tr,
    html.dark .fi-ta-table thead th,
    html.dark .fi-ta-header-cell,
    html.dark .fi-ta-actions-header-cell,
    html.dark .fi-ta-actions-cell,
    html.dark .fi-ta-selection-cell {
        background-color: transparent !important;
        color: #94A3B8 !important;
        border-bottom: 1px solid rgba(59, 122, 117, 0.2) !important;
    }

    html.dark .fi-ta-row {
        border-bottom: 1px solid rgba(59, 122, 117, 0.12) !important;
        background-color: transparent !important;
    }

    html.dark .fi-ta-row td {
        background-color: transparent !important;
    }

    html.dark .fi-ta-row:hover,
    html.dark .fi-ta-row:hover td {
        background-color: rgba(46, 107, 101, 0.12) !important;
    }

    html.dark .fi-ta-content {
        color: #E2E8F0 !important;
    }

    /* Dark Dropdowns & Menus */
    html.dark .fi-dropdown-panel {
        background-color: #111D21 !important;
        border: 1px solid rgba(59, 122, 117, 0.28) !important;
        box-shadow: 0 14px 35px rgba(0, 0, 0, 0.65) !important;
        border-radius: 1rem !important;
    }

    html.dark .fi-dropdown-list-item {
        color: #CBD5E1 !important;
    }

    html.dark .fi-dropdown-list-item:hover,
    html.dark .fi-dropdown-list-item:focus {
        background-color: rgba(46, 107, 101, 0.22) !important;
        color: #5EEAD4 !important;
    }

    /* Dark Form Inputs & Selects */
    html.dark .fi-input-wrp {
        background-color: #15252A !important;
        border: 1px solid rgba(59, 122, 117, 0.3) !important;
        border-radius: 0.75rem !important;
        color: #F8FAFC !important;
    }

    html.dark .fi-input-wrp:focus-within {
        border-color: #34D399 !important;
        box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.2) !important;
    }

    html.dark .fi-input-wrp input,
    html.dark .fi-input-wrp select,
    html.dark .fi-input-wrp textarea,
    html.dark .fi-select-input,
    html.dark .fi-input {
        background-color: transparent !important;
        border: none !important;
        box-shadow: none !important;
        color: #F8FAFC !important;
    }

    html.dark select:not(.fi-select-input),
    html.dark input:not(.fi-input),
    html.dark textarea:not(.fi-input) {
        background-color: #15252A !important;
        border: 1px solid rgba(59, 122, 117, 0.3) !important;
        border-radius: 0.75rem !important;
        color: #F8FAFC !important;
    }

    html.dark select option {
        background-color: #15252A !important;
        color: #F8FAFC !important;
    }

    /* Dark Mode Select & Choices.js Dropdown Styling */
    html.dark .choices__list--dropdown,
    html.dark .choices__list[aria-expanded] {
        background-color: #111D21 !important;
        border: 1px solid rgba(59, 122, 117, 0.35) !important;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.7) !important;
        border-radius: 0.75rem !important;
        color: #E2E8F0 !important;
        z-index: 100 !important;
    }

    html.dark .choices__list--dropdown .choices__item,
    html.dark .choices__list[aria-expanded] .choices__item {
        color: #CBD5E1 !important;
        font-size: 0.925rem !important;
    }

    html.dark .choices__list--dropdown .choices__item--selectable.is-highlighted,
    html.dark .choices__list--dropdown .choices__item--selectable:hover,
    html.dark .choices__list[aria-expanded] .choices__item--selectable.is-highlighted {
        background-color: rgba(46, 107, 101, 0.3) !important;
        color: #5EEAD4 !important;
    }

    html.dark .choices__list--dropdown .choices__input {
        background-color: #0E181B !important;
        border: 1px solid rgba(59, 122, 117, 0.3) !important;
        border-radius: 0.5rem !important;
        color: #F8FAFC !important;
        margin-bottom: 6px !important;
    }

    html.dark .choices__placeholder {
        color: #64748B !important;
    }

    /* Dark Custom Sub-pages (Financial Report, Manage Cache, Doctor Profile) */
    html.dark div[style*="background: #ffffff"],
    html.dark div[style*="background: rgb(255, 255, 255)"],
    html.dark div[style*="background: #F8FAFC"],
    html.dark div[style*="background: #F1F5F9"] {
        background-color: #121F23 !important;
        border-color: rgba(59, 122, 117, 0.2) !important;
        color: #F1F5F9 !important;
    }

    html.dark button[style*="background: #F8FAFC"],
    html.dark button[style*="background: rgb(248, 250, 252)"] {
        background: #17272C !important;
        color: #94A3B8 !important;
        border-color: rgba(59, 122, 117, 0.25) !important;
    }
    
    html.dark button[style*="background: #F8FAFC"]:hover,
    html.dark button[style*="background: rgb(248, 250, 252)"]:hover {
        background: #1C3238 !important;
        color: #5EEAD4 !important;
        border-color: rgba(94, 234, 212, 0.4) !important;
    }

    html.dark h3[style*="color: #1E293B"],
    html.dark h2[style*="color: #1E293B"],
    html.dark h4[style*="color: #1E293B"],
    html.dark span[style*="color: #1E293B"],
    html.dark strong[style*="color: #1E293B"] {
        color: #F8FAFC !important;
    }

    html.dark p[style*="color: #64748B"],
    html.dark span[style*="color: #64748B"],
    html.dark small[style*="color: #64748B"],
    html.dark label[style*="color: #475569"] {
        color: #94A3B8 !important;
    }

    /* Patient Clinical History Modal in Dark Mode */
    html.dark div[style*="background: rgba(46, 107, 101, 0.07)"] {
        background: rgba(46, 107, 101, 0.2) !important;
        border-color: rgba(94, 234, 212, 0.3) !important;
    }
    html.dark span[style*="color: #1F4E4A"] {
        color: #5EEAD4 !important;
    }
    html.dark div[style*="background: #F1F5F9"] {
        background: #17272C !important;
        color: #CBD5E1 !important;
    }
    html.dark strong[style*="color: #0F766E"] {
        color: #34D399 !important;
    }

    /* ==========================================================================
       Tooltip Word-Wrap & Clean Styling
       ========================================================================== */
    .tippy-box,
    [data-tippy-root] .tippy-box,
    .fi-tooltip {
        max-width: 320px !important;
        font-family: 'Tajawal', sans-serif !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        line-height: 1.4 !important;
        border-radius: 8px !important;
        box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.4) !important;
    }

    .tippy-content,
    [data-tippy-root] .tippy-content {
        white-space: normal !important;
        word-break: normal !important;
        direction: rtl !important;
        text-align: right !important;
        padding: 6px 12px !important;
        line-height: 1.4 !important;
    }

    /* ==========================================================================
       3. Navbar Theme Toggle Button & Profile Picture Theme Icon
       ========================================================================== */
    .therapy-theme-toggle-container {
        display: inline-flex;
        align-items: center;
        margin-inline-end: 12px;
    }

    .therapy-nav-theme-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        user-select: none;
        outline: none;
    }

    /* Light mode state for the button */
    html:not(.dark) .therapy-nav-theme-btn {
        background: linear-gradient(135deg, #FFFFFF 0%, #F1F5F9 100%);
        color: #1E293B;
        border: 1px solid rgba(46, 107, 101, 0.18);
        box-shadow: 0 2px 8px rgba(46, 107, 101, 0.08);
    }

    html:not(.dark) .therapy-nav-theme-btn:hover {
        background: #FFFFFF;
        border-color: #2E6B65;
        box-shadow: 0 4px 14px rgba(46, 107, 101, 0.16);
        transform: translateY(-1px);
    }

    /* Dark mode state for the button */
    html.dark .therapy-nav-theme-btn {
        background: linear-gradient(135deg, #15252A 0%, #0E181B 100%);
        color: #E2E8F0;
        border: 1px solid rgba(94, 234, 212, 0.28);
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.06);
    }

    html.dark .therapy-nav-theme-btn:hover {
        background: #172B31;
        border-color: #5EEAD4;
        box-shadow: 0 4px 18px rgba(94, 234, 212, 0.2);
        transform: translateY(-1px);
    }

    .therapy-theme-icon-box {
        width: 22px;
        height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    html:not(.dark) .therapy-theme-icon-box {
        background: #FEF3C7;
        color: #D97706;
    }

    html.dark .therapy-theme-icon-box {
        background: rgba(94, 234, 212, 0.18);
        color: #5EEAD4;
        box-shadow: 0 0 10px rgba(94, 234, 212, 0.3);
    }

    .therapy-theme-icon-box .theme-svg {
        width: 14px;
        height: 14px;
    }

    .therapy-theme-text {
        letter-spacing: -0.01em;
        font-family: 'Tajawal', sans-serif;
    }

    .therapy-theme-indicator-dot {
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .therapy-theme-indicator-dot.is-light {
        background: #F59E0B;
        box-shadow: 0 0 6px #F59E0B;
    }

    .therapy-theme-indicator-dot.is-dark {
        background: #34D399;
        box-shadow: 0 0 8px #34D399;
    }

    /* ==========================================================================
       4. Dark Theme Icon & Aura INSIDE / ON the Profile Picture Trigger
       ========================================================================== */
    .fi-topbar .fi-user-menu-trigger {
        position: relative !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 9999px !important;
        padding: 3px !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    /* Light Mode Profile Picture Frame */
    html:not(.dark) .fi-topbar .fi-user-menu-trigger {
        border: 2px solid rgba(46, 107, 101, 0.25) !important;
        background: #FFFFFF !important;
        box-shadow: 0 2px 10px rgba(46, 107, 101, 0.1) !important;
    }

    html:not(.dark) .fi-topbar .fi-user-menu-trigger:hover {
        border-color: #2E6B65 !important;
        transform: scale(1.06);
        box-shadow: 0 4px 16px rgba(46, 107, 101, 0.2) !important;
    }

    /* Dark Mode Profile Picture Frame & Radiant Glowing Ring */
    html.dark .fi-topbar .fi-user-menu-trigger {
        border: 2px solid rgba(94, 234, 212, 0.45) !important;
        background: #111D21 !important;
        box-shadow: 0 0 14px rgba(94, 234, 212, 0.25), 0 2px 8px rgba(0, 0, 0, 0.5) !important;
    }

    html.dark .fi-topbar .fi-user-menu-trigger:hover {
        border-color: #5EEAD4 !important;
        transform: scale(1.06);
        box-shadow: 0 0 22px rgba(94, 234, 212, 0.45), 0 4px 14px rgba(0, 0, 0, 0.6) !important;
    }

    /* Floating Theme Badge directly ON the Profile Picture */
    .fi-topbar .fi-user-menu-trigger::after {
        content: '';
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 17px;
        height: 17px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #FFFFFF;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
        background-size: 10px 10px;
        background-position: center;
        background-repeat: no-repeat;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 20;
    }

    /* Light mode badge icon on avatar (Golden Sun) */
    html:not(.dark) .fi-topbar .fi-user-menu-trigger::after {
        background-color: #F59E0B;
        border-color: #FFFFFF;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%23ffffff'%3E%3Cpath fill-rule='evenodd' d='M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z' clip-rule='evenodd'/%3E%3C/svg%3E");
    }

    /* Dark mode badge icon on avatar (Cyan-Emerald Glowing Crescent Moon) */
    html.dark .fi-topbar .fi-user-menu-trigger::after {
        background-color: #0E181B;
        border-color: #5EEAD4;
        box-shadow: 0 0 8px rgba(94, 234, 212, 0.6);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%235EEAD4'%3E%3Cpath d='M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z'/%3E%3C/svg%3E");
    }

    /* ==========================================================================
       5. Buttons & Badges Enhancement
       ========================================================================== */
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
    
    html:not(.dark) ::-webkit-scrollbar-track {
        background: #F0F4F3;
    }
    html:not(.dark) ::-webkit-scrollbar-thumb {
        background: #CBDAD6;
        border-radius: 9999px;
    }
    html:not(.dark) ::-webkit-scrollbar-thumb:hover {
        background: #3B7A75;
    }

    html.dark ::-webkit-scrollbar-track {
        background: #0B1315;
    }
    html.dark ::-webkit-scrollbar-thumb {
        background: #1C3338;
        border-radius: 9999px;
    }
    html.dark ::-webkit-scrollbar-thumb:hover {
        background: #3B7A75;
    }
</style>

<script>
    (function () {
        function setupSidebarAccordion() {
            if (!window.Alpine) {
                document.addEventListener('alpine:init', setupSidebarAccordion, { once: true });
                return;
            }

            const sidebar = window.Alpine.store('sidebar');
            if (!sidebar) {
                setTimeout(setupSidebarAccordion, 50);
                return;
            }

            if (sidebar._accordionSetup) return;
            sidebar._accordionSetup = true;

            function getAllGroupLabels() {
                return Array.from(document.querySelectorAll('.fi-sidebar-group[data-group-label]'))
                    .map(el => el.getAttribute('data-group-label'))
                    .filter(Boolean);
            }

            // Accordion: when opening a group, collapse all other groups
            sidebar.toggleCollapsedGroup = function (label) {
                const isCollapsed = this.groupIsCollapsed(label);
                if (isCollapsed) {
                    const allGroups = getAllGroupLabels();
                    this.collapsedGroups = allGroups.filter(g => g !== label);
                } else {
                    if (!this.collapsedGroups.includes(label)) {
                        this.collapsedGroups = this.collapsedGroups.concat(label);
                    }
                }
            };

            // On initial load & navigation: keep only active group open, otherwise all collapsed
            function syncSidebarState() {
                const allGroups = getAllGroupLabels();
                if (!allGroups.length) return;

                const activeGroupEl = document.querySelector('.fi-sidebar-group.fi-active[data-group-label]');
                const activeLabel = activeGroupEl ? activeGroupEl.getAttribute('data-group-label') : null;

                if (activeLabel) {
                    sidebar.collapsedGroups = allGroups.filter(g => g !== activeLabel);
                } else {
                    sidebar.collapsedGroups = allGroups;
                }
            }

            setTimeout(syncSidebarState, 60);
            document.addEventListener('livewire:navigated', () => {
                setTimeout(syncSidebarState, 60);
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', setupSidebarAccordion);
        } else {
            setupSidebarAccordion();
        }
    })();
</script>
