<?php

namespace Jevo\JRelations;

use EvolutionCMS\Models\SiteContent;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;

class JRelationsService
{
    /**
     * @var array<int, array<string, EloquentCollection<int, SiteContent>>>
     */
    private array $resourceCache = [];

    /**
     * Return active related resources keyed by relation type slug for one resource.
     *
     * @return array<string, EloquentCollection<int, SiteContent>>
     */
    public function forResource(int $resourceId): array
    {
        if (isset($this->resourceCache[$resourceId])) {
            return $this->resourceCache[$resourceId];
        }

        $links = DB::table('resource_relation_links as links')
            ->join('resource_relation_types as types', 'types.id', '=', 'links.relation_type_id')
            ->where(function ($query) use ($resourceId): void {
                $query->where('links.resource_a_id', $resourceId)
                    ->orWhere('links.resource_b_id', $resourceId);
            })
            ->orderBy('types.id')
            ->get([
                'types.slug as relation_type_slug',
                'links.resource_a_id',
                'links.resource_b_id',
            ]);

        $relatedSlugsById = [];
        $typeSlugs = [];
        $relatedIds = [];
        foreach ($links as $link) {
            $relatedId = (int) $link->resource_a_id === $resourceId
                ? (int) $link->resource_b_id
                : (int) $link->resource_a_id;
            $slug = (string) $link->relation_type_slug;

            $typeSlugs[$slug] = true;
            $relatedSlugsById[$relatedId][$slug] = true;
            $relatedIds[$relatedId] = true;
        }

        if ($relatedIds === []) {
            return $this->resourceCache[$resourceId] = [];
        }

        $result = [];
        foreach (array_keys($typeSlugs) as $slug) {
            $result[$slug] = new EloquentCollection();
        }

        $resources = SiteContent::query()
            ->active()
            ->withoutProtected()
            ->whereIn('site_content.id', array_keys($relatedIds))
            ->with(['tpl.tvs', 'templateValues'])
            ->orderBy('site_content.pagetitle')
            ->get();

        foreach ($resources as $resource) {
            foreach (array_keys($relatedSlugsById[(int) $resource->getKey()] ?? []) as $slug) {
                $result[$slug]->push($resource);
            }
        }

        $result = array_filter(
            $result,
            static fn (EloquentCollection $resources): bool => $resources->isNotEmpty()
        );

        return $this->resourceCache[$resourceId] = $result;
    }

    /**
     * Return active related resources for one relation type key.
     *
     * @return EloquentCollection<int, SiteContent>
     */
    public function forResourceType(int $resourceId, string $relationKey): EloquentCollection
    {
        return $this->forResource($resourceId)[$relationKey] ?? new EloquentCollection();
    }

    /**
     * Replace a resource's links of one type, preserving the canonical unordered pair.
     *
     * @param array<int, int> $relatedIds
     */
    public function sync(int $resourceId, int $relationTypeId, array $relatedIds): void
    {
        $relatedIds = array_values(array_unique(array_filter(
            array_map('intval', $relatedIds),
            static fn (int $id): bool => $id > 0 && $id !== $resourceId
        )));

        DB::transaction(function () use ($resourceId, $relationTypeId, $relatedIds): void {
            DB::table('resource_relation_links')
                ->where('relation_type_id', $relationTypeId)
                ->where(function ($query) use ($resourceId) {
                    $query->where('resource_a_id', $resourceId)
                        ->orWhere('resource_b_id', $resourceId);
                })
                ->delete();

            $rows = [];
            foreach ($relatedIds as $relatedId) {
                $rows[] = [
                    'relation_type_id' => $relationTypeId,
                    'resource_a_id' => min($resourceId, $relatedId),
                    'resource_b_id' => max($resourceId, $relatedId),
                ];
            }

            if ($rows !== []) {
                DB::table('resource_relation_links')->insert($rows);
            }
        });

        $this->resourceCache = [];
    }
}
