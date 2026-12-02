@extends('jRelations::module.evo.layout')
@php($t = fn (string $key) => trans('jRelations::module.' . $key, [], $uiLocale))
@section('title', $t('title'))

@section('content')
    <header class="evo-ui-surface__header evo-ui-jrelations__header">
        <div>
            <h1>{{ $t('title') }}</h1>
            <p>{{ $t('description') }}</p>
        </div>
        <x-evo::icon name="link" class="evo-ui-jrelations__header-icon" />
    </header>

    @if (session('status'))
        <div class="evo-ui-jrelations__notice" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="evo-ui-jrelations__notice" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <x-evo::card>
        <header class="evo-ui-surface__header">
            <h2>{{ $t('types_title') }}</h2>
        </header>

        <form method="post" action="{{ route('jRelations.types.store') }}">
            @csrf
            <div class="evo-ui-jrelations__type-fields">
                <label class="evo-ui-jrelations__field" for="rr-slug">
                    <span>{{ $t('slug') }}</span>
                    <input class="evo-ui-input" id="rr-slug" name="slug" required pattern="[a-z0-9]+(-[a-z0-9]+)*" maxlength="100">
                </label>
                <label class="evo-ui-jrelations__field" for="rr-name">
                    <span>{{ $t('name') }}</span>
                    <input class="evo-ui-input" id="rr-name" name="name" required maxlength="150">
                </label>
            </div>

            <fieldset>
                <legend>{{ $t('type_templates') }}</legend>
                <p>{{ $t('type_templates_help') }}</p>
                <div class="evo-ui-jrelations__templates">
                    @foreach ($templates as $template)
                        <label class="evo-ui-jrelations__template">
                            <input type="checkbox" name="templates[]" value="{{ $template->id }}">
                            <span>{{ $template->templatename }} <small>#{{ $template->id }}</small></span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="evo-ui-jrelations__actions">
                <button class="evo-ui-btn evo-ui-btn--primary evo-ui-btn--filled" type="submit">
                    <x-evo::icon name="plus" class="evo-ui-btn__icon" />
                    <span class="evo-ui-btn__label">{{ $t('add_type') }}</span>
                </button>
            </div>
        </form>
    </x-evo::card>

    @if ($types->isNotEmpty())
        <section class="evo-ui-jrelations__type-list" aria-label="{{ $t('types_title') }}">
            @foreach ($types as $type)
                <x-evo::card>
                    <div class="evo-ui-jrelations__type-summary">
                        <div>
                            <span class="evo-ui-jrelations__summary-label">{{ $t('slug') }}</span>
                            <code>{{ $type->slug }}</code>
                        </div>
                        <div>
                            <span class="evo-ui-jrelations__summary-label">{{ $t('name') }}</span>
                            <strong>{{ $type->name }}</strong>
                        </div>
                        <div>
                            <span class="evo-ui-jrelations__summary-label">{{ $t('type_templates') }}</span>
                            <span>
                                @foreach ($type->templates as $template)
                                    {{ $template->templatename }}@unless ($loop->last), @endunless
                                @endforeach
                            </span>
                        </div>
                    </div>
                    <div class="evo-ui-jrelations__actions">
                        <form method="post" action="{{ route('jRelations.types.delete', ['type' => $type->id]) }}"
                              onsubmit="return confirm(this.dataset.confirm);" data-confirm="{{ $t('confirm_delete') }}">
                            @csrf
                            <button class="evo-ui-btn evo-ui-btn--danger" type="submit">
                                <x-evo::icon name="trash" class="evo-ui-btn__icon" />
                                <span class="evo-ui-btn__label">{{ $t('delete') }}</span>
                            </button>
                        </form>
                    </div>
                </x-evo::card>
            @endforeach
        </section>
    @else
        <x-evo::card>
            <p class="evo-ui-empty">{{ $t('empty_types') }}</p>
        </x-evo::card>
    @endif
@endsection
