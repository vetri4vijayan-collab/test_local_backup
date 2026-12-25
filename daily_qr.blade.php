@extends('layouts/blankLayout')

@section('title', 'Daily Attendance')

@section('content')
 
@php
    $kiosk = array_merge([
        'theme_key' => 'default',
        'theme_title' => 'Daily Attendance',
        'seasonal_message' => '',
        'primary_color' => '#8F1D1D',
        'secondary_color' => '#B52B25',
        'accent_color' => '#D97707',
        'page_background' => '#F4F6F9',
        'card_background' => '#FFFFFF',
        'text_color' => '#172033',
        'muted_color' => '#6B7280',
        'animation_enabled' => 0,
        'animation_style' => 'none',
        'flip_clock_enabled' => 0,
        'birthday_wish_enabled' => 1,
        'birthday_duration_seconds' => 10,
        'attendance_effects_enabled' => 1,
    ], $kioskSettings ?? []);

    $kioskThemeKey = in_array($kiosk['theme_key'], ['default', 'christmas', 'newyear', 'custom'], true)
        ? $kiosk['theme_key']
        : 'default';

    $kioskInitialSettings = [
        'theme_key' => $kioskThemeKey,
        'theme_title' => $kiosk['theme_title'],
        'seasonal_message' => $kiosk['seasonal_message'],
        'primary_color' => $kiosk['primary_color'],
        'secondary_color' => $kiosk['secondary_color'],
        'accent_color' => $kiosk['accent_color'],
        'page_background' => $kiosk['page_background'],
        'card_background' => $kiosk['card_background'],
        'text_color' => $kiosk['text_color'],
        'muted_color' => $kiosk['muted_color'],
        'animation_enabled' => (bool) $kiosk['animation_enabled'],
        'animation_style' => $kiosk['animation_style'],
        'flip_clock_enabled' => (bool) $kiosk['flip_clock_enabled'],
        'birthday_wish_enabled' => (bool) $kiosk['birthday_wish_enabled'],
        'birthday_duration_seconds' => (int) $kiosk['birthday_duration_seconds'],
        'attendance_effects_enabled' => (bool) $kiosk['attendance_effects_enabled'],
    ];
