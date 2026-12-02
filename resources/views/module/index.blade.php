@extends('manager::template.page')

@php
    $t = fn (string $key): string => trans('jRelations::module.' . $key, [], $language);
@endphp
<style>
    .rr-type-fields {
        display: grid;
        grid-template-columns: minmax(12rem, 0.8fr) minmax(0, 1.6fr);
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .rr-type-input {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 2.5rem;
        box-sizing: border-box;
    }

    .rr-template-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem 0.75rem;
    }

    .rr-template-option {
        display: flex;
        align-items: flex-start;
        gap: 0.625rem;
        min-width: 0;
        margin: 0;
        padding: 0.75rem;
        border: 1px solid var(--tblr-border-color, #d5dce5);
        border-radius: 0.375rem;
        cursor: pointer;
    }

    .rr-template-option input {
        flex: 0 0 auto;
        margin-top: 0.25rem;
    }

    .rr-type-summary {
        display: grid;
        grid-template-columns: minmax(9rem, 0.7fr) minmax(12rem, 1fr) minmax(16rem, 2fr);
        gap: 1rem;
        margin-bottom: 0.75rem;
    }

    @media (max-width: 767.98px) {
        .rr-type-fields,
        .rr-type-summary {
            grid-template-columns: minmax(0, 1fr);
        }

        .rr-template-list {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>

@section('content')
    <h1>{!! svg('tabler-link', ['aria-hidden' => 'true'])->toHtml() !!} {{ $t('title') }}</h1>
    <p>{{ $t('description') }}</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="card mb-3">
        <div class="card-header"><strong>{{ $t('types_title') }}</strong></div>
        <div class="card-body">
            <form method="post" action="{{ route('jRelations.types.store') }}" class="mb-4">
                @csrf
                <div class="rr-type-fields">
                    <div>
                        <label for="rr-slug">{{ $t('slug') }}</label>
                        <input class="form-control rr-type-input" id="rr-slug" name="slug" required pattern="[a-z0-9]+(-[a-z0-9]+)*" maxlength="100">
                    </div>
                    <div>
                        <label for="rr-name">{{ $t('name') }}</label>
                        <input class="form-control rr-type-input" id="rr-name" name="name" required maxlength="150">
                    </div>
                </div>
                <fieldset class="mb-3">
                    <legend class="h6">{{ $t('type_templates') }}</legend>
                    <p class="text-muted">{{ $t('type_templates_help') }}</p>
                    <div class="rr-template-list">
                        @foreach ($templates as $template)
                            <label class="rr-template-option">
                                <input
                                    type="checkbox"
                                    name="templates[]"
                                    value="{{ $template->id }}"
                                >
                                <span>
                                    {{ $template->templatename }}
                                    <small class="text-muted">#{{ $template->id }}</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <div>
                    <button class="btn btn-primary" type="submit">{{ $t('add_type') }}</button>
                </div>
            </form>

            @forelse ($types as $type)
                <div class="border-top py-2">
                    <div class="rr-type-summary">
                        <div>
                            <strong>{{ $t('slug') }}</strong>
                            <div>{{ $type->slug }}</div>
                        </div>
                        <div>
                            <strong>{{ $t('name') }}</strong>
                            <div>{{ $type->name }}</div>
                        </div>
                        <div>
                            <strong>{{ $t('type_templates') }}</strong>
                            <div>
                                @foreach ($type->templates as $template)
                                    {{ $template->templatename }}@unless ($loop->last), @endunless
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <form method="post" action="{{ route('jRelations.types.delete', ['type' => $type->id]) }}"
                          onsubmit="return confirm(this.dataset.confirm);" data-confirm="{{ $t('confirm_delete') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger" type="submit">{{ $t('delete') }}</button>
                    </form>
                </div>
            @empty
                <p class="text-muted mb-0">{{ $t('empty_types') }}</p>
            @endforelse
        </div>
    </section>
@endsection
