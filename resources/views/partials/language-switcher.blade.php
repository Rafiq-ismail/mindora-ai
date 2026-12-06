
<form action="{{ route('language.update') }}" method="POST" style="display: inline-flex; align-items: center; gap: 8px;">
    @csrf

    <label for="language" style="font-size: 14px; font-weight: 600;">
        🌐 {{ __('messages.language') }}:
    </label>

    <select
        name="language"
        id="language"
        onchange="this.form.submit()"
        style="padding: 9px 12px; border: 1px solid #ddd; border-radius: 10px; background: white; cursor: pointer; font-size: 14px;"
    >
        <option value="ms" {{ app()->getLocale() === 'ms' ? 'selected' : '' }}>🇲🇾 Bahasa Melayu</option>
        <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>🇬🇧 English</option>
        <option value="ar" {{ app()->getLocale() === 'ar' ? 'selected' : '' }}>🇸🇦 العربية</option>
        <option value="zh" {{ app()->getLocale() === 'zh' ? 'selected' : '' }}>🇨🇳 中文</option>
        <option value="es" {{ app()->getLocale() === 'es' ? 'selected' : '' }}>🇪🇸 Español</option>
        <option value="fr" {{ app()->getLocale() === 'fr' ? 'selected' : '' }}>🇫🇷 Français</option>
        <option value="ja" {{ app()->getLocale() === 'ja' ? 'selected' : '' }}>🇯🇵 日本語</option>
        <option value="ko" {{ app()->getLocale() === 'ko' ? 'selected' : '' }}>🇰🇷 한국어</option>
        <option value="id" {{ app()->getLocale() === 'id' ? 'selected' : '' }}>🇮🇩 Bahasa Indonesia</option>
    </select>
</form>