@endphp

  <!-- Design System Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

  <style data-stitch-css-vh="86a806565dd0066b===" >
      /* DESIGN SYSTEM TOKENS &amp; TYPOGRAPHY  */
      :root {
        --brand-crimson: #8F1D1D;
        --brand-amber: #D97707;

        --surface: #F7F3EE;
        --surface-lowest: #FFFFFF;
        --surface-low: #F3EDE6;
        --surface-container: #EBE3DA;
        --surface-high: #E2D8CD;

        --on-surface: #1C1917;
        --on-surface-variant: #57534E;
        --outline: #78716C;
        --outline-variant: #E5DDD3;

        --primary: #6E0009;
        --on-primary: #FFFFFF;
        --primary-container: #8F1D1D;
        --on-primary-container: #FFEDEB;

        --secondary: #904D00;
        --on-secondary: #FFFFFF;
        --secondary-container: #FFEDE3;
        --on-secondary-container: #4D2600;

        --tertiary: #00384D;
        --on-tertiary: #FFFFFF;

        --success: #006E2D;
        --success-container: #DCFCE7;
        --on-success-container: #003914;

        --warning: #904D00;
        --warning-container: #FFEDE3;
        --on-warning-container: #4D2600;

        --error: #BF0715;
        --error-container: #FFDAD6;
        --on-error-container: #410002;

        --kiosk-header-bg: #8F1D1D;
        --kiosk-surface-tint: #F7F3EE;
        --kiosk-accent: #8F1D1D;

        --font-display: &#34;Red Hat Text&#34;, system-ui, sans-serif;
        --font-body: &#34;Instrument Sans&#34;, system-ui, sans-serif;
        --font-mono: &#34;Red Hat Mono&#34;, monospace;
      }

      [data-theme=&#34;default&#34;] {
        --kiosk-header-bg: #8F1D1D;
        --kiosk-surface-tint: #F7F3EE;
        --kiosk-accent: #8F1D1D;
      }

      [data-theme=&#34;christmas&#34;] {
        --kiosk-header-bg: linear-gradient(135deg, #6E0009 0%, #8F1D1D 55%, #14532D 100%);
        --kiosk-surface-tint: #FBF7F2;
        --kiosk-accent: #14532D;
      }

      [data-theme=&#34;newyear&#34;] {
        --kiosk-header-bg: linear-gradient(135deg, #1E1B4B 0%, #312E81 55%, #78350F 100%);
        --kiosk-surface-tint: #F6F5FA;
        --kiosk-accent: #B45309;
      }

      [data-theme=&#34;newyear&#34;] .christmas-only,
      [data-theme=&#34;christmas&#34;] .newyear-only,
      [data-theme=&#34;default&#34;] .christmas-only,
      [data-theme=&#34;default&#34;] .newyear-only {
        display: none !important;
      }

      [hidden] {
        display: none !important;
      }

      #qr_page_body {
        font-family: var(--font-body);
        color: var(--on-surface);
        background-color: var(--kiosk-surface-tint);
        min-height: 100vh;
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
      }

      .material-symbols-outlined {
        display: inline-block;
        width: 1em;
        height: 1em;
        line-height: 1 !important;
        box-sizing: content-box;
        overflow: hidden;
        white-space: nowrap;
        direction: ltr;
        vertical-align: middle;
      }

      /* Typography Tokens */
      .token-headline-md {
        font-family: var(--font-display);
        font-size: 1.375rem;
        line-height: 1.25;
        font-weight: 700;
        letter-spacing: -0.015em;
      }

      .token-title-md {
        font-family: var(--font-display);
        font-size: 1rem;
        line-height: 1.35;
        font-weight: 600;
      }

      .token-body-sm {
        font-family: var(--font-body);
        font-size: 0.8125rem;
        line-height: 1.45;
        font-weight: 400;
      }

      .token-label-sm {
        font-family: var(--font-body);
        font-size: 0.6875rem;
        line-height: 1.2;
        font-weight: 600;
        letter-spacing: 0.04em;
      }

      .token-mono-lg {
        font-family: var(--font-mono);
        font-size: 1.125rem;
        line-height: 1;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
      }

      .token-mono-md {
        font-family: var(--font-mono);
        font-size: 0.9375rem;
        line-height: 1;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
      }

      /* =========================================================
        HEADER &amp; SINGLE-ROW NAVBAR
      ========================================================== */
      .attendance-header {
        background: var(--kiosk-header-bg);
        color: var(--on-primary);
        border-bottom: 1px solid var(--outline-variant);
        padding: 0.875rem 1.25rem;
        position: relative;
      }

      .header-inner {
        max-width: 1024px;
        margin: 0 auto;
      }

      .brand-logo-box {
        background-color: var(--surface-lowest);
        padding: 0.4rem 0.75rem;
        border-radius: 0.5rem;
        box-shadow: 0 2px 6px rgba(28, 25, 23, 0.12);
      }

      .brand-logo-img {
        height: 1.875rem;
        width: auto;
        object-fit: contain;
        display: block;
      }

      .festival-pill {
        background-color: var(--surface-lowest);
        padding: 0.25rem 0.625rem;
        border-radius: 999px;
        font-size: 0.6875rem;
        font-weight: 600;
      }

      .festival-pill.is-christmas { color: var(--primary); }
      .festival-pill.is-newyear { color: var(--secondary); }

      .header-subtitle {
        color: var(--on-primary-container);
      }

      /* Frosted Burgundy-Charcoal Clock Bar */
      .christmas-clock-card {
        background: linear-gradient(135deg, rgba(28, 25, 23, 0.58) 0%, rgba(110, 0, 9, 0.78) 100%);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 0.75rem;
        padding: 0.45rem 0.75rem;
        box-shadow: 0 10px 24px -6px rgba(28, 25, 23, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.18);
      }

      .calendar-divider {
        border-right: 1px solid rgba(255, 255, 255, 0.2);
        padding-right: 0.75rem;
      }

      .desk-calendar-leaf {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 0.5rem;
        background-color: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
      }

      .desk-calendar-month {
        background-color: var(--primary);
        color: var(--on-primary);
        font-size: 0.625rem;
        font-weight: 700;
        padding: 0.15rem 0;
        line-height: 1;
        text-align: center;
        text-transform: uppercase;
      }

      /* 3D Split-Flap Ivory Clock Cards */
      .flip-unit-card {
        width: 2.35rem;
        height: 2.15rem;
        border-radius: 0.375rem;
        border: 1px solid var(--outline-variant);
        perspective: 320px;
        background: linear-gradient(180deg, #FFFFFF 0%, #FFFFFF 49%, #F3EDE6 51%, #FBF7F2 100%);
        box-shadow: 0 4px 10px rgba(28, 25, 23, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.9);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .flip-unit-card::after {
        content: &#34;&#34;;
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        height: 1px;
        background: rgba(28, 25, 23, 0.14);
        pointer-events: none;
      }

      .flip-unit-label {
        font-size: 0.625rem;
        color: var(--on-primary-container);
        letter-spacing: 0.05em;
      }

      .ampm-pill {
        background-color: var(--surface-lowest);
        color: var(--on-surface);
        padding: 0.2rem 0.45rem;
        border-radius: 0.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
      }

      /* Fairy Lights Garland */
      .fairy-garland {
        max-width: 1024px;
        margin: 0 auto;
        padding: 0.5rem 1rem 0;
      }

      .fairy-bulb {
        width: 0.625rem;
        height: 0.625rem;
        border-radius: 50%;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
      }

      .bulb-crimson { background-color: var(--error-container); }
      .bulb-amber { background-color: var(--warning-container); }
      .bulb-green { background-color: var(--success-container); }
      .bulb-white { background-color: var(--surface-lowest); }

      /* =========================================================
        MAIN VERTICAL KIOSK STAGE
      ========================================================== */
      .attendance-main {
        max-width: 768px;
        width: 100%;
        margin: 0 auto;
        padding: 1.125rem 1.25rem;
      }

      .kiosk-card {
        /* background-color: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 0.875rem;
        box-shadow: 0 1px 4px rgba(28, 25, 23, 0.05); */
      }

      .kiosk-card-filled {
        background-color: var(--secondary-container);
        border: 1px solid var(--outline-variant);
        border-radius: 0.875rem;
      }

      .text-muted-warm {
        color: var(--on-surface-variant) !important;
      }

      /* Badges &amp; Buttons */
      .btn-preview-checkin {
        background-color: var(--surface-low);
        color: var(--on-surface);
        border: 1px solid var(--outline-variant);
        border-radius: 999px;
        padding: 0.3rem 0.75rem;
        transition: background-color 0.2s ease;
      }

      .btn-preview-checkin:hover {
        background-color: var(--surface-container);
        color: var(--on-surface);
      }

      .badge-live-status {
        background-color: var(--success-container);
        color: var(--on-success-container);
        border: 1px solid var(--outline-variant);
        border-radius: 999px;
        padding: 0.3rem 0.75rem;
      }

      .badge-warning-pill {
        background-color: var(--surface-lowest);
        color: var(--on-warning-container);
        border: 1px solid var(--outline-variant);
        border-radius: 999px;
        padding: 0.3rem 0.75rem;
      }

      .badge-christmas-corner {
        background-color: var(--error-container);
        color: var(--on-error-container);
        border-radius: 999px;
        padding: 0.25rem 0.65rem;
      }

      .badge-newyear-corner {
        background-color: var(--warning-container);
        color: var(--on-warning-container);
        border-radius: 999px;
        padding: 0.25rem 0.65rem;
      }

      .live-dot {
        width: 0.5rem;
        height: 0.5rem;
        border-radius: 50%;
        background-color: var(--success);
        display: inline-block;
      }

      /* Live Attendance Rows */
      .live-attendance-item {
        background-color: var(--surface);
        border: 1px solid var(--outline-variant);
        border-radius: 0.625rem;
        padding: 0.625rem 0.875rem;
      }

      .live-attendance-item.is-featured {
        background-color: var(--surface-low);
      }

      .avatar-circle {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }

      .avatar-primary { background-color: var(--primary-container); color: var(--on-primary-container); }
      .avatar-secondary { background-color: var(--secondary); color: var(--on-secondary); }
      .avatar-tertiary { background-color: var(--tertiary); color: var(--on-tertiary); }

      .status-pill-in {
        background-color: var(--success-container);
        color: var(--on-success-container);
        border-radius: 999px;
        padding: 0.25rem 0.75rem;
      }

      .status-pill-out {
        background-color: var(--surface-container);
        color: var(--on-surface-variant);
        border-radius: 999px;
        padding: 0.25rem 0.75rem;
      }

      /* =========================================================
        FUTURISTIC QR POSTER &amp; SCANNER
      ========================================================== */
      .futuristic-qr-pod {
        max-width: 448px;
        width: 100%;
        border-radius: 1rem;
        border: 1px solid var(--outline-variant);
        background: linear-gradient(155deg, #FFFFFF 0%, #FBF7F2 55%, #F3EDE6 100%);
        box-shadow: 0 20px 44px -14px rgba(110, 0, 9, 0.14), 0 4px 14px -4px rgba(28, 25, 23, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.95);
        padding: 1.5rem;
      }

      .scanner-reticle-box {
        padding: 0.5rem;
        border-radius: 0.75rem;
        position: relative;
      }

      .reticle-corner {
        position: absolute;
        width: 1.5rem;
        height: 1.5rem;
        border-color: var(--primary-container);
        border-style: solid;
        border-width: 0;
      }

      .reticle-tl { top: 0; left: 0; border-top-width: 2px; border-left-width: 2px; border-top-left-radius: 0.375rem; }
      .reticle-tr { top: 0; right: 0; border-top-width: 2px; border-right-width: 2px; border-top-right-radius: 0.375rem; }
      .reticle-bl { bottom: 0; left: 0; border-bottom-width: 2px; border-left-width: 2px; border-bottom-left-radius: 0.375rem; }
      .reticle-br { bottom: 0; right: 0; border-bottom-width: 2px; border-right-width: 2px; border-bottom-right-radius: 0.375rem; }

      .qr-plate {
        width: 17.5rem;
        height: 17.5rem;
        background-color: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 0.75rem;
        padding: 1rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(28, 25, 23, 0.08);
      }

      @media (max-width: 575.98px) {
        .qr-plate {
          width: 15.5rem;
          height: 15.5rem;
        }
      }

      .futuristic-scan-curtain {
        height: 44px;
        background: linear-gradient(180deg, rgba(0, 110, 45, 0) 0%, rgba(0, 110, 45, 0.12) 65%, rgba(217, 119, 7, 0.22) 95%, #006E2D 100%);
        border-bottom: 2.5px solid #006E2D;
        box-shadow: 0 4px 14px rgba(0, 110, 45, 0.35);
        position: absolute;
        left: 0;
        right: 0;
        pointer-events: none;
        z-index: 20;
      }

      .emblem-radar-ring {
        position: absolute;
        width: 5.5rem;
        height: 5.5rem;
        border-radius: 50%;
        border: 2px solid var(--success);
      }

      .emblem-medallion {
        width: 4.5rem;
        height: 4.5rem;
        border-radius: 50%;
        background-color: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        padding: 0.25rem;
        box-shadow: 0 6px 14px rgba(28, 25, 23, 0.12);
        position: relative;
      }

      .qr-loading-overlay,
      .qr-expired-overlay {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.96);
        z-index: 30;
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 1rem;
      }

      /* Secure QR Refresh Capsule */
      .qr-refresh-capsule {
        max-width: 448px;
        width: 100%;
        background-color: var(--surface-low);
        border: 1px solid var(--outline-variant);
        border-radius: 0.75rem;
        padding: 0.875rem 1rem;
      }

      .shield-icon-box {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 0.5rem;
        background-color: var(--success-container);
        color: var(--on-success-container);
      }

      .countdown-pill {
        background-color: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 999px;
        padding: 0.25rem 0.75rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
      }

      .qr-progress-track {
        height: 0.625rem;
        border-radius: 999px;
        background-color: var(--surface-container);
        overflow: hidden;
      }

      .qr-progress-gradient {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #8F1D1D 0%, #D97707 52%, #006E2D 100%);
        transition: width 1s linear;
      }

      /* 3-Step Guide &amp; Wi-Fi Card */
      .step-icon-box {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }

      .wifi-icon-box {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 0.5rem;
        background-color: var(--secondary);
        color: var(--on-secondary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }

      .wifi-preview-inner {
        background-color: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 0.625rem;
        padding: 0.875rem 1rem;
      }

      .wifi-qr-placeholder {
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 0.5rem;
        background-color: var(--surface-low);
        border: 1px solid var(--outline-variant);
        color: var(--on-surface-variant);
      }

      /* =========================================================
        TOAST NOTIFICATION (Crimson-Amber Gradient + Progress)
      ========================================================== */
      .attendance-toast-wrap {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        z-index: 1050;
        max-width: 24rem;
        width: calc(100% - 2rem);
        pointer-events: none;
        opacity: 0;
        transform: translateY(1rem);
        transition: opacity 0.3s ease, transform 0.3s ease;
      }

      .attendance-toast-wrap.show {
        opacity: 1;
        transform: translateY(0);
      }

      .toast-gradient-card {
        background: linear-gradient(115deg, #6E0009 0%, #8F1D1D 48%, #D97707 100%);
        border: 1px solid var(--primary);
        border-radius: 1rem;
        box-shadow: 0 20px 35px -10px rgba(28, 25, 23, 0.35);
        overflow: hidden;
        pointer-events: auto;
      }

      .toast-avatar-circle {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 50%;
        background-color: var(--surface-lowest);
        color: var(--primary);
        border: 2px solid var(--on-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
      }

      .toast-progress-track {
        height: 4px;
        width: 100%;
        background-color: var(--primary);
      }

      .toast-progress-fill {
        height: 100%;
        background-color: var(--surface-lowest);
      }


      /* Live activity rows created by AJAX / Reverb.
         Scoped to runtime rows so the original static design remains unchanged. */
      .live-attendance-event {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        width: 100%;
        min-width: 0;
        padding: 0.65rem 0.8rem;
        border: 1px solid var(--outline-variant);
        border-radius: 0.75rem;
        background: var(--surface);
        box-sizing: border-box;
        overflow: hidden;
        animation: liveAttendanceEnter 0.28s ease-out both;
      }

      .live-attendance-event .live-attendance-avatar {
        display: block;
        width: 2.5rem;
        height: 2.5rem;
        min-width: 2.5rem;
        max-width: 2.5rem;
        border-radius: 50%;
        object-fit: cover;
        object-position: center;
        border: 2px solid var(--outline-variant);
        background: var(--surface-low);
        flex: 0 0 2.5rem;
      }

      .live-attendance-event .live-attendance-details {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        gap: 0.12rem;
      }

      .live-attendance-event .live-attendance-name {
        color: var(--on-surface);
        font-size: 0.875rem;
        line-height: 1.25rem;
        font-weight: 700;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
      }

      .live-attendance-event .live-attendance-meta {
        color: var(--on-surface-variant);
        font-size: 0.72rem;
        line-height: 1rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
      }

      .live-attendance-event .live-attendance-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        max-width: 8rem;
        padding: 0.28rem 0.55rem;
        border-radius: 999px;
        font-size: 0.68rem;
        line-height: 1rem;
        font-weight: 700;
        white-space: nowrap;
      }

      .live-attendance-event .live-attendance-action.checkin {
        color: #166534;
        background: #DCFCE7;
      }

      .live-attendance-event .live-attendance-action.checkout {
        color: #1D4ED8;
        background: #DBEAFE;
      }

      .live-attendance-event .live-attendance-moment {
        display: inline-flex;
        width: fit-content;
        max-width: 100%;
        margin-top: 0.1rem;
        padding: 0.1rem 0.4rem;
        border-radius: 999px;
        font-size: 0.65rem;
        line-height: 0.95rem;
        font-weight: 700;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
      }

      .live-attendance-event .live-attendance-moment.late_checkin,
      .live-attendance-event .live-attendance-moment.early_checkout {
        color: #9A3412;
        background: #FFEDD5;
      }

      .live-attendance-event .live-attendance-moment.early_checkin {
        color: #166534;
        background: #DCFCE7;
      }

      @keyframes liveAttendanceEnter {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
      }

      @media (max-width: 480px) {
        .live-attendance-event {
          gap: 0.5rem;
          padding: 0.55rem 0.6rem;
        }
        .live-attendance-event .live-attendance-avatar {
          width: 2.2rem;
          height: 2.2rem;
          min-width: 2.2rem;
          max-width: 2.2rem;
          flex-basis: 2.2rem;
        }
        .live-attendance-event .live-attendance-action {
          max-width: 6.25rem;
          padding: 0.22rem 0.42rem;
          font-size: 0.62rem;
        }
      }

      /* The toast is toggled by JS; [hidden] must be removed before showing it. */
      .attendance-toast-wrap[hidden] { display: none !important; }

      /* =========================================================
        ANIMATIONS
      ========================================================== */
      @keyframes qrPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(1.25); }
      }
      @keyframes twinkle {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.85); }
      }
      @keyframes festiveFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-3px); }
      }
      @keyframes scanSweep {
        0% { top: -8%; opacity: 0.25; }
        50% { top: 88%; opacity: 1; }
        100% { top: -8%; opacity: 0.25; }
      }
      @keyframes reticlePulse {
        0%, 100% { transform: scale(1); opacity: 0.85; }
        50% { transform: scale(1.03); opacity: 1; }
      }
      @keyframes emblemRadar {
        0% { transform: scale(0.92); opacity: 0.65; }
        70% { transform: scale(1.38); opacity: 0; }
        100% { transform: scale(1.38); opacity: 0; }
      }
      @keyframes cardFlip3D {
        0% { transform: rotateX(-85deg); }
        60% { transform: rotateX(10deg); }
        100% { transform: rotateX(0deg); }
      }
      @keyframes calendarPageCycle {
        0%, 84% { transform: translateY(0%); }
        90% { transform: translateY(-100%); }
        90.01% { transform: translateY(100%); }
        100% { transform: translateY(0%); }
      }
      @keyframes toastDrain {
        from { width: 100%; }
        to { width: 0%; }
      }

      .live-dot-pulse { animation: qrPulse 1.8s ease-in-out infinite; }
      .twinkle-bulb { animation: twinkle 1.6s ease-in-out infinite; }
      .twinkle-bulb-delay-1 { animation-delay: 0.4s; }
      .twinkle-bulb-delay-2 { animation-delay: 0.8s; }
      .twinkle-bulb-delay-3 { animation-delay: 1.2s; }
      .festive-float { animation: festiveFloat 2.8s ease-in-out infinite; }
      .qr-scan-beam { animation: scanSweep 2.8s cubic-bezier(0.45, 0, 0.55, 1) infinite; }
      .reticle-pulse { animation: reticlePulse 2.4s ease-in-out infinite; }
      .emblem-radar { animation: emblemRadar 2.6s ease-out infinite; }
      .card-flip-anim { transform-origin: center center; animation: cardFlip3D 0.42s cubic-bezier(0.22, 1, 0.36, 1); }
      .calendar-page-slide { animation: calendarPageCycle 7s cubic-bezier(0.22, 1, 0.36, 1) infinite; }
      .toast-progress-active { animation: toastDrain 4.5s linear forwards; }

      @media (prefers-reduced-motion: reduce) {
        .live-dot-pulse, .twinkle-bulb, .festive-float, .qr-scan-beam, .reticle-pulse, .emblem-radar, .card-flip-anim, .calendar-page-slide {
          animation: none !important;
        }
      }
    
      /* =========================================================
        DESIGN SYSTEM TOKENS & TYPOGRAPHY
      ========================================================== */
      :root {
        --brand-crimson: #8F1D1D;
        --brand-amber: #D97707;

        --surface: #F7F3EE;
        --surface-lowest: #FFFFFF;
        --surface-low: #F3EDE6;
        --surface-container: #EBE3DA;
        --surface-high: #E2D8CD;

        --on-surface: #1C1917;
        --on-surface-variant: #57534E;
        --outline: #78716C;
        --outline-variant: #E5DDD3;

        --primary: #6E0009;
        --on-primary: #FFFFFF;
        --primary-container: #8F1D1D;
        --on-primary-container: #FFEDEB;

        --secondary: #904D00;
        --on-secondary: #FFFFFF;
        --secondary-container: #FFEDE3;
        --on-secondary-container: #4D2600;

        --tertiary: #00384D;
        --on-tertiary: #FFFFFF;

        --success: #006E2D;
        --success-container: #DCFCE7;
        --on-success-container: #003914;

        --warning: #904D00;
        --warning-container: #FFEDE3;
        --on-warning-container: #4D2600;

        --error: #BF0715;
        --error-container: #FFDAD6;
        --on-error-container: #410002;

        --kiosk-header-bg: #8F1D1D;
        --kiosk-surface-tint: #F7F3EE;
        --kiosk-accent: #8F1D1D;

        --font-display: "Red Hat Text", system-ui, sans-serif;
        --font-body: "Instrument Sans", system-ui, sans-serif;
        --font-mono: "Red Hat Mono", monospace;
      }

      [data-theme="default"] {
        --kiosk-header-bg: #8F1D1D;
        --kiosk-surface-tint: #F7F3EE;
        --kiosk-accent: #8F1D1D;
      }

      [data-theme="christmas"] {
        --kiosk-header-bg: linear-gradient(135deg, #6E0009 0%, #8F1D1D 55%, #14532D 100%);
        --kiosk-surface-tint: #FBF7F2;
        --kiosk-accent: #14532D;
      }

      [data-theme="newyear"] {
        --kiosk-header-bg: linear-gradient(135deg, #1E1B4B 0%, #312E81 55%, #78350F 100%);
        --kiosk-surface-tint: #F6F5FA;
        --kiosk-accent: #B45309;
      }

      [data-theme="newyear"] .christmas-only,
      [data-theme="christmas"] .newyear-only,
      [data-theme="default"] .christmas-only,
      [data-theme="default"] .newyear-only {
        display: none !important;
      }

      [hidden] {
        display: none !important;
      }

      #qr_page_body {
        font-family: var(--font-body);
        color: var(--on-surface);
        background-color: var(--kiosk-surface-tint);
        min-height: 1024px;
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
      }

      .material-symbols-outlined {
        display: inline-block;
        width: 1em;
        height: 1em;
        line-height: 1 !important;
        box-sizing: content-box;
        overflow: hidden;
        white-space: nowrap;
        direction: ltr;
        vertical-align: middle;
      }

      /* Typography Tokens */
      .token-headline-md {
        font-family: var(--font-display);
        font-size: 1.375rem;
        line-height: 1.25;
        font-weight: 700;
        letter-spacing: -0.015em;
      }

      .token-title-md {
        font-family: var(--font-display);
        font-size: 1rem;
        line-height: 1.35;
        font-weight: 600;
      }

      .token-body-sm {
        font-family: var(--font-body);
        font-size: 0.8125rem;
        line-height: 1.45;
        font-weight: 400;
      }

      .token-label-sm {
        font-family: var(--font-body);
        font-size: 0.6875rem;
        line-height: 1.2;
        font-weight: 600;
        letter-spacing: 0.04em;
      }

      .token-mono-lg {
        font-family: var(--font-mono);
        font-size: 1.125rem;
        line-height: 1;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
      }

      .token-mono-md {
        font-family: var(--font-mono);
        font-size: 0.9375rem;
        line-height: 1;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
      }

      /* =========================================================
        HEADER & SINGLE-ROW NAVBAR
      ========================================================== */
      .attendance-header {
        background: var(--kiosk-header-bg);
        color: var(--on-primary);
        border-bottom: 1px solid var(--outline-variant);
        padding: 0.875rem 1.25rem;
        position: relative;
      }

      .header-inner {
        max-width: 1024px;
        margin: 0 auto;
      }

      .brand-logo-box {
        background-color: var(--surface-lowest);
        padding: 0.4rem 0.75rem;
        border-radius: 0.5rem;
        box-shadow: 0 2px 6px rgba(28, 25, 23, 0.12);
      }

      .brand-logo-img {
        height: 1.875rem;
        width: auto;
        object-fit: contain;
        display: block;
      }

      .festival-pill {
        background-color: var(--surface-lowest);
        padding: 0.25rem 0.625rem;
        border-radius: 999px;
        font-size: 0.6875rem;
        font-weight: 600;
      }

      .festival-pill.is-christmas { color: var(--primary); }
      .festival-pill.is-newyear { color: var(--secondary); }

      .header-subtitle {
        color: var(--on-primary-container);
      }

      /* Frosted Burgundy-Charcoal Clock Bar */
      .christmas-clock-card {
        background: linear-gradient(135deg, rgba(28, 25, 23, 0.58) 0%, rgba(110, 0, 9, 0.78) 100%);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 0.75rem;
        padding: 0.45rem 0.75rem;
        box-shadow: 0 10px 24px -6px rgba(28, 25, 23, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.18);
      }

      .calendar-divider {
        border-right: 1px solid rgba(255, 255, 255, 0.2);
        padding-right: 0.75rem;
      }

      .desk-calendar-leaf {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 0.5rem;
        background-color: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
      }

      .desk-calendar-month {
        background-color: var(--primary);
        color: var(--on-primary);
        font-size: 0.625rem;
        font-weight: 700;
        padding: 0.15rem 0;
        line-height: 1;
        text-align: center;
        text-transform: uppercase;
      }

      /* 3D Split-Flap Ivory Clock Cards */
      .flip-unit-card {
        width: 2.35rem;
        height: 2.15rem;
        border-radius: 0.375rem;
        border: 1px solid var(--outline-variant);
        perspective: 320px;
        background: linear-gradient(180deg, #FFFFFF 0%, #FFFFFF 49%, #F3EDE6 51%, #FBF7F2 100%);
        box-shadow: 0 4px 10px rgba(28, 25, 23, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.9);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .flip-unit-card::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        height: 1px;
        background: rgba(28, 25, 23, 0.14);
        pointer-events: none;
      }

      .flip-unit-label {
        font-size: 0.625rem;
        color: var(--on-primary-container);
        letter-spacing: 0.05em;
      }

      .ampm-pill {
        background-color: var(--surface-lowest);
        color: var(--on-surface);
        padding: 0.2rem 0.45rem;
        border-radius: 0.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
      }

      /* Fairy Lights Garland */
      .fairy-garland {
        max-width: 1024px;
        margin: 0 auto;
        padding: 0.5rem 1rem 0;
      }

      .fairy-bulb {
        width: 0.625rem;
        height: 0.625rem;
        border-radius: 50%;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
      }

      .bulb-crimson { background-color: var(--error-container); }
      .bulb-amber { background-color: var(--warning-container); }
      .bulb-green { background-color: var(--success-container); }
      .bulb-white { background-color: var(--surface-lowest); }

      /* =========================================================
        MAIN VERTICAL KIOSK STAGE
      ========================================================== */
      .attendance-main {
        max-width: 768px;
        width: 100%;
        margin: 0 auto;
        padding: 1.125rem 1.25rem;
      }

      .kiosk-card {
        /* background-color: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 0.875rem;
        box-shadow: 0 1px 4px rgba(28, 25, 23, 0.05); */
      }

      .kiosk-card-filled {
        background-color: var(--secondary-container);
        border: 1px solid var(--outline-variant);
        border-radius: 0.875rem;
      }

      .text-muted-warm {
        color: var(--on-surface-variant) !important;
      }

      /* Badges & Buttons */
      .btn-preview-checkin {
        background-color: var(--surface-low);
        color: var(--on-surface);
        border: 1px solid var(--outline-variant);
        border-radius: 999px;
        padding: 0.3rem 0.75rem;
        transition: background-color 0.2s ease;
      }

      .btn-preview-checkin:hover {
        background-color: var(--surface-container);
        color: var(--on-surface);
      }

      .badge-live-status {
        background-color: var(--success-container);
        color: var(--on-success-container);
        border: 1px solid var(--outline-variant);
        border-radius: 999px;
        padding: 0.3rem 0.75rem;
      }

      .badge-warning-pill {
        background-color: var(--surface-lowest);
        color: var(--on-warning-container);
        border: 1px solid var(--outline-variant);
        border-radius: 999px;
        padding: 0.3rem 0.75rem;
      }

      .badge-christmas-corner {
        background-color: var(--error-container);
        color: var(--on-error-container);
        border-radius: 999px;
        padding: 0.25rem 0.65rem;
      }

      .badge-newyear-corner {
        background-color: var(--warning-container);
        color: var(--on-warning-container);
        border-radius: 999px;
        padding: 0.25rem 0.65rem;
      }

      .live-dot {
        width: 0.5rem;
        height: 0.5rem;
        border-radius: 50%;
        background-color: var(--success);
        display: inline-block;
      }

      /* Live Attendance Rows */
      .live-attendance-item {
        background-color: var(--surface);
        border: 1px solid var(--outline-variant);
        border-radius: 0.625rem;
        padding: 0.625rem 0.875rem;
      }

      .live-attendance-item.is-featured {
        background-color: var(--surface-low);
      }

      .avatar-circle {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }

      .avatar-primary { background-color: var(--primary-container); color: var(--on-primary-container); }
      .avatar-secondary { background-color: var(--secondary); color: var(--on-secondary); }
      .avatar-tertiary { background-color: var(--tertiary); color: var(--on-tertiary); }

      .status-pill-in {
        background-color: var(--success-container);
        color: var(--on-success-container);
        border-radius: 999px;
        padding: 0.25rem 0.75rem;
      }

      .status-pill-out {
        background-color: var(--surface-container);
        color: var(--on-surface-variant);
        border-radius: 999px;
        padding: 0.25rem 0.75rem;
      }

      /* =========================================================
        FUTURISTIC QR POSTER & SCANNER
      ========================================================== */
      .futuristic-qr-pod {
        max-width: 448px;
        width: 100%;
        border-radius: 1rem;
        border: 1px solid var(--outline-variant);
        background: linear-gradient(155deg, #FFFFFF 0%, #FBF7F2 55%, #F3EDE6 100%);
        box-shadow: 0 20px 44px -14px rgba(110, 0, 9, 0.14), 0 4px 14px -4px rgba(28, 25, 23, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.95);
        padding: 1.5rem;
      }

      .scanner-reticle-box {
        padding: 0.5rem;
        border-radius: 0.75rem;
        position: relative;
      }

      .reticle-corner {
        position: absolute;
        width: 1.5rem;
        height: 1.5rem;
        border-color: var(--primary-container);
        border-style: solid;
        border-width: 0;
      }

      .reticle-tl { top: 0; left: 0; border-top-width: 2px; border-left-width: 2px; border-top-left-radius: 0.375rem; }
      .reticle-tr { top: 0; right: 0; border-top-width: 2px; border-right-width: 2px; border-top-right-radius: 0.375rem; }
      .reticle-bl { bottom: 0; left: 0; border-bottom-width: 2px; border-left-width: 2px; border-bottom-left-radius: 0.375rem; }
      .reticle-br { bottom: 0; right: 0; border-bottom-width: 2px; border-right-width: 2px; border-bottom-right-radius: 0.375rem; }

      .qr-plate {
        width: 17.5rem;
        height: 17.5rem;
        background-color: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 0.75rem;
        padding: 1rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(28, 25, 23, 0.08);
      }

      @media (max-width: 575.98px) {
        .qr-plate {
          width: 15.5rem;
          height: 15.5rem;
        }
      }

      .futuristic-scan-curtain {
        height: 44px;
        background: linear-gradient(180deg, rgba(0, 110, 45, 0) 0%, rgba(0, 110, 45, 0.12) 65%, rgba(217, 119, 7, 0.22) 95%, #006E2D 100%);
        border-bottom: 2.5px solid #006E2D;
        box-shadow: 0 4px 14px rgba(0, 110, 45, 0.35);
        position: absolute;
        left: 0;
        right: 0;
        pointer-events: none;
        z-index: 20;
      }

      .emblem-radar-ring {
        position: absolute;
        width: 5.5rem;
        height: 5.5rem;
        border-radius: 50%;
        border: 2px solid var(--success);
      }

      .emblem-medallion {
        width: 4.5rem;
        height: 4.5rem;
        border-radius: 50%;
        /* background-color: var(--surface-lowest); */
        background-color: White;
        border: 1px solid var(--outline-variant);
        padding: 0.25rem;
        box-shadow: 0 6px 14px rgba(28, 25, 23, 0.12);
        position: relative;
      }

      .qr-loading-overlay,
      .qr-expired-overlay {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.96);
        z-index: 30;
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 1rem;
      }

      /* Secure QR Refresh Capsule */
      .qr-refresh-capsule {
        max-width: 448px;
        width: 100%;
        background-color: var(--surface-low);
        border: 1px solid var(--outline-variant);
        border-radius: 0.75rem;
        padding: 0.875rem 1rem;
      }

      .shield-icon-box {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 0.5rem;
        background-color: var(--success-container);
        color: var(--on-success-container);
      }

      .countdown-pill {
        background-color: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 999px;
        padding: 0.25rem 0.75rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
      }

      .qr-progress-track {
        height: 0.625rem;
        border-radius: 999px;
        background-color: var(--surface-container);
        overflow: hidden;
      }

      .qr-progress-gradient {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #8F1D1D 0%, #D97707 52%, #006E2D 100%);
        transition: width 1s linear;
      }

      /* 3-Step Guide & Wi-Fi Card */
      .step-icon-box {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }

      .wifi-icon-box {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 0.5rem;
        background-color: var(--secondary);
        color: var(--on-secondary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }

      .wifi-preview-inner {
        background-color: var(--surface-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 0.625rem;
        padding: 0.875rem 1rem;
      }

      .wifi-qr-placeholder {
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 0.5rem;
        background-color: var(--surface-low);
        border: 1px solid var(--outline-variant);
        color: var(--on-surface-variant);
      }

      /* =========================================================
        TOAST NOTIFICATION (Crimson-Amber Gradient + Progress)
      ========================================================== */
      .attendance-toast-wrap {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        z-index: 1050;
        max-width: 24rem;
        width: calc(100% - 2rem);
        pointer-events: none;
        opacity: 0;
        transform: translateY(1rem);
        transition: opacity 0.3s ease, transform 0.3s ease;
      }

      .attendance-toast-wrap.show {
        opacity: 1;
        transform: translateY(0);
      }

      .toast-gradient-card {
        background: linear-gradient(115deg, #6E0009 0%, #8F1D1D 48%, #D97707 100%);
        border: 1px solid var(--primary);
        border-radius: 1rem;
        box-shadow: 0 20px 35px -10px rgba(28, 25, 23, 0.35);
        overflow: hidden;
        pointer-events: auto;
      }

      .toast-avatar-circle {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 50%;
        background-color: var(--surface-lowest);
        color: var(--primary);
        border: 2px solid var(--on-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
      }

      .toast-progress-track {
        height: 4px;
        width: 100%;
        background-color: var(--primary);
      }

      .toast-progress-fill {
        height: 100%;
        background-color: var(--surface-lowest);
      }

      /* =========================================================
        ANIMATIONS
      ========================================================== */
      @keyframes qrPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(1.25); }
      }
      @keyframes twinkle {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.85); }
      }
      @keyframes festiveFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-3px); }
      }
      @keyframes scanSweep {
        0% { top: -8%; opacity: 0.25; }
        50% { top: 88%; opacity: 1; }
        100% { top: -8%; opacity: 0.25; }
      }
      @keyframes reticlePulse {
        0%, 100% { transform: scale(1); opacity: 0.85; }
        50% { transform: scale(1.03); opacity: 1; }
      }
      @keyframes emblemRadar {
        0% { transform: scale(0.92); opacity: 0.65; }
        70% { transform: scale(1.38); opacity: 0; }
        100% { transform: scale(1.38); opacity: 0; }
      }
      @keyframes cardFlip3D {
        0% { transform: rotateX(-85deg); }
        60% { transform: rotateX(10deg); }
        100% { transform: rotateX(0deg); }
      }
      @keyframes calendarPageCycle {
        0%, 84% { transform: translateY(0%); }
        90% { transform: translateY(-100%); }
        90.01% { transform: translateY(100%); }
        100% { transform: translateY(0%); }
      }
      @keyframes toastDrain {
        from { width: 100%; }
        to { width: 0%; }
      }

      .live-dot-pulse { animation: qrPulse 1.8s ease-in-out infinite; }
      .twinkle-bulb { animation: twinkle 1.6s ease-in-out infinite; }
      .twinkle-bulb-delay-1 { animation-delay: 0.4s; }
      .twinkle-bulb-delay-2 { animation-delay: 0.8s; }
      .twinkle-bulb-delay-3 { animation-delay: 1.2s; }
      .festive-float { animation: festiveFloat 2.8s ease-in-out infinite; }
      .qr-scan-beam { animation: scanSweep 2.8s cubic-bezier(0.45, 0, 0.55, 1) infinite; }
      .reticle-pulse { animation: reticlePulse 2.4s ease-in-out infinite; }
      .emblem-radar { animation: emblemRadar 2.6s ease-out infinite; }
      .card-flip-anim { transform-origin: center center; animation: cardFlip3D 0.42s cubic-bezier(0.22, 1, 0.36, 1); }
      .calendar-page-slide { animation: calendarPageCycle 7s cubic-bezier(0.22, 1, 0.36, 1) infinite; }
      .toast-progress-active { animation: toastDrain 4.5s linear forwards; }

      @media (prefers-reduced-motion: reduce) {
        .live-dot-pulse, .twinkle-bulb, .festive-float, .qr-scan-beam, .reticle-pulse, .emblem-radar, .card-flip-anim, .calendar-page-slide {
          animation: none !important;
        }
      }
  
      .kiosk-birthday-overlay{position:fixed;inset:0;z-index:9999;display:none;align-items:center;justify-content:center;padding:24px;background:rgba(15,23,42,.78);backdrop-filter:blur(8px)}
      .kiosk-birthday-overlay.show{display:flex;animation:kioskBirthdayFadeIn .35s ease both}
      .kiosk-birthday-card{width:min(92vw,480px);padding:34px 28px;border-radius:28px;text-align:center;background:linear-gradient(145deg,#fff 0%,#fff7ed 100%);box-shadow:0 24px 80px rgba(0,0,0,.3);animation:kioskBirthdayPop .55s cubic-bezier(.2,.8,.2,1) both}
      .kiosk-birthday-emoji{font-size:64px;line-height:1.2;margin-bottom:12px}
      .kiosk-birthday-title{font-size:clamp(26px,4vw,38px);font-weight:900;color:#8f1d1d}
      .kiosk-birthday-name{margin-top:10px;font-size:clamp(20px,3vw,28px);font-weight:800;color:#172033}
      .kiosk-birthday-message{margin-top:8px;color:#64748b;font-size:15px}
      @keyframes kioskBirthdayFadeIn{from{opacity:0}to{opacity:1}}
      @keyframes kioskBirthdayPop{from{opacity:0;transform:translateY(18px) scale(.94)}to{opacity:1;transform:translateY(0) scale(1)}}
      @media(prefers-reduced-motion:reduce){.kiosk-birthday-overlay,.kiosk-birthday-card{animation:none!important}}
.live-feed-empty { margin:auto; text-align:center; color:#98a1af; font-size:12px; padding:24px 10px; }
</style>

<div data-theme="default" data-theme-flag-id="0" class="position-relative" id="qr_page_body">

    <div id="kioskRuntimeCompatibility" hidden aria-hidden="true">
      <div id="attendanceFlipClock"></div>
      <div id="kioskThemeTitle"></div>
      <div id="kioskSeasonalBanner"></div>
      <div id="kioskSeasonalMessage"></div>
      <div id="liveFeedEmpty"></div>
      <div id="qrDate"></div>
      <div id="qrGeneratedAt"></div>
      <div id="qrExpiresAt"></div>
      <div id="attendanceClock"></div>
    </div>
    <section id="birthdayWishOverlay" class="kiosk-birthday-overlay" aria-hidden="true">
      <div class="kiosk-birthday-card">
        <div class="kiosk-birthday-emoji">🎂</div>
        <div class="kiosk-birthday-title">Happy Birthday!</div>
        <div id="birthdayWishName" class="kiosk-birthday-name"></div>
        <div class="kiosk-birthday-message">Wishing you a wonderful year ahead!</div>
      </div>
    </section>


  <!-- Animated Festival Canvas (Snowfall / Sparkles) -->
  <canvas id="festivalCanvas" class="position-fixed top-0 start-0 w-100 h-100 pe-none" style="z-index: 10; pointer-events: none;" aria-hidden="true"></canvas>

  <div class="d-flex flex-column min-vh-100 position-relative" style="z-index: 20;">

    <!-- =========================================================
         HEADER: Single-Row Responsive Navbar (justify-content-between)
         Theme driven by Backend Flag ID (0=default, 1=christmas, 2=newyear)
    ========================================================== -->
    <header class="attendance-header">
      <div class="header-inner d-flex flex-wrap flex-md-nowrap align-items-center justify-content-between gap-2 gap-md-3">

        <!-- Left: Brand Logo + Title + Festival Pill -->
        <div class="d-flex align-items-center gap-2 gap-sm-3 min-w-0">
          <div class="brand-logo-box d-flex align-items-center justify-content-center flex-shrink-0">
            <img src="{{ asset('assets/common/logo_full.png') }}" alt="Elysium Groups" class="brand-logo-img" data-stitch-original-src="{{ asset('assets/common/logo_full.png') }}">
          </div>
          <div class="d-flex flex-column min-w-0">
            <div class="d-flex flex-wrap align-items-center gap-2">
              <h1 class="token-headline-md text-white mb-0 text-nowrap" data-design-text-token="headline-md">Daily Attendance</h1>
              <span class="christmas-only festival-pill is-christmas d-inline-flex align-items-center gap-1 festive-float flex-shrink-0 text-nowrap" data-design-text-token="label-sm">
                <span class="material-symbols-outlined" style="font-size: 0.875rem; color: var(--success);" aria-hidden="true">park</span>
                <span>Christmas Week</span>
              </span>
              <span class="newyear-only festival-pill is-newyear d-inline-flex align-items-center gap-1 festive-float flex-shrink-0 text-nowrap" data-design-text-token="label-sm">
                <span class="material-symbols-outlined" style="font-size: 0.875rem; color: var(--secondary);" aria-hidden="true">auto_awesome</span>
                <span>New Year 2027</span>
              </span>
            </div>
            <span class="token-body-sm header-subtitle text-truncate" data-design-text-token="body-sm">Employee Check-In &amp; Check-Out</span>
          </div>
        </div>

        <!-- Right: Animated Desk Calendar + 3D Split-Flap Flip Clock -->
        <div class="christmas-clock-card d-flex flex-wrap flex-sm-nowrap align-items-center justify-content-between gap-2 gap-sm-3 flex-shrink-0 mw-100">
          <!-- Desk Calendar Leaf -->
          <div class="d-flex align-items-center gap-2 calendar-divider flex-shrink-0">
            <div class="desk-calendar-leaf d-flex flex-column flex-shrink-0" aria-hidden="true">
              <span id="calendarMonthBadge" class="desk-calendar-month w-100" data-design-text-token="label-sm">Dec</span>
              <div class="flex-grow-1 d-flex align-items-center justify-content-center overflow-hidden bg-white">
                <span id="calendarDayBadge" class="calendar-page-slide token-mono-md text-dark" data-design-text-token="mono-md">24</span>
              </div>
            </div>
            <div class="d-flex flex-column text-start text-nowrap">
              <span id="headerCurrentDay" class="token-label-sm text-uppercase header-subtitle" data-design-text-token="label-sm">Thursday</span>
              <span id="headerCurrentDate" class="token-body-sm text-white" style="font-variant-numeric: tabular-nums;" data-design-text-token="body-sm">24 Dec 2026</span>
            </div>
          </div>

          <!-- Individual 3D Flip-Clock Cards for HRS | MIN | SEC -->
          <div id="attendanceClock" class="d-flex align-items-center gap-1 flex-shrink-0" style="font-variant-numeric: tabular-nums;" aria-live="off">
            <div class="d-flex flex-column align-items-center gap-1">
              <div id="clockHoursCard" class="flip-unit-card">
                <span id="clockHours" class="token-mono-lg" style="color: var(--on-surface);" data-design-text-token="mono-lg">09</span>
              </div>
              <span class="token-label-sm text-uppercase flip-unit-label" data-design-text-token="label-sm">Hrs</span>
            </div>
            <span class="token-mono-md text-white pb-3" aria-hidden="true">:</span>
            <div class="d-flex flex-column align-items-center gap-1">
              <div id="clockMinutesCard" class="flip-unit-card">
                <span id="clockMinutes" class="token-mono-lg" style="color: var(--on-surface);" data-design-text-token="mono-lg">04</span>
              </div>
              <span class="token-label-sm text-uppercase flip-unit-label" data-design-text-token="label-sm">Min</span>
            </div>
            <span class="token-mono-md text-white pb-3" aria-hidden="true">:</span>
            <div class="d-flex flex-column align-items-center gap-1">
              <div id="clockSecondsCard" class="flip-unit-card card-flip-anim">
                <span id="clockSeconds" class="token-mono-lg" style="color: var(--primary);" data-design-text-token="mono-lg">18</span>
              </div>
              <span class="token-label-sm text-uppercase flip-unit-label" data-design-text-token="label-sm">Sec</span>
            </div>
            <span id="clockAmPm" class="ms-1 token-label-sm text-uppercase ampm-pill" data-design-text-token="label-sm">AM</span>
          </div>
        </div>

      </div>

      <!-- Animated Christmas Fairy Lights Garland -->
      <div class="christmas-only fairy-garland d-flex align-items-center justify-content-between pe-none" aria-hidden="true">
        <span class="fairy-bulb bulb-crimson twinkle-bulb"></span>
        <span class="fairy-bulb bulb-amber twinkle-bulb twinkle-bulb-delay-1"></span>
        <span class="fairy-bulb bulb-green twinkle-bulb twinkle-bulb-delay-2"></span>
        <span class="fairy-bulb bulb-white twinkle-bulb twinkle-bulb-delay-3"></span>
        <span class="fairy-bulb bulb-crimson twinkle-bulb"></span>
        <span class="fairy-bulb bulb-amber twinkle-bulb twinkle-bulb-delay-1"></span>
        <span class="fairy-bulb bulb-green twinkle-bulb twinkle-bulb-delay-2"></span>
        <span class="fairy-bulb bulb-white twinkle-bulb twinkle-bulb-delay-3"></span>
        <span class="fairy-bulb bulb-crimson twinkle-bulb"></span>
        <span class="fairy-bulb bulb-amber twinkle-bulb twinkle-bulb-delay-1"></span>
        <span class="fairy-bulb bulb-green twinkle-bulb twinkle-bulb-delay-2"></span>
        <span class="fairy-bulb bulb-white twinkle-bulb twinkle-bulb-delay-3"></span>
      </div>
    </header>

    <!-- =========================================================
         MAIN KIOSK STAGE (Vertical Ads Screen First, Responsive)
    ========================================================== -->
    <main class="attendance-main flex-grow-1 d-flex flex-column justify-content-between gap-3">

      <!-- 1. TOP: HERO QR FOCAL CARD -->
      <article class="kiosk-card p-3 p-sm-4 d-flex flex-column align-items-center text-center gap-3 position-relative">
        <!-- Top Corner Bar: Festive Greeting (Left) + Compact Live QR Badge (Right) -->
        <div class="w-100 d-flex align-items-center justify-content-between gap-2">
          <div class="d-flex align-items-center gap-1">
            <span class="christmas-only badge-christmas-corner d-inline-flex align-items-center gap-1 token-label-sm" data-design-text-token="label-sm">
              <span class="material-symbols-outlined" style="font-size: 0.875rem;" aria-hidden="true">ac_unit</span>
              <span>Merry Christmas</span>
            </span>
            <span class="newyear-only badge-newyear-corner d-inline-flex align-items-center gap-1 token-label-sm" data-design-text-token="label-sm">
              <span class="material-symbols-outlined" style="font-size: 0.875rem;" aria-hidden="true">celebration</span>
              <span>Happy New Year</span>
            </span>
          </div>

          <span id="qrLiveStatus" role="status" class="badge-live-status d-inline-flex align-items-center gap-1 flex-shrink-0">
            <span class="live-dot live-dot-pulse qr-live-dot" aria-hidden="true"></span>
            <span class="token-label-sm text-uppercase" id="qrStatusText" data-design-text-token="label-sm">Live QR</span>
          </span>
        </div>

        <!-- Futuristic QR Poster -->
        <div class="futuristic-qr-pod d-flex flex-column align-items-center gap-3 position-relative">
          

          <!-- Scanner Reticle & White QR Plate -->
          <div class="scanner-reticle-box reticle-pulse">
            <span class="reticle-corner reticle-tl" aria-hidden="true"></span>
            <span class="reticle-corner reticle-tr" aria-hidden="true"></span>
            <span class="reticle-corner reticle-bl" aria-hidden="true"></span>
            <span class="reticle-corner reticle-br" aria-hidden="true"></span>

            <div class="qr-plate d-flex align-items-center justify-content-center">
              <!-- Animated Optical Laser Curtain Sweep -->
              <div class="qr-scan-beam futuristic-scan-curtain" aria-hidden="true"></div>

              <!-- Blade QR Image Hook (shown when backend supplies base64 QR) / Custom SVG Fallback -->
              <img id="qrImage" src alt="Daily Attendance QR Code" class="w-100 h-100 object-fit-contain" hidden>
              <img id="qrFallbackSvg" class="w-100 h-100" src="{{ asset('assets/egc_images/qr_code.png') }}" alt="Live Daily Attendance QR Code" style="color: var(--on-surface);">

              

              <!-- Centered Elysium Groups Emblem Medallion -->
              <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center pe-none">
                <div class="position-relative d-flex align-items-center justify-content-center">
                  <span class="emblem-radar-ring emblem-radar" aria-hidden="true"></span>
                  <div class="emblem-medallion d-flex align-items-center justify-content-center">
                    <img src="{{ asset('assets/common/fav_icon.png') }}" alt="Elysium Groups Emblem" class="w-100 h-100 object-fit-contain" data-stitch-original-src="{{ asset('assets/common/fav_icon.png') }}">
                  </div>
                </div>
              </div>

              <!-- Blade Loading & Expired Overlays -->
              <div id="qrLoading" class="qr-loading-overlay">
                <div class="spinner-border text-danger mb-2" role="status"><span class="visually-hidden">Loading...</span></div>
                <span class="token-body-sm text-muted-warm">Generating secure QR...</span>
              </div>
              <div id="qrExpiredOverlay" class="qr-expired-overlay">
                <span class="material-symbols-outlined mb-1" style="font-size: 2rem; color: var(--error);" aria-hidden="true">refresh</span>
                <span class="token-title-md" style="color: var(--primary);">Refreshing QR Code</span>
                <span class="token-body-sm text-muted-warm">Please wait a moment...</span>
              </div>
            </div>
          </div>
          <header class="d-flex flex-column align-items-center gap-1" style="max-width: 54rem;">
            <h2 class="token-headline-md mb-0" data-design-text-token="headline-md" style="font-size: 2.5rem !important;">SCAN ME</h2>
          </header>

          <!-- Secure QR Refresh Capsule -->
          <div class="qr-refresh-capsule d-flex flex-column gap-2">
            <div class="d-flex align-items-center justify-content-between gap-2">
              <div class="d-flex align-items-center gap-2 min-w-0">
                <span class="shield-icon-box d-flex align-items-center justify-content-center flex-shrink-0">
                  <span class="material-symbols-outlined" style="font-size: 1.125rem;" aria-hidden="true">verified_user</span>
                </span>
                <div class="d-flex flex-column text-start min-w-0">
                  <span class="token-label-sm text-uppercase" data-design-text-token="label-sm">Secure QR Refresh</span>
                  <span class="token-body-sm text-muted-warm" data-design-text-token="body-sm">Auto-rotates every 5 mins</span>
                </div>
              </div>
              <div class="countdown-pill d-inline-flex align-items-center gap-1 flex-shrink-0">
                <span class="live-dot live-dot-pulse" aria-hidden="true"></span>
                <span id="qrCountdown" class="token-mono-md" data-design-text-token="mono-md">04:42</span>
              </div>
            </div>
            <div class="qr-progress-track w-100">
              <div id="qrProgressBar" class="qr-progress-gradient" style="width: 94%;"></div>
            </div>
          </div>
        </div>

        <input type="hidden" id="download_qr_code_name" value>
      </article>

      <!-- 2. BELOW QR: LIVE ATTENDANCE ACTIVITY FEED -->
      <section aria-live="polite" class="kiosk-card p-3 d-flex flex-column gap-2">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
          <div class="d-flex flex-column min-w-0">
            <h2 class="token-headline-md mb-0" data-design-text-token="headline-md">Live Attendance</h2>
            <p class="token-body-sm text-muted-warm mb-0" data-design-text-token="body-sm">Recent employee check-in &amp; check-out activity</p>
          </div>
          <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <!-- <button id="previewCheckInBtn" type="button" class="btn-preview-checkin d-inline-flex align-items-center gap-1" onclick="previewAttendanceCheckIn()">
              <span class="material-symbols-outlined" style="font-size: 1rem; color: var(--primary-container);" aria-hidden="true">celebration</span>
              <span class="token-label-sm" data-design-text-token="label-sm">Preview Check-In</span>
            </button> -->
            <span role="status" class="badge-live-status d-inline-flex align-items-center gap-1 flex-shrink-0">
              <span class="live-dot live-dot-pulse" aria-hidden="true"></span>
              <span class="token-label-sm text-uppercase" data-design-text-token="label-sm">Live</span>
            </span>
          </div>
        </div>

        <ul id="liveAttendanceList" class="list-unstyled mb-0 d-flex flex-column gap-2">
          <!-- <li class="live-attendance-item is-featured d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 gap-sm-3 min-w-0">
              <div class="avatar-circle avatar-primary token-title-md">
                <span data-design-text-token="title-md">AK</span>
              </div>
              <div class="d-flex flex-column min-w-0">
                <span class="token-title-md text-truncate" data-design-text-token="title-md">Aarav Kulkarni</span>
                <span class="token-body-sm text-muted-warm" style="font-variant-numeric: tabular-nums;" data-design-text-token="body-sm">EGC-1042 · 09:04:12 AM</span>
              </div>
            </div>
            <span class="token-label-sm status-pill-in flex-shrink-0" data-design-text-token="label-sm">Checked In</span>
          </li>

          <li class="live-attendance-item d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 gap-sm-3 min-w-0">
              <div class="avatar-circle avatar-secondary token-title-md">
                <span data-design-text-token="title-md">PS</span>
              </div>
              <div class="d-flex flex-column min-w-0">
                <span class="token-title-md text-truncate" data-design-text-token="title-md">Priya Sharma</span>
                <span class="token-body-sm text-muted-warm" style="font-variant-numeric: tabular-nums;" data-design-text-token="body-sm">EGC-1108 · 09:03:47 AM</span>
              </div>
            </div>
            <span class="token-label-sm status-pill-in flex-shrink-0" data-design-text-token="label-sm">Checked In</span>
          </li>

          <li class="live-attendance-item d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 gap-sm-3 min-w-0">
              <div class="avatar-circle avatar-tertiary token-title-md">
                <span data-design-text-token="title-md">RN</span>
              </div>
              <div class="d-flex flex-column min-w-0">
                <span class="token-title-md text-truncate" data-design-text-token="title-md">Rohan Nair</span>
                <span class="token-body-sm text-muted-warm" style="font-variant-numeric: tabular-nums;" data-design-text-token="body-sm">EGC-0984 · 09:01:19 AM</span>
              </div>
            </div>
            <span class="token-label-sm status-pill-out flex-shrink-0" data-design-text-token="label-sm">Checked Out</span>
          </li> -->
          <div class="live-feed-empty" id="liveFeedEmpty"><i class="mdi mdi-account-clock-outline" style="font-size:28px;display:block;margin-bottom:8px"></i>No attendance activity yet today</div>
        </ul>
      </section>

      <!-- 3. BOTTOM: 3-STEP QUICK GUIDE -->
      <!-- <section aria-label="How to mark attendance" class="row g-3">
        <div class="col-12 col-sm-4">
          <div class="kiosk-card p-3 h-100 d-flex flex-row flex-sm-column align-items-center align-items-sm-start gap-3 gap-sm-2">
            <div class="step-icon-box overflow-hidden p-1" style="background-color: var(--surface); border: 1px solid var(--outline-variant);">
              <img src="{{ asset('assets/common/elysium_one.png') }}" alt="Elysium One App" class="w-100 h-100 object-fit-contain" data-stitch-original-src="{{ asset('assets/common/elysium_one.png') }}">
            </div>
            <div class="d-flex flex-column gap-1">
              <h3 class="token-title-md mb-0" data-design-text-token="title-md">1. Open App</h3>
              <p class="token-body-sm text-muted-warm mb-0" data-design-text-token="body-sm">Launch Elysium One on your mobile.</p>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-4">
          <div class="kiosk-card p-3 h-100 d-flex flex-row flex-sm-column align-items-center align-items-sm-start gap-3 gap-sm-2">
            <span class="step-icon-box" style="background-color: var(--secondary-container); color: var(--on-secondary-container);">
              <span class="material-symbols-outlined" style="font-size: 1.125rem;" aria-hidden="true">qr_code_scanner</span>
            </span>
            <div class="d-flex flex-column gap-1">
              <h3 class="token-title-md mb-0" data-design-text-token="title-md">2. Scan QR</h3>
              <p class="token-body-sm text-muted-warm mb-0" data-design-text-token="body-sm">Point camera at the active code.</p>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-4">
          <div class="kiosk-card p-3 h-100 d-flex flex-row flex-sm-column align-items-center align-items-sm-start gap-3 gap-sm-2">
            <span class="step-icon-box" style="background-color: var(--success-container); color: var(--on-success-container);">
              <span class="material-symbols-outlined" style="font-size: 1.125rem;" aria-hidden="true">check_circle</span>
            </span>
            <div class="d-flex flex-column gap-1">
              <h3 class="token-title-md mb-0" data-design-text-token="title-md">3. Confirmed</h3>
              <p class="token-body-sm text-muted-warm mb-0" data-design-text-token="body-sm">Instant Check-In or Check-Out.</p>
            </div>
          </div>
        </div>
      </section> -->

      <!-- 4. BOTTOM: COMING SOON AUTOMATIC WI-FI QR VOUCHER -->
      <!-- <article class="kiosk-card-filled p-3 d-flex flex-column gap-2">
        <div class="d-flex align-items-start justify-content-between gap-2">
          <div class="d-flex align-items-center gap-3">
            <span class="wifi-icon-box">
              <span class="material-symbols-outlined" style="font-size: 1.375rem;" aria-hidden="true">wifi</span>
            </span>
            <div class="d-flex flex-column">
              <h3 class="token-title-md mb-0" style="color: var(--on-secondary-container);" data-design-text-token="title-md">Auto Wi-Fi QR Voucher</h3>
              <span class="token-body-sm" style="color: var(--on-secondary-container);" data-design-text-token="body-sm">Instant office Wi-Fi access on scan</span>
            </div>
          </div>
          <span role="status" class="badge-warning-pill d-inline-flex align-items-center gap-1 flex-shrink-0">
            <span class="material-symbols-outlined" style="font-size: 0.875rem;" aria-hidden="true">schedule</span>
            <span class="token-label-sm text-uppercase" data-design-text-token="label-sm">Coming Soon</span>
          </span>
        </div>

        <div class="wifi-preview-inner d-flex align-items-center justify-content-between gap-3">
          <div class="d-flex flex-column gap-1">
            <span class="token-label-sm text-uppercase" style="color: var(--secondary);" data-design-text-token="label-sm">Next Release Preview</span>
            <p class="token-body-sm text-muted-warm mb-0" data-design-text-token="body-sm">
              A personal Wi-Fi QR voucher will auto-generate right after your Check-In.
            </p>
          </div>
          <div class="wifi-qr-placeholder d-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true">
            <span class="material-symbols-outlined" style="font-size: 1.5rem;">qr_code</span>
          </div>
        </div>
      </article> -->

    </main>
  </div>


  <!-- Attendance sound feedback. Browser autoplay is unlocked by the first kiosk interaction. -->
  <button id="attendanceSoundToggle" type="button"
          aria-pressed="false" title="Enable attendance sounds"
          style="position:fixed;right:14px;bottom:14px;z-index:1100;border:1px solid rgba(143,29,29,.22);border-radius:999px;background:#fff;color:#8F1D1D;padding:9px 13px;font:600 12px/1.2 'Instrument Sans',sans-serif;box-shadow:0 5px 18px rgba(0,0,0,.14);cursor:pointer;">
      <span id="attendanceSoundIcon" aria-hidden="true">🔇</span>
      <span id="attendanceSoundLabel">Enable sound</span>
  </button>
  <audio id="attendanceCheckInSound" preload="auto">
      <source src="{{ asset('assets/attendance-audio/attendance-checkin.wav') }}" type="audio/wav">
  </audio>
  <audio id="attendanceCheckOutSound" preload="auto">
      <source src="{{ asset('assets/attendance-audio/attendance-checkout.wav') }}" type="audio/wav">
  </audio>

  <!-- Confetti Poppers Fallback Canvas -->
  <canvas id="confettiCanvas" class="position-fixed top-0 start-0 w-100 h-100 pe-none" style="z-index: 1060;" aria-hidden="true"></canvas>

  <!-- Corporate Live Attendance Toast (Crimson-Amber Gradient + Progress Bar) -->
  <div id="attendanceLiveToast" class="attendance-toast-wrap" role="status" aria-live="polite" hidden>
    <div class="toast-gradient-card position-relative">
      <div class="px-3 py-2 d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3 min-w-0">
          <div id="toastAvatar" class="toast-avatar-circle token-title-md">
            <span data-design-text-token="title-md">MN</span>
          </div>
          <div class="d-flex flex-column min-w-0">
            <span id="attendanceToastTitle" class="token-title-md text-white text-truncate" data-design-text-token="title-md">Meera Nair</span>
            <span id="attendanceToastMessage" class="token-body-sm text-truncate" style="color: var(--on-primary-container);" data-design-text-token="body-sm">Checked in successfully · EGC-1204</span>
          </div>
        </div>
        <span id="attendanceToastTime" class="token-mono-md text-white flex-shrink-0" data-design-text-token="mono-md">09:05:14 AM</span>
      </div>
      <div class="toast-progress-track" aria-hidden="true">
        <div id="toastProgressBar" class="toast-progress-fill toast-progress-active"></div>
      </div>
    </div>
  </div>



  <!-- =========================================================
       OPEN SCRIPT FUNCTIONS (Blade-Compatible Structure)
  ========================================================== -->
  <script>

    /* =========================================================
       CONFIGURATION
    ========================================================== */

    let attendanceQrTimer = null;
    let attendanceQrRefreshTimer = null;

    let attendanceQrExpiresAt = null;
    let attendanceQrGeneratedAt = null;

    let attendanceQrRequestRunning = false;

    const ATTENDANCE_QR_DURATION_SECONDS = 5 * 60;

    const ATTENDANCE_FALLBACK_IMAGE = @json(asset('assets/egc_images/auth/user_2.png'));

    const KIOSK_CONFIG_URL = @json(url('/daily-attendance-kiosk/config'));
    
    // Settings are prepared in the @php block to keep Blade parsing safe.
    const KIOSK_INITIAL_SETTINGS = @json($kioskInitialSettings);
    let attendanceToastTimer = null;
    let birthdayWishTimer = null;
    let kioskFestivalFrame = null;
    let kioskFestivalParticles = [];
    let kioskSettingsCurrent = KIOSK_INITIAL_SETTINGS;
    const attendanceSeenEvents = new Set(Array.from(document.querySelectorAll('[data-attendance-log-id]')).map(function (element) { return String(element.dataset.attendanceLogId); }));


    /* =========================================================
       CLOCK
    ========================================================== */

    // function updateAttendanceClock() {

    //     const now = new Date();


    //     $('#attendanceClock').text(
    //         now.toLocaleTimeString(
    //             [],
    //             {
    //                 hour: '2-digit',
    //                 minute: '2-digit',
    //                 second: '2-digit'
    //             }
    //         )
    //     );


    //     $('#headerCurrentDate').text(
    //         now.toLocaleDateString(
    //             [],
    //             {
    //                 weekday: 'short',
    //                 day: '2-digit',
    //                 month: 'short',
    //                 year: 'numeric'
    //             }
    //         )
    //     );
    // }

    function updateAttendanceClock() {
        const now = new Date();
        const hour24 = now.getHours();
        const hour12 = String(hour24 % 12 || 12).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const ampm = hour24 >= 12 ? 'PM' : 'AM';

        const dayElement = document.getElementById('headerCurrentDay');
        const dateElement = document.getElementById('headerCurrentDate');
        const normalClock = document.getElementById('attendanceClock');
        if (dayElement) dayElement.textContent = now.toLocaleDateString('en-IN', { weekday: 'long' });
        if (dateElement) dateElement.textContent = now.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
        if (normalClock) normalClock.textContent = now.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });

        if (document.getElementById('attendanceFlipClock')) {
            setFlipClockValue('clockHours', hour12);
            setFlipClockValue('clockMinutes', minutes);
            setFlipClockValue('clockSeconds', seconds);
            const ampmElement = document.getElementById('clockAmPm');
            if (ampmElement) ampmElement.textContent = ampm;
        }
    }

    function setFlipClockValue(id, value) {
        const element = document.getElementById(id);
        if (!element || element.textContent === value) return;
        element.textContent = value;
        element.classList.remove('flip-changed');
        // Force reflow so the flip animation restarts for the new value.
        void element.offsetWidth;
        element.classList.add('flip-changed');
    }

    function isValidKioskHex(value) {
        return typeof value === 'string' && /^#[0-9a-fA-F]{6}$/.test(value);
    }

    function stopKioskFestivalAnimation() {
        if (kioskFestivalFrame !== null) {
            cancelAnimationFrame(kioskFestivalFrame);
            kioskFestivalFrame = null;
        }
        const canvas = document.getElementById('festivalCanvas');
        if (canvas) {
            const context = canvas.getContext('2d');
            if (context) context.clearRect(0, 0, canvas.width, canvas.height);
        }
        kioskFestivalParticles = [];
    }

    function startKioskFestivalAnimation(settings) {
        stopKioskFestivalAnimation();
        const canvas = document.getElementById('festivalCanvas');
        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!canvas || !settings.animation_enabled || settings.animation_style === 'none' || reducedMotion) return;

        const context = canvas.getContext('2d');
        if (!context) return;
        const resizeCanvas = function () {
            canvas.width = Math.max(1, window.innerWidth);
            canvas.height = Math.max(1, window.innerHeight);
            canvas.style.width = canvas.width + 'px';
            canvas.style.height = canvas.height + 'px';
        };
        resizeCanvas();
        kioskFestivalParticles = Array.from({ length: 48 }, function () {
            return {
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                radius: settings.animation_style === 'snow' ? 1.5 + Math.random() * 3 : 1 + Math.random() * 2.2,
                speed: settings.animation_style === 'snow' ? .45 + Math.random() * 1.15 : .25 + Math.random() * .7,
                drift: (Math.random() - .5) * .45,
                alpha: .18 + Math.random() * .48
            };
        });

        function draw() {
            if (document.hidden) {
                kioskFestivalFrame = requestAnimationFrame(draw);
                return;
            }
            context.clearRect(0, 0, canvas.width, canvas.height);
            kioskFestivalParticles.forEach(function (particle, index) {
                particle.y += particle.speed;
                particle.x += particle.drift;
                if (particle.y > canvas.height + 8) particle.y = -8;
                if (particle.x > canvas.width + 8) particle.x = -8;
                if (particle.x < -8) particle.x = canvas.width + 8;
                context.save();
                context.globalAlpha = particle.alpha;
                context.fillStyle = settings.animation_style === 'snow' ? '#FFFFFF' : (index % 2 ? settings.accent_color : '#F5C45E');
                context.beginPath();
                context.arc(particle.x, particle.y, particle.radius, 0, Math.PI * 2);
                context.fill();
                context.restore();
            });
            kioskFestivalFrame = requestAnimationFrame(draw);
        }
        draw();
    }

    function kioskSettingEnabled(value) {
        return value === true || value === 1 || value === '1' || value === 'true' || value === 'yes' || value === 'on';
    }

    function applyAttendanceKioskTheme(settings) {
        if (!settings || typeof settings !== 'object') return;

        const screen = document.getElementById('qr_page_body');
        if (!screen) return;

        const allowedThemes = ['default', 'christmas', 'newyear', 'custom'];
        const themeKey = allowedThemes.indexOf(String(settings.theme_key || 'default').toLowerCase()) >= 0
            ? String(settings.theme_key || 'default').toLowerCase()
            : 'default';
        const root = document.documentElement;

        const primary = isValidKioskHex(settings.primary_color) ? settings.primary_color : '#8F1D1D';
        const secondary = isValidKioskHex(settings.secondary_color) ? settings.secondary_color : '#B52B25';
        const accent = isValidKioskHex(settings.accent_color) ? settings.accent_color : '#D97707';
        const page = isValidKioskHex(settings.page_background) ? settings.page_background : '#F4F6F9';
        const card = isValidKioskHex(settings.card_background) ? settings.card_background : '#FFFFFF';
        const text = isValidKioskHex(settings.text_color) ? settings.text_color : '#172033';
        const muted = isValidKioskHex(settings.muted_color) ? settings.muted_color : '#6B7280';

        /* Map admin settings to the exact design-system variables consumed by the UI. */
        const cssVariables = {
            '--kiosk-primary': primary,
            '--kiosk-secondary': secondary,
            '--kiosk-accent': accent,
            '--kiosk-page': page,
            '--kiosk-card': card,
            '--kiosk-text': text,
            '--kiosk-muted': muted,
            '--kiosk-surface-tint': page,
            '--surface': page,
            '--surface-low': card,
            '--surface-lowest': card,
            '--surface-container': card,
            '--surface-high': card,
            '--on-surface': text,
            '--on-surface-variant': muted,
            '--outline-variant': muted + '35',
            '--primary': primary,
            '--primary-container': primary,
            '--secondary': secondary,
            '--secondary-container': secondary + '22',
            '--warning': accent,
            '--warning-container': accent + '22',
            '--brand-crimson': primary,
            '--brand-amber': accent,
            '--kiosk-accent': accent
        };

        Object.keys(cssVariables).forEach(function (property) {
            root.style.setProperty(property, cssVariables[property]);
        });

        /* Preserve seasonal identity, but use admin colours for custom/default themes. */
        if (themeKey === 'christmas') {
            root.style.setProperty('--kiosk-header-bg', 'linear-gradient(135deg, ' + primary + ' 0%, ' + secondary + ' 55%, #14532D 100%)');
        } else if (themeKey === 'newyear') {
            root.style.setProperty('--kiosk-header-bg', 'linear-gradient(135deg, #1E1B4B 0%, ' + primary + ' 58%, ' + accent + ' 100%)');
        } else {
            root.style.setProperty('--kiosk-header-bg', primary);
        }

        screen.dataset.theme = themeKey;
        /* Theme selectors set local variables on the kiosk root; inline values must win. */
        screen.style.setProperty('--kiosk-surface-tint', page);
        screen.style.setProperty('--kiosk-header-bg', themeKey === 'christmas'
            ? 'linear-gradient(135deg, ' + primary + ' 0%, ' + secondary + ' 55%, #14532D 100%)'
            : (themeKey === 'newyear'
                ? 'linear-gradient(135deg, #1E1B4B 0%, ' + primary + ' 58%, ' + accent + ' 100%)'
                : primary));
        screen.style.setProperty('--kiosk-accent', accent);
        screen.dataset.flipClock = (themeKey === 'custom' && kioskSettingEnabled(settings.flip_clock_enabled)) ? '1' : '0';

        const animationEnabled = kioskSettingEnabled(settings.animation_enabled);
        const animationStyle = String(settings.animation_style || 'none').toLowerCase();
        screen.dataset.animationEnabled = animationEnabled ? '1' : '0';
        screen.dataset.animationStyle = animationStyle;
        screen.dataset.birthdayEnabled = kioskSettingEnabled(settings.birthday_wish_enabled) ? '1' : '0';
        screen.dataset.birthdayDuration = String(Math.max(5, Math.min(30, Number(settings.birthday_duration_seconds) || 10)));
        screen.dataset.attendanceEffects = kioskSettingEnabled(settings.attendance_effects_enabled) ? '1' : '0';

        const normalClock = document.getElementById('attendanceClock');
        const flipClock = document.getElementById('attendanceFlipClock');
        const flipEnabled = themeKey === 'custom' && kioskSettingEnabled(settings.flip_clock_enabled);
        if (normalClock) normalClock.style.display = flipEnabled ? 'none' : 'block';
        if (flipClock) flipClock.style.display = flipEnabled ? 'flex' : 'none';

        const title = document.getElementById('kioskThemeTitle');
        if (title) title.textContent = settings.theme_title || 'Daily Attendance';
        const message = document.getElementById('kioskSeasonalMessage');
        const banner = document.getElementById('kioskSeasonalBanner');
        let seasonalMessage = String(settings.seasonal_message || '').trim();
        if (!seasonalMessage && themeKey === 'christmas') seasonalMessage = 'Merry Christmas';
        if (!seasonalMessage && themeKey === 'newyear') seasonalMessage = 'Happy New Year';
        if (message) message.textContent = seasonalMessage;
        if (banner) banner.style.display = seasonalMessage ? 'block' : 'none';

        kioskSettingsCurrent = Object.assign({}, settings, {
            animation_enabled: animationEnabled,
            animation_style: animationStyle,
            accent_color: accent
        });
        startKioskFestivalAnimation(kioskSettingsCurrent);
    }

    async function syncAttendanceKioskTheme() {
        if (!KIOSK_CONFIG_URL) return;
        try {
            const response = await fetch(KIOSK_CONFIG_URL, {
                method: 'GET',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                cache: 'no-store'
            });
            if (!response.ok) return;
            const result = await response.json();
            if (result && result.status === 200 && result.settings) applyAttendanceKioskTheme(result.settings);
        } catch (error) {
            console.warn('Unable to sync attendance kiosk theme; retaining the last active theme.', error);
        }
    }


    updateAttendanceClock();

    setInterval(
        updateAttendanceClock,
        1000
    );


    /* =========================================================
       INITIALIZE
    ========================================================== */

    function generateQr() {

        clearAttendanceQrTimers();

        resetAttendanceQrUI();

        generateNewAttendanceQr();
    }


    /* =========================================================
       GENERATE QR
    ========================================================== */

    async function generateNewAttendanceQr() {

        /*
         * Prevent duplicate API requests.
         */
        if (attendanceQrRequestRunning) {
            return;
        }


        attendanceQrRequestRunning = true;

        showQrLoading(true);


        try {

            const response = await fetch(
                "{{ url('/gen_daily_checkin_qr/generate-qr') }}",
                {
                    method: 'GET',

                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    cache: 'no-store'
                }
            );


            if (!response.ok) {

                throw new Error(
                    `HTTP error: ${response.status}`
                );
            }


            const data = await response.json();

            console.log(
                'Attendance QR Response:',
                data
            );


            if (
                data.status !== 200 ||
                !data.qr_base64 ||
                !data.expires_at
            ) {

                throw new Error(
                    data.message ||
                    'QR generation failed'
                );
            }


            /* -----------------------------------------
               QR IMAGE
            ------------------------------------------ */

            const qrImage = document.getElementById('qrImage');
            const qrFallback = document.getElementById('qrFallbackSvg');
            const qrImageSource = String(data.qr_base64 || data.qr_image || data.image || '').trim();

            if (!qrImage) {
                throw new Error('QR image element #qrImage was not found in the page.');
            }
            if (!qrImageSource) {
                throw new Error('QR API response did not contain qr_base64 / qr_image.');
            }

            // Accept either a complete data URI or a raw base64 string.
            const normalizedQrSource = qrImageSource.startsWith('data:image/')
                ? qrImageSource
                : 'data:image/png;base64,' + qrImageSource;

            // Preload the new QR before replacing the current image.
            const newImage = new Image();
            await new Promise(function (resolve, reject) {
                newImage.onload = resolve;
                newImage.onerror = function () {
                    reject(new Error('Generated QR image could not be decoded by the browser.'));
                };
                newImage.src = normalizedQrSource;
            });

            // The HTML starts with the real image hidden. Remove the attribute,
            // then hide the decorative fallback so only the generated QR is visible.
            qrImage.src = normalizedQrSource;
            qrImage.removeAttribute('hidden');
            qrImage.style.display = 'block';

            if (qrFallback) {
                qrFallback.style.display = 'none';
                qrFallback.setAttribute('aria-hidden', 'true');
            }

            $('#qrImage').stop(true, true).fadeIn(200);


            /* -----------------------------------------
               DETAILS
            ------------------------------------------ */

            $('#qrDate').text(
                data.date_formatted ||
                formatCurrentDate()
            );


            $('#qrGeneratedAt').text(
                data.generated_at_formatted ||
                formatCurrentTime()
            );


            $('#qrExpiresAt').text(
                data.expires_at_formatted ||
                formatDateTime(
                    data.expires_at
                )
            );


            $('#download_qr_code_name').val(
                data.link || ''
            );


            /* -----------------------------------------
               TIMESTAMPS
            ------------------------------------------ */

            const validitySeconds = Number(data.validity_seconds);

            const effectiveValiditySeconds = validitySeconds > 0
                ? validitySeconds
                : ATTENDANCE_QR_DURATION_SECONDS;

            // Use a client-side absolute deadline so refresh does not depend
            // only on the one-second countdown interval (which browsers throttle).
            attendanceQrExpiresAt = Date.now() + effectiveValiditySeconds * 1000;

            // attendanceQrExpiresAt =
            //     parseServerDate(
            //         data.expires_at
            //     );


            attendanceQrGeneratedAt =
                data.generated_at
                    ? parseServerDate(
                        data.generated_at
                    )
                    : Date.now();


            if (
                !attendanceQrExpiresAt ||
                Number.isNaN(
                    attendanceQrExpiresAt
                )
            ) {

                throw new Error(
                    'Invalid QR expiration time'
                );
            }


            /* -----------------------------------------
               UI
            ------------------------------------------ */

            showQrLoading(false);


            setQrStatus(
                'active',
                'QR CODE ACTIVE'
            );


            $('#qrExpiredOverlay')
                .hide();


            startAttendanceQrCountdown();

            // Independent refresh scheduler: refresh even if the countdown
            // interval is delayed by the browser or kiosk display runtime.
            if (attendanceQrRefreshTimer) {
                clearTimeout(attendanceQrRefreshTimer);
            }
            attendanceQrRefreshTimer = window.setTimeout(function () {
                handleAttendanceQrExpired();
            }, Math.max(0, attendanceQrExpiresAt - Date.now()));

        } catch (error) {

            console.error(
                'Attendance QR Error:',
                error
            );


            showQrLoading(false);


            setQrStatus(
                'error',
                'QR GENERATION FAILED'
            );


            /*
             * Retry automatically.
             */
            if (attendanceQrRefreshTimer) {
                clearTimeout(attendanceQrRefreshTimer);
            }
            attendanceQrRefreshTimer = window.setTimeout(function retryAttendanceQr() {
                attendanceQrRefreshTimer = null;

                if (!navigator.onLine || attendanceQrRequestRunning) {
                    attendanceQrRefreshTimer = window.setTimeout(retryAttendanceQr, 5000);
                    return;
                }

                generateNewAttendanceQr();
            }, 5000);


        } finally {

            attendanceQrRequestRunning = false;
        }
    }


    /* =========================================================
       SERVER DATE PARSER
    ========================================================== */

    function parseServerDate(value) {

        if (!value) {
            return null;
        }


        /*
         * ISO / timezone aware value.
         */
        let parsed =
            new Date(value).getTime();


        if (!Number.isNaN(parsed)) {
            return parsed;
        }


        /*
         * Laravel datetime:
         * YYYY-MM-DD HH:mm:ss
         */
        parsed =
            new Date(
                value.replace(
                    ' ',
                    'T'
                )
            ).getTime();


        return parsed;
    }


    /* =========================================================
       COUNTDOWN
    ========================================================== */

    function startAttendanceQrCountdown() {

        clearInterval(
            attendanceQrTimer
        );


        updateAttendanceQrCountdown();


        attendanceQrTimer =
            setInterval(
                updateAttendanceQrCountdown,
                1000
            );
    }


    function updateAttendanceQrCountdown() {

        if (!attendanceQrExpiresAt) {
            return;
        }


        const now =
            Date.now();


        const remaining =
            Math.max(
                0,
                attendanceQrExpiresAt - now
            );


        const totalSeconds =
            Math.ceil(
                remaining / 1000
            );


        const minutes =
            Math.floor(
                totalSeconds / 60
            );


        const seconds =
            totalSeconds % 60;


        const formatted =
            String(minutes)
                .padStart(2, '0')
            +
            ':'
            +
            String(seconds)
                .padStart(2, '0');


        $('#qrCountdown')
            .text(formatted);


        /* -----------------------------------------
           PROGRESS
        ------------------------------------------ */

        const totalDuration =
            ATTENDANCE_QR_DURATION_SECONDS * 1000;


        const percentage =
            Math.max(
                0,
                Math.min(
                    100,
                    (
                        remaining /
                        totalDuration
                    ) * 100
                )
            );


        $('#qrProgressBar')
            .css(
                'width',
                percentage + '%'
            );


        /* -----------------------------------------
           WARNING STATES
        ------------------------------------------ */

        $('#qrCountdown')
            .removeClass(
                'warning danger'
            );


        if (totalSeconds <= 60) {

            $('#qrCountdown')
                .addClass('danger');

        } else if (totalSeconds <= 180) {

            $('#qrCountdown')
                .addClass('warning');
        }


        /* -----------------------------------------
           EXPIRED
        ------------------------------------------ */

        if (remaining <= 0) {

            handleAttendanceQrExpired();
        }
    }


    /* =========================================================
       EXPIRED
    ========================================================== */

    function handleAttendanceQrExpired() {

        clearInterval(
            attendanceQrTimer
        );


        attendanceQrTimer = null;


        $('#qrCountdown')
            .text('00:00')
            .removeClass('warning')
            .addClass('danger');


        $('#qrProgressBar')
            .css(
                'width',
                '0%'
            );


        $('#qrExpiredOverlay')
            .css(
                'display',
                'flex'
            );


        setQrStatus(
            'expired',
            'QR CODE REFRESHING'
        );


        if (attendanceQrRefreshTimer) {
            clearTimeout(attendanceQrRefreshTimer);
            attendanceQrRefreshTimer = null;
        }

        // Stop the countdown before requesting the next QR. This prevents
        // repeated expiry calls while the API request is in progress.
        generateNewAttendanceQr();
    }


    /* =========================================================
       STATUS
    ========================================================== */

    function setQrStatus(
        status,
        text
    ) {

        const statusElement = $('#qrLiveStatus');


        $('#qrStatusText').text(text);


        if (status === 'active') {

            statusElement.css({
                background: '#ecfdf3',
                color: '#15803d',
                borderColor: '#bbf7d0'
            });


            $('.qr-live-dot').css({
                background: '#16a34a'
            });
            statusElement.addClass('d-none');


        } else if (status === 'expired') {

            statusElement.css({
                background: '#fff7ed',
                color: '#c2410c',
                borderColor: '#fed7aa'
            });


            $('.qr-live-dot').css({
                background: '#f59e0b'
            });
          statusElement.removeClass('d-none');

        } else {

            statusElement.css({
                background: '#fef2f2',
                color: '#b91c1c',
                borderColor: '#fecaca'
            });


            $('.qr-live-dot').css({
                background: '#dc2626'
            });

            statusElement.removeClass('d-none');
        }
    }


    /* =========================================================
       LOADING
    ========================================================== */

    function showQrLoading(show) {

        if (show) {

            $('#qrImage')
                .hide();


            $('#qrLoading')
                .css(
                    'display',
                    'flex'
                );

        } else {

            $('#qrLoading')
                .hide();


            $('#qrImage')
                .show();
        }
    }


    /* =========================================================
       RESET
    ========================================================== */

    function resetAttendanceQrUI() {

        attendanceQrExpiresAt = null;
        attendanceQrGeneratedAt = null;


        $('#qrImage')
            .hide();


        $('#qrLoading')
            .css(
                'display',
                'flex'
            );


        $('#qrExpiredOverlay')
            .hide();


        $('#qrCountdown')
            .removeClass(
                'warning danger'
            )
            .text('--:--');


        $('#qrProgressBar')
            .css(
                'width',
                '100%'
            );


        $('#qrDate')
            .text('--');


        $('#qrGeneratedAt')
            .text('--');


        $('#qrExpiresAt')
            .text('--');


        $('#download_qr_code_name')
            .val('');


        setQrStatus(
            'active',
            'GENERATING SECURE QR'
        );
    }


    /* =========================================================
       CLEAR TIMERS
    ========================================================== */

    function clearAttendanceQrTimers() {

        if (attendanceQrTimer) {

            clearInterval(
                attendanceQrTimer
            );


            attendanceQrTimer = null;
        }


        if (attendanceQrRefreshTimer) {
            clearTimeout(attendanceQrRefreshTimer);
            attendanceQrRefreshTimer = null;
        }
    }


    /* =========================================================
       DATE HELPERS
    ========================================================== */

    function formatCurrentDate() {

        return new Date()
            .toLocaleDateString(
                [],
                {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                }
            );
    }


    function formatCurrentTime() {

        return new Date()
            .toLocaleTimeString(
                [],
                {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                }
            );
    }


    function formatDateTime(value) {

        const date =
            new Date(value);


        if (
            Number.isNaN(
                date.getTime()
            )
        ) {

            return value || '--';
        }


        return date.toLocaleTimeString(
            [],
            {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            }
        );
    }


    /* =========================================================
       TAB VISIBILITY
    ========================================================== */

    document.addEventListener(
        'visibilitychange',
        function () {

            if (
                document.visibilityState !==
                'visible'
            ) {
                return;
            }


            /*
             * Browser may throttle timers when
             * TV/tablet tab is inactive.
             *
             * Revalidate QR when display becomes active.
             */
            if (
                !attendanceQrExpiresAt ||
                Date.now() >= attendanceQrExpiresAt
            ) {

                clearAttendanceQrTimers();

                generateNewAttendanceQr();

            } else {

                /*
                 * Re-sync countdown immediately.
                 */
                startAttendanceQrCountdown();
            }
        }
    );


    /* =========================================================
       NETWORK RECOVERY
    ========================================================== */

    window.addEventListener(
        'online',
        function () {

            if (
                !attendanceQrExpiresAt ||
                Date.now() >= attendanceQrExpiresAt
            ) {

                clearAttendanceQrTimers();

                generateNewAttendanceQr();
            }
        }
    );


    /* =========================================================
       CLEANUP
    ========================================================== */

    window.addEventListener(
        'beforeunload',
        function () {

            clearAttendanceQrTimers();
        }
    );


    /* =========================================================
       REAL-TIME ATTENDANCE FEED (LARAVEL REVERB)
    ========================================================== */
    function escapeAttendanceText(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (char) {
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'})[char];
        });
    }

    const LIVE_ATTENDANCE_VISIBLE_MS = 10 * 1000;
    const liveAttendanceExpiryTimers = new WeakMap();

    function parseAttendanceEventTimestamp(value) {
        if (value === null || value === undefined || value === '') return NaN;

        if (typeof value === 'number' || /^\d+(\.\d+)?$/.test(String(value).trim())) {
            const numericValue = Number(value);
            return numericValue < 1000000000000 ? numericValue * 1000 : numericValue;
        }

        let timestampValue = String(value).trim();
        if (!timestampValue) return NaN;

        // MySQL datetime values have no timezone suffix; interpret them as India time.
        if (/^\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2}(\.\d+)?$/.test(timestampValue)) {
            timestampValue = timestampValue.replace(' ', 'T') + '+05:30';
        }

        return Date.parse(timestampValue);
    }

    function getAttendanceEventTimestamp(item) {
        const candidates = [
            item.timestamp,
            item.activity_at,
            item.attendance_datetime,
            item.created_at,
            item.datetime
        ];

        for (const candidate of candidates) {
            const parsed = parseAttendanceEventTimestamp(candidate);
            if (Number.isFinite(parsed)) return parsed;
        }

        return NaN;
    }

    function showLiveAttendanceEmptyState() {
        const list = document.getElementById('liveAttendanceList');
        if (!list || list.querySelector('.live-attendance-item')) return;

        if (!document.getElementById('liveFeedEmpty')) {
            const empty = document.createElement('div');
            empty.className = 'live-feed-empty';
            empty.id = 'liveFeedEmpty';
            empty.innerHTML = '<i class="mdi mdi-account-clock-outline" style="font-size:28px;display:block;margin-bottom:8px"></i>No attendance activity yet';
            list.appendChild(empty);
        }
    }

    function removeLiveAttendanceRow(row) {
        if (!row) return;

        const timer = liveAttendanceExpiryTimers.get(row);
        if (timer) {
            window.clearTimeout(timer);
            liveAttendanceExpiryTimers.delete(row);
        }

        if (row.isConnected) row.remove();
        showLiveAttendanceEmptyState();
    }

    function expireLiveAttendanceRow(row) {
        if (!row || !row.isConnected) return;

        const expiresAt = Number(row.dataset.attendanceExpiresAt || 0);
        const remainingMs = expiresAt - Date.now();

        // Re-arm if the browser fired a timer early.
        if (remainingMs > 0) {
            const timer = window.setTimeout(function () {
                expireLiveAttendanceRow(row);
            }, remainingMs);
            liveAttendanceExpiryTimers.set(row, timer);
            return;
        }

        removeLiveAttendanceRow(row);
    }

    function scheduleLiveAttendanceExpiry(row, activityTimestamp, startFromReceipt) {
        if (!row) return;

        const activityTime = parseAttendanceEventTimestamp(activityTimestamp);
        const baseTime = startFromReceipt || !Number.isFinite(activityTime)
            ? Date.now()
            : activityTime;

        const expiresAt = baseTime + LIVE_ATTENDANCE_VISIBLE_MS;
        row.dataset.attendanceExpiresAt = String(expiresAt);

        const remainingMs = expiresAt - Date.now();
        if (remainingMs <= 0) {
            removeLiveAttendanceRow(row);
            return;
        }

        const previousTimer = liveAttendanceExpiryTimers.get(row);
        if (previousTimer) window.clearTimeout(previousTimer);

        const timer = window.setTimeout(function () {
            expireLiveAttendanceRow(row);
        }, remainingMs);

        liveAttendanceExpiryTimers.set(row, timer);
    }

    function initializeLiveAttendanceExpiry() {
        document.querySelectorAll('#liveAttendanceList .live-attendance-item').forEach(function (row) {
            scheduleLiveAttendanceExpiry(row, row.dataset.attendanceTimestamp, false);
        });
        showLiveAttendanceEmptyState();
    }

    function refreshLiveAttendanceExpiry() {
        document.querySelectorAll('#liveAttendanceList .live-attendance-item').forEach(function (row) {
            expireLiveAttendanceRow(row);
        });
    }

    // Background tabs can throttle timers. Re-check absolute expiry as soon as
    // the kiosk becomes visible or focused again.
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) refreshLiveAttendanceExpiry();
    });
    window.addEventListener('focus', refreshLiveAttendanceExpiry);
    window.addEventListener('pageshow', refreshLiveAttendanceExpiry);


    /* =========================================================
       ATTENDANCE SOUND FEEDBACK
       Plays once for each accepted, de-duplicated Reverb event.
       Chrome/Edge require one user gesture before kiosk audio.
    ========================================================== */
    let attendanceSoundEnabled = false;
    let attendanceSoundUnlocked = false;

    function updateAttendanceSoundControl() {
        const button = document.getElementById('attendanceSoundToggle');
        const icon = document.getElementById('attendanceSoundIcon');
        const label = document.getElementById('attendanceSoundLabel');
        if (!button) return;

        button.setAttribute('aria-pressed', attendanceSoundEnabled ? 'true' : 'false');
        button.title = attendanceSoundEnabled ? 'Attendance sounds enabled' : 'Enable attendance sounds';
        if (icon) icon.textContent = attendanceSoundEnabled ? '🔊' : '🔇';
        if (label) label.textContent = attendanceSoundEnabled ? 'Sound on' : 'Enable sound';
    }

    function unlockAttendanceAudio() {
        if (attendanceSoundUnlocked) return;
        const audio = document.getElementById('attendanceCheckInSound');
        if (!audio) return;

        // Muted play/pause primes the media element within the user's gesture.
        const wasMuted = audio.muted;
        audio.muted = true;
        const unlockAttempt = audio.play();

        if (unlockAttempt && typeof unlockAttempt.then === 'function') {
            unlockAttempt.then(function () {
                audio.pause();
                audio.currentTime = 0;
                audio.muted = wasMuted;
                attendanceSoundUnlocked = true;
            }).catch(function () {
                audio.muted = wasMuted;
            });
        } else {
            audio.pause();
            audio.currentTime = 0;
            audio.muted = wasMuted;
            attendanceSoundUnlocked = true;
        }
    }

    function playAttendanceSound(action) {
        if (!attendanceSoundEnabled) return;

        const audioId = action === 'checkout'
            ? 'attendanceCheckOutSound'
            : 'attendanceCheckInSound';
        const audio = document.getElementById(audioId);
        if (!audio) return;

        if (!attendanceSoundUnlocked) {
            // Attempt playback; if browser policy blocks it, the sound toggle remains available.
            unlockAttendanceAudio();
        }

        try {
            audio.pause();
            audio.currentTime = 0;
            audio.volume = 0.48;
            const playback = audio.play();
            if (playback && typeof playback.catch === 'function') {
                playback.catch(function (error) {
                    console.info('Attendance sound is waiting for a user gesture:', error);
                });
            }
        } catch (error) {
            console.info('Attendance sound could not be played:', error);
        }
    }

    function initializeAttendanceSound() {
        const button = document.getElementById('attendanceSoundToggle');
        if (!button) return;

        button.addEventListener('click', function () {
            attendanceSoundEnabled = !attendanceSoundEnabled;
            if (attendanceSoundEnabled) unlockAttendanceAudio();
            updateAttendanceSoundControl();
        });

        // Any deliberate kiosk interaction unlocks sound for subsequent events.
        document.addEventListener('pointerdown', unlockAttendanceAudio, { once: true, passive: true });
        document.addEventListener('keydown', unlockAttendanceAudio, { once: true });
        updateAttendanceSoundControl();
    }

    function renderLiveAttendance(item) {
        if (!item || typeof item !== 'object') return;

        // Support both the event's {attendance: {...}} payload and direct attendance payloads.
        const activity = item.attendance && typeof item.attendance === 'object'
            ? item.attendance
            : (item.data && item.data.attendance && typeof item.data.attendance === 'object'
                ? item.data.attendance
                : item);

        if (!activity.staff_name) return;

        const list = document.getElementById('liveAttendanceList');
        if (!list) return;

        const eventTime = getAttendanceEventTimestamp(activity);
        if (!Number.isFinite(eventTime) || (Date.now() - eventTime) >= LIVE_ATTENDANCE_VISIBLE_MS) {
            return;
        }

        const eventTimestamp = new Date(eventTime).toISOString();
        const id = String(
            activity.id ||
            activity.attendance_log_id ||
            activity.log_id ||
            (activity.staff_id + '-' + activity.action + '-' + eventTimestamp)
        );

        if (attendanceSeenEvents.has(id)) return;
        attendanceSeenEvents.add(id);

        // Bound the deduplication cache for long-running reception screens.
        if (attendanceSeenEvents.size > 500) {
            const oldestSeenId = attendanceSeenEvents.values().next().value;
            attendanceSeenEvents.delete(oldestSeenId);
        }

        const empty = document.getElementById('liveFeedEmpty');
        if (empty) empty.remove();

        const rawAction = String(activity.action || activity.type || '').toLowerCase().replace(/[\\s_-]/g, '');
        const action = rawAction === 'checkout' ? 'checkout' : 'checkin';

        // Sound plays only once for each unique attendance event received over Reverb.
        playAttendanceSound(action);

        const row = document.createElement('article');
        row.className = 'live-attendance-item live-attendance-event';
        row.dataset.attendanceLogId = id;
        row.dataset.attendanceTimestamp = eventTimestamp;

        const image = escapeAttendanceText(activity.image || ATTENDANCE_FALLBACK_IMAGE);
        const name = escapeAttendanceText(activity.staff_name);
        const staffId = escapeAttendanceText(activity.staff_id || '');
        const activityTime = activity.time || new Date(eventTime).toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        const time = escapeAttendanceText(activityTime);
        const label = escapeAttendanceText(
            activity.action_label || (action === 'checkout' ? 'Checked Out' : 'Checked In')
        );

        const allowedMoments = ['on_time', 'late_checkin', 'early_checkin', 'early_checkout'];
        const moment = allowedMoments.indexOf(activity.attendance_moment) >= 0 ? activity.attendance_moment : '';
        const momentLabel = moment ? escapeAttendanceText(activity.moment_label || '') : '';
        const momentSuffix = moment && Number(activity.minutes_difference) > 0
            ? ' · ' + escapeAttendanceText(String(activity.minutes_difference)) + ' min'
            : '';

        row.innerHTML = `
            <img class="live-attendance-avatar" src="${image}" alt="${name}">
            <div class="live-attendance-details">
                <div class="live-attendance-name">${name}</div>
                <div class="live-attendance-meta">${staffId} · ${time}</div>
                ${moment ? `<span class="live-attendance-moment ${moment}">${momentLabel}${momentSuffix}</span>` : ''}
            </div>
            <span class="live-attendance-action ${action}">${label}</span>`;

        row.querySelector('img').addEventListener('error', function () {
            this.src = ATTENDANCE_FALLBACK_IMAGE;
        }, { once: true });

        list.prepend(row);
        scheduleLiveAttendanceExpiry(row, eventTimestamp, true);

        // Keep check-in and check-out as distinct activity rows, but bound the DOM size.
        while (list.querySelectorAll('.live-attendance-item').length > 30) {
            const oldestRow = list.querySelector('.live-attendance-item:last-of-type');
            if (!oldestRow || oldestRow === row) break;
            removeLiveAttendanceRow(oldestRow, false);
        }

        showAttendanceToast(activity, action);
        if (action === 'checkin' && (activity.birthday === true || activity.birthday === 1 || activity.birthday === '1')) {
            showBirthdayWish(activity);
        }
        if (kioskSettingsCurrent && kioskSettingsCurrent.attendance_effects_enabled && activity.attendance_moment) {
            showAttendanceMomentEffect(activity);
        }
    }

    let attendanceConfettiFrame = null;
    let attendanceConfettiLastBurstAt = 0;

    function stopAttendanceConfetti() {
        if (attendanceConfettiFrame !== null) {
            cancelAnimationFrame(attendanceConfettiFrame);
            attendanceConfettiFrame = null;
        }
        attendanceConfettiLastBurstAt = 0;
        if (typeof confetti === 'function') {
            // Clear particles immediately when the attendance toast disappears.
            confetti.reset();
        }
    }

    function startAttendanceConfetti() {
        stopAttendanceConfetti();

        if (typeof confetti !== 'function') return;
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        function burst(originX, angle) {
            confetti({
                particleCount: 85,
                spread: 92,
                startVelocity: 43,
                angle: angle,
                origin: { x: originX, y: 0.62 },
                scalar: 1.05,
                ticks: 155,
                zIndex: 20000
            });
        }

        burst(0.15, 60);
        burst(0.85, 120);

        function frame(timestamp) {
            // A controlled burst roughly every 145ms creates a fuller celebration without an unbounded particle loop.
            if (timestamp - attendanceConfettiLastBurstAt >= 145) {
                attendanceConfettiLastBurstAt = timestamp;
                confetti({
                    particleCount: 18,
                    spread: 100,
                    startVelocity: 32,
                    origin: { x: Math.random(), y: Math.random() * 0.35 + 0.15 },
                    scalar: 0.95,
                    ticks: 135,
                    zIndex: 20000
                });
            }
            attendanceConfettiFrame = requestAnimationFrame(frame);
        }

        attendanceConfettiFrame = requestAnimationFrame(frame);
    }

    function showAttendanceToast(item, action) {
        const toast = document.getElementById('attendanceLiveToast');
        if (!toast) return;
        const avatar = document.getElementById('toastAvatar');
        const title = document.getElementById('attendanceToastTitle');
        const message = document.getElementById('attendanceToastMessage');
        const time = document.getElementById('attendanceToastTime');
        if (avatar) {
            let avatarImage = avatar.querySelector('img');
            if (!avatarImage) {
                avatar.textContent = '';
                avatarImage = document.createElement('img');
                avatarImage.alt = '';
                avatarImage.style.width = '100%';
                avatarImage.style.height = '100%';
                avatarImage.style.objectFit = 'cover';
                avatarImage.style.borderRadius = '50%';
                avatar.appendChild(avatarImage);
            }
            avatarImage.onerror = function () {
                this.onerror = null;
                this.src = ATTENDANCE_FALLBACK_IMAGE;
            };
            avatarImage.src = item.image || ATTENDANCE_FALLBACK_IMAGE;
        }
        if (title) title.textContent = item.staff_name || 'Employee';

        const actionText = action === 'checkout' ? 'Checked out successfully' : 'Checked in successfully';
        const momentLabel = item.moment_label ? String(item.moment_label) : '';
        const minutes = Number(item.minutes_difference) > 0 ? ' · ' + Number(item.minutes_difference) + ' min' : '';
        const momentIcon = item.attendance_moment === 'late_checkin' ? '⏰ ' : (item.attendance_moment === 'early_checkin' ? '🌅 ' : (item.attendance_moment === 'early_checkout' ? '🌇 ' : ''));
        if (message) message.textContent = actionText + (item.staff_id ? ' · ' + item.staff_id : '') + (momentLabel ? ' · ' + momentIcon + momentLabel + minutes : '');
        if (time) time.textContent = item.time || '';

        toast.hidden = false;
        toast.removeAttribute('hidden');
        toast.setAttribute('aria-hidden', 'false');
        toast.classList.remove('moment-late', 'moment-early');
        if (item.attendance_moment === 'late_checkin' || item.attendance_moment === 'early_checkout') toast.classList.add('moment-late');
        if (item.attendance_moment === 'early_checkin') toast.classList.add('moment-early');
        toast.classList.add('show');

        if (attendanceToastTimer) clearTimeout(attendanceToastTimer);
        startAttendanceConfetti(); // Match the old attendance toast: always show the confetti poppers.

        attendanceToastTimer = setTimeout(function () {
            toast.classList.remove('show', 'moment-late', 'moment-early');
            toast.setAttribute('aria-hidden', 'true');
            toast.hidden = true;
            stopAttendanceConfetti();
            attendanceToastTimer = null;
        }, 4500);
    }

    function showAttendanceMomentEffect(item) {
        const moment = String(item.attendance_moment || '');
        const allowed = ['late_checkin', 'early_checkin', 'early_checkout'];
        if (allowed.indexOf(moment) < 0) return;
        const toast = document.getElementById('attendanceLiveToast');
        if (toast) {
            toast.classList.remove('moment-late', 'moment-early');
            toast.classList.add(moment === 'early_checkin' ? 'moment-early' : 'moment-late');
        }
    }

    function showBirthdayWish(activity) {
        const screen = document.getElementById('qr_page_body');
        const overlay = document.getElementById('birthdayWishOverlay');
        const name = document.getElementById('birthdayWishName');
        if (!screen || !overlay || screen.dataset.birthdayEnabled !== '1') return;

        if (name) name.textContent = activity.staff_name || 'Our Team Member';
        overlay.classList.add('show');
        overlay.setAttribute('aria-hidden', 'false');
        if (birthdayWishTimer) clearTimeout(birthdayWishTimer);

        if (typeof confetti === 'function' && !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
            const colors = ['#8F1D1D', '#D97707', '#16A34A', '#F8D35E', '#FFFFFF'];
            [0, 180, 360].forEach(function (delay) {
                setTimeout(function () {
                    confetti({ particleCount: 70, spread: 100, startVelocity: 38, origin: { x: .5, y: .65 }, colors: colors, zIndex: 12000 });
                }, delay);
            });
        }

        const duration = Math.max(5, Math.min(30, Number(screen.dataset.birthdayDuration) || 10)) * 1000;
        birthdayWishTimer = setTimeout(function () {
            overlay.classList.remove('show');
            overlay.setAttribute('aria-hidden', 'true');
            birthdayWishTimer = null;
            if (typeof confetti === 'function') confetti.reset();
        }, duration);
    }


    function connectAttendanceReverb() {
        if (!window.ERPRealtime || typeof window.ERPRealtime.channel !== 'function') {
            console.error('Shared ERP Reverb client is unavailable. Check the common Blade layout scripts.');
            return;
        }

        const channel = window.ERPRealtime.channel('attendance.reception');
        if (!channel) {
            console.error('Attendance reception channel could not be initialized. Check the Reverb public endpoint configuration.');
            return;
        }

        channel.listen('.attendance.updated', function (event) {
            renderLiveAttendance(event || {});
        });

        const connection = window.ERPRealtime.connection();
        if (connection) {
            connection.bind('connected', function () {
                console.info('Attendance kiosk connected to Laravel Reverb.');
            });
            connection.bind('error', function (error) {
                console.error('Attendance Reverb connection error:', error);
            });
        }
    }

    /* START  */
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden && kioskSettingsCurrent) startKioskFestivalAnimation(kioskSettingsCurrent);
    });
    window.addEventListener('resize', function () {
        if (kioskSettingsCurrent) startKioskFestivalAnimation(kioskSettingsCurrent);
    }, { passive: true });

    document.addEventListener(
        'DOMContentLoaded',
        function () {
            initializeLiveAttendanceExpiry();
            initializeAttendanceSound();
            applyAttendanceKioskTheme(KIOSK_INITIAL_SETTINGS);
            syncAttendanceKioskTheme();
            window.setInterval(syncAttendanceKioskTheme, 60000);
            generateQr();
            connectAttendanceReverb();
        }
    );


</script>


</div>
@endsection
