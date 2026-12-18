<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\UserTicket;
use Illuminate\Http\Request;

class MapController extends Controller
{
    /**
     * Mapa Interativo (Leaflet/OSM) e Estatísticas Ao Vivo (Artistas, Salas, Edições de Festivais e "Outros").
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $tickets = $user->tickets()
            ->with(['event.artist', 'event.location'])
            ->get();

        $attendedTickets = $tickets
            ->filter(fn (UserTicket $t) => $t->event && ! $t->event->event_date->isFuture())
            ->values();

        $upcomingArtistIds = $tickets
            ->filter(fn (UserTicket $t) => $t->event && $t->event->event_date->isFuture() && $t->event->artist_id)
            ->pluck('event.artist_id')
            ->unique()
            ->all();

        // 1. Artistas vistos ao vivo (contagem + indicação se tem próximo concerto)
        $artistStats = $attendedTickets
            ->filter(fn (UserTicket $t) => $t->event->artist !== null)
            ->groupBy(fn (UserTicket $t) => $t->event->artist->id)
            ->map(function ($group) use ($upcomingArtistIds) {
                $artist = $group->first()->event->artist;

                return [
                    'id' => $artist->id,
                    'name' => $artist->name,
                    'image_url' => $artist->image_url,
                    'times_seen' => $group->count(),
                    'has_upcoming' => in_array($artist->id, $upcomingArtistIds, true),
                ];
            })
            ->sortByDesc('times_seen')
            ->values();

        // 2. Salas Oficiais (type = 'venue')
        $venueStats = $attendedTickets
            ->filter(fn (UserTicket $t) => $t->event->location && $t->event->location->type === 'venue')
            ->groupBy(fn (UserTicket $t) => $t->event->location->id)
            ->map(function ($group) {
                $loc = $group->first()->event->location;

                return [
                    'id' => $loc->id,
                    'name' => $loc->name,
                    'city' => $loc->city,
                    'latitude' => $loc->latitude !== null ? (float) $loc->latitude : null,
                    'longitude' => $loc->longitude !== null ? (float) $loc->longitude : null,
                    'concerts_count' => $group->count(),
                ];
            })
            ->sortByDesc('concerts_count')
            ->values();

        // 3. Festivais Oficiais (type = 'festival') — conta edições (anos distintos) + concertos
        $festivalStats = $attendedTickets
            ->filter(fn (UserTicket $t) => $t->event->location && $t->event->location->type === 'festival')
            ->groupBy(fn (UserTicket $t) => $t->event->location->id)
            ->map(function ($group) {
                $loc = $group->first()->event->location;
                $years = $group
                    ->map(fn (UserTicket $t) => (int) $t->event->event_date->format('Y'))
                    ->unique()
                    ->sortDesc()
                    ->values()
                    ->all();

                return [
                    'id' => $loc->id,
                    'name' => $loc->name,
                    'city' => $loc->city,
                    'latitude' => $loc->latitude !== null ? (float) $loc->latitude : null,
                    'longitude' => $loc->longitude !== null ? (float) $loc->longitude : null,
                    'editions_count' => count($years),
                    'years' => $years,
                    'concerts_count' => $group->count(),
                ];
            })
            ->sortByDesc('editions_count')
            ->values();

        // 4. Concertos em locais inseridos manualmente separados por tipo ("📌 Outros Recintos" e "📌 Outros Festivais")
        $customVenueTickets = $attendedTickets
            ->filter(fn (UserTicket $t) => $t->event->location_id === null && filled($t->event->custom_location_name) && ! $t->event->isCustomFestival())
            ->sortByDesc('event.event_date')
            ->values();

        $customFestivalTickets = $attendedTickets
            ->filter(fn (UserTicket $t) => $t->event->isCustomFestival())
            ->sortByDesc('event.event_date')
            ->values();

        // 5. Marcadores GPS para o Mapa Interativo (Leaflet.js)
        $mapMarkers = [];
        foreach ($venueStats as $v) {
            if ($v['latitude'] !== null && $v['longitude'] !== null) {
                $mapMarkers[] = [
                    'name' => $v['name'],
                    'city' => $v['city'],
                    'type' => 'venue',
                    'lat' => $v['latitude'],
                    'lng' => $v['longitude'],
                    'summary' => $v['concerts_count'].' '.($v['concerts_count'] === 1 ? 'concerto' : 'concertos'),
                    'url' => route('locations.show', $v['id']),
                ];
            }
        }
        foreach ($festivalStats as $f) {
            if ($f['latitude'] !== null && $f['longitude'] !== null) {
                $mapMarkers[] = [
                    'name' => $f['name'],
                    'city' => $f['city'],
                    'type' => 'festival',
                    'lat' => $f['latitude'],
                    'lng' => $f['longitude'],
                    'summary' => $f['editions_count'].' '.($f['editions_count'] === 1 ? 'edição' : 'edições')
                        .' · '.$f['concerts_count'].' '.($f['concerts_count'] === 1 ? 'concerto' : 'concertos'),
                    'url' => route('locations.show', $f['id']),
                ];
            }
        }

        return view('map.index', compact(
            'artistStats',
            'venueStats',
            'festivalStats',
            'customVenueTickets',
            'customFestivalTickets',
            'mapMarkers'
        ));
    }

    /**
     * Página pública dedicada de uma Sala ou Festival.
     */
    public function showLocation(Request $request, Location $location)
    {
        $location->load([
            'events' => fn ($q) => $q->with('artist')->orderByDesc('event_date'),
        ]);

        $userEventIds = $request->user()
            ? $request->user()->tickets()->pluck('event_id')->all()
            : [];

        return view('catalog.location', compact('location', 'userEventIds'));
    }
}
