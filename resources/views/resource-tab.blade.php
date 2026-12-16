@php
    $t = fn(string $key): string => trans('jRelations::module.' . $key, [], $locale);
    $tabId = 'jRelationsTab';
@endphp
<style>
    #{{ $tabId }} .rr-search {
        display: block;
        width: 100%;
        min-height: 2.5rem;
        box-sizing: border-box;
    }

    #{{ $tabId }} .rr-relation-type .card-body>label {
        display: block;
    }

    #{{ $tabId }} .rr-search-choice {
        flex: 0 0 auto;
        margin: 0.25rem 0.5rem 0 0;
    }

    #{{ $tabId }} .rr-resource-relations {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    /* Якщо типів зв’язків більше одного — розкладаємо акордеони в адаптивні колонки */
    #{{ $tabId }} .rr-resource-relations.rr-resource-relations--columns {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr));
        gap: 0.75rem 1rem;
        align-items: start;
    }

    #{{ $tabId }} .rr-resource-relations>.rr-relation-type {
        box-sizing: border-box;
        width: 100%;
        max-width: 100%;
        height: auto;
        min-height: 0;
        flex-shrink: 1;
        overflow: visible;
        margin: 0;
    }

    #{{ $tabId }} .rr-accordion-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        width: 100%;
        text-align: left;
        cursor: pointer;
        border: 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.125);
        background-clip: padding-box;
        transition: background-color 0.15s ease;
    }

    #{{ $tabId }} .rr-relation-type:not(.is-open)>.rr-accordion-toggle {
        border-bottom-color: transparent;
    }

    #{{ $tabId }} .rr-accordion-toggle:hover,
    #{{ $tabId }} .rr-accordion-toggle:focus-visible {
        background-color: rgba(0, 0, 0, 0.04);
    }

    #{{ $tabId }} .rr-accordion-toggle:focus-visible {
        outline: 2px solid #007bff;
        outline-offset: -2px;
    }

    #{{ $tabId }} .rr-accordion-title {
        flex: 1 1 auto;
        min-width: 0;
    }

    #{{ $tabId }} .rr-accordion-meta {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        flex: 0 0 auto;
    }

    #{{ $tabId }} .rr-count {
        min-width: 1.5rem;
        padding: 0.2rem 0.5rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1.1;
        text-align: center;
    }

    #{{ $tabId }} .rr-accordion-chevron {
        display: inline-block;
        width: 0.55rem;
        height: 0.55rem;
        border-right: 2px solid currentColor;
        border-bottom: 2px solid currentColor;
        transform: rotate(45deg) translateY(-2px);
        transition: transform 0.18s ease;
        opacity: 0.65;
    }

    #{{ $tabId }} .rr-relation-type.is-open .rr-accordion-chevron {
        transform: rotate(-135deg) translateY(-1px);
    }

    #{{ $tabId }} .rr-accordion-body[hidden] {
        display: none;
    }

    #{{ $tabId }} .rr-search-results,
    #{{ $tabId }} .rr-selected {
        max-height: 18rem;
        overflow-y: auto;
    }
