<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\AlbumRating;
use App\Models\Artist;
use App\Models\Event;
use App\Models\Friendship;
use App\Models\Invitation;
use App\Models\Location;
use App\Models\Notification;
use App\Models\User;
use App\Models\UserTicket;
use App\Models\UserWrapped;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. UTILIZADORES (OAuth Google & Spotify + papéis user/admin)
        $luis = User::create([
            'name' => 'Luís Pacheco',
            'username' => 'luispacheco',
            'email' => 'luis@gigtracker.test',
            'role' => 'admin',
            'oauth_provider' => 'spotify',
            'oauth_id' => 'sp_luis_001',
            'preferred_platform' => 'spotify',
            'bio' => 'Colecionador de concertos e festivais em Portugal.',
            'featured_track_title' => 'R U Mine?',
            'featured_track_artist' => 'Arctic Monkeys',
        ]);

        $mariana = User::create([
            'name' => 'Mariana Silva',
            'username' => 'marianasilva',
            'email' => 'mariana@gigtracker.test',
            'role' => 'user',
            'oauth_provider' => 'google',
            'oauth_id' => 'gg_mariana_002',
            'preferred_platform' => 'apple_music',
            'bio' => 'Indie rock e noites no Passeio Marítimo de Algés.',
            'featured_track_title' => 'Weird Fishes/Arpeggi',
            'featured_track_artist' => 'Radiohead',
        ]);

        $tiago = User::create([
            'name' => 'Tiago Costa',
            'username' => 'tiagocosta',
            'email' => 'tiago@gigtracker.test',
            'role' => 'user',
            'oauth_provider' => 'spotify',
            'oauth_id' => 'sp_tiago_003',
            'preferred_platform' => 'deezer',
            'featured_track_title' => 'The Less I Know The Better',
            'featured_track_artist' => 'Tame Impala',
        ]);

        $ines = User::create([
            'name' => 'Inês Ferreira',
            'username' => 'inesferreira',
            'email' => 'ines@gigtracker.test',
            'role' => 'user',
            'oauth_provider' => 'google',
            'oauth_id' => 'gg_ines_004',
            'preferred_platform' => 'youtube_music',
        ]);

        // 2. ARTISTAS
        $arctic = Artist::create([
            'name' => 'Arctic Monkeys',
            'genre' => 'Indie Rock',
            'deezer_id' => '412',
            'musicbrainz_id' => 'ada7a83c-e3e1-40f1-93f9-3e73dbc9298a',
        ]);

        $radiohead = Artist::create([
            'name' => 'Radiohead',
            'genre' => 'Alternative Rock',
            'deezer_id' => '399',
            'musicbrainz_id' => 'a74b1b7f-71a5-4011-9441-d0b5e4122711',
        ]);

        $tame = Artist::create([
            'name' => 'Tame Impala',
            'genre' => 'Psychedelic Rock',
            'deezer_id' => '4050205',
            'musicbrainz_id' => '63aa26c3-d59b-4da4-84ac-716b54f1ef4d',
        ]);

        $capicua = Artist::create([
            'name' => 'Capicua',
            'genre' => 'Hip Hop Português',
            'deezer_id' => '1508962',
        ]);

        $ornatos = Artist::create([
            'name' => 'Ornatos Violeta',
            'genre' => 'Rock Português',
            'deezer_id' => '124567',
        ]);

        // 3. ÁLBUNS
        $am = Album::create([
            'artist_id' => $arctic->id,
            'title' => 'AM',
            'release_date' => '2013-09-09',
            'deezer_id' => '6899610',
        ]);

        $inRainbows = Album::create([
            'artist_id' => $radiohead->id,
            'title' => 'In Rainbows',
            'release_date' => '2007-10-10',
            'deezer_id' => '1122334',
        ]);

        $currents = Album::create([
            'artist_id' => $tame->id,
            'title' => 'Currents',
            'release_date' => '2015-07-17',
            'deezer_id' => '10657680',
        ]);

        $madreperola = Album::create([
            'artist_id' => $capicua->id,
            'title' => 'Madrepérola',
            'release_date' => '2020-01-24',
        ]);

        $monstro = Album::create([
            'artist_id' => $ornatos->id,
            'title' => 'O Monstro Precisa de Amigos',
            'release_date' => '1999-11-22',
        ]);

        // 4. AVALIAÇÕES DE ÁLBUNS (1-5 estrelas)
        AlbumRating::create(['user_id' => $luis->id, 'album_id' => $am->id, 'rating' => 5, 'review' => 'Clássico absoluto do indie rock.']);
        AlbumRating::create(['user_id' => $luis->id, 'album_id' => $inRainbows->id, 'rating' => 5, 'review' => 'Obra-prima de início ao fim.']);
        AlbumRating::create(['user_id' => $luis->id, 'album_id' => $currents->id, 'rating' => 4]);
        AlbumRating::create(['user_id' => $luis->id, 'album_id' => $monstro->id, 'rating' => 5, 'review' => 'O melhor álbum de rock português.']);
        AlbumRating::create(['user_id' => $mariana->id, 'album_id' => $inRainbows->id, 'rating' => 5]);
        AlbumRating::create(['user_id' => $mariana->id, 'album_id' => $am->id, 'rating' => 4]);
        AlbumRating::create(['user_id' => $mariana->id, 'album_id' => $madreperola->id, 'rating' => 5]);
        AlbumRating::create(['user_id' => $tiago->id, 'album_id' => $currents->id, 'rating' => 5]);
        AlbumRating::create(['user_id' => $tiago->id, 'album_id' => $am->id, 'rating' => 4]);

        // 5. LOCALIZAÇÕES (Salas & Festivais em Portugal com GPS real)
        $meoArena = Location::create([
            'name' => 'MEO Arena',
            'type' => 'venue',
            'city' => 'Lisboa',
            'country' => 'Portugal',
            'latitude' => 38.7686111,
            'longitude' => -9.0941667,
        ]);

        $superBockArena = Location::create([
            'name' => 'Super Bock Arena - Pavilhão Rosa Mota',
            'type' => 'venue',
            'city' => 'Porto',
            'country' => 'Portugal',
            'latitude' => 41.1474400,
            'longitude' => -8.6258300,
        ]);

        $nosAlive = Location::create([
            'name' => 'NOS Alive',
            'type' => 'festival',
            'city' => 'Algés',
            'country' => 'Portugal',
            'latitude' => 38.6980556,
            'longitude' => -9.2286111,
        ]);

        $primavera = Location::create([
            'name' => 'Primavera Sound Porto',
            'type' => 'festival',
            'city' => 'Porto',
            'country' => 'Portugal',
            'latitude' => 41.1686111,
            'longitude' => -8.6808333,
        ]);

        // 6. CONCERTOS / EVENTOS (4 passados p/ Passaporte + 2 futuros p/ Carteira + 1 "Outro")
        $evtArcticPast = Event::create([
            'artist_id' => $arctic->id,
            'location_id' => $meoArena->id,
            'title' => 'The Car Tour — Lisboa',
            'event_date' => '2025-07-14 21:00:00',
            'setlist_tracks' => ['Sculptures of Anything Goes', 'Brianstorm', 'Do I Wanna Know?', '505', 'R U Mine?'],
        ]);

        $evtRadioheadPast = Event::create([
            'artist_id' => $radiohead->id,
            'location_id' => $nosAlive->id,
            'title' => 'NOS Alive 2025 — Palco NOS',
            'event_date' => '2025-07-11 22:30:00',
            'setlist_tracks' => ['15 Step', 'Weird Fishes/Arpeggi', 'Reckoner', 'Paranoid Android', 'Karma Police'],
        ]);

        $evtTamePast = Event::create([
            'artist_id' => $tame->id,
            'location_id' => $primavera->id,
            'title' => 'Primavera Sound Porto 2026',
            'event_date' => '2026-06-12 23:00:00',
            'setlist_tracks' => ['Let It Happen', 'Borderline', 'Elephant', 'The Less I Know The Better'],
        ]);

        // Exemplo da opção manual "Outro" (location_id = null)
        $evtCapicuaOutro = Event::create([
            'artist_id' => $capicua->id,
            'location_id' => null,
            'custom_location_name' => 'Auditório Municipal de Gaia',
            'title' => 'Capicua Acústico',
            'event_date' => '2026-03-20 21:30:00',
            'setlist_tracks' => ['Vayorken', 'Sereia Louca', 'Madrepérola'],
        ]);

        // Concertos FUTUROS (Carteira / Countdown)
        $evtOrnatosFuture = Event::create([
            'artist_id' => $ornatos->id,
            'location_id' => $superBockArena->id,
            'title' => 'Ornatos Violeta — Concerto Especial',
            'event_date' => '2027-02-14 21:30:00',
            'ticket_url' => 'https://ticketline.sapo.pt',
        ]);

        $evtArcticFuture = Event::create([
            'artist_id' => $arctic->id,
            'location_id' => $nosAlive->id,
            'title' => 'NOS Alive 2027 — Cabeça de Cartaz',
            'event_date' => '2027-07-09 22:00:00',
            'ticket_url' => 'https://nosalive.com',
        ]);

        // 7. BILHETES & PASSAPORTE DOS UTILIZADORES
        UserTicket::create([
            'user_id' => $luis->id,
            'event_id' => $evtArcticPast->id,
            'seat_info' => 'Plateia em Pé',
            'price' => 65.00,
            'is_public' => true,
            'rating' => 5,
            'notes' => 'Melhor encore com R U Mine!',
        ]);

        UserTicket::create([
            'user_id' => $luis->id,
            'event_id' => $evtRadioheadPast->id,
            'seat_info' => 'Passe Diário',
            'price' => 79.00,
            'is_public' => true,
            'rating' => 5,
            'notes' => 'Inesquecível em Algés.',
        ]);

        UserTicket::create([
            'user_id' => $luis->id,
            'event_id' => $evtCapicuaOutro->id,
            'seat_info' => 'Plateia Fila D',
            'price' => 22.50,
            'is_public' => true,
            'rating' => 4,
            'notes' => 'Recinto intimista excelente.',
        ]);

        UserTicket::create([
            'user_id' => $luis->id,
            'event_id' => $evtOrnatosFuture->id,
            'qr_code_data' => 'GT-ORNATOS-2027-LUIS-001',
            'seat_info' => 'Balcão 1 - Lugar 14',
            'price' => 45.00,
            'is_public' => true,
        ]);

        UserTicket::create([
            'user_id' => $luis->id,
            'event_id' => $evtArcticFuture->id,
            'qr_code_data' => 'GT-NOSALIVE-2027-LUIS-002',
            'seat_info' => 'Passe Diário — 9 Julho',
            'price' => 84.00,
            'is_public' => true,
        ]);

        // Bilhetes de amigos (para queries de comparação e Match!)
        UserTicket::create([
            'user_id' => $mariana->id,
            'event_id' => $evtRadioheadPast->id,
            'seat_info' => 'Passe 3 Dias',
            'price' => 190.00,
            'is_public' => true,
            'rating' => 5,
        ]);

        UserTicket::create([
            'user_id' => $mariana->id,
            'event_id' => $evtArcticFuture->id,
            'qr_code_data' => 'GT-NOSALIVE-2027-MARIANA-009',
            'seat_info' => 'Passe Diário — 9 Julho',
            'price' => 84.00,
            'is_public' => true,
        ]);

        UserTicket::create([
            'user_id' => $tiago->id,
            'event_id' => $evtTamePast->id,
            'seat_info' => 'Passe Geral',
            'price' => 170.00,
            'is_public' => true,
            'rating' => 5,
        ]);

        UserTicket::create([
            'user_id' => $tiago->id,
            'event_id' => $evtOrnatosFuture->id,
            'qr_code_data' => 'GT-ORNATOS-2027-TIAGO-012',
            'seat_info' => 'Plateia em Pé',
            'price' => 40.00,
            'is_public' => true,
        ]);

        // 8. AMIZADES (mútuas)
        Friendship::create(['user_id' => $luis->id, 'friend_id' => $mariana->id, 'status' => 'accepted']);
        Friendship::create(['user_id' => $mariana->id, 'friend_id' => $luis->id, 'status' => 'accepted']);
        Friendship::create(['user_id' => $luis->id, 'friend_id' => $tiago->id, 'status' => 'accepted']);
        Friendship::create(['user_id' => $tiago->id, 'friend_id' => $luis->id, 'status' => 'accepted']);

        // 9. CONVITES (1 já usado + 1 ativo pronto a usar)
        Invitation::create([
            'sender_id' => $luis->id,
            'accepted_by_id' => $mariana->id,
            'token' => 'GTINVITEUSED2026MARIANA01',
            'is_used' => true,
            'expires_at' => now()->addDays(7),
        ]);

        Invitation::create([
            'sender_id' => $luis->id,
            'token' => 'GTINVITEACTIVE2026INES002',
            'is_used' => false,
            'expires_at' => now()->addDays(7),
        ]);

        // 10. WRAPPED MUSICAL (as 3 fases exatas do SRS!)
        UserWrapped::create([
            'user_id' => $luis->id,
            'period_type' => 'yearly',
            'period_label' => '2025',
            'unlocks_at' => '2026-01-01 00:00:00',
            'is_unlocked' => true,
            'opened_at' => '2026-01-01 10:15:00', // Fase 3: Já aberto
            'top_artists' => ['Arctic Monkeys', 'Radiohead', 'Tame Impala'],
            'top_tracks' => ['R U Mine?', 'Weird Fishes/Arpeggi', '505'],
            'stats_summary' => ['concerts' => 2, 'cities' => 2, 'minutes' => 18420],
        ]);

        UserWrapped::create([
            'user_id' => $luis->id,
            'period_type' => 'monthly',
            'period_label' => '2026-10',
            'unlocks_at' => '2026-11-01 00:00:00',
            'is_unlocked' => true,
            'opened_at' => null, // Fase 2: Pronto a abrir!
            'top_artists' => ['Ornatos Violeta', 'Arctic Monkeys'],
            'top_tracks' => ['Ouvi Dizer', 'Do I Wanna Know?'],
            'stats_summary' => ['concerts' => 0, 'minutes' => 2150],
        ]);

        UserWrapped::create([
            'user_id' => $luis->id,
            'period_type' => 'weekly',
            'period_label' => '2026-W48',
            'unlocks_at' => now()->addDays(3),
            'is_unlocked' => false,
            'opened_at' => null, // Fase 1: Em Countdown!
        ]);

        // 11. NOTIFICAÇÕES (os 4 tipos exatos do UC10)
        Notification::create([
            'user_id' => $luis->id,
            'type' => 'upcoming_concert',
            'title' => 'Concerto a chegar!',
            'message' => 'Falta pouco para Ornatos Violeta na Super Bock Arena.',
            'data' => ['event_id' => $evtOrnatosFuture->id],
        ]);

        Notification::create([
            'user_id' => $luis->id,
            'type' => 'invite_accepted',
            'title' => 'Novo amigo no GigTracker',
            'message' => 'Mariana Silva aceitou o teu link de convite!',
            'data' => ['friend_id' => $mariana->id],
            'read_at' => now()->subDay(),
        ]);

        Notification::create([
            'user_id' => $luis->id,
            'type' => 'friend_same_concert',
            'title' => 'Vão ao mesmo concerto!',
            'message' => 'Mariana Silva também tem bilhete público para Arctic Monkeys no NOS Alive 2027.',
            'data' => ['event_id' => $evtArcticFuture->id, 'friend_id' => $mariana->id],
        ]);

        Notification::create([
            'user_id' => $luis->id,
            'type' => 'wrapped_ready',
            'title' => 'O teu Wrapped Mensal está pronto!',
            'message' => 'Já podes abrir o teu Wrapped de Outubro 2026.',
            'data' => ['period_label' => '2026-10'],
        ]);
    }
}