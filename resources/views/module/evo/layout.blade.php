<!doctype html>
<html class="evo-ui-page {{ $themeClasses }}" lang="{{ $uiLocale }}" data-theme="{{ $theme }}" data-theme-mode="{{ $themeMode }}" style="background-color: var(--evo-ui-bg, {{ $themeBackground }})">
<head>
    <meta charset="utf-8">
    <meta name="color-scheme" content="{{ $themeMode === 'dark' ? 'dark light' : 'light dark' }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', trans('jRelations::module.title', [], $uiLocale))</title>
    @include('evo::partials.assets')
    <style>
        .evo-ui-jrelations{max-width:1180px;margin:0 auto;padding:24px}
        .evo-ui-jrelations__header{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:20px}
        .evo-ui-jrelations__header h1{margin:0;font-size:22px}
        .evo-ui-jrelations__header p{margin:5px 0 0;color:var(--evo-ui-muted);font-size:13px}
        .evo-ui-jrelations__header-icon{width:42px;height:42px;flex:none;color:var(--evo-ui-primary)}
        .evo-ui-jrelations__type-list{display:grid;gap:12px}
        .evo-ui-jrelations__type-fields{display:grid;grid-template-columns:minmax(180px,.7fr) minmax(0,1.3fr);gap:14px;margin-bottom:18px}
        .evo-ui-jrelations__field{display:grid;gap:6px;min-width:0}
        .evo-ui-jrelations__field .evo-ui-input{display:block;width:100%;min-width:0;box-sizing:border-box}
        .evo-ui-jrelations__templates{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px 12px}
        .evo-ui-jrelations__template{display:flex;align-items:flex-start;gap:9px;min-width:0;margin:0;padding:11px 13px;border:1px solid var(--evo-ui-border);border-radius:var(--evo-ui-radius);cursor:pointer}
        .evo-ui-jrelations__template input{flex:none;margin-top:3px;accent-color:var(--evo-ui-primary)}
        .evo-ui-jrelations__type-summary{display:grid;grid-template-columns:minmax(120px,.7fr) minmax(160px,1fr) minmax(220px,2fr);gap:14px}
        .evo-ui-jrelations__summary-label{display:block;margin-bottom:4px;color:var(--evo-ui-muted);font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.04em}
        .evo-ui-jrelations__notice{margin-bottom:14px;padding:12px 14px;border:1px solid var(--evo-ui-border);border-radius:var(--evo-ui-radius);background:var(--evo-ui-surface)}
        .evo-ui-jrelations__actions{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:16px}
        @media(max-width:700px){.evo-ui-jrelations{padding:16px}.evo-ui-jrelations__type-fields,.evo-ui-jrelations__type-summary{grid-template-columns:minmax(0,1fr)}.evo-ui-jrelations__templates{grid-template-columns:minmax(0,1fr)}}
    </style>
</head>
<body class="evo-ui-page {{ $themeClasses }}" data-theme="{{ $theme }}" data-theme-mode="{{ $themeMode }}" style="background-color: var(--evo-ui-bg, {{ $themeBackground }})">
    <div class="evo-ui {{ $themeClasses }}" data-evo-ui-root data-theme="{{ $theme }}" data-theme-mode="{{ $themeMode }}">
        <main class="evo-ui-jrelations">@yield('content')</main>
    </div>
</body>
</html>