</style>
<div class="tab-page" id="{{ $tabId }}">
    <h2 class="tab">{{ $t('tab_title') }}</h2>
    <script>tpSettings.addTabPage(document.getElementById(@json($tabId)));</script>

    @if ($resourceId < 1)
        <p>{{ $t('save_resource_first') }}</p>
    @elseif ($relationTypes->isEmpty())
        <p>{{ $t('no_types') }}</p>
    @else
    <input type="hidden" class="rr-token" value="{{ csrf_token() }}">
    {{-- Додаємо колонкову сітку лише тоді, коли типів зв’язків більше одного --}}
    <div class="rr-resource-relations{{ $relationTypes->count() > 1 ? ' rr-resource-relations--columns' : '' }}"
        data-resource-id="{{ $resourceId }}" data-search-url="{{ route('jRelations.resources.search') }}"
        data-relations-url="{{ route('jRelations.resources.relations', ['resource' => $resourceId]) }}"
        data-save-url="{{ route('jRelations.resources.relations.sync', ['resource' => $resourceId, 'type' => '__TYPE__']) }}"
        data-strings="{{ json_encode([
        'saved' => $t('relations_saved'),
        'saving' => $t('saving'),
        'searching' => $t('searching'),
        'initializationError' => $t('initialization_error'),
        'remove' => $t('remove'),
        'empty' => $t('search_empty'),
        'searchError' => $t('search_error'),
        'relationsError' => $t('relations_error'),
        'saveError' => $t('save_error'),
    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}">
        @foreach ($relationTypes as $type)
        @php($panelBodyId = $tabId . 'Panel' . $type->id)
        <section class="rr-relation-type card" data-type-id="{{ $type->id }}">
            <button type="button" class="card-header rr-accordion-toggle" aria-expanded="false"
                aria-controls="{{ $panelBodyId }}">
                <strong class="rr-accordion-title">{{ $type->name }}</strong>
                <span class="rr-accordion-meta">
                    <span class="badge badge-secondary rr-count" aria-live="polite">…</span>
                    <span class="rr-accordion-chevron" aria-hidden="true"></span>
                </span>
            </button>
            <div class="card-body rr-accordion-body" id="{{ $panelBodyId }}" hidden>
                <label>
                    <span class="sr-only">{{ $t('choose_resource') }}</span>
                    <input type="search" class="form-control rr-search" placeholder="{{ $t('choose_resource') }}"
                        autocomplete="off">
                </label>
                <div class="rr-search-results list-group mt-1" role="group" aria-label="{{ $t('choose_resource') }}"
                    aria-live="polite"></div>
                <button type="button" class="btn btn-outline-primary mt-2 rr-add-selected" disabled>
                    {{ $t('add_resource') }}
                </button>
                <ul class="rr-selected list-group mt-2"></ul>
                <button type="button" class="btn btn-primary mt-2 rr-save" disabled>{{ $t('save_relations') }}</button>
                <span class="rr-status ml-2" role="status" aria-live="polite">{{ $t('loading_relations') }}</span>
            </div>
        </section>
        @endforeach
    </div>

    <script>
        (function () {
            var currentScript = document.currentScript;
            var root = currentScript && currentScript.previousElementSibling &&
                currentScript.previousElementSibling.matches('.rr-resource-relations')
                ? currentScript.previousElementSibling
                : document.querySelector('.rr-resource-relations');
            if (!root || root.dataset.initialized) return;
            root.dataset.initialized = '1';

            var strings = JSON.parse(root.dataset.strings);
            var resourceId = root.dataset.resourceId;
            var token = root.parentElement.querySelector('.rr-token');
            if (!token) {
                root.querySelectorAll('.rr-status').forEach(function (status) {
                    status.textContent = strings.initializationError;
                });
                return;
            }
            var headers = { 'X-CSRF-TOKEN': token.value };
            var panels = Array.prototype.slice.call(root.querySelectorAll('.rr-relation-type'));
            var selected = {};
            var pending = {};
            var searchResults = {};
            var searchSequence = {};
            panels.forEach(function (panel) {
                var typeId = panel.dataset.typeId;
                selected[typeId] = [];
                pending[typeId] = Object.create(null);
                searchResults[typeId] = [];
                searchSequence[typeId] = 0;
            });

            function normalizeResource(item) {
                return {
                    id: Number(item.id),
                    pagetitle: String(item.pagetitle || '')
                };
            }

            function updateAddButton(panel) {
                var typeId = panel.dataset.typeId;
                panel.querySelector('.rr-add-selected').disabled = Object.keys(pending[typeId]).length === 0;
            }

            function setPanelOpen(panel, shouldOpen) {
                var toggle = panel.querySelector('.rr-accordion-toggle');
                var body = panel.querySelector('.rr-accordion-body');
                if (!toggle || !body) return;
                panel.classList.toggle('is-open', shouldOpen);
                toggle.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
                body.hidden = !shouldOpen;
            }

            // Акордеон: за замовчуванням усі секції закриті, одночасно відкрита лише одна.
            panels.forEach(function (panel) {
                var toggle = panel.querySelector('.rr-accordion-toggle');
                if (!toggle) return;
                toggle.addEventListener('click', function () {
                    var willOpen = !panel.classList.contains('is-open');
                    panels.forEach(function (other) {
                        setPanelOpen(other, other === panel ? willOpen : false);
                    });
                });
            });

            function updateCount(panel, text) {
                var badge = panel.querySelector('.rr-count');
                if (badge) {
                    badge.textContent = String(text);
                }
            }

            function renderSelected(panel) {
                var list = panel.querySelector('.rr-selected');
                list.replaceChildren();
                var items = selected[panel.dataset.typeId] || [];
                updateCount(panel, items.length);
                items.forEach(function (item) {
                    var row = document.createElement('li');
                    row.className = 'list-group-item d-flex justify-content-between align-items-center';
                    var title = document.createElement('span');
                    title.textContent = item.pagetitle + ' (#' + item.id + ')';
                    var remove = document.createElement('button');
                    remove.type = 'button';
                    remove.className = 'btn btn-sm btn-outline-danger';
                    remove.textContent = strings.remove;
                    remove.addEventListener('click', function () {
                        selected[panel.dataset.typeId] = selected[panel.dataset.typeId].filter(function (entry) {
                            return entry.id !== item.id;
                        });
                        renderSelected(panel);
                    });
                    row.append(title, remove);
                    list.appendChild(row);
                });
            }

            function renderResults(panel, resources, errorMessage) {
                var results = panel.querySelector('.rr-search-results');
                results.replaceChildren();
                var typeId = panel.dataset.typeId;
                searchResults[typeId] = resources.map(normalizeResource);
                if (!searchResults[typeId].length) {
                    var empty = document.createElement('div');
                    empty.className = 'list-group-item text-muted';
                    empty.textContent = errorMessage || strings.empty;
                    results.appendChild(empty);
                    return;
                }

                searchResults[typeId].forEach(function (item) {
                    var alreadySelected = selected[typeId].some(function (entry) {
                        return entry.id === item.id;
                    });
                    var label = document.createElement('label');
                    label.className = 'list-group-item d-flex align-items-start';
                    var checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.className = 'rr-search-choice';
                    checkbox.checked = alreadySelected || Boolean(pending[typeId][item.id]);
                    checkbox.disabled = alreadySelected;
                    var title = document.createElement('span');
                    title.textContent = item.pagetitle + ' (#' + item.id + ')';
                    checkbox.addEventListener('change', function () {
                        if (checkbox.checked) {
                            pending[typeId][item.id] = item;
                        } else {
                            delete pending[typeId][item.id];
                        }
                        updateAddButton(panel);
                    });
                    label.append(checkbox, title);
                    results.appendChild(label);
                });
            }

            panels.forEach(function (panel) {
                var input = panel.querySelector('.rr-search');
                var typeId = panel.dataset.typeId;
                var timer;
                input.addEventListener('input', function () {
                    window.clearTimeout(timer);
                    searchSequence[typeId] += 1;
                    var sequence = searchSequence[typeId];
                    pending[typeId] = Object.create(null);
                    updateAddButton(panel);
                    var query = input.value.trim();
                    if (!query) {
                        searchResults[typeId] = [];
                        panel.querySelector('.rr-search-results').replaceChildren();
                        return;
                    }
                    renderResults(panel, [], strings.searching);
                    timer = window.setTimeout(function () {
                        var url = new URL(root.dataset.searchUrl, window.location.href);
                        url.searchParams.set('q', query);
                        url.searchParams.set('resource_id', resourceId);
                        url.searchParams.set('type_id', typeId);
                        fetch(url, {
                            credentials: 'same-origin',
                            headers: { 'Accept': 'application/json' }
                        })
                            .then(function (response) {
                                if (!response.ok) {
                                    throw new Error('Resource search failed with HTTP ' + response.status + '.');
                                }
                                return response.json();
                            })
                            .then(function (resources) {
                                if (sequence === searchSequence[typeId]) {
                                    renderResults(panel, resources);
                                }
                            })
                            .catch(function () {
                                if (sequence === searchSequence[typeId]) {
                                    renderResults(panel, [], strings.searchError);
                                    panel.querySelector('.rr-status').textContent = strings.searchError;
                                }
                            });
                    }, 250);
                });

                panel.querySelector('.rr-add-selected').addEventListener('click', function () {
                    var items = selected[typeId];
                    Object.keys(pending[typeId]).forEach(function (id) {
                        var item = pending[typeId][id];
                        if (!items.some(function (entry) { return entry.id === item.id; })) {
                            items.push(item);
                        }
                    });
                    pending[typeId] = Object.create(null);
                    renderSelected(panel);
                    renderResults(panel, searchResults[typeId]);
                    updateAddButton(panel);
                });
            });

            fetch(root.dataset.relationsUrl, {
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' }
            })
                .then(function (response) {
                    if (!response.ok) throw new Error('Relations could not be loaded.');
                    return response.json();
                })
                .then(function (relations) {
                    panels.forEach(function (panel) {
                        var typeId = panel.dataset.typeId;
                        var loaded = (relations[typeId] || []).map(normalizeResource);
                        var pending = selected[typeId];
                        loaded.forEach(function (item) {
                            if (!pending.some(function (entry) { return entry.id === item.id; })) {
                                pending.push(item);
                            }
                        });
                        renderSelected(panel);
                        panel.querySelector('.rr-save').disabled = false;
                        panel.querySelector('.rr-status').textContent = '';
                    });
                })
                .catch(function () {
                    panels.forEach(function (panel) {
                        updateCount(panel, '!');
                        panel.querySelector('.rr-status').textContent = strings.relationsError;
                    });
                });

            panels.forEach(function (panel) {
                panel.querySelector('.rr-save').addEventListener('click', function () {
                    var button = this;
                    var status = panel.querySelector('.rr-status');
                    button.disabled = true;
                    status.textContent = strings.saving;
                    var url = root.dataset.saveUrl.replace('__TYPE__', panel.dataset.typeId);
                    var form = new URLSearchParams();
                    form.set('_token', token.value);
                    (selected[panel.dataset.typeId] || []).forEach(function (item) {
                        form.append('related_ids[]', item.id);
                    });
                    fetch(url, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: Object.assign({
                            'Accept': 'application/json',
                            'Content-Type': 'application/x-www-form-urlencoded'
                        }, headers),
                        body: form.toString()
                    })
                        .then(function (response) {
                            if (!response.ok) throw new Error('Relations could not be saved.');
                            status.textContent = strings.saved;
                        })
                        .catch(function () { status.textContent = strings.saveError; })
                        .finally(function () { button.disabled = false; });
                });
            });
        }());
    </script>
    @endif
</div>