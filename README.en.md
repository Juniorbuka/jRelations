# jRelations

**jRelations** is an Evolution CMS module for creating and managing bidirectional
links between resources. For example, a doctor can be linked to a service and a
location, and each relationship can be viewed from either resource.

The module adds a relations tab to the resource editor, lets administrators
configure which templates support each relation type, and exposes related
resources to Blade views. It does not modify Evolution CMS core.

## Compatibility

- Evolution CMS `^3.5.7`
- PHP `^8.3`
- Composer

## Installation

From your Evolution CMS `core` directory, run:

```bash
cd ~/public_html/core
php -d="memory_limit=-1" artisan package:installrequire jevo/jrelations "^1.0"
```

Then run the migrations and clear compiled Blade views:

```bash
php artisan migrate
php artisan view:clear
```

Check that Composer installed the package in `core/vendor/jevo/jrelations` and
that **jRelations — Resource relations** appears in the Evolution CMS Manager.

> Check the database connection before running migrations. If Artisan displays
> `APPLICATION IN PRODUCTION`, confirm that this is the intended environment
> before proceeding.

The package uses three tables: relation types, resource links, and relation
type-to-template assignments. Package migrations are stored in `migrations/`
and create only these tables.

## Configuration

1. Open **jRelations — Resource relations** in the Manager.
2. Create a relation type with a Latin key, a display name, and the templates
   where it should be available.
3. Open a resource using one of those templates, search for resources by title
   or ID, select the desired results, add them to the list, and save.

The relations tab appears on templates assigned to at least one relation type.
Relation types cannot be edited after creation: delete and recreate a type to
change its key, name, or template assignments. Deleting a type also removes
links of that type.

Relationships are bidirectional and stored once. A link between resources A
and B is available when editing either resource.

## Display relations in Blade

The package provides the following variable to Blade views:

- `$jRelations` — published related resources grouped by relation type `slug`.
  Display names used in the Manager are not included in this frontend data.

To access resources of a specific type, use its key. For a type whose key is
`doctor`:

```blade
@foreach ($jRelations['doctor'] ?? [] as $doctor)
    <a href="{{ evo()->makeUrl($doctor->id) }}">{{ $doctor->pagetitle }}</a>
@endforeach
```

Each `$doctor` is an `EvolutionCMS\Models\SiteContent` model. Its resource
fields and TV values are available through `$doctor->tv`:

```blade
@foreach ($jRelations['doctor'] ?? [] as $doctor)
    @php($doctorTvs = $doctor->tv->keyBy('name'))
    <article>
        <a href="{{ evo()->makeUrl($doctor->id) }}">{{ $doctor->pagetitle }}</a>
        <p>{{ $doctor->longtitle }}</p>
        @if ($doctorTvs->has('specialization'))
            <p>{{ $doctorTvs->get('specialization')['value'] }}</p>
        @endif
    </article>
@endforeach
```

`$doctor->tv` is a collection of TV values keyed by their names. Replace
`specialization` with a TV name defined in your Evolution CMS site. To display
all relation types with the built-in list view:

```blade
@include('jRelations::frontend.list', ['relations' => $jRelations])
```

### Use in a page controller

Inject `JRelationsService` into your controller and request the relationships
for a resource ID and relation type key. Pass the resulting collection to a
Blade view:

```php
use Jevo\JRelations\JRelationsService;

public function show(int $id, JRelationsService $relations)
{
    return view('pages.department', [
        'doctors' => $relations->forResourceType($id, 'doctor'),
    ]);
}
```

The `$doctors` collection contains `SiteContent` models with TV values:

```blade
@foreach ($doctors as $doctor)
    @php($doctorTvs = $doctor->tv->keyBy('name'))
    <a href="{{ evo()->makeUrl($doctor->id) }}">{{ $doctor->pagetitle }}</a>
    <span>{{ $doctorTvs->get('specialization')['value'] ?? '' }}</span>
@endforeach
```

Use `$relations->forResource($id)` to retrieve all relation types. Both methods
return only published related resources.

### Query performance

For a resource, the service fetches links for all relation types in one query
and loads all related resources in one `SiteContent` query. It preserves the
publication and access filters, title ordering, and eager loading of TV data.
Repeated calls to `forResource()` for the same ID reuse the service instance's
cache.

## Version 2.0.4

- Related links and resources are fetched in batches, so database query count
  no longer grows separately for each relation type.
- Publication and access filters, title ordering, and eager-loaded TV data are
  preserved, so existing templates continue to receive the same data.
- `sync()` clears the service cache after the transaction succeeds. A later
  `forResource()` call returns current relationships for the resource and its
  former and newly linked resources.

Resource search in the Manager and frontend relationship retrieval use
**`EvolutionCMS\Models\SiteContent`**. **DocLister is not required**; jRelations
does not use or depend on it.

For more information about working with the resource tree through `SiteContent`,
see [Working with the resource tree through SiteContent](https://gist.github.com/Juniorbuka/b6f4680477338bd39bd09ae9277d766b).

You can also retrieve relationships directly from the service:

```php
$relations = app(\Jevo\JRelations\JRelationsService::class)
    ->forResource((int) evo()->documentIdentifier);
```

## Update

From the `core` directory, update the package:

```bash
composer update jevo/jrelations
php artisan package:discover
php artisan migrate
php artisan view:clear
```

## Removal

Remove `jevo/jrelations` from `core/custom/composer.json` with:

```bash
php artisan package:removerequire jevo/jrelations
```

Then check the `resource_relation_*` tables and your database backups. Do not
drop these tables if the stored relationships are still needed or may be needed
again.

## License

GPL-3.0-or-later.
