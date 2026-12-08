<script>
    var start_text = "{{ $game->data->data['start_text'] ?? 'Tap to Start' }}";
    var player_x = {{ $game->data->data['player_x'] ?? 48 }};
    var player_y = {{ $game->data->data['player_y'] ?? 48 }};
    var coin_x = {{ $game->data->data['coin_x'] ?? 36 }};
    var coin_y = {{ $game->data->data['coin_y'] ?? 36 }};
</script>

<div id="game-container" style="width: 100%; aspect-ratio: 4 / 3;"></div>
<script src="https://cdn.jsdelivr.net/npm/phaser@v3.88.2/dist/phaser.min.js"></script>
<script type="module" src="/gamefiles/flappy/src/main.js"></script>

<div class="card mt-3">
    <div class="card-header">
        <h4 class="mb-0">
            <i class="fas fa-trophy"></i> Leaderboard
        </h4>
    </div>
    <div class="card-body p-0">
        @if ($leaderboard->count())
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Rank</th>
                            <th>Member</th>
                            <th style="width: 120px;">Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($leaderboard as $score)
                            <tr>
                                <td>
                                    @if ($score->rank == 1)
                                        🥇
                                    @elseif($score->rank == 2)
                                        🥈
                                    @elseif($score->rank == 3)
                                        🥉
                                    @else
                                        {{ $score->rank }}
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ $score->user->url }}">
                                        {!! $score->user->displayName !!}
                                    </a>
                                </td>
                                <td>
                                    <strong>{{ $score->high_score }}</strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 text-center">
                No scores have been submitted yet.
            </div>
        @endif
    </div>
    @if ($currentUserScore)
        @if (!$currentUserInTopFive)
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <strong>Your Rank</strong>
                    <div>
                        <a href="{{ $currentUserScore->user->url }}">
                            {!! $currentUserScore->user->displayName !!}
                        </a>
                    </div>
                </div>
                <div class="text-right">
                    <div class="h4 mb-0">
                        #{{ $currentUserScore->rank }}
                    </div>
                    <small class="text-muted">
                        {{ $currentUserScore->high_score }} points
                    </small>
                </div>
            </div>
        @endif
    @endif
</div>
